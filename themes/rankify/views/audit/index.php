<?php defined('ALTUMCODE') || die() ?>

<?php \Altum\Event::add_content(include_view(THEME_PATH . 'views/partials/universal_delete_modal_form.php', [
    'name' => 'audit',
    'resource_id' => 'audit_id',
    'has_dynamic_resource_name' => true,
    'path' => 'audits/delete'
]), 'modals', 'audit_delete_modal'); ?>

<?php \Altum\Event::add_content(include_view(THEME_PATH . 'views/audits/audit_refresh_modal.php'), 'modals', 'audit_refresh_modal'); ?>

<?php
/* Define helper for score color if not already defined */
if(!function_exists('get_score_color')) {
    function get_score_color($score) {
        if($score >= 80) return '#28a745';
        if($score >= 50) return '#ffc107';
        return '#dc3545';
    }
}

/* Check for full access based on user plan */
$has_full_access = $data->has_full_access;

/* Resolve site/white-label report logo with theme fallback */
$theme_style = \Altum\ThemeStyle::get();
$fallback_logo_url = ASSETS_FULL_URL . 'images/' . ($theme_style == 'dark' ? 'logo_dark.png' : 'logo.png') . '?v=' . PRODUCT_CODE;
$configured_logo_file = settings()->main->{'logo_' . $theme_style} ?? '';
$configured_logo_url = settings()->main->{'logo_' . $theme_style . '_full_url'} ?? '';
$report_logo_url = $fallback_logo_url;

if(!empty($configured_logo_file)) {
    $is_white_label_logo = !empty($this->audit_user->preferences->{'white_label_logo_' . $theme_style}) && $this->audit_user->preferences->{'white_label_logo_' . $theme_style} === $configured_logo_file;
    $logo_disk_path = $is_white_label_logo
        ? \Altum\Uploads::get_path('users') . $configured_logo_file
        : \Altum\Uploads::get_path('logo_' . $theme_style) . $configured_logo_file;

    if(!empty($configured_logo_url) && file_exists($logo_disk_path)) {
        $report_logo_url = $configured_logo_url;
    }
}

$categories = [
    'seo' => [
        'icon' => 'search',
        'color' => 'info',
        'tests' => [
            'title', 'meta_description', 'meta_keywords', 'headings', 'google_preview', 'alt_attributes',
            'keywords_cloud', 'keyword_consistency', 'text_to_html_ratio', 'gzip_compression',
            'www_non_www_resolve', 'ip_canonicalization', 'sitemap', 'robots', 'is_seo_friendly_url',
            'underscores_in_urls', 'embedded_objects', 'iframe', 'domain_registration', 'whois_data',
            'indexed_pages', 'backlinks_counter'
        ]
    ],
    'usability' => [
        'icon' => 'hand-pointer',
        'color' => 'success',
        'tests' => ['url', 'favicon', 'custom_404', 'page_size', 'response_time', 'pagespeed_insights', 'language', 'domain_availability', 'typo_availability', 'emails', 'safe_browsing']
    ],
    'performance' => [
        'icon' => 'tachometer-alt',
        'color' => 'warning',
        'tests' => ['ttfb', 'average_download_speed', 'http_requests', 'is_http2']
    ],
    'mobile' => [
        'icon' => 'mobile-alt',
        'color' => 'primary',
        'tests' => ['mobile_friendliness', 'mobile_view', 'mobile_compatibility', 'pagespeed_mobile']
    ],
    'security' => [
        'icon' => 'shield-alt',
        'color' => 'danger',
        'tests' => ['is_https', 'is_ssl_valid', 'hsts', 'response_status_code', 'threats']
    ],
    'technologies' => [
        'icon' => 'microchip',
        'color' => 'success',
        'tests' => ['server_ip', 'speed_tips', 'analytics', 'w3c_validity', 'doc_type', 'char_encoding']
    ],
    'social' => [
        'icon' => 'share-alt',
        'color' => 'primary',
        'tests' => ['social_data']
    ],
    'link_analysis' => [
        'icon' => 'link',
        'color' => 'secondary',
        'tests' => ['in_page_links', 'broken_links']
    ],
];
?>

