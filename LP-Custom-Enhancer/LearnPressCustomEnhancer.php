<?php
/**
 * Plugin Name: LP Custom Enhancer
 * Description: Plugin tùy biến LearnPress
 * Version: 1.0
 * Author: Nguyễn Thị Xuân Hoa 
 */
if (!defined('ABSPATH')) exit;

// Định nghĩa hằng số để dễ quản lý đường dẫn
define('LP_CE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LP_CE_PLUGIN_URL', plugin_dir_url(__FILE__));

// Nạp các tệp thành phần từ thư mục includes
require_once LP_CE_PLUGIN_DIR . 'includes/class-lp-ce-notification.php';
require_once LP_CE_PLUGIN_DIR . 'includes/class-lp-ce-shortcode.php';
require_once LP_CE_PLUGIN_DIR . 'includes/class-lp-ce-assets.php';

// Khởi tạo các chức năng
add_action('plugins_loaded', function() {
    new LP_CE_Notification();
    new LP_CE_Shortcode();
    new LP_CE_Assets();
});