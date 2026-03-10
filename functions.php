<?php
/**
 * F7PB - MVP functions.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', function () {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    register_nav_menu('primary', 'Menu Principal');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('f7pb-tailwind', 'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css', [], '2.2.19');
});

/**
 * Wrapper de leitura de campos para funcionar com e sem ACF.
 */
function f7pb_get_meta($key, $post_id = null, $default = null)
{
    $post_id = $post_id ?: get_the_ID();

    if (function_exists('get_field')) {
        $value = get_field($key, $post_id);
        if ($value !== null && $value !== false && $value !== '') {
            return $value;
        }
    }

    $value = get_post_meta($post_id, $key, true);
    return $value !== '' ? $value : $default;
}

add_action('init', 'f7pb_register_cpts_and_taxonomies');
function f7pb_register_cpts_and_taxonomies()
{
    register_post_type('noticias', [
        'labels' => ['name' => 'Notícias', 'singular_name' => 'Notícia'],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-megaphone',
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author'],
        'rewrite' => ['slug' => 'noticias'],
    ]);

    register_post_type('times', [
        'labels' => ['name' => 'Times', 'singular_name' => 'Time'],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-shield',
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'rewrite' => ['slug' => 'clubes'],
    ]);

    register_post_type('partidas', [
        'labels' => ['name' => 'Partidas', 'singular_name' => 'Partida'],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'rewrite' => ['slug' => 'partidas'],
    ]);

    register_post_type('atletas', [
        'labels' => ['name' => 'Atletas', 'singular_name' => 'Atleta'],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-universal-access',
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'rewrite' => ['slug' => 'atletas'],
    ]);

    register_taxonomy('grupo', ['times'], [
        'labels' => ['name' => 'Grupos', 'singular_name' => 'Grupo'],
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'grupo'],
    ]);
}

add_action('init', function () {
    if (!term_exists('Grupo A', 'grupo')) {
        wp_insert_term('Grupo A', 'grupo', ['slug' => 'grupo-a']);
    }
    if (!term_exists('Grupo B', 'grupo')) {
        wp_insert_term('Grupo B', 'grupo', ['slug' => 'grupo-b']);
    }
});

add_action('acf/init', 'f7pb_register_acf_fields');
function f7pb_register_acf_fields()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_f7pb_partidas',
        'title' => 'Dados da Partida',
        'fields' => [
            ['key' => 'field_f7pb_time_mandante', 'label' => 'Time Mandante', 'name' => 'time_mandante', 'type' => 'post_object', 'post_type' => ['times'], 'required' => 1, 'return_format' => 'id', 'ui' => 1],
            ['key' => 'field_f7pb_time_visitante', 'label' => 'Time Visitante', 'name' => 'time_visitante', 'type' => 'post_object', 'post_type' => ['times'], 'required' => 1, 'return_format' => 'id', 'ui' => 1],
            ['key' => 'field_f7pb_placar_mandante', 'label' => 'Placar Mandante', 'name' => 'placar_mandante', 'type' => 'number', 'min' => 0, 'step' => 1],
            ['key' => 'field_f7pb_placar_visitante', 'label' => 'Placar Visitante', 'name' => 'placar_visitante', 'type' => 'number', 'min' => 0, 'step' => 1],
            ['key' => 'field_f7pb_data_hora', 'label' => 'Data e Hora', 'name' => 'data_hora_partida', 'type' => 'date_time_picker', 'display_format' => 'd/m/Y H:i', 'return_format' => 'Y-m-d H:i:s', 'required' => 1],
            ['key' => 'field_f7pb_local_partida', 'label' => 'Local da Partida', 'name' => 'local_partida', 'type' => 'text', 'required' => 1],
            ['key' => 'field_f7pb_fotos_rodada', 'label' => 'Fotos da Rodada', 'name' => 'fotos_rodada', 'type' => 'gallery', 'preview_size' => 'medium', 'insert' => 'append'],
        ],
        'location' => [[[ 'param' => 'post_type', 'operator' => '==', 'value' => 'partidas' ]]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_f7pb_atletas',
        'title' => 'Vínculo do Atleta',
        'fields' => [
            ['key' => 'field_f7pb_time_vinculado', 'label' => 'Time Vinculado', 'name' => 'time_vinculado', 'type' => 'post_object', 'post_type' => ['times'], 'required' => 1, 'return_format' => 'id', 'ui' => 1],
            ['key' => 'field_f7pb_gols_marcados', 'label' => 'Gols Marcados', 'name' => 'gols_marcados', 'type' => 'number', 'default_value' => 0, 'min' => 0, 'step' => 1],
        ],
        'location' => [[[ 'param' => 'post_type', 'operator' => '==', 'value' => 'atletas' ]]],
    ]);
}

