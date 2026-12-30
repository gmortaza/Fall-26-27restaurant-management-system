<?php
require "views/layouts/header.php";
 ?>
<body class="admin">
    <nav>
        <a class="logo" href="index.php"><img src="assets/Image/logo.png" alt="Restaurant Logo"></a>
        <a href="index.php?action=admin" class="active">Users List</a>
        <a href="index.php?action=admin#orders">All Orders</a>
        <a href="index.php?action=admin#sales">Sales Report</a>
        <a href="index.php?action=admin#food">Add/Edit Food</a>
        <a href="index.php?action=logout">Logout</a>
    </nav>
    <form method="get" action="index.php" class="card">
        <input type="hidden" name="action" value="search">
        <fieldset>
            <legend>Users List</legend>
        <table class="form-table">
            <tr>
            <td>
            <label for="search_by">Search By:</label></td>
                <td>
             <select id="search_by" name="search_by">
                   <option>Select an Option</option>
                   <option>Name</option>
                   <option>Email</option>
                   <option>Phone</option>
              </select>
                 </td>
                </tr>
                <tr>
                    <td><label for="search_text">Search Text:</label></td>
                    <td><input type="text" id="search_text" name="search_text" required></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-row">
                        <input type="submit" value="Search">
                        <input type="reset">
                    </td>
                </tr>
            </table>
        </fieldset>
    </form>
    <table class="data-table card">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
        </tr>
        <tr>
            <td>Mortaza</td>
            <td>golammortaza@gmail.com</td>
            <td>01795770761</td>
            <td>Uttara, Dhaka</td>
        </tr>
        <tr>
            <td>Salma</td>
            <td>salma@mail.com</td>
            <td>01733333333</td>
            <td>Mirpur, Dhaka</td>
        </tr>
        <tr>
            <td>Arif</td>
            <td>arifmd@gmail.com</td>
            <td>01908887812</td>
            <td>Kuril, Dhaka</td>
        </tr>
        <tr>
            <td>Akib</td>
            <td>mdakib@gmail.com</td>
            <td>01626178312</td>
            <td>Kuril, Dhaka</td>
        </tr>
    </table>
    <!--=== Orders Section ===-->
    <nav id="orders">
        <a class="logo" href="index.php?action=admin"><img src="assets/Image/logo.png" alt="Restaurant Logo"></a>
        <a href="index.php?action=admin">Users List</a>
        <a href="index.php?action=admin#orders" class="active">All Orders</a>
        <a href="index.php?action=admin#sales">Sales Report</a>
        <a href="index.php?action=admin#food">Add/Edit Food</a>
        <a href="index.php?action=logout">Logout</a>
    </nav>

    <!--=== Filter orders by status ===-->
    <form method="get" action="index.php" class="card">
        <input type="hidden" name="action" value="admin">
        <fieldset>
            <legend>All Orders</legend>
            <table class="form-table">
                <tr>
                    <td><label for="status">Order Status:</label></td>
                    <td>
                        <select id="status" name="status">
                            <option>Select a Status</option>
                            <option>Pending</option>
                            <option>Preparing</option>
                            <option>Ready</option>
                            <option>On the way</option>
                            <option>Delivered</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Payment Method:</td>
                    <td>
                        <input type="radio" id="cod" name="payment" value="cod">
                        <label for="cod">Cash On Delivery</label>
                        <input type="radio" id="bkash" name="payment" value="bkash">
                        <label for="bkash">Bkash</label>
                        <input type="radio" id="nagad" name="payment" value="nagad">
                        <label for="nagad">Nagad</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="order_date">Order Date:</label></td>
                    <td><input type="date" id="order_date" name="order_date"></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-row">
                        <input type="submit" value="Filter">
                        <input type="reset">
                    </td>
                </tr>
            </table>
        </fieldset>
    </form>

    <!--=== Orders table ===-->
    <table class="data-table card">
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Food</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>101</td>
            <td>Akib</td>
            <td>Burger</td>
            <td>3</td>
            <td>350</td>
            <td>Cash On Delivery</td>
            <td>Pending</td>
        </tr>
        <tr>
            <td>102</td>
            <td>Arif</td>
            <td>Pizza</td>
            <td>2</td>
            <td>450</td>
            <td>Bkash</td>
            <td>Delivered</td>
        </tr>
        <tr>
            <td>103</td>
            <td>Salma</td>
            <td>Pasta</td>
            <td>2</td>
            <td>450</td>
            <td>Bkash</td>
            <td>Preparing</td>
        </tr>
        <tr>
            <td>104</td>
            <td>Mortaza</td>
            <td>Soft Drinks</td>
            <td>2</td>
            <td>150</td>
            <td>Cash On Delivery</td>
            <td>Ready</td>
        </tr>
        <tr>
            <td>105</td>
            <td>Nusu</td>
            <td>Wings</td>
            <td>2</td>
            <td>220</td>
            <td>Nagad</td>
            <td>On the way</td>
        </tr>
    </table>
    <script src="assets/js/orders.js"></script>

    <!-- === Sales Report === -->
    <nav id="sales">
        <a class="logo" href="index.php"><img src="assets/Image/logo.png" alt="Restaurant Logo"></a>
        <a href="index.php?action=admin">Users List</a>
        <a href="index.php?action=admin#orders">All Orders</a>
        <a href="index.php?action=admin#sales" class="active">Sales Report</a>
        <a href="index.php?action=admin#food">Add/Edit Food</a>
        <a href="index.php?action=logout">Logout</a>
    </nav>

    <form method="get" action="index.php" class="card">
        <input type="hidden" name="action" value="admin">
        <fieldset>
            <legend>Sales Report</legend>
            <table class="form-table">
                <tr>
                    <td><label for="report_type">Report Type:</label></td>
                    <td>
                        <select id="report_type" name="report_type">
                            <option>Select a Type</option>
                            <option>Daily</option>
                            <option>Monthly</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="from_date">From Date:</label></td>
                    <td><input type="date" id="from_date" name="from_date" required></td>
                </tr>
                <tr>
                    <td><label for="to_date">To Date:</label></td>
                    <td><input type="date" id="to_date" name="to_date" required></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-row">
                        <input type="submit" value="Show Report">
                        <input type="reset">
                    </td>
                </tr>
            </table>
        </fieldset>
    </form>

    <!-- Sales -->
    <table class="summary-table card">
        <tr>
            <th>Total Sales:</th>
            <td>1000 Taka</td>
        </tr>
        <tr>
            <th>Total Orders:</th>
            <td>4</td>
        </tr>
        <tr>
            <th>Best Seller:</th>
            <td>Pizza</td>
        </tr>
    </table>
    <table class="data-table card">
        <tr>
            <th>Food</th>
            <th>Sold</th>
            <th>Revenue</th>
        </tr>
        <tr>
            <td>Burger</td>
            <td>5</td>
            <td>350</td>
        </tr>
        <tr>
            <td>Pizza</td>
            <td>4</td>
            <td>450</td>
        </tr>
        <tr>
            <td>Pasta</td>
            <td>3</td>
            <td>250</td>
        </tr>
        <tr>
            <td>Soft Drinks</td>
            <td>4</td>
            <td>120</td>
        </tr>
    </table>

    <!-- === Food Section ===-->
    <nav id="food">
        <a class="logo" href="index.php?action=admin#food"><img src="assets/Image/logo.png" alt="Restaurant Logo"></a>
        <a href="index.php?action=admin">Users List</a>
        <a href="index.php?action=admin#orders">All Orders</a>
        <a href="index.php?action=admin#sales">Sales Report</a>
        <a href="index.php?action=admin#food" class="active">Food List</a>
        <a href="index.php?action=logout" class="logout">Logout</a>
    </nav>

    <form method="post" action="index.php?action=save_food" class="card">
        <fieldset>
            <legend>Food</legend>
            <table class="form-table">
                <tr>
                    <td><label for="food_name">Food Name:</label></td>
                    <td><input type="text" id="food_name" name="food_name" required></td>
                </tr>
                <tr>
                    <td><label for="category">Category:</label></td>
                    <td>
                        <select id="category" name="category">
                            <option>Select a Category</option>
                            <option>Fast Food</option>
                            <option>Rice</option>
                            <option>Drinks</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="price">Price:</label></td>
                    <td><input type="number" id="price" name="price" required></td>
                </tr>
                <tr>
                    <td><label for="stock">Stock:</label></td>
                    <td><input type="number" id="stock" name="stock" required></td>
                </tr>
                <tr>
                 <td>Available:</td>
                <td>
                    <input type="radio" id="yes" name="available" value="yes" checked>
                    <label for="yes">Available</label>
                    <input type="radio" id="no" name="available" value="no">
                    <label for="no">Out of stock</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-row">
                        <input type="submit" value="Save Food">
                        <input type="reset">
                    </td>
                </tr>
            </table>
        </fieldset>
    </form>
    <table class="data-table card">
        <tr>
            <th>Food</th>
            <th>Price</th>
            <th>Stock</th>
        </tr>
        <tr>
            <td>Burger</td>
            <td>350</td>
            <td>20</td>
        </tr>
        <tr>
            <td>Pizza</td>
            <td>450</td>
            <td>15</td>
        </tr>
        <tr>
            <td>Pasta</td>
            <td>350</td>
            <td>10</td>
        </tr>
        <tr>
            <td>Soft Drinks</td>
            <td>120</td>
            <td>5</td>
        </tr>
    </table>
<script src="assets/js/food.js"></script>
<?php require "views/layouts/footer.php"; ?>

