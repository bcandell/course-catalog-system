<?php
defined('ABSPATH') || exit;

if (!defined('BDC_CCS_GRADE_UNKNOWN')) define('BDC_CCS_GRADE_UNKNOWN', 999);

if (!function_exists('bdc_ccs_normalize_grade_for_sorting')) {
    function bdc_ccs_normalize_grade_for_sorting($grade_string) {
        $grade_lower = strtolower(trim((string)$grade_string));
        if (preg_match('/\b(k|kinder|kindergarten)\b/', $grade_lower)) {
            return 0;
        }
        if (preg_match('/(\d{1,2})/', $grade_lower, $m)) {
            $n = (int)$m[1];
            return $n;
        }
        if (strpos($grade_lower, 'elementary') !== false) return 50;
        if (strpos($grade_lower, 'middle') !== false)     return 100;
        if (strpos($grade_lower, 'high') !== false)       return 200;
        return BDC_CCS_GRADE_UNKNOWN;
    }
}

if (!function_exists('bdc_ccs_extract_grade_level')) {
    function bdc_ccs_extract_grade_level($custom_taxonomies) {
        if (empty($custom_taxonomies) || !is_array($custom_taxonomies)) {
            return array(BDC_CCS_GRADE_UNKNOWN, __('Unknown', 'bdc-ccs'));
        }
        foreach ($custom_taxonomies as $taxonomy_group) {
            if (!is_array($taxonomy_group)) continue;
            $taxonomy_text = strtolower(trim($taxonomy_group['taxonomy_text'] ?? ''));
            if ($taxonomy_text === '') continue;
            if (strpos($taxonomy_text, 'grade') !== false || strpos($taxonomy_text, 'level') !== false) {
                $term_name = $taxonomy_group['term_name'] ?? '';
                if (!empty($taxonomy_group['sub_terms']) && is_array($taxonomy_group['sub_terms'])) {
                    forEach ($taxonomy_group['sub_terms'] as $sub_term) {
                        if (!is_array($sub_term)) continue;
                        $sub_name = $sub_term['sub_term_name'] ?? '';
                        $sort_value = bdc_ccs_normalize_grade_for_sorting($sub_name);
                        if ($sort_value !== BDC_CCS_GRADE_UNKNOWN) {
                            return array($sort_value, $sub_name);
                        }
                    }
                }
                $sort_value = bdc_ccs_normalize_grade_for_sorting($term_name);
                return array($sort_value, $term_name);
            }
        }
        return array(BDC_CCS_GRADE_UNKNOWN, __('Unknown', 'bdc-ccs'));
    }
}

if (!function_exists('bdc_ccs_compare_courses')) {
    function bdc_ccs_compare_courses($a, $b) {
        $ga = $a['grade_level_sort'] ?? BDC_CCS_GRADE_UNKNOWN;
        $gb = $b['grade_level_sort'] ?? BDC_CCS_GRADE_UNKNOWN;
        if ($ga !== $gb) return $ga <=> $gb;
        $sa = (string)($a['subject'] ?? '');
        $sb = (string)($a['subject'] ?? '');
        if ($sa !== $sb) return strcmp($sa, $sb);
        $ta = (string)($a['title'] ?? '');
        $tb = (string)($b['title'] ?? '');
        return strcmp($ta, $tb);
    }
}
