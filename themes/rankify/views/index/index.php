<?php defined('ALTUMCODE') || die() ?>

<!-- ============================================================
     HERO SECTION (Clean Split Showcase with Generated Illustration)
     ============================================================ -->
<section class="hero-main-section relative bg-gradient-to-b from-[#f4f7fc] via-white to-white border-b border-slate-200 overflow-hidden flex items-center">
    <!-- Subtle Ambient Brand-Blue Dot Matrix & Soft Glow Backdrop -->
    <div class="absolute inset-0 pointer-events-none z-0" style="background-image: radial-gradient(rgba(16, 132, 205, 0.14) 1.25px, transparent 1.25px); background-size: 26px 26px;"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full opacity-20 blur-3xl pointer-events-none z-0" style="background: radial-gradient(circle, #1084cd 0%, transparent 70%);"></div>
    <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full opacity-15 blur-3xl pointer-events-none z-0" style="background: radial-gradient(circle, #14b8a6 0%, transparent 70%);"></div>

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-10 sm:py-14 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            <!-- Left Column: Copy, Audit Form & Quick Trust Pills -->
            <div class="lg:col-span-7 text-center lg:text-left">
                <?= \Altum\Alerts::output_alerts() ?>

                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50/90 border border-blue-200/80 text-blue-700 text-xs font-bold mb-5 shadow-2xs">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                    </span>
                    <span>Instant Technical SEO &amp; Speed Diagnostics</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-[3.4rem] font-extrabold text-slate-900 tracking-tight leading-[1.1] mb-4">
                    SEO <span class="bg-gradient-to-r from-[#1084cd] to-[#14b8a6] bg-clip-text text-transparent">Audits &amp; Tools</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 font-normal max-w-2xl mx-auto lg:mx-0 mb-7 leading-relaxed">
                    Get your webpages audited professionally and improve your search rankings, speed, and technical health in seconds.
                </p>

                <!-- Main Audit Form Card -->
                <div class="max-w-2xl mx-auto lg:mx-0 relative">
                    <div class="absolute -inset-2 rounded-3xl opacity-25 blur-2xl pointer-events-none -z-10"
                         style="background: radial-gradient(circle at 20% 30%, #1084cd 0%, transparent 60%), radial-gradient(circle at 80% 70%, #14b8a6 0%, transparent 60%);">
                    </div>

                    <div class="bg-white p-2 sm:p-2.5 rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/60 relative z-10">
                        <form action="<?= url('audit-create') ?>" method="post" id="index_audit_form" class="relative" data-show-progress>
                            <input type="hidden" name="token" value="<?= \Altum\Csrf::get('token') ?>" />
                            <input type="hidden" name="type" value="single" />
                            <input type="hidden" name="is_public" value="1" />
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center bg-slate-50 hover:bg-slate-100/70 focus-within:bg-white border border-slate-200 rounded-xl p-1.5 sm:p-2 gap-2.5 transition-all">

                                <!-- Input Box -->
                                <div class="flex items-center flex-1 min-w-0 px-3 py-1.5">
                                    <div class="flex items-center gap-2 text-slate-400 shrink-0 select-none mr-2.5">
                                        <i class="fas fa-globe text-slate-400 text-base sm:text-lg"></i>
                                        <span class="text-sm font-semibold text-slate-400 hidden xs:inline">https://</span>
                                    </div>
                                    <input type="text" name="url" id="index_url_input"
                                        class="w-full bg-transparent text-slate-900 text-base sm:text-lg font-medium border-0 focus:outline-none focus:ring-0 p-0 m-0 placeholder:text-slate-400"
                                        placeholder="example.com/" maxlength="2048" required="required" autocomplete="off" />
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" name="submit" data-is-ajax
                                    class="h-12 px-7 rounded-lg bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold text-sm sm:text-base transition-all whitespace-nowrap cursor-pointer inline-flex items-center justify-center gap-2.5 border-0 shrink-0 shadow-md shadow-blue-500/25 group">
                                    <span>Start audit</span>
                                    <i class="fas fa-arrow-right text-sm transition-transform group-hover:translate-x-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Inline Error Container -->
                    <div id="index_audit_error" class="hidden mt-4 text-left bg-white rounded-2xl border border-rose-200 shadow-lg shadow-rose-100/60 px-4 py-3.5 sm:px-5 items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fas fa-exclamation-triangle text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-rose-600 m-0 mb-0.5">Audit Error</p>
                            <div id="index_audit_error_message" class="text-xs sm:text-sm font-medium text-slate-700 leading-relaxed"></div>
                        </div>
                        <button type="button" onclick="const el = document.getElementById('index_audit_error'); el.classList.add('hidden'); el.classList.remove('flex');" class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center border-0 cursor-pointer shrink-0 transition-colors" aria-label="Dismiss error">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>

                    <!-- Guest Limit & Feature Trust Chips -->
                    <div class="mt-4 flex flex-col gap-3 items-center lg:items-start">
                        <?php if(!is_logged_in()): ?>
                            <?php
                            $guest_limit = (int) ($data->guest_audits_limit ?? 2);
                            $guest_used = (int) ($data->guest_audits_used ?? 0);
                            $guest_remaining = max(0, $guest_limit - $guest_used);
                            ?>
                            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs text-slate-500 font-medium">
                                <?php if($guest_remaining > 0): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/80 font-semibold">
                                        <i class="fas fa-bolt text-blue-600 text-[11px]"></i>
                                        <?= $guest_remaining ?> of <?= $guest_limit ?> free website <?= $guest_remaining === 1 ? 'check' : 'checks' ?> remaining without login
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 font-semibold">
                                        <i class="fas fa-lock text-amber-600 text-[11px]"></i>
                                        <span>Free guest limit reached (<?= $guest_limit ?>/<?= $guest_limit ?>).</span>
                                        <a href="<?= url('login?redirect=plan') ?>" class="text-blue-600 hover:underline font-bold">Login</a>
                                        <span>or</span>
                                        <a href="<?= url('register?redirect=plan') ?>" class="text-blue-600 hover:underline font-bold">Sign up &amp; buy a plan</a>
                                    </span>
                                <?php endif ?>
                            </div>
                        <?php endif ?>

                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-x-5 gap-y-2 text-xs font-semibold text-slate-500">
                            <span class="inline-flex items-center gap-1.5"><i class="fas fa-check-circle text-emerald-500"></i> 40+ SEO Checks</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fas fa-tachometer-alt text-blue-600"></i> Core Web Vitals</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fas fa-shield-alt text-teal-600"></i> SSL &amp; Security</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fas fa-file-pdf text-rose-500"></i> White-Label PDF</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Interactive Audit Preview Card -->
            <div class="lg:col-span-5">
                <div class="relative max-w-lg mx-auto">
                    <div class="absolute -inset-4 rounded-3xl opacity-30 blur-2xl pointer-events-none"
                         style="background: radial-gradient(circle at 25% 25%, #1084cd 0%, transparent 65%), radial-gradient(circle at 80% 75%, #14b8a6 0%, transparent 65%);">
                    </div>

                    <div class="relative rounded-3xl bg-white border border-slate-200/90 shadow-2xl shadow-slate-200/70 overflow-hidden">
                        <!-- Mini Browser Top Bar -->
                        <div class="px-4 py-3 bg-slate-50/90 border-b border-slate-200/80 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            </div>
                            <div class="flex-1 min-w-0 bg-white border border-slate-200/90 rounded-lg px-2.5 py-1 flex items-center gap-1.5 text-[11px] font-semibold text-slate-500">
                                <i class="fas fa-lock text-emerald-500 text-[10px] shrink-0"></i>
                                <span class="truncate">example.com &mdash; Audit Snapshot</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold shrink-0">A+</span>
                        </div>

                        <!-- Score & Bars Header -->
                        <div class="p-5 space-y-4">
                            <div class="flex items-center gap-4">
                                <!-- Animated SVG Gauge -->
                                <div class="relative w-24 h-24 shrink-0">
                                    <svg viewBox="0 0 100 100" class="w-full h-full">
                                        <defs>
                                            <linearGradient id="heroScoreGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#1084cd" />
                                                <stop offset="100%" stop-color="#14b8a6" />
                                            </linearGradient>
                                        </defs>
                                        <circle cx="50" cy="50" r="42" fill="transparent" stroke="#f1f5f9" stroke-width="9"></circle>
                                        <circle id="hero_score_ring" cx="50" cy="50" r="42" fill="transparent" stroke="url(#heroScoreGrad)" stroke-width="9" stroke-dasharray="253, 264" stroke-linecap="round" transform="rotate(-90 50 50)" class="transition-all duration-500"></circle>
                                    </svg>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <div class="flex items-baseline">
                                            <span id="hero_score_value" class="text-2xl font-extrabold text-slate-900 leading-none">96</span>
                                            <span class="text-[11px] font-bold text-slate-400 ml-0.5">%</span>
                                        </div>
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 mt-0.5">Score</span>
                                    </div>
                                </div>

                                <!-- Category Progress Summary -->
                                <div class="flex-1 min-w-0 space-y-2.5">
                                    <div>
                                        <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                            <span class="text-slate-700">On-Page SEO</span>
                                            <span class="text-emerald-600">98%</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-emerald-500" style="width: 98%;"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                            <span class="text-slate-700">Core Web Vitals</span>
                                            <span class="text-blue-600">94%</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-blue-600" style="width: 94%;"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                            <span class="text-slate-700">Security &amp; SSL</span>
                                            <span class="text-teal-600">100%</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-teal-500" style="width: 100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Interactive Preview Tabs -->
                            <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-1 flex items-center gap-1" role="tablist">
                                <button type="button" data-hero-tab="seo" class="hero-preview-tab flex-1 py-1.5 px-2.5 rounded-xl text-[11px] font-bold bg-white text-blue-600 shadow-xs border border-slate-200/70 cursor-pointer transition-all">On-Page SEO</button>
                                <button type="button" data-hero-tab="speed" class="hero-preview-tab flex-1 py-1.5 px-2.5 rounded-xl text-[11px] font-bold text-slate-600 hover:text-slate-900 bg-transparent border border-transparent cursor-pointer transition-all">Speed</button>
                                <button type="button" data-hero-tab="security" class="hero-preview-tab flex-1 py-1.5 px-2.5 rounded-xl text-[11px] font-bold text-slate-600 hover:text-slate-900 bg-transparent border border-transparent cursor-pointer transition-all">Security</button>
                            </div>

                            <!-- Tab Panels -->
                            <div class="space-y-2 text-left">
                                <div data-hero-panel="seo" class="hero-preview-panel space-y-2">
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-check-circle text-emerald-500"></i> Title &amp; Meta Tags</span>
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Optimal</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-check-circle text-emerald-500"></i> Heading Hierarchy (H1&ndash;H6)</span>
                                        <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">Passed</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-check-circle text-emerald-500"></i> Sitemap &amp; Robots.txt</span>
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Indexed</span>
                                    </div>
                                </div>

                                <div data-hero-panel="speed" class="hero-preview-panel hidden space-y-2">
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-bolt text-blue-600"></i> Server Response (TTFB)</span>
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">120 ms</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-compress-alt text-teal-600"></i> GZIP &amp; HTTP/2 Protocol</span>
                                        <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">Enabled</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-mobile-alt text-emerald-600"></i> Mobile Speed Score</span>
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">94 / 100</span>
                                    </div>
                                </div>

                                <div data-hero-panel="security" class="hero-preview-panel hidden space-y-2">
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-shield-alt text-emerald-600"></i> SSL / TLS Certificate</span>
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Valid</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-lock text-blue-600"></i> HTTPS Redirect &amp; HSTS</span>
                                        <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">Enforced</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800"><i class="fas fa-check-double text-teal-600"></i> Safe Browsing &amp; Threats</span>
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Clean</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer Strip -->
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold text-slate-500">
                                <span class="inline-flex items-center gap-1.5"><i class="fas fa-check-circle text-emerald-500"></i> 38 Passed &middot; 2 Minor</span>
                                <span class="inline-flex items-center gap-1 text-blue-600 font-bold"><i class="fas fa-file-pdf text-rose-500"></i> PDF Export Ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php
/* Alternate homepage sections cleanly after the white Hero: #1084cd Blue <-> #FFFFFF White */
$home_section_step = 1;
$workflow_is_blue = ($home_section_step++ % 2 === 1);

$render_section_backdrop = static function(bool $is_blue, bool $flip = false): void {
    if($is_blue) {
        $dot_style = 'background-image: radial-gradient(rgba(255, 255, 255, 0.22) 1.25px, transparent 1.25px); background-size: 26px 26px;';
        $glow_a_pos = $flip ? '-top-28 -left-28' : '-top-28 -right-28';
        $glow_b_pos = $flip ? '-bottom-28 -right-28' : '-bottom-28 -left-28';
        echo '<div class="absolute inset-0 pointer-events-none z-0" style="' . $dot_style . '"></div>';
        echo '<div class="absolute ' . $glow_a_pos . ' w-96 h-96 rounded-full opacity-20 blur-3xl pointer-events-none z-0" style="background: radial-gradient(circle, #38bdf8 0%, transparent 70%);"></div>';
        echo '<div class="absolute ' . $glow_b_pos . ' w-80 h-80 rounded-full opacity-15 blur-3xl pointer-events-none z-0" style="background: radial-gradient(circle, #2dd4bf 0%, transparent 70%);"></div>';
    } else {
        $dot_style = 'background-image: radial-gradient(rgba(16, 132, 205, 0.13) 1.25px, transparent 1.25px); background-size: 26px 26px;';
        $glow_a_pos = $flip ? '-top-24 -left-24' : '-top-24 -right-24';
        $glow_b_pos = $flip ? '-bottom-24 -right-24' : '-bottom-24 -left-24';
        echo '<div class="absolute inset-0 pointer-events-none z-0" style="' . $dot_style . '"></div>';
        echo '<div class="absolute ' . $glow_a_pos . ' w-80 h-80 rounded-full opacity-15 blur-3xl pointer-events-none z-0" style="background: radial-gradient(circle, #bae6fd 0%, transparent 70%);"></div>';
        echo '<div class="absolute ' . $glow_b_pos . ' w-80 h-80 rounded-full opacity-15 blur-3xl pointer-events-none z-0" style="background: radial-gradient(circle, #ccfbf1 0%, transparent 70%);"></div>';
    }
};
?>
<!-- ============================================================
     3-STEP WORKFLOW & 40+ SEO TESTS (Unified Diagnostic Section)
     ============================================================ -->
<section class="relative overflow-hidden <?= $workflow_is_blue ? 'bg-gradient-to-br from-[#1084cd] via-[#0e78bc] to-[#0a65a3] border-b border-[#095b93]' : 'bg-white border-b border-slate-200' ?> py-14 sm:py-20">
    <?php $render_section_backdrop($workflow_is_blue, false); ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider mb-3 <?= $workflow_is_blue ? 'bg-white/15 border border-white/25 text-white' : 'bg-blue-50 border border-blue-200 text-blue-700' ?>">
                <i class="fas fa-bolt text-[10px] <?= $workflow_is_blue ? 'text-amber-300' : 'text-blue-600' ?>"></i>
                <span>How It Works</span>
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold <?= $workflow_is_blue ? 'text-white' : 'text-slate-900' ?> tracking-tight leading-tight m-0">
                From URL to SEO Clarity in 3 Steps
            </h2>
            <p class="text-sm sm:text-base <?= $workflow_is_blue ? 'text-sky-100' : 'text-slate-600' ?> mt-2.5 leading-relaxed mb-0">
                Run a deep crawl of meta tags, Core Web Vitals, SSL, and crawlability without any setup.
            </p>
        </div>

        <!-- 3 Process Steps -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 text-left mb-12 sm:mb-14">
            <!-- Step 1 -->
            <div class="<?= $workflow_is_blue ? 'bg-white border border-white/30 shadow-xl shadow-slate-900/15' : 'bg-slate-50 border border-slate-200/90 shadow-xs hover:bg-white' ?> rounded-2xl p-6 sm:p-7 flex flex-col justify-between hover:-translate-y-1 transition-all duration-200">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl bg-[#1084cd] text-white font-extrabold text-xs tracking-wide shadow-xs">
                            STEP 01
                        </span>
                        <span class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-[#1084cd] flex items-center justify-center text-base">
                            <i class="fas fa-link"></i>
                        </span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2 leading-snug">Paste your URL.</h3>
                    <p class="text-xs sm:text-sm text-slate-600 m-0 leading-relaxed font-normal">Enter any single webpage, domain, sitemap, or raw HTML snippet to inspect.</p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Zero config needed</span>
                    <i class="fas fa-arrow-right text-[#1084cd]"></i>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="<?= $workflow_is_blue ? 'bg-white border border-white/30 shadow-xl shadow-slate-900/15' : 'bg-slate-50 border border-slate-200/90 shadow-xs hover:bg-white' ?> rounded-2xl p-6 sm:p-7 flex flex-col justify-between hover:-translate-y-1 transition-all duration-200">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl bg-[#1084cd] text-white font-extrabold text-xs tracking-wide shadow-xs">
                            STEP 02
                        </span>
                        <span class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-[#1084cd] flex items-center justify-center text-base">
                            <i class="fas fa-radar"></i>
                        </span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2 leading-snug">Run the deep audit.</h3>
                    <p class="text-xs sm:text-sm text-slate-600 m-0 leading-relaxed font-normal">Our engine tests 40+ SEO, PageSpeed, mobile, and security signals in seconds.</p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>40+ automated checks</span>
                    <i class="fas fa-arrow-right text-[#1084cd]"></i>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="<?= $workflow_is_blue ? 'bg-white border border-white/30 shadow-xl shadow-slate-900/15' : 'bg-slate-50 border border-slate-200/90 shadow-xs hover:bg-white' ?> rounded-2xl p-6 sm:p-7 flex flex-col justify-between hover:-translate-y-1 transition-all duration-200">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl bg-[#1084cd] text-white font-extrabold text-xs tracking-wide shadow-xs">
                            STEP 03
                        </span>
                        <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center text-base">
                            <i class="fas fa-file-pdf"></i>
                        </span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2 leading-snug">Fix issues &amp; export.</h3>
                    <p class="text-xs sm:text-sm text-slate-600 m-0 leading-relaxed font-normal">Follow prioritized recommendations and download white-label PDF reports.</p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Ready for clients</span>
                    <i class="fas fa-check-circle text-emerald-500"></i>
                </div>
            </div>
        </div>

        <!-- 40+ SEO Parameters Category Grid (Zero orphan pills, structured 3-column coverage) -->
        <div class="pt-10 border-t <?= $workflow_is_blue ? 'border-white/20' : 'border-slate-200' ?>">
            <div class="text-center max-w-3xl mx-auto mb-8">
                <h3 class="text-xl sm:text-2xl font-extrabold <?= $workflow_is_blue ? 'text-white' : 'text-slate-900' ?> tracking-tight leading-snug inline-flex items-center gap-2 justify-center m-0">
                    <span>Over 40+ Parameters Tested Instantly</span>
                    <i class="fas fa-bolt <?= $workflow_is_blue ? 'text-amber-300' : 'text-blue-600' ?> text-base"></i>
                </h3>
                <p class="text-xs sm:text-sm <?= $workflow_is_blue ? 'text-sky-100' : 'text-slate-600' ?> mt-2 mb-0 leading-relaxed">
                    Structured diagnostics covering on-page markup, loading performance, and server security.
                </p>
            </div>

            <?php
            $seo_test_groups = [
                [
                    'title' => 'On-Page & Content SEO',
                    'icon' => 'fas fa-search',
                    'items' => [
                        ['icon' => 'fas fa-heading', 'title' => 'Title Tag & Length'],
                        ['icon' => 'fas fa-align-left', 'title' => 'Meta Description'],
                        ['icon' => 'fas fa-list-ol', 'title' => 'H1–H6 Heading Tree'],
                        ['icon' => 'fas fa-tags', 'title' => 'Meta Keywords & Ratio'],
                        ['icon' => 'fas fa-images', 'title' => 'Image Alt Attributes'],
                        ['icon' => 'fas fa-share-nodes', 'title' => 'OpenGraph Social Tags'],
                    ]
                ],
                [
                    'title' => 'Speed & Performance',
                    'icon' => 'fas fa-tachometer-alt',
                    'items' => [
                        ['icon' => 'fas fa-stopwatch', 'title' => 'Response Time (TTFB)'],
                        ['icon' => 'fas fa-weight-hanging', 'title' => 'Total Page Size'],
                        ['icon' => 'fas fa-compress-alt', 'title' => 'GZIP / Brotli Compression'],
                        ['icon' => 'fas fa-network-wired', 'title' => 'HTTP/2 Protocol Support'],
                        ['icon' => 'fas fa-mobile-alt', 'title' => 'Mobile Viewport & Preview'],
                        ['icon' => 'fas fa-gauge-high', 'title' => 'Core Web Vitals Score'],
                    ]
                ],
                [
                    'title' => 'Security & Crawlability',
                    'icon' => 'fas fa-shield-alt',
                    'items' => [
                        ['icon' => 'fas fa-lock', 'title' => 'Valid SSL Certificate'],
                        ['icon' => 'fas fa-user-shield', 'title' => 'HSTS Security Header'],
                        ['icon' => 'fas fa-robot', 'title' => 'robots.txt Inspection'],
                        ['icon' => 'fas fa-sitemap', 'title' => 'sitemap.xml Verification'],
                        ['icon' => 'fas fa-link', 'title' => 'Canonical URL Check'],
                        ['icon' => 'fas fa-eye-slash', 'title' => 'Noindex & Safe Browsing'],
                    ]
                ]
            ];
            ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 text-left">
                <?php foreach($seo_test_groups as $group): ?>
                    <div class="bg-white rounded-2xl p-6 transition-all duration-200 hover:-translate-y-0.5 <?= $workflow_is_blue ? 'border border-white/30 shadow-xl shadow-slate-900/15' : 'border border-slate-200/90 shadow-xs hover:shadow-md hover:border-blue-200' ?>">
                        <div class="flex items-center justify-between gap-3 pb-4 mb-2 border-b border-slate-100">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-[#1084cd] flex items-center justify-center text-sm shrink-0">
                                    <i class="<?= $group['icon'] ?>"></i>
                                </span>
                                <h4 class="text-sm sm:text-[15px] font-extrabold text-slate-900 m-0 leading-snug"><?= $group['title'] ?></h4>
                            </div>
                            <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                                <?= count($group['items']) ?> Checks
                            </span>
                        </div>
                        <ul class="divide-y divide-slate-100 m-0 p-0 list-none">
                            <?php foreach($group['items'] as $item): ?>
                                <li class="flex items-center justify-between gap-3 py-2.5 text-xs sm:text-sm font-semibold text-slate-700">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-6 h-6 rounded-lg bg-slate-50 border border-slate-100 text-[#1084cd] flex items-center justify-center text-[11px] shrink-0">
                                            <i class="<?= $item['icon'] ?>"></i>
                                        </span>
                                        <span class="truncate"><?= $item['title'] ?></span>
                                    </span>
                                    <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-[10px] shrink-0">
                                        <i class="fas fa-check"></i>
                                    </span>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endforeach ?>
            </div>
        </div>

    </div>
</section>

<?php $tools_is_blue = ($home_section_step++ % 2 === 1); ?>
<!-- ============================================================
     ADDITIONAL TOOLS
     ============================================================ -->
<section class="relative overflow-hidden <?= $tools_is_blue ? 'bg-gradient-to-br from-[#1084cd] via-[#0e78bc] to-[#0a65a3] border-b border-[#095b93]' : 'bg-white border-b border-slate-200' ?> py-14 sm:py-20">
    <?php $render_section_backdrop($tools_is_blue, true); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider mb-3 <?= $tools_is_blue ? 'bg-white/15 border border-white/25 text-white' : 'bg-blue-50 border border-blue-200 text-blue-700' ?>">
                <i class="fas fa-screwdriver-wrench text-[10px] <?= $tools_is_blue ? 'text-amber-300' : 'text-blue-600' ?>"></i>
                <span>Diagnostic Suite</span>
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold <?= $tools_is_blue ? 'text-white' : 'text-slate-900' ?> tracking-tight leading-tight m-0">
                Free Web &amp; SEO Tools
            </h2>
            <p class="text-sm sm:text-base <?= $tools_is_blue ? 'text-sky-100' : 'text-slate-600' ?> mt-2.5 leading-relaxed mb-0">
                Fast, reliable, and easy-to-use lookup and network diagnostic utilities.
            </p>
        </div>

        <?php
        $tools_sample = [
            ['icon' => 'fas fa-network-wired', 'name' => 'DNS Lookup', 'desc' => 'Find A, AAAA, CNAME, MX, NS, TXT, and SOA DNS records.'],
            ['icon' => 'fas fa-search-location', 'name' => 'IP Lookup', 'desc' => 'Get approximate geographical IP details and ASN info.'],
            ['icon' => 'fas fa-lock', 'name' => 'SSL Certificate Lookup', 'desc' => 'Get all details and expiration dates of any SSL certificate.'],
            ['icon' => 'fas fa-fingerprint', 'name' => 'Whois Domain Lookup', 'desc' => 'Check domain registrar, owner, and nameserver details.'],
            ['icon' => 'fas fa-server', 'name' => 'Ping Status Checker', 'desc' => 'Verify website uptime, latency, and online response status.'],
            ['icon' => 'fas fa-stopwatch', 'name' => 'TTFB Checker', 'desc' => 'Verify time to first byte and backend server responsiveness.'],
            ['icon' => 'fas fa-weight-hanging', 'name' => 'Page Size Checker', 'desc' => 'Measure total page payload weight including all resources.'],
            ['icon' => 'fas fa-tags', 'name' => 'Meta Tags Checker', 'desc' => 'Inspect and verify title, description, and social meta tags.'],
            ['icon' => 'fas fa-satellite', 'name' => 'HTTP/2 Checker', 'desc' => 'Check whether a web server supports the modern HTTP/2 protocol.'],
        ];
        ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 text-left">
            <?php foreach($tools_sample as $tool): ?>
                <a href="<?= url('tools') ?>" class="sr-tool-card <?= $tools_is_blue ? 'bg-white border border-white/25 shadow-lg shadow-slate-900/10' : 'bg-slate-50 hover:bg-white border border-slate-200/90 hover:border-blue-400 shadow-xs hover:shadow-md' ?> rounded-2xl p-5 sm:p-6 flex items-start gap-4 transition-all duration-300 text-decoration-none group hover:-translate-y-1">
                    <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white border border-blue-100 flex items-center justify-center text-base shrink-0 transition-all duration-300">
                        <i class="<?= $tool['icon'] ?>"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-1 mb-1">
                            <h3 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-blue-600 transition-colors leading-snug m-0"><?= $tool['name'] ?></h3>
                            <i class="fas fa-arrow-right text-[10px] text-slate-300 group-hover:text-blue-600 group-hover:translate-x-1 transition-all duration-300"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 m-0 leading-relaxed font-normal line-clamp-2"><?= $tool['desc'] ?></p>
                    </div>
                </a>
            <?php endforeach ?>
        </div>

        <div class="text-center mt-10">
            <a href="<?= url('tools') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl <?= $tools_is_blue ? 'bg-white hover:bg-sky-50 text-[#1084cd] shadow-md' : 'bg-[#1084cd] hover:bg-[#0c6fae] text-white shadow-md shadow-blue-500/20' ?> font-bold text-xs sm:text-sm text-decoration-none transition-all hover:-translate-y-0.5">
                <span>View all available tools</span>
                <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

    </div>
</section>

<!-- ============================================================
     PRICING PLANS
     ============================================================ -->
<?php if(settings()->main->display_index_plans): ?>
<?php $plans_is_blue = ($home_section_step++ % 2 === 1); ?>
<section id="plans" class="relative overflow-hidden <?= $plans_is_blue ? 'bg-gradient-to-br from-[#1084cd] via-[#0e78bc] to-[#0a65a3] border-b border-[#095b93]' : 'bg-white border-b border-slate-200' ?> py-14 sm:py-20">
    <?php $render_section_backdrop($plans_is_blue, false); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider mb-3 <?= $plans_is_blue ? 'bg-white/15 border border-white/25 text-white' : 'bg-blue-50 border border-blue-200 text-blue-700' ?>">
                <i class="fas fa-crown text-[10px] <?= $plans_is_blue ? 'text-amber-300' : 'text-blue-600' ?>"></i>
                <span>Pricing</span>
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold <?= $plans_is_blue ? 'text-white' : 'text-slate-900' ?> tracking-tight leading-tight m-0">Transparent Plans &amp; Pricing</h2>
            <p class="text-sm sm:text-base <?= $plans_is_blue ? 'text-sky-100' : 'text-slate-600' ?> mt-2 leading-normal mb-0">
                Choose the plan that suits your web analysis and auditing needs.
            </p>
        </div>
        <?= $this->views['plans'] ?>
    </div>
</section>
<?php endif ?>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<?php if(settings()->main->display_index_testimonials && !empty($data->testimonials)): ?>
<?php
$testimonials_is_blue = ($home_section_step++ % 2 === 1);
$testimonials_list = $data->testimonials;
$double_testimonials = array_merge($testimonials_list, $testimonials_list);
?>
<style>
@keyframes marqueeScroll {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.marquee-track {
    display: flex;
    animation: marqueeScroll 35s linear infinite;
    width: max-content;
}
.marquee-track:hover { animation-play-state: paused; }
</style>
<section class="relative <?= $testimonials_is_blue ? 'bg-gradient-to-br from-[#1084cd] via-[#0e78bc] to-[#0a65a3] border-b border-[#095b93]' : 'bg-white border-b border-slate-200' ?> py-14 sm:py-20 overflow-hidden">
    <?php $render_section_backdrop($testimonials_is_blue, true); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider mb-3 <?= $testimonials_is_blue ? 'bg-white/15 border border-white/25 text-white' : 'bg-blue-50 border border-blue-200 text-blue-700' ?>">
                <i class="fas fa-star text-[10px] <?= $testimonials_is_blue ? 'text-amber-300' : 'text-amber-500' ?>"></i>
                <span>Testimonials</span>
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold <?= $testimonials_is_blue ? 'text-white' : 'text-slate-900' ?> tracking-tight leading-tight m-0">Loved by Webmasters &amp; Marketers</h2>
            <p class="text-sm sm:text-base <?= $testimonials_is_blue ? 'text-sky-100' : 'text-slate-600' ?> mt-2.5 leading-relaxed mb-0">
                See what users say about auditing and maintaining their search performance with SiteRankify.
            </p>
        </div>
    </div>

    <div class="overflow-hidden relative z-10 w-full px-0 py-3">
        <div class="marquee-track gap-5 sm:gap-6 px-4">
            <?php foreach($double_testimonials as $testimonial): ?>
                <div class="sr-tilt-card w-[310px] sm:w-[360px] min-h-[220px] shrink-0 <?= $testimonials_is_blue ? 'bg-white border border-white/25 shadow-lg shadow-slate-900/10' : 'bg-slate-50 border border-slate-200/90 shadow-xs' ?> rounded-2xl p-6 text-left flex flex-col justify-between hover:shadow-xl transition-all duration-300">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium m-0 line-clamp-4">
                            "<?= e($testimonial['text']) ?>"
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 mt-4 border-t <?= $testimonials_is_blue ? 'border-slate-100' : 'border-slate-200/70' ?>">
                        <img src="<?= e($testimonial['image']) ?>" class="h-10 w-10 rounded-full object-cover ring-2 ring-blue-100 shrink-0" alt="<?= e($testimonial['name']) ?>" loading="lazy" />
                        <div class="min-w-0 flex-1">
                            <h4 class="text-xs sm:text-sm font-bold text-slate-900 m-0 truncate"><?= e($testimonial['name']) ?></h4>
                            <span class="text-[11px] sm:text-xs text-slate-500 block truncate font-medium mt-0.5"><?= e($testimonial['attribute']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>

<!-- ============================================================
     FREQUENTLY ASKED QUESTIONS
     ============================================================ -->
<?php if(settings()->main->display_index_faq): ?>
<?php $faq_is_blue = ($home_section_step++ % 2 === 1); ?>
<section class="relative overflow-hidden <?= $faq_is_blue ? 'bg-gradient-to-br from-[#1084cd] via-[#0e78bc] to-[#0a65a3] border-b border-[#095b93] sr-faq-blue' : 'bg-white border-b border-slate-200 sr-faq-light' ?> py-14 sm:py-18" id="faq_section">
    <?php $render_section_backdrop($faq_is_blue, false); ?>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <?php
        $faq_groups = [
            'basics' => [
                'label' => 'Audits & Speed',
                'icon'  => 'fas fa-bolt',
                'items' => [
                    [
                        'question' => 'What is website analysis?',
                        'answer'   => 'Website analysis helps you understand how well your website is performing in terms of SEO, speed, technical health, and user experience. SiteRankify makes website analysis simple by identifying technical obstacles and prioritizing actionable fixes.',
                        'tip'      => 'Every audit runs 40+ automated checks and scores your page from 0 to 100 instantly.'
                    ],
                    [
                        'question' => 'How can I check website performance online?',
                        'answer'   => 'Simply enter your domain into our audit bar above. In seconds, our crawler runs over 40+ diagnostics to inspect response times, Core Web Vitals, HTML errors, SSL status, and mobile friendliness without needing advanced technical knowledge.',
                        'tip'      => 'No browser extensions or code snippets required—just paste any public URL.'
                    ],
                    [
                        'question' => 'Why is website performance important?',
                        'answer'   => 'A fast and technically optimized website improves user experience, lowers bounce rates, and boosts search engine visibility. Google directly uses page experience signals and Core Web Vitals (LCP, CLS, INP) as organic ranking criteria.',
                        'tip'      => 'Cutting server response time (TTFB) and payload size directly improves conversions.'
                    ],
                    [
                        'question' => 'What is a site checkup?',
                        'answer'   => 'A site checkup is a complete 360-degree review of your website health. It checks meta title lengths, header hierarchies, image alt tags, canonical URLs, robots.txt, sitemaps, server compression, and SSL certificate validity.',
                        'tip'      => 'Run a checkup before and after every website deployment to catch regressions early.'
                    ],
                ],
            ],
            'technical' => [
                'label' => 'Technical SEO',
                'icon'  => 'fas fa-microchip',
                'items' => [
                    [
                        'question' => 'How often should I perform a website analysis?',
                        'answer'   => 'We recommend checking your website regularly, especially after publishing major content, updating plugins, or deploying code changes. Regular audits help spot regressions before they hurt search rankings.',
                        'tip'      => 'Weekly or post-deploy scans prevent broken tags or accidental noindex rules.'
                    ],
                    [
                        'question' => 'Can website analysis improve SEO rankings?',
                        'answer'   => 'Yes. By fixing critical technical SEO issues like broken internal links, slow server response times, duplicate meta tags, and missing canonical tags, search bots can crawl and index your pages much more efficiently.',
                        'tip'      => 'Prioritize High-Severity red alerts first for the fastest crawlability gains.'
                    ],
                    [
                        'question' => 'What problems can this tool detect?',
                        'answer'   => 'Our engine detects missing title tags, excessive DOM depth, uncompressed assets, missing HSTS headers, mixed HTTP/HTTPS content, noindex tags, invalid sitemaps, slow TTFB, and lack of OpenGraph social tags.',
                        'tip'      => 'All issues include plain-English remediation hints tailored to the page scanned.'
                    ],
                    [
                        'question' => 'What is technical SEO analysis?',
                        'answer'   => 'Technical SEO analysis audits your web pages for crawlability, indexation readiness, page structure, and security. It ensures search engine crawlers can access and index your content without encountering errors or delays.',
                        'tip'      => 'Verified robots.txt + valid XML sitemaps keep search engine crawl budget healthy.'
                    ],
                ],
            ],
            'plans' => [
                'label' => 'Reports & Plans',
                'icon'  => 'fas fa-file-pdf',
                'items' => [
                    [
                        'question' => 'Can I export White-Label PDF reports for clients?',
                        'answer'   => 'Yes! You can download comprehensive white-label PDF audit reports branded with your agency name and logo, ready to present directly to clients and stakeholders.',
                        'tip'      => 'Included in Premier Lifetime, Monthly Pro, and Annual Team plans.'
                    ],
                    [
                        'question' => 'Can I analyze competitor websites?',
                        'answer'   => 'Yes. You can audit any publicly accessible website URL to benchmark competitor loading times, SEO structures, meta tag implementations, and technical setups.',
                        'tip'      => 'Compare competitor TTFB, heading trees, and OpenGraph markup side by side.'
                    ],
                    [
                        'question' => 'Do paid reports include raw diagnostic metrics?',
                        'answer'   => 'Every report lists exact response timings, byte weights, detected HTTP headers, and security configuration status alongside clear pass/warn/fail grading for each rule.',
                        'tip'      => 'Share live online report links or download high-resolution PDF summaries anytime.'
                    ],
                ],
            ],
        ];
        $initial_group_key = 'basics';
        $initial_group = $faq_groups[$initial_group_key];
        $initial_item = $initial_group['items'][0];
        ?>

        <div class="text-center max-w-2xl mx-auto mb-7">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider mb-3 <?= $faq_is_blue ? 'bg-white/15 border border-white/25 text-white' : 'bg-blue-50 border border-blue-200 text-blue-700' ?>">
                <i class="fas fa-question-circle text-[10px]"></i>
                <span>FAQ</span>
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold <?= $faq_is_blue ? 'text-white' : 'text-slate-900' ?> tracking-tight leading-tight m-0">Answers to Common Questions</h2>
            <p class="text-sm sm:text-base <?= $faq_is_blue ? 'text-sky-100' : 'text-slate-600' ?> mt-2 leading-normal mb-0">
                Browse quick answers by topic—click any question to inspect details instantly.
            </p>

            <!-- Category Tabs -->
            <div class="flex flex-wrap items-center justify-center gap-2 mt-6" role="tablist" aria-label="FAQ categories">
                <?php foreach($faq_groups as $g_key => $group): ?>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="<?= $g_key === $initial_group_key ? 'true' : 'false' ?>"
                        data-faq-tab="<?= $g_key ?>"
                        class="sr-faq-tab <?= $g_key === $initial_group_key ? 'is-active' : '' ?> inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold"
                    >
                        <i class="<?= $group['icon'] ?> text-[11px]"></i>
                        <span><?= $group['label'] ?></span>
                        <span class="opacity-70 text-[10px]">(<?= count($group['items']) ?>)</span>
                    </button>
                <?php endforeach ?>
            </div>
        </div>

        <!-- Split Explorer: Left Question Selector + Right Spotlight Answer Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch text-left" id="sr_faq_explorer">

            <!-- Left Column: Question Selector List (Rendered per category tab) -->
            <div class="lg:col-span-5 flex flex-col justify-center gap-2.5" id="sr_faq_question_list">
                <?php foreach($initial_group['items'] as $idx => $item): ?>
                    <button
                        type="button"
                        data-faq-select="<?= $idx ?>"
                        class="sr-faq-qbtn <?= $idx === 0 ? 'is-active' : '' ?> rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3"
                    >
                        <span class="flex items-center gap-3 min-w-0">
                            <span class="sr-faq-num w-7 h-7 rounded-lg text-[11px] font-extrabold flex items-center justify-center shrink-0 transition-colors">
                                <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>
                            <span class="text-xs sm:text-sm font-bold leading-snug"><?= $item['question'] ?></span>
                        </span>
                        <i class="fas fa-arrow-right text-[11px] shrink-0 sr-faq-arrow transition-transform"></i>
                    </button>
                <?php endforeach ?>
            </div>

            <!-- Right Column: Spotlight Answer Card -->
            <div class="lg:col-span-7">
                <div id="sr_faq_spotlight" class="bg-white rounded-3xl p-6 sm:p-8 h-full flex flex-col justify-between <?= $faq_is_blue ? 'border border-white/30 shadow-2xl shadow-slate-900/20' : 'border border-slate-200/90 shadow-lg shadow-slate-200/60' ?>">
                    <div id="sr_faq_spotlight_body" class="sr-faq-fade">
                        <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 text-[#1084cd] flex items-center justify-center text-sm shrink-0">
                                    <i id="sr_faq_spot_icon" class="<?= $initial_group['icon'] ?>"></i>
                                </span>
                                <div>
                                    <span id="sr_faq_spot_cat" class="text-[11px] font-extrabold uppercase tracking-wider text-[#1084cd] block leading-none"><?= $initial_group['label'] ?></span>
                                    <span id="sr_faq_spot_counter" class="text-[11px] font-semibold text-slate-400 block mt-1 leading-none">Question 01 of <?= str_pad((string) count($initial_group['items']), 2, '0', STR_PAD_LEFT) ?></span>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-[10px] font-bold text-emerald-700">
                                <i class="fas fa-check-circle text-[10px]"></i>
                                <span>Verified Guide</span>
                            </span>
                        </div>

                        <h3 id="sr_faq_spot_question" class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug m-0 mb-3">
                            <?= $initial_item['question'] ?>
                        </h3>

                        <p id="sr_faq_spot_answer" class="text-sm sm:text-[15px] text-slate-600 leading-relaxed m-0 mb-5 font-normal">
                            <?= $initial_item['answer'] ?>
                        </p>

                        <div class="rounded-2xl bg-slate-50 border border-slate-200/80 px-4 py-3 flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#1084cd]/10 text-[#1084cd] flex items-center justify-center text-[11px] shrink-0 mt-0.5">
                                <i class="fas fa-lightbulb"></i>
                            </span>
                            <p id="sr_faq_spot_tip" class="text-xs text-slate-600 leading-relaxed m-0 font-medium">
                                <?= $initial_item['tip'] ?>
                            </p>
                        </div>
                    </div>

                    <div class="pt-5 mt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <button type="button" id="sr_faq_prev" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-[#1084cd] border border-slate-200/80 flex items-center justify-center text-xs transition-colors cursor-pointer" aria-label="Previous question">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button type="button" id="sr_faq_next" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-[#1084cd] border border-slate-200/80 flex items-center justify-center text-xs transition-colors cursor-pointer" aria-label="Next question">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                            <div id="sr_faq_dots" class="flex items-center gap-1.5 ml-1.5">
                                <?php foreach($initial_group['items'] as $d_idx => $unused): ?>
                                    <span class="h-1.5 rounded-full transition-all duration-200 <?= $d_idx === 0 ? 'w-5 bg-[#1084cd]' : 'w-1.5 bg-slate-200' ?>"></span>
                                <?php endforeach ?>
                            </div>
                        </div>

                        <a href="#audit_url" onclick="const inp = document.getElementById('audit_url'); if(inp) { inp.scrollIntoView({behavior:'smooth', block:'center'}); setTimeout(() => inp.focus(), 450); return false; }" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1084cd] hover:bg-[#0c6fae] text-white font-bold text-xs shadow-xs transition-all text-decoration-none">
                            <span>Try Free Audit</span>
                            <i class="fas fa-arrow-up text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
<script>
window.SR_FAQ_DATA = <?= json_encode($faq_groups, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>
<?php endif ?>

<!-- ============================================================
     BLOG / GUIDES
     ============================================================ -->
<?php if(!empty($data->blog_posts)): ?>
<?php $blog_is_blue = ($home_section_step++ % 2 === 1); ?>
<section class="relative overflow-hidden <?= $blog_is_blue ? 'bg-gradient-to-br from-[#1084cd] via-[#0e78bc] to-[#0a65a3] border-b border-[#095b93]' : 'bg-white border-b border-slate-200' ?> py-14 sm:py-20">
    <?php $render_section_backdrop($blog_is_blue, true); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider mb-3 <?= $blog_is_blue ? 'bg-white/15 border border-white/25 text-white' : 'bg-blue-50 border border-blue-200 text-blue-700' ?>">
                <i class="fas fa-book-open text-[10px]"></i>
                <span>Resources</span>
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold <?= $blog_is_blue ? 'text-white' : 'text-slate-900' ?> tracking-tight leading-tight m-0">Latest SEO Guides &amp; Insights</h2>
            <p class="text-sm sm:text-base <?= $blog_is_blue ? 'text-sky-100' : 'text-slate-600' ?> mt-2.5 leading-relaxed mb-0">
                Actionable optimization tutorials and technical tips.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left">
            <?php foreach($data->blog_posts as $idx => $blog_post): ?>
                <?php 
                $post_url = SITE_URL . ($blog_post->language ? \Altum\Language::$active_languages[$blog_post->language] . '/' : null) . 'blog/' . $blog_post->url;
                $shadow_classes = [
                    'hover:shadow-blue-500/20 hover:border-blue-400',
                    'hover:shadow-teal-500/20 hover:border-teal-400',
                    'hover:shadow-indigo-500/20 hover:border-indigo-400',
                ];
                $hover_shadow = $shadow_classes[$idx % count($shadow_classes)];
                ?>
                <article class="sr-blog-card bg-white border <?= $blog_is_blue ? 'border-white/25 shadow-lg shadow-slate-900/10' : 'border-slate-200/90 shadow-xs' ?> rounded-2xl overflow-hidden <?= $hover_shadow ?> transition-all duration-300 flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 group">
                    <div>
                        <?php if($blog_post->image): ?>
                            <a href="<?= $post_url ?>" class="block overflow-hidden bg-slate-100 aspect-16/9 relative text-decoration-none group">
                                <img src="<?= \Altum\Uploads::get_full_url('blog') . $blog_post->image ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $blog_post->image_description ?>" loading="lazy" />
                            </a>
                        <?php else: ?>
                            <div class="h-1.5 bg-blue-600 w-full"></div>
                        <?php endif ?>
                        <div class="p-5 sm:p-6 pb-4">
                            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2.5">
                                <i class="fas fa-calendar-day text-blue-600 text-xs"></i>
                                <span><?= \Altum\Date::get($blog_post->datetime, 2) ?></span>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 line-clamp-2 leading-snug mb-2">
                                <a href="<?= $post_url ?>" class="text-decoration-none text-slate-900 group-hover:text-blue-600 transition-colors">
                                    <?= $blog_post->title ?>
                                </a>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 font-normal m-0">
                                <?= $blog_post->description ?>
                            </p>
                        </div>
                    </div>
                    <div class="px-5 sm:px-6 pb-5 pt-0">
                        <a href="<?= $post_url ?>" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors text-decoration-none">
                            <span>Read Article</span>
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach ?>
        </div>

    </div>
</section>
<?php endif ?>

<!-- Guest Free Limit Reached Modal -->
<div id="guest_limit_modal" class="hidden fixed inset-0 z-[10000] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm font-sans" role="dialog" aria-modal="true" aria-labelledby="guest_limit_modal_title">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full p-6 sm:p-8 text-center relative">
        <button type="button" onclick="document.getElementById('guest_limit_modal').classList.add('hidden')" class="absolute top-4 right-4 h-8 w-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center border-0 cursor-pointer transition-colors" aria-label="Close">
            <i class="fas fa-times text-xs"></i>
        </button>

        <div class="h-14 w-14 mx-auto mb-4 rounded-2xl bg-amber-50 text-amber-500 border border-amber-200 flex items-center justify-center">
            <i class="fas fa-lock text-2xl"></i>
        </div>

        <h3 id="guest_limit_modal_title" class="text-xl font-extrabold text-slate-900 mb-2">Free Guest Limit Reached</h3>
        <p id="guest_limit_modal_message" class="text-sm text-slate-600 leading-relaxed mb-6">
            You have checked your 2 free websites without logging in. Please log in or create an account and purchase a plan to continue auditing websites.
        </p>

        <div class="space-y-2.5">
            <a id="guest_limit_login_btn" href="<?= url('login?redirect=plan') ?>" class="w-full py-3 px-5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-2 text-decoration-none">
                <i class="fas fa-sign-in-alt"></i>
                <span>Login &amp; Purchase Plan</span>
            </a>
            <a id="guest_limit_register_btn" href="<?= url('register?redirect=plan') ?>" class="w-full py-3 px-5 rounded-xl bg-slate-900 hover:bg-black text-white font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-2 text-decoration-none">
                <i class="fas fa-user-plus"></i>
                <span>Create Account &amp; Choose Plan</span>
            </a>
            <a id="guest_limit_plan_btn" href="<?= url('plan') ?>" class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center justify-center gap-2 text-decoration-none">
                <i class="fas fa-crown text-amber-500"></i>
                <span>View Pricing Plans</span>
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const indexAuditForm = document.getElementById('index_audit_form');
    const indexUrlInput = document.getElementById('index_url_input');
    const indexAuditError = document.getElementById('index_audit_error');
    const indexAuditErrorMessage = document.getElementById('index_audit_error_message');

    if(indexAuditForm && indexUrlInput) {
        indexAuditForm.addEventListener('submit', event => {
            event.preventDefault();

            if(indexAuditError) {
                indexAuditError.classList.add('hidden');
                indexAuditError.classList.remove('flex');
                if(indexAuditErrorMessage) indexAuditErrorMessage.textContent = '';
            }

            let rawUrl = indexUrlInput.value.trim();
            if(!rawUrl) {
                indexUrlInput.focus();
                return;
            }

            const lowercaseUrl = rawUrl.toLowerCase();
            if(!lowercaseUrl.startsWith('http://') && !lowercaseUrl.startsWith('https://')) {
                rawUrl = `https://${rawUrl}`;
                indexUrlInput.value = rawUrl;
            }

            const submitBtn = indexAuditForm.querySelector('button[type="submit"]');
            if(submitBtn) submitBtn.disabled = true;

            const overlay = document.createElement('div');
            overlay.id = 'audit-progress-overlay';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(15, 23, 42, 0.6);
                z-index: 9999;
                display: flex;
                align-items: center;
                justify-content: center;
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
            `;

            overlay.innerHTML = `
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl p-6 sm:p-8 text-center max-w-md w-[90%] font-sans">
                    <div class="h-16 w-16 mx-auto mb-4 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-inner">
                        <i class="fas fa-bolt text-2xl animate-bounce text-amber-500"></i>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 mb-1">Deep Website Audit</h2>
                    <p class="text-xs text-slate-500 mb-6">Analyzing PageSpeed, meta metrics, security, &amp; technical health...</p>
                    <div class="relative mb-4">
                        <div class="h-4 w-full bg-slate-100 rounded-full overflow-hidden border border-slate-200/80">
                            <div class="h-full bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full transition-all duration-300" data-progress-bar style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                        <span data-status-text class="flex items-center gap-1.5 text-blue-600">
                            <i class="fas fa-spinner fa-spin"></i> Initializing Analysis...
                        </span>
                        <span data-progress-percentage class="text-slate-900 font-mono">0%</span>
                    </div>
                </div>
            `;
            document.body.appendChild(overlay);

            let percentage = 0;
            const percentageEl = overlay.querySelector('[data-progress-percentage]');
            const progressBarEl = overlay.querySelector('[data-progress-bar]');
            const statusTextEl = overlay.querySelector('[data-status-text]');

            const statuses = [
                { p: 10, t: 'Fetching page source...' },
                { p: 25, t: 'Analyzing DOM structure...' },
                { p: 45, t: 'Evaluating Meta tags & SEO content...' },
                { p: 65, t: 'Checking accessibility & performance...' },
                { p: 85, t: 'Performing Google PageSpeed handshake...' },
                { p: 95, t: 'Finalizing comprehensive report...' }
            ];

            const interval = setInterval(() => {
                let increment = 0;
                if(percentage < 40) increment = Math.random() * 5 + 2;
                else if(percentage < 75) increment = Math.random() * 2 + 0.5;
                else if(percentage < 95) increment = Math.random() * 0.5 + 0.1;
                else increment = 0.1;

                percentage += increment;
                if(percentage > 99) {
                    percentage = 99;
                    clearInterval(interval);
                }

                const rounded = Math.floor(percentage);
                percentageEl.innerText = `${rounded}%`;
                progressBarEl.style.width = `${rounded}%`;

                const currentStatus = statuses.filter(s => rounded >= s.p).pop();
                if(currentStatus) statusTextEl.innerText = currentStatus.t;
            }, 600);

            const formData = new FormData(indexAuditForm);
            formData.append('ajax', 1);

            fetch(indexAuditForm.action, {
                method: 'POST',
                body: formData
            })
            .then(async response => {
                const text = await response.text();
                let data = {};
                try {
                    data = JSON.parse(text);
                } catch(e) {
                    if(response.redirected) {
                        window.location.href = response.url;
                        return null;
                    }
                    if(response.ok && response.url && !response.url.endsWith('/audit-create')) {
                        window.location.href = response.url;
                        return null;
                    }
                    throw new Error('Analysis could not be completed. Please verify the website URL and try again.');
                }

                if(!response.ok || data.status === 'error') {
                    const err = new Error(data.message || 'Audit failed. Please try again.');
                    err.data = data;
                    throw err;
                }

                if(data.url) {
                    window.location.href = data.url;
                }
            })
            .catch(error => {
                clearInterval(interval);
                if(document.body.contains(overlay)) {
                    document.body.removeChild(overlay);
                }
                if(submitBtn) submitBtn.disabled = false;

                if(error.data && error.data.limit_reached) {
                    const modal = document.getElementById('guest_limit_modal');
                    const modalMsg = document.getElementById('guest_limit_modal_message');
                    const loginBtn = document.getElementById('guest_limit_login_btn');
                    const registerBtn = document.getElementById('guest_limit_register_btn');
                    const planBtn = document.getElementById('guest_limit_plan_btn');

                    if(modalMsg && error.message) modalMsg.innerHTML = error.message;
                    if(loginBtn && error.data.redirect_url) loginBtn.href = error.data.redirect_url;
                    if(registerBtn && error.data.register_url) registerBtn.href = error.data.register_url;
                    if(planBtn && error.data.plan_url) planBtn.href = error.data.plan_url;

                    if(modal) {
                        modal.classList.remove('hidden');
                        return;
                    }
                }

                if(indexAuditError) {
                    if(indexAuditErrorMessage) {
                        indexAuditErrorMessage.innerHTML = error.message;
                    } else {
                        indexAuditError.innerHTML = error.message;
                    }
                    indexAuditError.classList.remove('hidden');
                    indexAuditError.classList.add('flex');
                }
            });
        });
    }

    const heroTabs = document.querySelectorAll('.hero-preview-tab');
    const heroPanels = document.querySelectorAll('.hero-preview-panel');
    const heroScoreValue = document.getElementById('hero_score_value');
    const heroScoreRing = document.getElementById('hero_score_ring');
    const heroScores = { seo: 96, speed: 94, security: 100 };

    heroTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-hero-tab');

            heroTabs.forEach(t => {
                const isActive = t === tab;
                t.classList.toggle('bg-white', isActive);
                t.classList.toggle('text-blue-600', isActive);
                t.classList.toggle('shadow-xs', isActive);
                t.classList.toggle('border-slate-200/70', isActive);
                t.classList.toggle('text-slate-600', !isActive);
                t.classList.toggle('bg-transparent', !isActive);
                t.classList.toggle('border-transparent', !isActive);
            });

            heroPanels.forEach(panel => {
                panel.classList.toggle('hidden', panel.getAttribute('data-hero-panel') !== target);
            });

            const nextScore = heroScores[target] || 96;
            if(heroScoreValue) heroScoreValue.textContent = nextScore;
            if(heroScoreRing) heroScoreRing.setAttribute('stroke-dasharray', `${Math.round((nextScore / 100) * 264)}, 264`);
        });
    });

    const faqData = window.SR_FAQ_DATA || null;
    const faqListEl = document.getElementById('sr_faq_question_list');
    const faqSpotBody = document.getElementById('sr_faq_spotlight_body');
    const faqSpotIcon = document.getElementById('sr_faq_spot_icon');
    const faqSpotCat = document.getElementById('sr_faq_spot_cat');
    const faqSpotCounter = document.getElementById('sr_faq_spot_counter');
    const faqSpotQuestion = document.getElementById('sr_faq_spot_question');
    const faqSpotAnswer = document.getElementById('sr_faq_spot_answer');
    const faqSpotTip = document.getElementById('sr_faq_spot_tip');
    const faqDotsEl = document.getElementById('sr_faq_dots');
    const faqPrevBtn = document.getElementById('sr_faq_prev');
    const faqNextBtn = document.getElementById('sr_faq_next');

    if(faqData && faqListEl) {
        let activeCategory = 'basics';
        let activeIndex = 0;

        const renderDots = (total, current) => {
            if(!faqDotsEl) return;
            faqDotsEl.innerHTML = '';
            for(let i = 0; i < total; i++) {
                const dot = document.createElement('span');
                dot.className = 'h-1.5 rounded-full transition-all duration-200 ' + (i === current ? 'w-5 bg-[#1084cd]' : 'w-1.5 bg-slate-200');
                faqDotsEl.appendChild(dot);
            }
        };

        const renderSpotlight = () => {
            const group = faqData[activeCategory];
            if(!group || !group.items || !group.items.length) return;
            const item = group.items[activeIndex] || group.items[0];
            const pad = n => String(n).padStart(2, '0');

            if(faqSpotIcon) faqSpotIcon.className = group.icon;
            if(faqSpotCat) faqSpotCat.textContent = group.label;
            if(faqSpotCounter) faqSpotCounter.textContent = `Question ${pad(activeIndex + 1)} of ${pad(group.items.length)}`;
            if(faqSpotQuestion) faqSpotQuestion.textContent = item.question;
            if(faqSpotAnswer) faqSpotAnswer.textContent = item.answer;
            if(faqSpotTip) faqSpotTip.textContent = item.tip || '';

            renderDots(group.items.length, activeIndex);

            if(faqSpotBody) {
                faqSpotBody.classList.remove('sr-faq-fade');
                void faqSpotBody.offsetWidth;
                faqSpotBody.classList.add('sr-faq-fade');
            }

            faqListEl.querySelectorAll('[data-faq-select]').forEach((btn, idx) => {
                btn.classList.toggle('is-active', idx === activeIndex);
            });
        };

        const renderQuestionList = () => {
            const group = faqData[activeCategory];
            if(!group || !group.items) return;
            faqListEl.innerHTML = '';

            group.items.forEach((item, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('data-faq-select', String(idx));
                btn.className = 'sr-faq-qbtn rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3' + (idx === activeIndex ? ' is-active' : '');

                const leftWrap = document.createElement('span');
                leftWrap.className = 'flex items-center gap-3 min-w-0';

                const numBadge = document.createElement('span');
                numBadge.className = 'sr-faq-num w-7 h-7 rounded-lg text-[11px] font-extrabold flex items-center justify-center shrink-0 transition-colors';
                numBadge.textContent = String(idx + 1).padStart(2, '0');

                const qLabel = document.createElement('span');
                qLabel.className = 'text-xs sm:text-sm font-bold leading-snug';
                qLabel.textContent = item.question;

                const arrow = document.createElement('i');
                arrow.className = 'fas fa-arrow-right text-[11px] shrink-0 sr-faq-arrow transition-transform';

                leftWrap.appendChild(numBadge);
                leftWrap.appendChild(qLabel);
                btn.appendChild(leftWrap);
                btn.appendChild(arrow);

                btn.addEventListener('click', () => {
                    activeIndex = idx;
                    renderSpotlight();
                });

                faqListEl.appendChild(btn);
            });
        };

        // Bind initial SSR buttons before any tab switch
        faqListEl.querySelectorAll('[data-faq-select]').forEach((btn, idx) => {
            btn.addEventListener('click', () => {
                activeIndex = idx;
                renderSpotlight();
            });
        });

        document.querySelectorAll('[data-faq-tab]').forEach(tab => {
            tab.addEventListener('click', () => {
                const nextCat = tab.getAttribute('data-faq-tab');
                if(!nextCat || !faqData[nextCat]) return;

                activeCategory = nextCat;
                activeIndex = 0;

                document.querySelectorAll('[data-faq-tab]').forEach(t => {
                    const isActive = t === tab;
                    t.classList.toggle('is-active', isActive);
                    t.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                renderQuestionList();
                renderSpotlight();
            });
        });

        if(faqPrevBtn) {
            faqPrevBtn.addEventListener('click', () => {
                const items = (faqData[activeCategory] && faqData[activeCategory].items) || [];
                if(!items.length) return;
                activeIndex = (activeIndex - 1 + items.length) % items.length;
                renderSpotlight();
            });
        }

        if(faqNextBtn) {
            faqNextBtn.addEventListener('click', () => {
                const items = (faqData[activeCategory] && faqData[activeCategory].items) || [];
                if(!items.length) return;
                activeIndex = (activeIndex + 1) % items.length;
                renderSpotlight();
            });
        }
    }
});
</script>
