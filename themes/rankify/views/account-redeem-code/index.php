<?php defined('ALTUMCODE') || die() ?>

<div class="max-w-4xl mx-auto space-y-6 font-sans">
    <?= \Altum\Alerts::output_alerts() ?>

    <?= $this->views['account_header_menu'] ?>

    <div class="flex items-center gap-2">
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight m-0"><?= l('account_redeem_code.header') ?></h1>
        <span data-toggle="tooltip" title="<?= l('account_redeem_code.subheader') ?>">
            <i class="fas fa-fw fa-info-circle text-slate-400 text-xs"></i>
        </span>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <form action="" method="post" role="form" class="space-y-4">
            <input type="hidden" name="token" value="<?= \Altum\Csrf::get() ?>" />

            <div class="space-y-1.5">
                <label for="plan_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><i class="fas fa-fw fa-sm fa-box-open text-slate-400 mr-1"></i> <?= l('account_redeem_code.plan_id') ?></label>
                <select id="plan_id" name="plan_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium" required="required">
                    <?php foreach($data->plans as $plan): ?>
                        <?php if($plan->status != 1) continue ?>
                        <option value="<?= $plan->plan_id ?>" <?= $data->values['plan_id'] == $plan->plan_id ? 'selected="selected"' : null ?>><?= $plan->translations->{\Altum\Language::$name}->name ?: $plan->name ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><i class="fas fa-fw fa-sm fa-tag text-slate-400 mr-1"></i> <?= l('account_redeem_code.code') ?></label>
                <input type="text" id="code" name="code" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium <?= \Altum\Alerts::has_field_errors('code') ? 'border-rose-400' : null ?>" value="<?= $data->values['code'] ?>" required="required" />
                <?= \Altum\Alerts::output_field_error('code') ?>
            </div>

            <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-medium">
                <?= l('account_redeem_code.info_message') ?>
            </div>

            <button type="submit" name="submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all cursor-pointer border-0">
                <?= l('global.submit') ?>
            </button>
        </form>
    </div>
</div>
