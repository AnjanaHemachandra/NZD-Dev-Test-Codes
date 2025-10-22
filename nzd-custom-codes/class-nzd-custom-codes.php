<?php

/**
 * Core plugin class for NZ Digital Custom Codes.
 *
 * This class defines the primary functionality of the plugin, including:
 * - Registering the "Team Members" custom post type (slug: team_member).
 * - Registering the hierarchical "Team Categories" taxonomy (slug: team_category).
 * - Enqueuing the plugin’s custom CSS and JavaScript files on the frontend.
 * - Providing the [team_members] shortcode to display all team profiles with filters.
 *
 * The implementation follows a clean, object-oriented approach with full
 * REST API and editor support for seamless integration with WordPress.
 *
 * @since 1.0.0
 */


/**
 * If this file is called directly, then exit.
 */
if (! defined('ABSPATH')) exit;


final class NZ_Digital_Custom_Codes{

	/**
	 * Constructor.
	 */
	public function __construct(){
		add_action('init', array(__CLASS__, 'register_team_cpt'));
		add_action('init', array(__CLASS__, 'register_team_category'));
		add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_custom_styles'));
		add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_custom_scripts'));
		add_shortcode('team_members', array(__CLASS__, 'display_team_members_shortcode'));
	}

	/**
	 * Register the custom post type "Team" (slug: team_member)
	 *
	 * Defines the "Team Members" post type used to store team profiles.
	 *
	 * @return void
	 */
	public static function register_team_cpt(){
		$team_labels=array(
			'name'=>esc_html(_x('Team Members', 'Post type general name', 'nzd-custom-codes')),
			'singular_name'=>esc_html(_x('Team Member', 'Post type singular name', 'nzd-custom-codes')),
			'menu_name'=>esc_html(_x('Team', 'Admin Menu text', 'nzd-custom-codes')),
			'name_admin_bar'=>esc_html(_x('Team Member', 'Add New on Toolbar', 'nzd-custom-codes')),
			'add_new'=>esc_html__('Add New', 'nzd-custom-codes'),
			'add_new_item'=>esc_html__('Add New Member', 'nzd-custom-codes'),
			'new_item'=>esc_html__('New Team Member', 'nzd-custom-codes'),
			'edit_item'=>esc_html__('Edit Team Member', 'nzd-custom-codes'),
			'view_item'=>esc_html__('View Team Member', 'nzd-custom-codes'),
			'all_items'=>esc_html__('All Team Members', 'nzd-custom-codes'),
			'search_items'=>esc_html__('Search Team Members', 'nzd-custom-codes'),
			'parent_item_colon'=>esc_html__('Parent Team Members:', 'nzd-custom-codes'),
			'not_found'=>esc_html__('No Team Members found.', 'nzd-custom-codes'),
			'not_found_in_trash'=>esc_html__('No Team Members found in Trash.', 'nzd-custom-codes'),
			'featured_image'=>esc_html__('Featured Image', 'nzd-custom-codes'),
			'set_featured_image'=>esc_html__('Set Featured Image', 'nzd-custom-codes'),
			'remove_featured_image'=>esc_html__('Remove Featured Image', 'nzd-custom-codes'),
			'use_featured_image'=>esc_html__('Use as Featured Image', 'nzd-custom-codes'),
			'archives'=>esc_html__('Team Archives', 'nzd-custom-codes'),
			'insert_into_item'=>esc_html__('Insert into Team Member', 'nzd-custom-codes'),
			'uploaded_to_this_item'=>esc_html__('Uploaded to this Team Member', 'nzd-custom-codes'),
			'filter_items_list'=>esc_html__('Filter Team list', 'nzd-custom-codes'),
			'items_list_navigation'=>esc_html__('Team list navigation', 'nzd-custom-codes'),
			'items_list'=>esc_html__('Team list', 'nzd-custom-codes')
		);

		$team_args=array(
			'labels'=>$team_labels,
			'description'=>esc_html(_x('Team members and profiles.', 'Post type description', 'nzd-custom-codes')),
			'public'=>true,
			'hierarchical'=>false,
			'exclude_from_search'=>false,
			'publicly_queryable'=>true,
			'show_ui'=>true,
			'show_in_menu'=>true,
			'show_in_nav_menus'=>true,
			'show_in_admin_bar'=>true,
			'show_in_rest'=>true,
			'menu_position'=>20,
			'menu_icon'=>'dashicons-groups',
			'capability_type'=>'post',
			'map_meta_cap'=>true,
			'supports'=>array('title', 'editor', 'author', 'thumbnail', 'excerpt'),
			'taxonomies'=>array('team_category', 'post_tag'),
			'has_archive'=>true,
			'rewrite'=>true,
			'query_var'=>true,
			'can_export'=>true
		);

		register_post_type('team_member', $team_args);
	}

