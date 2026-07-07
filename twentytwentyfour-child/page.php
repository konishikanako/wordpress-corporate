<?php
/**
 * Template Name: 会社情報テンプレート
 */
get_header(); ?>

<main>
    <h1><?php the_title(); ?></h1>
    
    <?php the_content(); ?>

    <dl>
        <?php if(get_field('representative_name')): ?>
        <dt>代表者名</dt>
        <dd><?php the_field('representative_name'); ?></dd>
        <?php endif; ?>

        <?php if(get_field('founded_year')): ?>
        <dt>設立年</dt>
        <dd><?php the_field('founded_year'); ?></dd>
        <?php endif; ?>

        <?php if(get_field('employee_count')): ?>
        <dt>従業員数</dt>
        <dd><?php the_field('employee_count'); ?></dd>
        <?php endif; ?>
    </dl>
</main>

<?php get_footer(); ?>
