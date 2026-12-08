<?php defined('ALTUMCODE') || die() ?>

<div class="modal fade" id="audit_refresh_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered max-w-md w-full mx-auto" role="document">
        <div class="modal-content rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
            <div class="p-6 sm:p-7">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2.5 m-0">
                        <span class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-600 text-sm shrink-0">
                            <i class="fas fa-retweet"></i>
                        </span>
                        <span><?= l('audit_refresh_modal.header') ?></span>
                    </h5>
                    <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center cursor-pointer transition-colors" data-dismiss="modal" title="<?= l('global.close') ?>">
                        <span aria-hidden="true" class="text-lg leading-none">&times;</span>
                    </button>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed mb-6"><?= l('audit_refresh_modal.subheader') ?></p>

                <form name="audit_refresh_modal" method="post" action="<?= url('audit-refresh') ?>" role="form">
                    <input type="hidden" name="token" value="<?= \Altum\Csrf::get() ?>" required="required" />
                    <input type="hidden" name="audit_id" value="" />

                    <div>
                        <button type="submit" name="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition-colors cursor-pointer"><?= l('global.submit') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php ob_start() ?>
<script>
    'use strict';
    
/* On modal show load new data */
    $('#audit_refresh_modal').on('show.bs.modal', event => {
        let id = $(event.relatedTarget).data('audit-id');

        $(event.currentTarget).find('input[name="audit_id"]').val(id);
    });

    document.querySelector('form[name="audit_refresh_modal"]').addEventListener('submit', event => {
        pause_submit_button(event.currentTarget);
        $('#audit_refresh_modal').modal('hide');

        // Create a clean frosted loading overlay matching the home & dashboard audit flow
        const overlay = document.createElement('div');
        overlay.id = 'audit-loading-overlay';
        overlay.style.cssText = `
            position: fixed;
            inset: 0;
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
                <p class="text-xs text-slate-500 mb-6">Please wait while we perform a comprehensive SEO analysis of your site.</p>

                <div class="relative mb-4">
                    <div class="h-4 w-full bg-slate-100 rounded-full overflow-hidden border border-slate-200/80">
                        <div class="h-full bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full transition-all duration-300" data-progress-bar style="width: 0%;"></div>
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

        // Simulation logic
        let percentage = 0;
        const percentage_element = overlay.querySelector('[data-progress-percentage]');
        const progress_bar = overlay.querySelector('[data-progress-bar]');
        const status_text = overlay.querySelector('[data-status-text]');

        const statuses = [
            { p: 10, t: "Fetching page source..." },
            { p: 25, t: "Analyzing DOM structure..." },
            { p: 45, t: "Evaluating Meta tags & SEO content..." },
            { p: 65, t: "Checking accessibility & performance..." },
            { p: 85, t: "Performing Google PageSpeed handshake..." },
            { p: 95, t: "Finalizing comprehensive report..." }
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
            percentage_element.innerText = `${rounded}%`;
            progress_bar.style.width = `${rounded}%`;

            // Update status text
            const currentStatus = statuses.filter(s => rounded >= s.p).pop();
            if(currentStatus) status_text.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${currentStatus.t}`;
        }, 600);
    });
</script>
<?php \Altum\Event::add_content(ob_get_clean(), 'javascript') ?>
