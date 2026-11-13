/**
 * Premium Tech E-Commerce — Customer Dashboard Interactive System
 * Handles Toasts, Modals, Header Dropdowns, Coupon Copy, and Async Actions
 */

(function() {
    'use strict';

    // 1. Toast Notification System
    window.TechToast = {
        container: null,

        init() {
            this.container = document.getElementById('toast-container');
            if (!this.container) {
                this.container = document.createElement('div');
                this.container.id = 'toast-container';
                this.container.className = 'tech-toast-container';
                document.body.appendChild(this.container);
            }
        },

        show(message, type = 'success', duration = 3500) {
            this.init();

            const toast = document.createElement('div');
            toast.className = `tech-toast toast-${type}`;
            
            let iconSvg = '';
            if (type === 'success') {
                iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`;
            } else if (type === 'error') {
                iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`;
            } else if (type === 'warning') {
                iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`;
            } else {
                iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>`;
            }

            toast.innerHTML = `
                <div class="toast-icon-wrap">${iconSvg}</div>
                <div class="toast-content">
                    <span class="toast-message">${message}</span>
                </div>
                <button type="button" class="toast-close" aria-label="Close" onclick="this.parentElement.remove()">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            `;

            this.container.appendChild(toast);

            // Animate in
            requestAnimationFrame(() => {
                toast.classList.add('visible');
            });

            // Auto dismiss
            setTimeout(() => {
                toast.classList.remove('visible');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }
    };

    // 2. Modal Management System
    window.TechModal = {
        open(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.style.display = 'flex';
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Close on overlay click
            modal.onclick = (e) => {
                if (e.target === modal) {
                    this.close(id);
                }
            };

            // Close on ESC
            const escHandler = (e) => {
                if (e.key === 'Escape') {
                    this.close(id);
                    document.removeEventListener('keydown', escHandler);
                }
            };
            document.addEventListener('keydown', escHandler);
        },

        close(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.style.display = 'none';
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    };

    // 3. Header Dropdowns System (Preserve full TechHeaderDropdown if already initialized by header.php)
    if (!window.TechHeaderDropdown) {
        window.TechHeaderDropdown = {
            toggle(id) {
                const el = document.getElementById(id);
                if (!el) return;

                const isShown = el.style.display === 'block';

                // Close all dropdowns first
                document.querySelectorAll('.header-dropdown-popover').forEach(pop => {
                    pop.style.display = 'none';
                });

                if (!isShown) {
                    el.style.display = 'block';
                }
            },

            close(id) {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            },

            closeAll() {
                document.querySelectorAll('.header-dropdown-popover').forEach(pop => {
                    pop.style.display = 'none';
                });
            }
        };
    } else {
        // Ensure close method is always available
        if (typeof window.TechHeaderDropdown.close !== 'function') {
            window.TechHeaderDropdown.close = function(id) {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            };
        }
    }

    // Close header dropdowns on outside click
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.header-dropdown-wrap')) {
            if (window.TechHeaderDropdown && typeof window.TechHeaderDropdown.closeAll === 'function') {
                window.TechHeaderDropdown.closeAll();
            }
        }
    });

    // 4. Coupon Copy Utility
    window.copyCoupon = function(code, buttonEl) {
        if (!navigator.clipboard) {
            const textarea = document.createElement('textarea');
            textarea.value = code;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
        } else {
            navigator.clipboard.writeText(code);
        }

        if (buttonEl) {
            const originalText = buttonEl.innerHTML;
            buttonEl.classList.add('copied');
            buttonEl.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Copied!`;
            setTimeout(() => {
                buttonEl.innerHTML = originalText;
                buttonEl.classList.remove('copied');
            }, 2000);
        }

        window.TechToast.show(`Coupon code <strong>${code}</strong> copied to clipboard!`, 'success');
    };

    // 5. Order Cancellation Modal Handler
    window.openCancelOrderModal = function(orderNumber) {
        const modal = document.getElementById('cancel-order-modal');
        const form = document.getElementById('cancel-order-form');
        const orderNumSpan = document.getElementById('cancel-modal-ordernum');
        const orderInput = document.getElementById('cancel-modal-order-input');

        if (orderNumSpan) orderNumSpan.textContent = '#' + orderNumber;
        if (orderInput) orderInput.value = orderNumber;
        if (form && window.TechStoreBaseUrl) {
            form.action = `${window.TechStoreBaseUrl}/account/orders/${orderNumber}/cancel`;
        }

        window.TechModal.open('cancel-order-modal');
    };

    // 6. Generic Confirmation Modal
    window.confirmAction = function(message, onConfirm) {
        if (confirm(message)) {
            onConfirm();
        }
    };

    // 7. Auto-show flash messages from PHP alerts if present
    document.addEventListener('DOMContentLoaded', () => {
        const flashAlerts = document.querySelectorAll('.account-alert');
        flashAlerts.forEach(alert => {
            const text = alert.textContent.trim();
            if (alert.classList.contains('alert-success')) {
                window.TechToast.show(text, 'success');
            } else if (alert.classList.contains('alert-error') || alert.classList.contains('alert-danger')) {
                window.TechToast.show(text, 'error');
            } else if (alert.classList.contains('alert-warning')) {
                window.TechToast.show(text, 'warning');
            }
        });
    });

})();
