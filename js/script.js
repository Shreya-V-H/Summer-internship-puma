function addToCartLoggedIn(productId) {

    const fd = new FormData();

    fd.append('action', 'add');
    fd.append('product_id', productId);
    fd.append('quantity', 1);

    fetch('manage_cart.php', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(d => {

        if (d.success) {
            alert('Added to cart!');
        }
        else {
            alert('Please login first');
            window.location.href = 'login.php';
        }

    })
    .catch(e => {
        alert('Error');
    });
}

function updateCartQty(productId, change) {

    const qtyEl = document.getElementById('qty-cart-' + productId);

    if (!qtyEl) return;

    let newQty = parseInt(qtyEl.textContent) + change;

    if (newQty < 0) return;

    const fd = new FormData();

    fd.append('action', 'update');
    fd.append('product_id', productId);
    fd.append('quantity', newQty);

    fetch('manage_cart.php', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(d => {

        if (d.success) {

            if (newQty === 0) {

                const item = document.querySelector('[data-pid="' + productId + '"]');

                if (item) {
                    item.remove();
                }

                updateTotal();

                if (document.querySelectorAll('.cart-item').length === 0) {
                    document.getElementById('cartItems').innerHTML =
                        '<p>Your cart is empty</p>';

                    document.getElementById('total').textContent =
                        'Total: ₹0';
                }

            }
            else {

                qtyEl.textContent = newQty;

                updateTotal();
            }
        }

    });

}

function removeFromCart(productId) {

    const fd = new FormData();

    fd.append('action', 'remove');
    fd.append('product_id', productId);

    fetch('manage_cart.php', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(d => {

        if (d.success) {

            const item = document.querySelector('[data-pid="' + productId + '"]');

            if (item) {
                item.remove();
            }

            updateTotal();

            if (document.querySelectorAll('.cart-item').length === 0) {

                document.getElementById('cartItems').innerHTML =
                    '<p>Your cart is empty</p>';

                document.getElementById('total').textContent =
                    'Total: ₹0';
            }
        }

    });

}

function updateTotal() {

    let total = 0;

    document.querySelectorAll('.cart-item').forEach(item => {

        const price =
        parseFloat(
            item.querySelector('.price')
            .textContent.replace('₹', '')
        );

        const qty =
        parseInt(
            item.querySelector('[id^="qty-cart-"]')
            .textContent
        );

        total += price * qty;
    });

    document.getElementById('total').textContent =
    '₹' + total.toFixed(2);
}

function checkout() {
    alert('Checkout coming soon!');
}