	/**
	 * Register the custom taxonomy "Team Category" (slug: team_category)
	 *
	 * Hierarchical taxonomy used to group Team Members into categories.
	 *
	 * @return void
	 */
	public static function register_team_category(){
		$cat_labels=array(
			'name'=>esc_html(_x('Team Categories', 'taxonomy general name', 'nzd-custom-codes')),
			'singular_name'=>esc_html(_x('Team Category', 'taxonomy singular name', 'nzd-custom-codes')),
			'search_items'=>esc_html__('Search Team Categories', 'nzd-custom-codes'),
			'all_items'=>esc_html__('All Team Categories', 'nzd-custom-codes'),
			'parent_item'=>esc_html__('Parent Team Category', 'nzd-custom-codes'),
			'parent_item_colon'=>esc_html__('Parent Team Category:', 'nzd-custom-codes'),
			'edit_item'=>esc_html__('Edit Team Category', 'nzd-custom-codes'),
			'update_item'=>esc_html__('Update Team Category', 'nzd-custom-codes'),
			'add_new_item'=>esc_html__('Add New Team Category', 'nzd-custom-codes'),
			'new_item_name'=>esc_html__('New Team Category Name', 'nzd-custom-codes'),
			'menu_name'=>esc_html__('Team Categories', 'nzd-custom-codes'),
			'view_item'=>esc_html__('View Team Category', 'nzd-custom-codes'),
			'popular_items'=>esc_html__('Popular Team Categories', 'nzd-custom-codes'),
			'separate_items_with_commas'=>esc_html__('Separate Team Categories with commas', 'nzd-custom-codes'),
			'add_or_remove_items'=>esc_html__('Add or remove Team Categories', 'nzd-custom-codes'),
			'choose_from_most_used'=>esc_html__('Choose from the most used Team Categories', 'nzd-custom-codes'),
			'not_found'=>esc_html__('No Team Categories found.', 'nzd-custom-codes'),
			'no_terms'=>esc_html__('No Team Categories', 'nzd-custom-codes'),
			'items_list_navigation'=>esc_html__('Team Categories list navigation', 'nzd-custom-codes'),
			'items_list'=>esc_html__('Team Categories list', 'nzd-custom-codes')
		);

		$cat_args=array(
			'labels'=>$cat_labels,
			'description'=>esc_html(_x('Categories for Team Members.', 'Category description', 'nzd-custom-codes')),
			'public'=>true,
			'publicly_queryable'=>true,
			'hierarchical'=>true,
			'show_ui'=>true,
			'show_in_menu'=>true,
			'show_in_nav_menus'=>true,
			'show_in_rest'=>true,
			'show_tagcloud'=>true,
			'show_in_quick_edit'=>true,
			'show_admin_column'=>true,
			'rewrite'=>array('slug'=>'team-category', 'with_front'=>true),
			'query_var'=>true
		);

		register_taxonomy('team_category', array('team_member'), $cat_args);
	}

	/**
	 * Enqueue plugin custom CSS file.
	 *
	 * Loads the 'nzd-custom-styles.css' file from the plugin's CSS directory
	 * on the frontend.
	 *
	 * @return void
	 */
	public static function enqueue_custom_styles() {
		wp_enqueue_style(
			'nzd-custom-styles',
			plugin_dir_url(__FILE__) . 'css/nzd-custom-styles.css',
			array(),
			'1.0'
		);
	}

	/**
	 * Enqueue plugin custom JavaScript file.
	 *
	 * Loads the 'nzd-custom-scripts.js' file from the plugin's JS directory
	 * on the frontend, with the script placed in the footer.
	 *
	 * @return void
	 */
	public static function enqueue_custom_scripts() {
		wp_enqueue_script(
			'nzd-custom-scripts',
			plugin_dir_url(__FILE__) . 'js/nzd-custom-scripts.js',
			array(),
			'1.0',
			true
		);
	}