function f7pb_is_match_finished($match_id)
{
    $home = f7pb_get_meta('placar_mandante', $match_id);
    $away = f7pb_get_meta('placar_visitante', $match_id);
    $date = f7pb_get_meta('data_hora_partida', $match_id);

    if ($home === null || $away === null || $home === '' || $away === '') {
        return false;
    }

    if (!$date) {
        return true;
    }

    $kickoff = strtotime((string) $date);
    return $kickoff && $kickoff <= current_time('timestamp');
}

function f7pb_get_group_standings($group_slug = 'grupo-a')
{
    $teams = get_posts([
        'post_type' => 'times',
        'numberposts' => -1,
        'tax_query' => [[ 'taxonomy' => 'grupo', 'field' => 'slug', 'terms' => $group_slug ]],
    ]);

    $table = [];
    foreach ($teams as $team) {
        $table[$team->ID] = ['team_id' => $team->ID, 'team_name' => $team->post_title, 'pontos' => 0, 'jogos' => 0, 'vitorias' => 0, 'empates' => 0, 'derrotas' => 0, 'gp' => 0, 'gc' => 0, 'sg' => 0];
    }

    $matches = get_posts(['post_type' => 'partidas', 'numberposts' => -1]);

    foreach ($matches as $match) {
        if (!f7pb_is_match_finished($match->ID)) {
            continue;
        }

        $home_id = (int) f7pb_get_meta('time_mandante', $match->ID, 0);
        $away_id = (int) f7pb_get_meta('time_visitante', $match->ID, 0);
        $home_goals = (int) f7pb_get_meta('placar_mandante', $match->ID, 0);
        $away_goals = (int) f7pb_get_meta('placar_visitante', $match->ID, 0);

        if (!isset($table[$home_id]) || !isset($table[$away_id])) {
            continue;
        }

        $table[$home_id]['jogos']++;
        $table[$away_id]['jogos']++;

        $table[$home_id]['gp'] += $home_goals;
        $table[$home_id]['gc'] += $away_goals;
        $table[$away_id]['gp'] += $away_goals;
        $table[$away_id]['gc'] += $home_goals;

        if ($home_goals > $away_goals) {
            $table[$home_id]['vitorias']++;
            $table[$home_id]['pontos'] += 3;
            $table[$away_id]['derrotas']++;
        } elseif ($home_goals < $away_goals) {
            $table[$away_id]['vitorias']++;
            $table[$away_id]['pontos'] += 3;
            $table[$home_id]['derrotas']++;
        } else {
            $table[$home_id]['empates']++;
            $table[$away_id]['empates']++;
            $table[$home_id]['pontos']++;
            $table[$away_id]['pontos']++;
        }
    }

    foreach ($table as &$line) {
        $line['sg'] = $line['gp'] - $line['gc'];
    }
    unset($line);

    usort($table, function ($a, $b) {
        return [$b['pontos'], $b['sg'], $b['gp'], $a['team_name']] <=> [$a['pontos'], $a['sg'], $a['gp'], $b['team_name']];
    });

    return $table;
}

function f7pb_get_team_roster($team_id)
{
    return get_posts([
        'post_type' => 'atletas',
        'numberposts' => -1,
        'meta_key' => 'time_vinculado',
        'meta_value' => $team_id,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
}

add_filter('manage_partidas_posts_columns', function ($columns) {
    $columns['resultado'] = 'Resultado';
    $columns['data_hora_partida'] = 'Data/Hora';
    return $columns;
});

add_action('manage_partidas_posts_custom_column', function ($column, $post_id) {
    if ($column === 'resultado') {
        $home = (int) f7pb_get_meta('placar_mandante', $post_id, 0);
        $away = (int) f7pb_get_meta('placar_visitante', $post_id, 0);
        echo esc_html($home . ' x ' . $away);
    }
    if ($column === 'data_hora_partida') {
        $date = f7pb_get_meta('data_hora_partida', $post_id);
        echo $date ? esc_html(date_i18n('d/m/Y H:i', strtotime((string) $date))) : '-';
    }
}, 10, 2);
