<?php
// =====================================================
// NEW DAWN SPRINGS - MANAGE USERS (ADMIN)
// =====================================================

session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle user deletion
if(isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    
    // Check if user has any orders
    $check_query = "SELECT * FROM orders WHERE user_id = $user_id";
    $check_result = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error_msg = "Cannot delete this user. They have existing orders.";
    } else {
        $delete_query = "DELETE FROM users WHERE user_id = $user_id";
        if(mysqli_query($conn, $delete_query)) {
            $success_msg = "User deleted successfully!";
        } else {
            $error_msg = "Error deleting user.";
        }
    }
}

// Handle user role/status update
if(isset($_POST['update_user'])) {
    $user_id = intval($_POST['user_id']);
    $user_role = sanitize($_POST['user_role']);
    $user_status = sanitize($_POST['user_status']);
    
    $update_query = "UPDATE users SET role = '$user_role', status = '$user_status' WHERE user_id = $user_id";
    if(mysqli_query($conn, $update_query)) {
        $success_msg = "User updated successfully!";
    } else {
        $error_msg = "Error updating user.";
    }
}

// Get search parameter
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$sql = "SELECT * FROM users WHERE 1=1";

if($search != '') {
    $sql .= " AND (full_name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
}

$sql .= " ORDER BY user_id DESC";
$result = mysqli_query($conn, $sql);
$user_count = mysqli_num_rows($result);

$page_title = 'Manage Users';
require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2"><i class="fas fa-users"></i> Manage Users</h1>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by name, email or phone..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="manage-users.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Success/Error Messages -->
<?php if(isset($success_msg)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($error_msg)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Users Table -->
<div class="card">
    <div class="card-header bg-white">
        <strong>Total Users: <?php echo $user_count; ?></strong>
    </div>
    <div class="card-body">
        <?php if($user_count > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo htmlspecialchars($user['location']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <select name="user_role" class="form-select form-select-sm" style="width: auto; display: inline-block;" onchange="this.form.submit()">
                                        <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <input type="hidden" name="user_status" value="<?php echo $user['status']; ?>">
                                    <input type="hidden" name="update_user" value="1">
                                </form>
                            </td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <input type="hidden" name="user_role" value="<?php echo $user['role']; ?>">
                                    <select name="user_status" class="form-select form-select-sm" style="width: auto; display: inline-block;" onchange="this.form.submit()">
                                        <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        <option value="suspended" <?php echo $user['status'] == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                    </select>
                                    <input type="hidden" name="update_user" value="1">
                                </form>
                            </td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="?delete=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-users-slash fa-4x text-muted mb-3"></i>
                <p class="text-muted">No users found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>