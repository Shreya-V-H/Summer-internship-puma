let cart = JSON.parse(localStorage.getItem('cart')) || [];

function addToCart(name, price) {
    cart.push({ name, price });
    localStorage.setItem('cart', JSON.stringify(cart));
    alert('Product added to cart');
}

function displayCart() {
    let cartContainer = document.getElementById('cartItems');
    let totalContainer = document.getElementById('total');

    if (!cartContainer) return;

    let total = 0;
    cartContainer.innerHTML = '';

    cart.forEach(item => {
        total += item.price;

        cartContainer.innerHTML += `
            <div>
                <h3>${item.name}</h3>
                <p>₹${item.price}</p>
                <hr>
            </div>
        `;
    });

    totalContainer.innerHTML = `Total: ₹${total}`;
}

window.onload = displayCart;