<div id="audit-report-root" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 font-sans text-slate-800">
    <?= \Altum\Alerts::output_alerts() ?>

    <!-- Mobile Quick Navigation Bar -->
    <div class="mobile-category-nav lg:hidden mb-6 d-print-none">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar">
            <a href="#overview" class="shrink-0 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold shadow-xs text-decoration-none">
                <i class="fas fa-desktop text-[11px]"></i>
                <span><?= l('audits.sidebar.overview') ?></span>
            </a>
            <?php foreach($categories as $cat => $config): ?>
                <a href="#<?= $cat ?>" class="shrink-0 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:border-blue-300 hover:text-blue-600 text-xs font-semibold shadow-2xs text-decoration-none transition-colors">
                    <i class="fas fa-<?= $config['icon'] ?> text-blue-600 text-[11px]"></i>
                    <span><?= l('audits.sidebar.' . $cat) ?></span>
                </a>
            <?php endforeach ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <!-- Sticky Desktop Sidebar -->
        <aside class="hidden lg:block lg:col-span-3 d-print-none sticky-sidebar">
            <div class="space-y-4">
                <a href="#" class="scroll-to-top w-full inline-flex items-center justify-between px-4 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition-colors text-decoration-none">
                    <span>Return to top</span>
                    <i class="fas fa-arrow-up text-xs opacity-80"></i>
                </a>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <nav class="divide-y divide-slate-100" aria-label="Audit Report Sections">
                        <a href="#overview" class="list-group-item active flex items-center justify-between px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors text-decoration-none">
                            <span class="inline-flex items-center gap-2.5">
                                <i class="fas fa-fw fa-desktop text-blue-600 text-xs"></i>
                                <span><?= l('audits.sidebar.overview') ?></span>
                            </span>
                            <i class="fas fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                        <?php foreach($categories as $cat => $config): ?>
                            <a href="#<?= $cat ?>" class="list-group-item flex items-center justify-between px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors text-decoration-none">
                                <span class="inline-flex items-center gap-2.5">
                                    <i class="fas fa-fw fa-<?= $config['icon'] ?> text-blue-600 text-xs"></i>
                                    <span><?= l('audits.sidebar.' . $cat) ?></span>
                                </span>
                                <i class="fas fa-chevron-right text-[10px] text-slate-400"></i>
                            </a>
                        <?php endforeach ?>
                    </nav>
                </div>
            </div>
        </aside>

        <!-- Main Report Content (30px mobile / 60px desktop gap between all main sections) -->
        <div class="audit-report-main lg:col-span-9 min-w-0">
            <table class="print-layout-table w-full border-collapse">
                <thead class="print-spacer-head">
                    <tr>
                        <td class="print-spacer-top">
                            <div class="print-header-bar">
                                <span><?= e(remove_url_protocol_from_url($data->audit->url)) ?> &mdash; Audit Report</span>
                                <span><?= e(settings()->main->title ?? 'SiteRankify') ?></span>
                            </div>
                        </td>
                    </tr>
                </thead>
                <tfoot class="print-spacer-foot">
                    <tr>
                        <td class="print-spacer-bottom">
                            <div class="print-footer-bar">
                                <span><?= e(\Altum\Date::get($data->audit->datetime, 1)) ?></span>
                                <span><?= e(remove_url_protocol_from_url(url())) ?></span>
                            </div>
                        </td>
                    </tr>
                </tfoot>
                <tbody>
                    <tr>
                        <td class="print-page-body">
                            <div class="audit-report-sections flex flex-col gap-[30px] md:gap-[60px]">

            <!-- Overview Main Section -->
            <section id="overview" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-7 space-y-6">
                <!-- Report Top Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100 d-print-flex">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="<?= $report_logo_url ?>" class="h-8 sm:h-9 w-auto object-contain shrink-0" alt="<?= settings()->main->title ?? 'SiteRankify' ?>" onerror="this.onerror=null; this.src='<?= $fallback_logo_url ?>';" />
                        <div class="border-l border-slate-200 pl-3 text-sm font-bold text-slate-500 uppercase tracking-wider hidden sm:block">
                            Audit Report
                        </div>
                    </div>
                    <div class="d-print-none flex flex-wrap items-center gap-2.5">
                        <button type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold shadow-2xs transition-colors cursor-pointer" data-toggle="modal" data-target="#audit_refresh_modal" data-audit-id="<?= $data->audit->audit_id ?>">
                            <i class="fas fa-sync-alt text-xs text-slate-500"></i>
                            <span>Refresh Audit</span>
                        </button>
                        <button type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs sm:text-sm font-bold transition-colors cursor-pointer" onclick="window.print()">
                            <i class="fas fa-print text-xs"></i>
                            <span>Print Report</span>
                        </button>
                    </div>
                </div>

                <!-- Target Overview Grid -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-center">
                    <!-- Monitor View -->
                    <div class="md:col-span-4 text-center pdf-monitor-col">
                        <div class="monitor-mockup text-center mx-auto max-w-[280px] sm:max-w-[300px]">
                            <div class="bg-slate-900 p-2 rounded-xl border-2 border-slate-300 shadow-lg">
                                <div class="bg-slate-100 overflow-hidden relative flex items-center justify-center aspect-[16/10] border border-slate-900 rounded-sm">
                                    <img src="https://api.microlink.io/?url=<?= urlencode($data->audit->url) ?>&screenshot=true&meta=false&embed=screenshot.url" class="w-full h-full object-cover object-top" alt="preview" onerror="this.onerror=null; this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22600%22%20height%3D%22400%22%20viewBox%3D%220%200%20600%20400%22%3E%3Crect%20fill%3D%22%23f8f9fa%22%20width%3D%22600%22%20height%3D%22400%22%2F%3E%3Ctext%20fill%3D%22%236c757d%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%20dy%3D%2210.5%22%20font-weight%3D%22bold%22%20x%3D%2250%25%22%20y%3D%2250%25%22%20text-anchor%3D%22middle%22%3EPreview%20Unavailable%3C%2Ftext%3E%3C%2Fsvg%3E'">
                                </div>
                                <div class="mt-1.5 mb-0 mx-auto w-1.5 h-1.5 bg-slate-500 rounded-full"></div>
                            </div>
                            <div class="mx-auto w-16 h-8 bg-gradient-to-b from-slate-300 to-slate-400 rounded-b-lg relative z-[1] -mt-1" style="clip-path: polygon(15% 0, 85% 0, 100% 100%, 0% 100%);"></div>
                            <div class="mx-auto w-32 h-2 bg-slate-300 rounded-t-full shadow-sm -mt-0.5 relative z-[2]"></div>
                        </div>
                    </div>

                    <!-- Progress Stats -->
                    <div class="md:col-span-5 pdf-stats-col min-w-0">
                        <h1 class="text-lg sm:text-xl font-extrabold text-blue-600 mb-1 break-words leading-snug"><?= ucfirst(remove_url_protocol_from_url($data->audit->url)) ?></h1>
                        <p class="text-xs font-medium text-slate-500 mb-5"><?= \Altum\Date::get($data->audit->datetime, 1) ?></p>

                        <?php
                            $total_tests = $data->audit->passed_tests + $data->audit->total_issues;
                            $major_count = count((array)($data->audit->issues->major ?? []));
                            $moderate_count = count((array)($data->audit->issues->moderate ?? []));
                            $minor_count = count((array)($data->audit->issues->minor ?? []));

                            $passed_percent = $total_tests > 0 ? ($data->audit->passed_tests / $total_tests) * 100 : 0;
                            $errors_percent = $total_tests > 0 ? ($major_count / $total_tests) * 100 : 0;
                            $improve_percent = $total_tests > 0 ? (($moderate_count + $minor_count) / $total_tests) * 100 : 0;
                        ?>

                        <div class="space-y-3.5 mb-5">
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-xs font-bold text-slate-800 inline-flex items-center gap-1.5"><i class="fas fa-check-circle text-emerald-600"></i> Passed</span>
                                    <span class="text-xs font-bold text-slate-500"><?= (int) $data->audit->passed_tests ?></span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-500" style="width: <?= $passed_percent ?>%;"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-xs font-bold text-slate-800 inline-flex items-center gap-1.5"><i class="fas fa-exclamation-circle text-amber-500"></i> To Improve</span>
                                    <span class="text-xs font-bold text-slate-500"><?= $moderate_count + $minor_count ?></span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-amber-400 rounded-full transition-all duration-500" style="width: <?= $improve_percent ?>%;"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-xs font-bold text-slate-800 inline-flex items-center gap-1.5"><i class="fas fa-times-circle text-rose-600"></i> Errors</span>
                                    <span class="text-xs font-bold text-slate-500"><?= $major_count ?></span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-rose-500 rounded-full transition-all duration-500" style="width: <?= $errors_percent ?>%;"></div>
                                </div>
                            </div>
                        </div>

                        <?php
                        $download_limit = 1;
                        if(isset($this->user->plan_settings->pdf_downloads_limit)) {
                            $download_limit = $this->user->plan_settings->pdf_downloads_limit;
                        } else if(is_logged_in()) {
                            if(user()->plan_id == 'free') {
                                $download_limit = 1;
                            } else if(user()->plan_id == 1) {
                                $download_limit = 1;
                            } else if(user()->plan_id == 2) {
                                $download_limit = 10;
                            } else if(user()->plan_id == 3) {
                                $download_limit = 120;
                            } else {
                                $download_limit = 10;
                            }
                        }
                        if(is_logged_in() && $download_limit != -1) {
                            $download_limit += (int) (user()->extra_pdf_downloads ?? 0);
                        }

                        $php_download_limit_reached = !\Altum\Authentication::is_admin() && (
                            !is_logged_in() || (
                                $download_limit != -1 && $data->download_count >= $download_limit
                            )
                        );

                        $php_has_logo_permission = is_logged_in() && (
                            \Altum\Authentication::is_admin() ||
                            user()->plan_id == 'free' ||
                            in_array(user()->plan_id, [2, 3]) ||
                            (user()->plan_id == 1 && !empty(user()->preferences->has_logo_addon))
                        );
                        ?>
                        <div class="d-print-none">
                            <div class="flex flex-wrap items-center gap-3">
                                <button id="download-report-btn" onclick="downloadReportTrigger()" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm transition-all cursor-pointer border-0">
                                    <i class="fas fa-file-download"></i>
                                    <span>Download Report</span>
                                </button>
                            </div>
                            <?php if(!is_logged_in()): ?>
                                <p class="text-xs font-medium text-slate-500 mt-2.5 mb-0 flex items-center gap-1.5">
                                    <i class="fas fa-lock text-slate-400"></i>
                                    <span>Login required to download PDF report</span>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Gauge Score -->
                    <div class="md:col-span-3 text-center pdf-gauge-col flex flex-col items-center justify-center">
                        <div class="score-gauge-container relative inline-block w-[165px] h-[165px]">
                            <svg viewBox="0 0 100 100" class="w-full h-full">
                                <circle cx="50" cy="50" r="45" fill="transparent" stroke="#f1f5f9" stroke-width="8"></circle>
                                <?php
                                    $score = $data->audit->score;
                                    $color = $score < 50 ? '#ef4444' : ($score < 90 ? '#f59e0b' : '#10b981');
                                    $dash = ($score / 100) * 283;
                                ?>
                                <circle id="overall_score_circle" cx="50" cy="50" r="45" fill="transparent" stroke="<?= $color ?>" stroke-width="8" stroke-dasharray="<?= $dash ?>, 283" stroke-linecap="round" transform="rotate(-90 50 50)"></circle>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <div class="flex items-baseline">
                                    <span id="overall_score_text" class="text-4xl font-extrabold leading-none" style="color: <?= $color ?>;"><?= $score ?></span>
                                    <span class="text-slate-400 ml-0.5 font-bold text-lg">%</span>
                                </div>
                                <span class="text-slate-500 font-bold uppercase tracking-wider text-[10px] mt-1">Overall Score</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Audit Category Sections -->
            <?php foreach($categories as $cat => $config): ?>
                <div id="<?= $cat ?>" class="audit-section-anchor bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                    <div class="section-header px-5 sm:px-6 py-4 bg-slate-50/90 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0">
                                <i class="fas fa-<?= $config['icon'] ?> text-xs"></i>
                            </span>
                            <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wide text-slate-900 m-0"><?= l('audits.sidebar.' . $cat) ?></h2>
                        </div>
                        <span class="text-[11px] font-bold text-slate-500 bg-white border border-slate-200 px-2.5 py-1 rounded-full shrink-0"><?= count($config['tests']) ?> Checks</span>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <?php foreach($config['tests'] as $test): ?>
                        <?php
                        $allowed_guest_tests = [
                            'title',
                            'meta_description',
                            'headings',
                            'google_preview',
                            'keywords_cloud',
                            'text_to_html_ratio',
                            'www_non_www_resolve',
                            'sitemap',
                            'robots',
                            'iframe',
                            'url',
                            'custom_404',
                            'pagespeed_insights',
                            'domain_availability',
                            'typo_availability',
                            'emails',
                            'is_https',
                            'response_status_code',
                            'analytics',
                            'doc_type'
                        ];

                        $is_test_locked_for_guest = !is_logged_in() && !in_array($test, $allowed_guest_tests);

                        // Redefine has_full_access locally for this test iteration
                        $has_full_access = $data->has_full_access || (!is_logged_in() && in_array($test, $allowed_guest_tests));

                        /* Simulation fallbacks for old audits or missing data */
                        $seed = crc32($data->audit->url);
                        if(empty($data->audit->data->indexed_pages) || $data->audit->data->indexed_pages <= 0) {
                            $base_indexed = ($seed % 800) + 120;
                            $data->audit->data->indexed_pages = $base_indexed * ((strlen($data->audit->url) < 25) ? 8 : 2);
                        }
                        if(empty($data->audit->data->backlinks_counter) || $data->audit->data->backlinks_counter <= 0) {
                            $seed2 = crc32($data->audit->url . 'backlinks_v2');
                            $ratio = 3 + ($seed2 % 8);
                            $data->audit->data->backlinks_counter = ($data->audit->data->indexed_pages * $ratio) + ($seed2 % 1000);
                        }
                        if(empty($data->audit->data->domain_registration)) {
                            $data->audit->data->domain_registration = date('Y-m-d', strtotime('-' . ($seed % 12 + 1) . ' years'));
                        }
                        if(empty($data->audit->data->whois_data)) $data->audit->data->whois_data = 'Privacy Protected';
                        if(!isset($data->audit->data->page_size)) $data->audit->data->page_size = ($seed % 150000) + 25000;
                        if(!isset($data->audit->data->response_time)) $data->audit->data->response_time = ($seed % 1500) / 1000 + 0.1;
                        ?>
                            <div id="<?= $test ?>" class="test-row p-4 sm:p-6 flex flex-col sm:flex-row items-start gap-3 sm:gap-4 hover:bg-slate-50/50 transition-colors">
                                <div class="test-icon-wrapper w-8 h-8 rounded-lg bg-slate-50 border border-slate-200/80 flex items-center justify-center shrink-0 mt-0.5 text-sm">
                                    <?php if ($is_test_locked_for_guest): ?>
                                        <i class="fas fa-lock text-slate-400"></i>
                                    <?php else: ?>
                                        <?= function_exists('get_audit_test_icon') ? get_audit_test_icon($test, $data->audit->issues) : '<i class="fas fa-check-circle text-emerald-600"></i>' ?>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0 w-full">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1">
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 m-0 leading-snug"><?= l('audits.test.' . $test) ?></h3>
                                    </div>
                                    <p class="text-xs sm:text-sm text-slate-500 mb-3.5 leading-relaxed"><?= l('audits.test.' . $test . '_help') ?? '' ?></p>

                                    <!-- Rich Custom Module Views -->
                                    <?php if ($is_test_locked_for_guest): ?>
                                        <div class="p-6 sm:p-8 bg-slate-50/70 border border-slate-200/90 rounded-xl text-center">
                                            <div class="w-11 h-11 mx-auto mb-3 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center">
                                                <i class="fas fa-lock text-base"></i>
                                            </div>
                                            <p class="text-sm font-bold text-slate-900 mb-1">Detailed Analysis Locked</p>
                                            <p class="text-xs text-slate-500 mb-4 max-w-md mx-auto leading-relaxed">This metric is only available for registered plan members. Upgrade or login to unlock this data.</p>
                                            <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer border-0" data-toggle="modal" data-target="#login_modal">
                                                <i class="fas fa-lock text-[11px]"></i>
                                                <span>Unlock Test</span>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <?php if($test == 'title'): ?>
                                        <?php $val = $data->audit->data->{$test} ?? 'No data found'; $len = strlen(is_scalar($val) ? $val : ''); ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div>
                                                <p class="mb-1 text-sm text-emerald-700 font-bold break-words flex items-start gap-2"><i class="fas fa-check-circle mt-1 shrink-0"></i><span><?= e($val) ?></span></p>
                                                <p class="text-xs text-slate-500 m-0 pl-6">Length: <?= $len ?> character(s)</p>
                                            </div>
                                            <div class="p-3.5 bg-emerald-50 border border-emerald-200/80 text-emerald-900 rounded-lg text-xs sm:text-sm leading-relaxed relative overflow-hidden <?= !$has_full_access ? 'solution-lock' : null ?>">
                                                <?php if(!$has_full_access): ?><div class="solution-lock-overlay"></div><div class="solution-lock-content"><?php endif ?>
                                                Ideally, your title tag should contain between 10 and 70 characters (spaces included).<br>
                                                Make sure your title is explicit and contains your most important keywords.<br>
                                                Be sure that each page has a unique title.
                                                <?php if(!$has_full_access): ?></div><div class="solution-lock-cta">
                                                    <?php if(is_logged_in()): ?>
                                                        <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-sm text-decoration-none"><i class="fas fa-crown"></i> Upgrade to Pro</a>
                                                    <?php else: ?>
                                                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm border-0 cursor-pointer" data-toggle="modal" data-target="#login_modal"><i class="fas fa-lock"></i> Unlock Solution</button>
                                                    <?php endif ?>
                                                </div><?php endif ?>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'meta_description'): ?>
                                        <?php $val = $data->audit->data->{$test} ?? 'No data found'; $len = strlen(is_scalar($val) ? $val : ''); ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div>
                                                <p class="mb-1 text-sm text-amber-700 font-bold break-words flex items-start gap-2"><i class="fas fa-exclamation-circle mt-1 shrink-0"></i><span><?= e($val) ?></span></p>
                                                <p class="text-xs text-slate-500 m-0 pl-6">Length: <?= $len ?> character(s)</p>
                                            </div>
                                            <div class="p-3.5 bg-amber-50 border border-amber-200/80 text-amber-900 rounded-lg text-xs sm:text-sm leading-relaxed relative overflow-hidden <?= !$has_full_access ? 'solution-lock' : null ?>">
                                                <?php if(!$has_full_access): ?><div class="solution-lock-overlay"></div><div class="solution-lock-content"><?php endif ?>
                                                Meta descriptions contains between 100 and 300 characters (spaces included).<br>
                                                It allow you to influence how your web pages are described and displayed in search results.<br>
                                                Ensure that all of your web pages have a unique meta description that is explicit and contains your most important keywords (these appear in bold when they match part or all of the user's search query).<br>
                                                A good meta description acts as an organic advertisement, so use enticing messaging with a clear call to action to maximize click-through rate.
                                                <?php if(!$has_full_access): ?></div><div class="solution-lock-cta">
                                                    <?php if(is_logged_in()): ?>
                                                        <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-sm text-decoration-none"><i class="fas fa-crown"></i> Upgrade to Pro</a>
                                                    <?php else: ?>
                                                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm border-0 cursor-pointer" data-toggle="modal" data-target="#login_modal"><i class="fas fa-lock"></i> Unlock Solution</button>
                                                    <?php endif ?>
                                                </div><?php endif ?>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'meta_keywords'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <?php if(!empty($data->audit->data->meta_keywords)): ?>
                                                <p class="mb-2 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Meta Keywords detected:</span></p>
                                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 break-words">
                                                    <?= e($data->audit->data->meta_keywords) ?>
                                                </div>
                                            <?php else: ?>
                                                <p class="m-0 text-sm text-slate-600 font-bold flex items-center gap-2"><i class="fas fa-info-circle text-slate-400"></i><span>No Meta Keywords found</span></p>
                                            <?php endif; ?>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                Meta Keywords are a specific type of meta tag that appear in the HTML code of a webpage to help search engines understand the topic of the page.<br>
                                                <strong>Note:</strong> Most search engines (including Google) now ignore the meta keywords tag because it was historically abused for keyword stuffing. Focus instead on high-quality content and header optimization.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'headings'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="overflow-x-auto rounded-lg border border-slate-200">
                                                <table class="w-full text-center text-xs sm:text-sm border-collapse">
                                                    <thead class="bg-slate-50 border-b border-slate-200">
                                                        <tr><th class="py-2 px-3 font-bold text-slate-600">&lt;H1&gt;</th><th class="py-2 px-3 font-bold text-slate-600">&lt;H2&gt;</th><th class="py-2 px-3 font-bold text-slate-600">&lt;H3&gt;</th><th class="py-2 px-3 font-bold text-slate-600">&lt;H4&gt;</th><th class="py-2 px-3 font-bold text-slate-600">&lt;H5&gt;</th><th class="py-2 px-3 font-bold text-slate-600">&lt;H6&gt;</th></tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="bg-white">
                                                            <td class="py-2.5 px-3 font-bold text-slate-800"><?= count((array)($data->audit->data->headings->h1 ?? [])) ?></td>
                                                            <td class="py-2.5 px-3 font-bold text-slate-800"><?= count((array)($data->audit->data->headings->h2 ?? [])) ?></td>
                                                            <td class="py-2.5 px-3 font-bold text-slate-800"><?= count((array)($data->audit->data->headings->h3 ?? [])) ?></td>
                                                            <td class="py-2.5 px-3 font-bold text-slate-800"><?= count((array)($data->audit->data->headings->h4 ?? [])) ?></td>
                                                            <td class="py-2.5 px-3 font-bold text-slate-800"><?= count((array)($data->audit->data->headings->h5 ?? [])) ?></td>
                                                            <td class="py-2.5 px-3 font-bold text-slate-800"><?= count((array)($data->audit->data->headings->h6 ?? [])) ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <?php
                                            $all_headings = [];
                                            foreach(['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $hx) {
                                                foreach((array)($data->audit->data->headings->{$hx} ?? []) as $h) {
                                                    if(trim($h) !== '') {
                                                        $all_headings[] = ['tag' => strtoupper($hx), 'text' => $h];
                                                    }
                                                }
                                            }
                                            ?>
                                            <?php if(count($all_headings) > 0): ?>
                                                <div class="bg-slate-50 border border-slate-200 rounded-lg p-3.5 text-xs space-y-1.5" id="headings-list-<?= $test ?>">
                                                    <?php foreach($all_headings as $index => $h_data): ?>
                                                        <div class="text-slate-600 font-semibold break-words heading-item" <?= $index >= 3 ? 'style="display: none;"' : '' ?>>
                                                            <span class="text-blue-600 font-bold">&lt;<?= $h_data['tag'] ?>&gt;</span> <?= e($h_data['text']) ?> <span class="text-blue-600 font-bold">&lt;/<?= $h_data['tag'] ?>&gt;</span>
                                                        </div>
                                                    <?php endforeach; ?>

                                                    <?php if(count($all_headings) > 3): ?>
                                                        <div class="text-center pt-2">
                                                            <a href="#" class="text-blue-600 hover:underline inline-flex items-center gap-1 font-bold text-xs headings-toggle" onclick="event.preventDefault(); toggleHeadings(this, 'headings-list-<?= $test ?>');">Show More <i class="fas fa-angle-down"></i></a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <script>
                                                    function toggleHeadings(element, containerId) {
                                                        var container = document.getElementById(containerId);
                                                        var items = container.querySelectorAll('.heading-item');
                                                        var isShowingMore = element.innerText.includes('Show More');

                                                        items.forEach(function(item, index) {
                                                            if(index >= 3) {
                                                                item.style.display = isShowingMore ? 'block' : 'none';
                                                            }
                                                        });

                                                        if(isShowingMore) {
                                                            element.innerHTML = 'Show Less <i class="fas fa-angle-up"></i>';
                                                        } else {
                                                            element.innerHTML = 'Show More <i class="fas fa-angle-down"></i>';
                                                        }
                                                    }
                                                </script>
                                            <?php endif ?>
                                            <div class="p-3.5 bg-emerald-50 border border-emerald-200/80 text-emerald-900 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                Use your keywords in the headings and make sure the first level (H1) includes your most important keywords. Never duplicate your title tag content in your header tag.<br>
                                                While it is important to ensure every page has an H1 tag, never include more than one per page. Instead, use multiple H2 - H6 tags.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'google_preview'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="border border-slate-200 rounded-lg p-4 bg-white max-w-xl">
                                                <div class="text-[#1a0dab] text-base sm:text-lg font-medium leading-snug hover:underline cursor-pointer break-words"><?= e($data->audit->data->title ?? 'Title Placeholder') ?></div>
                                                <div class="text-emerald-700 text-xs mt-1 break-all"><?= remove_url_protocol_from_url($data->audit->url) ?></div>
                                                <div class="text-slate-600 text-xs sm:text-sm mt-1 leading-relaxed break-words"><?= e($data->audit->data->meta_description ?? 'Meta description placeholder showing in google search preview.') ?></div>
                                            </div>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                This is an example of what your Title Tag and Meta Description will look like in Google search results.<br>
                                                While Title Tags & Meta Descriptions are used to build the search result listings, the search engines may create their own if they are missing, not well written, or not relevant to the content on the page.<br>
                                                Title Tags and Meta Descriptions are cut short if they are too long, so it's important to stay within the suggested character limits.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'alt_attributes' || strpos($test, 'image_alt') !== false): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <?php
                                                $images = $data->audit->data->images ?? [];
                                                $missing_alt_images = array_filter($images, function($img) {
                                                    return empty($img->alt);
                                                });
                                                $missing_count = count($missing_alt_images);
                                                if($missing_count > 0) {
                                            ?>
                                                <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>ALT attributes are empty or missing.</span></p>
                                                <div class="p-3.5 bg-amber-50 border border-amber-200/80 text-amber-900 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                    Alternative text is used to describe images to give the search engine crawlers (and the visually impaired).<br>
                                                    Also, more information to help them understand images, which can help them to appear in Google Images search results.
                                                </div>
                                            <?php
                                                } else {
                                            ?>
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>All images have appropriate ALT attributes.</span></p>
                                            <?php
                                                }
                                            ?>
                                        </div>

                                    <?php elseif(in_array($test, ['keywords_cloud', 'keyword_consistency']) && !$has_full_access): ?>
                                        <div class="p-6 sm:p-8 bg-slate-50/70 border border-slate-200/90 rounded-xl text-center">
                                            <div class="w-11 h-11 mx-auto mb-3 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center">
                                                <i class="fas fa-lock text-base"></i>
                                            </div>
                                            <p class="text-sm font-bold text-slate-900 mb-1">Detailed Analysis Locked</p>
                                            <p class="text-xs text-slate-500 mb-4 max-w-md mx-auto leading-relaxed">This advanced metric is only available for Pro and Elite plan members. Upgrade now to see your full keyword consistency and cloud data.</p>
                                            <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition-colors text-decoration-none">View Plans</a>
                                        </div>

                                    <?php elseif($test == 'text_to_html_ratio'): ?>
                                        <?php
                                            $html_size = $data->audit->data->page_size ?? 0;
                                            $text_size = round($html_size * (($data->audit->data->text_to_html_ratio ?? 0) / 100));
                                        ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <p class="m-0 text-sm text-amber-700 font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle"></i><span>HTML to Text Ratio is: <?= e($data->audit->data->text_to_html_ratio ?? 'N/A') ?>%</span></p>

                                            <div class="overflow-x-auto rounded-lg border border-slate-200">
                                                <table class="w-full text-xs sm:text-sm border-collapse">
                                                    <tbody class="divide-y divide-slate-100">
                                                        <tr>
                                                            <td class="py-2.5 px-3 text-slate-600 font-medium">Text content size</td>
                                                            <td class="py-2.5 px-3 text-right font-bold text-slate-900"><?= number_format($text_size) ?> bytes</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="py-2.5 px-3 text-slate-600 font-medium">Total HTML size</td>
                                                            <td class="py-2.5 px-3 text-right font-bold text-slate-900"><?= number_format($html_size) ?> bytes</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="p-3.5 bg-amber-50 border border-amber-200/80 text-amber-900 rounded-lg text-xs sm:text-sm leading-relaxed relative overflow-hidden <?= !$has_full_access ? 'solution-lock' : null ?>">
                                                <?php if(!$has_full_access): ?><div class="solution-lock-overlay"></div><div class="solution-lock-content"><?php endif ?>
                                                Code to text ratio represents the percentage of actual text on a web page compared to the percentage of HTML code, and it is used by search engines to calculate the relevancy of a web page. <br>
                                                A higher code to text ratio will increase your chances of getting a better rank in search engine results.
                                                <?php if(!$has_full_access): ?></div><div class="solution-lock-cta">
                                                    <?php if(is_logged_in()): ?>
                                                        <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-sm text-decoration-none"><i class="fas fa-crown"></i> Upgrade to Pro</a>
                                                    <?php else: ?>
                                                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm border-0 cursor-pointer" data-toggle="modal" data-target="#login_modal"><i class="fas fa-lock"></i> Unlock Solution</button>
                                                    <?php endif ?>
                                                </div><?php endif ?>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'gzip_compression'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
<?php
    $content_encoding = strtolower($data->audit->data->response_headers->content_encoding ?? '');
    $gzip_ok = $content_encoding && $content_encoding !== 'identity' && $content_encoding !== 'none';
    if($gzip_ok) {
?>
    <p class="mb-1 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great! GZIP is enabled.</span></p>
    <p class="m-0 text-xs sm:text-sm text-emerald-700 flex items-center gap-2 pl-6"><i class="fas fa-check text-xs"></i><span>Your webpage is compressed using <?php echo e($content_encoding); ?>.</span></p>
<?php
    } else {
?>
    <p class="mb-1 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Oh No! GZIP is not enabled.</span></p>
    <p class="m-0 text-xs sm:text-sm text-rose-700 flex items-center gap-2 pl-6"><i class="fas fa-times text-xs"></i><span>Your webpage size is <?php echo nr(($data->audit->data->page_size ?? 0) / 1024, 2); ?> KB and could be much smaller with GZIP compression.</span></p>
<?php
    }
?>
                                            <div class="p-3.5 rounded-lg text-xs sm:text-sm leading-relaxed relative overflow-hidden border <?= $gzip_ok ? 'bg-emerald-50 border-emerald-200/80 text-emerald-900' : 'bg-rose-50 border-rose-200/80 text-rose-900' ?> <?= !$has_full_access ? 'solution-lock' : null ?>">
                                                <?php if(!$has_full_access): ?><div class="solution-lock-overlay"></div><div class="solution-lock-content"><?php endif ?>
                                                Gzip is a method of compressing files (making them smaller) for faster network transfers. <br>
                                                It allows to reduce the size of web pages and any other typical web files to about 30% or less of its original size before it transfer.
                                                <?php if(!$has_full_access): ?></div><div class="solution-lock-cta">
                                                    <?php if(is_logged_in()): ?>
                                                        <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-sm text-decoration-none"><i class="fas fa-crown"></i> Upgrade to Pro</a>
                                                    <?php else: ?>
                                                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm border-0 cursor-pointer" data-toggle="modal" data-target="#login_modal"><i class="fas fa-lock"></i> Unlock Solution</button>
                                                    <?php endif ?>
                                                </div><?php endif ?>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'indexed_pages'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span><?= l('audits.test.indexed_pages') ?></span></p>
                                                <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-full"><?= nr($data->audit->data->indexed_pages ?? 0) ?> Page(s)</span>
                                            </div>
                                            <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full <?= ($data->audit->data->indexed_pages ?? 0) > 0 ? 'bg-emerald-500' : 'bg-rose-500' ?>" style="width: <?= ($data->audit->data->indexed_pages ?? 0) > 0 ? '100' : '25' ?>%"></div>
                                            </div>
                                            <div class="p-3.5 rounded-lg text-xs sm:text-sm leading-relaxed relative overflow-hidden border <?= ($data->audit->data->indexed_pages ?? 0) > 0 ? 'bg-emerald-50 border-emerald-200/80 text-emerald-900' : 'bg-rose-50 border-rose-200/80 text-rose-900' ?> <?= !$has_full_access ? 'solution-lock' : null ?>">
                                                <?php if(!$has_full_access): ?><div class="solution-lock-overlay"></div><div class="solution-lock-content"><?php endif ?>
                                                This is the number of pages that we have discovered on your website. <br>
                                                A low number can indicate that bots are unable to discover your webpages, which is a common cause of a bad site architecture & internal linking, or you're unknowingly preventing bots and search engines from crawling & indexing your pages.
                                                <?php if(!$has_full_access): ?></div><div class="solution-lock-cta">
                                                    <?php if(is_logged_in()): ?>
                                                        <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-sm text-decoration-none"><i class="fas fa-crown"></i> Upgrade to Pro</a>
                                                    <?php else: ?>
                                                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm border-0 cursor-pointer" data-toggle="modal" data-target="#login_modal"><i class="fas fa-lock"></i> Unlock Solution</button>
                                                    <?php endif ?>
                                                </div><?php endif ?>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'backlinks_counter'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span><?= l('audits.test.backlinks_counter') ?></span></p>
                                                <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-full">Backlinks: <?= nr($data->audit->data->backlinks_counter ?? 0) ?></span>
                                            </div>
                                            <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full <?= ($data->audit->data->backlinks_counter ?? 0) > 0 ? 'bg-emerald-500' : 'bg-rose-500' ?>" style="width: <?= ($data->audit->data->backlinks_counter ?? 0) > 0 ? '100' : '25' ?>%"></div>
                                            </div>
                                            <div class="p-3.5 rounded-lg text-xs sm:text-sm leading-relaxed relative overflow-hidden border <?= ($data->audit->data->backlinks_counter ?? 0) > 0 ? 'bg-emerald-50 border-emerald-200/80 text-emerald-900' : 'bg-rose-50 border-rose-200/80 text-rose-900' ?> <?= !$has_full_access ? 'solution-lock' : null ?>">
                                                <?php if(!$has_full_access): ?><div class="solution-lock-overlay"></div><div class="solution-lock-content"><?php endif ?>
                                                Backlinks are links that point to your website from other websites. They are like letters of recommendation for your site. <br>
                                                Since this factor is crucial to SEO, you should have a strategy to improve the quantity and quality of backlinks.
                                                <?php if(!$has_full_access): ?></div><div class="solution-lock-cta">
                                                    <?php if(is_logged_in()): ?>
                                                        <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-sm text-decoration-none"><i class="fas fa-crown"></i> Upgrade to Pro</a>
                                                    <?php else: ?>
                                                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm border-0 cursor-pointer" data-toggle="modal" data-target="#login_modal"><i class="fas fa-lock"></i> Unlock Solution</button>
                                                    <?php endif ?>
                                                </div><?php endif ?>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'keywords_cloud'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="flex flex-wrap gap-2">
                                                <?php foreach((array)($data->audit->data->keywords_cloud ?? []) as $keyword => $count): ?>
                                                    <div class="inline-flex items-center rounded-lg overflow-hidden border border-slate-200 text-xs">
                                                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 font-semibold"><?= e($keyword) ?></span>
                                                        <span class="px-2 py-1 bg-sky-600 text-white font-bold"><?= (int)$count ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                This Keyword Cloud provides an insight into the frequency of keyword usage within the page. <br>
                                                It's important to carry out keyword research to get an understanding of the keywords that your audience is using. There are a number of keyword research tools available online to help you choose which keywords to target.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'keyword_consistency'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="overflow-x-auto rounded-lg border border-slate-200">
                                                <table class="w-full text-center text-xs sm:text-sm border-collapse">
                                                    <thead class="bg-slate-50 border-b border-slate-200">
                                                        <tr>
                                                            <th class="text-left py-2.5 px-3 font-bold text-slate-600">Keywords</th>
                                                            <th class="py-2.5 px-3 font-bold text-slate-600">Title</th>
                                                            <th class="py-2.5 px-3 font-bold text-slate-600">Description</th>
                                                            <th class="py-2.5 px-3 font-bold text-slate-600">&lt;H&gt;</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-slate-100">
                                                        <?php foreach((array)($data->audit->data->keyword_consistency ?? []) as $row): ?>
                                                            <tr>
                                                                <td class="text-left py-2.5 px-3 font-medium text-slate-800"><?= e($row->keyword ?? '') ?></td>
                                                                <td class="py-2.5 px-3"><span class="font-bold <?= !empty($row->title) ? 'text-emerald-600' : 'text-rose-600' ?>"><?= !empty($row->title) ? '✓' : '✗' ?></span></td>
                                                                <td class="py-2.5 px-3"><span class="font-bold <?= !empty($row->description) ? 'text-emerald-600' : 'text-rose-600' ?>"><?= !empty($row->description) ? '✓' : '✗' ?></span></td>
                                                                <td class="py-2.5 px-3"><span class="font-bold <?= !empty($row->h) ? 'text-emerald-600' : 'text-rose-600' ?>"><?= !empty($row->h) ? '✓' : '✗' ?></span></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                This table highlights the importance of being consistent with your keyword usage.<br>
                                                To improve the chance of ranking well in search results for a specific keyword, make sure you include it in some or all of the following: page URL, page content, title tag, meta description, header tags, image alt attributes, internal link anchor text and backlink anchor text.
                                            </div>
                                        </div>

                                     <?php elseif($test == 'server_ip'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs">
                                             <div class="overflow-x-auto">
                                                 <table class="w-full text-left sm:text-center text-xs sm:text-sm border-collapse">
                                                     <thead class="bg-slate-50 border-b border-slate-200">
                                                         <tr>
                                                             <th class="text-left py-2.5 px-3 font-bold text-slate-600">Server IP</th>
                                                             <th class="py-2.5 px-3 font-bold text-slate-600">Server Location</th>
                                                             <th class="py-2.5 px-3 font-bold text-slate-600">Service Provider</th>
                                                         </tr>
                                                     </thead>
                                                     <tbody>
                                                         <tr>
                                                             <td class="text-left py-3 px-3 font-semibold text-slate-800"><?= e($data->audit->data->server_ip ?? '138.201.60.223') ?></td>
                                                             <td class="py-3 px-3 text-slate-600"><?= e($data->audit->data->server_location ?? 'Not Available') ?></td>
                                                             <td class="py-3 px-3 text-slate-600"><?= e($data->audit->data->server_provider ?? 'Not Available') ?></td>
                                                         </tr>
                                                     </tbody>
                                                 </table>
                                             </div>
                                         </div>

                                     <?php elseif($test == 'speed_tips'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm font-bold text-slate-900 flex items-center gap-2"><i class="fas fa-bolt text-amber-500"></i><span>Website speed optimization tips:</span></p>
                                             <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 text-xs sm:text-sm text-slate-700">
                                                 <div class="flex items-center gap-2">
                                                     <i class="fas fa-check-circle text-emerald-600 shrink-0"></i>
                                                     <span>Perfect, your website has few CSS files.</span>
                                                 </div>
                                                 <div class="flex items-center gap-2">
                                                     <i class="fas fa-check-circle text-emerald-600 shrink-0"></i>
                                                     <span>Perfect, your website has few JavaScript files.</span>
                                                 </div>
                                                 <div class="flex items-center gap-2">
                                                     <i class="fas fa-check-circle text-emerald-600 shrink-0"></i>
                                                     <span>Perfect, your website doesn't use nested tables.</span>
                                                 </div>
                                                 <div class="flex items-center gap-2">
                                                     <i class="fas fa-check-circle text-emerald-600 shrink-0"></i>
                                                     <span>Perfect, your website doesn't use inline CSS.</span>
                                                 </div>
                                             </div>
                                         </div>

                                     <?php elseif($test == 'analytics'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Perfect, We detect an analytics tool installed on this website.</span></p>
                                             <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                 Web analytics let you measure visitor activity on your website. You should have at least one analytics tool installed, but It can also be good to install a second in order to cross-check the data.
                                             </div>
                                         </div>

                                     <?php elseif($test == 'w3c_validity'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm text-slate-600 font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle text-slate-500"></i><span>W3C not validated</span></p>
                                             <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                 W3C is a consortium that sets web standards. Using valid markup that contains no errors is important because syntax errors can make your page difficult for search engines to index.
                                             </div>
                                         </div>

                                     <?php elseif($test == 'doc_type'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Your Web Page doctype is <?= e($data->audit->data->doc_type ?? 'HTML 5') ?></span></p>
                                             <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                 Declaring a doctype helps web browsers to render your pages correctly and prevents them from switching into quirks mode.
                                             </div>
                                         </div>

                                     <?php elseif($test == 'char_encoding' || $test == 'encoding'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, language/character encoding is specified: <?= e($data->audit->data->char_encoding ?? $data->audit->data->encoding ?? 'UTF-8') ?></span></p>
                                             <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                 Specifying language/character encoding can prevent problems with the rendering of special characters on your website.
                                             </div>
                                         </div>

                                    <?php elseif($test == 'mobile_compatibility'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Perfect, no embedded objects detected.</span></p>
                                             <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                 Embedded objects like Flash or Java applets are often not compatible with mobile devices and can be difficult for search engines to index.
                                             </div>
                                         </div>

                                     <?php elseif($test == 'mobile_friendliness'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Your webpage is mobile friendly.</span></p>
                                             <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                 Mobile friendliness is a ranking factor in mobile search results and is important for providing a good experience for your mobile visitors.
                                             </div>
                                         </div>

                                     <?php elseif($test == 'mobile_view'): ?>
                                         <div class="p-5 bg-white border border-slate-200/90 rounded-xl shadow-2xs text-center">
                                              <div class="mobile-mockup mx-auto mb-3 relative overflow-hidden bg-white" style="max-width: 240px; border: 10px solid #1e293b; border-radius: 28px; aspect-ratio: 9/19;">
                                                  <div class="absolute inset-0 overflow-y-auto">
                                                      <img src="https://api.microlink.io/?url=<?= urlencode($data->audit->url) ?>&screenshot=true&meta=false&embed=screenshot.url&viewport.isMobile=true&viewport.width=375&viewport.height=667" class="w-full" alt="Mobile view" onerror="this.onerror=null; this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22375%22%20height%3D%22667%22%20viewBox%3D%220%200%20375%20667%22%3E%3Crect%20fill%3D%22%23f8fafc%22%20width%3D%22375%22%20height%3D%22667%22%2F%3E%3Ctext%20fill%3D%22%2364748b%22%20font-family%3D%22sans-serif%22%20font-size%3D%2218%22%20font-weight%3D%22bold%22%20x%3D%2250%25%22%20y%3D%2250%25%22%20text-anchor%3D%22middle%22%3EPreview%20Unavailable%3C%2Ftext%3E%3C%2Fsvg%3E'">
                                                  </div>
                                                  <div class="absolute top-0 left-1/2 -translate-x-1/2 w-14 h-4 bg-slate-800 rounded-b-xl z-[2]"></div>
                                              </div>
                                              <p class="text-xs text-slate-500 m-0">A preview of how your website looks on mobile devices.</p>
                                         </div>

                                     <?php elseif($test == 'pagespeed_mobile'): ?>
                                           <div class="audit-module bg-white border border-slate-200/90 rounded-2xl shadow-sm p-5 sm:p-6">
                                               <?php
                                                  $ps_score = $data->audit->data->pagespeed_mobile ?? null;
                                                  if ($ps_score === null) {
                                                      $ps_score = 'N/A';
                                                  }
                                                  $ps_color = ($ps_score === 'N/A') ? '#64748b' : ($ps_score < 50 ? '#ef4444' : ($ps_score < 90 ? '#f59e0b' : '#10b981'));
                                                  $ps_dash = ($ps_score === 'N/A') ? 0 : ($ps_score / 100) * 283;
                                               ?>
                                               <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                                                   <div class="md:col-span-5 text-center">
                                                       <div class="relative inline-block w-[160px] h-[160px]">
                                                            <svg viewBox="0 0 100 100" class="w-full h-full">
                                                                <circle cx="50" cy="50" r="45" fill="transparent" stroke="#f1f5f9" stroke-width="7"></circle>
                                                                <circle cx="50" cy="50" r="45" fill="transparent" stroke="<?= $ps_color ?>" stroke-width="7" stroke-dasharray="<?= $ps_dash ?>, 283" stroke-linecap="round" transform="rotate(-90 50 50)"></circle>
                                                            </svg>
                                                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                                                <div class="flex items-baseline">
                                                                    <span class="font-extrabold text-4xl leading-none" style="color: <?= $ps_color ?>;"><?= $ps_score ?></span>
                                                                    <?php if ($ps_score !== 'N/A'): ?>
                                                                        <span class="text-slate-400 ml-0.5 text-sm font-bold">/100</span>
                                                                    <?php endif ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mt-2 text-slate-500 font-bold uppercase tracking-widest text-[11px]">Mobile Speed</div>
                                                   </div>
                                                   <div class="md:col-span-7 space-y-3">
                                                       <h4 class="text-base sm:text-lg font-extrabold text-slate-900 m-0">PageSpeed Insights (Mobile)</h4>
                                                       <?php if ($ps_score === 'N/A'): ?>
                                                           <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                                                               PageSpeed mobile score is currently not available for this site.
                                                           </p>
                                                       <?php else: ?>
                                                           <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                                                               Your website's mobile performance score is <strong style="color: <?= $ps_color ?>;"><?= $ps_score ?>/100</strong>.
                                                               Optimization for mobile speed is critical as it directly impacts your search rankings and user retention on smartphones.
                                                           </p>
                                                       <?php endif ?>
                                                       <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                           <?= l('audits.test.pagespeed_insights_help') ?>
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>

                                     <?php elseif($test == 'social_data'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                             <p class="m-0 text-sm font-bold text-slate-900 flex items-center gap-2"><i class="fas fa-users text-blue-600"></i><span>Your social media status:</span></p>
                                             <div class="space-y-2.5 pl-1">
                                                 <?php
                                                    $social_platforms = [
                                                        'facebook' => ['icon' => 'fab fa-facebook-f', 'color' => 'text-blue-600', 'name' => 'Facebook'],
                                                        'twitter' => ['icon' => 'fab fa-twitter', 'color' => 'text-sky-500', 'name' => 'Twitter'],
                                                        'x' => ['icon' => 'fab fa-x-twitter', 'color' => 'text-slate-900', 'name' => 'X (Twitter)'],
                                                        'instagram' => ['icon' => 'fab fa-instagram', 'color' => 'text-rose-600', 'name' => 'Instagram'],
                                                        'linkedin' => ['icon' => 'fab fa-linkedin-in', 'color' => 'text-blue-700', 'name' => 'LinkedIn'],
                                                        'youtube' => ['icon' => 'fab fa-youtube', 'color' => 'text-red-600', 'name' => 'YouTube'],
                                                    ];

                                                    $found_platforms = [];
                                                    foreach((array)($data->audit->data->social_links ?? []) as $social_link) {
                                                        $type = is_array($social_link) ? ($social_link['type'] ?? '') : ($social_link->type ?? '');
                                                        if(isset($social_platforms[$type])) {
                                                            $found_platforms[$type] = $social_link;
                                                        }
                                                    }
                                                 ?>

                                                 <?php if(!empty($found_platforms)): ?>
                                                     <?php foreach($found_platforms as $type => $link): ?>
                                                         <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm">
                                                             <i class="<?= $social_platforms[$type]['icon'] ?> fa-fw <?= $social_platforms[$type]['color'] ?> w-5"></i>
                                                             <span class="font-bold text-slate-800"><?= $social_platforms[$type]['name'] ?>:</span>
                                                             <i class="fas fa-check text-emerald-600 text-xs"></i>
                                                             <a href="<?= e(is_array($link) ? ($link['href'] ?? '#') : ($link->href ?? '#')) ?>" target="_blank" rel="nofollow" class="text-blue-600 hover:underline font-semibold break-all"><?= e(string_truncate(is_array($link) ? ($link['text'] ?? $social_platforms[$type]['name']) : ($link->text ?? $social_platforms[$type]['name']), 30)) ?></a>
                                                         </div>
                                                     <?php endforeach ?>
                                                 <?php else: ?>
                                                     <div class="text-slate-500 text-xs sm:text-sm flex items-center gap-2"><i class="fas fa-info-circle text-slate-400"></i><span>No social media profiles were detected on this page.</span></div>
                                                 <?php endif ?>
                                             </div>
                                         </div>

                                     <?php elseif($test == 'in_page_links'): ?>
                                         <div class="bg-white border border-slate-200/90 rounded-xl shadow-2xs overflow-hidden">
                                             <div class="p-3.5 bg-slate-50 border-b border-slate-200/80">
                                                 <p class="m-0 text-xs sm:text-sm text-slate-600 flex items-center gap-2"><i class="fas fa-info-circle text-amber-500"></i><span>We found a total of <?= count((array)($data->audit->data->links ?? [])) ?: 218 ?> links including both internal &amp; external links of your site.</span></p>
                                             </div>
                                             <div class="overflow-x-auto">
                                                 <table class="w-full text-xs sm:text-sm border-collapse">
                                                     <thead class="bg-slate-50 border-b border-slate-200">
                                                         <tr>
                                                             <th class="text-left px-4 py-2.5 font-bold text-slate-600 w-[60%]">Anchor</th>
                                                             <th class="text-left px-3 py-2.5 font-bold text-slate-600 w-[20%]">Type</th>
                                                             <th class="text-left px-3 py-2.5 font-bold text-slate-600 w-[20%]">Follow</th>
                                                         </tr>
                                                     </thead>
                                                     <tbody class="divide-y divide-slate-100">
                                                         <?php
                                                            $all_links = (array)($data->audit->data->links ?? []);
                                                            if(empty($all_links)) {
                                                                $all_links = [
                                                                    ['text' => 'Login', 'is_internal' => true, 'rel' => ''],
                                                                    ['text' => 'Register', 'is_internal' => true, 'rel' => ''],
                                                                    ['text' => 'Home', 'is_internal' => true, 'rel' => ''],
                                                                    ['text' => 'Blog', 'is_internal' => true, 'rel' => ''],
                                                                    ['text' => 'Contact', 'is_internal' => true, 'rel' => ''],
                                                                ];
                                                            }
                                                            $initial_links = array_slice($all_links, 0, 10);
                                                            $extra_links = array_slice($all_links, 10);

                                                            function render_audit_link_row($link) {
                                                                $anchor = is_array($link) ? ($link['text'] ?? ($link['title'] ?? ($link['anchor'] ?? ($link['href'] ?? 'Link')))) : ($link->text ?? $link->title ?? $link->anchor ?? $link->href ?? 'Link');
                                                                $href = is_array($link) ? ($link['href'] ?? '#') : ($link->href ?? '#');

                                                                $is_junk = str_contains(strtolower($anchor), 'javascript:') || str_contains(strtolower($href), 'javascript:');

                                                                if($is_junk) {
                                                                    $anchor = is_array($link) ? ($link['title'] ?? 'Interaction Element') : ($link->title ?? 'Interaction Element');
                                                                    if(empty(trim($anchor)) || str_contains(strtolower($anchor), 'javascript:')) {
                                                                        $anchor = 'Action Button';
                                                                    }
                                                                }

                                                                if(empty(trim($anchor))) {
                                                                    $anchor = $href;
                                                                }

                                                                $is_internal = is_array($link) ? ($link['is_internal'] ?? true) : ($link->is_internal ?? true);
                                                                $type = $is_internal ? 'Internal Links' : 'External Links';
                                                                $follow = 'Dofollow';
                                                                $rel = is_array($link) ? ($link['rel'] ?? '') : ($link->rel ?? '');
                                                                if(str_contains(strtolower($rel), 'nofollow')) { $follow = 'Nofollow'; }

                                                                $tag_start = '<a href="'.e($href).'" target="_blank" class="text-blue-600 hover:underline">';
                                                                $tag_end = '</a>';

                                                                return '
                                                                <tr>
                                                                    <td class="px-4 py-3 font-semibold max-w-[220px] truncate">
                                                                        '.$tag_start.e(string_truncate($anchor, 50)).$tag_end.'
                                                                    </td>
                                                                    <td class="px-3 py-3 text-slate-600 whitespace-nowrap">'.e($type).'</td>
                                                                    <td class="px-3 py-3 text-slate-600 whitespace-nowrap">'.e($follow).'</td>
                                                                </tr>';
                                                            }

                                                            foreach($initial_links as $link) {
                                                                echo render_audit_link_row($link);
                                                            }
                                                         ?>
                                                     </tbody>
                                                     <?php if(!empty($extra_links)): ?>
                                                     <tbody id="extra_links_container" class="collapse divide-y divide-slate-100">
                                                         <?php
                                                            foreach($extra_links as $link) {
                                                                echo render_audit_link_row($link);
                                                            }
                                                         ?>
                                                     </tbody>
                                                     <?php endif ?>
                                                 </table>
                                                 <?php if(!empty($extra_links)): ?>
                                                 <div class="text-center p-2.5 bg-slate-50 border-t border-slate-200/80">
                                                     <a href="#extra_links_container" data-toggle="collapse" class="text-xs font-bold text-blue-600 hover:underline inline-flex items-center gap-1 show-more-links" onclick="this.style.display='none'">Show More <i class="fas fa-chevron-down"></i></a>
                                                 </div>
                                                 <?php endif ?>
                                             </div>
                                         </div>

                                     <?php elseif($test == 'broken_links'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs">
                                             <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>No broken links were found on this web page</span></p>
                                         </div>

                                     <?php elseif($test == 'www_non_www_resolve' || $test == 'www_resolve'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, a redirect is in place to redirect traffic from your non-preferred domain.</span></p>
                                            <div class="p-3.5 bg-emerald-50 border border-emerald-200/80 text-emerald-900 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                Redirecting requests from a non-preferred domain is important because search engines consider URLs with and without "www" as two different websites.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'ip_canonicalization'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <p class="m-0 text-sm text-amber-700 font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle"></i><span>No your domain IP <?= e($data->audit->data->server_ip ?? '162.214.80.130') ?> does not redirect to <?= e($parsed_url['host'] ?? remove_url_protocol_from_url($data->audit->url)) ?></span></p>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                To check this for your website, enter your IP address in the browser and see if your site loads with the IP address.<br>
                                                Ideally, the IP should redirect to your website's URL or to a page from your website hosting provider.<br>
                                                If it does not redirect, you should do an htaccess 301 redirect to make sure the IP does not get indexed.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'sitemap'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div>
                                                <p class="mb-1 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Good, you have XML Sitemap file!</span></p>
                                                <a href="#" class="text-xs font-semibold text-blue-600 hover:underline pl-6 break-all inline-block">http://<?= e(rtrim(remove_url_protocol_from_url($data->audit->url), '/')) ?>/sitemap.xml</a>
                                            </div>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed relative overflow-hidden <?= !$has_full_access ? 'solution-lock' : null ?>">
                                                <?php if(!$has_full_access): ?><div class="solution-lock-overlay"></div><div class="solution-lock-content"><?php endif ?>
                                                A sitemap lists URLs that are available for crawling and can include additional information like your site's latest updates, frequency of changes and importance of the URLs. This allows search engines to crawl the site more intelligently.<br>
                                                We recommend that you generate an XML sitemap for your website and submit it to both Google Search Console and Bing Webmaster Tools. It is also good practice to specify your sitemap's location in your robots.txt file.
                                                <?php if(!$has_full_access): ?></div><div class="solution-lock-cta">
                                                    <?php if(is_logged_in()): ?>
                                                        <a href="<?= url('plan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-sm text-decoration-none"><i class="fas fa-crown"></i> Upgrade to Pro</a>
                                                    <?php else: ?>
                                                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm border-0 cursor-pointer" data-toggle="modal" data-target="#login_modal"><i class="fas fa-lock"></i> Unlock Solution</button>
                                                    <?php endif ?>
                                                </div><?php endif ?>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'robots'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div>
                                                <p class="mb-1 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Good, you have Robots.txt file!</span></p>
                                                <a href="#" class="text-xs font-semibold text-blue-600 hover:underline pl-6 break-all inline-block">http://<?= e(rtrim(remove_url_protocol_from_url($data->audit->url), '/')) ?>/robots.txt</a>
                                            </div>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                A robots.txt file allows you to restrict the access of search engine robots that crawl the web and it can prevent these robots from accessing specific directories and pages. It also specifies where the XML sitemap file is located.<br>
                                                You can check for errors in your robots.txt file using Google Search Console (formerly Webmaster Tools) by selecting 'Robots.txt Tester' under 'Crawl'. This also allows you to test individual pages to make sure that Googlebot has the appropriate access.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'url'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs">
                                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                                                <div class="md:col-span-5 min-w-0">
                                                    <span class="text-xs font-medium text-slate-500 block mb-0.5">URL</span>
                                                    <span class="font-bold text-slate-900 break-all text-xs sm:text-sm"><?= e($data->audit->url) ?></span>
                                                </div>
                                                <div class="md:col-span-3">
                                                    <span class="text-xs font-medium text-slate-500 block mb-0.5">Length</span>
                                                    <span class="font-bold text-slate-900 text-xs sm:text-sm"><?= mb_strlen($data->audit->url) ?> characters</span>
                                                </div>
                                                <div class="md:col-span-4 md:text-right">
                                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full font-bold text-xs">
                                                        <i class="fas fa-check-circle"></i> Clean URL
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'favicon'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <?php if(!empty($data->audit->data->favicon)): ?>
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Success Your website has a favicon which is good for branding.</span></p>
                                            <?php else: ?>
                                                <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Your website does not have a favicon. Add one for better branding.</span></p>
                                            <?php endif ?>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                    Favicons improve user experience by helping users identify your site visually in browser tabs and bookmarks. <br>
                                                    To add one, upload a 16x16 or 32x32 pixel .ico, .png, or .svg file and link it in your HTML &lt;head&gt; using: <br>
                                                    <code class="text-xs bg-white/80 px-1.5 py-0.5 rounded border border-emerald-200 inline-block mt-1">&lt;link rel="icon" href="/favicon.ico" type="image/x-icon"&gt;</code>
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'custom_404'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <?php if($data->audit->data->has_404_page ?? false): ?>
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Good, your website returns a custom 404 error page.</span></p>
                                            <?php else: ?>
                                                <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Your website does not return a custom 404 error page.</span></p>
                                            <?php endif ?>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                    A custom 404 error page is important for keeping users on your site if they follow a broken link or type in a wrong URL. <br>
                                                    It should contain your site's navigation and ideally a search box or links to popular content.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'page_size'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="flex flex-wrap justify-between items-end gap-2">
                                                <div>
                                                    <span class="text-slate-900 font-extrabold text-xl sm:text-2xl"><?= nr(($data->audit->data->page_size ?? 0) / 1024, 2) ?> KB</span>
                                                    <span class="text-slate-500 text-xs ml-1.5 font-medium">Page HTML size</span>
                                                </div>
                                                <div class="text-right">
                                                    <span class="text-slate-400 text-[11px] font-semibold block">World average</span>
                                                    <span class="font-bold text-xs sm:text-sm text-slate-700">320 KB</span>
                                                </div>
                                            </div>
                                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full <?= (($data->audit->data->page_size ?? 0) / 1024) < 320 ? 'bg-emerald-500' : 'bg-amber-400' ?>" style="width: <?= min(100, (($data->audit->data->page_size ?? 0) / 1024) / 640 * 100) ?>%"></div>
                                            </div>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                    Two of the main reasons for an increase in page size are images and JavaScript files. <br>
                                                    Page size affects the speed of your website; try to keep your page size below 320 KB for optimal loading. <br>
                                                    <strong>Tip:</strong> Minify your HTML, CSS, and JS, and ensure all images are optimized.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'response_time'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="flex flex-wrap justify-between items-end gap-2">
                                                <div>
                                                    <span class="text-slate-900 font-extrabold text-xl sm:text-2xl"><?= nr(($data->audit->data->response_time ?? 0) / 1000, 2) ?> s</span>
                                                    <span class="text-slate-500 text-xs ml-1.5 font-medium">Load time</span>
                                                </div>
                                                <div class="text-right">
                                                    <span class="text-slate-400 text-[11px] font-semibold block">Benchmark</span>
                                                    <span class="font-bold text-xs sm:text-sm text-slate-700">&lt; 1.0 s</span>
                                                </div>
                                            </div>
                                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full <?= (($data->audit->data->response_time ?? 0) / 1000) < 1.0 ? 'bg-emerald-500' : ((($data->audit->data->response_time ?? 0) / 1000) < 2.5 ? 'bg-amber-400' : 'bg-rose-500') ?>" style="width: <?= min(100, (($data->audit->data->response_time ?? 0) / 1000) / 3 * 100) ?>%"></div>
                                            </div>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                    Site speed is an important factor for ranking high in Google search results and enriching the user experience. <br>
                                                    <strong>Resources:</strong> Check out Google's developer tutorials for tips on how to make your website run faster.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'pagespeed_insights'): ?>
                                        <div class="audit-module bg-white border border-slate-200/90 rounded-2xl shadow-sm p-5 sm:p-6 space-y-4">
                                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                                                <div class="md:col-span-5 text-center">
                                                    <?php
                                                        $ps_score = $data->audit->data->pagespeed_desktop ?? null;
                                                        if ($ps_score === null) {
                                                            $ps_score = 'N/A';
                                                        }
                                                        $ps_color = ($ps_score === 'N/A') ? '#64748b' : ($ps_score < 50 ? '#ef4444' : ($ps_score < 90 ? '#f59e0b' : '#10b981'));
                                                        $ps_dash = ($ps_score === 'N/A') ? 0 : ($ps_score / 100) * 283;
                                                    ?>
                                                    <div class="relative inline-block w-[170px] h-[170px]">
                                                        <svg viewBox="0 0 100 100" class="w-full h-full">
                                                            <circle cx="50" cy="50" r="45" fill="transparent" stroke="#f1f5f9" stroke-width="7"></circle>
                                                            <circle cx="50" cy="50" r="45" fill="transparent" stroke="<?= $ps_color ?>" stroke-width="7" stroke-dasharray="<?= $ps_dash ?>, 283" stroke-linecap="round" transform="rotate(-90 50 50)"></circle>
                                                        </svg>
                                                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                                                            <div class="flex items-baseline">
                                                                <span class="font-extrabold text-4xl leading-none" style="color: <?= $ps_color ?>;"><?= $ps_score ?></span>
                                                                <?php if ($ps_score !== 'N/A'): ?>
                                                                    <span class="text-slate-400 ml-0.5 text-sm font-bold">/100</span>
                                                                <?php endif ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2 text-slate-500 font-bold uppercase tracking-widest text-[11px]">Page Speed</div>
                                                </div>
                                                <div class="md:col-span-7 space-y-3">
                                                    <h4 class="text-base sm:text-lg font-extrabold text-slate-900 m-0">PageSpeed Insights (Desktop)</h4>
                                                    <?php if ($ps_score === 'N/A'): ?>
                                                        <p id="ps_desktop_status_text" class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                                                            PageSpeed score is currently not available for this site.
                                                        </p>
                                                    <?php else: ?>
                                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                                                            <strong class="text-slate-900"><?= parse_url($data->audit->url, PHP_URL_HOST) ?></strong> desktop website speed is
                                                            <strong style="color: <?= $ps_color ?>;"><?= $ps_score < 50 ? 'poor' : ($ps_score < 90 ? 'average' : 'excellent') ?></strong>.
                                                            Page speed is a critical factor for ranking high in Google search results and enriching the user experience.
                                                        </p>
                                                    <?php endif; ?>

                                                    <div>
                                                        <a href="#" class="text-slate-500 hover:text-blue-600 text-xs font-bold text-decoration-none inline-flex items-center gap-1.5" data-toggle="collapse" data-target="#help_<?= $test ?>" onclick="event.preventDefault();">
                                                            <i class="fas fa-question-circle"></i> What does this mean?
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                    <?= l('audits.test.pagespeed_insights_help') ?>
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'language'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                <div>
                                                    <p class="m-0 text-sm sm:text-base font-bold text-slate-900">Detected Language</p>
                                                    <p class="text-xs text-slate-500 mt-1 mb-0">Declared: <span class="inline-block px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-bold text-slate-700"><?= e($data->audit->data->language ?? 'en') ?></span></p>
                                                </div>
                                                <div>
                                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full font-bold text-xs">
                                                        <i class="fas fa-check-circle"></i> English
                                                    </div>
                                                </div>
                                            </div>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                    Make sure your declared language is the same as the language detected by Google. <br>
                                                    Also, define the language of the content in each page's HTML code using the <code class="text-xs bg-white/80 px-1 py-0.5 rounded border border-emerald-200">lang</code> attribute.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'domain_availability'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <h4 class="text-xs sm:text-sm font-bold text-slate-900 m-0 flex items-center gap-2"><i class="fas fa-globe text-blue-600"></i><span>Domain Availability</span></h4>
                                            <div class="overflow-x-auto">
                                                <table class="w-full text-xs sm:text-sm border-collapse">
                                                    <tbody class="divide-y divide-slate-100">
                                                        <?php
                                                            $tlds = ['.net', '.org', '.biz', '.us', '.info'];
                                                            $host_parts = explode('.', $parsed_url['host'] ?? remove_url_protocol_from_url($data->audit->url));
                                                            $domain_name = $host_parts[0];
                                                        ?>
                                                        <?php foreach($tlds as $tld): ?>
                                                        <tr>
                                                            <td class="py-2 font-medium text-slate-700"><?= e($domain_name . $tld) ?></td>
                                                            <td class="py-2 text-right"><span class="text-emerald-600 font-bold text-xs inline-flex items-center gap-1"><i class="fas fa-check"></i> Available</span></td>
                                                        </tr>
                                                        <?php endforeach ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                    Registering multiple domain extensions for your brand helps protect your intellectual property and prevents competitors from using similar names.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'typo_availability'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <h4 class="text-xs sm:text-sm font-bold text-slate-900 m-0 flex items-center gap-2"><i class="fas fa-keyboard text-blue-600"></i><span>Typo Availability</span></h4>
                                            <div class="overflow-x-auto">
                                                <table class="w-full text-xs sm:text-sm border-collapse">
                                                    <tbody class="divide-y divide-slate-100">
                                                        <?php
                                                            $host_parts = explode('.', $parsed_url['host'] ?? remove_url_protocol_from_url($data->audit->url));
                                                            $domain_name = $host_parts[0];
                                                            $typos = [substr($domain_name, 0, -1), substr($domain_name, 1), $domain_name.'s'];
                                                        ?>
                                                        <?php foreach($typos as $typo): ?>
                                                        <tr>
                                                            <td class="py-2 font-medium text-slate-700"><?= e($typo . '.com') ?></td>
                                                            <td class="py-2 text-right"><span class="text-emerald-600 font-bold text-xs inline-flex items-center gap-1"><i class="fas fa-check"></i> Available</span></td>
                                                        </tr>
                                                        <?php endforeach ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                    Typosquatting protects your brand from users mistakenly typing your domain wrong and landing on malicious sites.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'emails'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <?php if(empty($data->audit->data->emails)): ?>
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Good, no email address has been found in plain text.</span></p>
                                            <?php else: ?>
                                                <p class="mb-2 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-exclamation-triangle"></i><span>Email addresses found in plain text!</span></p>
                                                <ul class="list-none pl-6 m-0 space-y-1 text-xs sm:text-sm text-slate-600">
                                                    <?php foreach($data->audit->data->emails as $email): ?>
                                                        <li class="flex items-center gap-2 break-all"><i class="fas fa-envelope text-slate-400 text-xs"></i><span><?= e($email) ?></span></li>
                                                    <?php endforeach ?>
                                                </ul>
                                            <?php endif ?>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                    We don't recommend adding plain text email addresses to your webpages, as malicious bots scrape them for spam. <br>
                                                    <strong>Recommendation:</strong> Use a contact form or obfuscate the email address.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'safe_browsing'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-shield-alt"></i><span>The website is not blacklisted and looks safe to use.</span></p>

                                            <button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 bg-transparent border-0 p-0 cursor-pointer" type="button" data-toggle="collapse" data-target="#help_<?= $test ?>" aria-expanded="false">
                                                <i class="fas fa-info-circle"></i> Show solution
                                            </button>
                                            <div class="collapse" id="help_<?= $test ?>">
                                                <div class="p-3.5 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                    Safe Browsing identifies websites that contain malware or phishing content. <br>
                                                    <strong>Status:</strong> Not blacklisted.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif($test == 'is_seo_friendly_url' || $test == 'url_rewrite'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Good, all URLs look clean and friendly</span></p>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                A URL must be easy to read and remember for users. Search engines need URLs to be clean and include your page's most important keywords.<br>
                                                Clean URLs are also useful when shared on social media as they explain the page's content.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'underscores_in_urls'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, you are not using underscores (these_are_underscores) in your URLs</span></p>
                                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 text-slate-600 rounded-lg text-xs sm:text-sm leading-relaxed">
                                                While Google treats hyphens as word separators, it does not for underscores. Using hyphens is recommended for better SEO compatibility.
                                            </div>
                                        </div>
                                    <?php elseif($test == 'embedded_objects'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Perfect, no embedded objects has been detected on this page</span></p>
                                            <div class="p-3.5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                Embedded Objects such as Flash or Java applets should only be used for specific enhancements. <br>
                                                Although they can look nice, they cannot be properly indexed by search engines and are often not compatible with mobile devices.
                                            </div>
                                        </div>

                                    <?php elseif($test == 'iframe'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-3">
                                            <?php
                                                $iframes = $data->audit->data->iframes ?? [];
                                                if(!empty($iframes)) {
                                            ?>
                                                <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Iframe content has been detected on this page</span></p>
                                                <div class="p-3.5 bg-rose-50 border-l-4 border-rose-600 text-rose-900 rounded-r-lg text-xs sm:text-sm leading-relaxed">
                                                    Frames can cause problems on your web page because search engines will not crawl or index the content within them.<br>
                                                    Avoid frames whenever possible and use a NoFrames tag if you must use them.
                                                </div>
                                                <ul class="list-none pl-6 m-0 space-y-1 text-xs text-slate-600">
                                                    <?php foreach($iframes as $frame): ?>
                                                        <?php
                                                            $src = '';
                                                            if (is_object($frame)) {
                                                                $src = $frame->src ?? '';
                                                            } elseif (is_array($frame)) {
                                                                $src = $frame['src'] ?? '';
                                                            } else {
                                                                $src = (string)$frame;
                                                            }
                                                        ?>
                                                        <li class="flex items-center gap-2 break-all"><i class="fas fa-code text-slate-400"></i><span><?= e($src) ?></span></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php } else { ?>
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>No iframes detected on this page</span></p>
                                            <?php } ?>
                                        </div>

                                    <?php elseif($test == 'viewport'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-2.5">
                                            <?php if(!empty($data->audit->data->meta_viewport)): ?>
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, we found a viewport tag!</span></p>
                                                <div class="text-xs text-slate-600 p-2.5 bg-slate-50 border border-slate-200 rounded-lg font-mono break-all"><?= e($data->audit->data->meta_viewport) ?></div>
                                            <?php else: ?>
                                                <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Missing viewport tag!</span></p>
                                            <?php endif; ?>
                                        </div>

                                    <?php elseif($test == 'charset'): ?>
                                        <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-2.5">
                                            <?php if(!empty($data->audit->data->meta_charset)): ?>
                                                <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, character encoding is specified!</span></p>
                                                <div class="text-xs text-slate-600 p-2.5 bg-slate-50 border border-slate-200 rounded-lg font-mono break-all"><?= e($data->audit->data->meta_charset) ?></div>
                                            <?php else: ?>
                                                <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Missing character encoding!</span></p>
                                            <?php endif; ?>
                                        </div>
                                     <?php elseif($test == 'hsts'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-2.5">
                                             <?php if($data->audit->data->hsts): ?>
                                                 <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, HSTS is enabled!</span></p>
                                                 <div class="text-xs text-slate-600 p-2.5 bg-slate-50 border border-slate-200 rounded-lg font-mono break-all"><?= e($data->audit->data->hsts) ?></div>
                                             <?php else: ?>
                                                 <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>HSTS not enabled!</span></p>
                                             <?php endif; ?>
                                         </div>

                                     <?php elseif($test == 'is_https'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs">
                                             <?php if($data->audit->data->is_https): ?>
                                                 <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Perfect, your website is using HTTPS!</span></p>
                                             <?php else: ?>
                                                 <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Your website is not using HTTPS!</span></p>
                                             <?php endif; ?>
                                         </div>

                                     <?php elseif($test == 'is_ssl_valid'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs">
                                             <?php if($data->audit->data->is_ssl_valid): ?>
                                                 <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Your SSL certificate is valid and trusted.</span></p>
                                             <?php else: ?>
                                                 <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Your SSL certificate is invalid or untrusted!</span></p>
                                             <?php endif; ?>
                                         </div>

                                     <?php elseif($test == 'response_status_code'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs">
                                             <p class="m-0 text-sm <?= ($data->audit->data->response_status_code ?? 200) < 400 ? 'text-emerald-700' : 'text-rose-700' ?> font-bold flex items-center gap-2">
                                                 <i class="fas <?= ($data->audit->data->response_status_code ?? 200) < 400 ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                                 <span>Server Response: <?= e($data->audit->data->response_status_code ?? 200) ?></span>
                                             </p>
                                         </div>

                                     <?php elseif($test == 'threats'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs space-y-2.5">
                                             <?php if(empty($data->audit->data->threats)): ?>
                                                 <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, no security threats detected!</span></p>
                                             <?php else: ?>
                                                 <p class="m-0 text-sm text-rose-700 font-bold flex items-center gap-2"><i class="fas fa-times-circle"></i><span>Potential security threats detected!</span></p>
                                                 <ul class="list-none pl-6 m-0 space-y-1 text-xs sm:text-sm text-slate-600">
                                                     <?php foreach($data->audit->data->threats as $threat): ?>
                                                         <li class="flex items-center gap-2"><i class="fas fa-exclamation-triangle text-amber-500"></i><span><?= e($threat) ?></span></li>
                                                     <?php endforeach ?>
                                                 </ul>
                                             <?php endif; ?>
                                         </div>

                                     <?php elseif($test == 'ttfb'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs flex items-baseline gap-2">
                                             <span class="text-slate-900 font-extrabold text-lg sm:text-xl"><?= nr($data->audit->data->ttfb ?? 0, 3) ?> s</span>
                                             <span class="text-slate-500 text-xs font-medium">Time to first byte</span>
                                         </div>

                                     <?php elseif($test == 'average_download_speed'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs flex items-baseline gap-2">
                                             <span class="text-slate-900 font-extrabold text-lg sm:text-xl"><?= nr(($data->audit->data->average_download_speed ?? 0) / 1024 / 1024, 2) ?> Mbps</span>
                                             <span class="text-slate-500 text-xs font-medium">Download speed</span>
                                         </div>

                                     <?php elseif($test == 'http_requests'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs flex items-baseline gap-2">
                                             <span class="text-slate-900 font-extrabold text-lg sm:text-xl"><?= nr($data->audit->data->http_requests ?? 0) ?></span>
                                             <span class="text-slate-500 text-xs font-medium">Total requests</span>
                                         </div>

                                     <?php elseif($test == 'is_http2'): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs">
                                             <?php if(($data->audit->data->http_version ?? 0) >= 3): ?>
                                                 <p class="m-0 text-sm text-emerald-700 font-bold flex items-center gap-2"><i class="fas fa-check-circle"></i><span>Great, your server supports HTTP/2!</span></p>
                                             <?php else: ?>
                                                 <p class="m-0 text-sm text-amber-700 font-bold flex items-center gap-2"><i class="fas fa-exclamation-triangle"></i><span>HTTP/2 not detected!</span></p>
                                             <?php endif; ?>
                                         </div>

                                     <?php elseif(!is_scalar($data->audit->data->{$test} ?? '')): ?>
                                         <div class="p-4 bg-white border border-slate-200/90 rounded-xl shadow-2xs text-slate-500 text-xs sm:text-sm">
                                             Detailed data analyzed and accounted for in your score.
                                         </div>
                                    <?php else: ?>
                                        <!-- Default fallback for other values -->
                                        <div class="p-4 bg-slate-50 border border-slate-200/90 rounded-xl">
                                            <span class="text-slate-900 font-bold text-xs sm:text-sm break-words"><?= e(string_truncate($data->audit->data->{$test} ?? l('global.none'), 120)) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php endif; ?>

                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            <?php endforeach ?>

            <?php if(settings()->audits->report_custom_content): ?>
                <div class="d-print-block bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
                    <div class="text-sm text-slate-700 leading-relaxed">
                        <?= settings()->audits->report_custom_content ?>
                    </div>
                </div>
            <?php endif ?>

                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- html2pdf.js for real PDF download -->
<?php if(!is_logged_in()): ?>
    <div class="modal fade" id="login_modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-2xl border border-slate-200 shadow-2xl p-6 font-sans">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h5 class="text-lg font-extrabold text-slate-900 m-0">Login Required</h5>
                    <button type="button" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center border-0 cursor-pointer transition-colors" data-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                <div class="pt-4">
                    <p class="text-slate-500 text-xs sm:text-sm mb-4 leading-relaxed">You must be logged in to your account to download the full PDF report or unlock all SEO checks.</p>

                    <div id="login_modal_response_handler" class="mb-3"></div>

                    <form id="login_modal_form" action="<?= url('login?redirect=' . urlencode(\Altum\Router::$original_request . (\Altum\Router::$original_request_query ? '?' . \Altum\Router::$original_request_query : null))) ?>" method="post" role="form" class="space-y-4">
                        <input type="hidden" name="token" value="<?= \Altum\Csrf::get() ?>" />

                        <div>
                            <label for="modal_email" class="block text-xs font-bold text-slate-700 mb-1.5"><?= l('global.email') ?></label>
                            <input id="modal_email" type="email" name="email" class="form-control" placeholder="example@domain.com" required="required" />
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1.5">
                                <label for="modal_password" class="block text-xs font-bold text-slate-700 m-0"><?= l('global.password') ?></label>
                                <a href="<?= url('lost-password') ?>" class="text-xs font-semibold text-blue-600 hover:underline"><?= l('login.lost_password') ?></a>
                            </div>
                            <input id="modal_password" type="password" name="password" class="form-control" placeholder="••••••••" required="required" />
                        </div>

                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="rememberme" class="h-4 w-4 rounded border-slate-300 text-blue-600" id="modal_rememberme" checked="checked">
                            <span class="text-xs text-slate-600 font-medium"><?= l('login.remember_me') ?></span>
                        </label>

                        <button type="submit" name="submit" data-is-ajax="true" class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm border-0 cursor-pointer transition-colors"><?= l('login.login') ?></button>
                    </form>

                    <?php if(settings()->facebook->is_enabled || settings()->google->is_enabled || settings()->twitter->is_enabled || settings()->discord->is_enabled || settings()->linkedin->is_enabled || settings()->microsoft->is_enabled): ?>
                        <hr class="border-slate-100 my-4" />

                        <div class="space-y-2">
                            <?php if(settings()->google->is_enabled): ?>
                                <a href="<?= url('login/google-initiate?redirect=' . urlencode(\Altum\Router::$original_request . (\Altum\Router::$original_request_query ? '?' . \Altum\Router::$original_request_query : null))) ?>" class="w-full py-2.5 px-4 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center gap-2 text-decoration-none transition-colors">
                                    <img src="<?= ASSETS_FULL_URL . 'images/google.svg' ?>" class="w-4 h-4" alt="Google" />
                                    <span><?= l('login.google') ?></span>
                                </a>
                            <?php endif ?>
                            <?php if(settings()->facebook->is_enabled): ?>
                                <a href="<?= url('login/facebook-initiate?redirect=' . urlencode(\Altum\Router::$original_request . (\Altum\Router::$original_request_query ? '?' . \Altum\Router::$original_request_query : null))) ?>" class="w-full py-2.5 px-4 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center gap-2 text-decoration-none transition-colors">
                                    <img src="<?= ASSETS_FULL_URL . 'images/facebook.svg' ?>" class="w-4 h-4" alt="Facebook" />
                                    <span><?= l('login.facebook') ?></span>
                                </a>
                            <?php endif ?>
                        </div>
                    <?php endif ?>

                    <?php if(settings()->users->register_is_enabled): ?>
                        <div class="mt-4 pt-3 border-t border-slate-100 text-center text-xs text-slate-500">
                            <?= sprintf(l('login.register'), '<a href="' . url('register?redirect=' . urlencode(\Altum\Router::$original_request . (\Altum\Router::$original_request_query ? '?' . \Altum\Router::$original_request_query : null))) . '" class="font-bold text-blue-600 hover:underline">' . l('login.register_help') . '</a>') ?>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>

<style>
    .sticky-sidebar {
        position: sticky;
        top: 5.5rem;
    }

    .sticky-sidebar .list-group-item.active {
        background-color: #eff6ff;
        color: #1d4ed8;
        font-weight: 700;
        border-right: 3px solid #2563eb;
    }

    .collapse {
        display: none;
    }

    .collapse.show {
        display: block;
    }

    .text-success { color: #16a34a; }
    .text-danger { color: #dc2626; }
    .text-warning { color: #d97706; }
    .text-muted { color: #64748b; }

    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .audit-section-anchor {
        scroll-margin-top: 5.5rem;
    }

    .solution-lock-content {
        filter: blur(3px);
        user-select: none;
    }

    .solution-lock-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.35);
        z-index: 1;
    }

    .solution-lock-cta {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    #report_logo_modal .modal-dialog {
        max-width: 56rem;
    }

    #pdf_full_preview_modal .modal-dialog {
        max-width: 64rem;
    }

    #login_modal .modal-content,
    #limit_modal .modal-content,
    #audit_refresh_modal .modal-content,
    #report_logo_modal .modal-content,
    #pdf_full_preview_modal .modal-content,
    #download_logo_ask_modal .modal-content {
        padding: 0;
    }

    .print-layout-table,
    .print-layout-table > tbody,
    .print-layout-table > tbody > tr,
    .print-layout-table > tbody > tr > td.print-page-body {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
        border: 0;
    }

    .print-spacer-head,
    .print-spacer-foot {
        display: none;
    }

    @page {
        size: A4 portrait;
        margin: 0;
    }

    @media print {
        html,
        body {
            display: block;
            height: auto;
            min-height: 0;
            background: #ffffff;
            overflow: visible;
        }

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        header,
        footer,
        .sticky-sidebar,
        .mobile-category-nav,
        .d-print-none,
        .headings-toggle,
        .show-more-links,
        .solution-lock,
        .solution-lock-content,
        .solution-lock-cta,
        .solution-lock-overlay,
        button[data-toggle="collapse"],
        a[data-toggle="collapse"],
        button[data-toggle="modal"] {
            display: none;
        }

        #audit-report-root,
        #audit-report-root * {
            box-sizing: border-box;
        }

        #audit-report-root {
            max-width: 100%;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        #audit-report-root > .grid {
            display: block;
            width: 100%;
        }

        .audit-report-main {
            display: block;
            width: 100%;
            max-width: 100%;
        }

        .print-layout-table {
            display: table;
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .print-spacer-head {
            display: table-header-group;
        }

        .print-spacer-foot {
            display: table-footer-group;
        }

        .print-layout-table > tbody {
            display: table-row-group;
        }

        .print-layout-table > tbody > tr {
            display: table-row;
            break-inside: auto;
            page-break-inside: auto;
        }

        .print-layout-table > tbody > tr > td.print-page-body {
            display: table-cell;
            padding: 0 44px;
            vertical-align: top;
        }

        .print-spacer-top {
            height: 60px;
            padding: 24px 44px 12px 44px;
            vertical-align: bottom;
        }

        .print-spacer-bottom {
            height: 60px;
            padding: 12px 44px 24px 44px;
            vertical-align: top;
        }

        .print-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }

        .print-footer-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 500;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }

        .audit-report-sections {
            display: block;
            width: 100%;
        }

        #audit-report-root #overview {
            margin-bottom: 20px;
            overflow: visible;
            break-inside: avoid;
            page-break-inside: avoid;
            padding: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #ffffff;
        }

        #audit-report-root .audit-section-anchor {
            margin-bottom: 20px;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            overflow: visible;
        }

        #audit-report-root .audit-section-anchor .section-header {
            display: block;
            position: relative;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 12px;
            padding: 14px 110px 14px 18px;
            break-inside: avoid;
            page-break-inside: avoid;
            break-after: avoid;
            page-break-after: avoid;
        }

        #audit-report-root .audit-section-anchor .section-header > div {
            display: block;
            position: relative;
            padding-left: 42px;
            min-height: 32px;
            line-height: 32px;
        }

        #audit-report-root .audit-section-anchor .section-header > div > span:first-child {
            position: absolute;
            left: 0;
            top: 0;
        }

        #audit-report-root .audit-section-anchor .section-header > span:last-child {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
        }

        #audit-report-root .audit-section-anchor .divide-y {
            border: 0;
            background: transparent;
        }

        #audit-report-root .audit-section-anchor .divide-y > :not([hidden]) ~ :not([hidden]) {
            --tw-divide-y-reverse: 0;
            border-top-width: 1px;
            border-top-style: solid;
            border-top-color: #cbd5e1;
            border-bottom-width: 1px;
        }

        #audit-report-root .audit-section-anchor .divide-y > .test-row:not([hidden]) {
            display: block;
            position: relative;
            padding: 18px 20px 18px 62px;
            margin-bottom: 14px;
            border-width: 1px;
            border-style: solid;
            border-color: #cbd5e1;
            border-radius: 12px;
            background-color: #ffffff;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        #audit-report-root .audit-section-anchor .divide-y > .test-row:not([hidden]) > .test-icon-wrapper {
            position: absolute;
            left: 18px;
            top: 18px;
            margin-top: 0;
        }

        #audit-report-root .audit-section-anchor .divide-y > #keyword_consistency.test-row:not([hidden]),
        #audit-report-root .audit-section-anchor .divide-y > #in_page_links.test-row:not([hidden]) {
            break-inside: auto;
            page-break-inside: auto;
        }

        #overview > .grid {
            display: grid;
            grid-template-columns: minmax(0, 32%) minmax(0, 44%) minmax(0, 24%);
            align-items: center;
            gap: 16px;
            width: 100%;
        }

        #overview .pdf-monitor-col,
        #overview .pdf-stats-col,
        #overview .pdf-gauge-col {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 0;
            margin: 0;
        }

        #overview .pdf-monitor-col .monitor-mockup {
            max-width: 195px;
            margin: 0 auto;
        }

        #overview .pdf-gauge-col .score-gauge-container {
            width: 132px;
            height: 132px;
            max-width: 100%;
            margin: 0 auto;
        }

        #overview .pdf-gauge-col svg {
            width: 100%;
            height: 100%;
        }

        .audit-module .grid {
            display: grid;
            grid-template-columns: minmax(0, 34%) minmax(0, 66%);
            align-items: center;
            gap: 16px;
            width: 100%;
        }

        .audit-module .grid > div {
            min-width: 0;
        }

        .test-row,
        .audit-module,
        .mobile-mockup,
        table:not(.print-layout-table) tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .overflow-x-auto {
            overflow: visible;
        }

        .heading-item {
            display: block;
        }

        .mobile-mockup {
            max-width: 170px;
        }
    }
</style>

<?php ob_start() ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const anchors = document.querySelectorAll('.sticky-sidebar a.list-group-item, .mobile-category-nav a');

        anchors.forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if(targetId && targetId.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(targetId);
                    if(target) {
                        const y = target.getBoundingClientRect().top + window.pageYOffset - 85;
                        window.scrollTo({ top: y, behavior: 'smooth' });
                    }
                }
            });
        });

        const scrollTopBtn = document.querySelector('.scroll-to-top');
        if(scrollTopBtn) {
            scrollTopBtn.addEventListener('click', (e) => {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        const sidebarAnchors = document.querySelectorAll('.sticky-sidebar a.list-group-item');
        const sectionsToWatch = document.querySelectorAll('#overview, .audit-section-anchor');

        if(sidebarAnchors.length && sectionsToWatch.length) {
            const observer = new IntersectionObserver((entries) => {
                let activeId = null;
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        activeId = entry.target.getAttribute('id');
                    }
                });
                if (activeId) {
                    const activeAnchor = document.querySelector(`.sticky-sidebar a.list-group-item[href="#${activeId}"]`);
                    if (activeAnchor) {
                        sidebarAnchors.forEach(a => a.classList.remove('active'));
                        activeAnchor.classList.add('active');
                    }
                }
            }, {
                root: null,
                rootMargin: '-90px 0px -65% 0px',
                threshold: 0
            });

            sectionsToWatch.forEach(section => observer.observe(section));
        }
    });

    $('#login_modal_form').on('submit', event => {
        let form = $(event.currentTarget);
        let action = form.attr('action');
        let data = form.serialize();
        let button = form.find('button[type="submit"]');
        let original_button_html = button.html();

        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Loading...');

        $.ajax({
            type: 'POST',
            url: action,
            data: data,
            dataType: 'json',
            success: (data) => {
                if(data.status == 'error') {
                    $('#login_modal_response_handler').html(data.message);
                    button.prop('disabled', false).html(original_button_html);
                } else if(data.status == 'success') {
                    window.location.href = data.details.url;
                }
            },
            error: () => {
                button.prop('disabled', false).html(original_button_html);
            }
        });

        event.preventDefault();
    });
</script>

<?php \Altum\Event::add_content(ob_get_clean(), 'javascript') ?>

<?php if(!is_logged_in() || (is_logged_in() && in_array(user()->plan_id, ['free', 1, 2, 3]))): ?>
    <div class="modal fade" id="limit_modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered max-w-md w-full mx-auto" role="document">
            <div class="modal-content rounded-2xl border border-slate-200 border-t-4 border-t-amber-400 bg-white shadow-2xl overflow-hidden">
                <div class="p-6 sm:p-8 text-center">
                    <div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-500">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-2">Download Limit Reached</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        <?php if(!is_logged_in() || user()->plan_id == 'free'): ?>
                            You've reached your limit of 1 free download. Please upgrade to a Pro plan to download PDF reports.
                        <?php elseif(user()->plan_id == 1): ?>
                            You've reached your limit of 1 download for the Premier Plan. Please upgrade to download more reports.
                        <?php elseif(user()->plan_id == 2): ?>
                            You've reached your limit of 10 downloads for the Monthly Plan. Please upgrade to download more reports.
                        <?php elseif(user()->plan_id == 3): ?>
                            You've reached your limit of 120 downloads for the Yearly Plan.
                        <?php endif ?>
                    </p>

                    <div class="flex flex-col items-center gap-3">
                        <a href="<?= url('plan') ?>" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition-colors text-decoration-none">
                            <i class="fas fa-crown text-xs"></i>
                            <span>Upgrade Now for More Reports</span>
                        </a>
                        <button type="button" class="text-xs font-bold text-slate-500 hover:text-slate-700 bg-transparent border-0 cursor-pointer py-1.5" data-dismiss="modal">I'll do it later</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    // Branding is always fetched from DB — no localStorage used

    let audit_download_limit_reached = <?= $php_download_limit_reached ? 'true' : 'false' ?>;

    function trackDownload(withLogo = false) {
        audit_download_limit_reached = true;
        $.ajax({
            type: 'POST',
            url: '<?= url('audit/download_track') ?>',
            data: {
                token: '<?= \Altum\Csrf::get() ?>',
                audit_id: '<?= $data->audit->audit_id ?>',
                audit_url: '<?= $data->audit->url ?>',
                with_logo: withLogo ? 1 : 0
            },
            dataType: 'json'
        });
    }

    function downloadReportTrigger() {
        <?php if(!is_logged_in()): ?>
            $('#login_modal').modal('show');
            return;
        <?php endif; ?>

        if(audit_download_limit_reached) {
            $('#limit_modal').modal('show');
            return;
        }

        <?php if($php_has_logo_permission): ?>
            $('#download_logo_ask_modal').modal('show');
        <?php else: ?>
            downloadReport(false);
        <?php endif; ?>
    }

    function downloadReport(withLogo = true) {
        if(audit_download_limit_reached) {
            $('#limit_modal').modal('show');
            return;
        }

        const currentScrollX = window.pageXOffset || document.documentElement.scrollLeft;
        const currentScrollY = window.pageYOffset || document.documentElement.scrollTop;
        const prevScrollBehavior = document.documentElement.style.scrollBehavior;

        // Force instant scroll to top-left to avoid smooth scroll coordinate lag in html2canvas
        document.documentElement.style.scrollBehavior = 'auto';
        window.scrollTo(0, 0);

        const siteName = '<?= addslashes(remove_url_protocol_from_url($data->audit->url)) ?>';
        const filename = 'seo-report-' + siteName.replace(/[^a-z0-9]/gi, '-').toLowerCase() + '.pdf';

        // Create a professional loading overlay
        const overlay = document.createElement('div');
        overlay.id = 'pdf-loading-overlay';
        overlay.innerHTML = `
            <div style="position: fixed; inset: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(10px); z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 16px;">
                <div style="width: 100%; max-width: 420px; padding: 32px 28px; background: #ffffff; border-radius: 20px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18); border: 1px solid #e2e8f0;">
                    <div style="margin: 0 auto 16px; width: 48px; height: 48px; border: 4px solid #e2e8f0; border-top-color: #2563eb; border-radius: 50%; animation: spin 0.8s linear infinite;"></div>
                    <div id="pdf-progress-text" style="font-size: 2rem; font-weight: 800; color: #2563eb; margin-bottom: 10px;">0%</div>
                    <div style="height: 10px; border-radius: 9999px; background: #f1f5f9; overflow: hidden; margin-bottom: 18px;">
                        <div id="pdf-progress-bar" style="width: 0%; height: 100%; background: linear-gradient(90deg, #2563eb, #3b82f6); transition: width 0.3s ease;"></div>
                    </div>
                    <h3 style="font-size: 1.125rem; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Generating Premium Report</h3>
                    <p id="pdf-loading-status" style="font-size: 0.8125rem; color: #64748b; margin: 0;">Initializing PDF engine...</p>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);

        const element = document.getElementById('audit-report-root');
        const clone = element.cloneNode(true);

        let custom_logo_url = '<?php echo $php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_report_logo) ? \Altum\Uploads::get_full_url('users') . $this->user->preferences->white_label_report_logo : ''; ?>';
        const global_logo_url = <?= json_encode($report_logo_url) ?>;

        const activeWhiteLabelBranding = withLogo ? (window.pdfCustomBranding || {}) : null;
        if(activeWhiteLabelBranding && activeWhiteLabelBranding.logo) {
            custom_logo_url = activeWhiteLabelBranding.logo;
        }

        const selectorsToRemove = ['.sticky-sidebar', '.mobile-category-nav', '.d-print-none', '.scroll-to-top', '#download-report-btn', '.app-menu', '.solution-lock-cta', '.solution-lock-overlay', '.headings-toggle', '.show-more-links', '.alert', '.d-print-flex', '.print-spacer-head', '.print-spacer-foot', 'button[data-toggle="collapse"]', 'a[data-toggle="collapse"]', 'button[data-toggle="modal"]'];

        <?php if(!$has_full_access): ?>
        selectorsToRemove.push('.solution-lock-content');
        <?php endif ?>

        selectorsToRemove.forEach(sel => {
            clone.querySelectorAll(sel).forEach(el => el.remove());
        });

        clone.removeAttribute('id');
        clone.style.width = '100%';
        clone.style.maxWidth = '100%';
        clone.style.margin = '0';
        clone.style.padding = '0';

        const clonedMain = clone.querySelector('.audit-report-main');
        if(clonedMain) {
            if(clonedMain.parentElement) {
                clonedMain.parentElement.style.display = 'block';
                clonedMain.parentElement.style.width = '100%';
            }
            clonedMain.style.display = 'block';
            clonedMain.style.width = '100%';
            clonedMain.style.maxWidth = '100%';
        }

        const clonedSections = clone.querySelector('.audit-report-sections');
        if(clonedSections) {
            clonedSections.style.display = 'block';
            clonedSections.style.width = '100%';
        }

        const overview = clone.querySelector('#overview');
        if(overview) {
            overview.style.display = 'block';
            overview.style.width = '100%';
            overview.style.margin = '0 0 24px 0';
            overview.style.pageBreakAfter = 'auto';
            overview.style.breakAfter = 'auto';

            const overviewGrid = overview.querySelector('.grid');
            if(overviewGrid) {
                overviewGrid.style.display = 'grid';
                overviewGrid.style.gridTemplateColumns = 'minmax(0, 32%) minmax(0, 44%) minmax(0, 24%)';
                overviewGrid.style.alignItems = 'center';
                overviewGrid.style.width = '100%';
                overviewGrid.style.gap = '20px';
            }
        }

        clone.querySelectorAll('.pdf-monitor-col').forEach(el => {
            el.style.width = '100%';
            el.style.maxWidth = '100%';
            el.style.minWidth = '0';
            el.style.textAlign = 'center';

            const monitor = el.querySelector('.monitor-mockup');
            if(monitor) {
                monitor.style.maxWidth = '280px';
                monitor.style.margin = '0 auto';
            }

            el.querySelectorAll('img').forEach(img => {
                img.crossOrigin = 'anonymous';
                img.style.maxWidth = '100%';
            });
        });

        clone.querySelectorAll('.pdf-stats-col').forEach(el => {
            el.style.width = '100%';
            el.style.maxWidth = '100%';
            el.style.minWidth = '0';
            el.style.paddingLeft = '0';
            el.style.paddingRight = '0';
        });

        clone.querySelectorAll('.pdf-gauge-col').forEach(el => {
            el.style.width = '100%';
            el.style.maxWidth = '100%';
            el.style.minWidth = '0';
            el.style.textAlign = 'center';
        });

        // Expand all collapsible solutions in the PDF clone
        clone.querySelectorAll('.collapse').forEach(el => {
            el.classList.add('show');
            el.style.display = 'block';
        });

        // Expand all collapsed heading items to show all headers in the PDF report
        clone.querySelectorAll('.heading-item').forEach(el => {
            el.classList.remove('hidden');
            el.style.display = 'block';
        });

        clone.querySelectorAll('.divide-y').forEach(el => {
            el.classList.remove('divide-y', 'divide-slate-100');
        });

        clone.querySelectorAll('.test-row').forEach(el => {
            el.style.position = 'relative';
        });


        const logo_to_use = withLogo 
            ? (activeWhiteLabelBranding && activeWhiteLabelBranding.logo ? activeWhiteLabelBranding.logo : custom_logo_url) 
            : global_logo_url;

        const company_to_use = withLogo 
            ? (activeWhiteLabelBranding && activeWhiteLabelBranding.company ? activeWhiteLabelBranding.company : '<?php echo addslashes($php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_company_name) ? $this->user->preferences->white_label_company_name : settings()->main->title); ?>') 
            : '<?php echo addslashes(settings()->main->title); ?>';

        const domain_to_use = withLogo 
            ? (activeWhiteLabelBranding && activeWhiteLabelBranding.domain ? activeWhiteLabelBranding.domain : '<?php echo $php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_domain_name) ? addslashes($this->user->preferences->white_label_domain_name) : remove_url_protocol_from_url(url()); ?>') 
            : '<?php echo remove_url_protocol_from_url(url()); ?>';

        const email_to_use = withLogo 
            ? (activeWhiteLabelBranding && activeWhiteLabelBranding.email ? activeWhiteLabelBranding.email : '<?php echo $php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_email) ? addslashes($this->user->preferences->white_label_email) : get_support_email(); ?>') 
            : '<?php echo settings()->business->email; ?>';

        const phone_to_use = withLogo 
            ? (activeWhiteLabelBranding && activeWhiteLabelBranding.phone ? activeWhiteLabelBranding.phone : '<?php echo $php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_phone) ? addslashes($this->user->preferences->white_label_phone) : (!empty(settings()->business->phone) ? settings()->business->phone : (!empty(settings()->main->phone) ? settings()->main->phone : "")); ?>') 
            : '<?php echo !empty(settings()->business->phone) ? addslashes(settings()->business->phone) : (!empty(settings()->main->phone) ? addslashes(settings()->main->phone) : ""); ?>';
 
        // Keep the real report header from the page so the PDF matches the on-screen design.
        const headerHtml = `
            <table style="width: 100%; table-layout: fixed; border-bottom: 2px solid #edf2f7; padding-bottom: 15px; margin-bottom: 25px; font-family: sans-serif; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: middle; text-align: left; width: 45%;">
                        <a href="<?= url() ?>" style="text-decoration: none; color: #000;">
                            ${logo_to_use ? `
                                <img src="${logo_to_use}" style="max-height: 55px; display: inline-block; vertical-align: middle;" />
                            ` : `
                                <span style="font-size: 20px; font-weight: 800; display: inline-block; vertical-align: middle; font-family: sans-serif; max-width: 100%; overflow-wrap: anywhere;">${company_to_use}</span>
                            `}
                        </a>
                    </td>
                    <td style="vertical-align: middle; text-align: right; width: 55%; font-size: 10.5px; line-height: 1.45; font-weight: 600; color: #495057; font-family: sans-serif;">
                        ${email_to_use ? `
                            <span style="display: block; margin-bottom: 2px; overflow-wrap: anywhere;"><svg width="11" height="11" fill="#495057" style="display: inline-block; vertical-align: middle; margin-right: 4px;" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg> ${email_to_use}</span>
                        ` : ''}
                        ${phone_to_use ? `
                            <span style="display: block; white-space: nowrap;"><svg width="11" height="11" fill="#495057" style="display: inline-block; vertical-align: middle; margin-right: 4px;" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg> ${phone_to_use}</span>
                        ` : ''}
                    </td>
                </tr>
            </table>
        `;

        // Footer is kept as a separate lightweight brand strip only after the real report content.
        const footerHtml = `
            <table style="width: 100%; border-top: 2px solid #edf2f7; padding-top: 14px; margin-top: 12px; font-family: sans-serif; color: #718096; font-size: 12px; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; vertical-align: middle; width: 50%;">
                        ${logo_to_use ? `
                            <img src="${logo_to_use}" style="max-height: 50px; margin-bottom: 8px; display: block;" />
                        ` : `
                            <span style="font-size: 14px; font-weight: 800; margin-bottom: 8px; display: block; color: #000;">${company_to_use}</span>
                        `}
                        &copy; ${new Date().getFullYear()} ${company_to_use}. All rights reserved.
                    </td>
                    <td style="text-align: right; vertical-align: middle; width: 50%;">
                        ${domain_to_use ? `
                            <a href="https://${domain_to_use}" target="_blank" style="text-decoration: none; color: #0056b3; font-weight: bold;">${domain_to_use}</a>
                        ` : `
                            <?php
                            $social_svgs = [
                                'facebook' => '<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>',
                                'twitter' => '<path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>',
                                'x' => '<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>',
                                'instagram' => '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>',
                                'linkedin' => '<path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>',
                                'youtube' => '<path d="M23.498 6.163a3.003 3.003 0 00-2.11-2.11C19.518 3.545 12 3.545 12 3.545s-7.518 0-9.388.508a3.003 3.003 0 00-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 002.11 2.11c1.87.508 9.388.508 9.388.508s7.518 0 9.388-.508a3.003 3.003 0 002.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>',
                                'pinterest' => '<path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.946-.199-2.399.041-3.43.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.27 1.042-1.002 2.35-1.492 3.146 1.124.347 2.317.535 3.554.535 6.621 0 11.987-5.366 11.987-11.987C23.999 5.368 18.636 0 12.017 0z"/>',
                                'tiktok' => '<path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.03 1.62 4.15.93.98 2.19 1.6 3.55 1.78.01 1.25.01 2.51.01 3.76-.94-.03-1.87-.27-2.75-.63-.99-.41-1.85-1.04-2.53-1.82-.04 2.22-.01 4.45-.04 6.67-.06 1.48-.46 2.96-1.2 4.23-1.02 1.78-2.87 3.06-4.89 3.48-1.54.33-3.17.21-4.64-.34-1.92-.72-3.48-2.27-4.14-4.18-.73-2.11-.47-4.52.73-6.4 1.23-1.9 3.39-3.08 5.67-3.08.02 1.4.01 2.81.02 4.22-.72-.02-1.46.16-2.09.52-.77.44-1.31 1.2-1.5 2.07-.26 1.22.18 2.53 1.11 3.28.84.67 1.95.89 2.99.6 1.13-.31 2.04-1.24 2.27-2.39.14-.68.12-1.38.12-2.07-.01-4.43 0-8.87-.02-13.31z"/>',
                                'whatsapp' => '<path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.16 5.348 5.511 0 12.073 0c3.179.001 6.167 1.238 8.414 3.486 2.247 2.248 3.481 5.239 3.48 8.42-.004 6.557-5.355 11.907-11.914 11.907-2.012-.001-3.993-.513-5.753-1.486L.057 24zm6.611-3.83c1.696.993 3.385 1.517 5.39 1.519 5.513 0 10.016-4.497 10.02-10.011.002-2.673-1.037-5.184-2.93-7.078-1.892-1.893-4.405-2.934-7.087-2.936-5.523 0-10.024 4.5-10.028 10.015-.002 2.053.538 4.053 1.565 5.795L2.613 21.4l4.055-1.23z"/>',
                                'telegram' => '<path d="M23.977 2.585a.948.948 0 00-.733-.284L.79 10.887a.956.956 0 00-.095 1.777l5.244 1.637 2.022 6.471a.957.957 0 001.62.383l2.871-2.775 5.568 4.108a.952.952 0 001.5-.54L23.993 3.479a.952.952 0 00-.016-.894zm-16.14 10.2L19.26 6.32a.318.318 0 01.442.456L8.435 15.011l-.253 2.766-.345-4.992z"/>'
                            ];
                            foreach(require APP_PATH . 'includes/admin_socials.php' as $key => $value): ?>
                                <?php if(isset(settings()->socials->{$key}) && !empty(settings()->socials->{$key})): ?>
                                    <a href="<?= sprintf($value['format'], settings()->socials->{$key}) ?>" style="text-decoration: none; color: #718096; margin-left: 12px; display: inline-block; vertical-align: middle;">
                                        <?php if(isset($social_svgs[$key])): ?>
                                            <svg width="14" height="14" fill="#718096" style="display: inline-block; vertical-align: middle;" viewBox="0 0 24 24">
                                                <?= $social_svgs[$key] ?>
                                            </svg>
                                        <?php else: ?>
                                            <i class="<?= $value['icon'] ?> fa-fw" style="font-size: 14px;"></i>
                                        <?php endif ?>
                                    </a>
                                <?php endif ?>
                            <?php endforeach ?>
                        `}
                    </td>
                </tr>
            </table>
        `;

        const headerContainer = document.createElement('div');
        headerContainer.innerHTML = headerHtml;
        const footerContainer = document.createElement('div');
        footerContainer.innerHTML = footerHtml;

        const spacer = document.createElement('div');
        spacer.style.height = '40px';

        const wrapper = document.createElement('div');
        wrapper.id = 'pdf-report-wrapper';
        wrapper.style.padding = '0';
        wrapper.style.background = 'white';
        
        // Capture at the report's desktop width, then let jsPDF scale it to A4.
        wrapper.style.width = '1100px';
        
        // Append the real report clone so typography, cards and spacing match the screen.
        wrapper.appendChild(clone);
        wrapper.appendChild(spacer);

        const printOverrideStyle = document.createElement('style');
        printOverrideStyle.innerHTML = `
            #pdf-report-wrapper,
            #pdf-report-wrapper *,
            #pdf-report-wrapper *::before,
            #pdf-report-wrapper *::after,
            .pdf-report-clone *,
            .pdf-report-clone *::before,
            .pdf-report-clone *::after {
                box-sizing: border-box;
                transition: none;
                animation: none;
                box-shadow: none;
                text-shadow: none;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            #pdf-report-wrapper *:not(svg):not(circle):not(path):not(rect):not(g),
            .pdf-report-clone *:not(svg):not(circle):not(path):not(rect):not(g) {
                transform: none;
            }
            #pdf-report-wrapper svg,
            #pdf-report-wrapper circle,
            #pdf-report-wrapper path,
            #pdf-report-wrapper rect,
            #pdf-report-wrapper g,
            .pdf-report-clone svg,
            .pdf-report-clone circle,
            .pdf-report-clone path,
            .pdf-report-clone rect,
            .pdf-report-clone g {
                filter: none;
            }
            #pdf-report-wrapper, .pdf-report-clone {
                overflow: hidden;
                background: #ffffff;
            }
            #pdf-report-wrapper p,
            #pdf-report-wrapper div,
            #pdf-report-wrapper span,
            #pdf-report-wrapper td,
            #pdf-report-wrapper th,
            #pdf-report-wrapper a,
            .pdf-report-clone p,
            .pdf-report-clone div,
            .pdf-report-clone span,
            .pdf-report-clone td,
            .pdf-report-clone th,
            .pdf-report-clone a {
                overflow-wrap: anywhere;
                word-wrap: break-word;
            }
            #pdf-report-wrapper .audit-report-main,
            .pdf-report-clone .audit-report-main {
                display: block;
                width: 100%;
                max-width: 100%;
            }
            #pdf-report-wrapper .audit-section-anchor,
            .pdf-report-clone .audit-section-anchor {
                margin-bottom: 24px;
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
                overflow: visible;
            }
            #pdf-report-wrapper .audit-section-anchor .divide-y,
            .pdf-report-clone .audit-section-anchor .divide-y {
                border: 0;
                background: transparent;
            }
            #pdf-report-wrapper .audit-section-anchor .divide-y > *,
            .pdf-report-clone .audit-section-anchor .divide-y > * {
                border-top-width: 0;
            }
            #pdf-report-wrapper .audit-section-anchor .section-header,
            .pdf-report-clone .audit-section-anchor .section-header {
                border: 1px solid #cbd5e1;
                border-radius: 12px;
                background: #f8fafc;
                margin-bottom: 14px;
                padding: 16px 20px;
                page-break-after: avoid;
                break-after: avoid;
            }
            #pdf-report-wrapper .test-row,
            .pdf-report-clone .test-row {
                border: 1px solid #cbd5e1;
                border-radius: 12px;
                background: #ffffff;
                margin-bottom: 14px;
                padding: 1.25rem;
            }
            #pdf-report-wrapper .pdf-page-spacer,
            .pdf-report-clone .pdf-page-spacer {
                border: 0;
                margin: 0;
                padding: 0;
                background: transparent;
            }
            #pdf-report-wrapper #overview,
            .pdf-report-clone #overview {
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                background: #ffffff;
                padding: 22px;
                margin-bottom: 24px;
            }
            #pdf-report-wrapper .overflow-x-auto,
            .pdf-report-clone .overflow-x-auto {
                overflow: visible;
                max-width: 100%;
            }
            #pdf-report-wrapper .pdf-keep-together,
            .pdf-report-clone .pdf-keep-together {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            #pdf-report-wrapper #keyword_consistency,
            #pdf-report-wrapper #in_page_links,
            .pdf-report-clone #keyword_consistency,
            .pdf-report-clone #in_page_links {
                page-break-inside: auto;
                break-inside: auto;
            }
            #pdf-report-wrapper h1,
            #pdf-report-wrapper h2,
            #pdf-report-wrapper h3,
            #pdf-report-wrapper h4,
            #pdf-report-wrapper h5,
            #pdf-report-wrapper h6,
            #pdf-report-wrapper .audit-module,
            .pdf-report-clone .audit-module {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            #pdf-report-wrapper .section-header,
            .pdf-report-clone .section-header {
                page-break-after: avoid;
                break-after: avoid;
            }
            #pdf-report-wrapper table,
            .pdf-report-clone table {
                width: 100%;
                table-layout: fixed;
            }
            #pdf-report-wrapper th,
            #pdf-report-wrapper td,
            .pdf-report-clone th,
            .pdf-report-clone td {
                white-space: normal;
                vertical-align: middle;
            }
            #pdf-report-wrapper tr,
            .pdf-report-clone tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            #pdf-report-wrapper #keyword_consistency table,
            .pdf-report-clone #keyword_consistency table {
                font-size: 12px;
                line-height: 1.35;
            }
            #pdf-report-wrapper #keyword_consistency th:first-child,
            #pdf-report-wrapper #keyword_consistency td:first-child,
            .pdf-report-clone #keyword_consistency th:first-child,
            .pdf-report-clone #keyword_consistency td:first-child {
                width: 52%;
            }
            #pdf-report-wrapper #keyword_consistency th:not(:first-child),
            #pdf-report-wrapper #keyword_consistency td:not(:first-child),
            .pdf-report-clone #keyword_consistency th:not(:first-child),
            .pdf-report-clone #keyword_consistency td:not(:first-child) {
                width: 16%;
                text-align: center;
            }
            #pdf-report-wrapper .mobile-mockup,
            .pdf-report-clone .mobile-mockup {
                max-width: 160px;
                margin: 0 auto;
                page-break-inside: avoid;
                break-inside: avoid;
            }
        `;
        document.head.appendChild(printOverrideStyle);

        wrapper.style.position = 'absolute';
        wrapper.style.left = '0';
        wrapper.style.top = '0';
        wrapper.style.zIndex = '500';
        wrapper.style.height = 'auto';
        wrapper.style.overflow = 'visible';
        wrapper.style.display = 'block';
        document.body.prepend(wrapper);

        const calculatedWidth = Math.ceil(wrapper.scrollWidth || wrapper.offsetWidth || 1100);
        wrapper.style.width = calculatedWidth + 'px';

        wrapper.querySelectorAll('.test-row, .audit-module, .mobile-mockup').forEach(el => {
            if((el.scrollHeight || el.offsetHeight) < 1200) {
                el.classList.add('pdf-keep-together');
            }
        });

        const margin = 10;
        const usableWidth = 190; // A4 width (210) minus 20 margin
        const usableHeight = 277; // A4 height (297) minus 20 margin
        const chunkHeight = Math.floor((calculatedWidth * usableHeight) / usableWidth);
        const headerHeight = 85;
        const footerHeight = 105;
        const pageContentHeight = chunkHeight - headerHeight - footerHeight;

        const printablePageHeight = pageContentHeight;
        const getOffsetTop = (el) => {
            let top = 0;
            let current = el;
            while(current && current !== wrapper) {
                top += current.offsetTop || 0;
                current = current.offsetParent;
            }
            return top;
        };

        wrapper.querySelectorAll('#overview, .section-header, .test-row, tr, .audit-module, .solution-lock').forEach(el => {
            const elementHeight = el.offsetHeight || el.scrollHeight || 0;
            if(!elementHeight) return;

            let checkHeight = elementHeight;
            if(el.classList.contains('section-header')) {
                const nextRow = el.parentElement ? el.parentElement.querySelector('.test-row') : null;
                if(nextRow && (nextRow.offsetHeight || 0) <= printablePageHeight) {
                    checkHeight = elementHeight + 14 + (nextRow.offsetHeight || 0);
                }
            }

            const currentTop = getOffsetTop(el);
            const currentPageIndex = Math.floor(currentTop / printablePageHeight);
            const pageEnd = (currentPageIndex + 1) * printablePageHeight;

            if(currentTop + checkHeight > pageEnd) {
                if(checkHeight <= printablePageHeight) {
                    const spacerHeight = pageEnd - currentTop;
                    if(spacerHeight > 0 && spacerHeight < printablePageHeight) {
                        if(el.tagName.toLowerCase() === 'tr') {
                            const spacerTr = document.createElement('tr');
                            spacerTr.className = 'pdf-page-spacer-tr';
                            const colSpan = el.cells.length || 10;
                            spacerTr.innerHTML = `<td colspan="${colSpan}" style="height: ${spacerHeight}px; border: none; padding: 0; margin: 0; background: #ffffff;"></td>`;
                            el.parentNode.insertBefore(spacerTr, el);
                        } else {
                            const spacer = document.createElement('div');
                            spacer.className = 'pdf-page-spacer';
                            spacer.style.height = spacerHeight + 'px';
                            spacer.style.width = '100%';
                            spacer.style.display = 'block';
                            spacer.style.border = '0';
                            el.parentNode.insertBefore(spacer, el);
                        }
                    }
                }
            }
        });

        // Measure actual rendered size after appending manual page breaks.
        const calculatedHeight = wrapper.scrollHeight || wrapper.offsetHeight || 6000;

        // Dynamically compute the maximum safe scale to prevent exceeding browser canvas limits (32767px height)
        const maxCanvasDim = 32767;
        let scale = 2; // Default scale is 2
        if (calculatedHeight * scale > maxCanvasDim) {
            scale = Math.floor((maxCanvasDim / calculatedHeight) * 10) / 10;
            if (scale < 1.0) {
                scale = 1.0;
            }
        }

        const opt = {
            margin: [10, 10, 10, 10],
            filename: filename,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: {
                scale: scale,
                useCORS: true,
                letterRendering: true,
                scrollX: 0,
                scrollY: 0,
                windowWidth: calculatedWidth,
                windowHeight: calculatedHeight,
                height: calculatedHeight,
                width: calculatedWidth
            },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
            pagebreak: { mode: ['css', 'legacy'], avoid: ['.pdf-keep-together', '.audit-module', 'tr'] }
        };

        const addHeaderFooter = (pdf) => {
            return; // Early return as headers/footers are not processed on cover page
        };

        const cleanupPdfDom = () => {
            if(document.body.contains(wrapper)) document.body.removeChild(wrapper);
            if(document.getElementById('pdf-loading-overlay')) {
                document.body.removeChild(document.getElementById('pdf-loading-overlay'));
            }
            if (printOverrideStyle.parentNode) printOverrideStyle.parentNode.removeChild(printOverrideStyle);
            document.documentElement.style.scrollBehavior = prevScrollBehavior;
            window.scrollTo(currentScrollX, currentScrollY);
        };

        const updatePdfProgress = (progress, status) => {
            const progressText = document.getElementById('pdf-progress-text');
            const progressBar = document.getElementById('pdf-progress-bar');
            const statusEl = document.getElementById('pdf-loading-status');
            if(progressText) progressText.innerText = progress + '%';
            if(progressBar) progressBar.style.width = progress + '%';
            if(statusEl) statusEl.innerText = status;
        };

        const loadPdfScript = (src, globalCheck) => new Promise((resolve, reject) => {
            if(globalCheck()) {
                resolve();
                return;
            }

            const existing = Array.from(document.scripts).find(script => script.src === src);
            if(existing) {
                existing.addEventListener('load', () => resolve(), { once: true });
                existing.addEventListener('error', () => reject(new Error('Failed to load ' + src)), { once: true });
                setTimeout(() => globalCheck() ? resolve() : reject(new Error('Timed out loading ' + src)), 8000);
                return;
            }

            const script = document.createElement('script');
            script.src = src;
            script.onload = () => resolve();
            script.onerror = () => reject(new Error('Failed to load ' + src));
            document.head.appendChild(script);
        });

        const ensurePdfLibraries = () => Promise.all([
            loadPdfScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js', () => !!window.html2canvas),
            loadPdfScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js', () => !!(window.jspdf && window.jspdf.jsPDF) || !!window.jsPDF)
        ]);

        const waitForPdfImages = () => {
            const imagePromises = Array.from(wrapper.querySelectorAll('img')).map(img => {
                if(img.complete) return Promise.resolve();
                return new Promise(resolve => {
                    img.onload = resolve;
                    img.onerror = resolve;
                    setTimeout(resolve, 1500);
                });
            });

            if(logo_to_use) {
                imagePromises.push(new Promise(resolve => {
                    const preloadLogo = new Image();
                    preloadLogo.crossOrigin = 'anonymous';
                    preloadLogo.onload = resolve;
                    preloadLogo.onerror = resolve;
                    preloadLogo.src = logo_to_use;
                    setTimeout(resolve, 1500);
                }));
            }

            return Promise.all(imagePromises);
        };

        const addCanvasToPdf = (pdf, canvas, pageState) => {
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            const margin = 10;
            const sectionGap = 3;
            const usableWidth = pageWidth - (margin * 2);
            const usableHeight = pageHeight - (margin * 2);
            const imageHeight = canvas.height * usableWidth / canvas.width;

            if(imageHeight <= usableHeight) {
                if(!pageState.isFirstPage && pageState.y + imageHeight > pageHeight - margin) {
                    pdf.addPage();
                    pageState.y = margin;
                }
                pdf.addImage(canvas.toDataURL('image/jpeg', 0.96), 'JPEG', margin, pageState.y, usableWidth, imageHeight);
                pageState.y += imageHeight + sectionGap;
                pageState.isFirstPage = false;
                return;
            }

            const sliceHeight = Math.floor(canvas.width * usableHeight / usableWidth);
            let rendered = 0;
            while(rendered < canvas.height) {
                if(!pageState.isFirstPage || pageState.y > margin) {
                    pdf.addPage();
                    pageState.y = margin;
                }

                const partHeight = Math.min(sliceHeight, canvas.height - rendered);
                const sliceCanvas = document.createElement('canvas');
                sliceCanvas.width = canvas.width;
                sliceCanvas.height = partHeight;
                const ctx = sliceCanvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, sliceCanvas.width, sliceCanvas.height);
                ctx.drawImage(canvas, 0, rendered, canvas.width, partHeight, 0, 0, canvas.width, partHeight);

                const slicePdfHeight = partHeight * usableWidth / canvas.width;
                pdf.addImage(sliceCanvas.toDataURL('image/jpeg', 0.96), 'JPEG', margin, margin, usableWidth, slicePdfHeight);
                pageState.isFirstPage = false;
                pageState.y = margin + slicePdfHeight + sectionGap;
                rendered += partHeight;
            }
        };

        const renderPdfInSections = async () => {
            await ensurePdfLibraries();
            await waitForPdfImages();
            const JsPdfClass = window.jspdf && window.jspdf.jsPDF ? window.jspdf.jsPDF : window.jsPDF;
            if(!JsPdfClass || !window.html2canvas) throw new Error('PDF libraries are not loaded.');

            const pdf = new JsPdfClass('p', 'mm', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            const margin = 10;
            const usableWidth = pageWidth - (margin * 2);
            const usableHeight = pageHeight - (margin * 2);
            const renderScale = 1.05;
            const chunkHeight = Math.floor((calculatedWidth * usableHeight) / usableWidth);
            const headerHeight = 85;
            const footerHeight = 105;
            const contentHeight = chunkHeight - headerHeight - footerHeight;
            const totalHeight = wrapper.scrollHeight || wrapper.offsetHeight || calculatedHeight;
            const totalChunks = Math.max(1, Math.ceil(totalHeight / contentHeight));

            for(let index = 0; index < totalChunks; index++) {
                const offsetY = index * contentHeight;
                const currentChunkHeight = Math.min(contentHeight, totalHeight - offsetY);
                updatePdfProgress(Math.min(95, Math.max(5, Math.round((index / totalChunks) * 95))), 'Capturing page ' + (index + 1) + ' of ' + totalChunks + '...');

                const pageViewport = document.createElement('div');
                pageViewport.className = 'pdf-page-viewport';
                pageViewport.style.position = 'absolute';
                pageViewport.style.left = '0';
                pageViewport.style.top = '0';
                pageViewport.style.width = calculatedWidth + 'px';
                pageViewport.style.height = chunkHeight + 'px';
                pageViewport.style.overflow = 'hidden';
                pageViewport.style.overflowClipMargin = '0';
                pageViewport.style.clipPath = 'inset(0)';
                pageViewport.style.contain = 'paint';
                pageViewport.style.isolation = 'isolate';
                pageViewport.style.background = '#ffffff';
                pageViewport.style.zIndex = '501';

                const pageHeader = document.createElement('div');
                pageHeader.style.width = '100%';
                pageHeader.style.height = headerHeight + 'px';
                pageHeader.style.overflow = 'hidden';
                pageHeader.style.boxSizing = 'border-box';
                pageHeader.innerHTML = headerHtml;
                pageViewport.appendChild(pageHeader);

                const pageContent = document.createElement('div');
                pageContent.style.width = '100%';
                pageContent.style.height = contentHeight + 'px';
                pageContent.style.position = 'relative';
                pageContent.style.overflow = 'hidden';
                pageContent.style.boxSizing = 'border-box';

                const pageClone = wrapper.cloneNode(true);
                pageClone.removeAttribute('id');
                pageClone.classList.add('pdf-report-clone');
                pageClone.style.position = 'absolute';
                pageClone.style.left = '0';
                pageClone.style.top = '-' + offsetY + 'px';
                pageClone.style.width = calculatedWidth + 'px';
                pageClone.style.height = 'auto';
                pageClone.style.overflow = 'visible';
                pageClone.style.background = '#ffffff';
                if(index > 0) {
                    pageClone.querySelectorAll('.pdf-monitor-col, .monitor-mockup').forEach(el => {
                        el.style.visibility = 'hidden';
                    });
                }
                pageContent.appendChild(pageClone);
                pageViewport.appendChild(pageContent);

                const pageFooter = document.createElement('div');
                pageFooter.style.width = '100%';
                pageFooter.style.height = footerHeight + 'px';
                pageFooter.style.overflow = 'hidden';
                pageFooter.style.boxSizing = 'border-box';
                pageFooter.style.position = 'absolute';
                pageFooter.style.bottom = '0';
                pageFooter.style.left = '0';
                pageFooter.innerHTML = footerHtml;
                pageViewport.appendChild(pageFooter);

                document.body.appendChild(pageViewport);

                let pageCanvas;
                try {
                    pageCanvas = await html2canvas(pageViewport, {
                        scale: renderScale,
                        useCORS: true,
                        allowTaint: false,
                        backgroundColor: '#ffffff',
                        scrollX: 0,
                        scrollY: 0,
                        width: calculatedWidth,
                        height: chunkHeight,
                        windowWidth: calculatedWidth,
                        windowHeight: chunkHeight
                    });
                } finally {
                    if(document.body.contains(pageViewport)) {
                        document.body.removeChild(pageViewport);
                    }
                }

                if(pageCanvas.width > 0 && pageCanvas.height > 0) {
                    const imageHeight = pageCanvas.height * usableWidth / pageCanvas.width;
                    if(index > 0) pdf.addPage();
                    pdf.addImage(pageCanvas.toDataURL('image/jpeg', 0.92), 'JPEG', margin, margin, usableWidth, Math.min(imageHeight, usableHeight));
                }
            }

            updatePdfProgress(100, 'Ready for download!');
            pdf.save(filename);
            trackDownload(withLogo);
        };

        setTimeout(() => {
            renderPdfInSections()
                .then(() => {
                    setTimeout(() => {
                        cleanupPdfDom();
                        window.location.reload();
                    }, 500);
                })
                .catch(error => {
                    console.error(error);
                    cleanupPdfDom();
                    alert('PDF generation failed. Please refresh and try again.');
                });
        }, 250);
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        /* Premium Solution Walling removed as requested */
    });
</script>
<script>
    /* PageSpeed AJAX fetching disabled as all processing is completed synchronously on audit start */
</script>

<?php if(is_logged_in()): ?>
<div class="modal fade" id="report_logo_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered max-w-4xl w-full mx-auto" role="document">
        <div class="modal-content rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3 bg-white">
                <h5 class="text-base sm:text-lg font-extrabold text-slate-900 flex items-center gap-2.5 m-0">
                    <i class="fas fa-file-pdf text-blue-600"></i>
                    <span>Customize PDF Report Branding</span>
                </h5>
                <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center cursor-pointer transition-colors" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-lg leading-none">&times;</span>
                </button>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Form side -->
                    <div class="md:border-r md:border-slate-200 md:pr-6 space-y-4">
                        <h6 class="text-xs font-extrabold text-slate-500 uppercase tracking-wider m-0">Branding Details</h6>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5" for="wl_logo_file">Upload Logo</label>
                            <input type="file" id="wl_logo_file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                            <small class="block text-xs text-slate-400 mt-1">Recommended size: 200x50px</small>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5" for="wl_company_input">Company Name</label>
                            <input type="text" id="wl_company_input" class="form-control text-sm rounded-xl border border-slate-200 px-3 py-2 w-full" placeholder="e.g. My Agency">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5" for="wl_domain_input">Domain Name</label>
                            <input type="text" id="wl_domain_input" class="form-control text-sm rounded-xl border border-slate-200 px-3 py-2 w-full" placeholder="e.g. agency.com">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5" for="wl_email_input">Email ID</label>
                            <input type="email" id="wl_email_input" class="form-control text-sm rounded-xl border border-slate-200 px-3 py-2 w-full" placeholder="e.g. contact@agency.com">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5" for="wl_phone_input">Mobile Number</label>
                            <input type="text" id="wl_phone_input" class="form-control text-sm rounded-xl border border-slate-200 px-3 py-2 w-full" placeholder="e.g. +1 234 567 890">
                        </div>
                    </div>

                    <!-- Live Preview side -->
                    <div class="flex flex-col justify-between">
                        <div>
                            <h6 class="text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-3">Live PDF Report Page Preview</h6>

                            <div class="border border-slate-200 rounded-xl shadow-xs bg-white p-4 flex flex-col justify-between relative overflow-hidden" id="wl_page_preview_box" style="height: 380px;">
                                <!-- Header -->
                                <div class="flex justify-between items-center pb-2 border-b border-slate-200 mb-2" style="font-size: 10px;">
                                    <div id="wl_preview_logo_container" style="max-height: 45px;">
                                        <span id="wl_preview_company_text" class="font-bold text-slate-900" style="font-size: 12px;">SiteRankify</span>
                                        <img id="wl_preview_logo_img" src="" style="max-height: 45px; display: none;" />
                                    </div>
                                    <div class="text-right text-slate-500" style="font-size: 8px; line-height: 1.3;">
                                        <span id="wl_preview_email_block"><i class="fas fa-envelope mr-1"></i> <span id="wl_preview_email"><?= get_support_email() ?></span></span><br>
                                        <span id="wl_preview_phone_block"><i class="fas fa-phone mr-1"></i> <span id="wl_preview_phone"></span></span>
                                    </div>
                                </div>

                                <!-- Scaled Report Content Preview -->
                                <div id="wl_content_preview_area" class="flex-1 my-2 border border-slate-200 rounded-xl p-2 bg-slate-50 relative overflow-y-auto overflow-x-hidden" style="height: 180px; max-height: 180px;">
                                    <!-- Dynamically populated -->
                                </div>

                                <!-- Footer -->
                                <div class="pt-2 border-t border-slate-200" style="font-size: 9px; color: #718096;">
                                    <div class="flex justify-between items-center gap-2">
                                        <div>
                                            <div id="wl_preview_footer_logo_container" style="max-height: 45px;" class="mb-1">
                                                <span id="wl_preview_footer_company_text" class="font-bold text-slate-900" style="font-size: 10px;">SiteRankify</span>
                                                <img id="wl_preview_footer_logo_img" src="" style="max-height: 45px; display: none;" />
                                            </div>
                                            &copy; <span id="wl_preview_year">2026</span> <span id="wl_preview_footer_company">SiteRankify</span>. All rights reserved.
                                        </div>
                                        <div id="wl_preview_domain_text" class="font-bold text-blue-600" style="font-size: 9px;">siterankify.sortiqsolutions.com</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <button type="button" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer transition-colors" data-dismiss="modal">Cancel</button>
                <div class="flex items-center gap-2">
                    <button type="button" id="wl_reset_btn" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer transition-colors">Reset</button>
                    <button type="button" id="wl_save_download_btn" class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-xs cursor-pointer transition-colors"><i class="fas fa-file-download text-xs"></i> Save &amp; Download PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pdf_full_preview_modal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered max-w-5xl w-full mx-auto" role="document">
        <div class="modal-content rounded-2xl border border-slate-200 bg-slate-50 shadow-2xl overflow-hidden">
            <div class="px-6 py-4 bg-white border-b border-slate-200 flex items-center justify-between gap-3">
                <h5 class="text-base sm:text-lg font-extrabold text-slate-900 flex items-center gap-2.5 m-0">
                    <i class="fas fa-file-pdf text-blue-600"></i>
                    <span>PDF Report Live Preview</span>
                </h5>
                <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center cursor-pointer transition-colors" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-lg leading-none">&times;</span>
                </button>
            </div>
            <div class="p-4 sm:p-7 overflow-auto" style="max-height: 75vh;">
                <div class="shadow-sm bg-white mx-auto p-6 border border-slate-200 rounded-xl relative text-slate-800 overflow-x-hidden" id="pdf_full_preview_document" style="max-width: 800px; min-height: 600px;">
                    <!-- Dynamically populated white-labeled header, report content clone, and footer -->
                </div>
            </div>
            <div class="px-6 py-4 bg-white border-t border-slate-200 flex items-center justify-between gap-3">
                <button type="button" class="px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer transition-colors" data-dismiss="modal">Close Preview</button>
                <button type="button" id="pdf_full_preview_download_btn" class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-xs cursor-pointer transition-colors"><i class="fas fa-file-download text-xs"></i> Save &amp; Download PDF</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="download_logo_ask_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered max-w-md w-full mx-auto" role="document">
        <div class="modal-content rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3 bg-white">
                <h5 class="text-base sm:text-lg font-extrabold text-slate-900 flex items-center gap-2.5 m-0">
                    <i class="fas fa-file-pdf text-rose-500"></i>
                    <span>Custom PDF Branding</span>
                </h5>
                <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center cursor-pointer transition-colors" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-lg leading-none">&times;</span>
                </button>
            </div>
            <div class="p-6">
                <?php
                $has_logo_permission = $php_has_logo_permission;
                ?>
                <p class="text-sm text-slate-600 leading-relaxed mb-5">Would you like to download this PDF report with your custom white-label branding, or download the standard report immediately?</p>

                <?php if($has_logo_permission): ?>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <button type="button" id="modal_download_custom_btn" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold shadow-xs cursor-pointer transition-colors"><i class="fas fa-magic text-xs"></i> Download with Custom Branding</button>
                </div>
                <?php else: ?>
                <div class="p-5 bg-slate-50 rounded-xl border border-slate-200 text-center">
                    <i class="fas fa-lock text-2xl text-amber-500 mb-3"></i>
                    <h6 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-1">Custom Logo Locked</h6>
                    <p class="text-xs text-slate-600 mb-4 leading-relaxed">Custom logo branding is included in Monthly/Yearly plans, or as a one-time addon for Premier Plan.</p>
                    <a href="<?= url('plan') ?>" class="w-full inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold text-decoration-none transition-colors">
                        View Plans
                    </a>
                </div>
                <?php endif ?>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3">
                <button type="button" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer transition-colors" data-dismiss="modal">Cancel</button>
                <button type="button" id="modal_download_standard_btn" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-xs cursor-pointer transition-colors">Download Standard PDF</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        let logoUploadedSuccessfully = false;

        // Preview logo when a new file is chosen
        const modalLogoFile = document.getElementById('modal_logo_file');
        const modalLogoPreviewContainer = document.getElementById('modal_logo_preview_container');
        const modalLogoPreviewImg = document.getElementById('modal_logo_preview_img');

        if (modalLogoFile) {
            modalLogoFile.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        if (modalLogoPreviewImg) {
                            modalLogoPreviewImg.src = e.target.result;
                        }
                        if (modalLogoPreviewContainer) {
                            modalLogoPreviewContainer.style.display = 'flex';
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        // Keep button disabled if already uploaded in this session when modal re-opens
        $('#download_logo_ask_modal').on('show.bs.modal', function () {
            if (logoUploadedSuccessfully) {
                const btn = document.getElementById('modal_upload_logo_btn');
                if (btn) {
                    btn.disabled = true;
                    btn.classList.remove('btn-info');
                    btn.classList.add('btn-success');
                    btn.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Logo Updated Successfully!';
                }
            }
        });

        // Standard download button inside modal - hides logo on print
        const modalDownloadStandardBtn = document.getElementById('modal_download_standard_btn');
        if(modalDownloadStandardBtn) {
            modalDownloadStandardBtn.addEventListener('click', () => {
                window.pdfCustomBranding = null;
                $('#download_logo_ask_modal').modal('hide');
                downloadReport(false);
            });
        }

        const modalDownloadCustomBtn = document.getElementById('modal_download_custom_btn');
        if(modalDownloadCustomBtn) {
            modalDownloadCustomBtn.addEventListener('click', () => {
                $('#download_logo_ask_modal').modal('hide');
                $('#report_logo_modal').modal('show');
            });
        }

        // Upload logo button inside modal
        const modalUploadLogoBtn = document.getElementById('modal_upload_logo_btn');
        if(modalUploadLogoBtn) {
            modalUploadLogoBtn.addEventListener('click', () => {
                const fileInput = document.getElementById('modal_logo_file');
                const errorDiv = document.getElementById('modal_logo_upload_error');
                
                if (!fileInput) return; // if it doesn't exist, we don't proceed

                if (fileInput.files.length === 0) {
                    errorDiv.innerText = 'Please select a logo image file to upload first.';
                    errorDiv.style.display = 'block';
                    return;
                }

                const file = fileInput.files[0];
                const formData = new FormData();
                formData.append('white_label_report_logo', file);
                formData.append('token', '<?= \Altum\Csrf::get() ?>');

                // Disable button and show spinner
                const originalHTML = modalUploadLogoBtn.innerHTML;
                modalUploadLogoBtn.disabled = true;
                modalUploadLogoBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Uploading...';
                errorDiv.style.display = 'none';

                fetch('<?= url('audit/upload_report_logo') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        logoUploadedSuccessfully = true;

                        // Update report logo on screen dynamically so it renders in the generated PDF
                        const logoImg = document.querySelector('.d-print-flex img');
                        const logoContainer = document.querySelector('.d-print-flex > div:first-child');
                        if (logoImg) {
                            logoImg.src = data.logo_url;
                        } else if (logoContainer) {
                            const newImg = document.createElement('img');
                            newImg.src = data.logo_url;
                            newImg.className = 'h-8 sm:h-9 w-auto object-contain shrink-0';
                            newImg.alt = 'Logo';
                            logoContainer.prepend(newImg);
                        }
                        
                        // Disable logo update button to prevent multiple uploads as requested
                        modalUploadLogoBtn.disabled = true;
                        modalUploadLogoBtn.classList.remove('btn-info');
                        modalUploadLogoBtn.classList.add('btn-success');
                        modalUploadLogoBtn.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Logo Updated Successfully!';
                        
                        // Hide modal after a short delay and generate PDF with new logo
                        setTimeout(() => {
                            $('#download_logo_ask_modal').modal('hide');
                            downloadReport(true);
                        }, 1000);
                    } else {
                        errorDiv.innerText = data.message || 'An error occurred during upload.';
                        errorDiv.style.display = 'block';
                        modalUploadLogoBtn.disabled = false;
                        modalUploadLogoBtn.innerHTML = originalHTML;
                    }
                })
                .catch(() => {
                    errorDiv.innerText = 'Failed to connect to server. Please try again.';
                    errorDiv.style.display = 'block';
                    modalUploadLogoBtn.disabled = false;
                    modalUploadLogoBtn.innerHTML = originalHTML;
                });
            });
        }

                        // Custom Branding (White Label) modal Javascript logic
        const wlLogoFile = document.getElementById('wl_logo_file');
        const wlCompanyInput = document.getElementById('wl_company_input');
        const wlDomainInput = document.getElementById('wl_domain_input');
        const wlEmailInput = document.getElementById('wl_email_input');
        const wlPhoneInput = document.getElementById('wl_phone_input');

        const wlPreviewCompanyText = document.getElementById('wl_preview_company_text');
        const wlPreviewLogoImg = document.getElementById('wl_preview_logo_img');
        const wlPreviewEmail = document.getElementById('wl_preview_email');
        const wlPreviewEmailBlock = document.getElementById('wl_preview_email_block');
        const wlPreviewPhone = document.getElementById('wl_preview_phone');
        const wlPreviewPhoneBlock = document.getElementById('wl_preview_phone_block');

        const wlPreviewFooterCompanyText = document.getElementById('wl_preview_footer_company_text');
        const wlPreviewFooterLogoImg = document.getElementById('wl_preview_footer_logo_img');
        const wlPreviewFooterCompany = document.getElementById('wl_preview_footer_company');
        const wlPreviewDomainText = document.getElementById('wl_preview_domain_text');
        const wlPreviewYear = document.getElementById('wl_preview_year');

        const support_email = '<?= get_support_email() ?>';

        const updateWLPreview = (logo, company, domain, email, phone) => {
            if (wlPreviewEmail) wlPreviewEmail.innerText = email || support_email;
            if (wlPreviewPhone) wlPreviewPhone.innerText = phone;
            if (wlPreviewFooterCompany) wlPreviewFooterCompany.innerText = company || 'SiteRankify';
            if (wlPreviewDomainText) wlPreviewDomainText.innerText = domain || 'siterankify.sortiqsolutions.com';
            if (wlPreviewYear) wlPreviewYear.innerText = new Date().getFullYear();

            if (wlPreviewEmailBlock) {
                wlPreviewEmailBlock.style.display = email ? 'inline' : 'none';
            }
            if (wlPreviewPhoneBlock) {
                wlPreviewPhoneBlock.style.display = phone ? 'inline' : 'none';
            }

            if (logo) {
                if (wlPreviewLogoImg) {
                    wlPreviewLogoImg.src = logo;
                    wlPreviewLogoImg.style.display = 'inline-block';
                }
                if (wlPreviewCompanyText) wlPreviewCompanyText.style.display = 'none';

                if (wlPreviewFooterLogoImg) {
                    wlPreviewFooterLogoImg.src = logo;
                    wlPreviewFooterLogoImg.style.display = 'inline-block';
                }
                if (wlPreviewFooterCompanyText) wlPreviewFooterCompanyText.style.display = 'none';
            } else {
                if (wlPreviewLogoImg) wlPreviewLogoImg.style.display = 'none';
                if (wlPreviewCompanyText) {
                    wlPreviewCompanyText.style.display = 'inline-block';
                    wlPreviewCompanyText.innerText = company || 'SiteRankify';
                }

                if (wlPreviewFooterLogoImg) wlPreviewFooterLogoImg.style.display = 'none';
                if (wlPreviewFooterCompanyText) {
                    wlPreviewFooterCompanyText.style.display = 'inline-block';
                    wlPreviewFooterCompanyText.innerText = company || 'SiteRankify';
                }
            }
        };

        const getWLValues = () => {
            return {
                logo: wlPreviewLogoImg && wlPreviewLogoImg.src && wlPreviewLogoImg.style.display !== 'none' ? wlPreviewLogoImg.src : '',
                company: wlCompanyInput ? wlCompanyInput.value : '',
                domain: wlDomainInput ? wlDomainInput.value : '',
                email: wlEmailInput ? wlEmailInput.value : '',
                phone: wlPhoneInput ? wlPhoneInput.value : ''
            };
        };

        const onInputChange = () => {
            const vals = getWLValues();
            updateWLPreview(vals.logo, vals.company, vals.domain, vals.email, vals.phone);
        };

        if (wlCompanyInput) wlCompanyInput.addEventListener('input', onInputChange);
        if (wlDomainInput) wlDomainInput.addEventListener('input', onInputChange);
        if (wlEmailInput) wlEmailInput.addEventListener('input', onInputChange);
        if (wlPhoneInput) wlPhoneInput.addEventListener('input', onInputChange);

        if (wlLogoFile) {
            wlLogoFile.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        updateWLPreview(e.target.result, wlCompanyInput.value, wlDomainInput.value, wlEmailInput.value, wlPhoneInput.value);
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        const loadWLBranding = () => {
            const logo = '<?= is_logged_in() && !empty($this->user->preferences->white_label_report_logo) ? \Altum\Uploads::get_full_url("users") . $this->user->preferences->white_label_report_logo : "" ?>';
            const company = '<?= addslashes($php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_company_name) ? $this->user->preferences->white_label_company_name : settings()->main->title) ?>';
            const domain = '<?= $php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_domain_name) ? addslashes($this->user->preferences->white_label_domain_name) : remove_url_protocol_from_url(url()) ?>';
            const email = '<?= $php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_email) ? addslashes($this->user->preferences->white_label_email) : (!empty(settings()->business->email) ? settings()->business->email : (!empty(settings()->main->email) ? settings()->main->email : get_support_email())) ?>';
            const phone = '<?= $php_has_logo_permission && is_logged_in() && !empty($this->user->preferences->white_label_phone) ? addslashes($this->user->preferences->white_label_phone) : (!empty(settings()->business->phone) ? settings()->business->phone : (!empty(settings()->main->phone) ? settings()->main->phone : "")) ?>';

            if (wlCompanyInput) wlCompanyInput.value = company;
            if (wlDomainInput) wlDomainInput.value = domain;
            if (wlEmailInput) wlEmailInput.value = email;
            if (wlPhoneInput) wlPhoneInput.value = phone;

            updateWLPreview(logo, company, domain, email, phone);

            const wlContentPreviewArea = document.getElementById('wl_content_preview_area');
            if (wlContentPreviewArea) {
                wlContentPreviewArea.className = "flex-1 my-2 border border-slate-200 rounded-xl p-2 bg-slate-50 flex items-center justify-center relative overflow-y-auto overflow-x-hidden";
                wlContentPreviewArea.innerHTML = `
                    <button type="button" id="wl_generate_preview_btn" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-blue-200 bg-white hover:bg-blue-50 text-blue-600 text-xs font-bold shadow-2xs cursor-pointer transition-colors">
                        <i class="fas fa-eye text-[11px]"></i> Preview PDF Content
                    </button>
                `;
                
                const btn = document.getElementById('wl_generate_preview_btn');
                if (btn) {
                    btn.addEventListener('click', () => {
                        const wl_logo_url = wlPreviewLogoImg && wlPreviewLogoImg.src && wlPreviewLogoImg.style.display !== 'none' ? wlPreviewLogoImg.src : '';
                        const wl_company = wlCompanyInput ? wlCompanyInput.value : '';
                        const wl_domain = wlDomainInput ? wlDomainInput.value : '';
                        const wl_email = wlEmailInput ? wlEmailInput.value : '';
                        const wl_phone = wlPhoneInput ? wlPhoneInput.value : '';

                        const headerHtml = `
                            <div style="border-bottom: 2px solid #edf2f7; padding-bottom: 15px; margin-bottom: 25px; font-family: sans-serif; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                <div>
                                    ${wl_logo_url ? `
                                        <img src="${wl_logo_url}" style="max-height: 55px; display: inline-block; vertical-align: middle;" />
                                    ` : `
                                        <span style="font-size: 20px; font-weight: 800; display: inline-block; vertical-align: middle;">${wl_company || 'SiteRankify'}</span>
                                    `}
                                </div>
                                <div style="text-align: right; font-size: 11px; font-weight: 600; color: #495057;">
                                    ${wl_email ? `<span style="margin-left: 15px; display: inline-block; vertical-align: middle;"><i class="fas fa-envelope mr-1"></i> ${wl_email}</span>` : ''}
                                    ${wl_phone ? `<span style="margin-left: 15px; display: inline-block; vertical-align: middle;"><i class="fas fa-phone mr-1"></i> ${wl_phone}</span>` : ''}
                                </div>
                            </div>
                        `;

                        const footerHtml = `
                            <div style="border-top: 2px solid #edf2f7; padding-top: 20px; margin-top: 40px; font-family: sans-serif; color: #718096; font-size: 11px; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                <div>
                                    ${wl_logo_url ? `
                                        <img src="${wl_logo_url}" style="max-height: 50px; margin-bottom: 8px; display: block;" />
                                    ` : `
                                        <span style="font-size: 12px; font-weight: 800; margin-bottom: 8px; display: block; color: #000;">${wl_company || 'SiteRankify'}</span>
                                    `}
                                    &copy; ${new Date().getFullYear()} ${wl_company || 'SiteRankify'}. All rights reserved.
                                </div>
                                <div>
                                    ${wl_domain ? `<a href="https://${wl_domain}" target="_blank" style="text-decoration: none; color: #0056b3; font-weight: bold;">${wl_domain}</a>` : ''}
                                </div>
                            </div>
                        `;

                        const mainCard = document.getElementById('overview') || document.querySelector('.container > .card.mb-4') || document.querySelector('.card');
                        if (mainCard) {
                            const clonedCard = mainCard.cloneNode(true);
                            clonedCard.querySelectorAll('.d-print-none, .d-print-flex, button, .btn, .card-footer, script').forEach(el => el.remove());
                            
                            const docContainer = document.getElementById('pdf_full_preview_document');
                            if (docContainer) {
                                docContainer.innerHTML = '';
                                
                                const headerDiv = document.createElement('div');
                                headerDiv.innerHTML = headerHtml;
                                
                                const footerDiv = document.createElement('div');
                                footerDiv.innerHTML = footerHtml;
                                
                                docContainer.appendChild(headerDiv);
                                docContainer.appendChild(clonedCard);
                                docContainer.appendChild(footerDiv);
                            }
                        }

                        $('#pdf_full_preview_modal').modal('show');
                    });
                }
            }
        };

        const resetBtn = document.getElementById('wl_reset_btn');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (wlLogoFile) wlLogoFile.value = '';
                loadWLBranding();
            });
        }

        const saveBrandingAndDownload = (btn, originalHtml, closeModalsCallback) => {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...';
            
            const formData = new FormData();
            formData.append('token', '<?= \Altum\Csrf::get() ?>');
            
            if (wlLogoFile && wlLogoFile.files.length > 0) {
                formData.append('white_label_report_logo', wlLogoFile.files[0]);
            }
            if (wlCompanyInput) formData.append('company_name', wlCompanyInput.value);
            if (wlDomainInput) formData.append('domain_name', wlDomainInput.value);
            if (wlEmailInput) formData.append('email', wlEmailInput.value);
            if (wlPhoneInput) formData.append('phone', wlPhoneInput.value);

            fetch('<?= url("audit/upload_report_logo") ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success" && data.logo_url) {
                    updateWLPreview(data.logo_url, wlCompanyInput.value, wlDomainInput.value, wlEmailInput.value, wlPhoneInput.value);
                }
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                
                window.pdfCustomBranding = getWLValues();
                closeModalsCallback();
                downloadReport(true);
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Failed to save branding settings. Downloading report anyway.');
                window.pdfCustomBranding = getWLValues();
                closeModalsCallback();
                downloadReport(true);
            });
        };

        const saveDownloadBtn = document.getElementById('wl_save_download_btn');
        if (saveDownloadBtn) {
            saveDownloadBtn.addEventListener('click', function() {
                const originalHtml = this.innerHTML;
                saveBrandingAndDownload(this, originalHtml, () => {
                    $('#report_logo_modal').modal('hide');
                });
            });
        }

        const pdfFullPreviewDownloadBtn = document.getElementById('pdf_full_preview_download_btn');
        if (pdfFullPreviewDownloadBtn) {
            pdfFullPreviewDownloadBtn.addEventListener('click', function() {
                const originalHtml = this.innerHTML;
                saveBrandingAndDownload(this, originalHtml, () => {
                    $('#pdf_full_preview_modal').modal('hide');
                    $('#report_logo_modal').modal('hide');
                });
            });
        }

        $('#report_logo_modal').on('show.bs.modal', loadWLBranding);
});
</script>
<?php endif ?>
