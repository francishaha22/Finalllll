<?php
// Simulate user data - in real application, this would come from database
$users = [
    [
        'id' => 1,
        'username' => 'admin',
        'email' => 'admin@keiachase.com',
        'full_name' => 'System Administrator',
        'role' => 'admin',
        'status' => 'active',
        'last_login' => '2023-06-15 14:30:00',
        'created_at' => '2023-01-01 00:00:00'
    ],
    [
        'id' => 2,
        'username' => 'staff1',
        'email' => 'john.staff@keiachase.com',
        'full_name' => 'John Staff',
        'role' => 'staff',
        'status' => 'active',
        'last_login' => '2023-06-15 10:15:00',
        'created_at' => '2023-02-15 09:00:00'
    ],
    [
        'id' => 3,
        'username' => 'staff2',
        'email' => 'jane.employee@keiachase.com',
        'full_name' => 'Jane Employee',
        'role' => 'staff',
        'status' => 'inactive',
        'last_login' => '2023-06-10 09:45:00',
        'created_at' => '2023-03-20 14:30:00'
    ],
    [
        'id' => 4,
        'username' => 'manager1',
        'email' => 'michael.manager@keiachase.com',
        'full_name' => 'Michael Manager',
        'role' => 'manager',
        'status' => 'active',
        'last_login' => '2023-06-14 16:20:00',
        'created_at' => '2023-04-10 11:15:00'
    ]
];

// Handle form actions
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add_user':
            $newUser = [
                'id' => count($users) + 1,
                'username' => $_POST['username'],
                'email' => $_POST['email'],
                'full_name' => $_POST['full_name'],
                'role' => $_POST['role'],
                'status' => 'active',
                'last_login' => 'Never',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $users[] = $newUser;
            $success_message = "User {$newUser['username']} added successfully!";
            break;
            
        case 'edit_user':
            $user_id = $_POST['user_id'];
            foreach ($users as &$user) {
                if ($user['id'] == $user_id) {
                    $user['username'] = $_POST['username'];
                    $user['email'] = $_POST['email'];
                    $user['full_name'] = $_POST['full_name'];
                    $user['role'] = $_POST['role'];
                    $user['status'] = $_POST['status'];
                    break;
                }
            }
            $success_message = "User updated successfully!";
            break;
            
        case 'delete_user':
            $user_id = $_POST['user_id'];
            $users = array_filter($users, function($user) use ($user_id) {
                return $user['id'] != $user_id;
            });
            $users = array_values($users); // Reindex array
            $success_message = "User deleted successfully!";
            break;
            
        case 'toggle_status':
            $user_id = $_POST['user_id'];
            foreach ($users as &$user) {
                if ($user['id'] == $user_id) {
                    $user['status'] = $user['status'] == 'active' ? 'inactive' : 'active';
                    $status_text = $user['status'] == 'active' ? 'activated' : 'deactivated';
                    $success_message = "User {$status_text} successfully!";
                    break;
                }
            }
            break;
    }
}
?>

