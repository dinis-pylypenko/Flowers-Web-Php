<?php require __DIR__ . '/includes/header.php'; ?>

<h2 class="mb-4">Tooted</h2>

<?php
$products = read_flowers_csv();
$images   = product_images();

function product_img_products($p, $fallback, $i=0){
  if (!empty($p['image']) && file_exists(__DIR__ . '/pildid/' . $p['image'])) {
    return 'pildid/' . basename($p['image']);
  }
  return $fallback[$i % max(1, count($fallback))] ?? '';
}
?>

<?php if (empty($products)): ?>
  <div class="alert alert-warning">Lisa andmed faili <code>data/flowers.csv</code>.</div>
<?php endif; ?>

<div class="row g-4">
<?php foreach ($products as $i => $p):
  $img = product_img_products($p, $images, $i);
?>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="card h-100 shadow-sm">
      <?php if ($img): ?>
        <img class="card-img-top card-img-popular" src="<?php echo h($img); ?>" alt="<?php echo h($p['name']); ?>">
      <?php endif; ?>

      <div class="card-body d-flex flex-column">
        <h5 class="card-title mb-1"><?php echo h($p['name']); ?></h5>
        <p class="text-muted small flex-grow-1"><?php echo h($p['desc']); ?></p>

        <!-- ЄДИНА ФОРМА: і кількість, і кнопка "Lisa" -->
        <form method="post" action="cart.php" class="mt-auto">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="id" value="<?php echo (int)$i; ?>">

          <div class="price-qty mb-2">
            <span class="price fw-bold">€<?php echo number_format($p['price'], 2); ?></span>
            <input type="number" name="qty" min="1" value="1" class="form-control form-control-sm qty-input">
          </div>

          <button class="btn btn-blue w-100">Lisa</button>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
