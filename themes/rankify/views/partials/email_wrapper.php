<?php defined('ALTUMCODE') || die() ?>

<!doctype html>
<html lang="<?= \Altum\Language::$active_languages[$data->language] ?>" dir="<?= l('direction', $data->language) ?>">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title><?= settings()->main->title ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Raleway:wght@500;600;700&display=swap" rel="stylesheet" />
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            font-size: 15px;
            line-height: 1.65;
            color: #1e3a58;
            margin: 0;
            padding: 0;
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%;
        }

        table {
            border-collapse: separate;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
            width: 100%;
        }

        table td {
            font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 15px;
            vertical-align: top;
            color: #1e3a58;
        }

        img {
            border: none;
            -ms-interpolation-mode: bicubic;
            max-width: 100%;
        }

        h1, h2, h3, h4 {
            font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #0b2239;
            font-weight: 700;
            line-height: 1.3;
            margin: 0 0 14px 0;
            letter-spacing: -0.02em;
        }

        p, ul, ol {
            font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 15px;
            line-height: 1.65;
            color: #1e3a58;
            margin: 0 0 14px 0;
        }

        ul, ol {
            padding-left: 20px;
        }

        a {
            color: #1084cd;
            text-decoration: underline;
            font-weight: 600;
        }

        code, pre, .otp-code {
            display: inline-block;
            background-color: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            color: #0b2239;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.14em;
            padding: 8px 14px;
            margin: 4px 0;
        }

        hr {
            border: 0;
            border-top: 1px solid #e2e8f0;
            margin: 22px 0;
        }

        .btn {
            box-sizing: border-box;
            width: 100%;
            margin: 18px 0;
        }

        .btn > tbody > tr > td {
            padding-bottom: 8px;
        }

        .btn table {
            width: auto;
        }

        .btn table td {
            background-color: #1084cd;
            border-radius: 10px;
            text-align: center;
        }

        .btn a {
            background-color: #1084cd;
            border: solid 1px #1084cd;
            border-radius: 10px;
            box-sizing: border-box;
            color: #ffffff !important;
            cursor: pointer;
            display: inline-block;
            font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 14px;
            font-weight: 700;
            margin: 0;
            padding: 12px 24px;
            text-decoration: none !important;
        }

        .btn-primary table td,
        .btn-primary a {
            background-color: #1084cd !important;
            border-color: #1084cd !important;
        }

        .note-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 12px;
            line-height: 1.5;
            color: #537596;
            text-align: center;
        }

        .note-box a {
            color: #1084cd;
            font-weight: 600;
        }

        .footer td,
        .footer p,
        .footer span,
        .footer a {
            color: #537596;
            font-size: 12px;
            line-height: 1.5;
            text-align: center;
        }

        .powered-by a {
            color: #0b2239;
            font-weight: 700;
            text-decoration: none;
        }

        .align-center { text-align: center; }
        .align-right { text-align: right; }
        .align-left { text-align: left; }
        .mt0 { margin-top: 0; }
        .mb0 { margin-bottom: 0; }
        .word-break-all { word-break: break-all; }

        @media only screen and (max-width: 620px) {
            .container {
                padding: 16px 10px !important;
            }
            .wrapper {
                padding: 22px 18px !important;
            }
        }
    </style>
