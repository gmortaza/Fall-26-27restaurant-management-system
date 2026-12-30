<?php
require "views/layouts/header.php"; 
?>
<body class="login">
    <nav>
        <a class="logo" href="index.php"><img src="assets/Image/logo.png" alt="Restaurant Logo"></a>
        <a href="index.php#home">Home</a>
        <a href="index.php#about">About</a>
        <a href="index.php#menu">Menu</a>
        <a href="index.php#services">Services</a>
        <a href="index.php#contact">Contact</a>
    </nav>
    <form id="login" action="index.php?action=login" method="post" onsubmit="return validateLogin()" novalidate>
        <p><?= htmlspecialchars($_SESSION['message'] ?? $_SESSION['flash'] ?? '', ENT_QUOTES, 'UTF-8') ?><?php unset($_SESSION['message'], $_SESSION['flash']); ?></p>
        <h2>Restaurant Management System</h2>
        <table>
            <tr>
            <td><label for="email">Email:</label></td>
            <td>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                <span class="error" id="emailError"></span>
            </td>
            </tr>
        <tr>
        <td>
            <label for="password">Password:</label></td>
                <td>
                    <input type="password" id="password" name="password" required>
                    <span class="error" id="password_error"><?= htmlspecialchars((isset($old) ? '' : ($errors['password'] ?? '')), ENT_QUOTES, 'UTF-8') ?></span><br>
                    <label><input type="checkbox" name="remember"> Remember me</label>
                </td>
            </tr>
            <tr>
             <td></td>
                <td>
                    <input type="submit" value="Login">
                    <input type="reset">
                </td>
            </tr>
        </table>
        <p>
            <button type="button" class="use-btn" onclick="showForm('forgot')">Forgot Password?</button>
            <button type="button" class="use-btn" onclick="showForm('signup')">Create New Account</button>
        </p>
    </form>
    <form id="signup" action="index.php?action=register" method="post" onsubmit="return validateSignup()" <?= (isset($old) && !empty($errors)) ? 'data-open="1"' : '' ?>>
        <h3>Create New Account</h3>
        <table>
            <tr>
                <td><label for="full_name">Full Name:</label></td>
                <td>
                    <input type="text" id="full_name" name="name" value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    <span class="error" id="full_name_error"><?= htmlspecialchars((isset($old) ? ($errors['name'] ?? '') : ''), ENT_QUOTES, 'UTF-8') ?></span>
                </td>
            </tr>
            <tr>
                <td><label for="new_email">Email:</label></td>
                <td>
                    <input type="email" id="new_email" name="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    <span class="error" id="new_email_error"><?= htmlspecialchars((isset($old) ? ($errors['email'] ?? '') : ''), ENT_QUOTES, 'UTF-8') ?></span>
                </td>
            </tr>
            <tr>
                <td><label for="new_password">Password:</label></td>
                <td>
                    <input type="password" id="new_password" name="password" required>
                    <span class="error" id="new_password_error"><?= htmlspecialchars((isset($old) ? ($errors['password'] ?? '') : ''), ENT_QUOTES, 'UTF-8') ?></span>
                </td>
            </tr>
            <tr>
                <td><label for="phone">Phone:</label></td>
                <td>
                    <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    <span class="error" id="phone_error"><?= htmlspecialchars((isset($old) ? ($errors['phone'] ?? '') : ''), ENT_QUOTES, 'UTF-8') ?></span>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" id="register" value="Create Account">
                    <input type="reset">
                </td>
            </tr>
        </table>
        <button type="button" class="use-btn" onclick="showForm('login')">Login</button>
    </form>
    <form id="forgot" action="index.php?action=forgot" method="post" onsubmit="return validateForgot()">
        <h2>Restaurant Management System</h2>
        <h3>Forgot Password</h3>
        <table>
            <tr>
                <td><label for="forgot_email">Email:</label></td>
                <td>
                    <input type="email" id="forgot_email" name="email" required>
                    <span class="error" id="forgot_email_error"></span>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Send Reset Link"></td>
            </tr>
        </table>
        <p>
            <button type="button" class="use-btn" onclick="showForm('login')">Back to Login</button>
        </p>
    </form>
    <form id="credentials">
        <h3>Demo Accounts</h3>
        <table>
            <tr>
                <th>Email</th>
                <th>Password</th>
                <th></th>
            </tr>
            <tr>
                <td>admin@restaurant.com</td>
                <td>admin1234</td>
                <td><button type="button" class="use-btn" data-email="admin@restaurant.com" data-password="admin1234" onclick="fillDemo(this)">Use</button></td>
            </tr>
            <tr>
                <td>customer@restaurant.com</td>
                <td>customer123</td>
                <td><button type="button" class="use-btn" data-email="customer@restaurant.com" data-password="customer123" onclick="fillDemo(this)">Use</button></td>
            </tr>
            <tr>
                <td>chef@restaurant.com</td>
                <td>chef123</td>
                <td><button type="button" class="use-btn" data-email="chef@restaurant.com" data-password="chef123" onclick="fillDemo(this)">Use</button></td>
            </tr>
            <tr>
                <td>delivery@restaurant.com</td>
                <td>delivery123</td>
                <td><button type="button" class="use-btn" data-email="delivery@restaurant.com" data-password="delivery123" onclick="fillDemo(this)">Use</button></td>
            </tr>
        </table>
    </form>
<script src="assets/js/login.js"></script>
<?php require "views/layouts/footer.php"; ?>

