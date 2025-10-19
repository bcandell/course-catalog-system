<?php
defined('ABSPATH') || exit;
?>
<aside class="course-catalog-sidebar" id="ccSidebar" aria-hidden="true">
  <button type="button" class="cc-close" aria-controls="ccSidebar" aria-label="<?php echo esc_attr__('Close filters', 'bdc-ccs'); ?>">
    <?php echo esc_html__('Close', 'bdc-ccs'); ?>
  </button>

  <section class="filter-group" data-taxonomy="subject">
    <h3 id="hdr-subject">
      <button type="button" aria-expanded="false" aria-controls="list-subject">
        <?php echo esc_html__('Subject', 'bdc-ccs'); ?>
      </button>
    </h3>
    <ul id="list-subject">
      <li><label><input type="checkbox" name="subject" value="math"> <span><?php echo esc_html__('Math', 'bdc-ccs'); ?></span></label></li>
      <li>
        <label><input type="checkbox" name="subject" value="science"> <span><?php echo esc_html__('Science', 'bdc-ccs'); ?></span></label>
        <ul class="sub-term-list">
          <li><label><input type="checkbox" name="subject" value="biology"> <span><?php echo esc_html__('Biology', 'bdc-ccs'); ?></span></label></li>
        </ul>
      </li>
    </ul>
  </section>
</aside>
