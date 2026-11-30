<?php
/**
 * Uninstall routine for In9 Cookies & LGPD Privacy Manager.
 *
 * Removes plugin options from the database when uninstalled via WordPress admin.
 */

declare(strict_types=1);

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('in9_cookies_settings');
