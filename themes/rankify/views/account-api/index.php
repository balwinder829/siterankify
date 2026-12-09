<?php defined('ALTUMCODE') || die() ?>

<div class="max-w-4xl mx-auto space-y-6 font-sans">
    <?= \Altum\Alerts::output_alerts() ?>

    <?= $this->views['account_header_menu'] ?>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-2">
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight m-0"><?= l('account_api.header') ?></h1>
            <span data-toggle="tooltip" title="<?= l('account_api.subheader') ?>">
                <i class="fas fa-fw fa-info-circle text-slate-400 text-xs"></i>
            </span>
        </div>

        <div class="w-full sm:w-auto flex justify-end d-print-none">
            <a href="<?= url('api-documentation') ?>" class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all inline-flex items-center justify-center gap-2 text-decoration-none">
                <i class="fas fa-fw fa-book text-xs"></i>
                <span><?= l('api_documentation.menu') ?></span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <div>

            <form action="" method="post" role="form" class="space-y-4">
                <input type="hidden" name="token" value="<?= \Altum\Csrf::get() ?>" />

                <div <?= $this->user->plan_settings->api_is_enabled ? null : get_plan_feature_disabled_info() ?>>
                    <div class="space-y-1.5 <?= $this->user->plan_settings->api_is_enabled ? null : 'opacity-60 pointer-events-none' ?>">
                        <label for="api_key" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><i class="fas fa-fw fa-sm fa-code text-slate-400 mr-1"></i> <?= l('account_api.api_key') ?></label>
                        <div class="flex rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                            <?php
                            //ALTUMCODE:DEMO if(DEMO) if($this->user->user_id == 1) $this->user->api_key = 'hidden on demo';
                            ?>

                            <input type="text" id="api_key" name="api_key" value="<?= $this->user->api_key ?>" class="w-full px-3.5 py-2.5 bg-slate-50 text-slate-900 text-sm font-mono focus:outline-none border-0" onclick="this.select();" readonly="readonly" />
                            <button
                                    id="url_copy"
                                    type="button"
                                    class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border-l border-slate-200 transition-colors cursor-pointer shrink-0"
                                    data-toggle="tooltip"
                                    title="<?= l('global.clipboard_copy') ?>"
                                    aria-label="<?= l('global.clipboard_copy') ?>"
                                    data-copy="<?= l('global.clipboard_copy') ?>"
                                    data-copied="<?= l('global.clipboard_copied') ?>"
                                    data-clipboard-text="<?= $this->user->api_key ?>"
                            >
                                <i class="fas fa-fw fa-sm fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" name="submit" class="w-full py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 font-bold text-xs transition-all cursor-pointer" <?= $this->user->plan_settings->api_is_enabled ? null : get_plan_feature_disabled_info() ?>><?= l('account_api.button') ?></button>
            </form>

        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <a href="<?= url('api-documentation/user') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
            <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-fw fa-user"></i>
            </span>
            <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('api_documentation.user') ?></span>
        </a>

        <a href="<?= url('api-documentation/websites') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
            <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-fw fa-pager"></i>
            </span>
            <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('websites.title') ?></span>
        </a>

        <a href="<?= url('api-documentation/audits') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
            <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-fw fa-bolt"></i>
            </span>
            <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('audits.title') ?></span>
        </a>

        <a href="<?= url('api-documentation/archived-audits') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
            <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-fw fa-archive"></i>
            </span>
            <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('archived_audits.title') ?></span>
        </a>

        <a href="<?= url('api-documentation/notification-handlers') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
            <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-fw fa-bell"></i>
            </span>
            <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('api_documentation.notification_handlers') ?></span>
        </a>

        <?php if(settings()->audits->domains_is_enabled): ?>
            <a href="<?= url('api-documentation/domains') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
                <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-fw fa-globe"></i>
                </span>
                <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('domains.title') ?></span>
            </a>
        <?php endif ?>

        <?php if(\Altum\Plugin::is_active('teams')): ?>
            <a href="<?= url('api-documentation/teams') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
                <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-fw fa-user-cog"></i>
                </span>
                <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('teams.title') ?></span>
            </a>

            <a href="<?= url('api-documentation/team-members') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
                <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-fw fa-users-cog"></i>
                </span>
                <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('api_documentation.team_members') ?></span>
            </a>

            <a href="<?= url('api-documentation/teams-member') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
                <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-fw fa-user-tag"></i>
                </span>
                <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('api_documentation.teams_member') ?></span>
            </a>
        <?php endif ?>

        <?php if(settings()->payment->is_enabled): ?>
            <a href="<?= url('api-documentation/payments') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
                <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-fw fa-credit-card"></i>
                </span>
                <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('account_payments.title') ?></span>
            </a>
        <?php endif ?>

        <a href="<?= url('api-documentation/users-logs') ?>" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex items-center gap-3.5 text-decoration-none">
            <span class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-fw fa-scroll"></i>
            </span>
            <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors"><?= l('account_logs.title') ?></span>
        </a>
    </div>
        </div>
    </div>
</div>

<?php include_view(THEME_PATH . 'views/partials/clipboard_js.php') ?>
