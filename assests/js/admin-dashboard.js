// Sample data for demonstration
const sampleData = {
    products: [
        { id: 1, name: 'Floral Summer Dress', category: 'Dresses', price: 1250.00, cost: 800.00, stock: 3, min_stock: 5, status: 'low' },
        { id: 2, name: 'Denim Jacket', category: 'Outerwear', price: 2200.00, cost: 1500.00, stock: 2, min_stock: 3, status: 'low' },
        { id: 3, name: 'Classic White Sneakers', category: 'Footwear', price: 1800.00, cost: 1200.00, stock: 15, min_stock: 5, status: 'in' },
        { id: 4, name: 'Leather Handbag', category: 'Accessories', price: 3500.00, cost: 2500.00, stock: 1, min_stock: 2, status: 'low' }
    ],
    sales: [
        { id: 1, transaction_id: 'TXN-00123', date: '2023-06-15', customer: 'Maria Santos', items: 2, amount: 1250.00, payment: 'cash' },
        { id: 2, transaction_id: 'TXN-00122', date: '2023-06-15', customer: 'Juan Dela Cruz', items: 3, amount: 2800.00, payment: 'credit_card' },
        { id: 3, transaction_id: 'TXN-00121', date: '2023-06-14', customer: 'Ana Reyes', items: 4, amount: 3150.00, payment: 'gcash' }
    ],
    customers: [
        { id: 1, name: 'Maria Santos', email: 'maria.santos@example.com', phone: '0917-123-4567', total_purchases: 8450.00, last_purchase: '2023-06-15' },
        { id: 2, name: 'Juan Dela Cruz', email: 'juan.delacruz@example.com', phone: '0918-234-5678', total_purchases: 12300.00, last_purchase: '2023-06-15' },
        { id: 3, name: 'Ana Reyes', email: 'ana.reyes@example.com', phone: '0919-345-6789', total_purchases: 15750.00, last_purchase: '2023-06-14' }
    ],
    users: [
        { id: 1, username: 'admin', full_name: 'System Administrator', role: 'admin', status: 'active', last_login: '2023-06-15 14:30:00' },
        { id: 2, username: 'staff1', full_name: 'John Staff', role: 'staff', status: 'active', last_login: '2023-06-15 10:15:00' },
        { id: 3, username: 'staff2', full_name: 'Jane Employee', role: 'staff', status: 'inactive', last_login: '2023-06-10 09:45:00' }
    ]
};

document.addEventListener('DOMContentLoaded', function() {
    // Navigation between modules
    document.querySelectorAll('.sidebar .nav-link[data-module]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Update active link
            document.querySelectorAll('.sidebar .nav-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Show the selected module
            const moduleId = this.getAttribute('data-module') + '-module';
            document.querySelectorAll('.module-content').forEach(module => {
                module.classList.remove('active');
            });
            document.getElementById(moduleId).classList.add('active');
            
            // Load module data
            loadModuleData(this.getAttribute('data-module'));
        });
    });

    // Load initial data
    loadModuleData('dashboard');
});

function loadModuleData(module) {
    switch(module) {
        case 'dashboard':
            // Dashboard is already loaded
            break;
        case 'products':
            loadProducts();
            break;
        case 'inventory':
            loadInventory();
            break;
        case 'sales':
            loadSales();
            break;
        case 'customers':
            loadCustomers();
            break;
        case 'reports':
            loadReports();
            break;
        case 'users':
            loadUsers();
            break;
    }
}

