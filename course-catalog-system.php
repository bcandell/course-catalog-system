<?php
/**
 * Plugin Name:       Course Catalog System
 * Description:       ACF-powered course catalog with client-side filters, sorting, and optional pagination.
 * Version:           1.0.0
 * Author:            Brady Candell
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bdc-ccs
 *
 * @package bdc-ccs
 */

defined('ABSPATH') || exit;

if (!defined('BDC_CCS_PATH'))  define('BDC_CCS_PATH', plugin_dir_path(__FILE__));
if (!defined('BDC_CCS_URL'))   define('BDC_CCS_URL',  plugin_dir_url(__FILE__));
if (!defined('BDC_CCS_VER'))   define('BDC_CCS_VER',  '1.0.0');

add_filter('block_categories_all', function($categories) {
    $custom = array(
        array(
            'slug'  => 'laurel-springs-blocks',
            'title' => __('Laurel Springs Blocks', 'bdc-ccs'),
            'icon'  => null,
        ),
    );
    foreach ($categories as $cat) {
        if (!empty($cat['slug']) && $cat['slug'] === 'laurel-springs-blocks') {
            return $categories;
        }
    }
    return array_merge($custom, $categories);
}, 10, 1);

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'bdc-ccs',
        BDC_CCS_URL . 'assets/css/course_catalog.css',
        array(),
        BDC_CCS_VER
    );
    wp_enqueue_script(
        'bdc-ccs',
        BDC_CCS_URL . 'assets/js/course_catalog.js',
        array('jquery'),
        BDC_CCS_VER,
        true
    );
});

require_once BDC_CCS_PATH . 'inc/sorting.php';
require_once BDC_CCS_PATH . 'inc/data.php';

add_action('acf/init', function () {
    if (!function_exists('acf_register_block_type')) return;

    acf_register_block_type(array(
        'name'            => 'course-catalog-sidebar',
        'title'           => __('Course Catalog Sidebar', 'bdc-ccs'),
        'description'     => __('Filter sidebar for the course catalog', 'bdc-ccs'),
        'render_template' => BDC_CCS_PATH . 'templates/course-catalog-sidebar.php',
        'category'        => 'laurel-springs-blocks',
        'icon'            => 'filter',
        'keywords'        => array('course','filter','sidebar'),
        'supports'        => array('align' => false),
        'mode'            => 'edit',
    ));

    acf_register_block_type(array(
        'name'            => 'course-catalog-loop',
        'title'           => __('Course Catalog Loop', 'bdc-ccs'),
        'description'     => __('Displays filtered list of course posts', 'bdc-ccs'),
        'render_template' => BDC_CCS_PATH . 'templates/course-catalog-loop.php',
        'category'        => 'laurel-springs-blocks',
        'icon'            => 'welcome-learn-more',
        'keywords'        => array('courses','catalog','loop'),
        'supports'        => array('anchor' => true),
        'mode'            => 'preview',
    ));
});
