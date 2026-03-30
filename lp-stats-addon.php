<?php
/*
Plugin Name: LearnPress Stats Dashboard
Description: Thống kê LearnPress (Course, Student, Completed)
Version: 1.0
Author: Your Name
*/
function lp_get_stats() {
    global $wpdb;

    // Tổng số khóa học
    $total_courses = $wpdb->get_var("
        SELECT COUNT(ID) FROM {$wpdb->posts}
        WHERE post_type = 'lp_course' AND post_status = 'publish'
    ");

    // Tổng số học viên đã đăng ký
    $total_students = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_id)
        FROM {$wpdb->prefix}learnpress_user_items
        WHERE item_type = 'lp_course'
    ");

    // Số khóa học hoàn thành
    $completed_courses = $wpdb->get_var("
        SELECT COUNT(*)
        FROM {$wpdb->prefix}learnpress_user_items
        WHERE status = 'completed' AND item_type = 'lp_course'
    ");

    return [
        'courses' => $total_courses,
        'students' => $total_students,
        'completed' => $completed_courses
    ];
}
function lp_stats_dashboard_widget() {
    $stats = lp_get_stats();

    echo "<ul>";
    echo "<li><strong>Tổng khóa học:</strong> {$stats['courses']}</li>";
    echo "<li><strong>Tổng học viên:</strong> {$stats['students']}</li>";
    echo "<li><strong>Khóa học hoàn thành:</strong> {$stats['completed']}</li>";
    echo "</ul>";
}

function lp_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'lp_stats_widget',
        'LearnPress Statistics',
        'lp_stats_dashboard_widget'
    );
}
add_action('wp_dashboard_setup', 'lp_add_dashboard_widget');
function lp_stats_shortcode() {
    $stats = lp_get_stats();

    ob_start();
    ?>
    <div class="lp-stats">
        <p><strong>Tổng khóa học:</strong> <?php echo $stats['courses']; ?></p>
        <p><strong>Tổng học viên:</strong> <?php echo $stats['students']; ?></p>
        <p><strong>Khóa học hoàn thành:</strong> <?php echo $stats['completed']; ?></p>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('lp_total_stats', 'lp_stats_shortcode');