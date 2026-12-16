/**
 * ============================================================================
 * BONGO TANBO TRAVELS - HOMEPAGE JAVASCRIPT
 * Built with Bootstrap 5 (Latest Stable 5.3.3)
 * Clean, Modular, Fully Documented Vanilla JavaScript
 * ============================================================================
 *
 * TABLE OF CONTENTS:
 * 1. DOMContentLoaded Initialization
 * 2. Sticky Navbar on Scroll
 * 3. Bootstrap 5 Hero Slider (Carousel) with Static Images
 * 4. Header Address Ticker Animation
 * 5. Fullscreen Search Modal Controls
 * 6. Mobile Offcanvas Drawer & Nested Dropdowns
 * 7. Animated Number Counter for Stats & Experience
 * 8. Back-To-Top Button Controller
 * 9. Booking Filter Form Validation & Interaction
 */

document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  /* ==========================================================================
     0. PAGE PRELOADER (MULTI-VARIANT)
     Dismisses smoothly once the page finishes loading, and handles browser
     back/forward cache (pageshow) without flickering or freezing mid-navigation.
     ========================================================================== */
  const preloader = document.getElementById("preloader");

  if (preloader) {
    let preloaderHidden = false;
    const hidePreloader = () => {
      if (preloaderHidden) return;
      preloaderHidden = true;
      preloader.classList.add("loaded");
      try {
        sessionStorage.setItem("bt_preloader_seen", "1");
      } catch (_) {}
    };

    let alreadySeen = false;
    try {
      alreadySeen = sessionStorage.getItem("bt_preloader_seen") === "1";
    } catch (_) {}

    if (alreadySeen) {
      hidePreloader();
    } else {
      const heroImg = document.querySelector(".hero-bg-img");
      const dismissWhenDecoded = () => {
        if (preloaderHidden) return;
        requestAnimationFrame(hidePreloader);
      };
      const decodeAndDismiss = () => {
        if (heroImg && typeof heroImg.decode === "function") {
          heroImg.decode().then(dismissWhenDecoded, dismissWhenDecoded);
        } else {
          dismissWhenDecoded();
        }
      };

      if (heroImg) {
        if (heroImg.complete) {
          decodeAndDismiss();
        } else {
          heroImg.addEventListener("load", decodeAndDismiss, { once: true });
          heroImg.addEventListener("error", dismissWhenDecoded, { once: true });
        }
      } else if (document.readyState !== "loading") {
        dismissWhenDecoded();
      } else {
        window.addEventListener("load", dismissWhenDecoded, { once: true });
      }

      // Fast cap so slow networks or background assets never block first-visit content paint
      setTimeout(hidePreloader, 450);
    }

    // Ensure browser back/forward cache restores the page cleanly
    window.addEventListener("pageshow", (event) => {
      if (event.persisted) {
        hidePreloader();
      }
    });
  }

  /* ==========================================================================
     1. STICKY NAVBAR ON SCROLL
     Detects user scrolling. When scrolled past 150px, the header is pinned 
     to the top of the viewport with a subtle slide-down shadow animation.
     ========================================================================== */
  const headerNav = document.getElementById("headerNav");
  const backToTopBtn = document.getElementById("backTopBtn");
  let scrollTicking = false;

  const updateScrollUi = () => {
    scrollTicking = false;
    const scrollPosition = window.scrollY || document.documentElement.scrollTop;

    // Sticky Navbar Toggle
    if (headerNav) {
      if (scrollPosition > 160) {
        headerNav.classList.add("is-sticky");
      } else {
        headerNav.classList.remove("is-sticky");
      }
    }

    // Back to Top Button Toggle
    if (backToTopBtn) {
      if (scrollPosition > 450) {
        backToTopBtn.classList.add("show");
      } else {
        backToTopBtn.classList.remove("show");
      }
    }
  };

  window.addEventListener(
    "scroll",
    function () {
      if (!scrollTicking) {
        scrollTicking = true;
        requestAnimationFrame(updateScrollUi);
      }
    },
    { passive: true }
  );

  /* ==========================================================================
     2. BOOTSTRAP 5 HERO SLIDER (CAROUSEL) WITH STATIC IMAGES
     Uses Bootstrap 5's Carousel API with cross-fade transition and custom
     arrows. The user requested static images instead of video backgrounds.
     ========================================================================== */
  const heroCarouselElement = document.getElementById("heroCarousel");

  if (heroCarouselElement && typeof bootstrap !== "undefined") {
    // Initialize Bootstrap 5 Carousel
    new bootstrap.Carousel(heroCarouselElement, {
      interval: 6000, // 6 seconds per slide
      pause: "hover", // Pauses autoplay when mouse hovers over slide
      ride: "carousel", // Autoplays on page load
      touch: true, // Enables swipe on touch-screen devices
      wrap: true, // Loops continuously
    });

    // Re-trigger heading animation on each slide change
    heroCarouselElement.addEventListener("slide.bs.carousel", function (event) {
      const activeSlide = event.relatedTarget;
      const title = activeSlide.querySelector(".hero-title");
      if (title) {
        title.style.animation = "none";
        // Trigger DOM reflow to restart CSS animation
        void title.offsetWidth;
        title.style.animation = "fadeInUp 0.8s ease forwards";
      }
    });
  }

  /* ==========================================================================
     3. FULLSCREEN SEARCH MODAL CONTROLS
     Opens a sleek backdrop when the search magnifying glass icon is clicked.
     Can be dismissed via the close button (×) or the Escape key.
     ========================================================================== */
  const searchModal = document.getElementById("searchModal");
  const searchOpenBtn = document.getElementById("searchOpenBtn");
  const searchCloseBtn = document.getElementById("searchCloseBtn");
  const searchInput = document.getElementById("searchInput");

  function openSearch() {
    if (searchModal) {
      searchModal.classList.add("is-open");
      document.body.style.overflow = "hidden"; // Prevent background scroll
      if (searchInput) {
        setTimeout(() => searchInput.focus(), 300);
      }
    }
  }

  function closeSearch() {
    if (searchModal) {
      searchModal.classList.remove("is-open");
      document.body.style.overflow = ""; // Restore background scroll
    }
  }

  if (searchOpenBtn) searchOpenBtn.addEventListener("click", openSearch);
  if (searchCloseBtn) searchCloseBtn.addEventListener("click", closeSearch);

  // Close search with ESC key
  document.addEventListener("keydown", function (e) {
    if (
      e.key === "Escape" &&
      searchModal &&
      searchModal.classList.contains("is-open")
    ) {
      closeSearch();
    }
  });

  /* ==========================================================================
     5. MOBILE OFFCANVAS DRAWER & NESTED ACCORDION DROPDOWNS
     Provides a clean slide-out menu on tablets & mobile phones.
     ========================================================================== */
  const mobileOffcanvas = document.getElementById("mobileOffcanvas");
  const mobileOverlay = document.getElementById("mobileOverlay");
  const mobileToggleBtn = document.getElementById("mobileToggleBtn");
  const mobileCloseBtn = document.getElementById("mobileCloseBtn");

  function openMobileMenu() {
    if (mobileOffcanvas && mobileOverlay) {
      mobileOffcanvas.removeAttribute("inert");
      mobileOffcanvas.setAttribute("aria-hidden", "false");
      mobileOffcanvas.classList.add("is-open");
      mobileOverlay.classList.add("is-open");
      document.body.style.overflow = "hidden";
    }
  }

  function closeMobileMenu() {
    if (mobileOffcanvas && mobileOverlay) {
      mobileOffcanvas.classList.remove("is-open");
      mobileOverlay.classList.remove("is-open");
      mobileOffcanvas.setAttribute("aria-hidden", "true");
      mobileOffcanvas.setAttribute("inert", "");
      document.body.style.overflow = "";
    }
  }

  if (mobileToggleBtn)
    mobileToggleBtn.addEventListener("click", openMobileMenu);
  if (mobileCloseBtn) mobileCloseBtn.addEventListener("click", closeMobileMenu);
  if (mobileOverlay) mobileOverlay.addEventListener("click", closeMobileMenu);

  // Mobile submenu accordion toggle
  const mobileDropdownTriggers = document.querySelectorAll(
    ".mobile-dropdown-toggle",
  );
  mobileDropdownTriggers.forEach(function (trigger) {
    trigger.addEventListener("click", function (e) {
      e.preventDefault();
      const parentLi = this.parentElement;
      const targetSubmenu = parentLi.querySelector(".mobile-submenu");
      const chevronIcon = this.querySelector("i");

      if (targetSubmenu) {
        const isExpanded = targetSubmenu.classList.toggle("show");
        this.setAttribute("aria-expanded", isExpanded ? "true" : "false");
        if (chevronIcon) {
          chevronIcon.style.transform = isExpanded
            ? "rotate(180deg)"
            : "rotate(0deg)";
        }
      }
    });
  });

  /* ==========================================================================
     6. ANIMATED NUMBER COUNTERS (INTERSECTION OBSERVER)
     Counts up figures when elements scroll into view (e.g. 12+ Years Experience).
     ========================================================================== */
  const counterElements = document.querySelectorAll(".counter-value");

  if ("IntersectionObserver" in window && counterElements.length > 0) {
    const observer = new IntersectionObserver(
      function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            const target = entry.target;
            const countTo = parseInt(target.getAttribute("data-count"), 10);
            const duration = 1800; // 1.8 seconds animation
            const stepTime = 30;
            const totalSteps = duration / stepTime;
            let currentStep = 0;

            const timer = setInterval(function () {
              currentStep++;
              const progress = currentStep / totalSteps;
              const currentVal = Math.round(countTo * progress);
              target.textContent =
                currentVal < 10 && countTo >= 10
                  ? "0" + currentVal
                  : currentVal;

              if (currentStep >= totalSteps) {
                target.textContent = countTo;
                clearInterval(timer);
              }
            }, stepTime);

            obs.unobserve(target); // Only animate once
          }
        });
      },
      { threshold: 0.3 },
    );

    counterElements.forEach((el) => observer.observe(el));
  }

  /* ==========================================================================
     7. BACK-TO-TOP BUTTON SMOOTH SCROLL
     Returns user smoothly to top of webpage when clicked.
     ========================================================================== */
  if (backToTopBtn) {
    backToTopBtn.addEventListener("click", function (e) {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }

  /* ==========================================================================
     7. BOOKING FILTER FORM HELPER
     Sets sensible minimum departure date without overriding user selection,
     and allows native GET submission to /tours.
     ========================================================================== */
  const datePickerInput = document.getElementById("departureDatePicker");
  const tomorrow = new Date();
  tomorrow.setHours(0, 0, 0, 0);
  tomorrow.setDate(tomorrow.getDate() + 1);
  const formatIso = (d) => {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    return `${y}-${m}-${day}`;
  };
  const formatDisplay = (iso) => {
    const parts = iso.split("-");
    if (parts.length !== 3) return iso;
    const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
    return d.toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" });
  };
  const minDateIso = formatIso(tomorrow);

  if (datePickerInput) {
    datePickerInput.min = minDateIso;
    if (!datePickerInput.value) {
      datePickerInput.value = minDateIso;
    }
  }

  /* Custom Styled Dropdowns & Calendar for Hero Search Bar (batched + scheduled after first frame) */
  const heroForm = document.getElementById("heroBookingForm");
  const initBookingDropdowns = () => {
    if (!heroForm) return;
    const selects = heroForm.querySelectorAll("select");
    const allDropdowns = [];

    const closeAllDropdowns = () => {
      allDropdowns.forEach(function (d) {
        d.classList.remove("is-open");
        const btn = d.querySelector(".booking-dropdown-trigger");
        if (btn) btn.setAttribute("aria-expanded", "false");
      });
    };

    selects.forEach(function (select) {
      select.classList.add("booking-select-native");

      const wrapper = document.createElement("div");
      wrapper.className = "booking-dropdown";

      const trigger = document.createElement("button");
      trigger.type = "button";
      trigger.className = "booking-dropdown-trigger";
      trigger.setAttribute("aria-haspopup", "listbox");
      trigger.setAttribute("aria-expanded", "false");

      const triggerText = document.createElement("span");
      triggerText.className = "trigger-text";
      const selectedOption = select.options[select.selectedIndex];
      triggerText.textContent = selectedOption ? selectedOption.textContent.trim() : "";

      const chevron = document.createElement("i");
      chevron.className = "fas fa-chevron-down";

      trigger.appendChild(triggerText);
      trigger.appendChild(chevron);

      const menu = document.createElement("ul");
      menu.className = "booking-dropdown-menu";
      menu.setAttribute("role", "listbox");

      const frag = document.createDocumentFragment();
      Array.from(select.options).forEach(function (opt, idx) {
        const item = document.createElement("li");
        item.className = "booking-dropdown-item" + (idx === select.selectedIndex ? " is-selected" : "");
        item.setAttribute("role", "option");
        item.dataset.value = opt.value;

        const labelSpan = document.createElement("span");
        labelSpan.textContent = opt.textContent.trim();

        const checkIcon = document.createElement("i");
        checkIcon.className = "fas fa-check check-icon";

        item.appendChild(labelSpan);
        item.appendChild(checkIcon);

        item.addEventListener("click", function (e) {
          e.stopPropagation();
          select.value = opt.value;
          triggerText.textContent = opt.textContent.trim();
          menu.querySelectorAll(".booking-dropdown-item").forEach(function (el) {
            el.classList.remove("is-selected");
          });
          item.classList.add("is-selected");
          closeAllDropdowns();
          select.dispatchEvent(new Event("change", { bubbles: true }));
        });

        frag.appendChild(item);
      });
      menu.appendChild(frag);

      trigger.addEventListener("click", function (e) {
        e.stopPropagation();
        const isOpen = wrapper.classList.contains("is-open");
        closeAllDropdowns();
        if (!isOpen) {
          wrapper.classList.add("is-open");
          trigger.setAttribute("aria-expanded", "true");
        }
      });

      wrapper.appendChild(trigger);
      wrapper.appendChild(menu);
      select.parentNode.insertBefore(wrapper, select.nextSibling);
      allDropdowns.push(wrapper);
    });

    /* Custom Calendar for Departure Date */
    if (datePickerInput) {
      datePickerInput.classList.add("booking-select-native");

      const calWrapper = document.createElement("div");
      calWrapper.className = "booking-dropdown";

      const calTrigger = document.createElement("button");
      calTrigger.type = "button";
      calTrigger.className = "booking-dropdown-trigger";
      calTrigger.setAttribute("aria-haspopup", "dialog");
      calTrigger.setAttribute("aria-expanded", "false");

      const calText = document.createElement("span");
      calText.className = "trigger-text";
      calText.textContent = formatDisplay(datePickerInput.value || minDateIso);

      const calIcon = document.createElement("i");
      calIcon.className = "far fa-calendar-alt";

      calTrigger.appendChild(calText);
      calTrigger.appendChild(calIcon);

      const calMenu = document.createElement("div");
      calMenu.className = "booking-dropdown-menu booking-calendar-menu";
      calMenu.addEventListener("click", function (e) {
        e.stopPropagation();
      });

      const initParts = (datePickerInput.value || minDateIso).split("-");
      let viewYear = Number(initParts[0]);
      let viewMonth = Number(initParts[1]) - 1;

      const renderCalendar = () => {
        calMenu.innerHTML = "";

        const header = document.createElement("div");
        header.className = "booking-cal-header";

        const prevBtn = document.createElement("button");
        prevBtn.type = "button";
        prevBtn.className = "booking-cal-nav";
        prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
        const isMinMonth =
          viewYear < tomorrow.getFullYear() ||
          (viewYear === tomorrow.getFullYear() && viewMonth <= tomorrow.getMonth());
        prevBtn.disabled = isMinMonth;
        prevBtn.addEventListener("click", function () {
          viewMonth--;
          if (viewMonth < 0) {
            viewMonth = 11;
            viewYear--;
          }
          renderCalendar();
        });

        const title = document.createElement("span");
        title.className = "booking-cal-title";
        title.textContent = new Date(viewYear, viewMonth, 1).toLocaleDateString("en-US", {
          month: "long",
          year: "numeric",
        });

        const nextBtn = document.createElement("button");
        nextBtn.type = "button";
        nextBtn.className = "booking-cal-nav";
        nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
        nextBtn.addEventListener("click", function () {
          viewMonth++;
          if (viewMonth > 11) {
            viewMonth = 0;
            viewYear++;
          }
          renderCalendar();
        });

        header.appendChild(prevBtn);
        header.appendChild(title);
        header.appendChild(nextBtn);
        calMenu.appendChild(header);

        const weekdays = document.createElement("div");
        weekdays.className = "booking-cal-weekdays";
        ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"].forEach(function (wd) {
          const sp = document.createElement("span");
          sp.textContent = wd;
          weekdays.appendChild(sp);
        });
        calMenu.appendChild(weekdays);

        const daysGrid = document.createElement("div");
        daysGrid.className = "booking-cal-days";
        const firstDay = new Date(viewYear, viewMonth, 1).getDay();
        const totalDays = new Date(viewYear, viewMonth + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
          daysGrid.appendChild(document.createElement("span"));
        }

        for (let d = 1; d <= totalDays; d++) {
          const cellDate = new Date(viewYear, viewMonth, d);
          const cellIso = formatIso(cellDate);
          const dayBtn = document.createElement("button");
          dayBtn.type = "button";
          dayBtn.className = "booking-cal-day" + (cellIso === datePickerInput.value ? " is-selected" : "");
          dayBtn.textContent = String(d);
          dayBtn.disabled = cellIso < minDateIso;

          dayBtn.addEventListener("click", function () {
            datePickerInput.value = cellIso;
            calText.textContent = formatDisplay(cellIso);
            closeAllDropdowns();
          });

          daysGrid.appendChild(dayBtn);
        }

        calMenu.appendChild(daysGrid);
      };

      // Lazy-render calendar days grid on first open to avoid unneeded initial DOM nodes
      calTrigger.addEventListener("click", function (e) {
        e.stopPropagation();
        const isOpen = calWrapper.classList.contains("is-open");
        closeAllDropdowns();
        if (!isOpen) {
          renderCalendar();
          calWrapper.classList.add("is-open");
          calTrigger.setAttribute("aria-expanded", "true");
        }
      });

      calWrapper.appendChild(calTrigger);
      calWrapper.appendChild(calMenu);
      datePickerInput.parentNode.insertBefore(calWrapper, datePickerInput.nextSibling);
      allDropdowns.push(calWrapper);
    }

    document.addEventListener("click", closeAllDropdowns);
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeAllDropdowns();
    });
  };

  if (heroForm) {
    if (typeof requestAnimationFrame === "function") {
      requestAnimationFrame(initBookingDropdowns);
    } else {
      initBookingDropdowns();
    }
  }

  /* ==========================================================================
     8. PLANE CURSOR & SMOKE TRAIL EFFECT
     ========================================================================== */
  const planeSvg = document.getElementById("plane-cursor-svg");
  const cursorToggle = document.getElementById("cursor-effect-toggle");
  if (planeSvg && cursorToggle) {
    let smokePool = [];
    let rafId = null;
    let isEnabled = localStorage.getItem("plane_cursor_enabled") === "true";
    cursorToggle.checked = isEnabled;
    planeSvg.style.display = isEnabled ? "block" : "none";

    let winW = 0;
    let winH = 0;
    let mouseX = 0;
    let mouseY = 0;
    let planeX = 0;
    let planeY = 0;
    let dimsReady = false;
    let planeAngle = 0;
    let frameCount = 0;
    let isFollowing = false;
    let autoAngle = 0;
    let idleTimer = null;

    const syncPlaneDims = () => {
      winW = window.innerWidth;
      winH = window.innerHeight;
      if (!dimsReady) {
        mouseX = planeX = winW / 2;
        mouseY = planeY = winH / 2;
        dimsReady = true;
      }
    };

    const startPlaneLoop = () => {
      syncPlaneDims();
      if (!rafId) {
        rafId = requestAnimationFrame(loop);
      }
    };

    const stopPlaneLoop = () => {
      if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
    };

    window.addEventListener(
      "resize",
      () => {
        if (isEnabled) syncPlaneDims();
      },
      { passive: true }
    );

    cursorToggle.addEventListener("change", function () {
      isEnabled = this.checked;
      localStorage.setItem("plane_cursor_enabled", isEnabled);
      if (isEnabled) {
        planeSvg.style.display = "block";
        startPlaneLoop();
      } else {
        planeSvg.style.display = "none";
        smokePool.forEach((p) => {
          if (p.el) p.el.remove();
        });
        smokePool = [];
        stopPlaneLoop();
      }
    });

    document.addEventListener("mousemove", function (e) {
      mouseX = e.clientX;
      mouseY = e.clientY;
      isFollowing = true;
      clearTimeout(idleTimer);
      idleTimer = setTimeout(function () {
        isFollowing = false;
      }, 2000);
    });

    document.addEventListener("mouseleave", function () {
      isFollowing = false;
    });

    function spawnSmoke(x, y, angle) {
      if (!isEnabled) return;
      for (let i = 0; i < 3; i++) {
        const el = document.createElement("div");
        el.className = "plane-cursor-smoke";
        const sz = 6 + Math.random() * 10;
        const offset = (Math.random() - 0.5) * 8;
        const tailX = x - Math.cos(angle) * 28 + Math.sin(angle) * offset;
        const tailY = y - Math.sin(angle) * 28 - Math.cos(angle) * offset;
        el.style.cssText =
          "width:" + sz + "px;height:" + sz + "px;left:" + tailX + "px;top:" + tailY + "px;opacity:0.7;transform:translate(-50%,-50%)";
        document.body.appendChild(el);
        smokePool.push({
          el: el,
          x: tailX,
          y: tailY,
          vx: -Math.cos(angle) * 0.4 + (Math.random() - 0.5) * 0.5,
          vy: -Math.sin(angle) * 0.4 + (Math.random() - 0.5) * 0.5,
          life: 1.0,
          decay: 0.012 + Math.random() * 0.01,
          sz: sz,
        });
      }
    }

    function updateSmoke() {
      smokePool = smokePool.filter(function (p) {
        p.life -= p.decay;
        p.x += p.vx;
        p.y += p.vy;
        const newSz = p.sz * (0.95 + p.life * 0.08);
        p.el.style.left = p.x + "px";
        p.el.style.top = p.y + "px";
        p.el.style.opacity = p.life * 0.55;
        p.el.style.width = newSz + "px";
        p.el.style.height = newSz + "px";
        if (p.life <= 0) {
          p.el.remove();
          return false;
        }
        return true;
      });
    }

    function loop() {
      frameCount++;

      if (isEnabled) {
        if (isFollowing) {
          const dx = mouseX - planeX;
          const dy = mouseY - planeY;
          const dist = Math.sqrt(dx * dx + dy * dy);
          if (dist > 2) {
            const speed = Math.min(dist * 0.16, 18);
            planeX += (dx / dist) * speed;
            planeY += (dy / dist) * speed;
            planeAngle = Math.atan2(dy, dx);
          }
        } else {
          autoAngle += 0.014;
          const cx = winW / 2;
          const cy = winH / 2;
          const rx = winW * 0.3;
          const ry = winH * 0.25;
          const tx = cx + Math.cos(autoAngle) * rx;
          const ty = cy + Math.sin(autoAngle) * ry;
          const adx = tx - planeX;
          const ady = ty - planeY;
          planeX += adx * 0.09;
          planeY += ady * 0.09;
          planeAngle = Math.atan2(ady, adx);
        }

        planeX = Math.max(30, Math.min(winW - 30, planeX));
        planeY = Math.max(30, Math.min(winH - 30, planeY));

        const deg = (planeAngle * 180) / Math.PI;
        const flipY = Math.abs(deg) > 90 ? "scale(1,-1)" : "";
        planeSvg.style.left = planeX - 27 + "px";
        planeSvg.style.top = planeY - 27 + "px";
        planeSvg.style.transform = "rotate(" + deg + "deg) " + flipY;

        if (frameCount % 2 === 0) spawnSmoke(planeX, planeY, planeAngle);
      }

      updateSmoke();
      if (isEnabled || smokePool.length > 0) {
        rafId = requestAnimationFrame(loop);
      } else {
        rafId = null;
      }
    }

    if (isEnabled) {
      startPlaneLoop();
    }
  }

  /* ==========================================================================
     11. TRAVEL AI ASSISTANT (GEMINI-POWERED FLOATING CHATBOT)
     ========================================================================== */
  const chatTrigger = document.getElementById("chat-icon");
  const chatWindow = document.getElementById("chat-window");
  const closeChatBtn = document.getElementById("close-chat");
  const resetChatBtn = document.getElementById("reset-chat");
  const chatBody = document.getElementById("chat-body");
  const chatForm = document.getElementById("chat-form");
  const chatInput = document.getElementById("chat-input");
  const sendChatBtn = document.getElementById("send-chat");
  const quickPromptsBox = document.getElementById("chat-quick-prompts");
  const chatStatusText = document.getElementById("chat-status-text");
  const chatSubtitle = chatStatusText ? chatStatusText.closest(".chat-subtitle") : null;

  if (chatTrigger && chatWindow && chatBody && chatForm && chatInput && sendChatBtn) {
    const endpoint = chatWindow.dataset.endpoint || "/travel-ai/ask";
    const historyUrl = chatWindow.dataset.historyUrl || "/travel-ai/history";
    const clearUrl = chatWindow.dataset.clearUrl || "/travel-ai/history";
    const isAuthenticated = chatWindow.dataset.authenticated === "1";
    const csrfToken =
      (document.querySelector('meta[name="csrf-token"]') &&
        document.querySelector('meta[name="csrf-token"]').getAttribute("content")) ||
      chatWindow.dataset.csrf ||
      "";
    const STORAGE_KEY = "bt_travel_ai_history";
    const FETCH_TIMEOUT_MS = 25000;
    let chatHistory = [];
    let isSending = false;
    let hasUserInteracted = false;
    let historyLoaded = false;
    let activeRequestId = 0;
    let activeAbortController = null;
    let activeStreamCleanup = null;

    const defaultStatusLabel =
      (chatStatusText && chatStatusText.textContent.trim()) ||
      (chatWindow.dataset.brand ? `${chatWindow.dataset.brand} Guide` : "Travel AI Guide");

    const setTypingStatus = (typing) => {
      if (chatStatusText) {
        chatStatusText.textContent = typing ? "typing..." : defaultStatusLabel;
      }
      if (chatSubtitle) {
        chatSubtitle.classList.toggle("is-typing", typing);
      }
    };

    const escapeHtml = (str) =>
      String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");

    const sanitizeChatUrl = (url) => {
      const trimmed = String(url || "").trim();
      if (/^https?:\/\//i.test(trimmed)) return trimmed;
      if (trimmed.startsWith("/") && !trimmed.startsWith("//")) return trimmed;
      return "#";
    };

    const buildChatAnchor = (url, label, isPill = false) => {
      const safeUrl = escapeHtml(sanitizeChatUrl(url));
      const isExternal = /^https?:\/\//i.test(url);
      const extraAttrs = isExternal ? ' target="_blank" rel="noopener noreferrer"' : "";
      const classAttr = isPill ? ' class="ai-inline-pill"' : "";
      return `<a href="${safeUrl}"${classAttr}${extraAttrs}>${label}</a>`;
    };

    const formatInlineMarkdown = (escapedLine, hasStructuredUI, anchors, codes) => {
      let line = escapedLine;
      line = line.replace(/`([^`\n]+)`/g, (_, code) => {
        const token = `__AI_CODE_${codes.length}__`;
        codes.push(`<code>${code}</code>`);
        return token;
      });
      line = line.replace(
        /\[([^\]]+)\]\((https?:\/\/[^\s)]+|\/[a-zA-Z0-9\-_\/?=&%+#]+)\)/g,
        (_, label, url) => {
          const token = `__AI_LINK_${anchors.length}__`;
          anchors.push(buildChatAnchor(url, label, hasStructuredUI));
          return token;
        }
      );
      if (!hasStructuredUI) {
        line = line.replace(
          /(^|[\s(>])((?:https?:\/\/[^\s<)]+|\/(?:tours|destinations|blog|archive|services|about|about-bangladesh|about-japan|about-partners|tailor-made-package|tourist-attractions|gallery|contact|faq|my-bookings)(?:\/[a-zA-Z0-9\-_]+)*(?:\?[a-zA-Z0-9\-_=&%+]+)?(?:#[a-zA-Z0-9\-_]+)?))/g,
          (_, prefix, url) => `${prefix}${buildChatAnchor(url, url)}`
        );
      }
      line = line.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
      line = line.replace(/(^|[\s(>])\*([^*\n]+?)\*(?=[\s.,!?;:)<]|$)/g, "$1<em>$2</em>");
      return line;
    };

    const formatAiText = (rawText, hasStructuredUI = false) => {
      const anchors = [];
      const codes = [];
      let cleanedText = String(rawText || "");
      if (hasStructuredUI) {
        cleanedText = cleanedText
          .replace(/\s*\(\s*\/[a-zA-Z0-9\-_\/]+(?:\s*\|\s*\/[a-zA-Z0-9\-_\/]+)+\s*\)/g, "")
          .replace(/\s*→\s*\/(?:tours|destinations|services|tailor-made-package|contact|my-bookings|faq)(?:\/[a-zA-Z0-9\-_]+)*/g, "")
          .replace(/\s*\(\/(?:tours|destinations|services|tailor-made-package|contact|my-bookings|faq)(?:\/[a-zA-Z0-9\-_]+)*\)/g, "");
      }

      const lines = cleanedText.trim().split(/\r?\n/);
      const htmlBlocks = [];
      let listItems = [];

      const flushList = () => {
        if (listItems.length > 0) {
          htmlBlocks.push(`<ul class="ai-msg-list">${listItems.join("")}</ul>`);
          listItems = [];
        }
      };

      lines.forEach((rawLine) => {
        const trimmed = rawLine.trim();
        const bulletMatch = trimmed.match(/^(?:[-*•])\s+(.+)$/);
        if (bulletMatch) {
          const itemHtml = formatInlineMarkdown(escapeHtml(bulletMatch[1]), hasStructuredUI, anchors, codes);
          listItems.push(`<li>${itemHtml}</li>`);
          return;
        }

        flushList();

        if (trimmed === "") {
          htmlBlocks.push("");
          return;
        }

        const headingMatch = trimmed.match(/^#{1,3}\s+(.+)$/);
        if (headingMatch) {
          const headingHtml = formatInlineMarkdown(escapeHtml(headingMatch[1]), hasStructuredUI, anchors, codes);
          htmlBlocks.push(`<div class="ai-msg-heading">${headingHtml}</div>`);
          return;
        }

        htmlBlocks.push(formatInlineMarkdown(escapeHtml(rawLine), hasStructuredUI, anchors, codes));
      });

      flushList();

      let safe = "";
      htmlBlocks.forEach((block, idx) => {
        if (block === "") {
          if (idx > 0 && htmlBlocks[idx - 1] !== "" && !htmlBlocks[idx - 1].startsWith("<ul") && !htmlBlocks[idx - 1].startsWith("<div")) {
            safe += "<br>";
          }
          return;
        }
        const isTagBlock = block.startsWith("<ul") || block.startsWith("<div");
        const prev = idx > 0 ? htmlBlocks[idx - 1] : null;
        const prevIsTagBlock = prev !== null && (prev.startsWith("<ul") || prev.startsWith("<div"));
        if (safe !== "" && !isTagBlock && !prevIsTagBlock) {
          safe += "<br>";
        }
        safe += block;
      });

      anchors.forEach((html, idx) => {
        safe = safe.replace(`__AI_LINK_${idx}__`, html);
      });
      codes.forEach((html, idx) => {
        safe = safe.replace(`__AI_CODE_${idx}__`, html);
      });
      return safe;
    };

    const buildSourceNotice = (source) => {
      if (source !== "fallback") return null;
      const badge = document.createElement("div");
      badge.className = "ai-source-badge ai-source-badge--fallback";
      badge.innerHTML = '<i class="fas fa-book-open" aria-hidden="true"></i> <span>Quick Catalog Guide (AI offline)</span>';
      return badge;
    };

    const buildRichAttachments = (cards, actions) => {
      const hasCards = Array.isArray(cards) && cards.length > 0;
      const hasActions = Array.isArray(actions) && actions.length > 0;
      if (!hasCards && !hasActions) return null;

      const wrapper = document.createElement("div");
      wrapper.className = "ai-attachments";

      if (hasCards) {
        const stack = document.createElement("div");
        stack.className = "ai-cards-stack";

        cards.forEach((card) => {
          if (!card || !card.title) return;
          const cardEl = document.createElement("div");
          const cardType = ["tour", "destination", "service"].includes(card.type) ? card.type : "tour";
          cardEl.className = `ai-rec-card ai-rec-card--${cardType}`;

          const badgeIcon =
            cardType === "destination"
              ? "fas fa-map-marker-alt"
              : cardType === "service"
                ? "fas fa-concierge-bell"
                : "fas fa-suitcase-rolling";

          const safeTitle = escapeHtml(card.title);
          const safeBadge = escapeHtml(card.badge || "Recommended");
          const safeMeta = card.meta ? `<span class="ai-rec-meta">${escapeHtml(card.meta)}</span>` : "";
          const safePrice = card.price ? `<div class="ai-rec-price">${escapeHtml(card.price)}</div>` : "";
          const safeSummary = card.summary ? `<div class="ai-rec-summary">${escapeHtml(card.summary)}</div>` : "";
          const safeUrl = escapeHtml(sanitizeChatUrl(card.url || "/tours"));
          const safeBookUrl = escapeHtml(sanitizeChatUrl(card.book_url || card.url || "/contact"));

          let btnsHtml = "";
          if (cardType === "tour") {
            btnsHtml = `
              <a href="${safeUrl}" class="ai-card-btn ai-card-btn--outline">View Details</a>
              <a href="${safeBookUrl}" class="ai-card-btn ai-card-btn--primary"><i class="fas fa-calendar-check" aria-hidden="true"></i> Book Now</a>
            `;
          } else if (cardType === "service") {
            btnsHtml = `
              <a href="${safeUrl}" class="ai-card-btn ai-card-btn--outline">Explore Service</a>
              <a href="${safeBookUrl}" class="ai-card-btn ai-card-btn--primary">Request Service</a>
            `;
          } else {
            btnsHtml = `
              <a href="${safeUrl}" class="ai-card-btn ai-card-btn--primary">Explore Destination <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            `;
          }

          cardEl.innerHTML = `
            <div class="ai-rec-card-top">
              <span class="ai-rec-badge"><i class="${badgeIcon}" aria-hidden="true"></i> ${safeBadge}</span>
              ${safeMeta}
            </div>
            <div class="ai-rec-title">${safeTitle}</div>
            ${safePrice}
            ${safeSummary}
            <div class="ai-rec-btns">${btnsHtml}</div>
          `;
          stack.appendChild(cardEl);
        });

        if (stack.children.length > 0) {
          wrapper.appendChild(stack);
        }
      }

      if (hasActions) {
        const row = document.createElement("div");
        row.className = "ai-action-row";

        actions.forEach((act) => {
          if (!act || !act.label || !act.url) return;
          const a = document.createElement("a");
          const variant = ["primary", "outline", "whatsapp"].includes(act.variant) ? act.variant : "outline";
          a.className = `ai-action-btn ai-action-btn--${variant}`;
          a.href = sanitizeChatUrl(act.url);
          if (act.external || /^https?:\/\//i.test(act.url)) {
            a.target = "_blank";
            a.rel = "noopener noreferrer";
          }
          const iconClass = escapeHtml(act.icon || "fas fa-arrow-right");
          a.innerHTML = `<i class="${iconClass}" aria-hidden="true"></i> <span>${escapeHtml(act.label)}</span>`;
          row.appendChild(a);
        });

        if (row.children.length > 0) {
          wrapper.appendChild(row);
        }
      }

      return wrapper.children.length > 0 ? wrapper : null;
    };

    const scrollToBottom = () => {
      chatBody.scrollTop = chatBody.scrollHeight;
    };

    const appendMessage = (role, text, cards = [], actions = [], displayText = null, source = "gemini", isError = false) => {
      const msgDiv = document.createElement("div");
      msgDiv.className = role === "user" ? "user-msg" : "ai-msg";
      if (role === "user") {
        msgDiv.textContent = text;
      } else {
        const hasStructured =
          (Array.isArray(cards) && cards.length > 0) || (Array.isArray(actions) && actions.length > 0);
        if (hasStructured) {
          msgDiv.classList.add("ai-msg--rich");
        }
        if (isError) {
          msgDiv.classList.add("ai-msg--error");
        }
        const sourceBadge = isError ? null : buildSourceNotice(source);
        if (sourceBadge) {
          msgDiv.appendChild(sourceBadge);
        }
        const bodyText = typeof displayText === "string" && displayText.trim() !== "" ? displayText : text;
        const contentSpan = document.createElement("div");
        contentSpan.className = "ai-msg-content";
        contentSpan.innerHTML = formatAiText(bodyText, hasStructured);
        msgDiv.appendChild(contentSpan);
        const attachments = buildRichAttachments(cards, actions);
        if (attachments) {
          msgDiv.appendChild(attachments);
        }
      }
      chatBody.appendChild(msgDiv);
      scrollToBottom();
      return msgDiv;
    };

    const saveHistory = () => {
      if (isAuthenticated) return;
      try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(chatHistory.slice(-12)));
      } catch (_) {}
    };

    const renderHistoryMessages = (items) => {
      if (!Array.isArray(items) || items.length === 0) return;
      chatHistory = items;
      if (quickPromptsBox) quickPromptsBox.style.display = "none";
      chatBody.querySelectorAll(".ai-msg:not(:first-child), .user-msg").forEach((el) => el.remove());
      chatHistory.forEach((item) => {
        if (item && (item.role === "user" || item.role === "model") && item.text) {
          appendMessage(
            item.role,
            item.text,
            item.cards || [],
            item.actions || [],
            item.display_text || null,
            item.source || "gemini"
          );
        }
      });
    };

    const fetchServerHistory = async (timeoutMs = 8000) => {
      const controller = typeof AbortController !== "undefined" ? new AbortController() : null;
      const timer = controller ? setTimeout(() => controller.abort(), timeoutMs) : null;
      try {
        const res = await fetch(historyUrl, {
          headers: { Accept: "application/json" },
          signal: controller ? controller.signal : undefined,
        });
        if (!res.ok) return null;
        const data = await res.json();
        return data && Array.isArray(data.messages) ? data.messages : null;
      } catch (_) {
        return null;
      } finally {
        if (timer) clearTimeout(timer);
      }
    };

    const loadHistory = async () => {
      if (isAuthenticated) {
        try {
          const serverMessages = await fetchServerHistory();
          if (!hasUserInteracted && !historyLoaded && serverMessages && serverMessages.length > 0) {
            historyLoaded = true;
            renderHistoryMessages(serverMessages);
          }
        } catch (_) {}
        return;
      }

      try {
        const raw = sessionStorage.getItem(STORAGE_KEY);
        if (raw) {
          const parsed = JSON.parse(raw);
          if (!hasUserInteracted && !historyLoaded && Array.isArray(parsed) && parsed.length > 0) {
            historyLoaded = true;
            renderHistoryMessages(parsed);
            return;
          }
        }
      } catch (_) {}

      const guestMessages = await fetchServerHistory();
      if (!hasUserInteracted && !historyLoaded && guestMessages && guestMessages.length > 0) {
        historyLoaded = true;
        renderHistoryMessages(guestMessages);
        saveHistory();
      }
    };

    const toggleChat = (open) => {
      const shouldOpen = typeof open === "boolean" ? open : !chatWindow.classList.contains("open");
      chatWindow.classList.toggle("open", shouldOpen);
      chatWindow.setAttribute("aria-hidden", shouldOpen ? "false" : "true");
      chatTrigger.setAttribute("aria-expanded", shouldOpen ? "true" : "false");
      if (shouldOpen) {
        scrollToBottom();
        setTimeout(() => chatInput.focus(), 80);
      }
    };

    const streamAiMessage = (fullText, cards = [], actions = [], source = "gemini") =>
      new Promise((resolve) => {
        const hasStructured =
          (Array.isArray(cards) && cards.length > 0) || (Array.isArray(actions) && actions.length > 0);
        const msgDiv = document.createElement("div");
        msgDiv.className = hasStructured ? "ai-msg ai-msg--rich" : "ai-msg";

        const sourceBadge = buildSourceNotice(source);
        if (sourceBadge) {
          msgDiv.appendChild(sourceBadge);
        }

        const contentSpan = document.createElement("div");
        contentSpan.className = "ai-msg-content";
        msgDiv.appendChild(contentSpan);
        chatBody.appendChild(msgDiv);

        // Stream plain words progressively to avoid broken Markdown flicker, then apply rich formatting at completion
        const cleanText = String(fullText || "");
        const tokens = cleanText.split(/(\s+)/);
        const total = tokens.length;
        const stepSize = total > 140 ? 4 : total > 70 ? 2 : 1;
        let idx = 0;
        let timerId = null;
        let settled = false;

        const finish = (cancelled = false) => {
          if (settled) return;
          settled = true;
          if (timerId) {
            clearTimeout(timerId);
            timerId = null;
          }
          if (activeStreamCleanup === cancelStream) {
            activeStreamCleanup = null;
          }
          if (!cancelled) {
            try {
              contentSpan.innerHTML = formatAiText(cleanText, hasStructured);
              const attachments = buildRichAttachments(cards, actions);
              if (attachments) {
                msgDiv.appendChild(attachments);
              }
            } catch (_) {
              contentSpan.textContent = cleanText;
            }
            scrollToBottom();
          }
          resolve(msgDiv);
        };

        const cancelStream = () => finish(true);
        activeStreamCleanup = cancelStream;

        const tick = () => {
          if (settled) return;
          try {
            idx = Math.min(idx + stepSize, total);
            if (idx < total) {
              const partial = tokens.slice(0, idx).join("");
              contentSpan.innerHTML =
                escapeHtml(partial).replace(/\n/g, "<br>") + '<span class="ai-typing-cursor"></span>';
              scrollToBottom();
              timerId = setTimeout(tick, 22);
            } else {
              finish(false);
            }
          } catch (_) {
            finish(false);
          }
        };

        tick();
      });

    const sendQuestion = async (questionText) => {
      const clean = String(questionText || "").trim();
      if (!clean || isSending) return;

      const requestId = ++activeRequestId;
      hasUserInteracted = true;
      isSending = true;
      sendChatBtn.disabled = true;
      setTypingStatus(true);
      if (quickPromptsBox) quickPromptsBox.style.display = "none";

      appendMessage("user", clean);
      chatInput.value = "";

      const typingEl = document.createElement("div");
      typingEl.className = "ai-msg ai-typing";
      typingEl.innerHTML = "<span></span><span></span><span></span>";
      chatBody.appendChild(typingEl);
      scrollToBottom();

      const controller = typeof AbortController !== "undefined" ? new AbortController() : null;
      activeAbortController = controller;
      const timeoutId = controller ? setTimeout(() => controller.abort(), FETCH_TIMEOUT_MS) : null;

      try {
        const res = await fetch(endpoint, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            "X-CSRF-TOKEN": csrfToken,
          },
          signal: controller ? controller.signal : undefined,
          body: JSON.stringify({
            message: clean,
            current_page: window.location.pathname,
            history: chatHistory.slice(-8),
          }),
        });

        let data = null;
        try {
          data = await res.json();
        } catch (_) {
          data = null;
        }

        typingEl.remove();
        if (requestId !== activeRequestId) return;

        if (!res.ok) {
          let errText =
            "The assistant ran into a temporary issue. Please try again in a moment, or reach us at /contact.";
          if (res.status === 419) {
            errText = "Your session has expired. Please refresh the page and send your message again.";
          } else if (res.status === 429) {
            errText = "You are sending messages too quickly. Please wait a few seconds and try again.";
          } else if (res.status === 422 && data && typeof data.message === "string" && data.message.trim() !== "") {
            errText = data.message.trim();
          }
          appendMessage("model", errText, [], [], null, "error", true);
          return;
        }

        const reply = data && typeof data.reply === "string" ? data.reply.trim() : "";
        if (!reply) {
          appendMessage(
            "model",
            "Sorry, I could not generate a response right now. Please try again or reach us at /contact.",
            [],
            [],
            null,
            "error",
            true
          );
          return;
        }

        const displayText =
          data && typeof data.display_text === "string" && data.display_text.trim() !== ""
            ? data.display_text
            : reply;
        const cards = data && Array.isArray(data.cards) ? data.cards : [];
        const actions = data && Array.isArray(data.actions) ? data.actions : [];
        const source = data && data.source === "fallback" ? "fallback" : "gemini";

        await streamAiMessage(displayText, cards, actions, source);
        if (requestId !== activeRequestId) return;
        chatHistory.push({ role: "user", text: clean });
        chatHistory.push({ role: "model", text: reply, display_text: displayText, cards, actions, source });
        saveHistory();
      } catch (err) {
        typingEl.remove();
        if (requestId !== activeRequestId) return;

        if (err && err.name === "AbortError") {
          // Check if the server finished and persisted the reply just before the client timed out
          const syncedMessages = await fetchServerHistory(5000);
          if (requestId !== activeRequestId) return;
          if (syncedMessages && syncedMessages.length >= 2) {
            const lastMsg = syncedMessages[syncedMessages.length - 1];
            const prevMsg = syncedMessages[syncedMessages.length - 2];
            if (prevMsg && prevMsg.role === "user" && prevMsg.text === clean && lastMsg && lastMsg.role === "model") {
              renderHistoryMessages(syncedMessages);
              saveHistory();
              return;
            }
          }

          appendMessage(
            "model",
            "The response took too long to arrive. Please try sending your question again or reach us at /contact.",
            [],
            [],
            null,
            "error",
            true
          );
          return;
        }

        appendMessage(
          "model",
          "Connection hiccup! Please check your internet and try again, or reach our team at /contact.",
          [],
          [],
          null,
          "error",
          true
        );
      } finally {
        if (timeoutId) clearTimeout(timeoutId);
        if (activeAbortController === controller) {
          activeAbortController = null;
        }
        if (requestId === activeRequestId) {
          setTypingStatus(false);
          isSending = false;
          sendChatBtn.disabled = false;
          chatInput.focus();
        }
      }
    };

    loadHistory();

    chatTrigger.addEventListener("click", () => toggleChat());
    if (closeChatBtn) {
      closeChatBtn.addEventListener("click", () => toggleChat(false));
    }

    if (resetChatBtn) {
      resetChatBtn.addEventListener("click", async () => {
        activeRequestId++;
        if (activeStreamCleanup) {
          activeStreamCleanup();
        }
        if (activeAbortController) {
          activeAbortController.abort();
          activeAbortController = null;
        }
        setTypingStatus(false);
        isSending = false;
        sendChatBtn.disabled = false;
        chatHistory = [];
        hasUserInteracted = true;
        try {
          sessionStorage.removeItem(STORAGE_KEY);
        } catch (_) {}
        try {
          await fetch(clearUrl, {
            method: "DELETE",
            headers: {
              Accept: "application/json",
              "X-CSRF-TOKEN": csrfToken,
            },
          });
        } catch (_) {}
        chatBody.querySelectorAll(".ai-msg:not(:first-child), .user-msg").forEach((el) => el.remove());
        if (quickPromptsBox) quickPromptsBox.style.display = "flex";
      });
    }

    if (quickPromptsBox) {
      quickPromptsBox.querySelectorAll(".quick-prompt-chip").forEach((chip) => {
        chip.addEventListener("click", () => {
          const prompt = chip.getAttribute("data-prompt") || chip.textContent;
          sendQuestion(prompt);
        });
      });
    }

    chatForm.addEventListener("submit", (e) => {
      e.preventDefault();
      sendQuestion(chatInput.value);
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && chatWindow.classList.contains("open")) {
        toggleChat(false);
      }
    });
  }

  /* ==========================================================================
     12. HEADER LANGUAGE SWITCHER (EN / BN / JA via Google Translate)
     ========================================================================== */
  const langLabel = document.getElementById("currentLangLabel");
  const langOptions = document.querySelectorAll(".lang-option");
  const langNames = { en: "EN", bn: "বাংলা", ja: "日本語" };

  const getActiveLang = () => {
    const match = document.cookie.match(/(?:^|;\s*)googtrans=\/[a-z]+\/([a-z]+)/i);
    return match && langNames[match[1]] ? match[1] : "en";
  };

  const setGoogleTranslateCookie = (targetLang) => {
    const hostname = window.location.hostname;
    const hostParts = hostname.split(".");
    const isIp = /^\d+(?:\.\d+){3}$/.test(hostname);
    const rootDomain = !isIp && hostParts.length > 2 ? hostParts.slice(-2).join(".") : "";

    const domainVariants = ["", hostname, "." + hostname];
    if (rootDomain) {
      domainVariants.push(rootDomain, "." + rootDomain);
    }

    // Purge every prior googtrans cookie variant so old subdomain/host cookies never stick
    domainVariants.forEach((dom) => {
      const domainAttr = dom ? "; domain=" + dom : "";
      document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;" + domainAttr;
    });

    if (targetLang !== "en") {
      const value = "/en/" + targetLang;
      document.cookie = "googtrans=" + value + "; path=/; SameSite=Lax";
      if (!isIp && hostname !== "localhost") {
        document.cookie = "googtrans=" + value + "; path=/; domain=" + hostname + "; SameSite=Lax";
      }
    }
  };

  const syncActiveLangUi = (activeLang) => {
    if (langLabel && langLabel.textContent !== (langNames[activeLang] || "EN")) {
      langLabel.textContent = langNames[activeLang] || "EN";
    }
    langOptions.forEach((opt) => {
      const isActive = opt.getAttribute("data-lang") === activeLang;
      if (opt.classList.contains("btn")) {
        if (opt.classList.contains("btn-success") !== isActive) {
          opt.classList.toggle("btn-success", isActive);
          opt.classList.toggle("text-white", isActive);
          opt.classList.toggle("btn-outline-secondary", !isActive);
        }
      } else if (opt.classList.contains("active") !== isActive) {
        opt.classList.toggle("active", isActive);
      }
    });
  };

  const ensureBengaliFont = () => {
    if (document.getElementById("btBengaliFontLink")) return;
    const link = document.createElement("link");
    link.id = "btBengaliFontLink";
    link.rel = "stylesheet";
    link.href =
      "https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap";
    document.head.appendChild(link);
  };

  const loadGoogleTranslate = () => {
    if (getActiveLang() === "bn") {
      ensureBengaliFont();
    }
    if (document.getElementById("gt-script-loader")) return;
    window.googleTranslateElementInit = function () {
      if (window.google && window.google.translate) {
        new window.google.translate.TranslateElement(
          { pageLanguage: "en", includedLanguages: "en,bn,ja", autoDisplay: false },
          "google_translate_element"
        );
      }
    };
    const script = document.createElement("script");
    script.id = "gt-script-loader";
    script.src = "https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit";
    script.async = true;
    document.body.appendChild(script);
  };

  const initialLang = getActiveLang();
  syncActiveLangUi(initialLang);
  if (initialLang !== "en") {
    loadGoogleTranslate();
  }

  // One-shot observer for browser-native translation to Bengali without repeated font injection
  if (!document.getElementById("btBengaliFontLink") && typeof MutationObserver !== "undefined") {
    const isBengaliTranslated = () => {
      const htmlLang = (document.documentElement.getAttribute("lang") || "").toLowerCase();
      return (
        htmlLang.startsWith("bn") ||
        (document.documentElement.classList.contains("translated-ltr") && getActiveLang() === "bn")
      );
    };
    if (isBengaliTranslated()) {
      ensureBengaliFont();
    } else {
      const gtLangObserver = new MutationObserver(() => {
        if (isBengaliTranslated()) {
          ensureBengaliFont();
          gtLangObserver.disconnect();
        }
      });
      gtLangObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ["lang", "class"],
      });
    }
  }

  langOptions.forEach((opt) => {
    opt.addEventListener("click", (e) => {
      e.preventDefault();
      const targetLang = opt.getAttribute("data-lang") || "en";
      setGoogleTranslateCookie(targetLang);
      if (window.btLoader && typeof window.btLoader.show === "function") {
        window.btLoader.show("Switching language...");
      }
      window.location.reload();
    });
  });

  /* ==========================================================================
     13. DOUBLE-SUBMIT PROTECTION FOR PUBLIC FORMS
     ========================================================================== */
  document.querySelectorAll('form[data-submit-guard="true"]').forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (form.dataset.submitting === "1") {
        e.preventDefault();
        return;
      }
      if (typeof form.checkValidity === "function" && !form.checkValidity()) {
        return;
      }
      form.dataset.submitting = "1";
      form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
        btn.disabled = true;
      });
    });
  });

  window.addEventListener("pageshow", () => {
    if (window.btLoader && typeof window.btLoader.hide === "function") {
      window.btLoader.hide(true);
    }
    document.querySelectorAll('form[data-submit-guard="true"]').forEach((form) => {
      delete form.dataset.submitting;
      form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
        btn.disabled = false;
      });
    });
  });

  /* ==========================================================================
     14. CSP-SAFE DELEGATED ACTION TRIGGERS
     ========================================================================== */
  document.addEventListener("click", (e) => {
    if (e.target.closest("[data-print-trigger]")) {
      window.print();
    } else if (e.target.closest("[data-reload-trigger]")) {
      window.location.reload();
    }
  });

  document.addEventListener("submit", (e) => {
    const form = e.target;
    if (form instanceof HTMLFormElement && form.hasAttribute("data-confirm-submit")) {
      const msg = form.getAttribute("data-confirm-submit") || "Are you sure?";
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    }
  });
});
