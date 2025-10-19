<?php
defined('ABSPATH') || exit;

/**
 * Build CSS classes from ACF "custom_taxonomies" structure.
 * @param array $custom_taxonomies
 * @return array class list (e.g., ['term-math','subterm-algebra'])
 */
if (!function_exists('bdc_ccs_build_classes_from_custom_taxonomies')) {
    function bdc_ccs_build_classes_from_custom_taxonomies($custom_taxonomies) {
        $classes = array();

        if (empty($custom_taxonomies) || !is_array($custom_taxonomies)) {
            return $classes;
        }

        foreach ($custom_taxonomies as $taxonomy_group) {
            if (!is_array($taxonomy_group)) continue;

            $term_name = isset($taxonomy_group['term_name']) ? sanitize_title($taxonomy_group['term_name']) : '';
            if ($term_name) {
                $classes[] = 'term-' . $term_name;
            }
            if (!empty($taxonomy_group['sub_terms']) && is_array($taxonomy_group['sub_terms'])) {
                foreach ($taxonomy_group['sub_terms'] as $sub_term) {
                    if (!is_array($sub_term)) continue;
                    $sub_name = isset($sub_term['sub_term_name']) ? sanitize_title($sub_term['sub_term_name']) : '';
                    if ($sub_name) {
                        $classes[] = 'subterm-' . $sub_name;
                    }
                }
            }
        }
        return array_unique($classes);
    }
}

/**
 * Attempt to infer a subject label from ACF "custom_taxonomies" or WP taxonomy "subject".
 * @param int $post_id
 * @param array $custom_taxonomies
 * @return string
 */
if (!function_exists('bdc_ccs_infer_subject_label')) {
    function bdc_ccs_infer_subject_label($post_id, $custom_taxonomies) {
        // Prefer ACF: find a group whose taxonomy_text mentions "subject"
        if (is_array($custom_taxonomies)) {
            foreach ($custom_taxonomies as $taxonomy_group) {
                if (!is_array($taxonomy_group)) continue;
                $taxonomy_text = strtolower(trim($taxonomy_group['taxonomy_text'] ?? ''));
                if ($taxonomy_text && (strpos($taxonomy_text, 'subject') !== false)) {
                    // Prefer first sub-term label, else main term
                    if (!empty($taxonomy_group['sub_terms'][0]['sub_term_name'])) {
                        return (string)$taxonomy_group['sub_terms'][0]['sub_term_name'];
                    }
                    if (!empty($taxonomy_group['term_name'])) {
                        return (string)$taxonomy_group['term_name'];
                    }
                }
            }
        }

        // Fallback: try real WP taxonomy "subject"
        $tx = function_exists('get_the_terms') ? get_the_terms($post_id, 'subject') : false;
        if (!is_wp_error($tx) && !empty($tx)) {
            $first = array_shift($tx);
            if ($first && !empty($first->name)) return $first->name;
        }

        return __('Uncategorized', 'bdc-ccs');
    }
}

/**
 * Get a normalized array of courses to feed the Loop template.
 * Tries ACF repeater "custom_taxonomies" (per-course) first; falls back to WP taxonomies.
 *
 * @param array $overrides Optional: 'post_type', 'posts_per_page', 'meta_query', etc.
 * @return array of courses (title, subject, grade_level_sort, classes)
 */
if (!function_exists('bdc_ccs_get_courses')) {
    function bdc_ccs_get_courses($overrides = array()) {
        $defaults = array(
            'post_type'      => post_type_exists('course') ? 'course' : 'post',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'no_found_rows'  => true,
        );
        $args = wp_parse_args($overrides, $defaults);

        $q = new WP_Query($args);
        $courses = array();

        if ($q->have_posts()) {
            while ($q->have_posts()) {
                $q->the_post();
                $post_id = get_the_ID();
                $title   = get_the_title($post_id);

                // Pull ACF "custom_taxonomies" if available
                $custom_taxonomies = function_exists('get_field') ? get_field('custom_taxonomies', $post_id) : array();

                // Compute grade sort & label via helpers (handles ACF structure)
                list($grade_sort, $grade_label) = bdc_ccs_extract_grade_level($custom_taxonomies);

                // Subject label
                $subject = bdc_ccs_infer_subject_label($post_id, $custom_taxonomies);

                // CSS classes from ACF structure; fallback to WP tax terms if empty
                $classes = bdc_ccs_build_classes_from_custom_taxonomies($custom_taxonomies);

                if (empty($classes)) {
                    // Fallback to real taxonomies, if any
                    $taxes = array('subject', 'grade-level');
                    foreach ($taxes as $tax) {
                        $terms = function_exists('get_the_terms') ? get_the_terms($post_id, $tax) : false;
                        if (!is_wp_error($terms) && !empty($terms)) {
                            foreach ($terms as $t) {
                                $slug = sanitize_title($t->slug ?: $t->name);
                                if ($tax === 'subject') {
                                    $classes[] = 'term-' . $slug;
                                } else {
                                    $classes[] = 'subterm-' . $slug;
                                }
                            }
                        }
                    }
                }

                // Always include 'course-card'
                if (!in_array('course-card', $classes, true)) $classes[] = 'course-card';

                $courses[] = array(
                    'title'            => $title,
                    'subject'          => $subject,
                    'grade_level_sort' => $grade_sort,
                    'classes'          => $classes,
                );
            }
            wp_reset_postdata();
        }

        // Final sort: Grade → Subject → Title
        if (!empty($courses)) {
            usort($courses, 'bdc_ccs_compare_courses');
        }

        return $courses;
    }
}
