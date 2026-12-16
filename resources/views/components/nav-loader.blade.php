@props([
    'mode' => 'public',
    'brand' => null,
    'logo' => null,
])

@php
    $loaderBrand = $brand ?: ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels');
    $loaderLogo = $logo ?: \App\Services\SiteCacheService::uiLogoUrl($siteSettings['site_logo'] ?? null);
    $defaultMsg = $mode === 'admin'
        ? 'Loading page...'
        : ($mode === 'auth' ? 'Please wait...' : 'Loading...');
@endphp

<style>
    #btTopProgress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        z-index: 9999998;
        pointer-events: none;
        opacity: 0;
        background: linear-gradient(90deg, #006a4e 0%, #10b981 55%, #d34038 100%);
        box-shadow: 0 0 10px rgba(0, 106, 78, 0.45);
        transition: width 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }

    #btTopProgress.is-active {
        opacity: 1;
        width: 78%;
        animation: btTopProgressCreep 8s cubic-bezier(0.1, 0.7, 0.2, 1) forwards;
    }

    #btTopProgress.is-finishing {
        opacity: 1;
        width: 100% !important;
        animation: none;
        transition: width 0.16s ease, opacity 0.22s ease 0.12s;
    }

    @keyframes btTopProgressCreep {
        0% { width: 12%; }
        30% { width: 58%; }
        70% { width: 82%; }
        100% { width: 93%; }
    }

    #btNavOverlay {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100vh;
        height: 100dvh;
        z-index: 9999997;
        display: flex;
        align-items: center;
        justify-content: center;
        padding:
            max(16px, env(safe-area-inset-top))
            max(16px, env(safe-area-inset-right))
            max(16px, env(safe-area-inset-bottom))
            max(16px, env(safe-area-inset-left));
        background: rgba(244, 247, 250, 0.88);
        -webkit-backdrop-filter: blur(5px);
        backdrop-filter: blur(5px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }

    #btNavOverlay.is-entering {
        transition: none !important;
    }

    #btNavOverlay.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .bt-nav-card {
        width: min(310px, 100%);
        padding: clamp(18px, 4vw, 26px) clamp(18px, 5vw, 28px);
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 20px 50px rgba(14, 27, 39, 0.16), 0 0 0 1px rgba(0, 106, 78, 0.08);
        text-align: center;
        color: #0e1b27;
        font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .bt-nav-spinner-wrap {
        position: relative;
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bt-nav-ring {
        width: 58px;
        height: 58px;
        animation: btLoaderSpin 0.9s linear infinite;
    }

    .bt-nav-logo {
        position: absolute;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: contain;
        background: #ffffff;
        padding: 2px;
    }

    .bt-nav-brand {
        font-size: clamp(11px, 2.5vw, 12px);
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #006a4e;
        margin-bottom: 4px;
    }

    .bt-nav-title {
        font-size: clamp(15px, 3.6vw, 17px);
        font-weight: 800;
        line-height: 1.3;
        color: #0e1b27;
        margin: 0 0 4px;
    }

    .bt-nav-sub {
        font-size: clamp(12px, 3vw, 13px);
        color: #64748b;
        margin: 0;
        line-height: 1.4;
    }

    .bt-nav-dismiss {
        display: none;
        margin: 14px auto 0;
        padding: 7px 16px;
        min-height: 36px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        touch-action: manipulation;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .bt-nav-dismiss:hover,
    .bt-nav-dismiss:focus-visible {
        background: #e2e8f0;
        border-color: #94a3b8;
        outline: none;
    }

    #btNavOverlay.is-slow .bt-nav-dismiss {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    @keyframes btLoaderSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .bt-nav-ring {
            animation-duration: 2.2s;
        }
        #btTopProgress.is-active {
            animation: none;
            width: 70%;
        }
        #btNavOverlay {
            transition: none;
        }
    }

    @media print {
        #btTopProgress,
        #btNavOverlay {
            display: none !important;
        }
    }
</style>

<div id="btTopProgress" aria-hidden="true"></div>
<div id="btNavOverlay" role="status" aria-live="polite" aria-hidden="true">
    <div class="bt-nav-card">
        <div class="bt-nav-spinner-wrap">
            <svg class="bt-nav-ring" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="25" cy="25" r="20" stroke="#e2e8f0" stroke-width="4" />
                <path d="M25 5 A20 20 0 0 1 45 25" stroke="#006a4e" stroke-width="4" stroke-linecap="round" />
                <path d="M25 45 A20 20 0 0 1 5 25" stroke="#d34038" stroke-width="4" stroke-linecap="round" />
            </svg>
            <img src="{{ $loaderLogo }}" alt="" class="bt-nav-logo" width="30" height="30" aria-hidden="true">
        </div>
        <div class="bt-nav-brand">{{ \Illuminate\Support\Str::limit($loaderBrand, 26) }}</div>
        <p class="bt-nav-title" id="btNavMessage">{{ $defaultMsg }}</p>
        <p class="bt-nav-sub" id="btNavHint">Please wait a moment...</p>
        <button type="button" class="bt-nav-dismiss" id="btNavDismiss">Cancel</button>
    </div>
