<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-gray-100 text-gray-900'); ?>>
<?php wp_body_open(); ?>
<header class="bg-gray-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
        <a class="font-bold text-xl" href="<?php echo esc_url(home_url('/')); ?>">F7PB</a>
        <nav class="flex gap-3 text-sm">
            <a class="hover:underline" href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a class="hover:underline" href="<?php echo esc_url(home_url('/campeonato')); ?>">Campeonato</a>
            <a class="hover:underline" href="<?php echo esc_url(home_url('/clubes')); ?>">Clubes</a>
        </nav>
    </div>
</header>
