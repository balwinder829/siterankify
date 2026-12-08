<?php defined('ALTUMCODE') || die() ?>

<footer class="relative mt-0 bg-gradient-to-b from-[#071b30] via-[#0b2239] to-[#051220] text-slate-300 font-sans border-t border-[#1084cd]/30">
    <!-- Top Accent Line & Ambient Glows (contained so language menu isn't clipped) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#38bdf8] to-transparent opacity-75"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(56, 189, 248, 0.1) 1.2px, transparent 1.2px); background-size: 26px 26px;"></div>
        <div class="absolute -top-24 right-1/4 w-96 h-48 rounded-full bg-[#1084cd]/15 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/4 w-80 h-44 rounded-full bg-[#0ea5e9]/10 blur-3xl"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Compact Mini CTA Strip -->
        <div class="pt-9 sm:pt-11">
            <div class="rounded-2xl bg-white/[0.04] border border-white/10 backdrop-blur-sm px-5 py-4 sm:px-7 sm:py-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-lg shadow-black/20">
                <div class="flex items-center gap-3.5">
                    <span class="w-10 h-10 rounded-xl bg-[#1084cd]/20 border border-[#38bdf8]/30 text-[#38bdf8] flex items-center justify-center text-sm shrink-0">
                        <i class="fas fa-bolt"></i>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-white tracking-tight m-0">Ready to optimize your website health?</h3>
                        <p class="text-xs text-slate-300/90 m-0 mt-0.5">Run an instant audit across 40+ SEO, Core Web Vitals, and server security checks.</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 shrink-0 w-full md:w-auto">
                    <a href="<?= url() ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1084cd] hover:bg-[#1994e3] text-white font-bold text-xs shadow-md shadow-[#1084cd]/30 transition-all hover:-translate-y-0.5 text-decoration-none flex-1 md:flex-initial">
                        <span>Start Free Audit</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                    <?php if(settings()->payment->is_enabled): ?>
                        <a href="<?= url('plan') ?>" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-white/[0.07] hover:bg-white/[0.13] border border-white/15 text-slate-100 font-bold text-xs transition-all text-decoration-none flex-1 md:flex-initial">
                            <span>View Pricing</span>
                        </a>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <!-- Main Footer Columns -->
        <div class="py-10 sm:py-12">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">

                <!-- Col 1: Brand, Description & Socials -->
                <div class="sm:col-span-2 lg:col-span-4 flex flex-col justify-start pr-0 lg:pr-6">
                    <a href="<?= url() ?>" class="inline-flex items-center no-underline focus:outline-none mb-3.5 group" data-logo>
                        <?= include_view(THEME_PATH . 'views/partials/logo.php', ['size' => 'md', 'is_dark' => true]) ?>
                    </a>

                    <p class="text-xs sm:text-[13px] leading-relaxed text-slate-300/85 font-normal m-0 mb-5 max-w-sm">
                        High-throughput automated technical SEO diagnostics, Core Web Vitals profiling, and white-label client PDF audit reporting.
                    </p>

                    <!-- Configured Social Icons -->
                    <?php
                    $social_items = [];
                    if(!empty(settings()->socials)) {
                        $admin_socials = require APP_PATH . 'includes/admin_socials.php';
                        foreach($admin_socials as $key => $social) {
                            if(!empty(settings()->socials->{$key})) {
                                $href = sprintf($social['format'], settings()->socials->{$key});
                                $social_items[] = [
                                    'name' => $social['name'],
                                    'icon' => $social['icon'],
                                    'url'  => $href
                                ];
                            }
                        }
                    }
                    ?>
                    <?php if(!empty($social_items)): ?>
                        <div class="flex flex-wrap items-center gap-2">
                            <?php foreach($social_items as $social_btn): ?>
                                <a href="<?= $social_btn['url'] ?>" target="_blank" rel="noopener noreferrer" title="<?= $social_btn['name'] ?>" aria-label="<?= $social_btn['name'] ?>" class="w-8 h-8 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#1084cd] hover:border-[#1084cd] hover:-translate-y-0.5 transition-all text-xs no-underline">
                                    <i class="<?= $social_btn['icon'] ?>"></i>
                                </a>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </div>

                <!-- Col 2: Platform Links -->
                <div class="lg:col-span-2 sm:col-span-1 flex flex-col">
                    <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-white m-0 mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#38bdf8]"></span>
                        Platform
                    </h3>
                    <ul class="space-y-2.5 p-0 m-0 list-none text-xs sm:text-[13px]">
                        <li>
                            <a href="<?= url() ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                SEO Audit Engine
                            </a>
                        </li>
                        <?php if(settings()->tools->is_enabled): ?>
                            <li>
                                <a href="<?= url('tools') ?>" class="inline-flex items-center gap-1.5 font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 leading-snug">
                                    <span>Technical Utilities</span>
                                    <span class="rounded-md bg-sky-500/15 px-1.5 py-0.5 text-[9px] font-extrabold text-sky-300 border border-sky-400/30 leading-none">
                                        FREE
                                    </span>
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(settings()->payment->is_enabled): ?>
                            <li>
                                <a href="<?= url('plan') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                    Pricing Plans
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(is_logged_in()): ?>
                            <li>
                                <a href="<?= url('dashboard') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                    Dashboard
                                </a>
                            </li>
                        <?php else: ?>
                            <li>
                                <a href="<?= url('register') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                    Create Free Account
                                </a>
                            </li>
                        <?php endif ?>
                    </ul>
                </div>

                <!-- Col 3: Diagnostic Tools -->
                <div class="lg:col-span-3 sm:col-span-1 flex flex-col">
                    <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-white m-0 mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                        Diagnostic Tools
                    </h3>
                    <ul class="space-y-2.5 p-0 m-0 list-none text-xs sm:text-[13px]">
                        <li>
                            <a href="<?= url('tools/dns-lookup') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                DNS Records Lookup
                            </a>
                        </li>
                        <li>
                            <a href="<?= url('tools/ssl-lookup') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                SSL Certificate Checker
                            </a>
                        </li>
                        <li>
                            <a href="<?= url('tools/ping') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                Server Ping Test
                            </a>
                        </li>
                        <li>
                            <a href="<?= url('tools/whois-lookup') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                WHOIS Domain Lookup
                            </a>
                        </li>
                        <li>
                            <a href="<?= url('tools/reverse-ip-lookup') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                Reverse IP Lookup
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Resources & Support -->
                <div class="lg:col-span-3 sm:col-span-2 flex flex-col">
                    <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-white m-0 mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Resources &amp; Support
                    </h3>
                    <ul class="space-y-2.5 p-0 m-0 list-none text-xs sm:text-[13px]">
                        <?php if(settings()->content->blog_is_enabled): ?>
                            <li>
                                <a href="<?= url('blog') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                    Knowledge Base &amp; Blog
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(settings()->email_notifications->contact && !empty(settings()->email_notifications->emails)): ?>
                            <li>
                                <a href="<?= url('contact') ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                    Contact &amp; Support
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if (!empty($data->pages)): ?>
                            <?php foreach($data->pages as $row): ?>
                                <li>
                                    <a href="<?= $row->url ?>" target="<?= $row->target ?>" class="font-medium text-slate-300 no-underline transition-all hover:text-white hover:translate-x-0.5 inline-block leading-snug">
                                        <?= trim($row->title) ?>
                                    </a>
                                </li>
                            <?php endforeach ?>
                        <?php endif ?>
                    </ul>
                </div>

            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-2.5 gap-y-1">
                <span>&copy; <?= date('Y') ?> <span class="font-semibold text-white"><?= settings()->main->title ?></span>. All rights reserved.</span>
                <span class="text-slate-600 hidden sm:inline">•</span>
                <span>Built by <strong class="font-semibold text-slate-200">Sortiq Solutions Pvt Ltd</strong></span>
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/25 text-[11px] font-semibold text-emerald-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 sr-pulse-dot"></span>
                    <span>All Systems Operational</span>
                </span>

                <?php if(count(\Altum\Language::$active_languages) > 1): ?>
                    <div class="relative">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/[0.06] px-3 py-1.5 text-[11px] font-semibold text-slate-200 transition-colors hover:bg-white/[0.12] hover:text-white focus:outline-none cursor-pointer"
                            onclick="this.nextElementSibling.classList.toggle('hidden'); event.stopPropagation();"
                        >
                            <i class="fas fa-globe text-[#38bdf8] text-[10px]"></i>
                            <span><?= \Altum\Language::$name ?></span>
                            <i class="fas fa-chevron-up text-[7px] text-slate-400"></i>
                        </button>

                        <div class="absolute bottom-full right-0 sm:right-auto sm:left-1/2 sm:-translate-x-1/2 z-50 mb-2 hidden w-40 overflow-hidden rounded-xl border border-slate-700 bg-[#0b2239] p-1.5 shadow-2xl text-left">
                            <?php foreach(\Altum\Language::$languages_ordered as $language): ?>
                                <?php if($language['status']): ?>
                                    <?php
                                    $new_url = match(\Altum\Router::$controller_key) {
                                        'pages', 'page' => SITE_URL . $language['code'] . '/' . 'pages',
                                        'blog' => SITE_URL . $language['code'] . '/' . 'blog',
                                        default => SITE_URL . $language['code'] . '/' . \Altum\Router::$original_request . (\Altum\Router::$original_request_query ? '?' . \Altum\Router::$original_request_query : null)
                                    };
                                    ?>
                                    <a
                                        href="<?= $new_url ?>"
                                        class="block rounded-lg px-2.5 py-1.5 text-[11px] font-semibold text-slate-200 no-underline transition-colors hover:bg-[#1084cd] hover:text-white"
                                        onclick="set_cookie('set_language', '<?= $language['name'] ?>', 90, '<?= COOKIE_PATH ?>');"
                                    >
                                        <?= $language['name'] ?>
                                    </a>
                                <?php endif ?>
                            <?php endforeach ?>
                        </div>
                    </div>
                <?php endif ?>
            </div>
        </div>

    </div>
</footer>

<script>
    document.addEventListener('click', function(event) {
        document.querySelectorAll('footer .absolute.z-50').forEach(function(menu) {
            if (!menu.parentElement.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    });
</script>
