/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus.
 */
(function () {
  document.addEventListener("DOMContentLoaded", function () {
    const siteNavigation = document.getElementById("site-navigation");

    if (!siteNavigation) return;

    const button = siteNavigation.getElementsByTagName("button")[0];
    if (!button) return;

    const menu = siteNavigation.getElementsByTagName("ul")[0];
    if (!menu) {
      button.style.display = "none";
      return;
    }

    if (!menu.classList.contains("nav-menu")) {
      menu.classList.add("nav-menu");
    }

    button.addEventListener("click", function () {
      siteNavigation.classList.toggle("toggled");
      button.setAttribute(
        "aria-expanded",
        button.getAttribute("aria-expanded") === "true" ? "false" : "true"
      );
    });

    document.addEventListener("click", function (event) {
      const isClickInside = siteNavigation.contains(event.target);
      if (!isClickInside) {
        siteNavigation.classList.remove("toggled");
        button.setAttribute("aria-expanded", "false");
      }
    });

    const links = menu.getElementsByTagName("a");
    const linksWithChildren = menu.querySelectorAll(
      ".menu-item-has-children > a, .page_item_has_children > a"
    );

    for (const link of links) {
      link.addEventListener("focus", toggleFocus, true);
      link.addEventListener("blur", toggleFocus, true);
    }

    for (const link of linksWithChildren) {
      link.addEventListener("touchstart", toggleFocus, false);
    }

    function toggleFocus(event) {
      if (event.type === "focus" || event.type === "blur") {
        let self = this;
        while (!self.classList.contains("nav-menu")) {
          if (self.tagName.toLowerCase() === "li") {
            self.classList.toggle("focus");
          }
          self = self.parentNode;
          if (!self) break;
        }
      }

      if (event.type === "touchstart") {
        const menuItem = this.parentNode;
        event.preventDefault();
        for (const link of menuItem.parentNode.children) {
          if (menuItem !== link) {
            link.classList.remove("focus");
          }
        }
        menuItem.classList.toggle("focus");
      }
    }

    // === Xopvision Layout ===

    function initXopvisionMobileScroll() {
      if (window.innerWidth <= 768) {
        const grid = document.getElementById("xopvisionIndustriesGrid");
        const dots = document.querySelectorAll(".xopvision-scroll-dot");
        if (!grid || !dots.length) return;

        grid.addEventListener("scroll", function () {
          const scrollLeft = grid.scrollLeft;
          const cardWidth = 300;
          const activeIndex = Math.round(scrollLeft / cardWidth);

          dots.forEach((dot, index) => {
            dot.classList.toggle("active", index === activeIndex);
          });
        });
      }
    }

    updateXopvisionLayout();
    window.addEventListener("resize", updateXopvisionLayout);
  });
})();
