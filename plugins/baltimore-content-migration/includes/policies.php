<?php
namespace Baltimore\Migration;
if (!defined('ABSPATH')) exit;
function inventory(): array {
    $data = json_decode((string) file_get_contents(ROOT.'/data/policy-inventory.json'), true);
    if (!is_array($data) || !isset($data['records']) || count($data['records']) !== 163) throw new \RuntimeException('Invalid policy catalog.');
    return $data['records'];
}
function code_from_title(string $title): string {
    if (preg_match('/^\s*(?:\[demo\]\s*)?(?:policy\s+)?(\d{3,4})(?!\d)/i', $title,$m)) return $m[1];
    if (preg_match('/^\s*appendix\s+(\d+)(?!\d)/i',$title,$m)) return 'appendix-'.$m[1];
    return '';
}
function normalized_source(string $url): string {
    return rtrim(preg_replace('~^https?://(?:www\.)?~i','',trim($url)), '/');
}
function policy_key(array $r): string { return 'policy:'.$r['section_slug'].':'.$r['code']; }
function term_candidates(array $terms, int $parent, array $names, array $slugs): array {
    return array_values(array_filter($terms, static function($t) use($parent,$names,$slugs) {
        return (int)$t->parent === $parent && (in_array(strtolower($t->name), array_map('strtolower',$names),true) || in_array($t->slug,$slugs,true));
    }));
}
function ensure_term(array &$terms, int $parent, array $names, string $slug, bool $dry, array &$log, string $description=''): int {
    $matches=term_candidates($terms,$parent,$names,[$slug]);
    if(count($matches)>1) throw new \RuntimeException('Ambiguous category: '.$names[0]);
    if($matches) return (int)$matches[0]->term_id;
    if($dry) { $id=-count($terms)-1; $terms[]=(object)['term_id'=>$id,'parent'=>$parent,'name'=>$names[0],'slug'=>$slug]; $log[]='Would create category: '.$names[0]; return $id; }
    $result=wp_insert_term($names[0],TAX,['parent'=>$parent,'slug'=>$slug,'description'=>$description]);
    if(is_wp_error($result)) throw new \RuntimeException($result->get_error_message());
    $id=(int)$result['term_id']; $terms[]=(object)['term_id'=>$id,'parent'=>$parent,'name'=>$names[0],'slug'=>$slug]; return $id;
}
function root_for_term(int $id,array $terms): int {
    $map=[]; foreach($terms as $t) $map[(int)$t->term_id]=(int)$t->parent;
    $seen=[]; while(isset($map[$id]) && $map[$id] && !isset($seen[$id])) { $seen[$id]=true; $id=$map[$id]; } return $id;
}
function policy_matches(array $r,int $root,array $posts,array $terms,array $assignments): array {
    $key=policy_key($r); $matches=[];
    foreach($posts as $p) {
        $id=(int)$p->ID;
        $migration=(string)get_post_meta($id,KEY,true); $source=(string)get_post_meta($id,SOURCE,true);
        $legacy=(string)get_post_meta($id,'_balt_live_policy_demo_key',true);
        $fiscal=$r['section_slug']==='fiscal-services' && get_post_meta($id,'_balt_demo_policies_owner',true)==='baltimore-demo-policies-v1' && (string)get_post_meta($id,'_balt_demo_policies_number',true)===$r['code'];
        $assigned=$assignments[$id]??[];
        $in_section=false; foreach($assigned as $tid) if(root_for_term((int)$tid,$terms)===$root) $in_section=true;
        if($migration===$key || ($source && normalized_source($source)===normalized_source($r['source_url'])) || $legacy===$r['section_slug'].':'.$r['code'] || $fiscal || ($in_section && code_from_title($p->post_title)===$r['code'])) $matches[$id]=$p;
        // Catch orphaned canonical slugs even when category metadata is missing.
        elseif ($p->post_name===sanitize_title($r['section_slug'].'-'.$r['title'])) $matches[$id]=$p;
    }
    return array_values($matches);
}
function policy_catalog(array $selected,bool $dry): array {
    if(!post_type_exists(TYPE)||!taxonomy_exists(TAX)) throw new \RuntimeException('Policy CPT or taxonomy unavailable. Activate the Baltimore theme.');
    $type=get_post_type_object(TYPE); $tax=get_taxonomy(TAX);
    if(!current_user_can($type->cap->edit_posts)||!current_user_can($tax->cap->manage_terms)||!current_user_can($tax->cap->assign_terms)) throw new \RuntimeException('Insufficient policy permissions.');
    $terms=get_terms(['taxonomy'=>TAX,'hide_empty'=>false]); if(is_wp_error($terms)) throw new \RuntimeException($terms->get_error_message());
    $posts=get_posts(['post_type'=>TYPE,'post_status'=>STATUSES,'posts_per_page'=>-1,'suppress_filters'=>true]);
    $assignments=[]; foreach($posts as $p) { $a=wp_get_object_terms($p->ID,TAX,['fields'=>'ids']); if(is_wp_error($a)) throw new \RuntimeException($a->get_error_message()); $assignments[$p->ID]=$a; }
    $log=[]; $counts=['matched'=>0,'missing'=>0,'created'=>0,'conflict'=>0]; $folders=[]; $roots=[]; $legacy_categories=balt_demo_policies_categories();
    foreach(inventory() as $r) {
        $section=$r['section_slug']; if(!in_array($section,$selected,true)) continue;
        try {
            if(!isset($roots[$section])) $roots[$section]=ensure_term($terms,0,[$r['section']],$section,$dry,$log,$legacy_categories[$section][1]??'');
            $root=$roots[$section]; $matches=policy_matches($r,$root,$posts,$terms,$assignments); $key=policy_key($r);
            if(count($matches)>1) throw new \RuntimeException('Multiple matches: '.implode(', ',array_map(static fn($p)=>$p->ID,$matches)));
            if($matches) {
                $p=$matches[0]; $id=(int)$p->ID;
                if(!current_user_can('edit_post',$id)) throw new \RuntimeException('Cannot edit existing record #'.$id);
                $oldkey=(string)get_post_meta($id,KEY,true); $oldsource=(string)get_post_meta($id,SOURCE,true);
                if(($oldkey && $oldkey!==$key)||($oldsource && normalized_source($oldsource)!==normalized_source($r['source_url']))) throw new \RuntimeException('Conflicting migration metadata on #'.$id);
                if(!$dry && $p->post_status!=='trash') { if(!$oldkey) add_post_meta($id,KEY,$key,true); if(!$oldsource) add_post_meta($id,SOURCE,$r['source_url'],true); }
                $counts['matched']++; $log[]='Keep #'.$id.' ('.$p->post_status.'): '.$r['title']; continue;
            }
            $counts['missing']++; $folder=$root;
            if($r['folder_name']!=='') {
                $fkey=$section.':'.$r['folder_name'];
                if(!isset($folders[$fkey])) {
                    $names=array_values(array_unique(array_filter([$r['folder_name'],$r['folder_previous_name']??'',$r['folder_legacy_name']])));
                    $folders[$fkey]=ensure_term($terms,$root,$names,$section.'-'.sanitize_title($r['folder_legacy_name']),$dry,$log);
                }
                $folder=$folders[$fkey];
            }
            if($dry) { $log[]='Would create draft: '.$r['title']; continue; }
            $id=wp_insert_post(wp_slash(['post_type'=>TYPE,'post_status'=>'draft','post_title'=>$r['title'],'post_name'=>sanitize_title($section.'-'.$r['title']),'menu_order'=>is_numeric($r['code'])?(int)$r['code']:2000+(int)substr($r['code'],9),'post_content'=>'','post_excerpt'=>'','comment_status'=>'closed','ping_status'=>'closed','meta_input'=>[KEY=>$key,SOURCE=>$r['source_url'],'_balt_migration_state'=>'catalog_only']]),true);
            if(is_wp_error($id)||!$id) throw new \RuntimeException(is_wp_error($id)?$id->get_error_message():'Insert failed');
            $result=wp_set_object_terms($id,[$folder],TAX,false);
            if(is_wp_error($result)) { $log[]='Draft #'.$id.' retained; taxonomy assignment failed. Assign manually: '.$r['folder_name']; $counts['conflict']++; }
            $counts['created']++; $log[]='Created draft #'.$id.': '.$r['title'];
            $posts[]=get_post($id); $assignments[$id]=is_wp_error($result)?[]:[$folder];
        } catch(\RuntimeException $e) { $counts['conflict']++; $log[]='Conflict: '.$r['title'].' — '.$e->getMessage(); }
    }
    array_unshift($log,sprintf('Matched %d; missing %d; created %d; conflicts %d. Existing bodies, titles, slugs, status, parents and categories were not overwritten.',$counts['matched'],$counts['missing'],$counts['created'],$counts['conflict'])); return $log;
}
