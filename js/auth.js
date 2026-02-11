let currentUser = null;

async function registerUser(e) {
    e.preventDefault();
    const name = document.getElementById("regName").value;
    const email = document.getElementById("regEmail").value;
    const phone = document.getElementById("regPhone").value;
    const password = document.getElementById("regPassword").value;

    const formData = new FormData();
    formData.append("full_name", name);
    formData.append("email", email);
    formData.append("phone", phone);
    formData.append("password", password);

    const res = await fetch("register.php", { method: "POST", body: formData });
    const text = await res.text();
    showAlert(text);

    if (text.includes("successful")) {
        showPage("login");
    }
}

async function loginUser(e) {
    e.preventDefault();
    const email = document.getElementById("loginEmail").value;
    const password = document.getElementById("loginPassword").value;

    const formData = new FormData();
    formData.append("email", email);
    formData.append("password", password);

    const res = await fetch("login.php", { method: "POST", body: formData });
    const text = await res.text();
    showAlert(text);

    if (text.includes("Login successful")) {
        currentUser = email;
        showPage("products");
    }
}
