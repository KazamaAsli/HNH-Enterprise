(function ($) {
  "use strict";
  const win = $(window);
  const bodyElement = $("body");
  /**
   * Perfect Scrollbar
   */
  const ps = new PerfectScrollbar(".sidebar-menu", {
    wheelSpeed: 2,
    wheelPropagation: true,
    minScrollbarLength: 20,
  });

  ps.update();

  const sidebarMenuElement = document.querySelector(".sidebar-menu");
  let sidebarWasNearBottom = false;
  let sidebarRefreshTimer = null;

  const captureSidebarScrollState = () => {
    if (!sidebarMenuElement) return;

    const maxScrollTop = Math.max(
      0,
      sidebarMenuElement.scrollHeight - sidebarMenuElement.clientHeight
    );
    sidebarWasNearBottom =
      maxScrollTop - sidebarMenuElement.scrollTop <= 16;
  };

  const refreshSidebarScroll = () => {
    if (!sidebarMenuElement) return;

    window.requestAnimationFrame(() => {
      const maxScrollTop = Math.max(
        0,
        sidebarMenuElement.scrollHeight - sidebarMenuElement.clientHeight
      );

      sidebarMenuElement.scrollTop = sidebarWasNearBottom
        ? maxScrollTop
        : Math.min(sidebarMenuElement.scrollTop, maxScrollTop);

      ps.update();
    });
  };

  const scheduleSidebarScrollRefresh = () => {
    refreshSidebarScroll();
    window.clearTimeout(sidebarRefreshTimer);
    sidebarRefreshTimer = window.setTimeout(refreshSidebarScroll, 360);
  };

  captureSidebarScrollState();
  $(sidebarMenuElement).on("scroll", captureSidebarScrollState);

  bodyElement.on("click", '[data-toggle="push-menu"]', function () {
    captureSidebarScrollState();
  });

  bodyElement.on(
    "transitionend",
    ".admin-sidebar",
    function (event) {
      if (event.originalEvent.propertyName === "width") {
        refreshSidebarScroll();
      }
    }
  );

  win.on("resize", scheduleSidebarScrollRefresh);

  /**
   * Active ToolTips
   */
  let tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  let tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  /***
   * Hide Preloader
   */

  win.on("load", () => {
    setTimeout(() => {
      $(".main-preloader").fadeOut(500);
    }, 500);
  });

  /**
   * Click to show Menus for mobile devices
   */
  bodyElement.on("click", ".om", function () {
    const quickActions = bodyElement.find(".screen-list");
    const willOpen = !quickActions.hasClass("active");
    quickActions.toggleClass("active", willOpen);
    $(this).attr("aria-expanded", willOpen ? "true" : "false");
  });
  $(document).on("click", function (event) {
    if (
      $(event.target).closest(".om").length === 0 &&
      $(event.target).closest(".screen-list").length === 0
    ) {
      bodyElement.find(".screen-list").removeClass("active");
      bodyElement.find(".om").attr("aria-expanded", "false");
    }
  });
  $(document).on("keydown", function (event) {
    if (event.key === "Escape") {
      bodyElement.find(".screen-list").removeClass("active");
      bodyElement.find(".om").attr("aria-expanded", "false").trigger("focus");
    }
  });

  /**
   * Keep sidebar disclosure state available to assistive technology.
   */
  const syncSidebarTreeState = () => {
    bodyElement
      .find(".admin-sidebar .treeview > a, .admin-sidebar .sub_sub > a")
      .each(function () {
        $(this).attr(
          "aria-expanded",
          $(this).parent().hasClass("menu-open") ? "true" : "false"
        );
      });
  };

  syncSidebarTreeState();

  bodyElement.on(
    "click",
    ".admin-sidebar .treeview > a, .admin-sidebar .sub_sub > a",
    function () {
      window.setTimeout(syncSidebarTreeState, 0);
    }
  );

  bodyElement.on("expanded.pushMenu", function () {
    bodyElement
      .find(".admin-sidebar .sidebar-toggle, .admin-nav-icon-button.st")
      .attr("aria-expanded", "true");
    scheduleSidebarScrollRefresh();
  });

  bodyElement.on("collapsed.pushMenu", function () {
    bodyElement
      .find(".admin-sidebar .sidebar-toggle, .admin-nav-icon-button.st")
      .attr("aria-expanded", "false");
    scheduleSidebarScrollRefresh();
  });

  /**
   * Open Sidebar When Active Arabic Language
   */
  bodyElement.on("click", ".st", function () {
    bodyElement.find(".main-sidebar2").addClass("active");
    $(this).attr("aria-expanded", "true");
  });
  $(document).on("click", function (e) {
    if (
      $(e.target).closest(".st").length === 0 &&
      $(e.target).closest(".sidebar-menu").length === 0
    ) {
      bodyElement.find(".main-sidebar2").removeClass("active");
      bodyElement.find(".st").attr("aria-expanded", "false");
    }
  });

  /**
   * Language Dropdown
   */

  bodyElement.on("click", ".sub_sub > a", function (e) {
    $(this).parent().toggleClass("menu-open");
    $(this).next('.sub-menu').slideToggle(400);
  })
})(jQuery);
