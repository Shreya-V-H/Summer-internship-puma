let productQuantities = {};
function increaseQty(productId) {
    if (!productQuantities[productId]) productQuantities[productId] = 0;
    productQuantities[productId]++;
    updateQtyDisplay(productId);
}
function decreaseQty(productId) {
    if (!productQuantities[productId] || productQuantities[productId] <= 0) productQuantities[productId] = 0;
    else productQuantities[productId]--;
    updateQtyDisplay(productId);
}
function updateQtyDisplay(productId) {
    const display = document.getElementById('qty-' + productId);
    if (display) display.textContent = productQuantities[productId] || 0;
}
function addToCartLoggedIn(productId) {
    const qty = productQuantities[productId] || 1;
    const fd = new FormData();
    fd.append('action', 'add');
    fd.append('product_id', productId);
    fd.append('quantity', qty);
    fetch('manage_cart.php', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                alert('Added to cart!');
                productQuantities[productId] = 0;
                updateQtyDisplay(productId);
            } else {
                alert('Please login to add items');
                window.location.href = 'login.php';
            }
        })
        .catch(e => {
            alert('Error. Please login.');
            window.location.href = 'login.php';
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
    fetch('manage_cart.php', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                if (newQty === 0) {
                    const item = document.querySelector('[data-pid="' + productId + '"]');
                    if (item) item.remove();
                    if (document.querySelectorAll('.cart-item').length === 0) {
                        document.getElementById('cartItems').innerHTML = '<p>Empty cart</p>';
                        document.getElementById('total').textContent = 'Total: 0';
                    } else updateTotal();
                } else {
                    qtyEl.textContent = newQty;
                    updateTotal();
                }
            }
        });
}
function removeFromCart(productId) {
    if (!confirm('Remove this item?')) return;
    const fd = new FormData();
    fd.append('action', 'remove');
    fd.append('product_id', productId);
    fetch('manage_cart.php', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                const item = document.querySelector('[data-pid="' + productId + '"]');
                if (item) item.remove();
                if (document.querySelectorAll('.cart-item').length === 0) {
                    document.getElementById('cartItems').innerHTML = '<p>Empty cart</p>';
                    document.getElementById('total').textContent = 'Total: 0';
                } else updateTotal();
            }
        });
}
function updateTotal() {
    let t = 0;
    document.querySelectorAll('.cart-item').forEach(i => {
        const p = parseFloat(i.querySelector('.price').textContent.replace('?', ''));
        const q = parseInt(i.querySelector('[id^="qty-cart-"]').textContent);
        t += p * q;
    });
    const el = document.getElementById('total');
    if (el) el.textContent = 'Total: ?' + t.toFixed(2);
}
function checkout() {
    alert('Checkout coming soon!');
}
