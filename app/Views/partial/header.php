<?php
/**
 * @var object $user_info
 * @var array $allowed_modules
 * @var CodeIgniter\HTTP\IncomingRequest $request
 * @var array $config
 */

use Config\Services;

$request = Services::request();
?>

<!doctype html>
<html lang="<?= $request->getLocale() ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?= base_url() ?>">
    <title><?= lang('Login.app_title') ?></title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    <?php
    // paper and readable are not available in Bootswatch 5
    $theme = (empty($config['theme']) || in_array($config['theme'], ['paper', 'readable'], true)) ? 'flatly' : $config['theme'];
    ?>
    <link rel="stylesheet" href="<?= esc(asset_v('resources/bootswatch/' . $theme . '/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= esc(asset_v('resources/bootstrap-icons/bootstrap-icons.min.css')) ?>">

    <?php if (ENVIRONMENT == 'development' || get_cookie('debug') == 'true' || $request->getGet('debug') == 'true') : ?>
        <!-- inject:debug:css -->
        <link rel="stylesheet" href="resources/css/jquery-ui-49d1c743e3.css">
        <link rel="stylesheet" href="resources/css/bootstrap-dialog-535f55a401.css">
        <link rel="stylesheet" href="resources/css/tempus-dominus-ccd380cd8e.css">
        <link rel="stylesheet" href="resources/css/bootstrap-select-e0658d7d20.css">
        <link rel="stylesheet" href="resources/css/bootstrap-table-ed9d1a3360.css">
        <link rel="stylesheet" href="resources/css/bootstrap-table-sticky-header-07d65e7533.css">
        <link rel="stylesheet" href="resources/css/daterangepicker-85523b7dfe.css">
        <link rel="stylesheet" href="resources/css/chartist-c19aedb81a.css">
        <link rel="stylesheet" href="resources/css/chartist-plugin-tooltip-2e0ec92e60.css">
        <link rel="stylesheet" href="resources/css/bootstrap-292fc0ad3b.autocomplete.css">
        <link rel="stylesheet" href="resources/css/invoice-1eae5e39b9.css">
        <link rel="stylesheet" href="resources/css/ospos_print-2ba645b044.css">
        <link rel="stylesheet" href="resources/css/ospos-74e2214633.css">
        <link rel="stylesheet" href="resources/css/popupbox-7b616030b0.css">
        <link rel="stylesheet" href="resources/css/receipt-a171207d8e.css">
        <link rel="stylesheet" href="resources/css/register-f6a6fed73c.css">
        <link rel="stylesheet" href="resources/css/reports-407b727797.css">
        <!-- endinject -->
        <!-- inject:debug:js -->
        <script src="resources/js/jquery-737a46898b.js"></script>
        <script src="resources/js/jquery-4fa896f615.form.js"></script>
        <script src="resources/js/jquery-8416e49527.validate.js"></script>
        <script src="resources/js/jquery-ui-c0267985b7.js"></script>
        <script src="resources/js/popper-063a0fe0ef.js"></script>
        <script src="resources/js/bootstrap-30bd2a776d.js"></script>
        <script src="resources/js/bootstrap5_jquery_bridge-1a462f63e6.js"></script>
        <script src="resources/js/bootstrap-dialog-ea1d8d45a8.js"></script>
        <script src="resources/js/tempus-dominus-610b31b9fd.js"></script>
        <script src="resources/js/bootstrap-select-146babba2b.js"></script>
        <script src="resources/js/bootstrap-table-bdb06552ea.js"></script>
        <script src="resources/js/bootstrap-table-export-6389dc2aa5.js"></script>
        <script src="resources/js/bootstrap-table-mobile-fc655b68ab.js"></script>
        <script src="resources/js/bootstrap-table-sticky-header-cb4d83d172.js"></script>
        <script src="resources/js/moment-ad3346f890.min.js"></script>
        <script src="resources/js/daterangepicker-048c56a690.js"></script>
        <script src="resources/js/es6-promise-855125e6f5.js"></script>
        <script src="resources/js/FileSaver-e73b1946e8.js"></script>
        <script src="resources/js/html2canvas-e1d3a8d7cd.js"></script>
        <script src="resources/js/jspdf-bbbebb610c.umd.js"></script>
        <script src="resources/js/purify-8d353a63e9.js"></script>
        <script src="resources/js/jspdf-6221cbe80a.plugin.autotable.js"></script>
        <script src="resources/js/tableExport-3d506dfa61.min.js"></script>
        <script src="resources/js/chartist-8a7ecb4445.js"></script>
        <script src="resources/js/chartist-plugin-pointlabels-0a1ab6aa4e.js"></script>
        <script src="resources/js/chartist-plugin-tooltip-116cb48831.js"></script>
        <script src="resources/js/chartist-plugin-axistitle-80a1198058.js"></script>
        <script src="resources/js/chartist-plugin-barlabels-4165273742.js"></script>
        <script src="resources/js/clipboard-908af414ab.js"></script>
        <script src="resources/js/imgpreview-62e42c15a0.full.jquery.js"></script>
        <script src="resources/js/manage_tables-4a4c07c84f.js"></script>
        <script src="resources/js/nominatim-599d9d6f9c.autocomplete.js"></script>
        <!-- endinject -->
    <?php else : ?>
        <!--inject:prod:css -->
        <link rel="stylesheet" href="resources/opensourcepos-c5619bc5ba.min.css">
        <!-- endinject -->

        <!-- Tweaks to the UI for a particular theme should drop here  -->
        <?php if ($config['theme'] != 'flatly' && file_exists($_SERVER['DOCUMENT_ROOT'] . '/public/css/' . esc($config['theme']) . '.css')) { ?>
            <link rel="stylesheet" href="<?= 'css/' . esc($config['theme']) . '.css' ?>">
        <?php } ?>
        <!-- inject:prod:js -->
        <script src="resources/jquery-2ad83083df.min.js"></script>
        <script src="resources/opensourcepos-d68bd59b3b.min.js"></script>
        <!-- endinject -->
    <?php endif; ?>

    <?= view('partial/header_js') ?>
    <?= view('partial/lang_lines') ?>

    <style>
        html {
            overflow: auto;
        }

        /* Scrollbars siempre visibles en Safari/macOS (por defecto son invisibles) */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
            background: #f0f0f0;
        }
        ::-webkit-scrollbar-thumb {
            background: #aaa;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #888;
        }

        /* Scroll horizontal en el contenedor de la tabla */
        .fixed-table-body,
        #table_holder {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Contenedor más ancho en pantallas de laptop (MacBook 1280-1800px) */
        @media (min-width: 1200px) {
            .container {
                width: 96%;
                max-width: 1700px;
            }
        }

        @media (max-width: 767.98px) {
            .topbar .navbar-left  { display: none; }
            .topbar .navbar-center { display: none; }
            .topbar .navbar-right {
                float: none;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 6px 8px;
                white-space: nowrap;
            }
            .topbar .navbar-right a {
                max-width: 42vw;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                display: inline-block;
                vertical-align: bottom;
            }
            .topbar .navbar-right span {
                flex: none;
                opacity: .5;
            }
            .topbar .container { padding: 0 8px; }
        }

        /* Navbar collapses below xl (1200px) into a vertical list: icon-top items + brand + crumb need ~1200px */
        @media (max-width: 1199.98px) {
            /* Module menu: proper touch list instead of the desktop icon grid */
            .navbar .navbar-collapse.show,
            .navbar .navbar-collapse.collapsing {
                border-top: 1px solid rgba(255, 255, 255, .08);
            }

            .navbar .navbar-nav {
                margin: 0;
            }

            .navbar .navbar-nav > .nav-item {
                border-bottom: 1px solid rgba(255, 255, 255, .08);
            }

            .navbar .navbar-nav > .nav-item:last-child {
                border-bottom: none;
            }

            .navbar .navbar-nav > .nav-item > a.menu-icon {
                font-size: 14px;
            }

            .navbar .navbar-nav > .nav-item > a.menu-icon.active {
                border-bottom-color: transparent;
                box-shadow: inset 3px 0 0 var(--mc-light);
            }
        }
    </style>
