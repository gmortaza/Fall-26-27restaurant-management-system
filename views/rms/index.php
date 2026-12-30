<?php 
require __DIR__ . "/../layouts/header.php"; ?>
<body class="home">
    <table class="topbar">
    <tr>
        <td class="brand"><a href="#home"><img src="assets/Image/logo.png" alt="Restaurant Logo"></a></td>
        <td><a href="#home">Home</a></td>
        <td><a href="#menu">Menu</a></td>
        <td><a href="#about">About</a></td>
        <td><a href="#services">Services</a></td>
        <td><a href="#contact">Contact</a></td>
        <td class="auth"><a href="index.php?action=login">Login</a> / <a href="index.php?action=login">Sign Up</a></td>
    </tr>
    </table>
    <table class="hero" id="home">
        <tr>
            <td>
                <h1>Restaurant Management System</h1>
                <p>Delicious food, fast delivery, easy ordering.</p>
                <a class="btn" href="index.php?action=login">Order Now</a>
            </td>
        </tr>
    </table>
    <table class="block" id="menu">
        <tr>
            <td colspan="4">
                <h2>Popular Food</h2>
            </td>
        </tr>
        <tr>
            <td class="card">
                <img src="assets/Image/burger.png" alt="Burger">
                <h3>Burger</h3>
                <p class="price">BDT 350</p>
            </td>
            <td class="card">
                <img src="assets/Image/pizza.png" alt="Pizza">
                <h3>Pizza</h3>
                <p class="price">BDT 450</p>
            </td>
            <td class="card">
                <img src="assets/Image/pasta.png" alt="Pasta">
                <h3>Pasta</h3>
                <p class="price">BDT 350</p>
            </td>
            <td class="card">
                <img src="assets/Image/drinks.png" alt="Soft Drinks">
                <h3>Soft Drinks</h3>
                <p class="price">BDT 120</p>
            </td>
        </tr>
    </table>

    <table class="block light" id="about">
        <tr>
            <td>
                <h2>About Us</h2>
            </td>
        </tr>
        <tr>
            <td>
                <p class="text">
                    Every day, our restaurant prepares delicious meals from fresh ingredients.
                    Customers, admins, chefs and delivery staff all work in one simple system,
                    so taking orders, cooking meals and delivering them happens in one place.
                </p>
            </td>
        </tr>
    </table>

    <table class="block" id="services">
        <tr>
            <td colspan="3">
                <h2>Our Services</h2>
            </td>
        </tr>
        <tr>
            <td class="card">
                <h3>Dine-In</h3>
                <p>Enjoy fresh meals in a clean and comfortable space.</p>
            </td>
            <td class="card">
                <h3>Home Delivery</h3>
                <p>Hot food delivered quickly to your door.</p>
            </td>
            <td class="card">
                <h3>Online Ordering</h3>
                <p>Choose your food and place an order in a few clicks.</p>
            </td>
        </tr>
    </table>

    <table class="block light" id="contact">
        <tr>
            <td>
                <h2>Contact Us</h2>
            </td>
        </tr>
        <tr>
            <td>
                <p class="text">
                    Address: Uttara, Dhaka<br>
                    Phone: +880 1790 888781<br>
                    Email: gma@restaurant.com
                </p>
            </td>
        </tr>
    </table>
<?php require __DIR__ . "/../layouts/footer.php"; ?>



