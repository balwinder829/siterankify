<?php defined('ALTUMCODE') || die(); ?>

<section class="hero-main-section relative bg-white border-b border-slate-200 overflow-hidden flex items-center font-sans">
    <div class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 py-12 sm:py-16 lg:py-20">
        <?= \Altum\Alerts::output_alerts() ?>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.12] mb-4 max-w-4xl mx-auto">
            Page Not Found
        </h1>

        <p class="text-base sm:text-lg lg:text-xl text-slate-600 font-normal max-w-2xl mx-auto mb-8 sm:mb-10 leading-relaxed">
            <?= l('not_found.subheader') ?>
        </p>

        <!-- Glowing Hero-Style Error Card -->
        <div class="max-w-2xl mx-auto relative">
            <div class="absolute -inset-2 rounded-3xl opacity-25 blur-2xl pointer-events-none -z-10"
                 style="background: radial-gradient(circle at 20% 30%, #1084cd 0%, transparent 60%), radial-gradient(circle at 80% 70%, #14b8a6 0%, transparent 60%);">
            </div>

            <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/60 relative z-10">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between bg-slate-50 border border-slate-200 rounded-xl p-3 sm:p-3.5 gap-3">
                    <div class="flex items-center gap-3 px-2 text-left min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-200/80 text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fas fa-compass text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 m-0 leading-snug">Error 404 &bull; Missing Page</p>
                            <p class="text-xs text-slate-500 m-0 truncate">The link may be broken or the page was moved.</p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                        <?php if(is_logged_in()): ?>
                            <a href="<?= url('dashboard') ?>" class="h-11 px-5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold text-sm transition-all whitespace-nowrap text-decoration-none inline-flex items-center justify-center gap-2">
                                <i class="fas fa-th-large text-xs text-slate-500"></i>
                                <span><?= l('dashboard.menu') ?></span>
                            </a>
                        <?php endif ?>

                        <a href="<?= url() ?>" class="h-11 px-6 rounded-lg bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold text-sm transition-all whitespace-nowrap text-decoration-none inline-flex items-center justify-center gap-2 shadow-md shadow-blue-500/25 group">
                            <span><?= l('not_found.button') ?></span>
                            <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-center">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/80 text-xs font-semibold">
                    <i class="fas fa-exclamation-circle text-blue-600 text-[11px]"></i>
                    <span>HTTP 404 &bull; Back on track with SiteRankify SEO Audits</span>
                </span>
            </div>
        </div>
    </div>
</section>
