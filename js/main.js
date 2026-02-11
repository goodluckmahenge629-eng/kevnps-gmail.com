function showPage(pageId) {
    document.querySelectorAll('.page').forEach(p =>
        p.classList.remove('active')
    );
    document.getElementById(pageId).classList.add('active');
}

function showAlert(msg) {
    const alert = document.getElementById('alert');
    alert.innerText = msg;
    alert.style.display = 'block';

    setTimeout(() => alert.style.display = 'none', 3000);
}
