<?php get_header(); ?>
<main class="mx-auto max-w-5xl px-4 py-6 space-y-6">
    <article class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center gap-4 mb-4">
            <?php the_post_thumbnail('medium', ['class' => 'w-20 h-20 object-contain']); ?>
            <h1 class="text-3xl font-bold"><?php the_title(); ?></h1>
        </div>
        <div class="prose max-w-none"><?php the_content(); ?></div>
    </article>

    <section class="bg-white rounded-xl shadow p-6">
        <h2 class="text-2xl font-semibold mb-4">Elenco</h2>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-3">
            <?php
            $players = f7pb_get_team_roster(get_the_ID());
            if ($players) :
                foreach ($players as $player) :
            ?>
                    <div class="border rounded-lg p-3">
                        <p class="font-semibold"><?php echo esc_html($player->post_title); ?></p>
                        <p class="text-sm text-gray-600"><?php echo esc_html((int) f7pb_get_meta('gols_marcados', $player->ID)); ?> gols</p>
                    </div>
            <?php
                endforeach;
            else :
                echo '<p class="text-gray-600">Nenhum atleta vinculado a este clube.</p>';
            endif;
            ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
