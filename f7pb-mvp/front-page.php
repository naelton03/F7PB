<?php get_header(); ?>
<main class="mx-auto max-w-6xl px-4 py-6 space-y-10">
    <section>
        <h2 class="text-2xl font-bold mb-4">Últimas Notícias</h2>
        <div class="flex gap-4 overflow-x-auto snap-x snap-mandatory pb-2">
            <?php
            $news = new WP_Query([
                'post_type' => 'noticias',
                'posts_per_page' => 3,
            ]);
            if ($news->have_posts()) :
                while ($news->have_posts()) : $news->the_post();
            ?>
                    <article class="min-w-[85%] md:min-w-[32%] snap-start bg-white rounded-xl shadow p-4">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large', ['class' => 'w-full h-48 object-cover rounded-lg mb-3']); ?></a>
                        <?php endif; ?>
                        <h3 class="font-semibold text-lg"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p class="text-sm text-gray-600"><?php echo esc_html(get_the_date('d/m/Y')); ?></p>
                    </article>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </section>

    <section>
        <h2 class="text-2xl font-bold mb-4">Próximos Jogos</h2>
        <div class="space-y-3">
            <?php
            $upcoming = new WP_Query([
                'post_type' => 'partidas',
                'posts_per_page' => 6,
                'meta_key' => 'data_hora_partida',
                'orderby' => 'meta_value',
                'order' => 'ASC',
                'meta_query' => [[
                    'key' => 'data_hora_partida',
                    'value' => current_time('Y-m-d H:i:s'),
                    'compare' => '>',
                    'type' => 'DATETIME',
                ]],
            ]);

            if ($upcoming->have_posts()) :
                while ($upcoming->have_posts()) : $upcoming->the_post();
                    $home = f7pb_get_meta('time_mandante');
                    $away = f7pb_get_meta('time_visitante');
                    $date = f7pb_get_meta('data_hora_partida');
            ?>
                    <article class="bg-white rounded-xl shadow p-4 flex items-center justify-between">
                        <div>
                            <p class="font-semibold"><?php echo esc_html(get_the_title($home) . ' x ' . get_the_title($away)); ?></p>
                            <p class="text-sm text-gray-600"><?php echo esc_html($date ? date_i18n('d/m/Y H:i', strtotime($date)) : 'Data não informada'); ?></p>
                        </div>
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Agendado</span>
                    </article>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="text-gray-600">Sem jogos agendados.</p>';
            endif;
            ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
