<?php
/* Template Name: Clubes */
get_header();
$teams = get_posts([
    'post_type' => 'times',
    'numberposts' => -1,
    'orderby' => 'title',
    'order' => 'ASC',
]);
?>
<main class="mx-auto max-w-6xl px-4 py-6">
    <h1 class="text-3xl font-bold mb-6"><?php the_title(); ?></h1>
    <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach ($teams as $team) : ?>
            <a href="<?php echo esc_url(get_permalink($team->ID)); ?>" class="bg-white rounded-xl shadow p-4 flex flex-col items-center gap-2 hover:shadow-lg transition">
                <?php echo get_the_post_thumbnail($team->ID, 'medium', ['class' => 'w-20 h-20 object-contain']); ?>
                <span class="text-center font-medium"><?php echo esc_html($team->post_title); ?></span>
            </a>
        <?php endforeach; ?>
    </section>
</main>
<?php get_footer(); ?>
