<?php defined('ALTUMCODE') || die() ?>

<header class="admin-topbar">
    <div class="admin-topbar-inner">
        <div class="admin-topbar-left">
            <button class="admin-topbar-toggler d-lg-none" type="button" id="admin_menu_toggler" aria-controls="main_navbar" aria-expanded="false" aria-label="<?= l('global.accessibility.toggle_navigation') ?>">
                <i class="fas fa-bars"></i>
            </button>

            <a href="<?= url('admin/') ?>" class="admin-topbar-logo d-lg-none text-decoration-none" data-logo>
                <?= include_view(THEME_PATH . 'views/partials/logo.php', ['size' => 'sm']) ?>
            </a>

            <nav class="admin-topbar-links d-none d-md-flex" aria-label="Quick navigation">
                <a href="<?= url() ?>" class="admin-topbar-link" target="_blank" rel="noopener">
                    <i class="fas fa-fw fa-sm fa-globe"></i>
                    <span><?= l('index.menu') ?></span>
                </a>
                <a href="<?= url('dashboard') ?>" class="admin-topbar-link">
                    <i class="fas fa-fw fa-sm fa-th-large"></i>
                    <span><?= l('dashboard.menu') ?></span>
                </a>
                <a href="<?= url('admin/settings') ?>" class="admin-topbar-link <?= \Altum\Router::$controller == 'AdminSettings' ? 'active' : '' ?>">
                    <i class="fas fa-fw fa-sm fa-wrench"></i>
                    <span><?= l('admin_settings.menu') ?></span>
                </a>
            </nav>
        </div>

        <div class="admin-topbar-right">
            <span class="admin-topbar-status d-none d-sm-inline-flex">
                <i class="fas fa-shield-alt"></i>
                <span>Admin Panel</span>
            </span>

            <?php if(is_logged_in()): ?>
                <div class="dropdown" id="admin_topbar_profile_dropdown">
                    <button type="button" class="admin-topbar-profile-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php if($this->user->avatar): ?>
                            <img src="<?= \Altum\Uploads::get_full_url('avatars') . $this->user->avatar ?>" class="admin-topbar-avatar" alt="" />
                        <?php else: ?>
                            <span class="admin-topbar-avatar-fallback"><?= strtoupper(mb_substr($this->user->name, 0, 1)) ?></span>
                        <?php endif ?>
                        <span class="admin-topbar-username d-none d-sm-inline text-truncate"><?= $this->user->name ?></span>
                        <i class="fas fa-chevron-down admin-topbar-chevron"></i>
                    </button>

                    <div class="dropdown-menu dropdown-menu-right admin-topbar-dropdown">
                        <div class="admin-topbar-dropdown-header">
                            <div class="admin-topbar-dropdown-name text-truncate"><?= $this->user->name ?></div>
                            <div class="admin-topbar-dropdown-email text-truncate"><?= $this->user->email ?></div>
                        </div>
                        <a class="dropdown-item" href="<?= url('account') ?>">
                            <i class="fas fa-fw fa-sm fa-user-cog mr-2"></i> <?= l('account.menu') ?>
                        </a>
                        <a class="dropdown-item" href="<?= url('account-plan') ?>">
                            <i class="fas fa-fw fa-sm fa-box-open mr-2"></i> <?= l('account_plan.menu') ?>
                        </a>
                        <a class="dropdown-item" href="<?= url('dashboard') ?>">
                            <i class="fas fa-fw fa-sm fa-th-large mr-2"></i> <?= l('dashboard.menu') ?>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="<?= url('logout') ?>">
                            <i class="fas fa-fw fa-sm fa-sign-out-alt mr-2"></i> <?= l('global.menu.logout') ?>
                        </a>
                    </div>
                </div>
            <?php endif ?>
        </div>
    </div>
</header>
