<?php
namespace Baltimore\Migration;
if (!defined('ABSPATH')) exit;
function staging(): bool {
    return strtolower((string)wp_parse_url(home_url(),PHP_URL_HOST))==='archbalt.diocesanweb.org' && strtolower((string)wp_parse_url(site_url(),PHP_URL_HOST))==='archbalt.diocesanweb.org';
}
function fixture_specs(string $collection): array {
    $rows=[];
    if($collection==='news') {
        foreach(balt_demo_news_records() as $key=>$r) $rows[]=['type'=>'post','slug'=>'baltimore-demo-'.$key,'title'=>'[Demo] '.$r['title'],'excerpt'=>$r['excerpt'],'body'=>'<!-- wp:paragraph --><p><strong>Demo content only. This is not a real event or announcement.</strong></p><!-- /wp:paragraph -->' . "\n\n" . '<!-- wp:paragraph --><p>'.esc_html($r['body']).'</p><!-- /wp:paragraph -->','date'=>$r['date'],'tax'=>'category','term_slug'=>$r['term_slug']??'baltimore-demo-news','term_name'=>$r['term_name']??'Baltimore Demo News','image'=>'news/'.$r['image'],'meta'=>['_balt_demo_news_owner'=>'baltimore-demo-news-v1','_balt_demo_news_key'=>$key]];
    } elseif($collection==='media') {
        foreach(balt_mc_demo_specs() as $type=>$config) foreach($config['posts'] as $i=>$sample) {
            $n=$i+1; $cat=$i%count($config['categories']); $stem=str_replace('_','-',$type);
            $rows[]=['type'=>$type,'slug'=>'balt-mc-demo-'.$stem.'-'.$n,'title'=>'[Demo] '.$sample[0],'excerpt'=>$sample[1],'body'=>'<!-- wp:paragraph --><p><strong>DEMO CONTENT:</strong> This is a fictional example created solely for testing the Media Center. It is not an actual Archdiocese announcement, event, letter, or homily.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>'.esc_html($sample[1]).'</p><!-- /wp:paragraph -->','tax'=>$type.'_category','term_slug'=>'balt-demo-'.$stem.'-'.($cat+1),'term_name'=>'[Demo] '.$config['categories'][$cat],'image'=>'media-center/'.$type.'-'.$n.'.jpg','meta'=>['_balt_mc_demo'=>'1']];
        }
    }
    return $rows;
}
function fixture_recovery(string $collection,bool $dry): array {
    if(!staging()) throw new \RuntimeException('Fictional fixture recovery is restricted to the Baltimore staging site.');
    if(!current_user_can('upload_files')) throw new \RuntimeException('Media upload permission required.');
    $log=[];
    foreach(fixture_specs($collection) as $r) {
        if(!post_type_exists($r['type'])||!taxonomy_exists($r['tax'])) { $log[]='Unavailable legacy content type or taxonomy: '.$r['type'].' — '.$r['title']; continue; }
        $type=get_post_type_object($r['type']); $tax=get_taxonomy($r['tax']);
        if(!current_user_can($type->cap->edit_posts)||!current_user_can($tax->cap->manage_terms)||!current_user_can($tax->cap->assign_terms)) { $log[]='Insufficient permissions: '.$r['title']; continue; }
        $posts=get_posts(['post_type'=>$r['type'],'post_status'=>STATUSES,'posts_per_page'=>-1,'suppress_filters'=>true]);
        $matches=[]; foreach($posts as $p) {
            if(in_array($p->post_name,[$r['slug'],$r['slug'].'__trashed'],true)||strcasecmp($p->post_title,$r['title'])===0||get_post_meta($p->ID,KEY,true)==='fixture:'.$r['slug']||($collection==='news'&&get_post_meta($p->ID,'_balt_demo_news_key',true)===$r['meta']['_balt_demo_news_key']&&get_post_meta($p->ID,'_balt_demo_news_owner',true)==='baltimore-demo-news-v1')) $matches[]=$p->ID;
        }
        if($matches) { $log[]='Keep existing '.implode(', ',$matches).': '.$r['title']; continue; }
        // The old Media Center marker is not unique per record. Avoid guessing identity when an editor changed both slug and title.
        if($collection==='media') {
            $ambiguous=false; $known=array_column(array_filter(fixture_specs('media'),static fn($x)=>$x['type']===$r['type']),'slug');
            foreach($posts as $p) if(get_post_meta($p->ID,'_balt_mc_demo',true)==='1'&&!in_array(preg_replace('/__trashed$/','',$p->post_name),$known,true)) $ambiguous=true;
            if($ambiguous) { $log[]='Skipped: renamed legacy fixture may already exist: '.$r['title']; continue; }
        }
        if($dry) { $log[]='Would restore as draft: '.$r['title']; continue; }
        $term=get_term_by('slug',$r['term_slug'],$r['tax']);
        if(!$term) { $t=wp_insert_term($r['term_name'],$r['tax'],['slug'=>$r['term_slug']]); if(is_wp_error($t)) { $log[]=$t->get_error_message(); continue; } $tid=(int)$t['term_id']; } else $tid=(int)$term->term_id;
        $data=['post_type'=>$r['type'],'post_status'=>'draft','post_title'=>$r['title'],'post_name'=>$r['slug'],'post_content'=>$r['body'],'post_excerpt'=>$r['excerpt'],'comment_status'=>'closed','ping_status'=>'closed','meta_input'=>array_merge($r['meta'],[KEY=>'fixture:'.$r['slug'],'_balt_migration_state'=>'fictional_fixture'])];
        if(isset($r['date'])) { $data['post_date']=$r['date']; $data['post_date_gmt']=get_gmt_from_date($r['date']); }
        $id=wp_insert_post(wp_slash($data),true); if(is_wp_error($id)||!$id) { $log[]='Failed: '.$r['title']; continue; }
        $assigned=wp_set_object_terms($id,[$tid],$r['tax'],false);
        if(is_wp_error($assigned)) $log[]='Category assignment failed for #'.$id;
        $image=ROOT.'/assets/'.$r['image'];
        if(is_readable($image)) {
            require_once ABSPATH.'wp-admin/includes/file.php'; require_once ABSPATH.'wp-admin/includes/media.php'; require_once ABSPATH.'wp-admin/includes/image.php';
            $tmp=wp_tempnam(basename($image));
            if($tmp&&copy($image,$tmp)) {
                $attachment=media_handle_sideload(['name'=>'balt-demo-'.basename($image),'tmp_name'=>$tmp],$id,$r['title']);
                if(!is_wp_error($attachment)) set_post_thumbnail($id,$attachment); else $log[]='Image import failed for #'.$id.': '.$attachment->get_error_message();
            } else $log[]='Could not prepare image for #'.$id;
            if($tmp&&file_exists($tmp)) unlink($tmp);
        }
        $log[]='Restored fictional draft #'.$id.': '.$r['title'];
    }
    return $log;
}
