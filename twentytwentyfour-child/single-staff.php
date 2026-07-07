<?php get_header(); ?>

<main>
    <h1><?php the_title(); ?></h1>

    <?php the_content(); ?>

    <dl>
        <?php if(get_field('position')): ?>
        <dt>役職</dt>
        <dd><?php the_field('position'); ?></dd>
        <?php endif; ?>

        <?php if(get_field('join_year')): ?>
        <dt>入社年</dt>
        <dd><?php the_field('join_year'); ?></dd>
        <?php endif; ?>

        <?php if(get_field('profile')): ?>
        <dt>自己紹介</dt>
        <dd><?php the_field('profile'); ?></dd>
        <?php endif; ?>
    </dl>
</main>

<?php get_footer(); ?>
