/**
 * Premium Tech E-Commerce — Google Analytics GA4 Tracking Engine
 * Phase 13 — Step 40: Google Analytics (PRD Section 106 & Worklog Page 24)
 * 
 * Supports the 9 approved GA4 E-Commerce Events:
 * 1. page_view
 * 2. view_item
 * 3. search
 * 4. add_to_wishlist
 * 5. add_to_cart
 * 6. remove_from_cart
 * 7. begin_checkout
 * 8. add_payment_info
 * 9. purchase
 */

(function(window) {
    'use strict';

    window.dataLayer = window.dataLayer || [];

    var TechAnalytics = {
        debug: true,

        /**
         * Generic dispatch method to gtag / dataLayer
         */
        track: function(eventName, params) {
            params = params || {};

            // Ensure standard BDT currency if currency is applicable
            if (!params.currency && (params.value !== undefined || params.items)) {
                params.currency = 'BDT';
            }

            // Dispatch to official gtag if defined
            if (typeof window.gtag === 'function') {
                window.gtag('event', eventName, params);
            }

            // Always push to dataLayer for GTM / debugging
            window.dataLayer.push({
                event: eventName,
                ecommerce: params
            });

            if (this.debug && window.console && console.log) {
                console.log('[GA4 Event: ' + eventName + ']', params);
            }
        },

        /**
         * 1. page_view Event
         */
        pageView: function(title, path) {
            this.track('page_view', {
                page_title: title || document.title,
                page_location: window.location.href,
                page_path: path || window.location.pathname
            });
        },

        /**
         * 2. view_item Event (PRD Section 106)
         */
        viewItem: function(item) {
            if (!item) return;
            var price = parseFloat(item.price || 0);
            var itemObj = {
                item_id: String(item.id || item.item_id || ''),
                item_name: item.name || item.item_name || '',
                price: price,
                item_brand: item.brand || item.item_brand || 'TechStore',
                item_category: item.category || item.item_category || 'Hardware',
                item_variant: item.variant || item.item_variant || '',
                quantity: parseInt(item.quantity || 1, 10)
            };

            this.track('view_item', {
                currency: 'BDT',
                value: price,
                items: [itemObj]
            });
        },

        /**
         * 3. search Event (PRD Section 106)
         */
        search: function(searchTerm) {
            if (!searchTerm) return;
            this.track('search', {
                search_term: String(searchTerm).trim()
            });
        },

        /**
         * 4. add_to_wishlist Event (PRD Section 106)
         */
        addToWishlist: function(item) {
            if (!item) return;
            var price = parseFloat(item.price || 0);
            var itemObj = {
                item_id: String(item.id || item.item_id || ''),
                item_name: item.name || item.item_name || '',
                price: price,
                item_brand: item.brand || item.item_brand || 'TechStore',
                item_category: item.category || item.item_category || 'Hardware',
                quantity: 1
            };

            this.track('add_to_wishlist', {
                currency: 'BDT',
                value: price,
                items: [itemObj]
            });
        },

        /**
         * 5. add_to_cart Event (PRD Section 106)
         */
        addToCart: function(item) {
            if (!item) return;
            var price = parseFloat(item.price || 0);
            var qty = parseInt(item.quantity || 1, 10);
            var itemObj = {
                item_id: String(item.id || item.item_id || ''),
                item_name: item.name || item.item_name || '',
                price: price,
                quantity: qty,
                item_variant: item.variant || item.variant_name || '',
                item_brand: item.brand || 'TechStore',
                item_category: item.category || 'Hardware'
            };

            this.track('add_to_cart', {
                currency: 'BDT',
                value: price * qty,
                items: [itemObj]
            });
        },

        /**
         * 6. remove_from_cart Event (PRD Section 106)
         */
        removeFromCart: function(item) {
            if (!item) return;
            var price = parseFloat(item.price || 0);
            var qty = parseInt(item.quantity || 1, 10);
            var itemObj = {
                item_id: String(item.id || item.item_id || ''),
                item_name: item.name || item.item_name || '',
                price: price,
                quantity: qty,
                item_variant: item.variant || ''
            };

            this.track('remove_from_cart', {
                currency: 'BDT',
                value: price * qty,
                items: [itemObj]
            });
        },

        /**
         * 7. begin_checkout Event (PRD Section 106)
         */
        beginCheckout: function(cartData) {
            cartData = cartData || {};
            var total = parseFloat(cartData.total || cartData.value || 0);
            var items = (cartData.items || []).map(function(item) {
                return {
                    item_id: String(item.id || item.product_id || item.item_id || ''),
                    item_name: item.name || item.product_name || item.item_name || '',
                    price: parseFloat(item.price || 0),
                    quantity: parseInt(item.quantity || 1, 10),
                    item_variant: item.variant_info || item.variant || ''
                };
            });

            this.track('begin_checkout', {
                currency: 'BDT',
                value: total,
                coupon: cartData.coupon || cartData.coupon_code || undefined,
                items: items
            });
        },

        /**
         * 8. add_payment_info Event (PRD Section 106)
         */
        addPaymentInfo: function(paymentType, cartData) {
            cartData = cartData || {};
            var total = parseFloat(cartData.total || cartData.value || 0);
            var items = (cartData.items || []).map(function(item) {
                return {
                    item_id: String(item.id || item.product_id || item.item_id || ''),
                    item_name: item.name || item.product_name || item.item_name || '',
                    price: parseFloat(item.price || 0),
                    quantity: parseInt(item.quantity || 1, 10),
                    item_variant: item.variant_info || item.variant || ''
                };
            });

            this.track('add_payment_info', {
                currency: 'BDT',
                value: total,
                payment_type: paymentType || 'zinipay',
                items: items
            });
        },

        /**
         * 9. purchase Event (PRD Section 106)
         */
        purchase: function(orderData) {
            if (!orderData) return;
            var total = parseFloat(orderData.total || orderData.value || 0);
            var items = (orderData.items || []).map(function(item) {
                return {
                    item_id: String(item.id || item.product_id || item.item_id || ''),
                    item_name: item.name || item.product_name || item.item_name || '',
                    price: parseFloat(item.price || 0),
                    quantity: parseInt(item.quantity || 1, 10),
                    item_variant: item.variant_info || item.variant || ''
                };
            });

            this.track('purchase', {
                transaction_id: String(orderData.transaction_id || orderData.order_number || ''),
                currency: 'BDT',
                value: total,
                tax: parseFloat(orderData.tax || 0),
                shipping: parseFloat(orderData.shipping || orderData.shipping_cost || 0),
                coupon: orderData.coupon || orderData.coupon_code || undefined,
                items: items
            });
        }
    };

    window.TechAnalytics = TechAnalytics;

})(window);
