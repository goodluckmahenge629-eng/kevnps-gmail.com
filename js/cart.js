let cart = [];

function addToCart(name, price) {
    if (!currentUser) {
        showAlert("Please login first");
        showPage("login");
        return;
    }

    cart.push({ name, price });
    updateCart();
}

function updateCart() {
    let total = 0;
    const cartItems = document.getElementById("cartItems");
    cartItems.innerHTML = "";

    cart.forEach(item => {
        total += item.price;
        cartItems.innerHTML += `<p>${item.name} - TSH ${item.price}</p>`;
    });

    cartTotal.innerText = `Total: TSH ${total}`;
}
async function checkout() {
    if(!currentUser) {
        showAlert("Please login first");
        showPage("login");
        return;
    }

    const res = await fetch("checkout.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(cart)
    });

    const text = await res.text();
    showAlert(text);

    cart = [];
    updateCart();
}