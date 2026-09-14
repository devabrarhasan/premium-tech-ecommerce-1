<?php
/**
 * Product Details Page
 * Premium Tech E-Commerce ($299 Package)
 * 
 * @var \App\Models\Product $product
 * @var array $images
 * @var array $variants
 * @var array $specGroups
 * @var array $reviews
 * @var array $ratingBreakdown
 * @var array|null $inventory
 * @var array $relatedProducts
 * @var array $recommendedProducts
 * @var array $breadcrumbs
 * @var float $shippingInsideDhaka
 * @var float $shippingOutsideDhaka
 */

use App\Core\View;

$mainProduct = $product;
$price = (float) $product->price;
$salePrice = !empty($product->sale_price) ? (float) $product->sale_price : null;
$hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
$effectivePrice = $hasDiscount ? $salePrice : $price;
$discountPct = $product->discountPercent();

$stock = (int) ($product->stock ?? 0);
$lowStockThreshold = (int) ($product->low_stock_threshold ?? 5);
$isOutOfStock = $stock <= 0;
$isLowStock = !$isOutOfStock && $stock <= $lowStockThreshold;

$mainImage = !empty($images[0]->image_path) ? $images[0]->image_path : ($product->thumbnail ?: '/assets/images/placeholder.svg');
?>

