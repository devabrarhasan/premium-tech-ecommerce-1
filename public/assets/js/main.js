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

    // Search Autocomplete Controller (PRD Section 12 & 41)
    const SearchAutocomplete = {
        STORAGE_KEY: 'techstore_recent_searches',
        popularSearches: [
            'Gaming Laptop',
            'Apple M3 Max',
            'RTX 5090',
            'Mechanical Keyboard',
            'Studio Headphones',
            '240Hz OLED'
        ],

        getRecent() {
            try {
                const stored = localStorage.getItem(this.STORAGE_KEY);
                return stored ? JSON.parse(stored) : [];
            } catch (e) {
                return [];
            }
        },

        addRecent(query) {
            const clean = (query || '').trim();
            if (!clean) return;
            try {
                let list = this.getRecent().filter(item => item.toLowerCase() !== clean.toLowerCase());
                list.unshift(clean);
                if (list.length > 5) list = list.slice(0, 5);
                localStorage.setItem(this.STORAGE_KEY, JSON.stringify(list));
            } catch (e) {}
        },

        removeRecent(query) {
            try {
                const clean = (query || '').trim().toLowerCase();
                let list = this.getRecent().filter(item => item.toLowerCase() !== clean);
                localStorage.setItem(this.STORAGE_KEY, JSON.stringify(list));
            } catch (e) {}
        },

        clearRecent() {
            try {
                localStorage.removeItem(this.STORAGE_KEY);
            } catch (e) {}
        },

        init() {
            this.bindInstance('header-search-input', 'header-search-suggestions', 'header-search-clear', 'header-search-form');
            this.bindInstance('mobile-search-input', 'mobile-search-suggestions', 'mobile-search-clear', 'mobile-search-form');
        },

        bindInstance(inputId, popoverId, clearId, formId) {
            const input = document.getElementById(inputId);
            const popover = document.getElementById(popoverId);
            const clearBtn = document.getElementById(clearId);
            const form = document.getElementById(formId);

            if (!input || !popover) return;

            let debounceTimer = null;
            let activeIndex = -1;

            const updateClearBtn = () => {
                if (clearBtn) {
                    clearBtn.style.display = input.value.trim() !== '' ? 'block' : 'none';
                }
            };

            const renderRecentAndPopular = () => {
                const recent = this.getRecent();
                let html = '';

                if (recent.length > 0) {
                    html += `
                        <div class="suggest-section">
                            <div class="suggest-section-title">
                                <span>Recent Searches</span>
                                <button type="button" class="clear-recent-btn" style="background:none; border:none; color:var(--text-muted); font-size:11px; cursor:pointer; text-decoration:underline;">Clear</button>
                            </div>
                            <div class="suggest-pills-wrap">
                                ${recent.map(r => `
                                    <span class="suggest-pill recent-item" data-query="${escapeHtml(r)}">
                                        <span>${escapeHtml(r)}</span>
                                        <button type="button" class="suggest-pill-remove" data-remove="${escapeHtml(r)}" title="Remove">✕</button>
                                    </span>
                                `).join('')}
                            </div>
                        </div>
                    `;
                }

                html += `
                    <div class="suggest-section">
                        <div class="suggest-section-title">
                            <span>Popular Hardware Searches</span>
                        </div>
                        <div class="suggest-pills-wrap">
                            ${this.popularSearches.map(p => `
                                <a href="/search?q=${encodeURIComponent(p)}" class="suggest-pill popular-item" data-query="${escapeHtml(p)}">
                                    <span>⚡ ${escapeHtml(p)}</span>
                                </a>
                            `).join('')}
                        </div>
                    </div>
                `;

                popover.innerHTML = html;
                popover.classList.add('active');
                activeIndex = -1;

                // Bind recent search click and remove events
                popover.querySelectorAll('.recent-item').forEach(el => {
                    el.addEventListener('click', (e) => {
                        if (e.target.closest('.suggest-pill-remove')) return;
                        input.value = el.getAttribute('data-query');
                        this.addRecent(input.value);
                        if (form) form.submit();
                    });
                });

                popover.querySelectorAll('.suggest-pill-remove').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const q = btn.getAttribute('data-remove');
                        this.removeRecent(q);
                        renderRecentAndPopular();
                    });
                });

                const clearRecentBtn = popover.querySelector('.clear-recent-btn');
                if (clearRecentBtn) {
                    clearRecentBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        this.clearRecent();
                        renderRecentAndPopular();
                    });
                }
            };

            const fetchSuggestions = (query) => {
                fetch('/search/suggest?q=' + encodeURIComponent(query))
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) return;

                        let html = '';
                        const products = data.products || [];
                        const categories = data.categories || [];
                        const brands = data.brands || [];
                        const total = data.total || 0;

                        if (categories.length > 0 || brands.length > 0) {
                            html += `
                                <div class="suggest-section">
                                    <div class="suggest-section-title">
                                        <span>Matching Categories &amp; Brands</span>
                                    </div>
                                    <div class="suggest-pills-wrap">
                                        ${categories.map(c => `
                                            <a href="${escapeHtml(c.url)}" class="suggest-pill">
                                                <span>📁 ${escapeHtml(c.name)}</span>
                                                <span style="font-size:10px; opacity:0.7;">(${c.product_count})</span>
                                            </a>
                                        `).join('')}
                                        ${brands.map(b => `
                                            <a href="${escapeHtml(b.url)}" class="suggest-pill">
                                                <span>🏷️ ${escapeHtml(b.name)}</span>
                                                <span style="font-size:10px; opacity:0.7;">(${b.product_count})</span>
                                            </a>
                                        `).join('')}
                                    </div>
                                </div>
                            `;
                        }

                        if (products.length > 0) {
                            html += `
                                <div class="suggest-section">
                                    <div class="suggest-section-title">
                                        <span>Matching Products (${total})</span>
                                    </div>
                                    <div style="display:flex; flex-direction:column; gap:4px;">
                                        ${products.map(p => `
                                            <a href="${escapeHtml(p.url)}" class="suggest-product-item">
                                                <div class="suggest-product-thumb">
                                                    <img src="${escapeHtml(p.thumbnail)}" alt="${escapeHtml(p.name)}">
                                                </div>
                                                <div class="suggest-product-info">
                                                    <div class="suggest-product-name">${escapeHtml(p.name)}</div>
                                                    <div class="suggest-product-meta">
                                                        <span>${escapeHtml(p.brand_name || p.category_name || '')}</span>
                                                        ${p.in_stock ? '<span style="color:#10B981;">● In Stock</span>' : '<span style="color:#EF4444;">Out of Stock</span>'}
                                                    </div>
                                                </div>
                                                <div class="suggest-product-price">
                                                    ${p.formatted_sale_price ? `<span class="suggest-product-sale">${escapeHtml(p.formatted_price)}</span>${escapeHtml(p.formatted_sale_price)}` : escapeHtml(p.formatted_price)}
                                                </div>
                                            </a>
                                        `).join('')}
                                    </div>
                                </div>
                            `;

                            html += `
                                <a href="/search?q=${encodeURIComponent(query)}" class="suggest-view-all">
                                    <span>View all ${total} products for “${escapeHtml(query)}”</span>
                                    <span>→</span>
                                </a>
                            `;
                        } else if (categories.length === 0 && brands.length === 0) {
                            html += `
                                <div class="suggest-section" style="text-align:center; padding: 24px 16px;">
                                    <div style="font-size:24px; margin-bottom:8px;">🔎</div>
                                    <div style="font-size:13px; color:var(--text-secondary); margin-bottom:12px;">
                                        No direct live matches for <strong>“${escapeHtml(query)}”</strong>
                                    </div>
                                    <a href="/search?q=${encodeURIComponent(query)}" class="btn btn-secondary btn-sm" style="display:inline-flex;">
                                        Search full catalog &rarr;
                                    </a>
                                </div>
                            `;
                        }

                        popover.innerHTML = html;
                        popover.classList.add('active');
                        activeIndex = -1;
                    })
                    .catch(() => {});
            };

            input.addEventListener('focus', () => {
                updateClearBtn();
                if (input.value.trim() === '') {
                    renderRecentAndPopular();
                } else {
                    fetchSuggestions(input.value.trim());
                }
            });

            input.addEventListener('input', () => {
                updateClearBtn();
                const q = input.value.trim();
                clearTimeout(debounceTimer);
                if (q === '') {
                    renderRecentAndPopular();
                } else {
                    debounceTimer = setTimeout(() => {
                        fetchSuggestions(q);
                    }, 180);
                }
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    input.value = '';
                    updateClearBtn();
                    input.focus();
                    renderRecentAndPopular();
                });
            }

            if (form) {
                form.addEventListener('submit', () => {
                    const q = input.value.trim();
                    if (q) this.addRecent(q);
                });
            }

            // Keyboard navigation
            input.addEventListener('keydown', (e) => {
                if (!popover.classList.contains('active')) return;

                const items = popover.querySelectorAll('.suggest-product-item, .suggest-pill, .suggest-view-all');
                if (items.length === 0) return;

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = (activeIndex + 1) % items.length;
                    items.forEach((it, idx) => it.classList.toggle('selected', idx === activeIndex));
                    if (items[activeIndex]) items[activeIndex].scrollIntoView({ block: 'nearest' });
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = (activeIndex - 1 + items.length) % items.length;
                    items.forEach((it, idx) => it.classList.toggle('selected', idx === activeIndex));
                    if (items[activeIndex]) items[activeIndex].scrollIntoView({ block: 'nearest' });
                } else if (e.key === 'Enter') {
                    if (activeIndex >= 0 && items[activeIndex]) {
                        e.preventDefault();
                        const link = items[activeIndex].getAttribute('href');
                        if (link) {
                            const q = input.value.trim();
                            if (q) this.addRecent(q);
                            window.location.href = link;
                        } else if (items[activeIndex].hasAttribute('data-query')) {
                            input.value = items[activeIndex].getAttribute('data-query');
                            this.addRecent(input.value);
                            if (form) form.submit();
                        }
                    } else {
                        const q = input.value.trim();
                        if (q) this.addRecent(q);
                    }
                } else if (e.key === 'Escape') {
                    popover.classList.remove('active');
                }
            });

            // Click outside to close
            document.addEventListener('click', (e) => {
                if (!input.contains(e.target) && !popover.contains(e.target)) {
                    popover.classList.remove('active');
                }
            });
        }
    };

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

    // Auto-initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => SearchAutocomplete.init());
    } else {
        SearchAutocomplete.init();
    }

    // Expose Global APIs
    window.Toast = Toast;
    window.Modal = Modal;
    window.MobileNav = MobileNav;
    window.SearchAutocomplete = SearchAutocomplete;

})();
