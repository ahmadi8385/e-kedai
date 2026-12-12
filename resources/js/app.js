document.querySelectorAll('[data-order-form]').forEach((form) => {
    const itemList = form.querySelector('[data-order-items]');
    const template = form.querySelector('#order-item-template');
    let nextIndex = itemList.querySelectorAll('.order-item').length;

    form.querySelector('[data-add-order-item]')?.addEventListener('click', () => {
        const row = template.content.firstElementChild.cloneNode(true);
        const productSelect = row.querySelector('[data-product-select]');
        const quantityInput = row.querySelector('[data-quantity-input]');
        const productLabel = row.querySelector('[data-product-label]');
        const quantityLabel = row.querySelector('[data-quantity-label]');
        const productId = `item-product-${nextIndex}`;
        const quantityId = `item-quantity-${nextIndex}`;

        productSelect.id = productId;
        productSelect.name = `items[${nextIndex}][product_id]`;
        quantityInput.id = quantityId;
        quantityInput.name = `items[${nextIndex}][quantity]`;
        productLabel.htmlFor = productId;
        if (quantityLabel) {
            quantityLabel.htmlFor = quantityId;
        }
        itemList.append(row);
        nextIndex += 1;
    });

    itemList.addEventListener('click', (event) => {
        if (event.target.closest('[data-remove-order-item]')) {
            event.target.closest('.order-item').remove();
        }
    });
});

document.querySelectorAll('[data-menu-selection]').forEach((form) => {
    const cards = [...form.querySelectorAll('[data-menu-card]')];
    const categoryFilters = [...form.querySelectorAll('[data-category-filter]')];
    const selectedCount = form.querySelector('[data-selected-count]');
    const submitButton = form.querySelector('[data-selection-submit]');

    const updateSelectedCount = () => {
        const selectedProducts = form.querySelectorAll('[data-menu-product]:checked').length;
        selectedCount.textContent = selectedProducts;
        submitButton.disabled = selectedProducts === 0;
    };

    categoryFilters.forEach((filter) => {
        filter.addEventListener('click', () => {
            const selectedCategory = filter.dataset.categoryFilter;

            categoryFilters.forEach((categoryFilter) => {
                const isActive = categoryFilter === filter;
                categoryFilter.dataset.active = String(isActive);
                categoryFilter.setAttribute('aria-pressed', String(isActive));
            });

            cards.forEach((card) => {
                const isVisible = selectedCategory === 'all' || card.dataset.categoryId === selectedCategory;
                card.classList.toggle('hidden', !isVisible);
            });
        });
    });

    form.addEventListener('change', (event) => {
        if (event.target.matches('[data-menu-product]')) {
            updateSelectedCount();
        }
    });

    updateSelectedCount();
});
