<?php
/**
 * Plugin Name: Baltimore Content Migration
 * Description: Non-destructive migration catalog and legacy fixture recovery for the Archdiocese of Baltimore.
 * Version: 1.4.0
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: Diocesan
 */
namespace Baltimore\Migration;
if (!defined('ABSPATH')) exit;
const ROOT = __DIR__;
const PAGE = 'baltimore-content-migration';
const TYPE = 'balt_policy';
const TAX = 'balt_policy_category';
const KEY = '_balt_migration_key';
const SOURCE = '_balt_migration_source_url';
const STATUSES = ['publish','draft','pending','private','future','trash','inherit','auto-draft'];
require_once ROOT.'/includes/fixtures.php';
require_once ROOT.'/includes/policies.php';
require_once ROOT.'/includes/recovery.php';
require_once ROOT.'/includes/live-policies.php';
require_once ROOT.'/includes/ministries.php';
require_once ROOT.'/includes/admin.php';
// No activation, deactivation or uninstall data operations. All work is explicit.
add_action('admin_menu', __NAMESPACE__.'\\menu');
add_action('admin_post_baltimore_migration_run', __NAMESPACE__.'\\handle');

require_once ROOT.'/includes/demo.php';
