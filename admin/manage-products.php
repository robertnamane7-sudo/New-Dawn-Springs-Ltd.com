<?php
// =====================================================
// NEW DAWN SPRINGS - MANAGE PRODUCTS (ADMIN)
// =====================================================

session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle product deletion
if(isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    
    // First, check if product exists in any order
    $check_query = "SELECT * FROM order_items WHERE product_id = $product_id";
    $check_result = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error_msg = "Cannot delete this product. It exists in existing orders.";
    } else {
        $delete_query = "DELETE FROM products WHERE product_id = $product_id";
        if(mysqli_query($conn, $delete_query)) {
            $success_msg = "Product deleted successfully!";
        } else {
            $error_msg = "Error deleting product.";
        }
    }
}

// Handle stock update
if(isset($_POST['update_stock'])) {
    $product_id = intval($_POST['product_id']);
    $new_stock = intval($_POST['stock_quantity']);
    
    $update_query = "UPDATE products SET stock_quantity = $new_stock WHERE product_id = $product_id";
    if(mysqli_query($conn, $update_query)) {
        $success_msg = "Stock updated successfully!";
    } else {
        $error_msg = "Error updating stock.";
    }
}

// Get search parameter
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$sql = "SELECT * FROM products WHERE 1=1";

if($search != '') {
    $sql .= " AND (product_name LIKE '%$search%' OR capacity LIKE '%$search%')";
}

$sql .= " ORDER BY product_id ASC";
$result = mysqli_query($conn, $sql);
$product_count = mysqli_num_rows($result);

$page_title = 'Manage Products';
require_once '../includes/admin-header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2"><i class="fas fa-box"></i> Manage Products</h1>
    <div class="btn-toolbar">
        <a href="add-product.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by product name or capacity..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="manage-products.php" class="btn btn-secondary">Reset</a>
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

<!-- Products Table -->
<div class="card">
    <div class="card-header bg-white">
        <strong>Total Products: <?php echo $product_count; ?></strong>
    </div>
    <div class="card-body">
        <?php if($product_count > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Capacity</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Impact Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($product = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $product['product_id']; ?></td>
                            <td>
                                <img src="../assets/images/products/<?php echo strtolower(str_replace('ml', 'ml', $product['capacity'])); ?>.jpg" 
                                     alt="<?php echo $product['product_name']; ?>"
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                     onerror="this.src='../assets/images/products/placeholder.jpg'">
                            </td>
                            <td><strong><?php echo htmlspecialchars($product['product_name']); ?></strong></td>
                            <td><?php echo $product['capacity']; ?></td>
                            <td class="text-success">K<?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                    <input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" 
                                           style="width: 70px;" class="form-control form-control-sm d-inline-block">
                                    <button type="submit" name="update_stock" class="btn btn-sm btn-warning">Update</button>
                                </form>
                            </td>
                            <td>
                                <?php 
                                if($product['impact_category'] == 'Education') {
                                    echo '<span class="badge bg-success">🌱 Education</span>';
                                } elseif($product['impact_category'] == 'Medical') {
                                    echo '<span class="badge bg-danger">🏥 Medical</span>';
                                } else {
                                    echo '<span class="badge bg-primary">🌱🏥 Both</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="edit-product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">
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
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <p class="text-muted">No products found.</p>
                <a href="add-product.php" class="btn btn-success">Add Your First Product</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>