<?php
require_once 'includes/functions.php';
if (!is_logged_in()) {
    redirect('login.php');
}
$user_id = $_SESSION['user_id'];
global $conn;
// Add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = max(1, intval($_POST['quantity']));
    // Check if already in cart
    $stmt = $conn->prepare('SELECT id FROM cart WHERE user_id = ? AND product_id = ?');
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        // Update quantity

        $stmt2 = $conn->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?');
        $stmt2->bind_param('ii', $quantity, $row['id']);
        $stmt2->execute();
    } else {
        // Insert new
        $stmt2 = $conn->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
        $stmt2->bind_param('iii', $user_id, $product_id, $quantity);
        $stmt2->execute();
    }
    redirect('cart.php');
}
// Update quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $cart_id => $qty) {
        $qty = max(1, intval($qty));
        $cart_id = intval($cart_id);
        $stmt = $conn->prepare('UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?');
        $stmt->bind_param('iii', $qty, $cart_id, $user_id);
        $stmt->execute();
    }
    redirect('cart.php');
}
// Remove item
if (isset($_POST['remove'])) {
    $cart_id = intval($_POST['remove']);
    $stmt = $conn->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
    $stmt->bind_param('ii', $cart_id, $user_id);
    $stmt->execute();
    redirect('cart.php');
}
 $items = get_cart_items($user_id);
$total = 0;

require_once 'includes/header.php';
?>
<link rel="stylesheet" href="/370-project/assets/cart-modern.css">

<div class="cart-main-row">
  <div class="cart-items-card">
    <h2 style="font-family: 'Dancing Script', cursive; color: #e75480; font-size:2rem; margin-bottom:0.5rem;">Shopping Bag</h2>
    <?php if (!empty($items)): ?>
      <form method="post">
        <div class="cart-product-header">
          <span>Image</span>
          <span>Product</span>
          <span>Price</span>
          <span>Quantity</span>
          <span>Total</span>
          <span></span>
        </div>
        <?php foreach ($items as $item):
          $subtotal = $item['price'] * $item['quantity'];
        ?>
          <div class="cart-product-row">
            <img src="<?php echo e($item['image'] ?? '/370-project/assets/bg1.jpg'); ?>" class="cart-product-img" alt="Product image">
            <div class="cart-product-info">
              <span class="cart-product-title"><?php echo e($item['name']); ?></span>
              <span class="cart-product-meta">ID: <?php echo e($item['id']); ?></span>
            </div>
            <div class="cart-product-price">$<?php echo number_format($item['price'], 2); ?></div>
            <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="cart-qty-input">
            <div class="cart-product-total">$<?php echo number_format($subtotal, 2); ?></div>
            <button type="submit" name="remove" value="<?php echo $item['id']; ?>" class="cart-btn" title="Remove item">&times;</button>
          </div>
        <?php endforeach; ?>
        <div class="cart-divider"></div>
        <div class="d-flex justify-content-between align-items-center mt-4">
          <button type="submit" name="update_cart" class="cart-btn">Update Cart</button>
          <a href="checkout.php" class="cart-btn" style="background:#222;">Checkout</a>
        </div>
      </form>
    <?php else: ?>
      <div class="cart-empty-msg">Your cart is empty.</div>
    <?php endif; ?>
  </div>
  <div class="cart-summary-card">
    <h3>Cart Summary</h3>
    <div class="cart-summary-section">
      <span class="cart-summary-label">Cart Subtotal</span>
      <span class="cart-summary-value">$<?php echo number_format($total, 2); ?></span>
    </div>
    <div class="cart-summary-section">
      <span class="cart-summary-label">Shipping</span>
      <span class="cart-summary-value">Free</span>
    </div>
    <div class="cart-summary-total">
      Cart Total: $<?php echo number_format($total, 2); ?>
    </div>
    <div class="cart-summary-section">
      <div class="cart-section-title">Coupon Code</div>
      <input type="text" class="cart-coupon-input" placeholder="Enter coupon code" disabled>
      <button class="cart-btn" style="width:100%;opacity:0.7;cursor:not-allowed;">Apply</button>
    </div>
    <div class="cart-summary-section">
      <div class="cart-section-title">Calculated Shipping</div>
      <input type="text" class="cart-coupon-input" placeholder="Country" disabled>
      <input type="text" class="cart-coupon-input" placeholder="State / City" disabled>
      <input type="text" class="cart-coupon-input" placeholder="ZIP Code" disabled>
      <button class="cart-btn" style="width:100%;opacity:0.7;cursor:not-allowed;">Update</button>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>