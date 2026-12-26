<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function rashidul_project_card( $index = 1 ) {
    $category = rashidul_field( 'project_category', 'Web Applications' );
    $status = rashidul_field( 'project_status', 'Details to verify' );
    $type = rashidul_field( 'project_type', $category );
    $description = get_the_excerpt() ?: wp_trim_words( get_the_content(), 24 );
    $stack = rashidul_field( 'project_stack' );
    ?>
    <article class="project-card" data-category="<?php echo esc_attr( $category ); ?>"><a class="project-art" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( 'Read %s case study', get_the_title() ) ); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => get_the_title() . ' project screenshot' ) ); } ?><span class="art-index">PROJECT / <?php echo esc_html( str_pad( (string) $index, 2, '0', STR_PAD_LEFT ) ); ?></span><span class="art-type"><?php echo esc_html( $type ); ?></span><span class="art-arrow">↗</span></a><div class="project-meta"><span><?php echo esc_html( $category ); ?></span><span><?php echo esc_html( $status ); ?></span></div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( $description ); ?></p><div class="tech-line"><?php echo esc_html( $stack ); ?></div><a class="text-link" href="<?php the_permalink(); ?>">Explore case study <span>↗</span></a></article>
    <?php
}
function rashidul_role_card() {
    $company = rashidul_field( 'role_company', get_the_title() );
    $period = rashidul_field( 'role_period' );
    $location = rashidul_field( 'role_location' );
    $type = rashidul_field( 'role_type' );
    $stack = rashidul_field( 'role_stack' );
    ?><article class="timeline-item"><div class="timeline-date"><?php echo esc_html( $period ); ?></div><div class="timeline-content"><div class="role-top"><span class="company-monogram"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy', 'alt' => $company . ' logo' ) ); } else { echo esc_html( substr( $company, 0, 2 ) ); } ?></span><div><span class="eyebrow"><?php echo esc_html( $company ); ?></span><h3><?php the_title(); ?></h3></div></div><div class="role-location"><?php echo esc_html( trim( $type . ( $type && $location ? ' · ' : '' ) . $location ) ); ?></div><div><?php the_content(); ?></div><?php if ( rashidul_field( 'role_achievements' ) ) : ?><details><summary>Key achievements</summary><p><?php echo esc_html( rashidul_field( 'role_achievements' ) ); ?></p></details><?php endif; ?><div class="tech-line"><?php echo esc_html( $stack ); ?></div></div></article><?php
}
