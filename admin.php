<?php
require 'admin_guard.php';


error_reporting(E_ALL);
include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rosa Bloom Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="sidebar">
    <div class="admin-info">
        <h3>Rosa Bloom Store</h3>
        <img src="Photos/icon.jpg" alt="Admin" class="admin-icon" />
    </div>
    <ul class="menu">
        <li><a href="#" id="menu-home"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="#" id="menu-products"><i class="fas fa-box-open"></i> Products</a></li>
        <li><a href="#" id="menu-customers"><i class="fas fa-users"></i> Customers</a></li>
        <li><a href="#" id="menu-orders"><i class="fas fa-shopping-cart"></i> Orders</a></li>
    </ul>
    <div class="admin-footer">
        <p>Hello Admin</p>
        <small>You are yet to complete certain tasks that are assigned to you.</small>
        <button class="logout" onclick="location.href='logout.php'" >Log Out</button>
    </div>
</div>

<div class="main-content">
    <!-- Home Dashboard (default, visible on load) -->
    <div id="dashboard-section">
        <div class="dashboard-title">Admin Dashboard</div>
        <div class="stats-cards">
            <div class="card">👥<br><strong>Customers</strong><br><?= $db->query("SELECT COUNT(*) FROM customers")->fetch_row()[0] ?></div>
            <div class="card">📦<br><strong>Products</strong><br><?= $db->query("SELECT COUNT(*) FROM products")->fetch_row()[0] ?></div>
            <div class="card">🛒<br><strong>Orders</strong><br><?= $db->query("SELECT COUNT(*) FROM orders")->fetch_row()[0] ?></div>
        </div>
        <div class="charts-section">
            <div class="chart-card">
                <h3>📈 Demo · Monthly Sales Overview</h3>
                <canvas id="barChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>📊 Demo · Profit Distribution by Product Type</h3>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Products Management Section (hidden by default) -->
    <div id="products-section" style="display:none;">
        <div class="dashboard-title">Manage Products</div>
        <div class="product-add-form" style="margin-bottom:30px;">
            <form id="addProductForm" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Product Name" required>
                <select name="category" required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="flower">Flower</option>
                    <option value="occasion">Occasion</option>
                    <option value="decoration">Decoration</option>
                    <option value="vase">Vase</option>
                </select>
                <input type="text" name="type" placeholder="Type (e.g. Rose, Birthday)">
                <input type="text" name="color" placeholder="Color (for flowers)">
                <input type="number" name="price" step="0.01" placeholder="Price" required>
                <input type="number" name="stock" placeholder="Stock" required>
                <input type="file" name="image" accept="image/*" required>
                <textarea name="description" placeholder="Description" rows="2" required></textarea>
                <button type="submit" class="add-btn">Add Product</button>
            </form>
        </div>
        <div class="products-table-wrapper">
            <table class="products-table" id="productsTable">
                <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Color</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <!-- Products will be loaded here by JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Customers Management Section (hidden by default) -->
    <div id="customers-section" style="display:none;">
        <div class="dashboard-title">Customers List</div>
        <div class="customers-table-wrapper">
            <table class="customers-table" id="customersTable">
                <thead>
                <tr style="background:#ffe3f0;">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Street</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <!-- Customers will be loaded here by JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Orders Management Section (hidden by default) -->
    <div id="orders-section" style="display:none;">
        <div class="dashboard-title">Orders List</div>
        <div class="orders-filter-row" style="margin-bottom:18px;">
            <label for="status-filter" class="form-label">Filter by Status:</label>
            <select id="status-filter" class="form-select" style="width:auto;display:inline-block;">
                <option value="all">All</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option><option value="cancelled">Cancelled</option>
            </select>
            <button id="apply-filter" class="btn btn-pink" style="margin-left:10px;">Apply Filter</button>
        </div>
        <div class="orders-list">
            <table class="orders-table" id="ordersTable">
                <thead>
                <tr style="background:#ffe3f0;">
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <!-- Orders will be loaded here by JS -->
                </tbody>
            </table>
        </div>
    </div>

</div>
<!-- Load your JS at the end -->
<script src="admin.js"></script>
</body>
</html>

