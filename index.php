<?php
require_once 'includes/functions.php';
$categories = get_categories();
$category_id = isset($_GET['category']) ? $_GET['category'] : 'all';
// Only include header after all logic and before any output
require_once 'includes/header.php';
?>
<div class="container">
  <?php
  if ($category_id === 'all' || $category_id === null) {
    foreach ($categories as $cat) {
      $cat_products = get_products($cat['id']);
      ?>
      <h3 class="mt-5 mb-3 text-center category-glow"><?php echo e($cat['name']); ?></h3>
      <?php if (empty($cat_products)): ?>
        <p>No products found in this category.</p>
      <?php else: ?>
        <div id="carousel-<?php echo $cat['id']; ?>" class="carousel slide mb-5" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php foreach (array_chunk($cat_products, 3) as $i => $product_chunk): ?>
              <div class="carousel-item<?php if ($i === 0) echo ' active'; ?>">
                <div class="row">
                  <?php foreach ($product_chunk as $product): ?>
                    <div class="col-md-4">
                      <div class="card h-100">
                        <?php if ($product['image']): ?>
                          <img src="<?php echo e($product['image']); ?>" class="card-img-top" alt="<?php echo e($product['name']); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                          <h5 class="card-title"><?php echo e($product['name']); ?></h5>
                          <p class="card-text">$<?php echo number_format($product['price'], 2); ?></p>
                          <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View</a>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel-<?php echo $cat['id']; ?>" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel-<?php echo $cat['id']; ?>" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      <?php endif; ?>
    <?php }
  } else {
    // Show only the selected category's carousel
    $selected_cat = null;
    foreach ($categories as $cat) {
      if ((string)$cat['id'] === (string)$category_id) {
        $selected_cat = $cat;
        break;
      }
    }
    if ($selected_cat) {
      $cat_products = get_products($selected_cat['id']);
      ?>
      <h3 class="mt-5 mb-3 text-center category-glow"><?php echo e($selected_cat['name']); ?></h3>
      <?php if (empty($cat_products)): ?>
        <p>No products found in this category.</p>
      <?php else: ?>
        <div id="carousel-<?php echo $selected_cat['id']; ?>" class="carousel slide mb-5" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php foreach (array_chunk($cat_products, 3) as $i => $product_chunk): ?>
              <div class="carousel-item<?php if ($i === 0) echo ' active'; ?>">
                <div class="row">
                  <?php foreach ($product_chunk as $product): ?>
                    <div class="col-md-4">
                      <div class="card h-100">
                        <?php if ($product['image']): ?>
                          <img src="<?php echo e($product['image']); ?>" class="card-img-top" alt="<?php echo e($product['name']); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                          <h5 class="card-title"><?php echo e($product['name']); ?></h5>
                          <p class="card-text">$<?php echo number_format($product['price'], 2); ?></p>
                          <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View</a>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel-<?php echo $selected_cat['id']; ?>" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel-<?php echo $selected_cat['id']; ?>" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      <?php endif; ?>
    <?php } else { ?>
      <p class="mt-5 text-center">Category not found.</p>
    <?php }
  }
  ?>
</div>
<?php require_once 'includes/footer.php'; ?>