</head>

<?php
$module_icons  = include APPPATH . 'Views/partial/module_icons.php';
$module_colors = include APPPATH . 'Views/partial/module_colors.php';

// Context indicator next to the brand ("Sistema de Gestión › Ventas"). Modules reached from the Office menu
// show "Oficina". Nothing on /home or on pages that are not modules.
$current_module = $request->getUri()->getSegment(1);
$crumb          = null;
if ($current_module !== '' && $current_module !== 'home') {
    $in_office = ($menu_group ?? '') === 'office'
        && ($current_module === 'office' || in_array($current_module, array_column($allowed_modules, 'module_id'), true));
    $crumb_id  = $in_office ? 'office' : $current_module;
    if (isset($module_icons[$crumb_id])) {
        $crumb = ['icon' => $module_icons[$crumb_id], 'label' => lang("Module.$crumb_id")];
    }
}?>
<body>
    <div class="wrapper">
        <div class="topbar">
            <div class="container">
                <div class="navbar-left">
                    <div id="liveclock"><?= date($config['dateformat'] . ' ' . $config['timeformat']) ?></div>
                </div>

                <div class="navbar-right" style="margin: 0;">
                    <?= anchor("home/changePassword/$user_info->person_id", "$user_info->first_name $user_info->last_name", ['class' => 'modal-dlg', 'data-btn-submit' => lang('Common.submit'), 'title' => lang('Employees.change_password')]) ?>
                    <span>&nbsp;|&nbsp;</span>
                    <?= anchor('home/logout', lang('Login.logout')) ?>
                </div>

                <div class="navbar-center" style="text-align: center;">
                    <strong><?= esc($config['company']) ?></strong>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-xl navbar-dark navbar-ospos">
            <div class="container">
                <div class="navbar-context">
                    <a class="navbar-brand" href="<?= site_url() ?>">Sistema de Gestión</a>
                    <?php if ($crumb): ?>
                        <span class="navbar-crumb">
                            <span class="bi bi-chevron-right navbar-crumb-sep" aria-hidden="true"></span>
                            <span class="bi bi-<?= $crumb['icon'] ?>" aria-hidden="true"></span>
                            <?= $crumb['label'] ?>
                        </span>
                        <?php if (!empty($crumb_sub)): ?>
                            <span class="navbar-crumb">
                                <span class="bi bi-chevron-right navbar-crumb-sep" aria-hidden="true"></span>
                                <span class="bi bi-<?= esc($crumb_sub['icon'], 'attr') ?>" aria-hidden="true"></span>
                                <?= esc($crumb_sub['label']) ?>
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbar-modules" aria-controls="navbar-modules" aria-expanded="false" aria-label="<?= lang('Common.menu') ?>">
                    <span class="bi bi-list" aria-hidden="true"></span> <?= lang('Common.menu') ?>
                </button>

                <div class="collapse navbar-collapse" id="navbar-modules">
                    <ul class="navbar-nav ms-auto">
                        <?php $prev_zone = null; ?>
                        <?php foreach ($allowed_modules as $module): ?>
                            <?php
                            $is_exit = $module->module_id === 'home' && $current_module !== 'home';
                            $zone    = $module->module_id === 'home' ? 'home' : 'other';
                            foreach (\App\Models\Module::HOME_GROUPS as $zone_key => $zone_ids) {
                                if (in_array($module->module_id, $zone_ids, true)) {
                                    $zone = $zone_key;
                                }
                            }
                            ?>
                            <?php if ($prev_zone !== null && $zone !== $prev_zone): ?>
                                <li class="nav-sep" role="separator" aria-hidden="true"></li>
                            <?php endif; ?>
                            <?php $prev_zone = $zone; ?>
                            <li class="nav-item">
                                <a href="<?= base_url($module->module_id) ?>" title="<?= lang("Module.$module->module_id") ?>"
                                   data-module="<?= $module->module_id ?>"
                                   style="--mc: <?= $module_colors[$module->module_id] ?? '#94a3b8' ?>"
                                   class="nav-link menu-icon<?= $module->module_id == $current_module ? ' active' : '' ?><?= $is_exit ? ' nav-link-exit' : '' ?>">
                                    <span class="bi bi-<?= $is_exit ? 'arrow-left' : ($module_icons[$module->module_id] ?? 'app') ?>" aria-hidden="true"></span>
                                    <?= lang('Module.' . $module->module_id) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container pt-3">
            <div class="row">

