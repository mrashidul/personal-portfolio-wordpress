<?php get_header(); ?>
<?php if ( have_posts() ) : ?>
<main id="main"><section class="page-hero wrap"><span class="eyebrow">PORTFOLIO</span><h1>Selected <em>work.</em></h1><p>Platforms, products and concepts spanning enterprise software, education and commerce.</p></section><section class="wrap section tight"><div class="filter-bar" role="group" aria-label="Filter projects"><button type="button" data-filter="All Projects" class="active" aria-pressed="true">All Projects</button><button type="button" data-filter="Web Applications" aria-pressed="false">Web Applications</button><button type="button" data-filter="Enterprise Systems" aria-pressed="false">Enterprise Systems</button><button type="button" data-filter="Education Technology" aria-pressed="false">Education Technology</button><button type="button" data-filter="E-commerce" aria-pressed="false">E-commerce</button><button type="button" data-filter="AI and Research" aria-pressed="false">AI and Research</button></div><div class="project-grid">
<?php $i = 1; while ( have_posts() ) : the_post(); rashidul_project_card( $i++ ); endwhile; ?>
</div><?php the_posts_pagination(); ?></section></main>
<?php else : get_template_part( 'template-parts/projects-fallback' ); endif; ?>
<?php get_footer(); ?>
