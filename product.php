<?php
require_once 'includes/functions.php';
if (!isset($_GET['id'])) {
    echo '<p>Product not found.</p>';
    require_once 'includes/footer.php';
    exit;
}
$id = intval($_GET['id']);
global $conn;
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
if (!$product) {
    echo '<p>Product not found.</p>';
    require_once 'includes/footer.php';
    exit;
}

<?php require_once 'includes/header.php'; ?>
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-lg border-0" style="border-radius: 22px; overflow: hidden;">
        <div class="row g-0 align-items-center">
          <div class="col-md-5 p-4 text-center bg-light" style="border-radius: 22px 0 0 22px;">
            <?php if ($product['image']): ?>
              <img src="<?php echo e($product['image']); ?>" class="img-fluid" alt="<?php echo e($product['name']); ?>" style="max-height:320px;object-fit:contain;border-radius:14px;box-shadow:0 2px 12px 0 rgba(31,38,135,0.07);">
            <?php else: ?>
              <div style="height:220px;display:flex;align-items:center;justify-content:center;background:#f8f8f8;border-radius:14px;">No Image</div>
            <?php endif; ?>
          </div>
          <div class="col-md-7 p-4">
            <h2 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:2.1rem;font-weight:700;line-height:1.1;"><?php echo e($product['name']); ?></h2>
            <p class="mb-3" style="color:#444;font-size:1.08rem;line-height:1.6;"><?php echo e($product['description']); ?></p>
            <div class="d-flex align-items-center mb-4">
              <span style="font-size:1.5rem;font-weight:700;color:#e75480;">$<?php echo number_format($product['price'], 2); ?></span>
            </div>
            <?php if (is_logged_in()): ?>
              <form method="post" action="cart.php" class="d-flex align-items-end gap-3">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div>
                  <label for="quantity" class="form-label mb-1" style="font-weight:600;">Quantity:</label>
                  <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control" style="width:90px;display:inline-block;">
                </div>
                <button type="submit" name="add_to_cart" class="btn" style="background:#e75480;color:#fff;font-weight:600;padding:0.6rem 1.6rem;border-radius:8px;">Add to Cart</button>
              </form>
            <?php else: ?>
              <p class="mt-3"><a href="login.php" style="color:#e75480;font-weight:600;">Login</a> to add to cart.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>