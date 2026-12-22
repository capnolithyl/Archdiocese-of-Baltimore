<?php
define('ABSPATH', __DIR__);
function __($s,$d){return $s;}
function add_action(...$args){}
function add_filter(...$args){}
function check($condition,$message){if(!$condition)throw new RuntimeException($message);}
require dirname(__DIR__).'/theme/inc/media-post-types.php';
require dirname(__DIR__).'/theme/inc/media-center.php';
check(array_keys(balt_media_center_types())===['balt_campaign','balt_podcast','balt_video','balt_press','balt_letter','balt_homily'],'Six media types in design order');
check(balt_media_center_selection('videos,events,campaigns,videos')===['campaigns','videos'],'Canonical order and no events');
check(balt_media_center_selection(['letters',['videos'],'invalid'])===['letters'],'Reject nested and unknown input');
check(balt_media_center_selection(null)===[],'Empty selection means all');
function get_theme_mod($key,$default){return $default;}
function get_transient($key){return [['id'=>'abcdefghijk','title'=>'Test video','date'=>1234567890]];}
require dirname(__DIR__).'/theme/inc/youtube-settings.php';
check(!isset(balt_media_types()['balt_video'])&&!isset(balt_media_types()['balt_podcast']),'External media not registered as CPTs');
function get_posts($args){$GLOBALS['queries'][]=$args;return [];}
function get_template_part($name,$suffix,$args){$GLOBALS['sections'][]=$args['type'];if($args['type']==='balt_video'){check($args['posts'][0]['id']==='abcdefghijk','Cached YouTube cards');check(str_contains($args['archive_url'],'UC9tMZ-dKjTnO15dpu7lga1Q'),'Channel archive URL');}}
balt_media_center_sections(['videos','letters']);
check($GLOBALS['sections']===['balt_video','balt_letter'],'Selected sections only');
check(count($GLOBALS['queries'])===1&&$GLOBALS['queries'][0]['post_type']==='balt_letter','No local video query');
foreach($GLOBALS['queries'] as $query){check($query['post_status']==='publish'&&$query['has_password']===false&&$query['numberposts']===7,'Public bounded query');}
echo "Media Center selection and public query tests passed\n";
