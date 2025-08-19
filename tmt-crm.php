<?php

/**
 * Plugin Name: TMT CRM
 * Plugin URI:  https://example.com
 * Description: Plugin quản lý khách hàng (CRM) cho WordPress: khách lẻ, khách công ty, logs, báo cáo.
 * Version:     0.1.0
 * Author:      Công ty TNHH Giải Pháp Sáng Tạo TMT Việt Nam
 * Author URI:  https://example.com
 * License:     GPL2
 * Text Domain: tmt-crm
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Autoload nếu dùng composer, hoặc require thủ công
$plugin_dir = __DIR__;

// Require file khởi động chính
require_once $plugin_dir . '/src/Plugin.php';

// Khởi động plugin
add_action('plugins_loaded', function () {
    if (class_exists('TMT\\CRM\\Plugin')) {
        TMT\CRM\Plugin::init();
    }
});
