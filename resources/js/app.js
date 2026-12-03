import Alpine from 'alpinejs';

import.meta.glob(['../images/**/*.jpg', '../images/**/*.jpeg', '../images/**/*.png', '../images/**/*.webp'], { eager: true });

Alpine.data('shop', () => ({
    items: [],
    isCartOpen: false,
    isCheckingOut: false,

    init() {
        const saved = localStorage.getItem('fragment_cart');
        if (saved) {
            // Custom items are no longer sold: drop any left over in an old saved cart.
            this.items = JSON.parse(saved).filter((item) => item.type === 'variant');
        }
        this.$watch('items', (value) => {
            localStorage.setItem('fragment_cart', JSON.stringify(value));
        }, { deep: true });
    },

    get totalItems() {
        return this.items.reduce((sum, item) => sum + item.quantity, 0);
    },

    get totalPrice() {
        return this.items.reduce((sum, item) => sum + item.price * item.quantity, 0);
    },

    addVariant(product) {
        const existing = this.items.find(
            (i) => i.type === 'variant' && i.variantId === product.variantId,
        );
        if (existing) {
            existing.quantity++;
        } else {
            this.items.push({ type: 'variant', quantity: 1, ...product });
        }
        this.isCartOpen = true;
    },

    increaseQty(index) {
        this.items[index].quantity++;
    },

    decreaseQty(index) {
        if (this.items[index].quantity > 1) {
            this.items[index].quantity--;
        } else {
            this.removeItem(index);
        }
    },

    removeItem(index) {
        this.items.splice(index, 1);
    },

    formatPrice(amount, currency) {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: currency || 'EUR',
        }).format(amount);
    },

    async checkout() {
        if (this.items.length === 0 || this.isCheckingOut) return;
        this.isCheckingOut = true;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

        const response = await fetch('/checkout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
            },
            body: JSON.stringify({ items: this.items }),
        });

        const data = await response.json();
        if (data.redirect) {
            window.location.href = data.redirect;
        } else {
            this.isCheckingOut = false;
        }
    },
}));

Alpine.data('productPage', (product) => ({
    product,
    selected: {},
    mainImage: null,
    isLightboxOpen: false,
    lightboxTrigger: null,
    sizeOrder: ['S', 'M', 'L', 'XL'],
    sizeDimensions: {
        S: '10 x 10 cm',
        M: '20 x 20 cm',
        L: '30 x 30 cm',
        XL: '40 x 40 cm',
    },

    init() {
        this.product.options.forEach((option) => {
            this.selected[option.name] = option.values[0];
        });
        this.mainImage = this.currentVariant?.image ?? this.product.images[0]?.url ?? null;
    },

    get visibleOptions() {
        return this.product.options.filter((option) => (
            !(option.values.length === 1 && option.values[0] === 'Default Title')
        ));
    },

    optionValues(option) {
        if (option.name !== 'Taille') {
            return option.values.map((value) => ({ value, available: true }));
        }

        return this.sizeOrder.map((value) => ({
            value,
            available: option.values.includes(value),
            dimension: this.sizeDimensions[value],
        }));
    },

    selectOption(name, value) {
        this.selected[name] = value;

        if (this.currentVariant.image) {
            this.mainImage = this.currentVariant.image;
        }
    },

    selectImage(url) {
        this.mainImage = url;
    },

    openLightbox() {
        this.lightboxTrigger = document.activeElement;
        this.isLightboxOpen = true;
        document.body.classList.add('overflow-hidden');
        this.$nextTick(() => this.$refs.lightboxClose?.focus());
    },

    closeLightbox() {
        if (!this.isLightboxOpen) {
            return;
        }

        this.isLightboxOpen = false;
        document.body.classList.remove('overflow-hidden');
        this.lightboxTrigger?.focus();
    },

    showAdjacentImage(step) {
        const urls = this.product.images.map((image) => image.url);

        if (urls.length < 2) {
            return;
        }

        const index = urls.indexOf(this.mainImage);

        if (index === -1) {
            this.mainImage = urls[0];

            return;
        }

        this.mainImage = urls[(index + step + urls.length) % urls.length];
    },

    get currentVariant() {
        return this.product.variants.find((variant) => (
            Object.entries(this.selected).every(([name, value]) => variant.selectedOptions[name] === value)
        )) ?? this.product.variants[0];
    },

    get currentPriceFormatted() {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: this.currentVariant.currency,
            maximumFractionDigits: 0,
        }).format(this.currentVariant.price);
    },
}));

Alpine.data('collectionFilters', (products, groups) => ({
    products,
    groups,
    selected: {},

    init() {
        this.groups.forEach((group) => {
            this.selected[group.name] = null;
        });
    },

    toggle(name, value) {
        this.selected[name] = this.selected[name] === value ? null : value;
    },

    reset() {
        this.groups.forEach((group) => {
            this.selected[group.name] = null;
        });
    },

    matches(product, ignoredName = null) {
        return Object.entries(this.selected).every(([name, value]) => (
            name === ignoredName || !value || product.tags[name] === value
        ));
    },

    isAvailable(name, value) {
        return this.products.some((product) => (
            product.tags[name] === value && this.matches(product, name)
        ));
    },

    get filtered() {
        return this.products.filter((product) => this.matches(product));
    },
}));

Alpine.start();
