<?php

/**
 * Admin UI Class
 */

namespace htrxuan\hdwebmobilemediafolderroles;

// Prevent direct file access.
if (!defined('ABSPATH')) {
    exit;
}

class HDWEMEFO_Admin
{

    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('restrict_manage_posts', array($this, 'add_folder_filter'));
        add_filter('ajax_query_attachments_args', array($this, 'add_grid_filter_logic'));
    }

    public function add_folder_filter($post_type)
    {
        if ('attachment' !== $post_type) {
            return;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $selected = isset($_GET['media_folder']) ? sanitize_text_field(wp_unslash($_GET['media_folder'])) : '';

        wp_dropdown_categories(array(
            'show_option_all' => __('All Folders', 'hdwebmobile-media-folder-roles'),
            'taxonomy' => HDWEMEFO_TAXONOMY,
            'name' => 'media_folder',
            'orderby' => 'name',
            'selected' => $selected,
            'hierarchical' => true,
            'show_count' => true,
            'hide_empty' => false,
            'value_field' => 'slug',
        ));
    }

    public function add_grid_filter_logic($args)
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $folder = isset($_REQUEST['query']['media_folder']) ? sanitize_text_field(wp_unslash($_REQUEST['query']['media_folder'])) : '';

        if ('unassigned' === $folder) {
            $args['tax_query'][] = array(
                'taxonomy' => HDWEMEFO_TAXONOMY,
                'field' => 'term_id',
                'operator' => 'NOT EXISTS',
            );
        } elseif (!empty($folder) && 'all' !== $folder) {
            $field = is_numeric($folder) ? 'term_id' : 'slug';
            $args['tax_query'][] = array(
                'taxonomy' => HDWEMEFO_TAXONOMY,
                'field' => $field,
                'terms' => $folder,
            );
        }
        return $args;
    }
}
