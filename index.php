<?php get_header(); ?>
<main class="mx-auto max-w-5xl px-4 py-10">
    <h1 class="text-3xl font-bold mb-6"><?php bloginfo('name'); ?></h1>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="bg-white rounded-xl shadow p-6 mb-4">
            <h2 class="text-xl font-semibold mb-2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="prose"><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; else : ?>
        <p>Nenhum conteúdo encontrado.</p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