<div class="product-details-page">
    <div class="container">
        <!-- 1. Breadcrumbs (PRD Section 42) -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                    <li class="breadcrumb-item <?= empty($crumb['url']) ? 'active' : '' ?>">
                        <?php if (!empty($crumb['url'])): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                            <span class="breadcrumb-separator">/</span>
                        <?php else: ?>
                            <span aria-current="page"><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <!-- 2. Top Section: 2-Column Desktop Grid (PRD Section 42 & 44) -->
        <div class="product-hero-grid">
            <!-- Left Column: Gallery (PRD Section 43) -->
            <div class="product-gallery-column">
                <div class="product-gallery-sticky">
                    <!-- Main Image Viewport with Hover Zoom & Fullscreen -->
                    <div class="gallery-viewport" id="gallery-viewport">
                        <img 
                            id="gallery-main-image" 
                            src="<?= View::e($mainImage) ?>" 
                            alt="<?= View::e($product->name) ?>" 
                            data-zoom-src="<?= View::e($mainImage) ?>"
                            loading="eager"
                        >
                        
                        <!-- Floating Badges -->
                        <div class="gallery-floating-badges">
                            <?php if ($hasDiscount): ?>
                                <span class="badge badge-danger" id="gallery-discount-pill">-<?= $discountPct ?>% OFF</span>
                            <?php endif; ?>
                            <?php if ($product->isFeatured()): ?>
                                <span class="badge badge-warning">Featured</span>
                            <?php endif; ?>
                            <?php if ($product->isBestseller()): ?>
                                <span class="badge badge-primary">Bestseller</span>
                            <?php endif; ?>
                        </div>

                        <!-- Fullscreen Action Button -->
                        <button 
                            type="button" 
                            class="gallery-fullscreen-btn" 
                            id="gallery-fullscreen-btn" 
                            title="View Fullscreen Lightbox"
                            aria-label="View Fullscreen"
                        >
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
                            </svg>
                        </button>

                        <!-- Zoom Lens Element -->
                        <div class="gallery-zoom-lens" id="gallery-zoom-lens"></div>
                    </div>

                    <!-- Magnified Zoom Window (Appears on Hover) -->
                    <div class="gallery-zoom-window" id="gallery-zoom-window"></div>

                    <!-- Thumbnails Navigation Strip (PRD Section 43) -->
                    <?php if (count($images) > 1): ?>
                        <div class="gallery-thumbnails" id="gallery-thumbnails">
                            <?php foreach ($images as $index => $img): ?>
                                <button 
                                    type="button" 
                                    class="gallery-thumb <?= $index === 0 ? 'active' : '' ?>" 
                                    data-full-src="<?= View::e($img->image_path) ?>"
                                    data-index="<?= $index ?>"
                                    aria-label="Thumbnail <?= $index + 1 ?>"
                                >
                                    <img src="<?= View::e($img->image_path) ?>" alt="<?= View::e($img->alt_text ?: $product->name) ?>" loading="lazy">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Product Information & Purchase (PRD Section 42, 44, 45, 46) -->
            <div class="product-info-column">
                <!-- Brand & SKU Row -->
                <div class="product-meta-header">
                    <?php if (!empty($product->brand_name)): ?>
                        <a href="/shop?brands[]=<?= urlencode($product->brand_slug ?? '') ?>" class="product-brand-tag">
                            <?= View::e($product->brand_name) ?>
                        </a>
                    <?php endif; ?>
                    <span class="product-sku-tag">
                        SKU: <span id="display-product-sku"><?= View::e($product->sku) ?></span>
                    </span>
                </div>

                <!-- Product Title -->
                <h1 class="product-title"><?= View::e($product->name) ?></h1>

                <!-- Rating and Reviews Summary -->
                <div class="product-rating-row">
                    <div class="rating-stars" aria-label="Rated <?= number_format((float)$product->rating, 1) ?> out of 5 stars">
                        <?php 
                            $rVal = round((float)$product->rating);
                            for ($i = 1; $i <= 5; $i++): 
                        ?>
                            <span class="star <?= $i <= $rVal ? 'filled' : '' ?>">★</span>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-score"><?= number_format((float)$product->rating, 1) ?></span>
                    <a href="#tab-reviews" class="rating-count-link" id="reviews-count-link">
                        (<?= (int) ($ratingBreakdown['total_reviews'] ?? $product->reviews_count) ?> verified reviews)
                    </a>
                </div>

                <!-- Price Block (PRD Section 42) -->
                <div class="product-price-block">
                    <div class="price-main-wrap">
                        <span class="price-currency">৳</span>
                        <span class="price-value" id="display-price"><?= number_format($effectivePrice, 0) ?></span>
                    </div>

                    <div class="price-regular-wrap <?= $hasDiscount ? '' : 'hidden' ?>" id="regular-price-container">
                        <span class="price-currency">৳</span>
                        <span class="price-regular-value" id="display-regular-price"><?= number_format($price, 0) ?></span>
                    </div>

                    <div class="price-discount-wrap <?= $hasDiscount ? '' : 'hidden' ?>" id="discount-badge-container">
                        <span class="badge badge-danger" id="display-discount-pct">
                            <?= $discountPct ?>% OFF
                        </span>
                    </div>
                </div>

                <!-- Live Availability Badge (PRD Section 44) -->
                <div class="product-stock-row">
                    <?php if ($isOutOfStock): ?>
                        <span class="stock-status-badge out-of-stock" id="display-stock-status">
                            <span class="status-dot"></span>
                            <span>Out of Stock</span>
                        </span>
                    <?php elseif ($isLowStock): ?>
                        <span class="stock-status-badge low-stock" id="display-stock-status">
                            <span class="status-dot"></span>
                            <span>Only <?= $stock ?> units remaining</span>
                        </span>
                    <?php else: ?>
                        <span class="stock-status-badge in-stock" id="display-stock-status">
                            <span class="status-dot"></span>
                            <span>In Stock (<?= $stock ?> available)</span>
                        </span>
                    <?php endif; ?>

                    <span class="warranty-badge">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        <span><?= View::e($product->warranty ?: '1 Year Official Warranty') ?></span>
                    </span>
                </div>

                <!-- Short Highlights / Summary -->
                <?php if (!empty($product->short_description)): ?>
                    <p class="product-short-desc">
                        <?= View::e($product->short_description) ?>
                    </p>
                <?php endif; ?>

                <hr class="product-divider">

                <!-- 3. Product Variants (PRD Section 45) -->
                <?php if (!empty($variants)): ?>
                    <div class="product-variants-section" id="product-variants-section">
                        <label class="variant-label">
                            <span>Configuration / Variant:</span>
                            <span class="variant-selected-name" id="variant-selected-name">
                                <?= View::e($variants[0]->name) ?>
                            </span>
                        </label>
                        <div class="variant-pills-list" role="radiogroup" aria-label="Hardware Variants">
                            <?php foreach ($variants as $vIdx => $variant): 
                                $vPrice = (float) $variant->price;
                                $vSale = !empty($variant->sale_price) ? (float) $variant->sale_price : null;
                                $vEff = ($vSale !== null && $vSale > 0 && $vSale < $vPrice) ? $vSale : $vPrice;
                                $vStock = (int) $variant->stock;
                                $vIsOut = $vStock <= 0;
                            ?>
                                <button 
                                    type="button" 
                                    class="variant-pill <?= $vIdx === 0 ? 'active' : '' ?> <?= $vIsOut ? 'disabled' : '' ?>"
                                    data-variant-id="<?= $variant->id ?>"
                                    data-name="<?= View::e($variant->name) ?>"
                                    data-sku="<?= View::e($variant->sku) ?>"
                                    data-price="<?= $vPrice ?>"
                                    data-sale-price="<?= $vSale ?: '' ?>"
                                    data-effective-price="<?= $vEff ?>"
                                    data-stock="<?= $vStock ?>"
                                    aria-checked="<?= $vIdx === 0 ? 'true' : 'false' ?>"
                                    <?= $vIsOut ? 'disabled title="Out of Stock"' : '' ?>
                                >
                                    <span class="variant-pill-name"><?= View::e($variant->name) ?></span>
                                    <span class="variant-pill-price">৳<?= number_format($vEff, 0) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <hr class="product-divider">
                <?php endif; ?>

                <!-- 4. Quantity Stepper & Actions (PRD Section 42) -->
                <div class="product-actions-area">
                    <div class="quantity-stepper-wrap">
                        <span class="qty-label">Quantity:</span>
                        <div class="quantity-stepper">
                            <button type="button" class="qty-btn" id="qty-decrement" aria-label="Decrease quantity">−</button>
                            <input 
                                type="number" 
                                id="product-quantity" 
                                name="quantity" 
                                value="1" 
                                min="1" 
                                max="<?= max(1, $stock) ?>" 
                                class="qty-input"
                                aria-label="Purchase quantity"
                                readonly
                            >
                            <button type="button" class="qty-btn" id="qty-increment" aria-label="Increase quantity">+</button>
                        </div>
                    </div>

                    <div class="purchase-buttons-grid">
                        <button 
                            type="button" 
                            class="btn btn-primary btn-lg btn-add-cart" 
                            id="btn-add-to-cart"
                            data-product-id="<?= $product->id ?>"
                            data-product-name="<?= View::e($product->name) ?>"
                            data-product-price="<?= $effectivePrice ?>"
                            data-product-thumbnail="<?= View::e($mainImage) ?>"
                            <?= $isOutOfStock ? 'disabled' : '' ?>
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span id="btn-add-cart-text"><?= $isOutOfStock ? 'Out of Stock' : 'Add to Cart' ?></span>
                        </button>

                        <button 
                            type="button" 
                            class="btn btn-accent btn-lg btn-buy-now" 
                            id="btn-buy-now"
                            data-product-id="<?= $product->id ?>"
                            <?= $isOutOfStock ? 'disabled' : '' ?>
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                            </svg>
                            <span>Buy Now</span>
                        </button>

                        <button 
                            type="button" 
                            class="action-btn-circle btn-wishlist-toggle <?= !empty($isInWishlist) ? 'active' : '' ?>" 
                            id="btn-wishlist-toggle" 
                            title="<?= !empty($isInWishlist) ? 'Remove from Wishlist' : 'Add to Wishlist' ?>"
                            aria-label="Wishlist"
                            data-product-id="<?= (int) $product->id ?>"
                            onclick="window.Wishlist ? window.Wishlist.toggle(<?= (int) $product->id ?>, this) : null"
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="<?= !empty($isInWishlist) ? '#EF4444' : 'none' ?>" stroke="<?= !empty($isInWishlist) ? '#EF4444' : 'currentColor' ?>" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </button>

                        <button 
                            type="button" 
                            class="action-btn-circle btn-compare-toggle" 
                            id="btn-compare-toggle" 
                            title="Compare Hardware"
                            aria-label="Compare"
                            data-product-id="<?= (int) $product->id ?>"
                            onclick="window.Compare ? window.Compare.toggle(<?= (int) $product->id ?>, this) : null"
                        >
                            <span style="font-size: 16px;">⚖️</span>
                        </button>
                    </div>

                    <!-- WhatsApp Product Inquiry Action (PRD Section 102 & Worklog Step 39) -->
                    <div class="product-whatsapp-action-wrap" style="margin-top: 12px;">
                        <a 
                            href="<?= View::e(whatsapp()->getProductChatUrl($mainProduct->name, null, $mainProduct->sku ?? null)) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-whatsapp-inquiry"
                            id="btn-whatsapp-chat"
                            data-product-name="<?= View::e($mainProduct->name) ?>"
                            data-phone="<?= View::e(whatsapp()->getSanitizedNumber()) ?>"
                            style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px 20px; background: rgba(37, 211, 102, 0.12); color: #25D366; border: 1px solid rgba(37, 211, 102, 0.35); border-radius: var(--radius-md, 8px); font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.2s ease; cursor: pointer;"
                            onmouseover="this.style.background='rgba(37, 211, 102, 0.22)'; this.style.borderColor='#25D366'; this.style.transform='translateY(-1px)';"
                            onmouseout="this.style.background='rgba(37, 211, 102, 0.12)'; this.style.borderColor='rgba(37, 211, 102, 0.35)'; this.style.transform='translateY(0)';"
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            </svg>
                            <span>Chat on WhatsApp</span>
                            <span style="font-size: 12px; opacity: 0.85; font-weight: 400; margin-left: 4px;">(Instant Support)</span>
                        </a>
                    </div>
                </div>

                <!-- 5. Delivery & Trust Card (PRD Section 46) -->
                <div class="delivery-trust-card">
                    <div class="delivery-card-header">
                        <div class="delivery-header-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="3" width="15" height="13"/>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                                <circle cx="5.5" cy="18.5" r="2.5"/>
                                <circle cx="18.5" cy="18.5" r="2.5"/>
                            </svg>
                            <span>Express Shipping & Availability</span>
                        </div>

                        <!-- Location Selector -->
                        <div class="delivery-location-selector">
                            <label for="delivery-destination">Destination:</label>
                            <select id="delivery-destination" class="form-control-sm">
                                <option value="dhaka" selected>Inside Dhaka (24–48h)</option>
                                <option value="outside">Outside Dhaka (2–5 Days)</option>
                            </select>
                        </div>
                    </div>

                    <div class="delivery-card-body">
                        <div class="delivery-tier-item">
                            <span class="delivery-dot green"></span>
                            <div class="delivery-tier-info">
                                <span class="delivery-tier-name" id="delivery-estimate-name">Inside Dhaka Express</span>
                                <span class="delivery-tier-time" id="delivery-estimate-time">24–48 Hours Delivery</span>
                            </div>
                            <span class="delivery-tier-price" id="delivery-estimate-cost">৳<?= number_format($shippingInsideDhaka, 0) ?></span>
                        </div>

                        <div class="trust-features-grid">
                            <div class="trust-badge-item">
                                <div class="trust-icon">🔄</div>
                                <div class="trust-text">
                                    <strong>7-Day Replacement</strong>
                                    <span>Hassle-free replacement for defects</span>
                                </div>
                            </div>
                            <div class="trust-badge-item">
                                <div class="trust-icon">🛡️</div>
                                <div class="trust-text">
                                    <strong>100% Genuine Tech</strong>
                                    <span>Verified serial numbers & sealed units</span>
                                </div>
                            </div>
                            <div class="trust-badge-item">
                                <div class="trust-icon">🔒</div>
                                <div class="trust-text">
                                    <strong>ZiniPay Escrow Protected</strong>
                                    <span>Funds held safely until unboxing</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Product Content Tabs (PRD Section 47 & 48) -->
        <section class="product-tabs-section" id="product-tabs-container">
            <div class="tabs-nav-bar" role="tablist">
                <button 
                    type="button" 
                    class="tab-nav-btn active" 
                    role="tab" 
                    aria-selected="true" 
                    aria-controls="tab-overview" 
                    data-target="tab-overview"
                >
                    Overview
                </button>
                <button 
                    type="button" 
                    class="tab-nav-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="tab-specifications" 
                    data-target="tab-specifications"
                >
                    Specifications
                </button>
                <button 
                    type="button" 
                    class="tab-nav-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="tab-reviews" 
                    data-target="tab-reviews"
                >
                    Customer Reviews (<?= (int) ($ratingBreakdown['total_reviews'] ?? 0) ?>)
                </button>
                <button 
                    type="button" 
                    class="tab-nav-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="tab-questions" 
                    data-target="tab-questions"
                >
                    Questions & Answers
                </button>
            </div>

            <!-- Tab 1: Overview -->
            <div class="tab-pane active" id="tab-overview" role="tabpanel">
                <div class="overview-content">
                    <div class="overview-text prose">
                        <?php if (!empty($product->description)): ?>
                            <?= nl2br(View::e($product->description)) ?>
                        <?php else: ?>
                            <p>
                                Engineered for uncompromising performance, the <?= View::e($product->name) ?> sets an extraordinary standard in flagship computing and electronics. Crafted with aerospace-grade architecture, intelligent thermal dissipation, and precision industrial engineering, this machine empowers power users, developers, and creative directors to surpass demanding workflows.
                            </p>
                            <p>
                                Every unit is imported through verified distribution channels, factory sealed, and accompanied by manufacturer warranty and local dedicated technical support.
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Highlight Feature Callouts -->
                    <div class="overview-features-grid">
                        <div class="feature-card">
                            <div class="feature-card-icon">⚡</div>
                            <h3>Peak Silicon Architecture</h3>
                            <p>Sustained thermal management designed for heavy multithreaded simulation, rendering, and compiling without throttling.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-card-icon">🎯</div>
                            <h3>Studio Reference Color</h3>
                            <p>Factory-calibrated display with DCI-P3 color gamut, high peak nits, and micro-dimming for absolute visual fidelity.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-card-icon">🛡️</div>
                            <h3>Enterprise Security</h3>
                            <p>Hardware-level secure enclave, biometric authentication, and end-to-end encrypted storage pipelines.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Technical Specifications (PRD Section 48) -->
            <div class="tab-pane" id="tab-specifications" role="tabpanel">
                <div class="specifications-content">
                    <?php if (!empty($specGroups)): ?>
                        <?php foreach ($specGroups as $groupName => $fields): ?>
                            <div class="spec-group-block">
                                <h3 class="spec-group-title"><?= View::e($groupName) ?></h3>
                                <div class="spec-table-wrap">
                                    <table class="spec-table">
                                        <tbody>
                                            <?php foreach ($fields as $field): ?>
                                                <tr>
                                                    <th class="spec-key"><?= View::e($field['field_name']) ?></th>
                                                    <td class="spec-val">
                                                        <?= View::e($field['value']) ?>
                                                        <?php if (!empty($field['unit'])): ?>
                                                            <span class="spec-unit"><?= View::e($field['unit']) ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Fallback Spec Sheet if no custom fields -->
                        <div class="spec-group-block">
                            <h3 class="spec-group-title">General Specifications</h3>
                            <div class="spec-table-wrap">
                                <table class="spec-table">
                                    <tbody>
                                        <tr>
                                            <th class="spec-key">Model</th>
                                            <td class="spec-val"><?= View::e($product->name) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="spec-key">SKU Code</th>
                                            <td class="spec-val"><?= View::e($product->sku) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="spec-key">Brand</th>
                                            <td class="spec-val"><?= View::e($product->brand_name ?? 'Official Distributor') ?></td>
                                        </tr>
                                        <tr>
                                            <th class="spec-key">Warranty</th>
                                            <td class="spec-val"><?= View::e($product->warranty ?: '1 Year Official Warranty') ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab 3: Customer Reviews (PRD Section 47) -->
            <div class="tab-pane" id="tab-reviews" role="tabpanel">
                <div class="reviews-content">
                    <div class="reviews-summary-layout">
                        <!-- Score Card -->
                        <div class="review-score-card">
                            <div class="big-rating-score"><?= number_format((float)($ratingBreakdown['average_rating'] ?? 5.0), 1) ?></div>
                            <div class="score-stars">
                                <?php 
                                    $scoreInt = round((float)($ratingBreakdown['average_rating'] ?? 5.0));
                                    for ($i = 1; $i <= 5; $i++): 
                                ?>
                                    <span class="star <?= $i <= $scoreInt ? 'filled' : '' ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <div class="score-meta">
                                Based on <?= (int)($ratingBreakdown['total_reviews'] ?? 0) ?> verified customer reviews
                            </div>
                            <div class="recommend-badge">
                                <strong><?= (int)($ratingBreakdown['recommend_percent'] ?? 100) ?>%</strong> of buyers recommend this hardware
                            </div>
                        </div>

                        <!-- Breakdown Progress Bars -->
                        <div class="review-bars-card">
                            <?php for ($s = 5; $s >= 1; $s--): 
                                $bData = $ratingBreakdown['breakdown'][$s] ?? ['count' => 0, 'percentage' => 0];
                            ?>
                                <div class="star-progress-row">
                                    <span class="bar-star-label"><?= $s ?> ★</span>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill" style="width: <?= $bData['percentage'] ?>%;"></div>
                                    </div>
                                    <span class="bar-count-label"><?= $bData['count'] ?></span>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <!-- Write Review Action Card -->
                        <div class="review-write-cta">
                            <h4>Share Your Feedback</h4>
                            <p>Have you deployed this hardware in your workstation? Help other engineers and creators make an informed decision.</p>
                            <button type="button" class="btn btn-secondary" id="btn-toggle-review-form">
                                Write a Review
                            </button>
                        </div>
                    </div>

                    <!-- Review Submission Form (Expandable) -->
                    <div class="review-form-container hidden" id="review-form-container">
                        <form action="/product/<?= View::e($product->slug) ?>/reviews" method="POST" class="review-form" id="product-review-form">
                            <input type="hidden" name="csrf_token" value="<?= View::e($_SESSION['csrf_token'] ?? '') ?>">
                            
                            <h4>Submit Hardware Review</h4>

                            <div class="form-row-grid">
                                <div class="form-group">
                                    <label for="review-name" class="form-label">Your Name <span class="required">*</span></label>
                                    <input type="text" id="review-name" name="customer_name" class="form-control" placeholder="e.g. Tanvir Ahmed" required>
                                </div>

                                <div class="form-group">
                                    <label for="review-rating" class="form-label">Rating <span class="required">*</span></label>
                                    <select id="review-rating" name="rating" class="form-control" required>
                                        <option value="5">★★★★★ (5/5 - Exceptional)</option>
                                        <option value="4">★★★★☆ (4/5 - Very Good)</option>
                                        <option value="3">★★★☆☆ (3/5 - Average)</option>
                                        <option value="2">★★☆☆☆ (2/5 - Below Expectation)</option>
                                        <option value="1">★☆☆☆☆ (1/5 - Poor)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="review-title" class="form-label">Headline / Title</label>
                                <input type="text" id="review-title" name="title" class="form-control" placeholder="e.g. Incredible thermal stability and speed">
                            </div>

                            <div class="form-group">
                                <label for="review-comment" class="form-label">Detailed Review <span class="required">*</span></label>
                                <textarea id="review-comment" name="comment" class="form-control" rows="4" placeholder="Share your hands-on experience, benchmarks, and packaging feedback..." required></textarea>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="btn-submit-review">Publish Review</button>
                                <button type="button" class="btn btn-ghost" id="btn-cancel-review">Cancel</button>
                            </div>
                        </form>
                    </div>

                    <hr class="product-divider">

                    <!-- Reviews List -->
                    <div class="reviews-list-container">
                        <?php if (!empty($reviews)): ?>
                            <div class="reviews-list">
                                <?php foreach ($reviews as $rev): ?>
                                    <div class="review-item">
                                        <div class="review-item-header">
                                            <div class="reviewer-meta">
                                                <div class="reviewer-avatar">
                                                    <?= strtoupper(substr($rev->customer_name ?: 'A', 0, 1)) ?>
                                                </div>
                                                <div class="reviewer-details">
                                                    <span class="reviewer-name"><?= View::e($rev->customer_name) ?></span>
                                                    <?php if ($rev->isVerified()): ?>
                                                        <span class="badge badge-success verified-tag">✓ Verified Buyer</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="review-meta-right">
                                                <div class="review-stars">
                                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                                        <span class="star <?= $s <= (int)$rev->rating ? 'filled' : '' ?>">★</span>
                                                    <?php endfor; ?>
                                                </div>
                                                <span class="review-date">
                                                    <?= !empty($rev->created_at) ? date('M d, Y', strtotime((string)$rev->created_at)) : 'Recently' ?>
                                                </span>
                                            </div>
                                        </div>

                                        <?php if (!empty($rev->title)): ?>
                                            <h5 class="review-title"><?= View::e($rev->title) ?></h5>
                                        <?php endif; ?>

                                        <p class="review-body-text"><?= nl2br(View::e($rev->comment)) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-reviews-state">
                                <div class="empty-icon">✍️</div>
                                <h4>No Reviews Yet</h4>
                                <p>Be the first engineer to review the <?= View::e($product->name) ?>!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Questions & Answers (PRD Section 47) -->
            <div class="tab-pane" id="tab-questions" role="tabpanel">
                <div class="questions-content">
                    <div class="qa-header">
                        <h3>Frequently Asked Hardware Questions</h3>
                        <p>Direct answers regarding official warranty, seals, packaging, and dispatch.</p>
                    </div>

                    <div class="qa-accordion">
                        <details class="qa-item" open>
                            <summary class="qa-question">
                                <span>Does this unit come with an official manufacturer warranty?</span>
                                <span class="qa-toggle-icon">+</span>
                            </summary>
                            <div class="qa-answer">
                                <p>Yes. All hardware sold at <?= config('app.name', 'TechStore') ?> is 100% brand new, authentic, and backed by the official manufacturer warranty (<?= View::e($product->warranty ?: '1 Year Official') ?>). You can register and verify the serial number directly on the manufacturer's global portal upon receipt.</p>
                            </div>
                        </details>

                        <details class="qa-item">
                            <summary class="qa-question">
                                <span>How does the ZiniPay escrow checkout protect my purchase?</span>
                                <span class="qa-toggle-icon">+</span>
                            </summary>
                            <div class="qa-answer">
                                <p>When you complete payment via ZiniPay (bKash, Nagad, or Cards), your funds are placed safely into an automated escrow vault. The payment is only released once our courier delivers the sealed unit to your doorstep and you confirm receipt.</p>
                            </div>
                        </details>

                        <details class="qa-item">
                            <summary class="qa-question">
                                <span>How long does express delivery take in Bangladesh?</span>
                                <span class="qa-toggle-icon">+</span>
                            </summary>
                            <div class="qa-answer">
                                <p>Inside Dhaka metropolitan area, deliveries are fulfilled within 24 to 48 hours (same-day dispatch for orders placed before 1:00 PM). For deliveries outside Dhaka (Chattogram, Sylhet, Rajshahi, Khulna, etc.), express courier transit takes 2 to 5 business days.</p>
                            </div>
                        </details>

                        <details class="qa-item">
                            <summary class="qa-question">
                                <span>What is the 7-day replacement policy?</span>
                                <span class="qa-toggle-icon">+</span>
                            </summary>
                            <div class="qa-answer">
                                <p>If you encounter any out-of-the-box hardware defects or transit anomalies within 7 calendar days of delivery, we provide an immediate direct replacement once our quality team verifies the serial match and original packaging.</p>
                            </div>
                        </details>
                    </div>

                    <!-- Ask a Question Prompt -->
                    <div class="qa-ask-prompt">
                        <h4>Need additional technical specifications?</h4>
                        <p>Our dedicated hardware specialists are available via live phone and WhatsApp for enterprise configuration inquiries.</p>
                        <a href="tel:<?= config('general.store_phone', '+880 1700-000000') ?>" class="btn btn-secondary">
                            <span>📞 Call Hardware Support</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. Related Products: "You May Also Like" (PRD Section 49) -->
        <?php if (!empty($relatedProducts)): ?>
            <section class="related-products-section">
                <div class="section-header-wrap">
                    <div>
                        <h2 class="section-title">You May Also Like</h2>
                        <p class="section-subtitle">Flagship alternatives and complementary hardware from <?= View::e($product->category_name ?? 'our catalog') ?></p>
                    </div>
                    <a href="/category/<?= View::e($product->category_slug ?? '') ?>" class="section-more-link">
                        <span>View Category</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="products-grid grid-4-col">
                    <?php 
                    foreach ($relatedProducts as $relProduct): 
                        $product = $relProduct;
                        require ROOT_PATH . '/resources/views/components/product-card.php';
                    endforeach; 
                    $product = $mainProduct;
                    ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 8. Recently Viewed Products (PRD Section 54: Maximum 8 products) -->
        <section class="recently-viewed-section <?= empty($recentlyViewed) ? 'hidden' : '' ?>" id="recently-viewed-section">
            <div class="section-header-wrap">
                <div>
                    <h2 class="section-title">Recently Viewed</h2>
                    <p class="section-subtitle">Items you explored during this browsing session</p>
                </div>
                <button type="button" class="btn btn-ghost btn-sm" id="btn-clear-recently-viewed">Clear History</button>
            </div>
            <div class="products-grid grid-4-col" id="recently-viewed-grid">
                <?php if (!empty($recentlyViewed)): ?>
                    <?php foreach ($recentlyViewed as $product): ?>
                        <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<!-- 9. Fullscreen Gallery Lightbox Modal (PRD Section 43) -->