	/**
	 * Shortcode: [team_members]
	 * Displays all Team Members with image, name, ACF fields, and link.
	 */
	public static function display_team_members_shortcode($atts = []) {
	    $args = array(
	        'post_type'      => 'team_member',
	        'posts_per_page' => -1,
	        'post_status'    => 'publish',
	        'orderby'        => 'menu_order',
	        'order'          => 'ASC',
	    );

	    $query = new WP_Query($args);

	    if (!$query->have_posts()) {
	        return '<p>No team members found.</p>';
	    }

	    ob_start();

	    // --- Get all team categories and tags for dropdowns ---
	    $departments = get_terms(array(
	        'taxonomy'   => 'team_category',
	        'hide_empty' => false,
	    ));

	    $countries = get_terms(array(
	        'taxonomy'   => 'post_tag',
	        'hide_empty' => false,
	    ));

	    // --- Wrapper start ---
	    echo '<div class="team-members-wrapper" style="margin-bottom:20px;">';

	    // --- Dropdown container ---
	    echo '<div class="team-filters" style="display:flex; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:30px;">';

	    // Department dropdown
	    echo '<div class="filter-department">';
	    echo '<label for="department-select" style="margin-right:5px;">Department:</label>';
	    echo '<select id="department-select" class="team-filter-select" style="padding:5px;">';
	    echo '<option value="">All Departments</option>';
	    if (!empty($departments) && !is_wp_error($departments)) {
	        foreach ($departments as $dept) {
	            echo '<option value="cat-' . esc_attr($dept->slug) . '">' . esc_html($dept->name) . '</option>';
	        }
	    }
	    echo '</select>';
	    echo '</div>';

	    // Assigned Country dropdown
	    echo '<div class="filter-country">';
	    echo '<label for="country-select" style="margin-right:5px;">Assigned Country:</label>';
	    echo '<select id="country-select" class="team-filter-select" style="padding:5px;">';
	    echo '<option value="">All Countries</option>';
	    if (!empty($countries) && !is_wp_error($countries)) {
	        foreach ($countries as $tag) {
	            echo '<option value="tag-' . esc_attr($tag->slug) . '">' . esc_html($tag->name) . '</option>';
	        }
	    }
	    echo '</select>';
	    echo '</div>';

	    echo '</div>'; // .team-filters

	    // --- Team members grid ---
	    echo '<div class="team-members">';

	    while ($query->have_posts()) :
	        $query->the_post();

	        $post_id = get_the_ID();
	        $qualifications = get_field('qualifications');
	        $position       = get_field('position');
	        $phone          = get_field('phone');
	        $link           = get_permalink();
	        $title          = get_the_title();

	        // Get terms
	        $category_terms = get_the_terms($post_id, 'team_category');
	        $tag_terms      = get_the_terms($post_id, 'post_tag');

	        // Prepare CSS classes
	        $term_classes = [];

	        if (!is_wp_error($category_terms) && !empty($category_terms)) {
	            foreach ($category_terms as $term) {
	                $term_classes[] = 'cat-' . sanitize_html_class($term->slug);
	            }
	        }

	        if (!is_wp_error($tag_terms) && !empty($tag_terms)) {
	            foreach ($tag_terms as $term) {
	                $term_classes[] = 'tag-' . sanitize_html_class($term->slug);
	            }
	        }

	        $term_class_string = !empty($term_classes) ? ' ' . implode(' ', $term_classes) : '';

	        // Output each member
	        echo '<div class="team-member' . esc_attr($term_class_string) . '">';

	        if (has_post_thumbnail()) {
	            echo '<div class="member-image"><a href="' . esc_url($link) . '">';
	            the_post_thumbnail('medium');
	            echo '</a></div>';
	        }

	        echo '<div class="member-info">';

	        if ($link && $title) {
	            echo '<h3 class="member-name"><a href="' . esc_url($link) . '">' . esc_html($title) . '</a></h3>';
	        }

	        if ($qualifications) {
	            echo '<p class="member-qualifications">' . esc_html($qualifications) . '</p>';
	        }

	        if ($position) {
	            echo '<p class="member-position">' . esc_html($position) . '</p>';
	        }

	        if ($phone) {
	            echo '<p class="member-phone">' . esc_html($phone) . '</p>';
	        }

	        if ($link) {
	            echo '<div class="read-bio"><a href="' . esc_url($link) . '">';
	            echo 'Read Bio ';
	            echo '<img src="https://nzddevtest.wpenginepowered.com/wp-content/uploads/2025/10/Group-18327.svg" alt="' . esc_attr($title) . '">';
	            echo '</a></div>';
	        }

	        echo '</div>'; // .member-info
	        echo '</div>'; // .team-member

	    endwhile;

	    echo '</div>'; // .team-members
	    echo '</div>'; // .team-members-wrapper

	    wp_reset_postdata();

	    return ob_get_clean();
	}
}