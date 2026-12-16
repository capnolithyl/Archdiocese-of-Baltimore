<?php
namespace Baltimore\Migration;
if (!defined('ABSPATH')) exit;
const LIVE_BATCH = 5;
const LIVE_HASH = '_balt_migration_body_hash';
function live_slot(): string { return 'balt_live_policy_preview_'.get_current_user_id(); }
function live_url_allowed(string $url): bool {
    $p=wp_parse_url($url);
    return is_array($p)&&($p['scheme']??'')==='https'&&in_array(strtolower($p['host']??''),['policy.archbalt.org','www.policy.archbalt.org'],true)&&!isset($p['user'])&&!isset($p['pass'])&&!isset($p['port']);
}
function live_fetch(string $url,bool $pdf=false): string {
    // Only fixed catalog destinations; each redirect independently validated.
    for($i=0;$i<4;$i++) {
        if(!live_url_allowed($url)) throw new \RuntimeException('Unexpected source host.');
        $args=['timeout'=>7,'redirection'=>0,'limit_response_size'=>$pdf?1024:4000000,'headers'=>$pdf?['Range'=>'bytes=0-1023']:[]];
        $res=wp_safe_remote_get($url,$args);
        if(is_wp_error($res)) throw new \RuntimeException($res->get_error_message());
        $status=wp_remote_retrieve_response_code($res);
        if(in_array($status,[301,302,303,307,308],true)) { $location=wp_remote_retrieve_header($res,'location'); if(!is_string($location)||$location==='')throw new \RuntimeException('Redirect without a location.'); $url=\WP_Http::make_absolute_url($location,$url); continue; }
        if(!in_array($status,$pdf?[200,206]:[200],true)) throw new \RuntimeException('Source HTTP '.$status);
        $body=wp_remote_retrieve_body($res);
        if($pdf) { if(!str_starts_with($body,'%PDF-')) throw new \RuntimeException('Source did not return a PDF.'); return $body; }
        if(strlen($body)>=4000000) throw new \RuntimeException('Source exceeds extraction limit.');
        if(!str_contains(strtolower((string)wp_remote_retrieve_header($res,'content-type')),'html')) throw new \RuntimeException('Expected HTML.');
        return $body;
    }
    throw new \RuntimeException('Too many source redirects.');
}
function live_class(string $c): string { return "contains(concat(' ',normalize-space(@class),' '),' ".$c." ')"; }
function live_inner(\DOMNode $n): string { $s=''; foreach($n->childNodes as $c) $s.=$n->ownerDocument->saveHTML($c); return $s; }
function live_heading_code(string $s,string $code): bool {
    $pattern=str_starts_with($code,'appendix-')?'appendix\s+'.preg_quote(substr($code,9),'~'):preg_quote($code,'~');
    return (bool)preg_match('~^\s*'.$pattern.'(?![\d.]|\w)~iu',$s);
}
function live_clean_markup(string $s): string { return wp_kses_post($s); }
function live_block(\DOMNode $node): string {
    if($node instanceof \DOMText) { $text=trim($node->textContent); return $text===''?'':'<!-- wp:paragraph --><p>'.esc_html($text).'</p><!-- /wp:paragraph -->'; }
    if(!($node instanceof \DOMElement)) return '';
    $tag=strtolower($node->tagName); $inner=live_clean_markup(live_inner($node));
    // Simple paragraphs/headings become native blocks. Complex formatting remains editable in Classic blocks.
    if($tag==='p' && !$node->hasAttribute('id') && !$node->hasAttribute('class') && !preg_match('~<(?:img|table|div|figure|ul|ol|iframe|h[1-6])\b~i',$inner)) {
        $style=$node->getAttribute('style');
        if($style===''||preg_match('~^\s*margin-left:\s*75px;?\s*$~i',$style)) return trim($inner)===''?'':'<!-- wp:paragraph --><p>'.$inner.'</p><!-- /wp:paragraph -->';
    }
    if(preg_match('~^h([1-6])$~',$tag,$m)&&!$node->hasAttribute('id')&&!$node->hasAttribute('class')) {
        $level=max(2,(int)$m[1]-1); $attrs=$level===2?'':' '.wp_json_encode(['level'=>$level]);
        return '<!-- wp:heading'.$attrs.' --><h'.$level.' class="wp-block-heading">'.$inner.'</h'.$level.'><!-- /wp:heading -->';
    }
    if($tag==='hr') return '<!-- wp:separator --><hr class="wp-block-separator has-alpha-channel-opacity"/><!-- /wp:separator -->';
    if(in_array($tag,['div','section'],true)&&!$node->hasAttributes()) { $blocks=[];foreach($node->childNodes as $child) if($b=live_block($child))$blocks[]=$b;return implode("\n\n",$blocks); }
    $html=live_clean_markup($node->ownerDocument->saveHTML($node));
    return trim($html)===''?'':'<!-- wp:freeform -->'.$html.'<!-- /wp:freeform -->';
}
function live_extract(string $html,array $r): array {
    if(!class_exists('DOMDocument')) throw new \RuntimeException('PHP DOM extension is required.');
    $dom=new \DOMDocument(); $old=libxml_use_internal_errors(true);
    try { if(!$dom->loadHTML('<?xml encoding="UTF-8">'.$html,LIBXML_NONET)) throw new \RuntimeException('Invalid HTML.'); } finally {libxml_clear_errors();libxml_use_internal_errors($old);}
    $xp=new \DOMXPath($dom); $nodes=$xp->query('//*[@id="infinite-page-wrapper"]//*[ '.live_class('infinite-content-area').' ]');
    if($nodes->length!==1) throw new \RuntimeException('Expected one legacy policy content container; manual review required.');
    $area=$nodes->item(0);
    // Fail closed on content requiring special handling, not silently omit embedded documents.
    if($xp->query('.//iframe|.//object|.//embed|.//form|.//video|.//audio',$area)->length) throw new \RuntimeException('Embedded document or form requires manual review.');
    $remove=$xp->query('.//script|.//style|.//noscript|.//*['.live_class('pdfprnt-buttons').' or '.live_class('swp-hidden-panel-wrap').' or '.live_class('swp-content-locator').' or '.live_class('swp_social_panel').']',$area);
    foreach(iterator_to_array($remove) as $n) if($n->parentNode)$n->parentNode->removeChild($n);
    // Reject page-builder-only content outside the verified body.
    foreach($xp->query('//*[@id="infinite-page-wrapper"]//*['.live_class('gdlr-core-page-builder-body').']') as $builder) if(trim($builder->textContent)!==''||$xp->query('.//img|.//iframe|.//a',$builder)->length) throw new \RuntimeException('Additional page-builder content needs manual review.');
    $headings=$xp->query('.//h1|.//h2|.//h3|.//h4|.//h5|.//h6',$area);
    $matching=null; foreach($headings as $h) if(live_heading_code($h->textContent,$r['code'])) {$matching=$h;break;}
    if(!$matching) throw new \RuntimeException('Source heading does not match catalog number; manual review required.');
    // Appendix pages may begin with a repeated appendix navigation index. Preserve it unless its exact structure is recognized.
    if($r['kind']==='appendix' && $matching->parentNode===$area) {
        $before=[];for($n=$area->firstChild;$n&&$n!==$matching;$n=$n->nextSibling)$before[]=$n;
        $safe=true;$hasIndex=false;foreach($before as $n){if($n instanceof \DOMText){if(trim($n->textContent)!=='')$safe=false;continue;}if(!($n instanceof \DOMElement))continue;$tag=strtolower($n->tagName);if($tag==='hr')continue;if(preg_match('/^h[1-6]$/',$tag)&&strtoupper(trim($n->textContent))==='APPENDICES'){$hasIndex=true;continue;}if($tag==='ol'||$tag==='ul'){foreach($xp->query('.//a',$n) as $a)if(!str_contains($a->getAttribute('href'),'/appendices/appendix-'))$safe=false; if(!$xp->query('.//a',$n)->length)$safe=false;continue;}$safe=false;}
        if($safe&&$hasIndex)foreach($before as $n)$area->removeChild($n);
    }
    // Resolve legacy relative links/images before sanitizing; no remote embeds or scripts.
    foreach($xp->query('.//a[@href]|.//img[@src]',$area) as $n) { $attr=$n->tagName==='a'?'href':'src';$url=trim($n->getAttribute($attr));if($url!==''&&!str_starts_with($url,'#'))$n->setAttribute($attr,\WP_Http::make_absolute_url($url,$r['source_url'])); }
    foreach($xp->query('.//img',$area) as $n) { $n->removeAttribute('srcset');$n->removeAttribute('sizes'); }
    $blocks=[];foreach($area->childNodes as $n)if($b=live_block($n))$blocks[]=$b;
    $body=implode("\n\n",$blocks);
    if(preg_match('~\[(?:gdlr|gravityform|gallery|pdf|embed|vc_|wpforms)[a-z0-9_-]*(?:\s|\])~i',$body))throw new \RuntimeException('Legacy shortcode requires manual review.');
    if(trim(wp_strip_all_tags($body))===''||strlen($body)<60)throw new \RuntimeException('Extracted document is empty.');
    // Keep source resources separate, only explicit sidebar Additional Resources lists.
    $resources=[];foreach($xp->query('//*[@id="infinite-page-wrapper"]//*['.live_class('infinite-sidebar-area').']//*[self::h3 or self::h4 or self::h5 or self::h6]') as $h){if(strcasecmp(trim($h->textContent),'Additional Resources')!==0)continue;$container=$h->parentNode;foreach($xp->query('.//ul//a[@href]|.//ol//a[@href]',$container) as $a){$url=esc_url_raw(\WP_Http::make_absolute_url($a->getAttribute('href'),$r['source_url']));$title=trim($a->textContent);if($title&&preg_match('~^https?://~i',$url))$resources[$url]=['title'=>$title,'url'=>$url,'target'=>''];}}
    return ['body'=>$body,'resources'=>array_values($resources),'notice'=>'HTML policy; links remain at original destinations.'];
}
function live_snapshot($p): string { return hash('sha256',serialize([$p->post_title,$p->post_content,$p->post_excerpt,$p->post_status,$p->post_name,$p->post_parent,$p->post_modified_gmt,get_post_meta($p->ID,KEY,true),get_post_meta($p->ID,SOURCE,true),function_exists('get_field')?get_field('balt_policy_resources',$p->ID):null])); }
function live_preview(string $section,int $offset): array {
    $rows=array_values(array_filter(inventory(),fn($r)=>$r['section_slug']===$section));
    if(!$rows||$offset<0||$offset>=count($rows))throw new \RuntimeException('Invalid section or batch.');
    $terms=get_terms(['taxonomy'=>TAX,'hide_empty'=>false]);if(is_wp_error($terms))throw new \RuntimeException($terms->get_error_message());
    $roots=term_candidates($terms,0,[$rows[0]['section']],[$section]);if(count($roots)!==1)throw new \RuntimeException('Run the catalog importer first; category missing or ambiguous.');
    $root=(int)$roots[0]->term_id;$posts=get_posts(['post_type'=>TYPE,'post_status'=>STATUSES,'posts_per_page'=>-1,'suppress_filters'=>true]);
    $assign=[];foreach($posts as $p){$a=wp_get_object_terms($p->ID,TAX,['fields'=>'ids']);if(is_wp_error($a))throw new \RuntimeException($a->get_error_message());$assign[$p->ID]=$a;}
    $out=[];foreach(array_slice($rows,$offset,LIVE_BATCH) as $r){$entry=['title'=>$r['title'],'url'=>$r['source_url'],'key'=>policy_key($r),'source_type'=>$r['source_type']];try{
        $matches=policy_matches($r,$root,$posts,$terms,$assign);if(count($matches)!==1)throw new \RuntimeException('Missing or ambiguous record. Run catalog preview first.');
        $p=$matches[0];$id=(int)$p->ID;if(!current_user_can('edit_post',$id)||!in_array($p->post_status,['publish','draft','pending','private','future'],true))throw new \RuntimeException('Record status or permissions prohibit import.');
        if(get_post_meta($id,KEY,true)!==policy_key($r)||normalized_source((string)get_post_meta($id,SOURCE,true))!==normalized_source($r['source_url']))throw new \RuntimeException('Source identity not recorded. Run Create missing drafts / record sources first.');
        if($r['source_type']==='pdf'){live_fetch($r['source_url'],true);$data=['body'=>'<!-- wp:paragraph --><p><a href="'.esc_url($r['source_url']).'">'.esc_html($r['title'].' (PDF)').'</a></p><!-- /wp:paragraph -->','resources'=>[['title'=>$r['title'].' (PDF)','url'=>$r['source_url'],'target'=>'']],'notice'=>'PDF source verified; linked only, not yet copied to Media Library.'];}else{$data=live_extract(live_fetch($r['source_url']),$r);}
        $entry=array_merge($entry,$data,['id'=>$id,'snapshot'=>live_snapshot($p),'old'=>$p->post_content,'status'=>$p->post_status]);
        $entry['same']=$p->post_content===$data['body']; $entry['old_resources']=function_exists('get_field')?get_field('balt_policy_resources',$id):null; $entry['empty']=trim($p->post_content)==='';
        $entry['demo']=str_contains($p->post_content,'DEMO CONTENT')||str_contains($p->post_content,'DEMO ONLY'); // Informational only; explicit selection required for all nonempty bodies.
    }catch(\Throwable $e){$entry['error']=$e->getMessage();}$out[]=$entry;}
    return ['token'=>wp_generate_uuid4(),'section'=>$section,'offset'=>$offset,'total'=>count($rows),'rows'=>$out];
}
function live_apply(array $preview,array $ids): array {
    $log=[];foreach($preview['rows'] as $e){if(isset($e['error'])||!in_array((int)$e['id'],$ids,true))continue;$id=(int)$e['id'];try{
        $p=get_post($id);if(!$p||$p->post_type!==TYPE||!current_user_can('edit_post',$id)||live_snapshot($p)!==$e['snapshot']||get_post_meta($id,KEY,true)!==$e['key'])throw new \RuntimeException('Record changed since preview. Preview again.');
        if($p->post_content===$e['body']){$log[]='Unchanged #'.$id.': '.$e['title'];continue;}
        // Durable exact backup, independent of revision retention. Never delete posts or attachments.
        $backup=['date'=>gmdate('c'),'body'=>$p->post_content,'excerpt'=>$p->post_excerpt,'resources'=>function_exists('get_field')?get_field('balt_policy_resources',$id):null];
        if(!add_post_meta($id,'_balt_migration_policy_backup',wp_slash(wp_json_encode($backup,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)),false))throw new \RuntimeException('Backup failed; no content written.');
        $update=['ID'=>$id,'post_content'=>$e['body']];if(str_starts_with($p->post_excerpt,'Demo content only:')||$p->post_excerpt==='Staging demo record. Consult the official source for approved wording.')$update['post_excerpt']='';
        $result=wp_update_post(wp_slash($update),true);if(is_wp_error($result)||!$result)throw new \RuntimeException(is_wp_error($result)?$result->get_error_message():'Post update failed.');
        $saved=get_post($id);if($saved->post_content!==$e['body'])throw new \RuntimeException('WordPress altered saved content; inspect record and backup.');
        update_post_meta($id,LIVE_HASH,hash('sha256',$saved->post_content));update_post_meta($id,'_balt_migration_state',($e['source_type']??'html')==='pdf'?'official_pdf_linked':'official_body_imported');update_post_meta($id,'_balt_migration_imported_at',gmdate('c'));
        // Resource collection stays separate, with candidates available for the attachment phase.
        update_post_meta($id,'_balt_migration_resource_candidates',wp_slash(wp_json_encode($e['resources'],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)));
        $log[]='Imported #'.$id.' ('.$saved->post_status.'): '.$e['title'].'; '.count($e['resources']).' sidebar resource candidates recorded.';
    }catch(\Throwable $x){$log[]='Skipped / inspect #'.$id.': '.$x->getMessage();}}
    return $log?:['No records selected.'];
}
function live_form(): void {
    $preview=get_transient(live_slot());$sections=balt_demo_policies_categories();$section=is_array($preview)?$preview['section']:'information-technology';$offset=is_array($preview)?$preview['offset']:0;
    ?><hr><h2>Official policy bodies</h2><p>Fetch the legacy site in batches of <?php echo LIVE_BATCH; ?>. Review the extracted text and explicitly select any nonempty record you want replaced. Existing published records remain published; drafts stay drafts. Complex markup uses Classic blocks. Resources and media are not copied yet.</p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><?php wp_nonce_field('baltimore_migration_run'); ?><input type="hidden" name="action" value="baltimore_migration_run"><input type="hidden" name="collection" value="live-policies"><label>Section <select name="section"><?php foreach($sections as $s=>$v): ?><option value="<?php echo esc_attr($s); ?>" <?php selected($section,$s); ?>><?php echo esc_html($v[0]); ?></option><?php endforeach; ?></select></label> <label>Start at record (1-based) <input type="number" name="start" min="1" max="45" value="<?php echo esc_attr((string)($offset+1)); ?>"></label> <button class="button" name="mode" value="preview">Fetch &amp; preview</button></form>
    <?php if(is_array($preview)): ?><h3><?php echo esc_html($sections[$section][0].' — '.($offset+1).'–'.min($offset+LIVE_BATCH,$preview['total']).' of '.$preview['total']); ?></h3><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><?php wp_nonce_field('baltimore_migration_run'); ?><input type="hidden" name="action" value="baltimore_migration_run"><input type="hidden" name="collection" value="live-policies"><input type="hidden" name="token" value="<?php echo esc_attr($preview['token']); ?>">
    <?php foreach($preview['rows'] as $e): ?><div style="background:white;border:1px solid #ccc;padding:12px;margin:10px 0"><strong><?php echo esc_html($e['title']); ?></strong> · <a href="<?php echo esc_url($e['url']); ?>" target="_blank" rel="noopener">Original</a><?php if(isset($e['error'])): ?><p style="color:#a00"><?php echo esc_html($e['error']); ?></p><?php else: ?><p>#<?php echo (int)$e['id']; ?> (<?php echo esc_html($e['status']); ?>) · <?php echo esc_html($e['same']?'Already identical':($e['empty']?'Empty':($e['demo']?'Contains demo marker; review before replacement':'Existing content; review carefully'))); ?> · <?php echo esc_html($e['notice']); ?></p><details><summary>Review proposed body (HTML/block markup)</summary><textarea readonly rows="12" style="width:100%" spellcheck="false"><?php echo esc_textarea($e['body']); ?></textarea></details><details><summary>Review current body</summary><textarea readonly rows="6" style="width:100%" spellcheck="false"><?php echo esc_textarea($e['old']); ?></textarea></details><details><summary><?php echo count($e['resources']); ?> sidebar resource candidates (not yet imported)</summary><ul><?php foreach($e['resources'] as $link): ?><li><a href="<?php echo esc_url($link['url']); ?>" target="_blank" rel="noopener"><?php echo esc_html($link['title']); ?></a></li><?php endforeach; ?></ul></details><?php if(!empty($e['old_resources'])): ?><p>Existing ACF resources retained; review for demo placeholders in the attachment phase.</p><?php endif; ?><?php if(!$e['same']): ?><label><input type="checkbox" name="ids[]" value="<?php echo (int)$e['id']; ?>" <?php checked($e['empty']); ?>> Import this reviewed body<?php echo $e['empty']?'':' (replace existing text; backup saved)'; ?></label><?php endif; ?><?php endif; ?></div><?php endforeach; ?>
    <button class="button button-primary" name="mode" value="apply" <?php disabled((bool)old_active()); ?>>Import selected policy bodies</button></form><?php if($offset+LIVE_BATCH<$preview['total']): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin-top:10px"><?php wp_nonce_field('baltimore_migration_run'); ?><input type="hidden" name="action" value="baltimore_migration_run"><input type="hidden" name="collection" value="live-policies"><input type="hidden" name="section" value="<?php echo esc_attr($section); ?>"><input type="hidden" name="start" value="<?php echo (int)($offset+LIVE_BATCH+1); ?>"><button class="button" name="mode" value="preview">Preview next batch</button></form><?php endif; endif;
}
