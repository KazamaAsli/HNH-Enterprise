jQuery(document).ready(function ($) {
    "use strict";
    let warning = $("#warning").val();
    let a_error = $("#a_error").val();
    let ok = $("#ok").val();
    let cancel = $("#cancel").val();
    let are_you_sure = $("#are_you_sure").val();
   
    $('.select2').select2();
    $(".delete").click(function (e) {
        e.preventDefault();
        let linkURL = this.href;
        warnBeforeRedirect(linkURL);
    });

    // HNH Phase 4.3: Duplicate is a state-changing GET link (same convention as
    // delete), so confirm before navigating to avoid accidental duplicates.
    $(".duplicate").click(function (e) {
        e.preventDefault();
        let linkURL = this.href;
        let duplicate_txt = $("#duplicate_txt").val() || "Duplicate?";
        swal({
            title: duplicate_txt,
            text: are_you_sure + "?",
            cancelButtonText: cancel,
            confirmButtonText: ok,
            confirmButtonColor: '#3c8dbc',
            showCancelButton: true
        }, function () {
            window.location.href = linkURL;
        });
    });

    function warnBeforeRedirect(linkURL) {
        swal({
            title: warning + "!",
            text: are_you_sure + "?",
            cancelButtonText: cancel,
            confirmButtonText: ok,
            confirmButtonColor: '#3c8dbc',
            showCancelButton: true
        }, function () {
            window.location.href = linkURL;
        });
    }
 


    $(document).on('keydown', '.integerchk', function (e) {
        return (
            keys == 8 ||
            keys == 9 ||
            keys == 13 ||
            keys == 46 ||
            keys == 110 ||
            keys == 86 ||
            keys == 190 ||
            (keys >= 35 && keys <= 40) ||
            (keys >= 48 && keys <= 57) ||
            (keys >= 96 && keys <= 105));
    });


    $(document).on('click', '.treeview', function (e) {
        if ($(this).hasClass("menu-open")) {
            $(this).find('ul').addClass('active_menu_child');
        } else {
            $(this).find('ul').removeClass('active_menu_child');
        }
    });

    //set active menu for admin panel (URL-driven: exactly ONE top-level menu is active)
    // Keep in sync with the Phase 3.4 inline script in application/views/userHome.php.
    // Compare case-insensitively: sidebar hrefs may be lowercase (e.g. setting/index)
    // while redirect URLs keep controller case (Setting/index) - HNH Phase 3.4.
    let currentMenuPath = ((window.location.pathname || '').replace(/\.html$/, '').replace(/\/+$/, '')).toLowerCase();
    // clear any stale active state first
    $(".admin-sidebar .sidebar-menu > li").removeClass('active');
    // 1) highlight the top-level menu whose direct link matches the current page
    $(".admin-sidebar .sidebar-menu > li").each(function () {
        let $menuLink = $(this).children('a').first();
        if ($menuLink.length && $menuLink.attr('href')) {
            let menuHrefPath = (($menuLink[0].pathname || '').replace(/\.html$/, '').replace(/\/+$/, '')).toLowerCase();
            if (menuHrefPath === currentMenuPath) {
                $(this).addClass('active');
            }
        }
    });
    // 2) treeview parent (e.g. CRM): highlight the current submenu link AND mark its
    //    parent li.treeview as .active so AdminLTE keeps the submenu open while the
    //    user stays in that module (HNH Phase 3.10). Parents without a matching child
    //    stay collapsed. Uses the AdminLTE .active convention (no timeouts, no storage).
    $(".admin-sidebar .sidebar-menu li.treeview").each(function () {
        let $treeParent = $(this);
        let hasActiveChild = false;
        $treeParent.find('a[href]').each(function () {
            let hrefPath = ((this.pathname || '').replace(/\.html$/, '').replace(/\/+$/, '')).toLowerCase();
            if (hrefPath === currentMenuPath) {
                $(this).closest('li').addClass('treeMenuActive');
                hasActiveChild = true;
                return false;
            }
        });
        if (hasActiveChild) {
            $treeParent.addClass('active');
        }
    });

    // HNH Phase 3.11: keep the sidebar scroll position when moving between pages of the
    // same module (e.g. CRM submenu pages). Clean, session-scoped state — no hacks.
    // Scoped per-user so a different user logging in on the same tab never inherits
    // a stale scroll position (user_id hidden field is rendered on every page).
    var hnhSidebarScrollKey = 'hnh_sidebar_scroll_v1_' + (document.getElementById('user_id') ? document.getElementById('user_id').value : 'anon');
    var hnhSidebarScrollEl = document.querySelector('.admin-sidebar .sidebar-menu');
    var hnhSidebarScrollCache = null;
    try {
        hnhSidebarScrollCache = JSON.parse(window.sessionStorage.getItem(hnhSidebarScrollKey) || 'null');
    } catch (e) {
        hnhSidebarScrollCache = null;
    }

    function hnhSidebarActiveModuleId() {
        var activeTree = document.querySelector('.admin-sidebar .sidebar-menu li.treeview.active');
        if (!activeTree) { return ''; }
        var match = /menu__cidirp_(\d+)/.exec(activeTree.className || '');
        return match ? 'irp_' + match[1] : '';
    }

    // Restore the previous scroll only when we are still inside the same module
    // (so navigating CRM Dashboard -> Leads -> ... keeps the sidebar position).
    var hnhSidebarModule = hnhSidebarActiveModuleId();
    if (hnhSidebarScrollEl && hnhSidebarScrollCache && hnhSidebarModule && hnhSidebarScrollCache.m === hnhSidebarModule) {
        hnhSidebarScrollEl.scrollTop = hnhSidebarScrollCache.t;
    }

    // Save the scroll position right before leaving the page (same-module only).
    $(window).on('pagehide', function () {
        if (!hnhSidebarScrollEl) { return; }
        var moduleId = hnhSidebarActiveModuleId();
        if (!moduleId) { return; }
        try {
            window.sessionStorage.setItem(hnhSidebarScrollKey, JSON.stringify({ m: moduleId, t: hnhSidebarScrollEl.scrollTop }));
        } catch (e) { /* storage unavailable - ignore */ }
    });


    $(document).on('keyup', '.integerchk', function (e) {
        let ir_precision_integ = $("#ir_precision").val();

        let input = $(this).val();
        let ponto = input.split('.').length;
        let slash = input.split('-').length;
        if (ponto > 2)
            $(this).val(input.substr(0, (input.length) - 1));
        $(this).val(input.replace(/[^0-9]/, ''));
        if (slash > 2)
            $(this).val(input.substr(0, (input.length) - 1));
        if (ponto == 2)
            $(this).val(input.substr(0, (input.indexOf('.') + (Number(ir_precision_integ) + 1))));
        if (input == '.')
            $(this).val("");

    });

    //Date picker
    $('#date').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true
    });
    $('#dates2').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true
    });
    $('.customDatepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true
    });
    $('.start_date_today').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        startDate: '0'
    });
    $(".datepicker_months").datepicker({
        format: 'yyyy-M',
        autoclose: true,
        viewMode: "months",
        minViewMode: "months"
    });

    let today = new Date();
    let dd = today.getDate();
    let mm = today.getMonth() + 1; //January is 0!
    let yyyy = today.getFullYear();

    if (dd < 10) {
        dd = '0' + dd;
    }

    if (mm < 10) {
        mm = '0' + mm;
    }
    today = yyyy + '-' + mm + '-' + dd;

    // HNH Phase 3.10: Today Widget — Indonesian day/date + realtime clock (info only,
    // no server request). The interval only starts when the widget exists in the sidebar.
    var hnhTodayDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var hnhTodayMonths = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    var hnhTodayDayEl = document.getElementById('hnh_today_day');
    var hnhTodayDateEl = document.getElementById('hnh_today_date');
    var hnhTodayTimeEl = document.getElementById('hnh_today_time');
    if (hnhTodayDayEl || hnhTodayDateEl || hnhTodayTimeEl) {
        function hnhPadToday(n) { return n < 10 ? '0' + n : '' + n; }
        function hnhTodayTick() {
            var now = new Date();
            if (hnhTodayDayEl) { hnhTodayDayEl.textContent = hnhTodayDays[now.getDay()]; }
            if (hnhTodayDateEl) { hnhTodayDateEl.textContent = hnhPadToday(now.getDate()) + ' ' + hnhTodayMonths[now.getMonth()] + ' ' + now.getFullYear(); }
            if (hnhTodayTimeEl) { hnhTodayTimeEl.textContent = hnhPadToday(now.getHours()) + ':' + hnhPadToday(now.getMinutes()) + ':' + hnhPadToday(now.getSeconds()); }
        }
        hnhTodayTick();
        setInterval(hnhTodayTick, 1000);
    }
});


