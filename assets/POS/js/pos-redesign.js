(function ($) {
  "use strict";

  var layoutFrame = null;
  var layoutResizeObserver = null;

  function getText(element, selector) {
    var target = element.querySelector(selector);
    return target ? target.textContent.replace(/\s+/g, " ").trim() : "";
  }

  function enrichProductCard(card, index) {
    if (!card || card.nodeType !== 1 || card.dataset.posEnhanced === "true") {
      return;
    }

    var itemName = getText(card, ".item_name");
    var accessibleName = itemName;
    var image = card.querySelector("img");

    card.dataset.posEnhanced = "true";
    card.setAttribute("role", "button");
    card.setAttribute("tabindex", "0");

    if (accessibleName) {
      card.setAttribute("aria-label", accessibleName);
    }

    if (image) {
      image.alt = itemName || "";
      image.decoding = "async";

      if (typeof index !== "number" || index > 7) {
        image.loading = "lazy";
      }
    }
  }

  function enrichProductCards(root) {
    if (
      root &&
      root.nodeType !== Node.ELEMENT_NODE &&
      root.nodeType !== Node.DOCUMENT_NODE &&
      root.nodeType !== Node.DOCUMENT_FRAGMENT_NODE
    ) {
      return;
    }

    var scope = root && root.querySelectorAll ? root : document;
    var cards = scope.matches && scope.matches(".single_item")
      ? [scope]
      : scope.querySelectorAll(".single_item");

    Array.prototype.forEach.call(cards, enrichProductCard);
  }

  function setAccessibleLabel(element, fallback) {
    if (!element || element.hasAttribute("aria-label")) {
      return;
    }

    var label =
      element.getAttribute("data-tippy-content") ||
      element.getAttribute("title") ||
      fallback;

    if (label) {
      element.setAttribute("aria-label", label);
    }
  }

  function visibleOuterHeight(element) {
    var target = $(element);
    return target.is(":visible") ? target.outerHeight(true) || 0 : 0;
  }

  function syncOrderDetailHeight() {
    var orderDetail = document.querySelector(
      "#main_part > .left_item .main_middle .main_center"
    );

    if (window.innerWidth <= 700) {
      if (orderDetail) {
        orderDetail.style.removeProperty("height");
      }
      return;
    }

    var mainMiddle = document.querySelector(
      "#main_part > .left_item .main_middle"
    );

    if (!mainMiddle || mainMiddle.offsetHeight === 0) {
      return;
    }

    var mainTop = mainMiddle.querySelector(".main_top");
    var waiterCustomer = mainMiddle.querySelector(".waiter_customer");
    var bottomActions = mainMiddle.querySelector("#bottom_absolute");
    var occupiedHeight =
      visibleOuterHeight(mainTop) +
      visibleOuterHeight(waiterCustomer) +
      visibleOuterHeight(bottomActions);
    var availableHeight = Math.floor(
      $(mainMiddle).innerHeight() - occupiedHeight
    );

    if (orderDetail && availableHeight > 0) {
      orderDetail.style.height = Math.max(96, availableHeight) + "px";
    }
  }

  function syncRunningOrderHeight() {
    var holder = document.querySelector("#main_part .main_left .holder");
    var runningHeader = document.getElementById("running_order_header");
    var orderList = document.getElementById("order_details_holder");
    var runningActions = document.getElementById(
      "left_side_button_holder_absolute"
    );

    if (!holder || !runningHeader || !orderList || holder.offsetHeight === 0) {
      return;
    }

    var availableHeight = Math.floor(
      $(holder).innerHeight() -
        visibleOuterHeight(runningHeader) -
        visibleOuterHeight(runningActions)
    );

    if (availableHeight > 0) {
      var listHeight = Math.max(80, availableHeight) + "px";
      orderList.style.setProperty("height", listHeight, "important");

      if (
        orderList.parentElement &&
        orderList.parentElement.classList.contains("scroll-wrapper")
      ) {
        orderList.parentElement.style.setProperty(
          "height",
          listHeight,
          "important"
        );
      }
    }
  }

  function scheduleOrderDetailLayout() {
    if (layoutFrame !== null) {
      window.cancelAnimationFrame(layoutFrame);
    }

    layoutFrame = window.requestAnimationFrame(function () {
      layoutFrame = null;
      syncOrderDetailHeight();
      syncRunningOrderHeight();
    });
  }

  $(function () {
    var productHolder = document.querySelector(".category_items");
    var productSearch = document.getElementById("search");
    var runningOrderSearch = document.getElementById("search_running_orders");
    var refreshOrder = document.getElementById("refresh_order");
    var mainContent = document.getElementById("main_part");
    var orderHolder = document.querySelector(".order_holder");
    var layoutTargets = document.querySelectorAll(
      ".top_header_part, .top_header_for_mobile, #main_part > .left_item .main_middle, #main_part .main_left .holder, #running_order_header, #left_side_button_holder_absolute"
    );

    enrichProductCards(document);

    if (productHolder && window.MutationObserver) {
      new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
          Array.prototype.forEach.call(mutation.addedNodes, function (node) {
            enrichProductCards(node);
          });
        });
      }).observe(productHolder, {
        childList: true,
        subtree: true
      });
    }

    Array.prototype.forEach.call(
      document.querySelectorAll(".header_menu_icon"),
      function (item) {
        setAccessibleLabel(item, item.textContent.trim());
      }
    );

    if (productSearch) {
      setAccessibleLabel(
        productSearch,
        productSearch.getAttribute("placeholder") || "Product search"
      );
    }

    if (runningOrderSearch) {
      setAccessibleLabel(
        runningOrderSearch,
        runningOrderSearch.getAttribute("placeholder") ||
          "Running order search"
      );
    }

    if (refreshOrder) {
      refreshOrder.setAttribute("role", "button");
      refreshOrder.setAttribute("tabindex", "0");
      setAccessibleLabel(refreshOrder, "Refresh running orders");
    }

    if (mainContent) {
      mainContent.setAttribute("role", "main");
      setAccessibleLabel(mainContent, "Point of sale");
    }

    if (orderHolder) {
      orderHolder.setAttribute("aria-live", "polite");

      if (window.MutationObserver) {
        new MutationObserver(scheduleOrderDetailLayout).observe(orderHolder, {
          childList: true
        });
      }
    }

    if (window.ResizeObserver) {
      layoutResizeObserver = new ResizeObserver(scheduleOrderDetailLayout);
      Array.prototype.forEach.call(layoutTargets, function (target) {
        layoutResizeObserver.observe(target);
      });
    }

    $(window).on(
      "load.posRedesign resize.posRedesign orientationchange.posRedesign",
      scheduleOrderDetailLayout
    );
    scheduleOrderDetailLayout();
  });

  $(document).on(
    "click.posRedesign",
    "#search_running_orders_button",
    function () {
      $("#search_running_orders").trigger("keyup").trigger("focus");
    }
  );

  $(document).on(
    "keydown.posRedesign",
    ".single_item[role='button'], #refresh_order[role='button']",
    function (event) {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        this.click();
      }
    }
  );

})(jQuery);
