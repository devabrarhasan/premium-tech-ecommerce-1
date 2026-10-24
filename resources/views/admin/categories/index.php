<div style="max-width: 1400px; margin: 0 auto; padding-bottom: 60px;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em;">Categories</h1>
                <span class="count-pill" id="categories-total-count" style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                    <?= count($categories) ?> total
                </span>
            </div>
            <p style="font-size: 13px; color: #64748B; margin: 0;">Manage product catalog categories, icons, and homepage showcase</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="<?= url('/admin/categories/create') ?>" style="background: #F97316; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); color: #FFF; padding: 9px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25); transition: all 0.15s ease;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(249, 115, 22, 0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(249, 115, 22, 0.25)';">
                <span style="font-size: 15px;">+</span> Add Category
            </a>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #059669; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; font-weight: 600;">
            <span>✓</span> <?= \App\Core\View::e($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; font-weight: 600;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- Search and Filter Bar -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);">
        <form method="GET" action="<?= url('/admin/categories') ?>" id="categories-filter-form" data-no-auto-submit="true" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 240px; position: relative; display: flex; align-items: center;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 12px; pointer-events: none;">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    id="category-search-input"
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search category by name or slug..." 
                    autocomplete="off"
                    data-no-auto-submit="true"
                    style="width: 100%; padding: 8.5px 36px 8.5px 36px; background: #FFFFFF; border: 1.5px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none; transition: border-color 0.15s;"
                    onfocus="this.style.borderColor='#F97316';"
                    onblur="this.style.borderColor='#CBD5E1';"
                >
                <button type="button" id="category-search-clear" class="cat-search-clear" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="category-search-spinner" class="cat-search-spinner" style="display:none;"></span>
            </div>
            <div style="width: 200px;">
                <select name="is_featured" id="category-featured-select" data-no-auto-submit="true" style="width: 100%; padding: 8.5px 12px; background: #FFFFFF; border: 1.5px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none; cursor: pointer;">
                    <option value="">All Categories</option>
                    <option value="1" <?= ($filters['is_featured'] ?? '') === '1' ? 'selected' : '' ?>>Added to Homepage</option>
                    <option value="0" <?= ($filters['is_featured'] ?? '') === '0' ? 'selected' : '' ?>>Not on Homepage</option>
                </select>
            </div>
            <?php 
                $hasActiveCatFilters = !empty($filters['search']) || (isset($filters['is_featured']) && $filters['is_featured'] !== null && $filters['is_featured'] !== '');
            ?>
            <a href="<?= url('/admin/categories') ?>" id="btn-reset-categories" class="btn-reset" style="<?= $hasActiveCatFilters ? '' : 'display:none;' ?>">Reset</a>
        </form>
    </div>

    <!-- Categories Data Table Container -->
    <div id="categories-table-container" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: opacity 0.15s ease;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0; color: #475569; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700;">
                    <th style="padding: 14px 20px;">Category</th>
                    <th style="padding: 14px 16px;">Slug</th>
                    <th style="padding: 14px 16px; text-align: center;">Products</th>
                    <th style="padding: 14px 16px; text-align: center;">Homepage</th>
                    <th style="padding: 14px 20px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="5" class="empty-state-cell">
                            <div class="empty-layout">
                                <div class="empty-icon-circle">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="empty-heading">No Categories Found</h4>
                                <p class="empty-subtext">No categories match your search filters or the catalog is empty.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s;" onmouseover="this.style.background='#F8FAFC';" onmouseout="this.style.background='transparent';">
                            <!-- 1. Category (Icon + Name) -->
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 38px; height: 38px; border-radius: 10px; background: #F8FAFC; border: 1.5px solid #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; overflow: hidden; padding: 4px;">
                                        <?php if (!empty($cat->image)): ?>
                                            <img src="<?= htmlspecialchars(asset($cat->image)) ?>" 
                                                 alt="<?= \App\Core\View::e($cat->name) ?>" 
                                                 style="width: 100%; height: 100%; object-fit: contain;" 
                                                 loading="lazy"
                                                 onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                            <span style="display: none; font-size: 18px;">📁</span>
                                        <?php else: ?>
                                            <span>📁</span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: #0F172A; font-size: 14px;">
                                            <?= \App\Core\View::e($cat->name) ?>
                                        </div>
                                        <?php if (!empty($cat->description)): ?>
                                            <div style="font-size: 12px; color: #64748B; max-width: 280px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 1px;">
                                                <?= \App\Core\View::e($cat->description) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- 2. Slug -->
                            <td style="padding: 14px 16px; font-family: monospace; font-size: 12.5px; color: #64748B; font-weight: 600;">
                                /<?= \App\Core\View::e($cat->slug) ?>
                            </td>

                            <!-- 3. Products Count -->
                            <td style="padding: 14px 16px; text-align: center; font-weight: 700; color: #0F172A; font-size: 13.5px;">
                                <?= (int) ($cat->product_count ?? 0) ?>
                            </td>

                            <!-- 4. Homepage Status (Added / Not Added) -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <?php if ($cat->isFeatured()): ?>
                                    <span style="display: inline-flex; align-items: center; justify-content: center; background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 11.5px; font-weight: 700; padding: 4px 14px; border-radius: 9999px;">
                                        Added to Homepage
                                    </span>
                                <?php else: ?>
                                    <span style="display: inline-flex; align-items: center; justify-content: center; background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; font-size: 11.5px; font-weight: 600; padding: 4px 14px; border-radius: 9999px;">
                                        Not on Homepage
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- 5. Actions (Edit & Delete) -->
                            <td style="padding: 14px 20px; text-align: right;">
                                <div class="actions-group">
                                    <a href="<?= url('/admin/categories/' . $cat->id . '/edit') ?>" class="btn-act btn-act-edit" data-tooltip="Edit Category" aria-label="Edit Category">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </a>
                                    <form action="<?= url('/admin/categories/' . $cat->id . '/delete') ?>" method="POST" style="display: inline-block; margin: 0;" data-confirm="Are you sure you want to permanently delete category '<?= \App\Core\View::e(addslashes($cat->name)) ?>'? All associated relations will be updated." data-confirm-title="Delete Category">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-act btn-act-del" data-tooltip="Delete Category" aria-label="Delete Category">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                                <line x1="14" y1="11" x2="14" y2="17"></line>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.cat-search-clear {
    position: absolute;
    right: 9px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #64748B;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    transition: all 0.12s ease;
    padding: 0;
}
.cat-search-clear:hover {
    background: #CBD5E1;
    color: #0F172A;
}
.cat-search-spinner {
    position: absolute;
    right: 32px;
    width: 12px;
    height: 12px;
    border: 2px solid #FFEDD5;
    border-top-color: #EA580C;
    border-radius: 50%;
    animation: catSpin 0.6s linear infinite;
}
@keyframes catSpin {
    to { transform: rotate(360deg); }
}
/* Action Buttons Matching Products Catalog */
.actions-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-act {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.btn-act svg {
    flex-shrink: 0;
    transition: transform 0.15s ease;
}
.btn-act:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(15, 23, 42, 0.08);
}
.btn-act:hover svg {
    transform: scale(1.08);
}
.btn-act-edit {
    color: #EA580C;
    border-color: #FFEDD5;
    background: #FFF7ED;
}
.btn-act-edit:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
}
.btn-act-del {
    color: #EF4444;
    border-color: #FEE2E2;
    background: #FEF2F2;
}
.btn-act-del:hover {
    background: #EF4444;
    border-color: #EF4444;
    color: #FFFFFF;
}

