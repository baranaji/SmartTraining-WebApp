function validateLogin() {
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value.trim();
    var error = document.getElementById('error-msg');

    if (email === '' || password === '') {
        error.textContent = 'Please fill in all fields.';
        return false;
    }

    if (!email.includes('@') || !email.includes('.')) {
        error.textContent = 'Please enter a valid email address.';
        return false;
    }

    return true;
}

function validateRegister() {
    var fullname = document.getElementById('full_name').value.trim();
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value.trim();
    var confirm = document.getElementById('confirm_password').value.trim();
    var error = document.getElementById('error-msg');

    if (fullname === '' || email === '' || password === '' || confirm === '') {
        error.textContent = 'Please fill in all fields.';
        return false;
    }

    if (!email.includes('@') || !email.includes('.')) {
        error.textContent = 'Please enter a valid email address.';
        return false;
    }

    if (password.length < 6) {
        error.textContent = 'Password must be at least 6 characters.';
        return false;
    }

    if (password !== confirm) {
        error.textContent = 'Passwords do not match.';
        return false;
    }

    return true;
}