</div>

<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    "use strict";

    var STORAGE_KEY = "bt_nav_pending";
    var MODE = @json($mode);
    var DEFAULT_MSG = @json($defaultMsg);
    var MAX_AGE_MS = 20000;
    var SLOW_HINT_MS = 8000;
    var SAFETY_HIDE_MS = 25000;

    var progressEl = document.getElementById("btTopProgress");
    var overlayEl = document.getElementById("btNavOverlay");
    var msgEl = document.getElementById("btNavMessage");
    var hintEl = document.getElementById("btNavHint");
    var dismissBtn = document.getElementById("btNavDismiss");

    var slowTimer = null;
    var safetyTimer = null;
    var hideFinishTimer = null;
    var active = false;

    function clearTimers() {
        if (slowTimer) { clearTimeout(slowTimer); slowTimer = null; }
        if (safetyTimer) { clearTimeout(safetyTimer); safetyTimer = null; }
        if (hideFinishTimer) { clearTimeout(hideFinishTimer); hideFinishTimer = null; }
    }

    function readPending() {
        try {
            var raw = sessionStorage.getItem(STORAGE_KEY);
            if (!raw) return null;
            var parsed = JSON.parse(raw);
            if (!parsed || typeof parsed.ts !== "number") return null;
            if ((Date.now() - parsed.ts) > MAX_AGE_MS) return null;
            return parsed;
        } catch (_) {
            return null;
        }
    }

    function writePending(text) {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                ts: Date.now(),
                text: text || DEFAULT_MSG,
                mode: MODE
            }));
        } catch (_) {}
    }

    function clearPending() {
        try {
            sessionStorage.removeItem(STORAGE_KEY);
        } catch (_) {}
    }

    function reenableDisabledButtons() {
        document.querySelectorAll('[data-bt-disabled="1"]').forEach(function (btn) {
            btn.disabled = false;
            btn.removeAttribute("data-bt-disabled");
        });
    }

    function disableSubmitButtons(form) {
        var method = (form.getAttribute("method") || "GET").toUpperCase();
        if (method === "GET") return;
        setTimeout(function () {
            form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])').forEach(function (btn) {
                if (!btn.disabled) {
                    btn.disabled = true;
                    btn.setAttribute("data-bt-disabled", "1");
                }
            });
        }, 0);
    }

    function showLoader(message, persistNavigation, immediatePaint) {
        if (!overlayEl || !progressEl) return;

        clearTimers();
        active = true;

        var label = (typeof message === "string" && message.trim() !== "") ? message.trim() : DEFAULT_MSG;
        if (msgEl) msgEl.textContent = label;
        if (hintEl) hintEl.textContent = "Please wait a moment...";

        if (persistNavigation !== false) {
            writePending(label);
        }

        overlayEl.classList.remove("is-slow");
        if (immediatePaint) {
            overlayEl.classList.add("is-entering");
        } else {
            overlayEl.classList.remove("is-entering");
        }
        overlayEl.classList.add("is-active");
        overlayEl.setAttribute("aria-hidden", "false");

        progressEl.classList.remove("is-finishing");
        progressEl.classList.add("is-active");

        slowTimer = setTimeout(function () {
            if (!active || !overlayEl) return;
            overlayEl.classList.add("is-slow");
            if (hintEl) hintEl.textContent = "Taking a little longer than usual...";
        }, SLOW_HINT_MS);

        safetyTimer = setTimeout(function () {
            hideLoader(true);
        }, SAFETY_HIDE_MS);
    }

    function hideLoader(immediate) {
        clearTimers();
        clearPending();
        active = false;
        reenableDisabledButtons();

        if (!overlayEl || !progressEl) return;

        overlayEl.classList.remove("is-entering", "is-slow", "is-active");
        overlayEl.setAttribute("aria-hidden", "true");
        if (hintEl) hintEl.textContent = "Please wait a moment...";

        if (immediate) {
            progressEl.classList.remove("is-active", "is-finishing");
            return;
        }

        if (progressEl.classList.contains("is-active")) {
            progressEl.classList.remove("is-active");
            progressEl.classList.add("is-finishing");
            hideFinishTimer = setTimeout(function () {
                if (!active && progressEl) {
                    progressEl.classList.remove("is-finishing");
                }
            }, 300);
        }
    }

    window.btLoader = {
        show: function (msg, persist) { showLoader(msg, persist, false); },
        hide: function (immediate) { hideLoader(immediate); },
        isActive: function () { return active; }
    };
    window.showAdminLoader = window.btLoader.show;

    // Seamless handoff if arriving from an in-progress navigation click/submit
    var pending = readPending();
    if (pending) {
        clearPending();
        if (MODE === "public") {
            var preloaderEl = document.getElementById("preloader");
            if (preloaderEl) preloaderEl.classList.add("loaded");
            try { sessionStorage.setItem("bt_preloader_seen", "1"); } catch (_) {}
        }
        showLoader(pending.text || DEFAULT_MSG, false, true);
    }

    if (window.__btNavLoaderInit) return;
    window.__btNavLoaderInit = true;

    function isExportPath(urlObj) {
        return /\/export(?:$|\/)/i.test(urlObj.pathname || "");
    }

    function shouldHandleLink(anchor, event) {
        if (!anchor || event.defaultPrevented) return false;
        if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return false;
        if (anchor.hasAttribute("download") || anchor.hasAttribute("data-no-loader")) return false;
        if (anchor.hasAttribute("data-bs-toggle") || anchor.classList.contains("mobile-dropdown-toggle")) return false;

        var target = (anchor.getAttribute("target") || "").trim().toLowerCase();
        if (target && target !== "_self") return false;

        var rawHref = (anchor.getAttribute("href") || "").trim();
        if (!rawHref || rawHref.charAt(0) === "#") return false;
        if (/^(?:javascript|mailto|tel|sms|blob|data):/i.test(rawHref)) return false;

        var url;
        try {
            url = new URL(anchor.href, window.location.href);
        } catch (_) {
            return false;
        }

        if (url.origin !== window.location.origin) return false;
        if (isExportPath(url)) return false;

        // Same-document hash scroll should not trigger a page loader
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
            return false;
        }

        return true;
    }

    function getLinkMessage(anchor) {
        var custom = anchor.getAttribute("data-loader-text");
        if (custom) return custom;

        var href = anchor.getAttribute("href") || "";
        if (MODE === "auth" || /\/login\/admin(?:$|\?)/i.test(href)) {
            if (/\/login\/admin(?:$|\?)/i.test(href)) return "Signing in as Admin...";
        }
        if (MODE === "admin") {
            if (/\/(?:create|edit)(?:$|\?)/i.test(href)) return "Opening editor...";
            return "Loading page...";
        }
        return "Loading...";
    }

    function shouldHandleForm(form) {
        if (!form || !(form instanceof HTMLFormElement)) return false;
        if (form.hasAttribute("data-no-loader") || form.id === "chat-form") return false;
        var target = (form.getAttribute("target") || "").trim().toLowerCase();
        if (target && target !== "_self") return false;

        var action = (form.getAttribute("action") || "").trim();
        if (action) {
            try {
                var url = new URL(action, window.location.href);
                if (url.origin !== window.location.origin || isExportPath(url)) return false;
            } catch (_) {}
        }

        return true;
    }

    function getFormMessage(form) {
        var custom = form.getAttribute("data-loader-text");
        if (custom) return custom;

        var action = (form.getAttribute("action") || "").toLowerCase();
        var method = (form.getAttribute("method") || "GET").toUpperCase();
        var isDelete = !!form.querySelector('input[name="_method"][value="DELETE"], input[name="_method"][value="delete"]');

        if (isDelete || form.hasAttribute("data-confirm")) return "Deleting item...";
        if (action.indexOf("/logout") !== -1) return "Signing out...";
        if (action.indexOf("/login") !== -1) return "Signing in...";
        if (action.indexOf("/register") !== -1) return "Creating account...";
        if (action.indexOf("/password") !== -1 || action.indexOf("/email/verification") !== -1) return "Processing request...";
        if (action.indexOf("/cache/clear") !== -1) return "Flushing cache...";
        if (method === "GET") return form.querySelector('input[name="search"]') ? "Searching..." : "Applying filters...";
        if (MODE === "admin") return "Saving changes...";
        return "Submitting...";
    }

    document.addEventListener("click", function (event) {
        var anchor = event.target && event.target.closest ? event.target.closest("a[href]") : null;
        if (!shouldHandleLink(anchor, event)) return;
        showLoader(getLinkMessage(anchor), true, false);
    });

    document.addEventListener("submit", function (event) {
        if (event.defaultPrevented) return;
        var form = event.target;
        if (!shouldHandleForm(form)) return;
        if (form.hasAttribute("data-confirm") && form.dataset.confirmed !== "1") return;
        if (typeof form.checkValidity === "function" && !form.checkValidity()) return;

        showLoader(getFormMessage(form), true, false);
        disableSubmitButtons(form);
    });

    // Catch programmatic form.submit() calls (e.g., filter <select onchange="this.form.submit()"> and confirmed delete modals)
    if (typeof HTMLFormElement !== "undefined" && !HTMLFormElement.prototype.__btSubmitWrapped) {
        var nativeSubmit = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.__btSubmitWrapped = true;
        HTMLFormElement.prototype.submit = function () {
            if (shouldHandleForm(this)) {
                showLoader(getFormMessage(this), true, false);
                disableSubmitButtons(this);
            }
            return nativeSubmit.apply(this, arguments);
        };
    }

    if (dismissBtn) {
        dismissBtn.addEventListener("click", function () {
            hideLoader(true);
        });
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && active) {
            hideLoader(true);
        }
    });

    function scheduleRevealHide() {
        if (!active) return;
        if (typeof window.requestAnimationFrame === "function") {
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () {
                    hideLoader(false);
                });
            });
        } else {
            setTimeout(function () { hideLoader(false); }, 50);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", scheduleRevealHide, { once: true });
    } else {
        scheduleRevealHide();
    }

    window.addEventListener("pageshow", function () {
        hideLoader(true);
    });
})();
</script>
