<?php
class LP_CE_Notification {
    public function __construct() {
        add_action('wp_body_open', array($this, 'display_notification'));
    }

    public function display_notification() {

        if ( is_singular( 'lp_course' ) ) {
            $message = is_user_logged_in() 
                ? "Chào <strong>" . wp_get_current_user()->display_name . "</strong>, bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?" 
                : "Đăng nhập để lưu tiến độ học tập!";

            // Thêm position: relative và z-index để chắc chắn nó hiện lên trên cùng
            echo '<div id="lp-custom-bar" style="background: #2c3e50; color: #fff; text-align: center; padding: 15px; border-bottom: 3px solid #ff8c00; position: relative; z-index: 9999; width: 100%;">';
            echo $message;
            echo '</div>';
        }
    }
}