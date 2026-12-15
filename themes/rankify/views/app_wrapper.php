<?php defined('ALTUMCODE') || die() ?>
<!DOCTYPE html>
<html lang="<?= \Altum\Language::$code ?>" dir="<?= l('direction') ?>">
    <head>
        <title><?= \Altum\Title::get() ?></title>
        <base href="<?= SITE_URL; ?>">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

        <?php if(\Altum\Plugin::is_active('pwa') && settings()->pwa->is_enabled): ?>
            <meta name="theme-color" content="<?= settings()->pwa->theme_color ?>"/>

            <?php if(settings()->pwa->is_fullscreen ?? true): ?>
                <meta name="apple-mobile-web-app-capable" content="yes">
                <meta name="mobile-web-app-capable" content="yes">
                <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
            <?php endif ?>

			<?= pwa_generate_dynamic_splash_screen_links() ?>

            <link rel="manifest" href="<?= SITE_URL . UPLOADS_URL_PATH . \Altum\Uploads::get_path('pwa') . 'manifest.json' ?>" />
        <?php endif ?>

        <?php if(\Altum\Meta::$description): ?>
            <meta name="description" content="<?= \Altum\Meta::$description ?>" />
        <?php endif ?>
        <?php if(\Altum\Meta::$keywords): ?>
            <meta name="keywords" content="<?= \Altum\Meta::$keywords ?>" />
        <?php endif ?>

        <?php \Altum\Meta::output() ?>

        <?php if(\Altum\Meta::$canonical): ?>
            <link rel="canonical" href="<?= \Altum\Meta::$canonical ?>" />
        <?php endif ?>

        <?php if(\Altum\Meta::$robots): ?>
            <meta name="robots" content="<?= \Altum\Meta::$robots ?>">
        <?php endif ?>

        <?php if(\Altum\Meta::$link_alternate): ?>
            <link rel="alternate" href="<?= SITE_URL . \Altum\Router::$original_request ?>" hreflang="x-default" />
            <?php if(count(\Altum\Language::$active_languages) > 1): ?>
                <?php foreach(\Altum\Language::$active_languages as $language_name => $language_code): ?>
                    <?php if(settings()->main->default_language != $language_name): ?>
                        <link rel="alternate" href="<?= SITE_URL . $language_code . '/' . \Altum\Router::$original_request ?>" hreflang="<?= $language_code ?>" />
                    <?php endif ?>
                <?php endforeach ?>
            <?php endif ?>
        <?php endif ?>

        <?php if(!empty(settings()->main->favicon) && file_exists(UPLOADS_PATH . 'favicon/' . settings()->main->favicon)): ?>
            <link href="<?= settings()->main->favicon_full_url ?>" rel="icon" />
        <?php else: ?>
            <link href="<?= ASSETS_FULL_URL ?>images/favicon.svg?v=<?= PRODUCT_CODE ?>" rel="icon" type="image/svg+xml" />
        <?php endif ?>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&family=Raleway:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&display=swap" rel="stylesheet">

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                50:  '#f0f9ff',
                                100: '#e0f2fe',
                                200: '#bae6fd',
                                300: '#7dd3fc',
                                400: '#38bdf8',
                                500: '#1084cd',
                                600: '#0c6fae',
                                700: '#085384',
                                800: '#0b2b48',
                                900: '#081d32',
                            },
                            navy: {
                                800: '#0e2e4e',
                                900: '#0b2239',
                                950: '#051321',
                            },
                            teal: {
                                400: '#2dd4bf',
                                500: '#14b8a6',
                                600: '#0d9488',
                            }
                        },
                        fontFamily: {
                            sans: ['Montserrat', 'Raleway', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                            heading: ['Montserrat', 'Raleway', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        }
                    }
                }
            }
        </script>

        <!-- SiteRankify Core Design System (Tailwind & Modern CSS) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="<?= ASSETS_FULL_URL ?>css/libraries/select2.css?v=<?= PRODUCT_CODE . '.' . @filemtime(THEME_PATH . 'assets/css/libraries/select2.css') ?>" rel="stylesheet" media="screen,print">
        <link href="<?= ASSETS_FULL_URL ?>css/siterankify.css?v=<?= PRODUCT_CODE . '.' . @filemtime(THEME_PATH . 'assets/css/siterankify.css') ?>" rel="stylesheet" media="screen,print">

        <?= \Altum\Event::get_content('head') ?>



        <?php if(!empty(settings()->custom->head_js)): ?>
            <?= get_settings_custom_head_js() ?>
        <?php endif ?>

        <?php if(!empty(settings()->custom->head_css)): ?>
            <style><?= settings()->custom->head_css ?></style>
        <?php endif ?>

        <style>
            body {
                -webkit-touch-callout: none;
                -webkit-user-select: none;
                -khtml-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
                transition: opacity 0.05s ease-out, filter 0.15s ease;
            }
        </style>
    </head>

    <body class="<?= l('direction') == 'rtl' ? 'rtl' : null ?> app <?= \Altum\ThemeStyle::get() == 'dark' ? 'cc--darkmode' : null ?>" data-theme-style="<?= \Altum\ThemeStyle::get() ?>">
        <?php if(!empty(settings()->custom->body_content)): ?>
            <?= settings()->custom->body_content ?>
        <?php endif ?>

        <?php //ALTUMCODE:DEMO if(DEMO) echo include_view(THEME_PATH . 'views/partials/ac_banner.php', ['demo_url' => 'https://66audit.com/demo/', 'product_name' => PRODUCT_NAME, 'product_url' => PRODUCT_URL]) ?>
        <?php if(settings()->main->admin_spotlight_is_enabled || settings()->main->user_spotlight_is_enabled) require THEME_PATH . 'views/partials/spotlight.php' ?>
        <?php if(\Altum\Plugin::is_active('pwa') && settings()->pwa->is_enabled && settings()->pwa->display_install_bar) require \Altum\Plugin::get('pwa')->path . 'views/partials/pwa.php' ?>

        <div id="app_overlay" class="app-overlay" style="display: none"></div>

        <div class="app-container">
            <?= $this->views['app_sidebar'] ?>

            <section class="app-content">
                <?php require THEME_PATH . 'views/partials/js_welcome.php' ?>
                <?php require THEME_PATH . 'views/partials/admin_impersonate_user.php' ?>
                <?php require THEME_PATH . 'views/partials/team_delegate_access.php' ?>
                <?php require THEME_PATH . 'views/partials/announcements.php' ?>
                <?php require THEME_PATH . 'views/partials/cookie_consent.php' ?>
                <?php require THEME_PATH . 'views/partials/ad_blocker_detector.php' ?>
                <?php if(\Altum\Plugin::is_active('push-notifications') && settings()->push_notifications->is_enabled) require \Altum\Plugin::get('push-notifications')->path . 'views/partials/push_notifications_js.php' ?>

                <!-- Mobile Drawer Toggle Bar (< 1024px only; no header on desktop) -->
                <div class="lg:hidden sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-3.5 py-2.5 flex items-center justify-between d-print-none">
                    <button class="h-9 w-9 rounded-xl bg-slate-100 hover:bg-slate-200/90 text-slate-700 hover:text-slate-900 border border-slate-200/90 flex items-center justify-center transition-all focus:outline-none cursor-pointer shadow-2xs shrink-0" type="button" id="app_menu_toggler" data-toggle-sidebar onclick="if(window.toggle_app_sidebar) window.toggle_app_sidebar();" aria-label="<?= l('global.accessibility.toggle_navigation') ?>">
                        <i class="fas fa-bars text-sm pointer-events-none"></i>
                    </button>

                    <a href="<?= url() ?>" class="group inline-flex items-center text-decoration-none" data-logo>
                        <?= include_view(THEME_PATH . 'views/partials/logo.php', ['size' => 'sm']) ?>
                    </a>
                </div>

                <div class="py-3 sm:py-4 px-3 sm:px-4 lg:px-6 flex-1">
                    <?php require THEME_PATH . 'views/partials/ads_header.php' ?>

                    <main class="altum-animate altum-animate-fill-none altum-animate-fade-in">
                        <?= $this->views['content'] ?>
                    </main>

                    <?php require THEME_PATH . 'views/partials/ads_footer.php' ?>
                </div>
            </section>
        </div>

        <?= \Altum\Event::get_content('modals') ?>

        <?php require THEME_PATH . 'views/partials/js_global_variables.php' ?>

        <?php foreach(['libraries/jquery.min.js', 'libraries/popper.min.js', 'libraries/bootstrap.min.js', 'custom.js', 'libraries/select2.min.js'] as $file): ?>
            <script src="<?= ASSETS_FULL_URL ?>js/<?= $file ?>?v=<?= PRODUCT_CODE . ($file == 'custom.js' ? '.' . @filemtime(THEME_PATH . 'assets/js/custom.js') : null) ?>"></script>
        <?php endforeach ?>

        <?php foreach(['libraries/fontawesome.min.js', 'libraries/fontawesome-solid.min.js', 'libraries/fontawesome-brands.modified.js'] as $file): ?>
            <script src="<?= ASSETS_FULL_URL ?>js/<?= $file ?>?v=<?= PRODUCT_CODE ?>" defer></script>
        <?php endforeach ?>

        <?= \Altum\Event::get_content('javascript') ?>

        <script>
    'use strict';

        window.toggle_app_sidebar = () => {
            const body = document.body;
            body.classList.toggle('app-sidebar-opened');

            const overlay = document.querySelector('#app_overlay');
            if(overlay) {
                if(body.classList.contains('app-sidebar-opened')) {
                    overlay.style.display = 'block';
                    body.style.overflow = 'hidden';
                } else {
                    overlay.style.display = 'none';
                    body.style.overflow = '';
                }
            }
        };

        // Delegated click listener for toggler, close button, and overlay
        document.addEventListener('click', function(event) {
            const toggler = event.target.closest('#app_menu_toggler, [data-toggle-sidebar]');
            if(toggler) {
                event.preventDefault();
                event.stopPropagation();
                window.toggle_app_sidebar();
                return;
            }

            if(event.target.closest('#app_overlay')) {
                event.preventDefault();
                if(document.body.classList.contains('app-sidebar-opened')) {
                    window.toggle_app_sidebar();
                }
            }
        });

        // Close sidebar when pressing ESC key
        document.addEventListener('keydown', function(event) {
            if(event.key === 'Escape' && document.body.classList.contains('app-sidebar-opened')) {
                window.toggle_app_sidebar();
            }
        });

            /* Custom select implementation */
    $('select:not([multiple="multiple"]):not([class="input-group-text"]):not([class="custom-select custom-select-sm"]):not([class^="ql"]):not([data-is-not-custom-select])').each(function() {
        let $select = $(this);
        let select2_options = {
            dir: <?= json_encode(l('direction')) ?>,
            minimumResultsForSearch: 5,
            width: '100%',
            language: {
                noResults: () => <?= json_encode(l('global.no_data')) ?>
            }
        };

        if($select.attr('data-placeholder')) {
            select2_options.placeholder = $select.attr('data-placeholder');
        }

        $select.select2(select2_options);

        /* Make sure to trigger the select when the label is clicked as well */
        let selectId = $select.attr('id');
        if(selectId) {
            $('label[for="' + selectId + '"]').on('click', function(event) {
                event.preventDefault();
                $select.select2('open');
            });
        }
    });
        </script>
    </body>
</html>
