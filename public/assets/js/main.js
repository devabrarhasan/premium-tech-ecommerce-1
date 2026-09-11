/**
 * Premium Tech E-Commerce — Global Storefront UI Framework
 * Reusable Modals, Toasts, Drawer Navigation & Client UI Helpers
 */

(function () {
    'use strict';

    // Toast Notification System
    const Toast = {
        container: null,

        init() {
            if (!this.container) {
                let el = document.getElementById('toast-container');
                if (!el) {
                    el = document.createElement('div');
                    el.id = 'toast-container';
                    document.body.appendChild(el);
                }
                this.container = el;
            }
        },

        show(message, type = 'info', duration = 3500) {
            this.init();

            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;

            let icon = 'ℹ️';
            if (type === 'success') icon = '✓';
            if (type === 'error') icon = '✕';
            if (type === 'warning') icon = '⚠️';

            toast.innerHTML = `
                <span class="toast-icon" style="font-weight: 700;">${icon}</span>
                <span class="toast-message" style="flex: 1;">${escapeHtml(message)}</span>
                <button type="button" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 14px; margin-left: 8px;" onclick="this.parentElement.remove()">✕</button>
            `;

            this.container.appendChild(toast);

            setTimeout(() => {
                toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(10px)';
                setTimeout(() => toast.remove(), 300);
            }, duration);
        },

        success(msg, duration) { this.show(msg, 'success', duration); },
        error(msg, duration) { this.show(msg, 'error', duration); },
        info(msg, duration) { this.show(msg, 'info', duration); },
        warning(msg, duration) { this.show(msg, 'warning', duration); }
    };

    // Modal Controller
    const Modal = {
        open(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        },

        close(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        },

        closeAll() {
            document.querySelectorAll('.modal-backdrop.active').forEach(m => {
                m.classList.remove('active');
            });
            document.body.style.overflow = '';
        }
    };

    // Mobile Navigation Controller
    const MobileNav = {
        isOpen: false,

        toggle() {
            const drawer = document.getElementById('mobile-drawer');
            const overlay = document.getElementById('mobile-drawer-overlay');
            if (!drawer) return;

            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                drawer.style.transform = 'translateX(0)';
                if (overlay) overlay.style.display = 'block';
                document.body.style.overflow = 'hidden';
            } else {
                drawer.style.transform = 'translateX(-100%)';
                if (overlay) overlay.style.display = 'none';
                document.body.style.overflow = '';
            }
        },

        close() {
            if (this.isOpen) this.toggle();
        }
    };

    // Utility: HTML Escaper
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // Keyboard Shortcuts & Click Outside Handlers
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            Modal.closeAll();
            MobileNav.close();
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target && e.target.classList.contains('modal-backdrop')) {
            Modal.closeAll();
        }
    });

    // Expose Global APIs
    window.Toast = Toast;
    window.Modal = Modal;
    window.MobileNav = MobileNav;

})();
