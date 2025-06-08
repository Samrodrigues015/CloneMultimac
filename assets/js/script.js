document.addEventListener("DOMContentLoaded", function () {
  const menuToggle = document.querySelector(".mobile-menu-toggle");
  const navMenu = document.querySelector(".nav-menu");

  menuToggle.addEventListener("click", function () {
    navMenu.classList.toggle("active");
    this.classList.toggle("active");
  });

  // Fechar submenu ao clicar fora
  document.addEventListener("click", function (e) {
    if (!navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
      navMenu.classList.remove("active");
      menuToggle.classList.remove("active");
    }
  });

  // Adicionar toggle para submenus em mobile
  const dropdowns = document.querySelectorAll(".dropdown");
  dropdowns.forEach((dropdown) => {
    const link = dropdown.querySelector("a");
    link.addEventListener("click", function (e) {
      if (window.innerWidth <= 992) {
        e.preventDefault();
        this.parentNode.classList.toggle("open");
      }
    });
  });
});

class ResponsiveNavigation {
  constructor() {
    this.menuToggle = document.querySelector(".menu-toggle");
    this.nav = document.querySelector(".nav");
    this.dropdownItems = document.querySelectorAll(
      ".nav__item:has(.mega-dropdown)"
    );
    this.isDesktop = window.innerWidth >= 1024;

    this.init();
  }

  init() {
    this.bindEvents();
    this.handleResize();
  }

  bindEvents() {
    // Mobile menu toggle
    this.menuToggle?.addEventListener("click", () => this.toggleMobileMenu());

    // Dropdown toggles
    this.dropdownItems.forEach((item) => {
      const link = item.querySelector(".nav__link");
      const dropdown = item.querySelector(".mega-dropdown");

      if (link && dropdown) {
        link.addEventListener("click", (e) =>
          this.handleDropdownClick(e, item)
        );
      }
    });

    // Close menu when clicking outside
    document.addEventListener("click", (e) => this.handleOutsideClick(e));

    // Handle window resize
    window.addEventListener("resize", () => this.handleResize());

    // Handle escape key
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        this.closeAllDropdowns();
        this.closeMobileMenu();
      }
    });
  }

  toggleMobileMenu() {
    const isOpen = this.nav.classList.contains("active");

    if (isOpen) {
      this.closeMobileMenu();
    } else {
      this.openMobileMenu();
    }
  }

  openMobileMenu() {
    this.nav.classList.add("active");
    this.menuToggle.classList.add("active");
    this.menuToggle.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
  }

  closeMobileMenu() {
    this.nav.classList.remove("active");
    this.menuToggle.classList.remove("active");
    this.menuToggle.setAttribute("aria-expanded", "false");
    document.body.style.overflow = "";
    this.closeAllDropdowns();
  }

  handleDropdownClick(e, item) {
    if (!this.isDesktop) {
      e.preventDefault();
      this.toggleDropdown(item);
    }
  }

  toggleDropdown(item) {
    const isActive = item.classList.contains("active");
    const dropdown = item.querySelector(".mega-dropdown");
    const link = item.querySelector(".nav__link");

    // Close all other dropdowns
    this.dropdownItems.forEach((otherItem) => {
      if (otherItem !== item) {
        this.closeDropdown(otherItem);
      }
    });

    if (isActive) {
      this.closeDropdown(item);
    } else {
      this.openDropdown(item);
    }
  }

  openDropdown(item) {
    const dropdown = item.querySelector(".mega-dropdown");
    const link = item.querySelector(".nav__link");

    item.classList.add("active");
    dropdown.classList.add("active");
    link.setAttribute("aria-expanded", "true");
  }

  closeDropdown(item) {
    const dropdown = item.querySelector(".mega-dropdown");
    const link = item.querySelector(".nav__link");

    item.classList.remove("active");
    dropdown.classList.remove("active");
    link.setAttribute("aria-expanded", "false");
  }

  closeAllDropdowns() {
    this.dropdownItems.forEach((item) => this.closeDropdown(item));
  }

  handleOutsideClick(e) {
    if (!e.target.closest(".nav") && !e.target.closest(".menu-toggle")) {
      this.closeMobileMenu();
    }
  }

  handleResize() {
    const wasDesktop = this.isDesktop;
    this.isDesktop = window.innerWidth >= 1024;

    if (this.isDesktop && !wasDesktop) {
      // Switched to desktop
      this.closeMobileMenu();
      this.closeAllDropdowns();
    } else if (!this.isDesktop && wasDesktop) {
      // Switched to mobile
      this.closeAllDropdowns();
    }
  }
}

// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", () => {
  new ResponsiveNavigation();
});

// Apenas se a tela for menor que 640px
if (window.innerWidth <= 640) {
  const logosContainer = document.querySelector('.partners-logos');
  const h2 = logosContainer.querySelector('h2');
  const images = Array.from(logosContainer.querySelectorAll('img'));
  
  // Cria container para o carrossel
  const carousel = document.createElement('div');
  carousel.className = 'logos-carousel';
  
  // Move as imagens para o novo container
  images.forEach(img => carousel.appendChild(img));
  
  // Insere na página
  logosContainer.appendChild(carousel);
  
  // Estilo inline para garantir funcionamento
  carousel.style.overflowX = 'auto';
  carousel.style.scrollSnapType = 'x mandatory';
  carousel.style.display = 'flex';
  carousel.style.gap = '15px';
  carousel.style.paddingBottom = '15px';
  
  images.forEach(img => {
    img.style.flex = '0 0 auto';
    img.style.height = '60px';
    img.style.scrollSnapAlign = 'start';
  });
}