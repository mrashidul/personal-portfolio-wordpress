<?php
/** ACF Free field groups. Repeater fields are deliberately avoided. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) { return; }
    $field = static function ( $name, $label, $type = 'text', $extra = array() ) {
        return array_merge( array( 'key' => 'field_ri_' . $name, 'label' => $label, 'name' => $name, 'type' => $type ), $extra );
    };
    acf_add_local_field_group( array(
        'key' => 'group_ri_home', 'title' => 'Portfolio home content',
        'fields' => array(
            $field( 'hero_eyebrow', 'Hero eyebrow' ),
            $field( 'hero_heading', 'Hero heading (basic HTML allowed)', 'textarea' ),
            $field( 'hero_intro', 'Hero introduction', 'textarea' ),
            $field( 'hero_portrait', 'Hero portrait', 'image', array( 'return_format' => 'id' ) ),
            $field( 'about_heading', 'About heading' ),
            $field( 'about_lead', 'About lead paragraph', 'textarea' ),
            $field( 'about_body', 'About body', 'wysiwyg' ),
            $field( 'research_intro', 'Research introduction', 'textarea' ),
            $field( 'contact_intro', 'Contact introduction', 'textarea' ),
            $field( 'contact_email', 'Contact email', 'email' ),
            $field( 'contact_form_endpoint', 'Form service endpoint (optional)', 'url' ),
        ),
        'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
    ) );
    acf_add_local_field_group( array(
        'key' => 'group_ri_project', 'title' => 'Project case study',
        'fields' => array(
            $field( 'project_category', 'Category', 'select', array( 'choices' => array( 'Web Applications' => 'Web Applications', 'Enterprise Systems' => 'Enterprise Systems', 'Education Technology' => 'Education Technology', 'E-commerce' => 'E-commerce', 'AI and Research' => 'AI and Research' ), 'default_value' => 'Web Applications' ) ),
            $field( 'project_status', 'Status', 'select', array( 'choices' => array( 'Completed' => 'Completed', 'Ongoing' => 'Ongoing', 'Conceptual' => 'Conceptual', 'Details to verify' => 'Details to verify' ), 'default_value' => 'Details to verify' ) ),
            $field( 'project_type', 'Project type' ),
            $field( 'project_stack', 'Technology stack' ),
            $field( 'project_challenge', 'Business challenge', 'textarea' ),
            $field( 'project_solution', 'Solution', 'textarea' ),
            $field( 'project_architecture', 'Architecture', 'textarea' ),
            $field( 'project_responsibilities', 'Responsibilities', 'textarea' ),
            $field( 'project_outcomes', 'Outcomes', 'textarea' ),
            $field( 'project_lessons', 'Lessons learned', 'textarea' ),
            $field( 'project_live_url', 'Live website URL', 'url' ),
            $field( 'project_github_url', 'Public GitHub URL', 'url' ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'portfolio_project' ) ) ),
    ) );
    acf_add_local_field_group( array(
        'key' => 'group_ri_research', 'title' => 'Research content',
        'fields' => array(
            $field( 'research_title', 'Study title' ),
            $field( 'research_overview', 'Research overview', 'textarea' ),
            $field( 'research_methodology', 'Methodology', 'textarea' ),
            $field( 'research_status', 'Research status' ),
            $field( 'research_publications', 'Publications and presentations note', 'textarea' ),
        ),
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-research.php' ) ) ),
    ) );
    acf_add_local_field_group( array(
        'key' => 'group_ri_role', 'title' => 'Career role',
        'fields' => array(
            $field( 'role_company', 'Company' ),
            $field( 'role_period', 'Employment period' ),
            $field( 'role_location', 'Location' ),
            $field( 'role_type', 'Employment type', 'select', array( 'choices' => array( 'Remote' => 'Remote', 'Hybrid' => 'Hybrid', 'On-site' => 'On-site' ) ) ),
            $field( 'role_stack', 'Technologies' ),
            $field( 'role_achievements', 'Achievements', 'textarea' ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'portfolio_role' ) ) ),
    ) );
} );