</head>
<body style="background-color: #f8fafc; margin: 0; padding: 0; font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color: #1e3a58;">
<table role="presentation" border="0" cellpadding="0" cellspacing="0" class="body" style="background-color: #f8fafc; width: 100%; direction: <?= l('direction', $data->language) ?>;">
    <tr>
        <td class="container" align="center" style="padding: 28px 16px;">
            <div class="content" style="max-width: 600px; width: 100%; margin: 0 auto; text-align: left;">

                <div class="header align-center" style="padding: 0 0 20px 0; text-align: center;">
                    <a href="<?= url() ?>" style="text-decoration: none; display: inline-block;">
                        <?php if(!empty(settings()->main->logo_email)): ?>
                            <img src="<?= \Altum\Uploads::get_full_url('logo_email') . settings()->main->logo_email ?>" class="logo" alt="<?= settings()->main->title ?>" style="height: 36px; max-height: 36px; width: auto; display: block; margin: 0 auto;" />
                        <?php else: ?>
                            <img src="<?= ASSETS_FULL_URL . 'images/logo.png' ?>" class="logo" alt="<?= settings()->main->title ?>" style="height: 36px; max-height: 36px; width: auto; display: block; margin: 0 auto;" />
                        <?php endif ?>
                    </a>
                </div>

                <!-- START CENTERED WHITE CONTAINER -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="main" style="background-color: #ffffff; border: 1px solid #e2e8f0; border-top: 4px solid #1084cd; border-radius: <?= settings()->smtp->main_container_border_radius ?? '12' ?>px; width: 100%; overflow: hidden; box-shadow: 0 4px 16px rgba(11, 34, 57, 0.05);">
                    <tr>
                        <td class="wrapper" style="padding: 32px 30px; font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; font-size: 15px; line-height: 1.65; color: #1e3a58;<?= ($data->capitalize ?? false) ? ' text-transform: uppercase;' : '' ?>">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                                <tr>
                                    <td style="font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; font-size: 15px; line-height: 1.65; color: #1e3a58;">
                                        <?= $data->content ?>
                                    </td>
                                </tr>
                            </table>

                            <?php if($data->is_broadcast && !$data->is_system_email): ?>
                                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 22px 0;" />
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td class="note-box" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; font-size: 12px; line-height: 1.5; color: #537596; text-align: center;">
                                            <?= sprintf(l('global.emails.is_broadcast', $data->language), '<a href="' . url('account') . '" style="color: #1084cd; font-weight: 600;">', '</a>') ?>
                                        </td>
                                    </tr>
                                </table>
                            <?php endif ?>

                            <?php if($data->anti_phishing_code): ?>
                                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 22px 0;" />
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td class="note-box" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; font-size: 12px; line-height: 1.5; color: #537596; text-align: center;">
                                            <?= sprintf(l('global.emails.anti_phishing_code', $data->language), '<strong style="color: #0b2239;">' . $data->anti_phishing_code . '</strong>') ?>
                                        </td>
                                    </tr>
                                </table>
                            <?php endif ?>
                        </td>
                    </tr>
                </table>

                <!-- START FOOTER -->
                <div class="footer" style="margin-top: 20px; text-align: center; width: 100%;">
                    <p class="content-block powered-by mb0" style="color: #537596; font-size: 12px; line-height: 1.5; text-align: center; margin: 0;">
                        <?= sprintf(l('global.emails.copyright', $data->language), date('Y'), '<a href="' . url() . '" style="color: #0b2239; font-weight: 700; text-decoration: none;">' . settings()->main->title . '</a>' . ' &bull; ' . rtrim(remove_url_protocol_from_url(SITE_URL), '/')) ?>
                    </p>
                </div>
                <!-- END FOOTER -->

                <!-- SOCIALS -->
                <?php if(settings()->smtp->display_socials): ?>
                    <div class="content-block" style="text-align: center; padding-top: 10px;">
                        <?php foreach(require APP_PATH . 'includes/admin_socials.php' as $key => $value): ?>
                            <?php if(isset(settings()->socials->{$key}) && !empty(settings()->socials->{$key})): ?>
                                <a href="<?= sprintf($value['format'], settings()->socials->{$key}) ?>" style="padding: 0 6px; line-height: 28px; text-decoration: none !important; display: inline-block;" target="_blank" title="<?= $value['name'] ?>">
                                    <img src="<?= ASSETS_FULL_URL . 'images/email/' . $key . '.png' ?>" style="width: 18px; height: auto;" width="18" height="auto" alt="<?= $value['name'] ?>" />
                                </a>
                            <?php endif ?>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
                <!-- END SOCIALS -->

                <!-- COMPANY -->
                <?php if(settings()->smtp->company_details): ?>
                    <div class="footer" style="margin-top: 6px; text-align: center;">
                        <p class="content-block" style="color: #537596; font-size: 12px; line-height: 1.5; text-align: center; margin: 0;"><?= nl2br(settings()->smtp->company_details) ?></p>
                    </div>
                <?php endif ?>
                <!-- END COMPANY -->

            </div>
        </td>
    </tr>
</table>
</body>
</html>
