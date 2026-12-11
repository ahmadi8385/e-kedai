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
        quantityLabel.htmlFor = quantityId;
        itemList.append(row);
        nextIndex += 1;
    });

    itemList.addEventListener('click', (event) => {
        if (event.target.closest('[data-remove-order-item]')) {
            event.target.closest('.order-item').remove();
        }
    });
});