function loadProducts() {
    const tbody = document.getElementById('products-table-body');
    tbody.innerHTML = '';
    
    sampleData.products.forEach(product => {
        const statusBadge = product.status === 'low' ? 
            '<span class="badge badge-low">Low Stock</span>' : 
            '<span class="badge badge-in">In Stock</span>';
        
        const row = `
            <tr>
                <td>P-${String(product.id).padStart(3, '0')}</td>
                <td>${product.name}</td>
                <td>${product.category}</td>
                <td>₱${product.price.toFixed(2)}</td>
                <td>₱${product.cost.toFixed(2)}</td>
                <td>${product.stock}</td>
                <td>${statusBadge}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary edit-product" data-id="${product.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger delete-product" data-id="${product.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function loadInventory() {
    const tbody = document.getElementById('inventory-table-body');
    tbody.innerHTML = '';
    
    sampleData.products.forEach(product => {
        const statusBadge = product.stock === 0 ? 
            '<span class="badge badge-out">Out of Stock</span>' :
            product.stock <= product.min_stock ? 
            '<span class="badge badge-low">Low Stock</span>' : 
            '<span class="badge badge-in">In Stock</span>';
        
        const row = `
            <tr>
                <td>P-${String(product.id).padStart(3, '0')}</td>
                <td>${product.name}</td>
                <td>${product.category}</td>
                <td>${product.stock}</td>
                <td>${product.min_stock}</td>
                <td>${statusBadge}</td>
                <td>2023-06-15</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary update-stock" data-id="${product.id}">
                        Update Stock
                    </button>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function loadSales() {
    const tbody = document.getElementById('sales-table-body');
    tbody.innerHTML = '';
    
    sampleData.sales.forEach(sale => {
        const row = `
            <tr>
                <td>${sale.transaction_id}</td>
                <td>${sale.date}</td>
                <td>${sale.customer}</td>
                <td>${sale.items}</td>
                <td>₱${sale.amount.toFixed(2)}</td>
                <td>${sale.payment.replace('_', ' ').toUpperCase()}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary view-sale" data-id="${sale.id}">
                        View Details
                    </button>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function loadCustomers() {
    const tbody = document.getElementById('customers-table-body');
    tbody.innerHTML = '';
    
    sampleData.customers.forEach(customer => {
        const row = `
            <tr>
                <td>C-${String(customer.id).padStart(3, '0')}</td>
                <td>${customer.name}</td>
                <td>${customer.email}</td>
                <td>${customer.phone}</td>
                <td>₱${customer.total_purchases.toFixed(2)}</td>
                <td>${customer.last_purchase}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary view-customer" data-id="${customer.id}">
                        View History
                    </button>
                    <button class="btn btn-sm btn-outline-secondary edit-customer" data-id="${customer.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function loadUsers() {
    const tbody = document.getElementById('users-table-body');
    tbody.innerHTML = '';
    
    sampleData.users.forEach(user => {
        const statusBadge = user.status === 'active' ? 
            '<span class="badge badge-in">Active</span>' : 
            '<span class="badge badge-out">Inactive</span>';
        
        const row = `
            <tr>
                <td>U-${String(user.id).padStart(3, '0')}</td>
                <td>${user.username}</td>
                <td>${user.full_name}</td>
                <td>${user.role.toUpperCase()}</td>
                <td>${statusBadge}</td>
                <td>${user.last_login}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary edit-user" data-id="${user.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger delete-user" data-id="${user.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function loadReports() {
    // Initialize sales chart
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jun 1', 'Jun 5', 'Jun 10', 'Jun 15', 'Jun 20', 'Jun 25', 'Jun 30'],
            datasets: [{
                label: 'Daily Sales (₱)',
                data: [28500, 32000, 41000, 37500, 45000, 38000, 42000],
                backgroundColor: 'rgba(138, 43, 226, 0.1)',
                borderColor: 'rgba(138, 43, 226, 0.7)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

function generateReport(type) {
    alert(`Generating ${type} sales report...\n\nIn a real implementation, this would download a PDF or Excel file.`);
}

// Event listeners for actions
document.addEventListener('click', function(e) {
    if (e.target.closest('.edit-product')) {
        const productId = e.target.closest('.edit-product').getAttribute('data-id');
        alert(`Editing product ID: ${productId}`);
    }
    
    if (e.target.closest('.delete-product')) {
        const productId = e.target.closest('.delete-product').getAttribute('data-id');
        if (confirm('Are you sure you want to delete this product?')) {
            alert(`Product ${productId} deleted successfully!`);
            loadProducts();
        }
    }
    
    if (e.target.closest('.update-stock')) {
        const productId = e.target.closest('.update-stock').getAttribute('data-id');
        const newStock = prompt('Enter new stock quantity:');
        if (newStock !== null) {
            alert(`Stock updated to ${newStock} for product ${productId}`);
            loadInventory();
        }
    }
    
    if (e.target.closest('.view-sale')) {
        const saleId = e.target.closest('.view-sale').getAttribute('data-id');
        alert(`Viewing details for sale ID: ${saleId}`);
    }
    
    if (e.target.closest('.edit-user')) {
        const userId = e.target.closest('.edit-user').getAttribute('data-id');
        alert(`Editing user ID: ${userId}`);
    }
    
    if (e.target.closest('.delete-user')) {
        const userId = e.target.closest('.delete-user').getAttribute('data-id');
        if (confirm('Are you sure you want to delete this user?')) {
            alert(`User ${userId} deleted successfully!`);
            loadUsers();
        }
    }
});