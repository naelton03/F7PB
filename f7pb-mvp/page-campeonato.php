<?php
/* Template Name: Campeonato */
get_header();
$grupo_a = f7pb_get_group_standings('grupo-a');
$grupo_b = f7pb_get_group_standings('grupo-b');
?>
<main class="mx-auto max-w-6xl px-4 py-6">
    <h1 class="text-3xl font-bold mb-6"><?php the_title(); ?></h1>

    <div class="flex gap-2 mb-4">
        <button class="tab-btn bg-black text-white px-4 py-2 rounded" data-tab="classificacao">Tabela de Classificação</button>
        <button class="tab-btn bg-gray-200 px-4 py-2 rounded" data-tab="calendario">Calendário</button>
        <button class="tab-btn bg-gray-200 px-4 py-2 rounded" data-tab="artilharia">Artilharia</button>
    </div>

    <section id="classificacao" class="tab-panel space-y-8">
        <?php foreach (['Grupo A' => $grupo_a, 'Grupo B' => $grupo_b] as $label => $table) : ?>
            <div class="overflow-x-auto">
                <h2 class="text-xl font-semibold mb-2"><?php echo esc_html($label); ?></h2>
                <table class="w-full text-sm bg-white shadow rounded-lg overflow-hidden">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 text-left">Time</th><th class="p-2">Pts</th><th class="p-2">J</th><th class="p-2">V</th><th class="p-2">E</th><th class="p-2">D</th><th class="p-2">GP</th><th class="p-2">GC</th><th class="p-2">SG</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($table as $line) : ?>
                            <tr class="border-t">
                                <td class="p-2"><?php echo esc_html($line['team_name']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['pontos']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['jogos']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['vitorias']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['empates']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['derrotas']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['gp']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['gc']); ?></td>
                                <td class="p-2 text-center"><?php echo esc_html($line['sg']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </section>

    <section id="calendario" class="tab-panel hidden space-y-3">
        <?php
        $matches = get_posts(['post_type' => 'partidas', 'numberposts' => -1, 'meta_key' => 'data_hora_partida', 'orderby' => 'meta_value', 'order' => 'ASC']);
        foreach ($matches as $match) :
            $home = f7pb_get_meta('time_mandante', $match->ID);
            $away = f7pb_get_meta('time_visitante', $match->ID);
            $date = f7pb_get_meta('data_hora_partida', $match->ID);
        ?>
            <article class="bg-white shadow rounded-lg p-3">
                <p class="font-semibold"><?php echo esc_html(get_the_title($home) . ' x ' . get_the_title($away)); ?></p>
                <p class="text-sm text-gray-600"><?php echo esc_html($date ? date_i18n('d/m/Y H:i', strtotime($date)) : 'Sem data'); ?></p>
            </article>
        <?php endforeach; ?>
    </section>

    <section id="artilharia" class="tab-panel hidden">
        <div class="bg-white shadow rounded-lg divide-y">
            <?php
            $scorers = get_posts([
                'post_type' => 'atletas',
                'numberposts' => 10,
                'meta_key' => 'gols_marcados',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
            ]);
            foreach ($scorers as $index => $player) :
                $goals = (int) f7pb_get_meta('gols_marcados', $player->ID);
                $team = (int) f7pb_get_meta('time_vinculado', $player->ID);
            ?>
                <div class="p-3 flex justify-between">
                    <p><?php echo esc_html(($index + 1) . '. ' . $player->post_title . ' - ' . get_the_title($team)); ?></p>
                    <strong><?php echo esc_html($goals); ?> gols</strong>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<script>
    const tabs = document.querySelectorAll('.tab-btn');
    const panels = document.querySelectorAll('.tab-panel');
    tabs.forEach((btn) => {
        btn.addEventListener('click', () => {
            panels.forEach((panel) => panel.classList.add('hidden'));
            tabs.forEach((tab) => tab.classList.remove('bg-black', 'text-white'));
            tabs.forEach((tab) => tab.classList.add('bg-gray-200'));
            document.getElementById(btn.dataset.tab).classList.remove('hidden');
            btn.classList.remove('bg-gray-200');
            btn.classList.add('bg-black', 'text-white');
        });
    });
</script>
<?php get_footer(); ?>
