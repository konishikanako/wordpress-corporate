<?php get_header(); ?>

<main>
    <h1>スタッフ一覧</h1>

    <?php if(have_posts()): ?>
        <?php while(have_posts()): the_post(); ?>
            <article>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

                <?php if(get_field('position')): ?>
                <p>役職：<?php the_field('position'); ?></p>
                <?php endif; ?>

                <?php if(get_field('join_year')): ?>
                <p>入社年：<?php the_field('join_year'); ?></p>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
    <?php else: ?>
        <p>スタッフ情報はまだありません。</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