<div class="gallery-lightbox-modal hidden" id="gallery-lightbox-modal" role="dialog" aria-modal="true" aria-label="Fullscreen Gallery Lightbox">
    <div class="lightbox-backdrop" id="lightbox-backdrop"></div>
    <div class="lightbox-container">
        <button type="button" class="lightbox-close-btn" id="lightbox-close-btn" aria-label="Close fullscreen modal">✕</button>
        
        <div class="lightbox-main-wrap">
            <button type="button" class="lightbox-nav-btn prev" id="lightbox-prev-btn" aria-label="Previous image">‹</button>
            <div class="lightbox-image-viewport">
                <img id="lightbox-image" src="<?= View::e($mainImage) ?>" alt="<?= View::e($mainProduct->name) ?>">
            </div>
            <button type="button" class="lightbox-nav-btn next" id="lightbox-next-btn" aria-label="Next image">›</button>
        </div>

        <div class="lightbox-footer">
            <span class="lightbox-counter" id="lightbox-counter">Image 1 of <?= max(1, count($images)) ?></span>
            <span class="lightbox-title"><?= View::e($mainProduct->name) ?></span>
        </div>
    </div>
</div>

<!-- Metadata snippet for JS client (JSON-LD & Recently Viewed tracking) -->
<script type="application/json" id="product-meta-json">
<?= json_encode([
    'id' => (int) $mainProduct->id,
    'name' => $mainProduct->name,
    'slug' => $mainProduct->slug,
    'price' => $effectivePrice,
    'regular_price' => $price,
    'sale_price' => $salePrice,
    'thumbnail' => $mainImage,
    'brand' => $mainProduct->brand_name ?? '',
    'stock' => $stock,
    'images' => array_map(fn($img) => $img->image_path, $images),
    'shippingInsideDhaka' => $shippingInsideDhaka,
    'shippingOutsideDhaka' => $shippingOutsideDhaka,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var whatsappBtn = document.getElementById('btn-whatsapp-chat');
    if (!whatsappBtn) return;

    var baseName = whatsappBtn.getAttribute('data-product-name') || '';
    var phone = whatsappBtn.getAttribute('data-phone') || '';

    document.querySelectorAll('.variant-pill').forEach(function(pill) {
        pill.addEventListener('click', function() {
            var variantName = pill.getAttribute('data-name') || '';
            var sku = pill.getAttribute('data-sku') || '';
            
            var msg = "Hello, I'm interested in " + baseName;
            if (variantName) {
                msg += " - " + variantName;
            }
            if (sku) {
                msg += " (SKU: " + sku + ")";
            }
            msg += ".";

            whatsappBtn.href = "https://wa.me/" + phone + "?text=" + encodeURIComponent(msg);
        });
    });

    // Google Analytics GA4: view_item Event (PRD Section 106 & Step 40)
    if (window.TechAnalytics) {
        window.TechAnalytics.viewItem({
            id: <?= json_encode((string) $mainProduct->id) ?>,
            name: <?= json_encode($mainProduct->name) ?>,
            price: <?= (float) $effectivePrice ?>,
            brand: <?= json_encode($mainProduct->brand_name ?? 'TechStore') ?>,
            category: <?= json_encode($mainProduct->category_name ?? 'Hardware') ?>,
            variant: <?= json_encode(!empty($variants[0]->name) ? $variants[0]->name : '') ?>,
            quantity: 1
        });
    }
});
</script>
