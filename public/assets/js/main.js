/**
 * Premium Tech E-Commerce — Global Storefront UI Framework
 * Reusable Modals, Toasts, Drawer Navigation & Client UI Helpers
 */

(function () {
    'use strict';

    // Global Automatic CSRF Token Injection & Subdirectory Base URL Resolution
    const _originalFetch = window.fetch;
    if (_originalFetch) {
        window.fetch = function(url, options = {}) {
            // Auto-prefix base URL for relative API/page requests if running in subdirectory
            if (typeof url === 'string' && url.startsWith('/') && !url.startsWith('//')) {
                const base = window.TechStoreBaseUrl || (document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '');
                if (base && !url.startsWith(base)) {
                    url = base + url;
                }
            }

            if (options && options.method && ['POST', 'PUT', 'DELETE', 'PATCH'].includes(options.method.toUpperCase())) {
                const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (metaToken) {
                    options.headers = options.headers || {};
                    if (options.headers instanceof Headers) {
                        if (!options.headers.has('X-CSRF-TOKEN')) options.headers.append('X-CSRF-TOKEN', metaToken);
                    } else if (Array.isArray(options.headers)) {
                        options.headers.push(['X-CSRF-TOKEN', metaToken]);
                    } else {
                        options.headers['X-CSRF-TOKEN'] = options.headers['X-CSRF-TOKEN'] || metaToken;
                    }
                }
            }
            return _originalFetch.call(this, url, options);
        };
    }

    // Automatic base URL routing for internal links and forms when in subdirectory
    document.addEventListener('DOMContentLoaded', function() {
        const base = window.TechStoreBaseUrl || (document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '');
        if (base) {
            document.addEventListener('click', function(e) {
                const link = e.target.closest('a[href^="/"]');
                if (link) {
                    const href = link.getAttribute('href');
                    if (href && href.startsWith('/') && !href.startsWith('//') && !href.startsWith(base)) {
                        link.setAttribute('href', base + href);
                    }
                }
            }, true);

            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (form) {
                    const action = form.getAttribute('action');
                    if (action && action.startsWith('/') && !action.startsWith('//') && !action.startsWith(base)) {
                        form.setAttribute('action', base + action);
                    }
                }
            }, true);
        }
    });

    // Global Ultra-Smooth Skeleton Image Handler
    function initGlobalSkeletonImages() {
        var skeletonWraps = document.querySelectorAll('.img-skeleton-wrap');
        skeletonWraps.forEach(function(wrap) {
            var img = wrap.querySelector('img');
            if (!img) return;
            if (img.complete && img.naturalHeight !== 0) {
                img.classList.add('is-loaded');
                wrap.classList.add('loaded');
            } else {
                img.addEventListener('load', function() {
                    img.classList.add('is-loaded');
                    wrap.classList.add('loaded');
                }, { once: true });
                img.addEventListener('error', function() {
                    wrap.classList.add('loaded');
                }, { once: true });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGlobalSkeletonImages);
    } else {
        initGlobalSkeletonImages();
    }
    window.initGlobalSkeletonImages = initGlobalSkeletonImages;

    // Helper to resolve application URLs taking subdirectory base path into account
    function resolveAppUrl(path) {
        if (!path) path = '/';
        if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('//')) {
            return path;
        }
        let base = window.TechStoreBaseUrl || (document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '');
        if (!base) {
            const pathParts = window.location.pathname.split('/').filter(Boolean);
            if (pathParts.length > 0 && !['products', 'cart', 'checkout', 'wishlist', 'login', 'register', 'shop', 'deals', 'categories', 'compare', 'search', 'account', 'admin', 'api'].includes(pathParts[0])) {
                base = '/' + pathParts[0];
            }
        }
        if (base && !path.startsWith(base)) {
            return base + (path.startsWith('/') ? path : '/' + path);
        }
        return path;
    }
    window.resolveAppUrl = resolveAppUrl;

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
            toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
            toast.setAttribute('aria-live', 'polite');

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
        previousActiveElement: null,

        open(id) {
            const modal = document.getElementById(id);
            if (modal) {
                this.previousActiveElement = document.activeElement;
                modal.classList.add('active');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                const focusable = modal.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
                if (focusable) focusable.focus();
            }
        },

        close(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('active');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                if (this.previousActiveElement && typeof this.previousActiveElement.focus === 'function') {
                    this.previousActiveElement.focus();
                    this.previousActiveElement = null;
                }
            }
        },

        closeAll() {
            document.querySelectorAll('.modal-backdrop.active').forEach(m => {
                m.classList.remove('active');
                m.setAttribute('aria-hidden', 'true');
            });
            document.body.style.overflow = '';
            if (this.previousActiveElement && typeof this.previousActiveElement.focus === 'function') {
                this.previousActiveElement.focus();
                this.previousActiveElement = null;
            }
        }
    };

    // Mobile Navigation Controller
    const MobileNav = {
        isOpen: false,
        previousActiveElement: null,

        toggle() {
            const drawer = document.getElementById('mobile-drawer');
            const overlay = document.getElementById('mobile-drawer-overlay');
            const toggleBtn = document.getElementById('mobile-nav-toggle');
            if (!drawer) return;

            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.previousActiveElement = document.activeElement;
                drawer.style.transform = 'translateX(0)';
                drawer.setAttribute('aria-hidden', 'false');
                if (overlay) overlay.style.display = 'block';
                document.body.style.overflow = 'hidden';
                if (toggleBtn) {
                    toggleBtn.setAttribute('aria-expanded', 'true');
                }
                const firstFocusable = drawer.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
                if (firstFocusable) {
                    firstFocusable.focus();
                }
            } else {
                drawer.style.transform = 'translateX(-100%)';
                drawer.setAttribute('aria-hidden', 'true');
                if (overlay) overlay.style.display = 'none';
                document.body.style.overflow = '';
                if (toggleBtn) {
                    toggleBtn.setAttribute('aria-expanded', 'false');
                }
                if (this.previousActiveElement && typeof this.previousActiveElement.focus === 'function') {
                    this.previousActiveElement.focus();
                    this.previousActiveElement = null;
                } else if (toggleBtn) {
                    toggleBtn.focus();
                }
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
                    clearBtn.style.display = 'none';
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
                input.setAttribute('aria-expanded', 'true');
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
                        input.setAttribute('aria-expanded', 'true');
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
                    input.setAttribute('aria-expanded', 'false');
                }
            });

            // Click outside to close
            document.addEventListener('click', (e) => {
                if (!input.contains(e.target) && !popover.contains(e.target)) {
                    popover.classList.remove('active');
                    input.setAttribute('aria-expanded', 'false');
                }
            });
        }
    };

    // ==========================================================================
    // Phase 05 - Step 18: Product Details Interactive Controller
    // ==========================================================================
    const ProductDetails = {
        meta: null,
        currentImageIndex: 0,
        images: [],

        init() {
            const metaElem = document.getElementById('product-meta-json');
            if (!metaElem) return;

            try {
                this.meta = JSON.parse(metaElem.textContent || '{}');
            } catch (err) {
                console.warn('Failed to parse product metadata', err);
                return;
            }

            this.images = this.meta.images && this.meta.images.length > 0 ? this.meta.images : [this.meta.thumbnail];

            this.initGallery();
            this.initVariants();
            this.initQuantityStepper();
            this.initPurchaseButtons();
            this.initDeliveryEstimator();
            this.initTabs();
            this.initReviewsForm();
            this.initRecentlyViewed();
        },

        initGallery() {
            const mainImg = document.getElementById('gallery-main-image');
            const viewport = document.getElementById('gallery-viewport');
            const thumbs = document.querySelectorAll('.gallery-thumb');
            const fullscreenBtn = document.getElementById('gallery-fullscreen-btn');
            const zoomLens = document.getElementById('gallery-zoom-lens');
            const zoomWindow = document.getElementById('gallery-zoom-window');
            const mainVideo = document.getElementById('gallery-main-video');

            if (!mainImg || !viewport) return;

            // Thumbnail clicks
            thumbs.forEach((thumb, idx) => {
                thumb.addEventListener('click', () => {
                    thumbs.forEach(t => t.classList.remove('active'));
                    thumb.classList.add('active');
                    this.currentImageIndex = idx;

                    const type = thumb.getAttribute('data-type');
                    if (type === 'video') {
                        if (mainImg) mainImg.style.display = 'none';
                        if (zoomLens) zoomLens.style.display = 'none';
                        if (zoomWindow) zoomWindow.style.display = 'none';
                        if (mainVideo) {
                            mainVideo.style.display = 'block';
                            mainVideo.play().catch(() => {});
                        }
                    } else {
                        if (mainVideo) {
                            mainVideo.pause();
                            mainVideo.style.display = 'none';
                        }
                        if (mainImg) {
                            mainImg.style.display = 'block';
                            const newSrc = thumb.getAttribute('data-full-src');
                            if (newSrc) {
                                mainImg.style.opacity = '0';
                                setTimeout(() => {
                                    mainImg.src = newSrc;
                                    mainImg.setAttribute('data-zoom-src', newSrc);
                                    mainImg.style.opacity = '1';
                                }, 120);
                            }
                        }
                    }
                });
            });

            // Hover zoom lens
            if (zoomLens && zoomWindow) {
                viewport.addEventListener('mouseenter', () => {
                    if (mainVideo && mainVideo.style.display === 'block') return;
                    const currentSrc = mainImg.src;
                    zoomWindow.style.backgroundImage = `url("${currentSrc}")`;
                    zoomWindow.style.backgroundRepeat = 'no-repeat';
                    zoomWindow.style.backgroundSize = `${viewport.offsetWidth * 2}px ${viewport.offsetHeight * 2}px`;
                    zoomLens.style.opacity = '1';
                    zoomWindow.style.display = 'block';
                });

                viewport.addEventListener('mouseleave', () => {
                    zoomLens.style.opacity = '0';
                    zoomWindow.style.display = 'none';
                });

                viewport.addEventListener('mousemove', (e) => {
                    const rect = viewport.getBoundingClientRect();
                    let x = e.clientX - rect.left - (zoomLens.offsetWidth / 2);
                    let y = e.clientY - rect.top - (zoomLens.offsetHeight / 2);

                    const maxX = viewport.offsetWidth - zoomLens.offsetWidth;
                    const maxY = viewport.offsetHeight - zoomLens.offsetHeight;

                    x = Math.max(0, Math.min(x, maxX));
                    y = Math.max(0, Math.min(y, maxY));

                    zoomLens.style.left = `${x}px`;
                    zoomLens.style.top = `${y}px`;

                    const ratioX = x / maxX;
                    const ratioY = y / maxY;

                    zoomWindow.style.backgroundPosition = `${ratioX * 100}% ${ratioY * 100}%`;
                });
            }

            // Lightbox Modal
            const modal = document.getElementById('gallery-lightbox-modal');
            const lightboxImg = document.getElementById('lightbox-image');
            const lightboxClose = document.getElementById('lightbox-close-btn');
            const lightboxBackdrop = document.getElementById('lightbox-backdrop');
            const prevBtn = document.getElementById('lightbox-prev-btn');
            const nextBtn = document.getElementById('lightbox-next-btn');
            const counter = document.getElementById('lightbox-counter');

            const openLightbox = () => {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                updateLightboxImage();
            };

            const closeLightbox = () => {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.style.display = 'none';
                document.body.style.overflow = '';
            };

            const updateLightboxImage = () => {
                if (!lightboxImg || this.images.length === 0) return;
                lightboxImg.style.opacity = '0';
                setTimeout(() => {
                    lightboxImg.src = this.images[this.currentImageIndex];
                    lightboxImg.style.opacity = '1';
                    if (counter) counter.textContent = `Image ${this.currentImageIndex + 1} of ${this.images.length}`;
                }, 100);
            };

            if (fullscreenBtn) fullscreenBtn.addEventListener('click', openLightbox);
            if (lightboxClose) lightboxClose.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                closeLightbox();
            });
            if (lightboxBackdrop) lightboxBackdrop.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                closeLightbox();
            });

            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && modal.style.display !== 'none' && !modal.classList.contains('hidden')) {
                    closeLightbox();
                }
            });

            if (prevBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.currentImageIndex = (this.currentImageIndex - 1 + this.images.length) % this.images.length;
                    updateLightboxImage();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.currentImageIndex = (this.currentImageIndex + 1) % this.images.length;
                    updateLightboxImage();
                });
            }

            document.addEventListener('keydown', (e) => {
                if (!modal || modal.classList.contains('hidden')) return;
                if (e.key === 'ArrowLeft') {
                    this.currentImageIndex = (this.currentImageIndex - 1 + this.images.length) % this.images.length;
                    updateLightboxImage();
                } else if (e.key === 'ArrowRight') {
                    this.currentImageIndex = (this.currentImageIndex + 1) % this.images.length;
                    updateLightboxImage();
                } else if (e.key === 'Escape') {
                    closeLightbox();
                }
            });
        },

        initVariants() {
            const pills = document.querySelectorAll('.variant-pill');
            const selectedNameElem = document.getElementById('variant-selected-name');
            const displayPrice = document.getElementById('display-price');
            const displayRegularPrice = document.getElementById('display-regular-price');
            const regContainer = document.getElementById('regular-price-container');
            const discContainer = document.getElementById('discount-badge-container');
            const discPctElem = document.getElementById('display-discount-pct');
            const displaySku = document.getElementById('display-product-sku');
            const displayStock = document.getElementById('display-stock-status');
            const addCartBtn = document.getElementById('btn-add-to-cart');
            const addCartText = document.getElementById('btn-add-cart-text');
            const buyNowBtn = document.getElementById('btn-buy-now');
            const qtyInput = document.getElementById('product-quantity');

            pills.forEach(pill => {
                pill.addEventListener('click', () => {
                    if (pill.disabled || pill.classList.contains('disabled')) return;

                    pills.forEach(p => {
                        p.classList.remove('active');
                        p.setAttribute('aria-checked', 'false');
                    });
                    pill.classList.add('active');
                    pill.setAttribute('aria-checked', 'true');

                    const name = pill.getAttribute('data-name');
                    const sku = pill.getAttribute('data-sku');
                    const price = parseFloat(pill.getAttribute('data-price')) || 0;
                    const salePrice = parseFloat(pill.getAttribute('data-sale-price')) || null;
                    const stock = parseInt(pill.getAttribute('data-stock'), 10) || 50;
                    const variantId = pill.getAttribute('data-id') || pill.getAttribute('data-variant-id') || '';

                    if (selectedNameElem && name) selectedNameElem.textContent = name;
                    if (displaySku && sku) displaySku.textContent = sku;

                    const effectivePrice = (salePrice && salePrice > 0 && salePrice < price) ? salePrice : price;
                    const hasDiscount = salePrice && salePrice > 0 && salePrice < price;

                    if (displayPrice) displayPrice.textContent = effectivePrice.toLocaleString();

                    if (addCartBtn) {
                        addCartBtn.setAttribute('data-product-price', effectivePrice);
                        if (variantId) addCartBtn.setAttribute('data-variant-id', variantId);
                        if (name) addCartBtn.setAttribute('data-variant-name', name);
                    }
                    if (buyNowBtn) {
                        buyNowBtn.setAttribute('data-product-price', effectivePrice);
                        if (variantId) buyNowBtn.setAttribute('data-variant-id', variantId);
                        if (name) buyNowBtn.setAttribute('data-variant-name', name);
                    }

                    if (regContainer && displayRegularPrice) {
                        if (hasDiscount) {
                            regContainer.classList.remove('hidden');
                            displayRegularPrice.textContent = price.toLocaleString();
                        } else {
                            regContainer.classList.add('hidden');
                        }
                    }

                    if (discContainer && discPctElem) {
                        if (hasDiscount) {
                            discContainer.classList.remove('hidden');
                            const pct = Math.round(((price - salePrice) / price) * 100);
                            discPctElem.textContent = `${pct}% OFF`;
                        } else {
                            discContainer.classList.add('hidden');
                        }
                    }

                    // Stock status
                    if (displayStock) {
                        if (stock <= 0) {
                            displayStock.className = 'stock-status-badge out-of-stock';
                            displayStock.innerHTML = '<span class="status-dot"></span><span>Out of Stock</span>';
                            if (addCartBtn) {
                                addCartBtn.disabled = true;
                                if (addCartText) addCartText.textContent = 'Out of Stock';
                            }
                            if (buyNowBtn) buyNowBtn.disabled = true;
                        } else if (stock <= 5) {
                            displayStock.className = 'stock-status-badge low-stock';
                            displayStock.innerHTML = `<span class="status-dot"></span><span>Only ${stock} units remaining</span>`;
                            if (addCartBtn) {
                                addCartBtn.disabled = false;
                                if (addCartText) addCartText.textContent = 'Add to Cart';
                            }
                            if (buyNowBtn) buyNowBtn.disabled = false;
                        } else {
                            displayStock.className = 'stock-status-badge in-stock';
                            displayStock.innerHTML = `<span class="status-dot"></span><span>In Stock (${stock} available)</span>`;
                            if (addCartBtn) {
                                addCartBtn.disabled = false;
                                if (addCartText) addCartText.textContent = 'Add to Cart';
                            }
                            if (buyNowBtn) buyNowBtn.disabled = false;
                        }
                    }

                    if (qtyInput) {
                        qtyInput.max = Math.max(1, stock);
                        if (parseInt(qtyInput.value, 10) > stock) {
                            qtyInput.value = Math.max(1, stock);
                        }
                    }
                });
            });
        },

        initQuantityStepper() {
            const decBtn = document.getElementById('qty-decrement');
            const incBtn = document.getElementById('qty-increment');
            const qtyInput = document.getElementById('product-quantity');

            if (!qtyInput) return;

            const updateQty = (delta) => {
                let current = parseInt(qtyInput.value, 10) || 1;
                const min = parseInt(qtyInput.min, 10) || 1;
                const max = parseInt(qtyInput.max, 10) || 99;

                let next = current + delta;
                if (next < min) next = min;
                if (next > max) {
                    next = max;
                    if (window.Toast) window.Toast.info(`Maximum stock limit reached (${max} available)`);
                }

                qtyInput.value = next;
            };

            if (decBtn) decBtn.addEventListener('click', () => updateQty(-1));
            if (incBtn) incBtn.addEventListener('click', () => updateQty(1));
        },

        initPurchaseButtons() {
            const addCartBtn = document.getElementById('btn-add-to-cart');
            const addCartText = document.getElementById('btn-add-cart-text');
            const buyNowBtn = document.getElementById('btn-buy-now');

            if (addCartBtn) {
                addCartBtn.addEventListener('click', () => {
                    const pid = parseInt(addCartBtn.getAttribute('data-product-id') || this.meta?.id, 10);
                    const qty = parseInt(document.getElementById('product-quantity')?.value, 10) || 1;
                    const activePill = document.querySelector('.variant-pill.active');
                    const variantId = activePill ? parseInt(activePill.getAttribute('data-id') || activePill.getAttribute('data-variant-id') || addCartBtn.getAttribute('data-variant-id'), 10) : (parseInt(addCartBtn.getAttribute('data-variant-id'), 10) || null);

                    if (window.Cart) {
                        window.Cart.add(pid, qty, addCartBtn, variantId);
                    }
                });
            }

            if (buyNowBtn) {
                buyNowBtn.addEventListener('click', async () => {
                    const pid = parseInt(buyNowBtn.getAttribute('data-product-id') || this.meta?.id, 10);
                    const qty = parseInt(document.getElementById('product-quantity')?.value, 10) || 1;
                    const activePill = document.querySelector('.variant-pill.active');
                    const variantId = activePill ? parseInt(activePill.getAttribute('data-id') || activePill.getAttribute('data-variant-id') || buyNowBtn.getAttribute('data-variant-id'), 10) : (parseInt(buyNowBtn.getAttribute('data-variant-id'), 10) || null);

                    if (window.Cart) {
                        const success = await window.Cart.add(pid, qty, buyNowBtn, variantId);
                        if (success) {
                            window.location.href = resolveAppUrl('/checkout');
                        }
                    } else {
                        window.location.href = resolveAppUrl('/checkout');
                    }
                });
            }
        },

        initDeliveryEstimator() {
            const select = document.getElementById('delivery-destination');
            const nameElem = document.getElementById('delivery-estimate-name');
            const timeElem = document.getElementById('delivery-estimate-time');
            const costElem = document.getElementById('delivery-estimate-cost');

            if (!select || !costElem) return;

            const insideDhaka = this.meta?.shippingInsideDhaka || 60;
            const outsideDhaka = this.meta?.shippingOutsideDhaka || 120;

            select.addEventListener('change', () => {
                if (select.value === 'dhaka') {
                    if (nameElem) nameElem.textContent = 'Inside Dhaka Express';
                    if (timeElem) timeElem.textContent = '24–48 Hours Delivery';
                    costElem.textContent = `৳${insideDhaka}`;
                } else {
                    if (nameElem) nameElem.textContent = 'Outside Dhaka Courier';
                    if (timeElem) timeElem.textContent = '2–5 Working Days';
                    costElem.textContent = `৳${outsideDhaka}`;
                }
            });
        },

        initTabs() {
            const tabBtns = document.querySelectorAll('.tab-nav-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');
            const reviewLink = document.getElementById('reviews-count-link');

            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-target');
                    tabBtns.forEach(b => {
                        b.classList.remove('active');
                        b.setAttribute('aria-selected', 'false');
                    });
                    tabPanes.forEach(p => p.classList.remove('active'));

                    btn.classList.add('active');
                    btn.setAttribute('aria-selected', 'true');
                    const pane = document.getElementById(targetId);
                    if (pane) pane.classList.add('active');
                });
            });

            if (reviewLink) {
                reviewLink.addEventListener('click', (e) => {
                    e.preventDefault();
                    const revBtn = document.querySelector('.tab-nav-btn[data-target="tab-reviews"]');
                    if (revBtn) revBtn.click();
                    const container = document.getElementById('product-tabs-container');
                    if (container) container.scrollIntoView({ behavior: 'smooth' });
                });
            }

            // Check URL hash on load
            if (window.location.hash) {
                const cleanHash = window.location.hash.replace('#', '');
                if (cleanHash === 'tab-reviews' || cleanHash === 'reviews-tab' || cleanHash === 'reviews') {
                    const revBtn = document.querySelector('.tab-nav-btn[data-target="tab-reviews"]');
                    if (revBtn) revBtn.click();
                } else if (cleanHash === 'tab-specifications' || cleanHash === 'specs') {
                    const specBtn = document.querySelector('.tab-nav-btn[data-target="tab-specifications"]');
                    if (specBtn) specBtn.click();
                } else if (cleanHash === 'tab-description' || cleanHash === 'description') {
                    const descBtn = document.querySelector('.tab-nav-btn[data-target="tab-description"]');
                    if (descBtn) descBtn.click();
                } else if (cleanHash === 'tab-questions' || cleanHash === 'questions' || cleanHash === 'qa') {
                    const qBtn = document.querySelector('.tab-nav-btn[data-target="tab-questions"]');
                    if (qBtn) qBtn.click();
                }
            }
        },

        initReviewsForm() {
            const toggleBtn = document.getElementById('btn-toggle-review-form');
            const cancelBtn = document.getElementById('btn-cancel-review');
            const container = document.getElementById('review-form-container');

            if (toggleBtn && container) {
                toggleBtn.addEventListener('click', () => {
                    container.classList.toggle('hidden');
                    if (!container.classList.contains('hidden')) {
                        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }

            if (cancelBtn && container) {
                cancelBtn.addEventListener('click', () => {
                    container.classList.add('hidden');
                });
            }
        },

        initRecentlyViewed() {
            if (!this.meta || !this.meta.id) return;

            // Track this product using RecentlyViewed controller
            if (window.RecentlyViewed) {
                window.RecentlyViewed.add(this.meta);
            }

            // Render other recently viewed items in section if currently empty
            const section = document.getElementById('recently-viewed-section');
            const grid = document.getElementById('recently-viewed-grid');

            if (section && grid && (!grid.children || grid.children.length === 0)) {
                const list = window.RecentlyViewed ? window.RecentlyViewed.getList() : [];
                const otherItems = list.filter(item => parseInt(item.id, 10) !== parseInt(this.meta.id, 10));

                if (otherItems.length > 0) {
                    section.classList.remove('hidden');
                    grid.innerHTML = otherItems.slice(0, 4).map(p => `
                        <div class="product-card">
                            <div class="product-thumb-wrap">
                                <a href="/products/${p.slug || p.id}" style="width: 100%; height: 100%; display: flex;">
                                    <img src="${p.thumbnail || ''}" alt="${p.name || ''}" loading="lazy">
                                </a>
                            </div>
                            <div class="product-body">
                                <div class="product-meta">
                                    <span class="product-brand">${p.brand || ''}</span>
                                </div>
                                <h3 class="product-title-text">
                                    <a href="/products/${p.slug || p.id}">${p.name || ''}</a>
                                </h3>
                                <div class="product-price-row">
                                    <span class="price-current">৳${(p.price || 0).toLocaleString()}</span>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
            }

            // Hook clear button
            const clearBtn = document.getElementById('btn-clear-recently-viewed');
            if (clearBtn && window.RecentlyViewed) {
                clearBtn.addEventListener('click', () => window.RecentlyViewed.clear());
            }
        }
    };

    // Recently Viewed Controller (PRD Section 54, Step 20)
    const RecentlyViewed = {
        STORAGE_KEY: 'techstore_recently_viewed',

        getList() {
            try {
                const stored = localStorage.getItem(this.STORAGE_KEY);
                return stored ? (JSON.parse(stored) || []) : [];
            } catch (e) {
                return [];
            }
        },

        saveList(list) {
            try {
                localStorage.setItem(this.STORAGE_KEY, JSON.stringify(list.slice(0, 8)));
            } catch (e) {}
        },

        add(product) {
            if (!product || !product.id) return;
            const pid = parseInt(product.id, 10);
            if (isNaN(pid) || pid <= 0) return;

            const list = this.getList();
            const updated = [
                {
                    id: pid,
                    name: product.name,
                    slug: product.slug,
                    price: product.price,
                    thumbnail: product.thumbnail,
                    brand: product.brand || '',
                    rating: product.rating || 4.9,
                    reviews_count: product.reviews_count || 12,
                    stock: product.stock !== undefined ? product.stock : 10
                },
                ...list.filter(item => parseInt(item.id, 10) !== pid)
            ].slice(0, 8);

            this.saveList(updated);

            // Record to server database for logged-in users asynchronously
            try {
                fetch('/api/recently-viewed/record', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid })
                }).catch(() => {});
            } catch (e) {}
        },

        async clear() {
            if (!confirm('Are you sure you want to clear your recently viewed products history?')) {
                return;
            }

            localStorage.removeItem(this.STORAGE_KEY);

            try {
                await fetch('/api/recently-viewed/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
            } catch (e) {}

            // Hide section on product details page if present
            const section = document.getElementById('recently-viewed-section');
            if (section) section.classList.add('hidden');

            // Handle elements on dedicated recently viewed page if present
            const mainGrid = document.getElementById('recently-viewed-main-grid');
            const headerActions = document.getElementById('recently-viewed-header-actions');
            const pageBadge = document.getElementById('recently-viewed-page-badge');
            const emptyState = document.getElementById('recently-viewed-empty-state');

            if (mainGrid) mainGrid.style.display = 'none';
            if (headerActions) headerActions.style.display = 'none';
            if (pageBadge) pageBadge.style.display = 'none';
            if (emptyState) {
                emptyState.style.display = 'flex';
                emptyState.style.opacity = '0';
                setTimeout(() => {
                    emptyState.style.transition = 'opacity 0.3s ease';
                    emptyState.style.opacity = '1';
                }, 20);
            }

            if (window.Toast) window.Toast.info('Recently viewed history cleared.');
        },

        hydratePageGrid() {
            const list = this.getList();
            const mainGrid = document.getElementById('recently-viewed-main-grid');
            const emptyState = document.getElementById('recently-viewed-empty-state');
            const pageBadge = document.getElementById('recently-viewed-page-badge');
            const badgeNum = document.getElementById('recently-viewed-count-num');
            const headerActions = document.getElementById('recently-viewed-header-actions');

            if (list.length === 0) {
                if (mainGrid) mainGrid.style.display = 'none';
                if (headerActions) headerActions.style.display = 'none';
                if (pageBadge) pageBadge.style.display = 'none';
                if (emptyState) emptyState.style.display = 'flex';
                return;
            }

            if (mainGrid) {
                mainGrid.innerHTML = list.map(p => `
                    <div class="product-card">
                        <div class="product-thumb-wrap">
                            <a href="/products/${p.slug || p.id}" style="width: 100%; height: 100%; display: flex;">
                                <img src="${p.thumbnail || ''}" alt="${p.name || ''}" loading="lazy">
                            </a>
                            <div class="product-floating-actions">
                                <button 
                                    type="button" 
                                    class="action-btn-circle wishlist-btn" 
                                    title="Save to Wishlist"
                                    data-product-id="${p.id}"
                                    onclick="window.Wishlist ? window.Wishlist.toggle(${p.id}, this) : null"
                                >
                                    🤍
                                </button>
                            </div>
                        </div>
                        <div class="product-body">
                            <div class="product-category-brand">
                                ${p.brand || 'Flagship'}
                            </div>
                            <h3 class="product-title">
                                <a href="/products/${p.slug || p.id}">${p.name || ''}</a>
                            </h3>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span>${p.rating || 4.9}</span>
                                <span style="color: var(--text-muted);">(${p.reviews_count || 14})</span>
                            </div>
                            <div class="product-footer">
                                <div class="price-box">
                                    <span class="price-current">৳${(p.price || 0).toLocaleString()}</span>
                                </div>
                                <a href="/products/${p.slug || p.id}" class="btn btn-secondary btn-sm">
                                    View
                                </a>
                            </div>
                        </div>
                    </div>
                `).join('');

                mainGrid.style.display = '';
            }

            if (emptyState) emptyState.style.display = 'none';
            if (headerActions) headerActions.style.display = 'flex';
            if (pageBadge) pageBadge.style.display = 'inline-flex';
            if (badgeNum) badgeNum.textContent = list.length;
        },

        init() {
            // Check if any sync is pending
            const list = this.getList();
            if (list.length > 0) {
                const ids = list.map(item => item.id);
                try {
                    fetch('/api/recently-viewed/sync', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ product_ids: ids })
                    }).catch(() => {});
                } catch (e) {}
            }
        }
    };

    // Customer Wishlist Controller (PRD Section 53, Step 19)
    const Wishlist = {
        isBusy: false,

        /**
         * Toggle product presence in wishlist.
         */
        async toggle(productId, triggerBtn = null) {
            if (!productId || this.isBusy) return;

            const pid = parseInt(productId, 10);
            if (isNaN(pid) || pid <= 0) return;

            if (triggerBtn) {
                triggerBtn.classList.add('loading');
                triggerBtn.disabled = true;
            }

            try {
                const response = await fetch('/wishlist/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid })
                });

                if (response.status === 401) {
                    const data = await response.json().catch(() => ({}));
                    window.location.href = resolveAppUrl(data.redirect || '/login');
                    return;
                }

                if (!response.ok) {
                    throw new Error(`Server returned HTTP ${response.status}`);
                }

                const data = await response.json();

                if (data.require_login || data.redirect) {
                    window.location.href = resolveAppUrl(data.redirect || '/login');
                    return;
                }

                if (data.success) {
                    // Update header badges
                    this.updateBadges(data.count);

                    // Update trigger button state
                    this.updateTriggerBtnState(triggerBtn, data.in_wishlist);

                    // Also update any other buttons on page for this product
                    document.querySelectorAll(`[data-product-id="${pid}"]`).forEach(btn => {
                        if (btn.classList.contains('wishlist-btn') || btn.classList.contains('btn-wishlist-toggle')) {
                            this.updateTriggerBtnState(btn, data.in_wishlist);
                        }
                    });

                    // Toast notification
                    if (window.Toast) {
                        if (data.in_wishlist) {
                            window.Toast.success(data.message || 'Saved to Wishlist');
                            // Google Analytics GA4: add_to_wishlist Event (PRD Section 106 & Step 40)
                            if (window.TechAnalytics) {
                                window.TechAnalytics.addToWishlist({
                                    id: pid,
                                    name: (triggerBtn && triggerBtn.getAttribute('data-product-name')) || ('Product #' + pid),
                                    price: (triggerBtn && parseFloat(triggerBtn.getAttribute('data-product-price') || 0)) || 0
                                });
                            }
                        } else {
                            window.Toast.info(data.message || 'Removed from Wishlist');
                        }
                    }

                    // If on the wishlist page and an item was removed, animate-out row
                    if (!data.in_wishlist) {
                        this.handleRowRemoval(pid, data.count);
                    }
                } else {
                    if (window.Toast) window.Toast.error(data.message || 'Could not update wishlist.');
                }
            } catch (err) {
                console.error('[Wishlist.toggle] Error:', err);
                if (window.Toast) window.Toast.error('Network error updating wishlist.');
            } finally {
                if (triggerBtn) {
                    triggerBtn.classList.remove('loading');
                    triggerBtn.disabled = false;
                }
            }
        },

        /**
         * Remove an item directly from the wishlist (e.g. from wishlist table).
         */
        async remove(productId) {
            const pid = parseInt(productId, 10);
            if (isNaN(pid) || pid <= 0 || this.isBusy) return;

            const row = document.getElementById(`wishlist-item-row-${pid}`);
            if (row) {
                row.style.opacity = '0.4';
                row.style.pointerEvents = 'none';
            }

            try {
                const response = await fetch(`/wishlist/remove/${pid}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid })
                });

                const data = await response.json();
                if (data.success) {
                    this.updateBadges(data.count);
                    this.handleRowRemoval(pid, data.count);
                    if (window.Toast) window.Toast.info(data.message || 'Item removed from Wishlist');
                } else {
                    if (row) {
                        row.style.opacity = '1';
                        row.style.pointerEvents = '';
                    }
                    if (window.Toast) window.Toast.error(data.message || 'Could not remove item.');
                }
            } catch (err) {
                console.error('[Wishlist.remove] Error:', err);
                if (row) {
                    row.style.opacity = '1';
                    row.style.pointerEvents = '';
                }
                if (window.Toast) window.Toast.error('Network error removing item.');
            }
        },

        /**
         * Clear all items in wishlist.
         */
        async clear() {
            if (!confirm('Are you sure you want to clear your entire wishlist?')) {
                return;
            }

            try {
                const response = await fetch('/wishlist/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    this.updateBadges(0);
                    this.renderEmptyState();
                    if (window.Toast) window.Toast.info('Your wishlist has been cleared.');
                }
            } catch (err) {
                console.error('[Wishlist.clear] Error:', err);
                if (window.Toast) window.Toast.error('Could not clear wishlist.');
            }
        },

        /**
         * Add product to cart from wishlist.
         */
        addToCart(productId, triggerBtn = null) {
            const name = triggerBtn?.getAttribute('data-product-name') || 'Product';
            if (window.Cart && typeof window.Cart.add === 'function') {
                window.Cart.add(productId, 1);
            } else if (window.Toast) {
                window.Toast.success(`Added ${name} to cart!`);
            }
        },

        /**
         * Add all available in-stock products from wishlist to cart.
         */
        async addAllToCart(triggerBtn = null) {
            const buttons = document.querySelectorAll('.btn-wishlist-cart:not(:disabled)');
            if (!buttons || buttons.length === 0) {
                if (window.Toast) window.Toast.info('No available in-stock items to add.');
                return;
            }

            if (triggerBtn) {
                triggerBtn.disabled = true;
                triggerBtn.classList.add('loading');
            }

            let addedCount = 0;
            for (const btn of buttons) {
                const pid = parseInt(btn.getAttribute('data-product-id'), 10);
                if (pid) {
                    try {
                        const res = await fetch('/cart/add', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({ product_id: pid, quantity: 1 })
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            addedCount++;
                            if (window.Cart && typeof window.Cart.updateBadges === 'function' && data.items_count) {
                                window.Cart.updateBadges(data.items_count);
                            }
                        }
                    } catch (e) {
                        console.error('Error adding wishlist item to cart:', e);
                    }
                }
            }

            if (triggerBtn) {
                triggerBtn.disabled = false;
                triggerBtn.classList.remove('loading');
            }

            if (addedCount > 0) {
                if (window.Toast) window.Toast.success(`Added ${addedCount} wishlist item${addedCount > 1 ? 's' : ''} to cart!`);
            }
        },

        /**
         * Update visual button state (heart filled/empty and active class).
         */
        updateTriggerBtnState(btn, inWishlist) {
            if (!btn) return;

            if (inWishlist) {
                btn.classList.add('active');
                btn.setAttribute('title', 'Remove from Wishlist');
                const svg = btn.querySelector('svg');
                if (svg) {
                    svg.setAttribute('fill', '#EF4444');
                    svg.setAttribute('stroke', '#EF4444');
                } else {
                    btn.innerHTML = '❤️';
                }
            } else {
                btn.classList.remove('active');
                btn.setAttribute('title', 'Save to Wishlist');
                const svg = btn.querySelector('svg');
                if (svg) {
                    svg.setAttribute('fill', 'none');
                    svg.setAttribute('stroke', 'currentColor');
                } else {
                    btn.innerHTML = '🤍';
                }
            }
        },

        /**
         * Smoothly animate out and remove item row on wishlist page.
         */
        handleRowRemoval(productId, remainingCount) {
            const row = document.getElementById(`wishlist-item-row-${productId}`);
            if (row) {
                row.style.transition = 'all 0.3s cubic-bezier(0.16, 1, 0.3, 1)';
                row.style.opacity = '0';
                row.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    row.remove();
                    if (remainingCount <= 0) {
                        this.renderEmptyState();
                    }
                }, 300);
            } else if (remainingCount <= 0) {
                this.renderEmptyState();
            }

            // Update page count badge if on wishlist page
            const pageBadgeNum = document.getElementById('wishlist-page-count-num');
            if (pageBadgeNum) {
                pageBadgeNum.textContent = remainingCount;
            }
        },

        /**
         * Switch view on wishlist page to empty state.
         */
        renderEmptyState() {
            const tableWrap = document.getElementById('wishlist-table-wrapper');
            const actions = document.getElementById('wishlist-header-actions');
            const emptyState = document.getElementById('wishlist-empty-state');
            const pageBadgeNum = document.getElementById('wishlist-page-count-num');

            if (tableWrap) tableWrap.style.display = 'none';
            if (actions) actions.style.display = 'none';
            if (emptyState) {
                emptyState.style.display = 'flex';
                emptyState.style.opacity = '0';
                emptyState.style.transform = 'translateY(12px)';
                setTimeout(() => {
                    emptyState.style.transition = 'all 0.4s ease';
                    emptyState.style.opacity = '1';
                    emptyState.style.transform = 'translateY(0)';
                }, 50);
            }
            if (pageBadgeNum) pageBadgeNum.textContent = '0';
        },

        /**
         * Update badge numbers across desktop header, mobile drawer, etc.
         */
        updateBadges(count) {
            const val = parseInt(count, 10) || 0;
            const badges = document.querySelectorAll('#header-wishlist-badge, #mobile-wishlist-badge, .header-wishlist-badge');
            badges.forEach(b => {
                b.textContent = val;
                if (val > 0) {
                    b.style.display = b.id === 'mobile-wishlist-badge' ? 'inline-flex' : 'flex';
                } else {
                    b.style.display = 'none';
                }
            });
        },

        /**
         * Initial check / fetch if required.
         */
        init() {
            // Check active state of buttons if needed
        }
    };

    // Product Comparison Controller (PRD Section 52, Step 21)
    const Compare = {
        STORAGE_KEY: 'techstore_compare_ids',
        MAX_ITEMS: 4,
        isBusy: false,

        /**
         * Get array of numeric product IDs currently in compare.
         */
        getIds() {
            try {
                const stored = localStorage.getItem(this.STORAGE_KEY);
                if (!stored) return [];
                const parsed = JSON.parse(stored);
                return Array.isArray(parsed) ? parsed.map(n => parseInt(n, 10)).filter(n => !isNaN(n) && n > 0) : [];
            } catch (e) {
                return [];
            }
        },

        /**
         * Save array of IDs to localStorage and sync bar / button states.
         */
        saveIds(ids) {
            const clean = Array.from(new Set(ids.map(n => parseInt(n, 10)).filter(n => !isNaN(n) && n > 0))).slice(0, this.MAX_ITEMS);
            try {
                localStorage.setItem(this.STORAGE_KEY, JSON.stringify(clean));
            } catch (e) {}
            this.updateButtonStates(clean);
            this.updateBar(clean);
            this.updateBadges(clean.length);
            return clean;
        },

        /**
         * Toggle product presence in comparison.
         */
        async toggle(productId, triggerBtn = null) {
            const pid = parseInt(productId, 10);
            if (isNaN(pid) || pid <= 0 || this.isBusy) return;

            const currentIds = this.getIds();
            const exists = currentIds.includes(pid);

            if (!exists && currentIds.length >= this.MAX_ITEMS) {
                if (window.Toast) {
                    window.Toast.warning('Maximum 4 products can be compared at a time. Remove one to add this.');
                }
                return;
            }

            if (triggerBtn) {
                triggerBtn.classList.add('loading');
                triggerBtn.disabled = true;
            }
            this.isBusy = true;

            try {
                const endpoint = exists ? '/compare/remove' : '/compare/add';
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    let updatedIds;
                    if (exists) {
                        updatedIds = currentIds.filter(id => id !== pid);
                        if (window.Toast) window.Toast.info(data.message || 'Removed from comparison');
                    } else {
                        updatedIds = [...currentIds, pid];
                        if (window.Toast) window.Toast.success(data.message || 'Added to comparison matrix');
                    }

                    this.saveIds(updatedIds);

                    // If on /compare page and removed, reload or redirect
                    if (exists && window.location.pathname.includes('/compare')) {
                        setTimeout(() => {
                            if (updatedIds.length > 0) {
                                window.location.href = resolveAppUrl(`/compare?ids=${updatedIds.join(',')}`);
                            } else {
                                window.location.href = resolveAppUrl('/compare');
                            }
                        }, 250);
                    }
                } else {
                    if (window.Toast) {
                        window.Toast.error(data.message || 'Could not update comparison.');
                    }
                }
            } catch (err) {
                console.error('[Compare.toggle] Error:', err);
                if (window.Toast) window.Toast.error('Network error updating comparison.');
            } finally {
                this.isBusy = false;
                if (triggerBtn) {
                    triggerBtn.classList.remove('loading');
                    triggerBtn.disabled = false;
                }
            }
        },

        /**
         * Explicitly remove product from comparison.
         */
        async remove(productId) {
            const pid = parseInt(productId, 10);
            if (isNaN(pid) || pid <= 0) return;

            try {
                const response = await fetch(`/compare/remove/${pid}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid })
                });

                const data = await response.json();
                if (data.success) {
                    const currentIds = this.getIds().filter(id => id !== pid);
                    this.saveIds(currentIds);

                    if (window.Toast) window.Toast.info(data.message || 'Product removed from comparison');

                    // If on /compare page, navigate with updated list
                    if (window.location.pathname.includes('/compare')) {
                        if (currentIds.length > 0) {
                            window.location.href = resolveAppUrl(`/compare?ids=${currentIds.join(',')}`);
                        } else {
                            window.location.href = resolveAppUrl('/compare');
                        }
                    }
                } else if (window.Toast) {
                    window.Toast.error(data.message || 'Could not remove product.');
                }
            } catch (err) {
                console.error('[Compare.remove] Error:', err);
                if (window.Toast) window.Toast.error('Network error removing product.');
            }
        },

        /**
         * Clear all items in comparison.
         */
        async clear() {
            if (!confirm('Are you sure you want to clear your comparison matrix?')) {
                return;
            }

            try {
                const response = await fetch('/compare/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    this.saveIds([]);
                    if (window.Toast) window.Toast.info('Comparison cleared.');

                    if (window.location.pathname.includes('/compare')) {
                        window.location.href = resolveAppUrl('/compare');
                    }
                }
            } catch (err) {
                console.error('[Compare.clear] Error:', err);
                if (window.Toast) window.Toast.error('Network error clearing comparison.');
            }
        },

        /**
         * Toggle highlighting difference rows in compare table.
         */
        toggleHighlightDifferences(isChecked) {
            const tableWrap = document.getElementById('compare-table-wrapper');
            const table = document.getElementById('compare-matrix-table');
            if (tableWrap) {
                tableWrap.classList.toggle('highlight-diff-active', isChecked);
            }
            if (table) {
                table.classList.toggle('highlight-diff-active', isChecked);
            }
        },

        /**
         * Update visual active state of compare buttons across the page.
         */
        updateButtonStates(ids) {
            const idList = ids || this.getIds();
            document.querySelectorAll('.compare-btn, .btn-compare-toggle').forEach(btn => {
                const pid = parseInt(btn.getAttribute('data-product-id'), 10);
                if (pid && idList.includes(pid)) {
                    btn.classList.add('active');
                    btn.setAttribute('title', 'Remove from Comparison');
                    btn.setAttribute('aria-pressed', 'true');
                } else {
                    btn.classList.remove('active');
                    btn.setAttribute('title', 'Compare Hardware');
                    btn.setAttribute('aria-pressed', 'false');
                }
            });
        },

        /**
         * Update header / mobile badges if present.
         */
        updateBadges(count) {
            const val = parseInt(count, 10) || 0;
            const badges = document.querySelectorAll('#header-compare-badge, #mobile-compare-badge, .header-compare-badge');
            badges.forEach(b => {
                b.textContent = val;
                if (val > 0) {
                    b.style.display = b.id === 'mobile-compare-badge' ? 'inline-flex' : 'flex';
                } else {
                    b.style.display = 'none';
                }
            });
        },

        /**
         * Render or update floating comparison dock at bottom of viewport.
         */
        updateBar(ids) {
            const currentIds = ids || this.getIds();
            let bar = document.getElementById('floating-compare-bar');

            // Do not show floating bar if user is already on the compare page or if no items
            if (window.location.pathname.startsWith('/compare') || currentIds.length === 0) {
                if (bar) {
                    bar.style.opacity = '0';
                    bar.style.transform = 'translateX(-50%) translateY(40px)';
                    setTimeout(() => { if (bar) bar.remove(); }, 350);
                }
                return;
            }

            if (!bar) {
                bar = document.createElement('div');
                bar.id = 'floating-compare-bar';
                bar.className = 'floating-compare-bar';
                document.body.appendChild(bar);
            }

            const count = currentIds.length;
            const queryIds = currentIds.join(',');

            bar.innerHTML = `
                <div class="floating-bar-left">
                    <span class="floating-bar-icon">⚖️</span>
                    <div class="floating-bar-text">
                        <strong>Compare Hardware</strong>
                        <span class="floating-bar-counter">${count} of 4 selected</span>
                    </div>
                </div>
                <div class="floating-bar-actions">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="window.Compare.clear()" style="color: var(--text-muted); font-size: 13px;">
                        Clear
                    </button>
                    <a href="/compare?ids=${queryIds}" class="btn btn-primary btn-sm floating-bar-cta" style="gap: 6px;">
                        <span>Compare Now (${count})</span>
                        <span>→</span>
                    </a>
                </div>
            `;

            // Animate in
            requestAnimationFrame(() => {
                bar.style.opacity = '1';
                bar.style.transform = 'translateX(-50%) translateY(0)';
            });
        },

        /**
         * Initialize comparison client module.
         */
        async init() {
            // Read local storage IDs
            let ids = this.getIds();

            // Check if on compare page with difference checkbox pre-checked
            const toggleDiff = document.getElementById('toggle-highlight-diff');
            if (toggleDiff && toggleDiff.checked) {
                this.toggleHighlightDifferences(true);
            }

            // Sync with server if session has items
            try {
                const res = await fetch('/api/compare', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data && Array.isArray(data.products)) {
                        const serverIds = data.products.map(p => parseInt(p.id, 10));
                        if (ids.length === 0 && serverIds.length > 0) {
                            ids = serverIds;
                            localStorage.setItem(this.STORAGE_KEY, JSON.stringify(ids));
                        }
                    }
                }
            } catch (e) {}

            this.updateButtonStates(ids);
            this.updateBar(ids);
            this.updateBadges(ids.length);
        }
    };

    // Shopping Cart Controller (PRD Section 55 & 56, Phase 07 - Step 22)
    const Cart = {
        isBusy: false,

        /**
         * Add product to cart via AJAX.
         */
        async add(productId, quantity = 1, triggerBtn = null, variantId = null) {
            const pid = parseInt(productId, 10);
            const qty = Math.max(1, parseInt(quantity, 10) || 1);
            if (isNaN(pid) || pid <= 0 || this.isBusy) return false;

            if (triggerBtn) {
                triggerBtn.classList.add('loading');
                triggerBtn.disabled = true;
            }
            this.isBusy = true;

            try {
                const response = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        product_id: pid,
                        quantity: qty,
                        variant_id: variantId
                    })
                });

                if (response.status === 401) {
                    const data = await response.json().catch(() => ({}));
                    window.location.href = resolveAppUrl(data.redirect || '/login');
                    return false;
                }

                const data = await response.json().catch(() => ({}));

                if (response.ok && data.success) {
                    this.updateBadges(data.items_count);

                    // Google Analytics GA4: add_to_cart Event (PRD Section 106 & Step 40)
                    if (window.TechAnalytics) {
                        window.TechAnalytics.addToCart({
                            id: pid,
                            name: (triggerBtn && triggerBtn.getAttribute('data-product-name')) || ('Product #' + pid),
                            price: (triggerBtn && parseFloat(triggerBtn.getAttribute('data-product-price') || 0)) || 0,
                            quantity: qty,
                            variant: variantId
                        });
                    }

                    if (window.Toast) {
                        window.Toast.success(data.message || 'Added to your cart!');
                    }

                    // Visual feedback on button
                    if (triggerBtn) {
                        const originalHtml = triggerBtn.innerHTML;
                        triggerBtn.classList.add('btn-success');
                        setTimeout(() => {
                            triggerBtn.classList.remove('btn-success');
                        }, 1800);
                    }

                    return true;
                } else {
                    if (response.status === 401 || data.require_login || data.redirect) {
                        window.location.href = resolveAppUrl(data.redirect || '/login');
                        return false;
                    }

                    if (window.Toast) {
                        window.Toast.error(data.message || 'Could not add product to cart.');
                    }
                    return false;
                }
            } catch (err) {
                console.error('[Cart.add] Error:', err);
                if (window.Toast) window.Toast.error('Network error adding product to cart.');
                return false;
            } finally {
                this.isBusy = false;
                if (triggerBtn) {
                    triggerBtn.classList.remove('loading');
                    triggerBtn.disabled = false;
                }
            }
        },

        /**
         * Step quantity from [+] / [-] buttons in cart table.
         */
        stepQuantity(itemId, delta) {
            const input = document.getElementById(`qty-input-${itemId}`);
            if (!input) return;

            const currentVal = parseInt(input.value, 10) || 1;
            const maxStock = parseInt(input.getAttribute('data-stock'), 10) || 9999;
            const newVal = currentVal + delta;

            if (newVal < 1) {
                if (confirm('Remove this item from your cart?')) {
                    this.remove(itemId);
                }
                return;
            }

            if (newVal > maxStock) {
                if (window.Toast) {
                    window.Toast.warning(`Only ${maxStock} units available in stock.`);
                }
                const hint = document.getElementById(`stock-hint-${itemId}`);
                if (hint) {
                    hint.textContent = `Max available: ${maxStock}`;
                    hint.style.display = 'block';
                    setTimeout(() => { hint.style.display = 'none'; }, 3000);
                }
                return;
            }

            input.value = newVal;
            this.updateQuantity(itemId, newVal, input);
        },

        /**
         * Update cart item quantity via AJAX with real-time stock validation and instant DOM update.
         */
        async updateQuantity(itemId, newQuantity, inputEl = null) {
            const iid = parseInt(itemId, 10);
            const qty = parseInt(newQuantity, 10);
            if (isNaN(iid) || iid <= 0) return;

            const row = document.getElementById(`cart-item-row-${iid}`);
            if (row) row.style.opacity = '0.6';

            try {
                const response = await fetch(`/cart/update/${iid}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ item_id: iid, quantity: qty })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    if (data.removed) {
                        this.handleRowRemoval(iid, data.cart_summary);
                        if (window.Toast) window.Toast.info(data.message || 'Item removed from cart.');
                    } else {
                        // Update line total on screen
                        const lineTotalEl = document.getElementById(`line-total-${iid}`);
                        if (lineTotalEl) {
                            lineTotalEl.textContent = data.formatted_line_total || `৳${Math.round(data.line_total).toLocaleString()}`;
                        }

                        // Update plus/minus button states for stock boundary
                        const plusBtn = row?.querySelector('.qty-btn-plus');
                        const stock = inputEl ? parseInt(inputEl.getAttribute('data-stock'), 10) : 9999;
                        if (plusBtn && stock) {
                            plusBtn.disabled = qty >= stock;
                        }

                        // Update order summary card
                        this.updateSummaryCard(data.cart_summary);
                        this.updateBadges(data.items_count);

                        if (row) row.style.opacity = '1';
                    }
                } else {
                    if (row) row.style.opacity = '1';
                    if (inputEl && data.current_quantity !== undefined) {
                        inputEl.value = data.current_quantity;
                    }
                    if (window.Toast) {
                        window.Toast.error(data.message || 'Could not update quantity.');
                    }
                }
            } catch (err) {
                console.error('[Cart.updateQuantity] Error:', err);
                if (row) row.style.opacity = '1';
                if (window.Toast) window.Toast.error('Network error updating quantity.');
            }
        },

        /**
         * Remove item from cart via AJAX.
         */
        async remove(itemId) {
            const iid = parseInt(itemId, 10);
            if (isNaN(iid) || iid <= 0) return;

            const row = document.getElementById(`cart-item-row-${iid}`);
            if (row) {
                row.style.transition = 'all 0.3s ease';
                row.style.opacity = '0.3';
                row.style.transform = 'translateX(20px)';
            }

            try {
                const response = await fetch(`/cart/remove/${iid}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ item_id: iid })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Google Analytics GA4: remove_from_cart Event (PRD Section 106 & Step 40)
                    if (window.TechAnalytics) {
                        var prodTitle = row ? (row.querySelector('.cart-product-title')?.textContent?.trim() || 'Cart Item') : 'Cart Item';
                        window.TechAnalytics.removeFromCart({
                            id: iid,
                            name: prodTitle,
                            quantity: 1
                        });
                    }

                    this.handleRowRemoval(iid, data.cart_summary);
                    if (window.Toast) window.Toast.info(data.message || 'Item removed from your cart.');
                } else {
                    if (row) {
                        row.style.opacity = '1';
                        row.style.transform = '';
                    }
                    if (window.Toast) window.Toast.error(data.message || 'Could not remove item.');
                }
            } catch (err) {
                console.error('[Cart.remove] Error:', err);
                if (row) {
                    row.style.opacity = '1';
                    row.style.transform = '';
                }
                if (window.Toast) window.Toast.error('Network error removing item.');
            }
        },

        /**
         * Handle animated removal of a cart row and empty state transition.
         */
        handleRowRemoval(itemId, summary) {
            const row = document.getElementById(`cart-item-row-${itemId}`);
            if (row) {
                row.style.transition = 'all 0.3s ease';
                row.style.opacity = '0';
                row.style.transform = 'translateX(30px)';
                setTimeout(() => {
                    row.remove();
                    this.updateSummaryCard(summary);
                    this.updateBadges(summary?.items_count || 0);

                    // If cart is now empty, render empty state
                    if (!summary || summary.items_count === 0 || summary.is_empty) {
                        this.renderEmptyState();
                    }
                }, 300);
            }
        },

        /**
         * Clear all items in cart.
         */
        async clear() {
            if (!confirm('Are you sure you want to clear your shopping cart?')) {
                return;
            }

            try {
                const response = await fetch('/cart/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    this.updateBadges(0);
                    this.renderEmptyState();
                    if (window.Toast) window.Toast.info('Your cart has been cleared.');
                } else if (window.Toast) {
                    window.Toast.error(data.message || 'Could not clear cart.');
                }
            } catch (err) {
                console.error('[Cart.clear] Error:', err);
                if (window.Toast) window.Toast.error('Network error clearing cart.');
            }
        },

        /**
         * Update the Order Summary Card DOM elements.
         */
        updateSummaryCard(summary) {
            if (!summary) return;

            const subtotalEl = document.getElementById('summary-subtotal');
            const shippingEl = document.getElementById('summary-shipping');
            const discountEl = document.getElementById('summary-discount');
            const discountRow = document.getElementById('summary-discount-row');
            const totalEl = document.getElementById('summary-total');
            const headerCount = document.getElementById('cart-header-count');
            const badge = document.getElementById('cart-header-badge');

            // Free shipping meter elements
            const freeMsg = document.getElementById('free-shipping-message');
            const freeFill = document.getElementById('free-shipping-fill');

            if (subtotalEl) subtotalEl.textContent = `৳${Math.round(summary.subtotal).toLocaleString()}`;
            if (shippingEl) {
                shippingEl.innerHTML = summary.shipping === 0 && summary.subtotal > 0
                    ? '<span style="color: #34D399; font-weight: 700;">FREE</span>'
                    : `৳${Math.round(summary.shipping).toLocaleString()}`;
            }

            if (discountRow && discountEl) {
                if (summary.discount > 0) {
                    discountRow.style.display = 'flex';
                    discountEl.textContent = `-৳${Math.round(summary.discount).toLocaleString()}`;
                    const codeEl = document.getElementById('summary-coupon-code');
                    if (codeEl && summary.coupon_code) codeEl.textContent = summary.coupon_code;
                } else {
                    discountRow.style.display = 'none';
                }
            }

            // Sync coupon input vs active coupon badge (PRD Section 57)
            const couponActiveBadge = document.getElementById('coupon-active-badge');
            const couponForm = document.getElementById('form-coupon-apply');
            const couponCodeEl = document.getElementById('coupon-applied-code');
            const couponDescEl = document.getElementById('coupon-applied-desc');

            if (couponActiveBadge && couponForm) {
                if (summary.coupon_code && summary.discount > 0) {
                    couponActiveBadge.style.display = 'flex';
                    couponForm.style.display = 'none';
                    if (couponCodeEl) couponCodeEl.textContent = summary.coupon_code;
                    if (couponDescEl) couponDescEl.textContent = `Coupon applied — You saved ৳${Math.round(summary.discount).toLocaleString()}`;
                } else {
                    couponActiveBadge.style.display = 'none';
                    couponForm.style.display = 'flex';
                }
            }

            if (totalEl) totalEl.textContent = `৳${Math.round(summary.total).toLocaleString()}`;

            if (headerCount) headerCount.textContent = summary.items_count;
            if (badge) {
                badge.innerHTML = `<span id="cart-header-count">${summary.items_count}</span> ${summary.items_count === 1 ? 'Item' : 'Items'}`;
            }

            // Update free shipping bar
            if (freeFill) {
                freeFill.style.width = `${summary.free_shipping_pct || 0}%`;
            }
            if (freeMsg) {
                if (summary.is_free_shipping) {
                    freeMsg.innerHTML = '<strong style="color: #34D399;">You unlocked FREE Express Delivery!</strong>';
                } else {
                    const toFree = Math.round(summary.amount_to_free_shipping || 0);
                    freeMsg.innerHTML = `Add <strong style="color: #EA580C; font-family: monospace;">৳${toFree.toLocaleString()}</strong> more for <strong>FREE Delivery</strong>`;
                }
            }
        },

        /**
         * Apply coupon code to cart (PRD Section 57).
         */
        async applyCoupon(code) {
            const rawCode = (code || '').trim().toUpperCase();
            const feedbackEl = document.getElementById('coupon-feedback-msg');
            const applyBtn = document.getElementById('btn-apply-coupon');

            if (!rawCode) {
                if (feedbackEl) {
                    feedbackEl.style.display = 'block';
                    feedbackEl.className = 'coupon-feedback-msg error';
                    feedbackEl.textContent = 'Please enter a coupon code.';
                }
                Toast.error('Please enter a coupon code.');
                return;
            }

            if (applyBtn) {
                applyBtn.disabled = true;
                applyBtn.classList.add('loading');
            }
            if (feedbackEl) {
                feedbackEl.style.display = 'none';
            }

            try {
                const res = await fetch('/api/cart/coupon/apply', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ code: rawCode, coupon_code: rawCode })
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    if (feedbackEl) {
                        feedbackEl.style.display = 'block';
                        feedbackEl.className = 'coupon-feedback-msg success';
                        feedbackEl.textContent = data.message || `Coupon applied — You saved ৳${Math.round(data.discount || 0).toLocaleString()}`;
                    }
                    Toast.success(data.message || 'Coupon applied successfully!');

                    if (data.cart_summary) {
                        this.updateDOMSummary(data.cart_summary);
                    }
                } else {
                    const errMsg = data.message || 'This coupon is invalid or expired.';
                    if (feedbackEl) {
                        feedbackEl.style.display = 'block';
                        feedbackEl.className = 'coupon-feedback-msg error';
                        feedbackEl.textContent = errMsg;
                    }
                    Toast.error(errMsg);
                }
            } catch (err) {
                console.error('Coupon apply failed:', err);
                if (feedbackEl) {
                    feedbackEl.style.display = 'block';
                    feedbackEl.className = 'coupon-feedback-msg error';
                    feedbackEl.textContent = 'Failed to apply coupon. Please try again.';
                }
                Toast.error('Network error while applying coupon.');
            } finally {
                if (applyBtn) {
                    applyBtn.disabled = false;
                    applyBtn.classList.remove('loading');
                }
            }
        },

        /**
         * Remove active coupon from cart.
         */
        async removeCoupon() {
            const feedbackEl = document.getElementById('coupon-feedback-msg');
            const removeBtn = document.getElementById('btn-remove-coupon');
            const inputCode = document.getElementById('coupon-input-code');

            if (removeBtn) removeBtn.disabled = true;

            try {
                const res = await fetch('/api/cart/coupon/remove', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    if (inputCode) inputCode.value = '';
                    if (feedbackEl) {
                        feedbackEl.style.display = 'none';
                    }
                    Toast.info(data.message || 'Coupon removed.');

                    if (data.cart_summary) {
                        this.updateDOMSummary(data.cart_summary);
                    }
                } else {
                    Toast.error(data.message || 'Failed to remove coupon.');
                }
            } catch (err) {
                console.error('Coupon removal failed:', err);
                Toast.error('Network error while removing coupon.');
            } finally {
                if (removeBtn) removeBtn.disabled = false;
            }
        },

        /**
         * Switch page to empty cart state.
         */
        renderEmptyState() {
            const mainCol = document.getElementById('cart-main-col');
            const summaryCol = document.getElementById('cart-summary-col');
            const emptyState = document.getElementById('cart-empty-state');
            const clearBtn = document.getElementById('btn-clear-cart');
            const headerBadge = document.getElementById('cart-header-badge');
            const layoutGrid = document.getElementById('cart-layout-grid');

            if (mainCol) mainCol.style.display = 'none';
            if (summaryCol) summaryCol.style.display = 'none';
            if (clearBtn) clearBtn.style.display = 'none';
            if (layoutGrid) layoutGrid.classList.add('cart-is-empty');

            if (emptyState) {
                emptyState.style.display = 'flex';
                emptyState.style.opacity = '0';
                emptyState.style.transform = 'translateY(12px)';
                setTimeout(() => {
                    emptyState.style.transition = 'all 0.4s ease';
                    emptyState.style.opacity = '1';
                    emptyState.style.transform = 'translateY(0)';
                }, 50);
            }

            if (headerBadge) {
                headerBadge.innerHTML = '<span id="cart-header-count">0</span> Items';
            }
        },

        /**
         * Update header and mobile badges across the application.
         */
        updateBadges(count) {
            const val = parseInt(count, 10) || 0;
            const badges = document.querySelectorAll('#header-cart-badge, #mobile-cart-badge, .header-cart-badge');
            badges.forEach(b => {
                b.textContent = val;
                if (val > 0) {
                    b.style.display = 'flex';
                } else {
                    b.style.display = 'flex';
                }
            });
        },

        /**
         * Initialize cart module.
         */
        async init() {
            try {
                const res = await fetch('/api/cart', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data && data.cart) {
                        this.updateBadges(data.cart.items_count);
                    }
                }
            } catch (e) {}
        }
    };

    // Single-Page Checkout Controller (PRD Section 58-60, Step 24)
    const Checkout = {
        isSubmitting: false,

        init() {
            const form = document.getElementById('checkout-form');
            const toggleBar = document.getElementById('mobile-summary-toggle');
            const summaryCard = document.getElementById('checkout-summary-card');

            if (toggleBar && summaryCard) {
                toggleBar.addEventListener('click', () => {
                    summaryCard.classList.toggle('mobile-open');
                    const chevron = toggleBar.querySelector('.mobile-summary-chevron');
                    if (chevron) {
                        chevron.classList.toggle('rotated');
                    }
                });
            }

            if (form) {
                form.addEventListener('submit', (e) => {
                    this.handleSubmit(e);
                });

                // Clear inline field errors on typing
                form.querySelectorAll('input, select, textarea').forEach(input => {
                    input.addEventListener('input', () => {
                        const group = input.closest('.checkout-form-group');
                        if (group && group.classList.contains('has-error')) {
                            group.classList.remove('has-error');
                            const errEl = group.querySelector('.checkout-error-text');
                            if (errEl) errEl.style.display = 'none';
                        }
                    });
                });
            }
        },

        onPaymentMethodChange(method) {
            const zinipayCard = document.getElementById('pay-card-zinipay');
            const codCard = document.getElementById('pay-card-cod');
            if (zinipayCard && codCard) {
                if (method === 'zinipay') {
                    zinipayCard.classList.add('active');
                    codCard.classList.remove('active');
                } else {
                    codCard.classList.add('active');
                    zinipayCard.classList.remove('active');
                }
            }
        },

        async onDistrictChange(district) {
            const shippingEl = document.getElementById('summary-shipping');
            const shippingHintEl = document.getElementById('summary-shipping-hint');
            const totalEl = document.getElementById('summary-grand-total');
            const btnLabelEl = document.getElementById('btn-order-label');
            const mobileTotalEl = document.getElementById('mobile-summary-total');

            try {
                const res = await fetch('/api/checkout/calculate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ district: district })
                });

                if (res.ok) {
                    const data = await res.json();
                    if (data.success) {
                        if (shippingEl) {
                            shippingEl.textContent = data.formatted_shipping;
                            if (data.shipping === 0) {
                                shippingEl.classList.add('free-shipping-text');
                            } else {
                                shippingEl.classList.remove('free-shipping-text');
                            }
                        }
                        if (shippingHintEl) {
                            shippingHintEl.textContent = district.toLowerCase() === 'dhaka'
                                ? 'Inside Dhaka Express'
                                : 'Nationwide Courier';
                        }
                        const estDeliveryEl = document.getElementById('checkout-estimated-delivery');
                        if (estDeliveryEl && data.estimated_delivery) {
                            estDeliveryEl.textContent = data.estimated_delivery + (district.toLowerCase() === 'dhaka' ? ' (Inside Dhaka)' : ' (Nationwide)');
                        }
                        if (totalEl) totalEl.textContent = data.formatted_total;
                        if (mobileTotalEl) mobileTotalEl.textContent = data.formatted_total;
                        if (btnLabelEl) btnLabelEl.textContent = 'Place Order • ' + data.formatted_total;
                    }
                }
            } catch (err) {
                console.error('Failed to recalculate shipping:', err);
            }
        },

        async applyCoupon(code) {
            const trimmed = (code || '').trim();
            const feedbackEl = document.getElementById('checkout-coupon-feedback');
            const appliedBox = document.getElementById('checkout-coupon-applied-box');
            const formEl = document.getElementById('checkout-coupon-form');
            const codeText = document.getElementById('checkout-applied-code-text');
            const applyBtn = document.getElementById('btn-checkout-apply-coupon');

            if (!trimmed) {
                if (feedbackEl) {
                    feedbackEl.className = 'coupon-feedback-msg error';
                    feedbackEl.textContent = 'Please enter a coupon code.';
                    feedbackEl.style.display = 'block';
                }
                return;
            }

            if (applyBtn) applyBtn.disabled = true;

            try {
                const res = await fetch('/api/cart/coupon/apply', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ coupon_code: trimmed })
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    if (feedbackEl) {
                        feedbackEl.className = 'coupon-feedback-msg success';
                        feedbackEl.textContent = data.message || 'Coupon applied successfully!';
                        feedbackEl.style.display = 'block';
                    }
                    if (appliedBox) appliedBox.style.display = 'flex';
                    if (formEl) formEl.style.display = 'none';
                    if (codeText) codeText.textContent = trimmed.toUpperCase();

                    // Trigger district recalculate to update summary totals
                    const distSelect = document.getElementById('shipping_district');
                    if (distSelect) {
                        this.onDistrictChange(distSelect.value);
                    }

                    // Update discount row
                    const discountRow = document.getElementById('summary-discount-row');
                    const discountVal = document.getElementById('summary-discount');
                    if (data.cart_summary && data.cart_summary.discount > 0) {
                        if (discountRow) discountRow.style.display = 'flex';
                        if (discountVal) discountVal.textContent = '-৳' + Number(data.cart_summary.discount).toLocaleString();
                    }

                    Toast.success(data.message || 'Coupon applied!');
                } else {
                    if (feedbackEl) {
                        feedbackEl.className = 'coupon-feedback-msg error';
                        feedbackEl.textContent = data.message || 'Invalid or expired coupon.';
                        feedbackEl.style.display = 'block';
                    }
                    Toast.error(data.message || 'Invalid coupon.');
                }
            } catch (err) {
                console.error('Checkout coupon apply error:', err);
                if (feedbackEl) {
                    feedbackEl.className = 'coupon-feedback-msg error';
                    feedbackEl.textContent = 'Network error while validating coupon.';
                    feedbackEl.style.display = 'block';
                }
            } finally {
                if (applyBtn) applyBtn.disabled = false;
            }
        },

        async removeCoupon() {
            const feedbackEl = document.getElementById('checkout-coupon-feedback');
            const appliedBox = document.getElementById('checkout-coupon-applied-box');
            const formEl = document.getElementById('checkout-coupon-form');
            const inputEl = document.getElementById('checkout-coupon-code');
            const discountRow = document.getElementById('summary-discount-row');
            const removeBtn = document.getElementById('btn-checkout-remove-coupon');

            if (removeBtn) removeBtn.disabled = true;

            try {
                const res = await fetch('/api/cart/coupon/remove', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    if (appliedBox) appliedBox.style.display = 'none';
                    if (formEl) formEl.style.display = 'flex';
                    if (inputEl) inputEl.value = '';
                    if (feedbackEl) feedbackEl.style.display = 'none';
                    if (discountRow) discountRow.style.display = 'none';

                    const distSelect = document.getElementById('shipping_district');
                    if (distSelect) {
                        this.onDistrictChange(distSelect.value);
                    }

                    Toast.info('Coupon removed.');
                }
            } catch (err) {
                console.error('Checkout coupon removal error:', err);
            } finally {
                if (removeBtn) removeBtn.disabled = false;
            }
        },

        handleSubmit(e) {
            const form = document.getElementById('checkout-form');
            if (!form) return;

            // Client-side quick check
            const name = (document.getElementById('customer_name')?.value || '').trim();
            const email = (document.getElementById('customer_email')?.value || '').trim();
            const phone = (document.getElementById('customer_phone')?.value || '').trim().replace(/[\s\-]/g, '');
            const address = (document.getElementById('shipping_address')?.value || '').trim();
            const district = (document.getElementById('shipping_district')?.value || '').trim();

            let hasClientError = false;

            if (name.length < 2) {
                this.showFieldError('customer_name', 'Please enter your full name (minimum 2 characters).');
                hasClientError = true;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                this.showFieldError('customer_email', 'Please enter a valid email address.');
                hasClientError = true;
            }

            const phoneRegex = /^(?:\+?880|0)1[3-9]\d{8}$/;
            if (!phoneRegex.test(phone)) {
                this.showFieldError('customer_phone', 'Please enter a valid Bangladeshi mobile number (e.g. 017XXXXXXXX).');
                hasClientError = true;
            }

            if (address.length < 5) {
                this.showFieldError('shipping_address', 'Please provide a complete street address (minimum 5 characters).');
                hasClientError = true;
            }

            if (!district) {
                this.showFieldError('shipping_district', 'Please select your delivery district.');
                hasClientError = true;
            }

            if (hasClientError) {
                e.preventDefault();
                Toast.error('Please resolve the highlighted fields to proceed.');
                const firstErr = document.querySelector('.checkout-form-group.has-error');
                if (firstErr) {
                    firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            // Client check passed: enable loading spinner
            if (this.isSubmitting) {
                e.preventDefault();
                return;
            }
            this.isSubmitting = true;

            const submitBtn = document.getElementById('btn-submit-order');
            const spinner = document.getElementById('btn-order-spinner');
            if (submitBtn) {
                submitBtn.disabled = true;
                if (spinner) spinner.style.display = 'inline-block';
            }
        },

        showFieldError(fieldId, message) {
            const field = document.getElementById(fieldId);
            if (!field) return;
            const group = field.closest('.checkout-form-group');
            if (group) {
                group.classList.add('has-error');
                let errEl = group.querySelector('.checkout-error-text');
                if (!errEl) {
                    errEl = document.createElement('div');
                    errEl.className = 'checkout-error-text';
                    group.appendChild(errEl);
                }
                errEl.textContent = message;
                errEl.style.display = 'flex';
            }
        }
    };

    // Keyboard Shortcuts & Click Outside Handlers
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            Modal.closeAll();
            MobileNav.close();
            document.querySelectorAll('.search-suggest-popover.active').forEach(pop => {
                pop.classList.remove('active');
            });
            document.querySelectorAll('#header-search-input, #mobile-search-input').forEach(inp => {
                inp.setAttribute('aria-expanded', 'false');
            });
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target && e.target.classList.contains('modal-backdrop')) {
            Modal.closeAll();
        }
    });

    // Auto-initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            SearchAutocomplete.init();
            ProductDetails.init();
            Wishlist.init();
            RecentlyViewed.init();
            Compare.init();
            Cart.init();
            Checkout.init();
        });
    } else {
        SearchAutocomplete.init();
        ProductDetails.init();
        Wishlist.init();
        RecentlyViewed.init();
        Compare.init();
        Cart.init();
        Checkout.init();
    }

    // Expose Global APIs
    window.Toast = Toast;
    window.Modal = Modal;
    window.MobileNav = MobileNav;
    window.SearchAutocomplete = SearchAutocomplete;
    window.ProductDetails = ProductDetails;
    window.Wishlist = Wishlist;
    window.RecentlyViewed = RecentlyViewed;
    window.Compare = Compare;
    window.Cart = Cart;
    window.Checkout = Checkout;

})();

