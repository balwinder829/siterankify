<?php defined('ALTUMCODE') || die() ?>

<!doctype html>
<html lang="<?= \Altum\Language::$active_languages[$data->language] ?>" dir="<?= l('direction', $data->language) ?>">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title><?= settings()->main->title ?></title>
    <style>
        body {
            background-color: #f8fafc;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            font-size: 15px;
            line-height: 1.6;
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
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 15px;
            vertical-align: top;
            color: #1e3a58;
        }

        img {
            border: none;
            -ms-interpolation-mode: bicubic;
            max-width: 100%;
        }

        .body {
            background-color: #f8fafc;
            width: 100%;
            direction: <?= l('direction', $data->language) ?>;
        }

        .container {
            display: block;
            margin: 0 auto !important;
            max-width: 600px;
            padding: 28px 16px;
            width: 100%;
            box-sizing: border-box;
        }

        .content {
            box-sizing: border-box;
            display: block;
            margin: 0 auto;
            max-width: 600px;
            width: 100%;
        }

        .header {
            padding: 0 0 20px 0;
            text-align: center;
        }

        .header a {
            text-decoration: none;
            display: inline-block;
        }

        .logo {
            height: 36px;
            max-height: 36px;
            width: auto;
            display: block;
            margin: 0 auto;
        }

        .brand-fallback {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0b2239;
            letter-spacing: -0.02em;
        }

        .main {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #1084cd;
            border-radius: <?= settings()->smtp->main_container_border_radius ?? '12' ?>px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(11, 34, 57, 0.05);
        }

        .wrapper {
            box-sizing: border-box;
            padding: 32px 30px;
        }

        .content-block {
            padding-bottom: 8px;
            padding-top: 8px;
        }

        h1, h2, h3, h4 {
            color: #0b2239;
            font-weight: 700;
            line-height: 1.3;
            margin: 0 0 14px 0;
            letter-spacing: -0.01em;
        }

        p, ul, ol {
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
            border-radius: 8px;
            text-align: center;
        }

        .btn a {
            background-color: #1084cd;
            border: solid 1px #1084cd;
            border-radius: 8px;
            box-sizing: border-box;
            color: #ffffff !important;
            cursor: pointer;
            display: inline-block;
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

        .footer {
            clear: both;
            margin-top: 20px;
            text-align: center;
            width: 100%;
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
<body>
<table role="presentation" border="0" cellpadding="0" cellspacing="0" class="body">
    <tr>
        <td class="container">
            <div class="content">

                <div class="header align-center">
                    <a href="<?= url() ?>">
                        <?php if(!empty(settings()->main->logo_email)): ?>
                            <img src="<?= \Altum\Uploads::get_full_url('logo_email') . settings()->main->logo_email ?>" class="logo" alt="<?= settings()->main->title ?>" />
                        <?php else: ?>
                            <img src="<?= ASSETS_FULL_URL . 'images/logo.png' ?>" class="logo" alt="<?= settings()->main->title ?>" />
                        <?php endif ?>
                    </a>
                </div>

                <!-- START CENTERED WHITE CONTAINER -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="main">
                    <tr>
                        <td class="wrapper"<?= ($data->capitalize ?? false) ? ' style="text-transform: uppercase;"' : '' ?>>
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <?= $data->content ?>
                                    </td>
                                </tr>
                            </table>

                            <?php if($data->is_broadcast && !$data->is_system_email): ?>
                                <hr />
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td class="note-box">
                                            <?= sprintf(l('global.emails.is_broadcast', $data->language), '<a href="' . url('account') . '">', '</a>') ?>
                                        </td>
                                    </tr>
                                </table>
                            <?php endif ?>

                            <?php if($data->anti_phishing_code): ?>
                                <hr />
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td class="note-box">
                                            <?= sprintf(l('global.emails.anti_phishing_code', $data->language), '<strong>' . $data->anti_phishing_code . '</strong>') ?>
                                        </td>
                                    </tr>
                                </table>
                            <?php endif ?>
                        </td>
                    </tr>
                </table>

                <!-- START FOOTER -->
                <div class="footer">
                    <p class="content-block powered-by mb0">
                        <?= sprintf(l('global.emails.copyright', $data->language), date('Y'), '<a href="' . url() . '">' . settings()->main->title . '</a>' . ' &bull; ' . rtrim(remove_url_protocol_from_url(SITE_URL), '/')) ?>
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
                    <div class="footer" style="margin-top: 6px;">
                        <p class="content-block" style="text-align: center; margin: 0;"><?= nl2br(settings()->smtp->company_details) ?></p>
                    </div>
                <?php endif ?>
                <!-- END COMPANY -->

            </div>
        </td>
    </tr>
</table>
</body>
</html>
