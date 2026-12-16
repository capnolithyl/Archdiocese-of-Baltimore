<?php
namespace Baltimore\Migration;
if (!defined('ABSPATH')) exit;
const MINISTRY_TYPE = 'balt_ministry';
const MINISTRY_TAX = 'balt_ministry_group';
const MINISTRY_LEGACY_SOURCE = '_balt_ministry_legacy_url';

function ministry_inventory(): array {
    $rows = json_decode((string)file_get_contents(ROOT.'/data/ministry-catalog.json'),true);
    if (!is_array($rows) || count($rows)!==35) throw new \RuntimeException('Invalid ministry catalog.');
    $seen=[]; $groups=[];
    foreach($rows as $row) {
        if(!is_array($row)||!isset($row['title'],$row['url'],$row['group'])||!is_string($row['title'])||!is_string($row['url'])||!is_string($row['group'])||trim($row['title'])===''||!preg_match('~^https://www\.archbalt\.org/[^\s]+$~D',$row['url'])) throw new \RuntimeException('Invalid ministry row.');
        $key=ministry_key($row);
        if(isset($seen[$key])) throw new \RuntimeException('Duplicate ministry source: '.$row['url']);
        $seen[$key]=true;
        if($row['group']!=='') $groups[$row['group']]=true;
    }
    if(count($groups)!==10) throw new \RuntimeException('Invalid ministry group count.');
    return $rows;
}
function ministry_key(array $row): string { return 'ministry:'.normalized_source($row['url']); }
function ministry_matches(array $row,array $posts): array {
    $matches=[]; $slug=sanitize_title($row['title']); $source=normalized_source($row['url']);
    foreach($posts as $post) {
        $id=(int)$post->ID;
        $key=(string)get_post_meta($id,KEY,true);
        $known=(string)get_post_meta($id,SOURCE,true);
        $legacy=(string)get_post_meta($id,MINISTRY_LEGACY_SOURCE,true);
        if($key===ministry_key($row)||($known!==''&&normalized_source($known)===$source)||($legacy!==''&&normalized_source($legacy)===$source)||strcasecmp($post->post_title,$row['title'])===0||in_array($post->post_name,[$slug,$slug.'__trashed'],true)) $matches[$id]=$post;
    }
    return array_values($matches);
}
function ministry_catalog(bool $dry,bool $publish=false): array {
    if(!post_type_exists(MINISTRY_TYPE)||!taxonomy_exists(MINISTRY_TAX)) throw new \RuntimeException('Ministries CPT or taxonomy unavailable. Deploy the Baltimore theme first.');
    $type=get_post_type_object(MINISTRY_TYPE); $tax=get_taxonomy(MINISTRY_TAX);
    if(!current_user_can($type->cap->edit_posts)||!current_user_can($tax->cap->manage_terms)||!current_user_can($tax->cap->assign_terms)) throw new \RuntimeException('Insufficient ministry permissions.');
    if($publish&&(!staging()||!current_user_can($type->cap->publish_posts))) throw new \RuntimeException('Publishing ministry placeholders is permitted only on Baltimore staging with publish permission.');
    $rows=ministry_inventory();
    $posts=get_posts(['post_type'=>MINISTRY_TYPE,'post_status'=>STATUSES,'posts_per_page'=>-1,'suppress_filters'=>true]);
    $terms=get_terms(['taxonomy'=>MINISTRY_TAX,'hide_empty'=>false]);
    if(is_wp_error($terms)) throw new \RuntimeException($terms->get_error_message());
    $counts=['matched'=>0,'missing'=>0,'created'=>0,'published'=>0,'groups'=>0,'conflicts'=>0]; $log=[]; $folders=[];
    foreach($rows as $row) {
        try {
            $matches=ministry_matches($row,$posts);
            if(count($matches)>1) throw new \RuntimeException('Multiple existing records: '.implode(', ',array_map(static fn($p)=>$p->ID,$matches)));
            if($matches) {
                $post=$matches[0]; $id=(int)$post->ID;
                foreach([SOURCE,MINISTRY_LEGACY_SOURCE] as $meta) {
                    $value=(string)get_post_meta($id,$meta,true);
                    if($value!==''&&normalized_source($value)!==normalized_source($row['url'])) throw new \RuntimeException('Conflicting existing source on #'.$id);
                }
                $key=(string)get_post_meta($id,KEY,true);
                if($key!==''&&$key!==ministry_key($row)) throw new \RuntimeException('Conflicting migration identity on #'.$id);
                $counts['matched']++; $log[]='Keep #'.$id.' ('.$post->post_status.'): '.$row['title'].' — existing content and group assignments unchanged.'; continue;
            }
            $counts['missing']++; $group=0;
            if($row['group']!=='') {
                $name=$row['group']; $slug=sanitize_title($name);
                if(!isset($folders[$name])) {
                    $candidates=term_candidates($terms,0,[$name],[$slug]);
                    if(count($candidates)>1) throw new \RuntimeException('Ambiguous ministry group: '.$name);
                    if($candidates) $folders[$name]=(int)$candidates[0]->term_id;
                    else {
                        if($dry) { $folders[$name]=-count($folders)-1; $log[]='Would create group: '.$name; }
                        else {
                            $term=wp_insert_term($name,MINISTRY_TAX,['parent'=>0,'slug'=>$slug]);
                            if(is_wp_error($term)) throw new \RuntimeException($term->get_error_message());
                            $folders[$name]=(int)$term['term_id']; $log[]='Created group: '.$name;
                        }
                        $counts['groups']++;
                    }
                }
                $group=$folders[$name];
            }
            if($dry) { $log[]='Would create '.($publish?'published staging placeholder':'draft').': '.$row['title'].($row['group']?' ('.$row['group'].')':' (standalone)'); continue; }
            $body='<!-- wp:paragraph --><p><strong>MIGRATION PLACEHOLDER:</strong> Replace this text with reviewed ministry content before launch.</p><!-- /wp:paragraph -->' . "\n\n" . '<!-- wp:paragraph --><p><a href="'.esc_url($row['url']).'">View original ministry page</a></p><!-- /wp:paragraph -->';
            $id=wp_insert_post(wp_slash(['post_type'=>MINISTRY_TYPE,'post_title'=>$row['title'],'post_status'=>'draft','post_content'=>$body,'comment_status'=>'closed','ping_status'=>'closed','meta_input'=>[KEY=>ministry_key($row),SOURCE=>$row['url'],MINISTRY_LEGACY_SOURCE=>$row['url'],'_balt_migration_state'=>'ministry_placeholder']]),true);
            if(is_wp_error($id)||!$id) throw new \RuntimeException(is_wp_error($id)?$id->get_error_message():'Insert failed');
            $counts['created']++;
            $posts[]=get_post($id);
            if($group) {
                $result=wp_set_object_terms($id,[$group],MINISTRY_TAX,false);
                if(is_wp_error($result)) throw new \RuntimeException('Draft #'.$id.' retained; group assignment failed. Assign manually: '.$row['group']);
            }
            if($publish) {
                $result=wp_update_post(['ID'=>$id,'post_status'=>'publish'],true);
                if(is_wp_error($result)||!$result) throw new \RuntimeException('Draft #'.$id.' retained; publication failed.');
                $counts['published']++;
            }
            $log[]='Created '.($publish?'published staging placeholder':'draft').' #'.$id.': '.$row['title'];
        } catch(\RuntimeException $e) { $counts['conflicts']++; $log[]='Conflict: '.$row['title'].' — '.$e->getMessage(); }
    }
    array_unshift($log,sprintf('Matched %d; missing %d; created %d; published %d; %s groups %d; conflicts %d. Existing records were not changed.',$counts['matched'],$counts['missing'],$counts['created'],$counts['published'],$dry?'new':'created',$counts['groups'],$counts['conflicts']));
    return $log;
}
