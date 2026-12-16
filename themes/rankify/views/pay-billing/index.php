<?php defined('ALTUMCODE') || die() ?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 font-sans space-y-6">
    <div class="flex justify-start d-print-none">
        <a href="<?= url() ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 text-slate-700 hover:text-slate-900 hover:bg-slate-50 text-xs font-bold shadow-xs transition-all text-decoration-none">
            <i class="fas fa-times text-xs"></i>
            <span>Close / Back to Home</span>
        </a>
    </div>

    <?= \Altum\Alerts::output_alerts() ?>

    <?php if(settings()->main->breadcrumbs_is_enabled): ?>
        <nav aria-label="breadcrumb">
            <ol class="flex flex-wrap items-center gap-2 text-xs text-slate-500 p-0 m-0 list-none">
                <li><a href="<?= url() ?>" class="hover:text-blue-600 text-decoration-none font-medium"><?= l('index.breadcrumb') ?></a></li>
                <li><i class="fas fa-angle-right text-[10px] text-slate-400"></i></li>
                <li><a href="<?= url('plan') ?>" class="hover:text-blue-600 text-decoration-none font-medium"><?= l('plan.breadcrumb') ?></a></li>
                <li><i class="fas fa-angle-right text-[10px] text-slate-400"></i></li>
                <li class="text-slate-900 font-bold" aria-current="page"><?= l('pay_billing.breadcrumb') ?></li>
            </ol>
        </nav>
    <?php endif ?>

    <div class="flex items-center gap-2">
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight m-0"><?= l('pay_billing.header') ?></h1>
        <span data-toggle="tooltip" title="<?= l('pay_billing.subheader') ?>">
            <i class="fas fa-fw fa-info-circle text-slate-400 text-xs"></i>
        </span>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <form action="" method="post" role="form" class="space-y-5">
            <input type="hidden" name="token" value="<?= \Altum\Csrf::get() ?>" />

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-12 space-y-1.5">
                    <label for="billing_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('account.billing.type') ?></label>
                    <select id="billing_type" name="billing_type" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium">
                        <option value="personal" <?= $this->user->billing->type == 'personal' ? 'selected="selected"' : null ?>><?= l('account.billing.type_personal') ?></option>
                        <option value="business" <?= $this->user->billing->type == 'business' ? 'selected="selected"' : null ?>><?= l('account.billing.type_business') ?></option>
                    </select>
                </div>

                <div class="sm:col-span-12 space-y-1.5">
                    <label for="billing_name" id="billing_name_label" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('account.billing.name') ?></label>
                    <input id="billing_name" type="text" name="billing_name" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium <?= \Altum\Alerts::has_field_errors('billing_name') ? 'border-rose-400' : null ?>" value="<?= $this->user->billing->name ?>" required="required" />
                    <?= \Altum\Alerts::output_field_error('billing_name') ?>
                </div>

                <div class="sm:col-span-12 space-y-1.5">
                    <label for="billing_address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('account.billing.address') ?></label>
                    <input id="billing_address" type="text" name="billing_address" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium <?= \Altum\Alerts::has_field_errors('billing_address') ? 'border-rose-400' : null ?>" value="<?= $this->user->billing->address ?>" required="required" />
                    <?= \Altum\Alerts::output_field_error('billing_address') ?>
                </div>

                <div class="sm:col-span-5 space-y-1.5">
                    <label for="billing_city" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('global.city') ?></label>
                    <input id="billing_city" type="text" name="billing_city" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium <?= \Altum\Alerts::has_field_errors('billing_city') ? 'border-rose-400' : null ?>" value="<?= $this->user->billing->city ?>" required="required" />
                    <?= \Altum\Alerts::output_field_error('billing_city') ?>
                </div>

                <div class="sm:col-span-4 space-y-1.5">
                    <label for="billing_county" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('account.billing.county') ?></label>
                    <input id="billing_county" type="text" name="billing_county" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium <?= \Altum\Alerts::has_field_errors('billing_county') ? 'border-rose-400' : null ?>" value="<?= $this->user->billing->county ?>" required="required" />
                    <?= \Altum\Alerts::output_field_error('billing_county') ?>
                </div>

                <div class="sm:col-span-3 space-y-1.5">
                    <label for="billing_zip" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('account.billing.zip') ?></label>
                    <input id="billing_zip" type="text" name="billing_zip" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium <?= \Altum\Alerts::has_field_errors('billing_zip') ? 'border-rose-400' : null ?>" value="<?= $this->user->billing->zip ?>" required="required" />
                    <?= \Altum\Alerts::output_field_error('billing_zip') ?>
                </div>

                <div class="sm:col-span-12 space-y-1.5">
                    <label for="billing_country" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('global.country') ?></label>
                    <select id="billing_country" name="billing_country" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium <?= \Altum\Alerts::has_field_errors('billing_country') ? 'border-rose-400' : null ?>">
                        <?php foreach(get_countries_array() as $key => $value): ?>
                            <option value="<?= $key ?>" <?= $this->user->billing->country == $key ? 'selected="selected"' : null ?>><?= $value ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= \Altum\Alerts::output_field_error('billing_country') ?>
                </div>

                <div class="sm:col-span-12 space-y-1.5">
                    <label for="billing_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= l('account.billing.phone') ?></label>
                    <input id="billing_phone" type="text" name="billing_phone" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium" value="<?= $this->user->billing->phone ?>" />
                </div>

                <div class="sm:col-span-12 space-y-1.5" id="billing_tax_id_container">
                    <label for="billing_tax_id" id="billing_tax_id_label" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?= !empty(settings()->business->tax_type) ? settings()->business->tax_type : l('account.billing.tax_id') ?></label>
                    <input id="billing_tax_id" type="text" name="billing_tax_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all font-medium" value="<?= $this->user->billing->tax_id ?>" />
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" name="submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition-all cursor-pointer border-0 inline-flex items-center justify-center gap-2">
                    <span><?= sprintf(l('pay_billing.submit'), $data->plan->translations->{\Altum\Language::$name}->name ?? $data->plan->name) ?></span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<?php ob_start() ?>
<script>
    'use strict';
    
    /* Billing type handler */
    let billing_type = () => {
        let type = document.querySelector('select[name="billing_type"]').value;
        let nameLabel = document.querySelector('#billing_name_label');
        let taxLabel = document.querySelector('#billing_tax_id_label');

        if(type == 'personal') {
            document.querySelector('#billing_tax_id_container').style.display = 'none';
            if (nameLabel) nameLabel.innerText = '<?= l('account.billing.name') ?>';
        } else {
            document.querySelector('#billing_tax_id_container').style.display = '';
            if (nameLabel) nameLabel.innerText = 'Company Name';
            if (taxLabel) taxLabel.innerText = 'GST';
        }
    };

    billing_type();

    document.querySelector('select[name="billing_type"]').addEventListener('change', billing_type);

    <?php if(!empty($this->user->payment_subscription_id)): ?>
    document.querySelectorAll('[name^="billing_"]').forEach(element => {
        element.setAttribute('disabled', 'disabled');
    });
    <?php endif ?>

</script>
<?php \Altum\Event::add_content(ob_get_clean(), 'javascript') ?>
