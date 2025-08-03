<?php
require_once 'includes/functions.php';
if (!is_logged_in()) {
    redirect('login.php');
}
$user_id = $_SESSION['user_id'];
$items = get_cart_items($user_id);
if (empty($items)) {
    echo '<p>Your cart is empty.</p>';
    require_once 'includes/footer.php';
    exit;
}
$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;
    $stmt = $conn->prepare('INSERT INTO orders (user_id, total) VALUES (?, ?)');
    $stmt->bind_param('id', $user_id, $total);
    $stmt->execute();
    $order_id = $conn->insert_id;
    foreach ($items as $item) {
        $stmt2 = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        $stmt2->bind_param('iiid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt2->execute();
    }
    // Clear cart
    $conn->query('DELETE FROM cart WHERE user_id = ' . intval($user_id));
    echo '<div style="min-height:70vh;display:flex;align-items:center;justify-content:center;background:transparent;">
      <div style="background:rgba(255,255,255,0.97);border-radius:22px;box-shadow:0 8px 32px 0 rgba(31,38,135,0.12);padding:3rem 2.5rem 2.5rem 2.5rem;max-width:420px;width:100%;text-align:center;">
        <div style="font-size:3.5rem;line-height:1;margin-bottom:0.7rem;color:#e75480;">
          <svg width="60" height="60" viewBox="0 0 24 24" fill="none" style="vertical-align:middle;"><circle cx="12" cy="12" r="12" fill="#e75480" opacity="0.12"/><path d="M7 13.5l3 3 7-7" stroke="#e75480" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div style="font-family:\'Dancing Script\',cursive;font-size:2.1rem;color:#e75480;font-weight:700;margin-bottom:0.5rem;">Thank you for your order!</div>
        <div style="font-size:1.1rem;color:#222;margin-bottom:1.2rem;">Your order was placed successfully.<br>We hope you enjoy your purchase!</div>
        <a href="order_history.php" style="display:inline-block;background:#e75480;color:#fff;font-weight:600;padding:0.7rem 2.2rem;border-radius:8px;font-size:1.1rem;text-decoration:none;transition:background 0.2s;">View Orders</a>
      </div>
    </div>';
    require_once 'includes/footer.php';
    exit;
}
require_once 'includes/header.php';
?>
<h2>Checkout</h2>
<form method="post">
  <table class="table">
    <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
      <tr>
        <td><?php echo e($item['name']); ?></td>
        <td>$<?php echo number_format($item['price'], 2); ?></td>
        <td><?php echo $item['quantity']; ?></td>
        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="mb-3">
    <span class="fw-bold">Total: $<?php echo number_format($total, 2); ?></span>
  </div>
  <button type="submit" class="btn btn-success">Place Order</button>
</form>
<?php require_once 'includes/footer.php'; ?> 