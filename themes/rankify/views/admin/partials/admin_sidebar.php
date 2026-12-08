<?php defined('ALTUMCODE') || die() ?>

<section class="admin-sidebar">
    <div class="admin-sidebar-header">
        <a href="<?= url('admin/') ?>" class="admin-sidebar-brand-link text-decoration-none" data-logo>
            <?= include_view(THEME_PATH . 'views/partials/logo.php', ['size' => 'md']) ?>
        </a>
        <div class="admin-sidebar-header-actions">
            <span class="admin-badge-pill">Admin</span>
            <button type="button" id="admin_sidebar_close" class="admin-sidebar-close-btn d-lg-none" aria-label="<?= l('global.accessibility.toggle_navigation') ?>" onclick="document.body.classList.remove('admin-sidebar-opened'); document.getElementById('admin_overlay').style.display='none';">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <div class="admin-sidebar-links-wrapper">
        <ul class="admin-sidebar-links">
            <li class="<?= \Altum\Router::$controller == 'AdminIndex' ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/') ?>">
                    <i class="fas fa-fw fa-sm fa-fingerprint"></i>
                    <span><?= l('admin_index.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminUsers', 'AdminUserUpdate', 'AdminUserCreate', 'AdminUserView']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/users') ?>">
                    <i class="fas fa-fw fa-sm fa-users"></i>
                    <span><?= l('admin_users.menu') ?></span>
                </a>
            </li>

            <?php $is_credits_active = in_array(\Altum\Router::$controller, ['AdminCredits', 'AdminPlanCredits']); ?>
            <li class="admin-sidebar-has-submenu <?= $is_credits_active ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="#admin_sidebar_credits_container" data-toggle="collapse" role="button" aria-expanded="<?= $is_credits_active ? 'true' : 'false' ?>">
                    <i class="fas fa-fw fa-sm fa-coins"></i>
                    <span>Credits</span>
                    <i class="fas fa-fw fa-xs fa-chevron-down admin-sidebar-caret"></i>
                </a>
                <ul id="admin_sidebar_credits_container" class="admin-sidebar-submenu collapse <?= $is_credits_active ? 'show' : null ?>">
                    <li class="<?= \Altum\Router::$controller == 'AdminCredits' ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/credits') ?>">
                            <i class="fas fa-fw fa-sm fa-user"></i>
                            <span>User Credits</span>
                        </a>
                    </li>
                    <li class="<?= \Altum\Router::$controller == 'AdminPlanCredits' ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/plan-credits') ?>">
                            <i class="fas fa-fw fa-sm fa-box-open"></i>
                            <span>Plan Credits</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="<?= \Altum\Router::$controller == 'AdminSettings' ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/settings') ?>">
                    <i class="fas fa-fw fa-sm fa-wrench"></i>
                    <span><?= l('admin_settings.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminPlans', 'AdminPlanCreate', 'AdminPlanUpdate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/plans') ?>">
                    <i class="fas fa-fw fa-sm fa-box-open"></i>
                    <span><?= l('admin_plans.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminLanguages', 'AdminLanguageCreate', 'AdminLanguageUpdate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/languages') ?>">
                    <i class="fas fa-fw fa-sm fa-language"></i>
                    <span><?= l('admin_languages.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminBroadcasts', 'AdminBroadcastCreate', 'AdminBroadcastUpdate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/broadcasts') ?>">
                    <i class="fas fa-fw fa-sm fa-mail-bulk"></i>
                    <span><?= l('admin_broadcasts.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminInternalNotifications', 'AdminInternalNotificationCreate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/internal-notifications') ?>">
                    <i class="fas fa-fw fa-sm fa-bell"></i>
                    <span><?= l('admin_internal_notifications.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminContactSubmissions']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/contact-submissions') ?>">
                    <i class="fas fa-fw fa-sm fa-envelope-open-text"></i>
                    <span><?= l('admin_contact_submissions.menu') ?></span>
                </a>
            </li>

            <?php $is_tickets_active = in_array(\Altum\Router::$controller, ['AdminTickets', 'AdminTicket', 'AdminTicketsCategories', 'AdminTicketCategoryCreate', 'AdminTicketCategoryUpdate']); ?>
            <li class="admin-sidebar-has-submenu <?= $is_tickets_active ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="#admin_sidebar_tickets_container" data-toggle="collapse" role="button" aria-expanded="<?= $is_tickets_active ? 'true' : 'false' ?>">
                    <i class="fas fa-fw fa-sm fa-ticket-alt"></i>
                    <span><?= l('admin_tickets.menu') ?></span>
                    <i class="fas fa-fw fa-xs fa-chevron-down admin-sidebar-caret"></i>
                </a>
                <ul id="admin_sidebar_tickets_container" class="admin-sidebar-submenu collapse <?= $is_tickets_active ? 'show' : null ?>">
                    <li class="<?= in_array(\Altum\Router::$controller, ['AdminTickets', 'AdminTicket']) ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/tickets') ?>">
                            <i class="fas fa-fw fa-sm fa-list"></i>
                            <span><?= l('admin_tickets.menu') ?></span>
                        </a>
                    </li>
                    <li class="<?= in_array(\Altum\Router::$controller, ['AdminTicketsCategories', 'AdminTicketCategoryCreate', 'AdminTicketCategoryUpdate']) ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/tickets-categories') ?>">
                            <i class="fas fa-fw fa-sm fa-book"></i>
                            <span><?= l('admin_tickets_categories.menu') ?></span>
                        </a>
                    </li>
                </ul>
            </li>

            <?php if(\Altum\Plugin::is_active('push-notifications')): ?>
            <li class="<?= in_array(\Altum\Router::$controller, ['AdminPushSubscribers', 'AdminPushNotifications', 'AdminPushNotificationCreate', 'AdminPushNotificationUpdate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/push-notifications') ?>">
                    <i class="fas fa-fw fa-sm fa-bolt-lightning"></i>
                    <span><?= l('admin_push_notifications.menu') ?></span>
                </a>
            </li>
            <?php endif ?>

            <li class="<?= \Altum\Router::$controller == 'AdminPlugins' ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/plugins') ?>">
                    <i class="fas fa-fw fa-sm fa-puzzle-piece"></i>
                    <span><?= l('admin_plugins.menu') ?></span>
                </a>
            </li>

            <li class="<?= \Altum\Router::$controller == 'AdminStatistics' ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/statistics') ?>">
                    <i class="fas fa-fw fa-sm fa-chart-bar"></i>
                    <span><?= l('admin_statistics.menu') ?></span>
                </a>
            </li>

            <?php $is_resources_active = in_array(\Altum\Router::$controller, ['AdminPages', 'AdminPageCreate', 'AdminPageUpdate', 'AdminPagesCategories', 'AdminPagesCategoryCreate', 'AdminPagesCategoryUpdate']); ?>
            <li class="admin-sidebar-has-submenu <?= $is_resources_active ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="#admin_sidebar_resources_container" data-toggle="collapse" role="button" aria-expanded="<?= $is_resources_active ? 'true' : 'false' ?>">
                    <i class="fas fa-fw fa-sm fa-info-circle"></i>
                    <span><?= l('admin_resources.menu') ?></span>
                    <i class="fas fa-fw fa-xs fa-chevron-down admin-sidebar-caret"></i>
                </a>
                <ul id="admin_sidebar_resources_container" class="admin-sidebar-submenu collapse <?= $is_resources_active ? 'show' : null ?>">
                    <li class="<?= in_array(\Altum\Router::$controller, ['AdminPagesCategories', 'AdminPagesCategoryCreate', 'AdminPagesCategoryUpdate']) ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/pages-categories') ?>">
                            <i class="fas fa-fw fa-sm fa-book"></i>
                            <span><?= l('admin_pages_categories.menu') ?></span>
                        </a>
                    </li>
                    <li class="<?= in_array(\Altum\Router::$controller, ['AdminPages', 'AdminPageCreate', 'AdminPageUpdate']) ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/pages') ?>">
                            <i class="fas fa-fw fa-sm fa-copy"></i>
                            <span><?= l('admin_pages.menu') ?></span>
                        </a>
                    </li>
                </ul>
            </li>

            <?php $is_blog_active = in_array(\Altum\Router::$controller, ['AdminBlogPosts', 'AdminBlogPostCreate', 'AdminBlogPostUpdate', 'AdminBlogPostsCategories', 'AdminBlogPostsCategoryCreate', 'AdminBlogPostsCategoryUpdate']); ?>
            <li class="admin-sidebar-has-submenu <?= $is_blog_active ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="#admin_sidebar_blog_container" data-toggle="collapse" role="button" aria-expanded="<?= $is_blog_active ? 'true' : 'false' ?>">
                    <i class="fas fa-fw fa-sm fa-blog"></i>
                    <span><?= l('admin_blog.menu') ?></span>
                    <i class="fas fa-fw fa-xs fa-chevron-down admin-sidebar-caret"></i>
                </a>
                <ul id="admin_sidebar_blog_container" class="admin-sidebar-submenu collapse <?= $is_blog_active ? 'show' : null ?>">
                    <li class="<?= in_array(\Altum\Router::$controller, ['AdminBlogPostsCategories', 'AdminBlogPostsCategoryCreate', 'AdminBlogPostsCategoryUpdate']) ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/blog-posts-categories') ?>">
                            <i class="fas fa-fw fa-sm fa-map"></i>
                            <span><?= l('admin_blog_posts_categories.menu') ?></span>
                        </a>
                    </li>
                    <li class="<?= in_array(\Altum\Router::$controller, ['AdminBlogPosts', 'AdminBlogPostCreate', 'AdminBlogPostUpdate']) ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/blog-posts') ?>">
                            <i class="fas fa-fw fa-sm fa-paste"></i>
                            <span><?= l('admin_blog_posts.menu') ?></span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminTestimonials', 'AdminTestimonialCreate', 'AdminTestimonialUpdate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/testimonials') ?>">
                    <i class="fas fa-fw fa-sm fa-comments"></i>
                    <span><?= l('admin_testimonials.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminFaqs', 'AdminFaqCreate', 'AdminFaqUpdate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/faqs') ?>">
                    <i class="fas fa-fw fa-sm fa-question-circle"></i>
                    <span><?= l('admin_faqs.menu') ?></span>
                </a>
            </li>

            <li class="<?= \Altum\Router::$controller == 'AdminApiDocumentation' ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/api-documentation') ?>">
                    <i class="fas fa-fw fa-sm fa-code"></i>
                    <span><?= l('admin_api_documentation.menu') ?></span>
                </a>
            </li>

            <?php if(in_array(settings()->license->type, ['SPECIAL','Extended License', 'extended'])): ?>
                <li class="divider-wrapper" aria-hidden="true"><div class="divider"></div></li>

                <li class="<?= in_array(\Altum\Router::$controller, ['AdminCodes', 'AdminCodeCreate', 'AdminCodeUpdate']) ? 'active' : null ?>">
                    <a class="nav-link text-truncate" href="<?= url('admin/codes') ?>">
                        <i class="fas fa-fw fa-sm fa-tags"></i>
                        <span><?= l('admin_codes.menu') ?></span>
                    </a>
                </li>

                <li class="<?= in_array(\Altum\Router::$controller, ['AdminTaxes', 'AdminTaxCreate', 'AdminTaxUpdate']) ? 'active' : null ?>">
                    <a class="nav-link text-truncate" href="<?= url('admin/taxes') ?>">
                        <i class="fas fa-fw fa-sm fa-paperclip"></i>
                        <span><?= l('admin_taxes.menu') ?></span>
                    </a>
                </li>

                <li class="<?= in_array(\Altum\Router::$controller, ['AdminPayments', 'AdminPaymentCreate']) ? 'active' : null ?>">
                    <a class="nav-link text-truncate" href="<?= url('admin/payments') ?>">
                        <i class="fas fa-fw fa-sm fa-credit-card"></i>
                        <span><?= l('admin_payments.menu') ?></span>
                    </a>
                </li>

                <?php if(\Altum\Plugin::is_active('affiliate')): ?>
                    <li class="<?= \Altum\Router::$controller == 'AdminAffiliatesWithdrawals' ? 'active' : null ?>">
                        <a class="nav-link text-truncate" href="<?= url('admin/affiliates-withdrawals') ?>">
                            <i class="fas fa-fw fa-sm fa-wallet"></i>
                            <span><?= l('admin_affiliates_withdrawals.menu') ?></span>
                        </a>
                    </li>
                <?php endif ?>
            <?php endif ?>

            <li class="divider-wrapper" aria-hidden="true"><div class="divider"></div></li>

            <?php if(\Altum\Plugin::is_active('teams')): ?>
                <li class="<?= \Altum\Router::$controller == 'AdminTeams' ? 'active' : null ?>">
                    <a class="nav-link text-truncate" href="<?= url('admin/teams') ?>">
                        <i class="fas fa-fw fa-sm fa-user-shield"></i>
                        <span><?= l('admin_teams.menu') ?></span>
                    </a>
                </li>

                <li class="<?= \Altum\Router::$controller == 'AdminTeamMembers' ? 'active' : null ?>">
                    <a class="nav-link text-truncate" href="<?= url('admin/team-members') ?>">
                        <i class="fas fa-fw fa-sm fa-user-tag"></i>
                        <span><?= l('admin_team_members.menu') ?></span>
                    </a>
                </li>
            <?php endif ?>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminAudits']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/audits') ?>">
                    <i class="fas fa-fw fa-sm fa-bolt"></i>
                    <span><?= l('admin_audits.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminArchivedAudits']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/archived-audits') ?>">
                    <i class="fas fa-fw fa-sm fa-archive"></i>
                    <span><?= l('admin_archived_audits.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminWebsites']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/websites') ?>">
                    <i class="fas fa-fw fa-sm fa-pager"></i>
                    <span><?= l('admin_websites.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminDomains', 'AdminDomainCreate', 'AdminDomainUpdate']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/domains') ?>">
                    <i class="fas fa-fw fa-sm fa-globe"></i>
                    <span><?= l('admin_domains.menu') ?></span>
                </a>
            </li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminNotificationHandlers']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/notification-handlers') ?>">
                    <i class="fas fa-fw fa-sm fa-bell"></i>
                    <span><?= l('admin_notification_handlers.menu') ?></span>
                </a>
            </li>

            <li class="admin-sidebar-has-submenu">
                <a class="nav-link text-truncate" href="#admin_sidebar_seo_container" data-toggle="collapse" role="button" aria-expanded="false">
                    <i class="fas fa-fw fa-sm fa-search-plus"></i>
                    <span>SEO Tools</span>
                    <i class="fas fa-fw fa-xs fa-chevron-down admin-sidebar-caret"></i>
                </a>
                <ul id="admin_sidebar_seo_container" class="admin-sidebar-submenu collapse">
                    <li>
                        <a class="nav-link text-truncate" href="<?= url('admin/settings/main#robots_txt') ?>">
                            <i class="fas fa-fw fa-sm fa-robot"></i>
                            <span>robots.txt</span>
                        </a>
                    </li>
                    <li>
                        <a class="nav-link text-truncate" href="<?= url('admin/settings/main#sitemap_custom_urls') ?>">
                            <i class="fas fa-fw fa-sm fa-sitemap"></i>
                            <span>sitemap.xml</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="divider-wrapper" aria-hidden="true"><div class="divider"></div></li>

            <li class="<?= in_array(\Altum\Router::$controller, ['AdminUsersLogs']) ? 'active' : null ?>">
                <a class="nav-link text-truncate" href="<?= url('admin/users-logs') ?>">
                    <i class="fas fa-fw fa-sm fa-scroll"></i>
                    <span><?= l('admin_users_logs.menu') ?></span>
                </a>
            </li>

            <?php if(\Altum\Plugin::is_active('image-optimizer')): ?>
                <li class="<?= in_array(\Altum\Router::$controller, ['AdminImageOptimizer']) ? 'active' : null ?>">
                    <a class="nav-link text-truncate" href="<?= url('admin/image-optimizer') ?>">
                        <i class="fas fa-fw fa-sm fa-image"></i>
                        <span><?= l('admin_image_optimizer.menu') ?></span>
                    </a>
                </li>
            <?php endif ?>

            <?php if(\Altum\Plugin::is_active('dynamic-og-images')): ?>
                <li class="<?= in_array(\Altum\Router::$controller, ['AdminDynamicOgImages']) ? 'active' : null ?>">
                    <a class="nav-link text-truncate" href="<?= url('admin/dynamic-og-images') ?>">
                        <i class="fas fa-fw fa-sm fa-x-ray"></i>
                        <span><?= l('admin_dynamic_og_images.menu') ?></span>
                    </a>
                </li>
            <?php endif ?>
        </ul>

        <div class="admin-sidebar-footer-links">
            <ul class="admin-sidebar-links">
                <li class="dropdown">
                    <a class="nav-link text-truncate dropdown-toggle dropdown-toggle-simple" data-toggle="dropdown" href="#" aria-haspopup="true" aria-expanded="false">
                        <img src="<?= get_user_avatar($this->user->avatar, $this->user->email) ?>" class="admin-avatar" loading="lazy" alt="" />
                        <span class="text-truncate"><?= $this->user->name ?></span>
                        <i class="fas fa-fw fa-xs fa-chevron-up admin-sidebar-caret"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?= url('account') ?>"><i class="fas fa-fw fa-sm fa-user-cog mr-2"></i> <?= l('account.menu') ?></a>
                        <a class="dropdown-item" href="<?= url('account-preferences') ?>"><i class="fas fa-fw fa-sm fa-sliders-h mr-2"></i> <?= l('account_preferences.menu') ?></a>
                        <a class="dropdown-item" href="<?= url('account-plan') ?>"><i class="fas fa-fw fa-sm fa-box-open mr-2"></i> <?= l('account_plan.menu') ?></a>

                        <?php if(settings()->payment->is_enabled): ?>
                            <a class="dropdown-item" href="<?= url('account-payments') ?>"><i class="fas fa-fw fa-sm fa-credit-card mr-2"></i> <?= l('account_payments.menu') ?></a>
                            <?php if(\Altum\Plugin::is_active('affiliate')): ?>
                                <a class="dropdown-item" href="<?= url('referrals') ?>"><i class="fas fa-fw fa-sm fa-wallet mr-2"></i> <?= l('referrals.menu') ?></a>
                            <?php endif ?>
                        <?php endif ?>

                        <?php if(\Altum\Plugin::is_active('teams')): ?>
                            <a class="dropdown-item" href="<?= url('teams-system') ?>"><i class="fas fa-fw fa-sm fa-user-shield mr-2"></i> <?= l('teams_system.menu') ?></a>
                        <?php endif ?>

                        <?php if(settings()->sso->is_enabled && count((array) settings()->sso->websites)): ?>
                            <div class="dropdown-divider"></div>
                            <?php foreach(settings()->sso->websites as $website): ?>
                                <a class="dropdown-item" href="<?= url('sso/switch?to=' . $website->id . '&redirect=admin') ?>"><i class="<?= $website->icon ?> fa-fw fa-sm mr-2"></i> <?= sprintf(l('sso.menu'), $website->name) ?></a>
                            <?php endforeach ?>
                        <?php endif ?>

                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i class="fas fa-fw fa-sm fa-sign-out-alt mr-2"></i> <?= l('global.menu.logout') ?></a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>

<?php ob_start() ?>
<script>
    'use strict';

    document.querySelector('ul.admin-sidebar-links li.active') && document.querySelector('ul.admin-sidebar-links li.active').scrollIntoView({ behavior: 'smooth', block: 'center' });
</script>
<?php \Altum\Event::add_content(ob_get_clean(), 'javascript') ?>