<?php
$_emp_model  = model(\App\Models\Employee::class);
$_person_id  = session()->get('person_id');
$_new_changes = $_emp_model->has_grant('changelog', $_person_id)
    ? $_emp_model->consume_unseen_changelog((int) $_person_id)
    : 0;
if ($_new_changes > 0):
?>
<div id="changelog_toast" role="status" style="position:fixed; top:70px; right:20px; z-index:10001; width:340px; background:#2c7a4b; color:#fff; border-radius:4px; padding:12px 38px 12px 14px; box-shadow:0 2px 8px rgba(0,0,0,.3); font-size:13px;">
    <span class="bi bi-arrow-repeat"></span>&nbsp;<strong><?= lang('Changelog.updated') ?></strong>
    <div style="margin-top:4px;"><?= lang('Changelog.updated_desc') ?>
        <a href="<?= base_url('changelog') ?>" style="color:#fff; text-decoration:underline; margin-left:6px;"><?= lang('Changelog.updated_link') ?></a>
    </div>
    <span id="changelog_toast_close" style="position:absolute; top:6px; right:12px; cursor:pointer; font-size:18px;">&times;</span>
</div>
<script>
$(function() {
    var $t = $('#changelog_toast');
    $('#changelog_toast_close').on('click', function() { $t.fadeOut(200); });
    setTimeout(function() { $t.fadeOut(400); }, 15000);
});
</script>
<?php endif;
if ($_emp_model->has_grant('discount_approvals', $_person_id)):
?>
<div id="discount_toast_container" style="position:fixed; bottom:20px; right:20px; z-index:9999; width:340px;"></div>
<script>
(function() {
    var _knownIds        = [];
    var _initialized     = false;
    var _warnedThreshold = false;

    var $notif_banner = $('<div id="da_notif_banner">')
        .css({position:'fixed', top:'0', left:'0', right:'0', zIndex:10000,
              background:'#e67e22', color:'#fff', padding:'8px 16px',
              fontSize:'13px', textAlign:'center', display:'none'})
        .html('<span class="bi bi-bell"></span>&nbsp;<span id="da_notif_msg"></span>' +
              '&nbsp;<button type="button" style="margin-left:12px; padding:2px 10px; font-size:12px;" class="btn btn-sm btn-light" id="da_notif_enable_btn" style="display:none;">Habilitar</button>' +
              '&nbsp;<button type="button" style="margin-left:4px; padding:2px 8px; font-size:12px;" class="btn btn-sm btn-light" id="da_notif_dismiss">&times;</button>');

    $(document).ready(function() { $('body').prepend($notif_banner); check_notif_status(); });
    $('#da_notif_dismiss', $notif_banner).on('click', function() {
        $notif_banner.slideUp();
        try { localStorage.setItem('da_notif_denied_dismissed', '1'); } catch (e) {}
    });

    function check_notif_status() {
        if (/Mac/.test(navigator.platform)) { return; }
        if (!('Notification' in window)) {
            var dismissed_unsupported = false;
            try { dismissed_unsupported = localStorage.getItem('da_notif_denied_dismissed') === '1'; } catch (e) {}
            if (dismissed_unsupported) { return; }
            $('#da_notif_msg').text('Tu navegador no soporta notificaciones de escritorio. Las alertas de descuentos se mostrarán como mensajes en pantalla.');
            $('#da_notif_enable_btn').hide();
            $notif_banner.slideDown();
            return;
        }
        if (Notification.permission === 'denied') {
            var dismissed = false;
            try { dismissed = localStorage.getItem('da_notif_denied_dismissed') === '1'; } catch (e) {}
            if (dismissed) { return; }
            $('#da_notif_msg').text('Las notificaciones están bloqueadas. Para recibir alertas de descuentos, habilitálas en Configuración del sitio en tu navegador.');
            $('#da_notif_enable_btn').hide();
            $notif_banner.slideDown();
            return;
        }
        if (Notification.permission === 'default') {
            $('#da_notif_msg').text('Habilitá las notificaciones para recibir alertas de solicitudes de descuento.');
            $('#da_notif_enable_btn').show().off('click').on('click', function() {
                Notification.requestPermission().then(function(result) {
                    if (result === 'granted') {
                        $notif_banner.slideUp();
                    } else if (result === 'denied') {
                        check_notif_status();
                    }
                });
            });
            $notif_banner.slideDown();
        }
        // 'granted' → no banner
    }

    // Request notification permission on first user interaction
    function requestNotifPermission() {
        if (/Mac/.test(navigator.platform)) { return; }
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission().then(function(result) {
                if (result === 'granted') $notif_banner.slideUp();
                else check_notif_status();
            });
        }
    }
    $(document).one('click keydown', requestNotifPermission);

    function notify(type, msg, link) {
        // Try browser notification first
        if ('Notification' in window && Notification.permission === 'granted') {
            var title = type === 'warning' ? '⚠️ Descuentos pendientes' : '🔖 Solicitud de descuento';
            var n = new Notification(title, {
                body: msg,
                icon: '<?= base_url('images/menubar/discount_approvals.svg') ?>',
                tag:  'discount-' + type   // collapse same-type notifs
            });
            if (link) n.onclick = function() { window.focus(); window.location.href = link; n.close(); };
            return;
        }

        // Fallback: toast
        var bg   = type === 'warning' ? '#e67e22' : '#2980b9';
        var icon = type === 'warning' ? 'bi-exclamation-triangle' : 'bi-tag';
        var $t = $('<div>')
            .css({background: bg, color: '#fff', borderRadius: '4px', padding: '10px 14px',
                  marginTop: '8px', boxShadow: '0 2px 8px rgba(0,0,0,.3)', fontSize: '13px',
                  cursor: 'pointer', position: 'relative'})
            .html('<span class="bi ' + icon + '"></span>&nbsp;' + msg +
                  (link ? ' <a href="' + link + '" style="color:#fff; text-decoration:underline; margin-left:8px;">Ver</a>' : '') +
                  '<span style="position:absolute;top:6px;right:10px;cursor:pointer;font-size:16px;" class="da_toast_close">&times;</span>');
        $t.find('.da_toast_close').on('click', function() { $t.remove(); });
        if (link) $t.on('click', function(e) { if (!$(e.target).is('.da_toast_close')) window.location.href = link; });
        $('#discount_toast_container').append($t);
        setTimeout(function() { $t.fadeOut(400, function() { $t.remove(); }); }, 8000);
    }

    // Pending count on the Descuentos and Oficina items (visible from any screen) and an optional soft chime
    window.daSetBadge = function(count) {
        $('.navbar-ospos .nav-link[data-module="discount_approvals"], .navbar-ospos .nav-link[data-module="office"]').each(function() {
            var $link = $(this);
            $link.find('.nav-badge').remove();
            if (count > 0) {
                $('<span class="nav-badge"></span>')
                    .attr('title', count + ' pendiente' + (count > 1 ? 's' : ''))
                    .text(count)
                    .append('<span class="visually-hidden"> pendiente' + (count > 1 ? 's' : '') + ' de aprobación</span>')
                    .appendTo($link);
            }
        });
    };

    var _audioCtx = null;
    window.daPlayChime = function(force) {
        var enabled = false;
        try { enabled = localStorage.getItem('da_sound') === '1'; } catch (e) {}
        if (!enabled && !force) { return; }
        try {
            _audioCtx = _audioCtx || new (window.AudioContext || window.webkitAudioContext)();
            if (_audioCtx.state === 'suspended') { _audioCtx.resume(); }
            var t = _audioCtx.currentTime;
            [[880, 0], [660, 0.18]].forEach(function(n) {
                var osc = _audioCtx.createOscillator(), gain = _audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.value = n[0];
                gain.gain.setValueAtTime(0.0001, t + n[1]);
                gain.gain.exponentialRampToValueAtTime(0.06, t + n[1] + 0.03);
                gain.gain.exponentialRampToValueAtTime(0.0001, t + n[1] + 0.35);
                osc.connect(gain).connect(_audioCtx.destination);
                osc.start(t + n[1]);
                osc.stop(t + n[1] + 0.4);
            });
        } catch (e) { /* audio not available */ }
    };

    function pollDiscountApprovals() {
        $.ajax({
            url: '<?= base_url('discount_approvals/pendingCount') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                var count   = res.count  || 0;
                var ids     = res.ids    || [];
                var approvalUrl = '<?= base_url('discount_approvals') ?>';

                // First poll: bootstrap silently — don't toast for pre-existing requests
                if (!_initialized) {
                    _knownIds    = ids;
                    _initialized = true;
                    return;
                }

                var newIds = ids.filter(function(id) { return _knownIds.indexOf(id) === -1; });
                newIds.forEach(function(id) {
                    notify('info', 'Nueva solicitud pendiente de aprobación', approvalUrl);
                });
                if (newIds.length) { window.daPlayChime(); }
                _knownIds = ids;

                if (count >= 3 && !_warnedThreshold) {
                    _warnedThreshold = true;
                    notify('warning', 'Hay ' + count + ' solicitudes de descuento pendientes', approvalUrl);
                }
                if (count < 3) _warnedThreshold = false;

                // Update the navbar badges (Descuentos and Oficina)
                window.daSetBadge(count);
            }
        });
    }

    $(document).ready(function() {
        // Run immediately, then every 10s (5s on the approvals page)
        pollDiscountApprovals();
        var interval = window.location.href.indexOf('discount_approvals') !== -1 ? 5000 : 10000;
        setInterval(pollDiscountApprovals, interval);
    });
})();
</script>
<?php endif; ?>

