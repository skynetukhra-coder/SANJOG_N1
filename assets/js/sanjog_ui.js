/**
 * SANJOG 2.0 Enterprise UI, Accessibility & Progressive Enhancement Runtime
 * Provides:
 * - Non-blocking accessible toast notifications (window.sanjogToast)
 * - Cross-version Bootstrap confirm modal (window.sanjogConfirm)
 * - Automatic .table-responsive wrappers for wide tables on mobile/tablet
 * - Screen-reader <label for="..."> pairing across legacy forms
 * - Progressive DataTables enhancement & admin high-contrast toggle
 * - Read-only historical archive guard for retired HR submission forms
 */
(function () {
    'use strict';

    function ensureToastStack() {
        var stack = document.getElementById('sanjogToastStack');
        if (!stack) {
            stack = document.createElement('div');
            stack.id = 'sanjogToastStack';
            stack.setAttribute('role', 'status');
            stack.setAttribute('aria-live', 'polite');
            stack.style.cssText = 'position:fixed;top:18px;right:18px;z-index:10950;display:flex;flex-direction:column;gap:8px;max-width:360px;pointer-events:none;';
            document.body.appendChild(stack);
        }
        return stack;
    }

    window.sanjogToast = function (message, variant) {
        if (!document.body) {
            return;
        }
        var type = variant || 'info';
        var palette = {
            success: { bg: '#065f46', border: '#10b981', icon: 'fa-check-circle' },
            warning: { bg: '#92400e', border: '#f59e0b', icon: 'fa-exclamation-triangle' },
            error:   { bg: '#991b1b', border: '#ef4444', icon: 'fa-times-circle' },
            info:    { bg: '#1e3a8a', border: '#3b82f6', icon: 'fa-info-circle' }
        };
        var p = palette[type] || palette.info;
        var toast = document.createElement('div');
        toast.style.cssText = 'pointer-events:auto;background:' + p.bg + ';color:#ffffff;border-left:4px solid ' + p.border + ';padding:11px 14px;border-radius:8px;box-shadow:0 10px 24px rgba(15,23,42,.28);font-size:13.5px;line-height:1.4;display:flex;align-items:flex-start;gap:9px;';
        var icon = document.createElement('i');
        icon.className = 'fa ' + p.icon;
        icon.setAttribute('aria-hidden', 'true');
        icon.style.marginTop = '2px';
        var textSpan = document.createElement('span');
        textSpan.style.flex = '1';
        textSpan.textContent = String(message || '');
        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.setAttribute('aria-label', 'Dismiss notification');
        closeBtn.textContent = '×';
        closeBtn.style.cssText = 'background:transparent;border:none;color:#fff;font-size:18px;line-height:1;cursor:pointer;padding:0 2px;opacity:.85;';
        closeBtn.onclick = function () {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        };
        toast.appendChild(icon);
        toast.appendChild(textSpan);
        toast.appendChild(closeBtn);
        ensureToastStack().appendChild(toast);
        setTimeout(function () {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 5200);
    };

    if (typeof window.sanjogConfirm !== 'function') {
        window.sanjogConfirm = function (message, onConfirm) {
            var modalEl = document.getElementById('sanjogConfirmModal');
            var msgEl = document.getElementById('sanjogConfirmMessage');
            var okBtn = document.getElementById('sanjogConfirmOkBtn');
            if (modalEl && msgEl && okBtn && typeof window.jQuery !== 'undefined' && typeof window.jQuery(modalEl).modal === 'function') {
                msgEl.textContent = String(message || 'Please confirm this action.');
                var freshOk = okBtn.cloneNode(true);
                okBtn.parentNode.replaceChild(freshOk, okBtn);
                freshOk.addEventListener('click', function () {
                    window.jQuery(modalEl).modal('hide');
                    if (typeof onConfirm === 'function') onConfirm();
                });
                window.jQuery(modalEl).modal('show');
                return;
            }
            if (window.confirm(String(message || 'Confirm action?'))) {
                if (typeof onConfirm === 'function') onConfirm();
            }
        };
    }

    function enhanceAccessibilityAndTables() {
        // 1. Wrap un-wrapped content tables inside .table-responsive for mobile usability
        var tables = document.querySelectorAll('table');
        for (var i = 0; i < tables.length; i++) {
            var tbl = tables[i];
            if (!tbl.closest('.table-responsive') && !tbl.closest('.fc-view') && !tbl.closest('.ui-datepicker')) {
                var parent = tbl.parentNode;
                if (parent) {
                    var wrap = document.createElement('div');
                    wrap.className = 'table-responsive sanjog-auto-scroll';
                    parent.insertBefore(wrap, tbl);
                    wrap.appendChild(tbl);
                }
            }
        }

        // 2. Pair unlabeled <label> elements with their nearest form control for screen readers
        var labels = document.querySelectorAll('label:not([for])');
        var autoSeq = 1;
        for (var j = 0; j < labels.length; j++) {
            var lbl = labels[j];
            var target = lbl.querySelector('input, select, textarea');
            if (!target && lbl.parentElement) {
                target = lbl.parentElement.querySelector('input:not([type="hidden"]), select, textarea');
                if (!target && lbl.parentElement.parentElement) {
                    target = lbl.parentElement.parentElement.querySelector('input:not([type="hidden"]), select, textarea');
                }
            }
            if (target) {
                if (!target.id) {
                    target.id = 'sanjog_field_' + (autoSeq++);
                }
                lbl.setAttribute('for', target.id);
            }
        }

        // 3. Apply persisted admin slate-grey dark mode & global font scale
        try {
            var isAdminLayout = !!(document.querySelector('.navbar-inner .admin-type') || window.location.pathname.indexOf('/admin') !== -1);
            if (localStorage.getItem('sanjog_admin_theme') === 'dark' && isAdminLayout) {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.body.classList.add('black');
            }
            if (isAdminLayout) {
                var savedScale = localStorage.getItem('sanjog_font_scale');
                if (savedScale !== null && savedScale !== '') {
                    window.setAdminFontScale(savedScale);
                }
            }
        } catch (e) {}

        // 4. Initialize DataTables cleanly where loaded & table structure supports paging
        if (typeof window.jQuery !== 'undefined' && window.jQuery.fn && window.jQuery.fn.DataTable) {
            window.jQuery('table.modern-datatable, table.sanjog-datatable').each(function () {
                var $t = window.jQuery(this);
                if (window.jQuery.fn.DataTable.isDataTable(this)) return;
                var colCount = $t.find('thead th').length;
                var hasColspan = $t.find('tbody td[colspan]').length > 0;
                if (colCount > 0 && !hasColspan) {
                    $t.DataTable({
                        pageLength: 20,
                        lengthMenu: [10, 20, 50, 100],
                        autoWidth: false,
                        language: { search: 'Filter records:' }
                    });
                }
            });
        }

        // 5. Auto-inject e-HRMS 2.0 archive notice on remaining legacy Employee HR routes & lock read-only forms
        var pathLower = (window.location.pathname || '').toLowerCase();
        var archivedHrMatch = /\/emp\/(leave_|transfer_|loan_|bill_|encashment_|property_|family|foreign_visit|application_passport|apar_booklet|employee_charge)/.test(pathLower);
        var hasBanner = document.querySelector('.ehrms-archive-banner') !== null;
        if (archivedHrMatch && !hasBanner) {
            var hostBox = document.querySelector('.right-panel .login-box') || document.querySelector('.right-panel');
            if (hostBox) {
                var banner = document.createElement('div');
                banner.className = 'alert alert-info ehrms-archive-banner';
                banner.setAttribute('role', 'region');
                banner.setAttribute('aria-label', 'e-HRMS 2.0 Archive Notice');
                banner.style.cssText = 'border-left:4px solid #1e40af;background:#eff6ff;color:#1e293b;border-radius:6px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;';
                banner.innerHTML = '<div style="flex:1;min-width:240px;"><strong><i class="fa fa-archive" aria-hidden="true"></i> Read-Only Historical Archive:</strong> Historical reports, files, and submitted forms remain preserved here for reference. New entries and approvals must be submitted on <strong>e-HRMS 2.0</strong>.</div>' +
                    '<a href="https://e-hrms.gov.in" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="white-space:nowrap;font-weight:600;"><i class="fa fa-external-link" aria-hidden="true"></i> Open e-HRMS 2.0 Portal</a>';
                hostBox.insertBefore(banner, hostBox.firstChild);
                hasBanner = true;
            }
        }

        var readonlyContainers = document.querySelectorAll('[data-ehrms-readonly="1"]');
        if (hasBanner && readonlyContainers.length === 0) {
            var postForms = document.querySelectorAll('.right-panel .application-formwrap form[method="post"], .right-panel .login-box form[method="post"]');
            for (var k = 0; k < postForms.length; k++) {
                postForms[k].setAttribute('data-ehrms-readonly', '1');
            }
            readonlyContainers = document.querySelectorAll('[data-ehrms-readonly="1"]');
        }
        for (var r = 0; r < readonlyContainers.length; r++) {
            var box = readonlyContainers[r];
            var inputs = box.querySelectorAll('input:not([type="hidden"]):not([type="button"]):not([type="submit"]):not([type="reset"]), select, textarea');
            for (var f = 0; f < inputs.length; f++) {
                var ctrl = inputs[f];
                if (ctrl.tagName === 'SELECT' || ctrl.type === 'checkbox' || ctrl.type === 'radio' || ctrl.type === 'file') {
                    ctrl.setAttribute('disabled', 'disabled');
                } else {
                    ctrl.setAttribute('readonly', 'readonly');
                }
            }
            var submits = box.querySelectorAll('input[type="submit"], button[type="submit"]');
            for (var s = 0; s < submits.length; s++) {
                var sub = submits[s];
                var linkBtn = document.createElement('a');
                linkBtn.href = 'https://e-hrms.gov.in';
                linkBtn.target = '_blank';
                linkBtn.rel = 'noopener noreferrer';
                linkBtn.className = 'btn btn-primary';
                linkBtn.innerHTML = '<i class="fa fa-external-link" aria-hidden="true"></i> Process on e-HRMS 2.0';
                if (sub.parentNode) {
                    sub.parentNode.replaceChild(linkBtn, sub);
                }
            }
        }

        // 6. Ensure every authenticated internal portal subpage has an explicit Back to Dashboard bar
        var portalRoutes = [
            { prefix: '/emp/', dash: 'emp/dashboard', label: 'Employee Dashboard' },
            { prefix: '/emp_dacadre/', dash: 'emp_dacadre/dashboard', label: 'DA Cadre Dashboard' },
            { prefix: '/emp_ersa/', dash: 'emp_ersa/dashboard', label: 'E&RSA Dashboard' },
            { prefix: '/emp_gssa/', dash: 'emp_gssa/dashboard', label: 'G&SSA Dashboard' },
            { prefix: '/subs/', dash: 'subs/dashboard', label: 'Subscriber Dashboard' },
            { prefix: '/pension/', dash: 'pension/dashboard', label: 'Pensioner Dashboard', protectedOnly: ['pensioners_copy_download', 'ppogpocpo_view'] },
            { prefix: '/ddo/', dash: 'ddo/dashboard', label: 'DDO Dashboard' },
            { prefix: '/department/', dash: 'department/dashboard', label: 'Department Dashboard' },
            { prefix: '/treasury/', dash: 'treasury/dashboard', label: 'Treasury Dashboard' }
        ];
        var rightPanelEl = document.querySelector('.right-panel');
        var isPreAuthOrDash = /\/(login|login_page|login_down|registration|forgot_password|otp|reset_password|dashboard|auth|final_payment_cases)(\/|$|\?)/.test(pathLower);
        if (rightPanelEl && !isPreAuthOrDash && !document.querySelector('.portal-backbar')) {
            var baseUrl = window.SANJOG_BASE_URL || (typeof BASEPATH !== 'undefined' ? BASEPATH : '/');
            for (var pIdx = 0; pIdx < portalRoutes.length; pIdx++) {
                var pr = portalRoutes[pIdx];
                if (pathLower.indexOf(pr.prefix) !== -1) {
                    if (pr.protectedOnly) {
                        var matchProtected = pr.protectedOnly.some(function (seg) { return pathLower.indexOf('/' + seg) !== -1; });
                        if (!matchProtected) break;
                    }
                    var bar = document.createElement('div');
                    bar.className = 'portal-backbar';
                    bar.setAttribute('role', 'navigation');
                    bar.setAttribute('aria-label', 'Portal Dashboard Navigation');
                    var backLink = document.createElement('a');
                    backLink.href = baseUrl + pr.dash;
                    backLink.className = 'btn btn-default btn-sm portal-backbar-btn';
                    backLink.innerHTML = '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back to ' + pr.label;
                    bar.appendChild(backLink);
                    var bcEl = rightPanelEl.querySelector('.breadcrumb');
                    if (bcEl && bcEl.nextSibling) {
                        rightPanelEl.insertBefore(bar, bcEl.nextSibling);
                    } else {
                        rightPanelEl.insertBefore(bar, rightPanelEl.firstChild);
                    }
                    break;
                }
            }
        }
    }

    window.setAdminFontScale = function (scale) {
        var step = 0;
        if (scale === 'lg') step = 1;
        else if (scale === 'sm') step = -1;
        else if (scale === 'md' || scale === null || scale === undefined) step = 0;
        else {
            var n = parseInt(scale, 10);
            step = isNaN(n) ? 0 : Math.max(-3, Math.min(3, n));
        }
        document.documentElement.setAttribute('data-font-scale', String(step));
        try { localStorage.setItem('sanjog_font_scale', String(step)); } catch (e) {}
        var btns = document.querySelectorAll('.font-controls [data-font-btn]');
        for (var i = 0; i < btns.length; i++) {
            var b = btns[i];
            var k = b.getAttribute('data-font-btn');
            var active = (k === 'lg' && step > 0) || (k === 'md' && step === 0) || (k === 'sm' && step < 0);
            var limit = (k === 'lg' && step >= 3) || (k === 'sm' && step <= -3);
            b.classList.toggle('active', active);
            b.classList.toggle('is-at-limit', limit);
        }
        var badge = document.getElementById('adminFontStepBadge');
        if (badge) {
            if (step === 0) {
                badge.style.display = 'none';
                badge.textContent = '0';
            } else {
                badge.style.display = 'inline-flex';
                badge.textContent = (step > 0 ? '+' : '') + step;
            }
        }
        return step;
    };

    window.stepAdminFontScale = function (delta) {
        if (delta === 0) {
            return window.setAdminFontScale(0);
        }
        var cur = parseInt(document.documentElement.getAttribute('data-font-scale') || '0', 10);
        if (isNaN(cur)) cur = 0;
        return window.setAdminFontScale(cur + (delta > 0 ? 1 : -1));
    };

    window.toggleAdminContrastTheme = function () {
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        var nextTheme = isDark ? 'blue' : 'black';
        if (isDark) {
            document.documentElement.setAttribute('data-theme', 'light');
            document.documentElement.classList.remove('theme-high-contrast');
            document.body.classList.remove('black', 'theme-high-contrast');
            try { localStorage.setItem('sanjog_admin_theme', 'light'); } catch (e) {}
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.documentElement.classList.add('theme-high-contrast');
            document.body.classList.add('black', 'theme-high-contrast');
            try { localStorage.setItem('sanjog_admin_theme', 'dark'); } catch (e) {}
        }
        var base = window.SANJOG_BASE_URL || (typeof BASEPATH !== 'undefined' ? BASEPATH : '/');
        if (window.jQuery && window.SANJOG_CSRF_NAME) {
            var payload = { theam: nextTheme };
            payload[window.SANJOG_CSRF_NAME] = (window.sanjogGetCsrfToken ? window.sanjogGetCsrfToken() : window.SANJOG_CSRF_HASH);
            window.jQuery.post(base + 'ajax/change_theam/' + encodeURIComponent(nextTheme), payload);
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhanceAccessibilityAndTables);
    } else {
        enhanceAccessibilityAndTables();
    }
})();
