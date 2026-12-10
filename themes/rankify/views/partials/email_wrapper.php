<?php defined('ALTUMCODE') || die() ?>
<?php
$email_logo_url = !empty(settings()->main->logo_email)
    ? \Altum\Uploads::get_full_url('logo_email') . settings()->main->logo_email
    : ASSETS_FULL_URL . 'images/logo.png?v=' . PRODUCT_CODE;

$formatted_content = $data->content;
$is_otp_email = false;
$otp_digits_html = '';

if(preg_match('/<strong>\s*([0-9]{4,8})\s*<\/strong>/i', $formatted_content, $otp_matches)) {
    $is_otp_email = true;
    $otp_code = $otp_matches[1];
    $digits = str_split($otp_code);

    $otp_cells = '';
    foreach($digits as $digit) {
        $otp_cells .= '<td align="center" valign="middle" style="padding: 0 5px;">'
            . '<div style="width: 44px; height: 48px; line-height: 48px; border: 1.5px solid #1084cd; border-radius: 10px; background-color: #ffffff; color: #0b2239; font-family: \'Montserrat\', \'Raleway\', -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, monospace; font-size: 22px; font-weight: 700; text-align: center; box-shadow: 0 2px 6px rgba(16, 132, 205, 0.08);">'
            . htmlspecialchars($digit)
            . '</div>'
            . '</td>';
    }

    $otp_digits_html = '<table role="presentation" border="0" cellpadding="0" cellspacing="0" style="width: auto !important; margin: 22px 0;"><tr>' . $otp_cells . '</tr></table>';

    $formatted_content = str_replace(
        $otp_matches[0],
        '<strong style="color: #0b2239; font-weight: 700;">' . $otp_code . '</strong>',
        $formatted_content
    );
    $formatted_content = '<div style="margin-bottom: 6px;">' . $formatted_content . '</div>' . $otp_digits_html;
}

/* Detect email purpose for appropriate hero eyebrow & heading */
if($is_otp_email) {
    $hero_eyebrow = 'THANKS FOR SIGNING UP!';
    $hero_heading = 'Verify Your E-Mail Address';
} elseif(stripos($formatted_content, 'reset-password') !== false || stripos($formatted_content, 'lost-password') !== false || stripos($formatted_content, 'password') !== false) {
    $hero_eyebrow = 'ACCOUNT SECURITY';
    $hero_heading = 'Reset Your Password';
} elseif(stripos($formatted_content, 'activate-user') !== false) {
    $hero_eyebrow = 'WELCOME TO ' . strtoupper(settings()->main->title);
    $hero_heading = 'Activate Your Account';
} elseif(stripos($formatted_content, 'ticket') !== false) {
    $hero_eyebrow = 'SUPPORT DESK';
    $hero_heading = 'Support Ticket Update';
} else {
    $hero_eyebrow = strtoupper(settings()->main->title) . ' NOTIFICATION';
    $hero_heading = !empty($data->title) ? $data->title : settings()->main->title;
}
?>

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
            background-color: <?= settings()->smtp->button_background_color ?? '#1084cd' ?>;
            border-radius: <?= settings()->smtp->button_border_radius ?? '8' ?>px;
            text-align: center;
        }

        .btn a {
            background-color: <?= settings()->smtp->button_background_color ?? '#1084cd' ?>;
            border: solid 1px <?= settings()->smtp->button_background_color ?? '#1084cd' ?>;
            border-radius: <?= settings()->smtp->button_border_radius ?? '8' ?>px;
            box-sizing: border-box;
            color: <?= settings()->smtp->button_text_color ?? '#ffffff' ?> !important;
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
            background-color: <?= settings()->smtp->button_background_color ?? '#1084cd' ?> !important;
            border-color: <?= settings()->smtp->button_background_color ?? '#1084cd' ?> !important;
            color: <?= settings()->smtp->button_text_color ?? '#ffffff' ?> !important;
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
                padding: 14px 8px !important;
            }
            .wrapper {
                padding: 24px 18px !important;
            }
            .hero-banner {
                padding: 26px 18px !important;
            }
        }
    </style>
</head>
<body style="background-color: #f8fafc; margin: 0; padding: 0; font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color: #1e3a58;">
<table role="presentation" border="0" cellpadding="0" cellspacing="0" class="body" style="background-color: #f8fafc; width: 100%; direction: <?= l('direction', $data->language) ?>;">
    <tr>
        <td class="container" align="center" style="padding: 28px 16px;">
            <div class="content" style="max-width: 600px; width: 100%; margin: 0 auto; text-align: left;">

                <!-- START CENTERED WHITE CONTAINER -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="main" style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: <?= settings()->smtp->main_container_border_radius ?? '14' ?>px; width: 100%; overflow: hidden; box-shadow: 0 6px 24px rgba(11, 34, 57, 0.06);">

                    <!-- TOP BRAND BAR -->
                    <tr>
                        <td align="center" style="background-color: #ffffff; padding: 22px 24px; text-align: center;">
                            <a href="<?= url() ?>" style="text-decoration: none; display: inline-block;">
                                <img src="<?= $email_logo_url ?>" class="logo" alt="<?= settings()->main->title ?>" style="height: 36px; max-height: 36px; width: auto; display: block; margin: 0 auto;" />
                            </a>
                        </td>
                    </tr>

                    <!-- BRAND BLUE HERO BANNER -->
                    <tr>
                        <td class="hero-banner" align="center" style="background-color: #1084cd; background: linear-gradient(135deg, #0c6fae 0%, #1084cd 100%); padding: 32px 28px; text-align: center; color: #ffffff;">
                            <!-- Hairline + Mail Icon Divider -->
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="width: 180px !important; margin: 0 auto 14px auto;">
                                <tr>
                                    <td valign="middle" style="width: 68px; border-bottom: 1px solid rgba(255, 255, 255, 0.45); height: 1px; font-size: 0; line-height: 0;">&nbsp;</td>
                                    <td align="center" valign="middle" style="width: 44px; color: #ffffff; font-size: 16px; line-height: 1; padding: 0 8px;">&#9993;</td>
                                    <td valign="middle" style="width: 68px; border-bottom: 1px solid rgba(255, 255, 255, 0.45); height: 1px; font-size: 0; line-height: 0;">&nbsp;</td>
                                </tr>
                            </table>

                            <div style="font-family: 'Montserrat', 'Raleway', Arial, sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: rgba(255, 255, 255, 0.9); margin: 0 0 8px 0;">
                                <?= htmlspecialchars($hero_eyebrow) ?>
                            </div>

                            <h1 style="font-family: 'Montserrat', 'Raleway', Arial, sans-serif; font-size: 24px; font-weight: 700; color: #ffffff; margin: 0; line-height: 1.25; letter-spacing: -0.02em;">
                                <?= htmlspecialchars($hero_heading) ?>
                            </h1>
                        </td>
                    </tr>

                    <!-- MAIN CONTENT BODY -->
                    <tr>
                        <td class="wrapper" style="padding: 34px 34px 30px 34px; font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; font-size: 15px; line-height: 1.7; color: #1e3a58;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                                <tr>
                                    <td style="font-family: 'Montserrat', 'Raleway', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; font-size: 15px; line-height: 1.7; color: #1e3a58;">
                                        <?= $formatted_content ?>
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
                        <?= sprintf(l('global.emails.copyright', $data->language), date('Y'), '<a href="' . url() . '" style="color: #0b2239; font-weight: 700; text-decoration: none;">' . settings()->main->title . '</a>') ?>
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
