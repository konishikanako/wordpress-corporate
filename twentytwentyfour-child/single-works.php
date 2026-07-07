<?php get_header(); ?>

<main>
    <h1><?php the_title(); ?></h1>

    <?php the_content(); ?>

    <dl>
        <?php if(get_field('client_name')): ?>
        <dt>クライアント名</dt>
        <dd><?php the_field('client_name'); ?></dd>
        <?php endif; ?>

        <?php if(get_field('production_year')): ?>
        <dt>制作年</dt>
        <dd><?php the_field('production_year'); ?></dd>
        <?php endif; ?>

        <?php if(get_field('production_url')): ?>
        <dt>制作URL</dt>
        <dd><a href="<?php the_field('production_url'); ?>"><?php the_field('production_url'); ?></a></dd>
        <?php endif; ?>
    </dl>
</main>

<?php get_footer(); ?>
