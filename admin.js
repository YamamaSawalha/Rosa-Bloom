function escapeCell(value) {
    const el = document.createElement('span');
    el.textContent = value ?? '';
    return el.innerHTML.replaceAll('"','&quot;').replaceAll("'",'&#39;');
}

function hideAllSections() {
    document.getElementById('dashboard-section').style.display = 'none';
    document.getElementById('products-section').style.display = 'none';
    document.getElementById('customers-section').style.display = 'none';
    document.getElementById('orders-section').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function () {
    // Sidebar navigation
    document.querySelectorAll('.menu li a').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const text = this.textContent.trim().toLowerCase();
            hideAllSections();
            if (text === 'home') {
                document.getElementById('dashboard-section').style.display = '';
            } else if (text === 'products') {
                document.getElementById('products-section').style.display = '';
                loadProducts();
            } else if (text === 'customers') {
                document.getElementById('customers-section').style.display = '';
                loadCustomers();
            } else if (text === 'orders') {
                document.getElementById('orders-section').style.display = '';
                fetchOrders(document.getElementById('status-filter').value);
            }
        });
    });

    // Charts (only initialize once)
    if (window.Chart) {
        // Bar Chart
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Mar', 'Jun', 'Sep', 'Dec'],
                datasets: [{
                    label: 'Sales ($)',
                    data: [800, 300, 200, 500],
                    backgroundColor: ['#f78da7', '#a3e4a2', '#f7dc6f', '#9b59b6']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });

        // Pie Chart
        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: ['Flower', 'Decoration', 'Vase', 'Occasion'],
                datasets: [{
                    data: [30, 25, 25, 20],
                    backgroundColor: ['#f78da7', '#f4c542', '#a3e4a2', '#9b59b6']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    // Add product
    document.getElementById('addProductForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('action', 'add');
        fetch('admin_products.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    this.reset();
                    loadProducts();
                    alert('Product added!');
                } else {
                    alert(result.error || 'Failed to add product.');
                }
            });
    });

    // Orders filter
    document.getElementById('apply-filter').addEventListener('click', function () {
        const status = document.getElementById('status-filter').value;
        fetchOrders(status);
    });

    // On load, show dashboard
    hideAllSections();
    document.getElementById('dashboard-section').style.display = '';
});

// Load products via AJAX
function loadProducts() {
    fetch('admin_products.php?action=list')
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#productsTable tbody');
            tbody.innerHTML = '';
            data.forEach(prod => {
                tbody.innerHTML += `
<tr>
<td><img src="${escapeCell(prod.image_url)}" alt="${escapeCell(prod.name)}"></td>
<td>${escapeCell(prod.name)}</td>
<td>${escapeCell(prod.category)}</td>
<td>${escapeCell(prod.type)}</td>
<td>${escapeCell(prod.color)}</td>
<td>${escapeCell(prod.description)}</td>
<td>$${escapeCell(prod.price)}</td>
<td>${escapeCell(prod.stock)}</td>
<td>
    
    <button class="action-btn delete" title="Delete" onclick="deleteProduct(${escapeCell(prod.id)})"><i class="fas fa-trash"></i></button>
</td>
</tr>
`;
            });
        });
}

// Delete product
function deleteProduct(id) {
    if (!confirm('Delete this product?')) return;
    fetch('admin_products.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=delete&id=${id}`
    })
        .then(res => res.json())
        .then(result => {
            if (result.success) loadProducts();
            else alert('Failed to delete.');
        });
}

// Load customers via AJAX
function loadCustomers() {
    fetch('admin_customers.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#customersTable tbody');
            tbody.innerHTML = '';
            data.forEach(cust => {
                tbody.innerHTML += `
<tr>
<td>${escapeCell(cust.id)}</td>
<td>${escapeCell(cust.name)}</td>
<td>${escapeCell(cust.email)}</td>
<td>${escapeCell(cust.phone_number)}</td>
<td>${escapeCell(cust.city)}</td>
<td>${escapeCell(cust.street)}</td>
<td>
    
    Read only
</td>
</tr>
`;
            });
        });
}

// Load orders via AJAX
function fetchOrders(status = "all") {
    fetch('fetch_orders.php?status=' + status)
        .then(response => response.json())
        .then(data => {
            renderOrders(data);
        });
}

// Render orders table
function renderOrders(orders) {
    const tbody = document.querySelector('#ordersTable tbody'); // FIXED selector
    tbody.innerHTML = '';
    if (!orders || orders.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center">No orders found.</td></tr>`;
        return;
    }
    orders.forEach(order => {
        let statusClass = '';
        if (order.status === 'Completed') statusClass = 'status-completed';
        else if (order.status === 'Pending') statusClass = 'status-pending';
        else if (order.status === 'Cancelled') statusClass = 'status-cancelled';

        let actions = `
<button class="btn btn-success btn-sm me-1" title="Mark as Completed" onclick="updateOrderStatus(${escapeCell(order.id)}, 'Completed')"><i class="fas fa-check"></i></button>
<button class="btn btn-warning btn-sm me-1" title="Mark as Pending" onclick="updateOrderStatus(${escapeCell(order.id)}, 'Pending')"><i class="fas fa-exclamation"></i></button>
<button class="btn btn-danger btn-sm" title="Cancel Order" onclick="updateOrderStatus(${escapeCell(order.id)}, 'Cancelled')"><i class="fas fa-times"></i></button>
`;

        tbody.innerHTML += `
<tr>
<td>${escapeCell(order.id)}</td>
<td>${escapeCell(order.customer_name)}</td>
<td>${escapeCell(order.products)}</td>
<td><span class="status-badge ${statusClass}">${escapeCell(order.status)}</span></td>
<td>$${Number(order.total_price).toFixed(2)}</td>
<td>${escapeCell(order.order_date)}</td>
<td>${actions}</td>
</tr>
`;
    });
}

// Update order status
function updateOrderStatus(orderId, newStatus) {
    fetch('update_order_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `order_id=${orderId}&status=${encodeURIComponent(newStatus)}`
    })
        .then(res => res.json())
        .then(resp => {
            if (resp.success) {
                fetchOrders(document.getElementById('status-filter').value);
            } else {
                alert('Failed to update order status.');
            }
        });
}

