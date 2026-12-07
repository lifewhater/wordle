<?php
$title = "Login / Register";
$page = "login";
include "header.php";

// the forms are only on the page when nobody is logged in
if (!$logged_in) {
    $script = "js/login.js";
}
?>

<?php if ($logged_in) { ?>

    <h1>Your Account</h1>
    <p>You are logged in as <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>.</p>
    <p><a class="button" href="game.php">Play</a> <button onclick="logout()">Log out</button></p>

<?php } else { ?>

    <h1>Login / Register</h1>

    <form id="login-form" class="box">
        <h2>Log in</h2>
        <label for="login-username">Username</label>
        <input type="text" id="login-username" required>
        <label for="login-password">Password</label>
        <input type="password" id="login-password" required>
        <p class="error" id="login-error" role="alert"></p>
        <button type="submit">Log in</button>
    </form>

    <form id="register-form" class="box">
        <h2>Create an account</h2>
        <label for="register-username">Username (3-30 letters, numbers or _)</label>
        <input type="text" id="register-username" required>
        <label for="register-password">Password (at least 8 characters)</label>
        <input type="password" id="register-password" required>
        <label for="register-confirm">Confirm password</label>
        <input type="password" id="register-confirm" required>
        <p class="error" id="register-error" role="alert"></p>
        <button type="submit">Create account</button>
    </form>

<?php } ?>

<?php include "footer.php"; ?>
