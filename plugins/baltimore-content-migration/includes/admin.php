<?php
namespace Baltimore\Migration;
if (!defined('ABSPATH')) exit;
function menu(): void { add_management_page('Baltimore Content Migration','Baltimore Content Migration','manage_options',PAGE,__NAMESPACE__.'\\screen'); }
function old_active(): array {
    require_once ABSPATH.'wp-admin/includes/plugin.php';
    $old=['baltimore-demo-news/baltimore-demo-news.php','baltimore-demo-policies/baltimore-demo-policies.php','baltimore-live-policy-demo/baltimore-live-policy-demo.php','baltimore-media-center-demo/baltimore-media-center-demo.php','baltimore-ministry-import/baltimore-ministry-import.php'];
    return array_values(array_filter($old,static fn($p)=>is_plugin_active($p)||is_plugin_active_for_network($p)));
}
function screen(): void {
    if(!current_user_can('manage_options')) return;
    $active=old_active(); $log=get_transient('balt_migration_log_'.get_current_user_id());
    $sections=balt_demo_policies_categories(); $counts=array_count_values(array_column(inventory(),'section_slug'));
    ?>
    <div class="wrap"><h1>Baltimore Content Migration</h1>
    <p>Permanent native WordPress content. Activation, deactivation and deletion of this plugin do not change imported records. Migrated content has no cleanup action.</p>
    <?php if($active): ?><div class="notice notice-warning"><p>Deactivate the legacy demo/import plugins before applying changes. Do not run their Remove/Cleanup buttons. Preview is still available.</p></div><?php endif; ?>
    <?php if(is_array($log)): ?><details open><summary><strong>Last run report (<?php echo esc_html((string)count($log)); ?> messages)</strong></summary><div style="max-height:420px;overflow:auto;background:white;padding:12px;"><ul><?php foreach($log as $line): ?><li><?php echo esc_html($line); ?></li><?php endforeach; ?></ul></div></details><?php endif; ?>
    <p><a class="button" href="<?php echo esc_url(admin_url('tools.php?page=baltimore-demo-content')); ?>">Demo Content Manager</a></p><h2>Policy catalog: 163 records</h2><p>Preview matches the current database. Apply adds missing source metadata to existing records and creates missing documents as empty drafts. It does not replace policy wording, change existing taxonomy assignments, publish drafts, or rename existing folders. The audit IDs bundled in the catalog are reference only.</p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('baltimore_migration_run'); ?><input type="hidden" name="action" value="baltimore_migration_run"><input type="hidden" name="collection" value="policies">
    <?php foreach($sections as $slug=>$record): ?><label style="display:block;margin:8px 0;"><input type="checkbox" name="sections[]" value="<?php echo esc_attr($slug); ?>" checked> <?php echo esc_html($record[0].' ('.($counts[$slug]??0).')'); ?></label><?php endforeach; ?>
    <p><button class="button" name="mode" value="preview">Preview catalog</button> <button class="button button-primary" name="mode" value="apply" <?php disabled((bool)$active); ?>>Create missing drafts / record sources</button></p></form>
    <?php live_form(); ?>
    <hr><h2>Ministries &amp; Offices: 35 records / 10 groups</h2>
    <p>Imports the legacy menu and selected related pages as permanent ministry records with source URLs and provisional group assignments. Existing records, including drafts and trashed records, are never overwritten, regrouped or republished. Full page bodies and images are not included.</p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('baltimore_migration_run'); ?><input type="hidden" name="action" value="baltimore_migration_run"><input type="hidden" name="collection" value="ministries">
    <?php if(staging()): ?><p><label><input type="checkbox" name="publish_ministries" value="1"> Publish newly created staging placeholders so the Ministries archive is populated (review and replace placeholder content before launch).</label></p><?php else: ?><p>New records are drafts outside staging.</p><?php endif; ?>
    <p><button class="button" name="mode" value="preview">Preview ministries</button> <button class="button button-primary" name="mode" value="apply" <?php disabled((bool)$active); ?>>Import missing ministries</button></p></form>

    <hr><h2>Legacy fictional fixtures</h2><p>Optional staging-only recovery. Existing posts, images, terms and editorial changes are left alone. Missing fixture posts are restored as drafts; unavailable historical CPTs are skipped. These are NOT live Archdiocese content.</p>
    <?php if(staging()): foreach(['media'=>'Media Center (28 fixtures)','news'=>'News (18 fixtures)'] as $key=>$label): ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin:12px 0;">
    <?php wp_nonce_field('baltimore_migration_run'); ?><input type="hidden" name="action" value="baltimore_migration_run"><input type="hidden" name="collection" value="<?php echo esc_attr($key); ?>"><strong><?php echo esc_html($label); ?></strong> <button class="button" name="mode" value="preview">Preview</button> <button class="button" name="mode" value="apply" <?php disabled((bool)$active); ?>>Restore missing drafts</button></form>
    <?php endforeach; else: ?><p>Fixture recovery disabled outside staging.</p><?php endif; ?>
    <h2>Next migration stages</h2><p>Policy attachment/media copying, selected live pages, recent news, current events, videos, podcasts, and other content are not included in this version. Original fiscal mockup text and original live policy catalog are retained in the bundled fixture data.</p></div>
    <?php
}
function handle(): void {
    if(!current_user_can('manage_options')) wp_die('Permission denied.','',['response'=>403]);
    check_admin_referer('baltimore_migration_run');
    $mode=isset($_POST['mode'])&&is_string($_POST['mode'])?sanitize_key(wp_unslash($_POST['mode'])):'';
    $collection=isset($_POST['collection'])&&is_string($_POST['collection'])?sanitize_key(wp_unslash($_POST['collection'])):'';
    if(!in_array($mode,['preview','apply'],true)||!in_array($collection,['policies','media','news','live-policies','ministries'],true)) wp_die('Invalid request.');
    $dry=$mode==='preview';
    if(!$dry&&old_active()) wp_die('Deactivate legacy demo/import plugins first.');
    $lock='balt_migration_running'; $acquired=false;
    if(!$dry) {
        // Atomic unique option prevents simultaneous applies. No automatic stale-lock takeover.
        $acquired=add_option($lock,time(),'','no');
        if(!$acquired) wp_die('An import is already running, or a previous run stopped unexpectedly. Check its results before clearing the balt_migration_running option.');
    }
    try {
        $sections=isset($_POST['sections'])&&is_array($_POST['sections'])?array_map('sanitize_key',array_filter(wp_unslash($_POST['sections']),'is_string')):[];
        if($collection==='live-policies') {
            if($dry) {
                delete_transient(live_slot());
                $section=isset($_POST['section'])&&is_string($_POST['section'])?sanitize_key(wp_unslash($_POST['section'])):'';
                $start=isset($_POST['start'])&&is_scalar($_POST['start'])?absint($_POST['start']):1;
                $preview=live_preview($section,max(0,$start-1));
                set_transient(live_slot(),$preview,HOUR_IN_SECONDS);
                $log=['Fetched '.count($preview['rows']).' records for review. No policy records changed.'];
            } else {
                $preview=get_transient(live_slot());
                $token=isset($_POST['token'])&&is_string($_POST['token'])?sanitize_text_field(wp_unslash($_POST['token'])):'';
                if(!is_array($preview)||!hash_equals($preview['token'],$token))throw new \RuntimeException('Preview expired or changed; fetch again.');
                $ids=isset($_POST['ids'])&&is_array($_POST['ids'])?array_map('absint',array_filter($_POST['ids'],'is_scalar')):[];
                $log=live_apply($preview,$ids);
                // Keep batch navigation; invalidate the token and mark applied previews stale.
                $preview['token']=wp_generate_uuid4();
                foreach($preview['rows'] as &$entry)if(isset($entry['id'])&&in_array((int)$entry['id'],$ids,true))$entry['error']='Attempted import. See last run report; fetch this batch again to verify.';
                unset($entry);set_transient(live_slot(),$preview,HOUR_IN_SECONDS);
            }
        } elseif($collection==='ministries') {
            $publish=isset($_POST['publish_ministries']) && $_POST['publish_ministries']==='1';
            $log=ministry_catalog($dry,$publish);
        } else $log=$collection==='policies'?policy_catalog($sections,$dry):fixture_recovery($collection,$dry);
        array_unshift($log,$dry?'PREVIEW: no content writes.':'APPLY: non-destructive migration.');
    } catch(\Throwable $e) { $log=['Stopped: '.$e->getMessage(),'A previous part of an apply may have completed; preview again before retrying.']; }
    finally { if($acquired) delete_option($lock); }
    set_transient('balt_migration_log_'.get_current_user_id(),$log,DAY_IN_SECONDS);
    wp_safe_redirect(admin_url('tools.php?page='.PAGE)); exit;
}
