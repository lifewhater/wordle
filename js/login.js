// login.js
// Handles the login form and the register form on login.html

// show the account section if logged in, otherwise the login and register forms
currentUser.then(function (user) {
    if (user != null) {
        document.getElementById("account-name").textContent = user.username;
        document.getElementById("account").hidden = false;
    } else {
        document.getElementById("forms").hidden = false;
    }
});

document.getElementById("login-form").onsubmit = async function (event) {
    event.preventDefault();   // stop the page from reloading
    const username = document.getElementById("login-username").value;
    const password = document.getElementById("login-password").value;
    const error = document.getElementById("login-error");

    if (username == "" || password == "") {
        error.textContent = "Please fill in both fields";
        return;
    }

    try {
        await callApi("api/login.php", { username: username, password: password });
        location.href = "game.html";   // logged in, go play
    } catch (e) {
        error.textContent = e.message;
    }
};

document.getElementById("register-form").onsubmit = async function (event) {
    event.preventDefault();
    const username = document.getElementById("register-username").value;
    const password = document.getElementById("register-password").value;
    const confirm = document.getElementById("register-confirm").value;
    const error = document.getElementById("register-error");

    // check the input before sending it (the server checks it again)
    if (!/^[A-Za-z0-9_]{3,30}$/.test(username)) {
        error.textContent = "Username must be 3-30 letters, numbers or _";
        return;
    }
    if (password.length < 8) {
        error.textContent = "Password must be at least 8 characters";
        return;
    }
    if (password != confirm) {
        error.textContent = "The passwords don't match";
        return;
    }

    try {
        await callApi("api/register.php", { username: username, password: password });
        location.href = "game.html";
    } catch (e) {
        error.textContent = e.message;
    }
};