<div id="users-module" class="module-content">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="page-title">User Management</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-user-plus"></i> Add User
        </button>
    </div>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-users"></i>
                <div class="number"><?php echo count($users); ?></div>
                <div class="label">Total Users</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-user-shield"></i>
                <div class="number"><?php echo count(array_filter($users, function($u) { return $u['role'] == 'admin'; })); ?></div>
                <div class="label">Administrators</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-user-tie"></i>
                <div class="number"><?php echo count(array_filter($users, function($u) { return $u['role'] == 'staff'; })); ?></div>
                <div class="label">Staff Members</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-user-check"></i>
                <div class="number"><?php echo count(array_filter($users, function($u) { return $u['status'] == 'active'; })); ?></div>
                <div class="label">Active Users</div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>User List</span>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" id="roleFilter" style="width: auto;">
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                    <option value="manager">Manager</option>
                </select>
                <select class="form-select form-select-sm" id="statusFilter" style="width: auto;">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="usersTable">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr data-role="<?php echo $user['role']; ?>" data-status="<?php echo $user['status']; ?>">
                            <td>U-<?php echo str_pad($user['id'], 3, '0', STR_PAD_LEFT); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">
                                        <span class="avatar-text"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></span>
                                    </div>
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge 
                                    <?php echo $user['role'] == 'admin' ? 'bg-danger' : 
                                          ($user['role'] == 'manager' ? 'bg-warning' : 'bg-secondary'); ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $user['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $user['last_login']; ?></td>
                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary edit-user" 
                                            data-user='<?php echo json_encode($user); ?>'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-outline-<?php echo $user['status'] == 'active' ? 'warning' : 'success'; ?> toggle-status" 
                                            data-user-id="<?php echo $user['id']; ?>"
                                            data-current-status="<?php echo $user['status']; ?>">
                                        <i class="fas fa-<?php echo $user['status'] == 'active' ? 'pause' : 'play'; ?>"></i>
                                    </button>
                                    <button class="btn btn-outline-danger delete-user" 
                                            data-user-id="<?php echo $user['id']; ?>"
                                            data-username="<?php echo $user['username']; ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_user">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" class="form-control" name="username" required 
                               placeholder="Enter username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control" name="email" required 
                               placeholder="Enter email address">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control" name="full_name" required 
                               placeholder="Enter full name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select class="form-control" name="role" required>
                            <option value="">Select Role</option>
                            <option value="staff">Staff</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Initial Password *</label>
                        <input type="password" class="form-control" name="password" required 
                               placeholder="Enter initial password" value="password123">
                        <div class="form-text">Default password will be "password123". User should change it on first login.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit_user">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" class="form-control" name="username" id="edit_username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control" name="email" id="edit_email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control" name="full_name" id="edit_full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select class="form-control" name="role" id="edit_role" required>
                            <option value="staff">Staff</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status *</label>
                        <select class="form-control" name="status" id="edit_status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reset Password</label>
                        <input type="password" class="form-control" name="new_password" 
                               placeholder="Leave blank to keep current password">
                        <div class="form-text">Enter new password only if you want to reset it.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Confirm User Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="user_id" id="delete_user_id">
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h5>Are you sure you want to delete this user?</h5>
                        <p class="mb-0">User: <strong id="delete_username"></strong></p>
                        <p class="text-muted">This action cannot be undone. All user data will be permanently removed.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 14px;
}

.avatar-text {
    line-height: 1;
}

.table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter users by role and status
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    const usersTable = document.getElementById('usersTable');
    
    function filterUsers() {
        const roleValue = roleFilter.value;
        const statusValue = statusFilter.value;
        const rows = usersTable.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const rowRole = row.getAttribute('data-role');
            const rowStatus = row.getAttribute('data-status');
            
            const roleMatch = !roleValue || rowRole === roleValue;
            const statusMatch = !statusValue || rowStatus === statusValue;
            
            row.style.display = (roleMatch && statusMatch) ? '' : 'none';
        });
    }
    
    roleFilter.addEventListener('change', filterUsers);
    statusFilter.addEventListener('change', filterUsers);
    
    // Edit user
    document.querySelectorAll('.edit-user').forEach(button => {
        button.addEventListener('click', function() {
            const userData = JSON.parse(this.getAttribute('data-user'));
            
            document.getElementById('edit_user_id').value = userData.id;
            document.getElementById('edit_username').value = userData.username;
            document.getElementById('edit_email').value = userData.email;
            document.getElementById('edit_full_name').value = userData.full_name;
            document.getElementById('edit_role').value = userData.role;
            document.getElementById('edit_status').value = userData.status;
            
            const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
            editModal.show();
        });
    });
    
    // Toggle user status
    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const currentStatus = this.getAttribute('data-current-status');
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            
            if (confirm(`Are you sure you want to ${newStatus === 'active' ? 'activate' : 'deactivate'} this user?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="toggle_status">
                    <input type="hidden" name="user_id" value="${userId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
    
    // Delete user
    document.querySelectorAll('.delete-user').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const username = this.getAttribute('data-username');
            
            document.getElementById('delete_user_id').value = userId;
            document.getElementById('delete_username').textContent = username;
            
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
            deleteModal.show();
        });
    });
    
    // Generate random password
    document.getElementById('generatePassword')?.addEventListener('click', function() {
        const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        let password = '';
        for (let i = 0; i < 12; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.querySelector('input[name="password"]').value = password;
    });
});
</script>