/* Empty State (Orders Page Style) */
.empty-state-cell {
    padding: 60px 20px !important;
    text-align: center;
}
.empty-layout {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 360px;
    margin: 0 auto;
}
.empty-icon-circle {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
.empty-heading {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 6px;
}
.empty-subtext {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
    margin-bottom: 0;
}
.btn-clear-table-filters {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s;
}
.btn-clear-table-filters:hover { background: #F8FAFC; color: #0F172A; }
.btn-create-category {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #EA580C;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFF !important;
    padding: 8px 20px;
    border-radius: 8px;
    font-size: 13px;
    text-decoration: none;
    font-weight: 700;
    box-shadow: 0 2px 6px rgba(249, 115, 22, 0.25);
    transition: opacity 0.15s;
}
.btn-create-category:hover { opacity: 0.92; }
</style>

<script>
(function() {
    var form = document.getElementById('categories-filter-form');
    if (!form) return;

    var input = document.getElementById('category-search-input');
    var clearBtn = document.getElementById('category-search-clear');
    var spinner = document.getElementById('category-search-spinner');
    var select = document.getElementById('category-featured-select');
    var resetBtn = document.getElementById('btn-reset-categories');
    var tableContainer = document.getElementById('categories-table-container');
    var countBadge = document.getElementById('categories-total-count');

    var timer = null;
    var abortCtrl = null;

    function updateClearBtn() {
        if (clearBtn && input) {
            clearBtn.style.display = input.value.trim().length > 0 ? 'flex' : 'none';
        }
    }

    function performLiveFilter(targetUrl) {
        if (!targetUrl) {
            var params = new URLSearchParams(new FormData(form));
            var cleanParams = new URLSearchParams();
            for (var pair of params.entries()) {
                if (pair[1] !== null && pair[1].trim() !== '') {
                    cleanParams.append(pair[0], pair[1].trim());
                }
            }
            targetUrl = window.location.pathname + (cleanParams.toString() ? '?' + cleanParams.toString() : '');
        }

        if (abortCtrl) abortCtrl.abort();
        abortCtrl = new AbortController();

        if (spinner) spinner.style.display = 'inline-block';
        if (tableContainer) tableContainer.style.opacity = '0.55';

        fetch(targetUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: abortCtrl.signal
        })
        .then(function(res) {
            if (!res.ok) throw new Error('Network error');
            return res.text();
        })
        .then(function(html) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');

            var newTable = doc.getElementById('categories-table-container');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            var newCount = doc.getElementById('categories-total-count');
            if (newCount && countBadge) {
                countBadge.innerHTML = newCount.innerHTML;
            }

            var hasActive = false;
            var fd = new FormData(form);
            for (var val of fd.values()) {
                if (val && val.trim()) { hasActive = true; break; }
            }
            if (resetBtn) resetBtn.style.display = hasActive ? 'inline-block' : 'none';

            window.history.replaceState({}, '', targetUrl);
        })
        .catch(function(err) {
            if (err.name !== 'AbortError') console.error('Filter error:', err);
        })
        .finally(function() {
            if (spinner) spinner.style.display = 'none';
            if (tableContainer) tableContainer.style.opacity = '1';
        });
    }

    // Prevent default form submit from reloading the page
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (timer) clearTimeout(timer);
        performLiveFilter();
    });

    if (input) {
        input.addEventListener('input', function() {
            updateClearBtn();
            if (timer) clearTimeout(timer);
            timer = setTimeout(function() {
                performLiveFilter();
            }, 260);
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (timer) clearTimeout(timer);
                performLiveFilter();
            }
        });
    }

    if (select) {
        select.addEventListener('change', function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            if (timer) clearTimeout(timer);
            performLiveFilter();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (input) {
                input.value = '';
                input.focus();
                updateClearBtn();
                performLiveFilter();
            }
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            form.reset();
            if (input) input.value = '';
            if (select) select.selectedIndex = 0;
            updateClearBtn();
            performLiveFilter(window.location.pathname);
        });
    }

    // Intercept clicks on clear filters in empty state
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            var clearLink = e.target.closest('#btn-clear-cat-filters');
            if (clearLink) {
                e.preventDefault();
                form.reset();
                if (input) input.value = '';
                if (select) select.selectedIndex = 0;
                updateClearBtn();
                performLiveFilter(window.location.pathname);
            }
        });
    }
})();
</script>
