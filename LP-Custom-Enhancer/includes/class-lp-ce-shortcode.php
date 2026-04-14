<?php
class LP_CE_Shortcode {
    public function __construct() {
        add_shortcode('lp_course_info', array($this, 'render_course_info'));
    }

    public function render_course_info($atts) {
        $atts = shortcode_atts(array('id' => get_the_ID()), $atts);
        $course_id = $atts['id'];

        if (!function_exists('learn_press_get_course')) return "LearnPress chưa được cài đặt.";

        $course = learn_press_get_course($course_id);
        if (!$course) return "Khóa học không tồn tại.";

        $lessons = count($course->get_items(LP_LESSON_CPT));
        $duration = $course->get_data('duration');
        $user = learn_press_get_current_user();
        
        $status = "Chưa đăng ký";
        if ($user->has_finished_course($course_id)) $status = "Đã hoàn thành";
        elseif ($user->has_enrolled_course($course_id)) $status = "Đã đăng ký";

        ob_start();
        ?>
        <div class="lp-stats-box" style="border: 2px solid #eee; padding: 20px; border-radius: 10px;">
            <h3>📊 Thống kê khóa học</h3>
            <ul>
                <li>Số bài học: <?php echo $lessons; ?></li>
                <li>Thời gian: <?php echo $duration; ?></li>
                <li>Trạng thái: <strong><?php echo $status; ?></strong></li>
            </ul>
        </div>
        <?php
        return ob_get_clean();
    }
}