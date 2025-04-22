let navbar = document.querySelector('.header .navbar');
let accountBox = document.querySelector('.header .account-box');

document.querySelector('#menu-btn').onclick = () =>{
    navbar.classList.toggle('active');
    accountBox.classList.remove('active');
}

document.querySelector('#user-btn').onclick = () =>{
    accountBox.classList.toggle('active');
    navbar.classList.remove('active');
}

window.onscroll = () =>{
    navbar.classList.remove('active');
    accountBox.classList.remove('active');
}

document.querySelector('#close-update').onclick = () =>{
    document.querySelector('.edit-product-form').style.display = 'none';
    window.location.href = 'products.php';
}

function toggleProductType(value) {
    const priceInput = document.getElementById('price_input');
    const bookInput = document.getElementById('book_input');
    if (value === 'paid') {
        priceInput.required = true;
        priceInput.style.display = 'block';
        bookInput.required = false;
        bookInput.style.display = 'none';
    } else if (value === 'free') {
        priceInput.required = false;
        priceInput.style.display = 'none';
        bookInput.required = true;
        bookInput.style.display = 'block';
    }
}