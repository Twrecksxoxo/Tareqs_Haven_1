<?php
require_once '../includes/functions.php';
if (!is_admin()) {
    redirect('../index.php');
}
$products = get_products();
require_once '../includes/header.php';
?>
<h2>Admin Dashboard</h2>
<a href="add_product.php" class="btn btn-success mb-3">Add Product</a>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Price</th>
      <th>Category</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $product): ?>
      <tr>
        <td><?php echo $product['id']; ?></td>
        <td><?php echo e($product['name']); ?></td>
        <td>$<?php echo number_format($product['price'], 2); ?></td>
        <td>
          <?php
          global $conn;
          $cat = $conn->query('SELECT name FROM categories WHERE id = ' . intval($product['category_id']));
          $cat_row = $cat ? $cat->fetch_assoc() : null;
          echo $cat_row ? e($cat_row['name']) : 'Uncategorized';
          ?>
        </td>
        <td>
          <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
          <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once '../includes/footer.php'; ?> 