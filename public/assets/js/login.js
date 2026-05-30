const profileIcon = document.getElementById('profileIcon');
const registerBtnn = document.getElementById('signupBtn');
const loginBtnn = document.getElementById('loginBtn');
const logoutBtn = document.getElementById('logout');
const container = document.getElementById('container');
const registerBtn = document.getElementById('register');
const loginBtn = document.getElementById('login');

registerBtn.addEventListener('click', () => {
    container.classList.add("active");
});

loginBtn.addEventListener('click', () => {
    container.classList.remove("active");
});

if (registerBtnn) {
    registerBtn.addEventListener('click', () => {
        location.href = '../auth/login.php';
    });
}

if (loginBtnn) {
    loginBtn.addEventListener('click', () => {
        location.href = '../auth/login.php';
    });
}

if (profileIcon) {
    profileIcon.addEventListener('click', () => {
        location.href = 'profile.php';
    });
}

if (logoutBtn) {
    logoutBtn.addEventListener('click', () => {
        location.href = '../index.php';
    });
}