<?php
defined('ABSPATH') || exit;

/**
 * Renders the course grid.
 * Pulls courses from WP_Query and ACF ("custom_taxonomies") automatically,
 * then applies Grade → Subject → Title sorting and outputs expected classes.
 */

if (!function_exists('bdc_ccs_get_courses')) {
    echo '<p>' . esc_html__('Course loader not available.', 'bdc-ccs') . '</p>';
    return;
}

// You may filter args via block settings in the future.
$courses = bdc_ccs_get_courses(array());

if (empty($courses)) {
    echo '<p>' . esc_html__('No courses found.', 'bdc-ccs') . '</p>';
    return;
}
?>
<section class="course-grid" id="ccGrid" aria-live="polite">
  <?php foreach ($courses as $c): ?>
    <?php
      $title   = esc_html($c['title'] ?? '');
      $subject = esc_html($c['subject'] ?? '');
      $cls     = array_map('sanitize_html_class', $c['classes'] ?? array('course-card'));
      if (!in_array('course-card', $cls, true)) $cls[] = 'course-card';
      $class_attr = esc_attr(implode(' ', $cls));
    ?>
    <article class="<?php echo $class_attr; ?>">
      <h4 class="course-title"><?php echo $title; ?></h4>
      <p class="course-subject"><?php echo $subject; ?></p>
    </article>
  <?php endforeach; ?>
</section>

<nav id="ccPagination" class="cc-pagination" aria-label="<?php echo esc_attr__('Courses pagination', 'bdc-ccs'); ?>"></nav>
