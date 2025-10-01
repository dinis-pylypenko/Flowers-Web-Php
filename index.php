<?php require __DIR__ . '/includes/header.php'; ?>

<?php
// -------- Дані
$products = read_flowers_csv();
$images   = product_images();

// беремо перші 4 ОРИГІНАЛЬНІ ключі, щоб id збігався з $products
$popularKeys = array_slice(array_keys($products), 0, min(4, count($products)));

// -------- Hero (перший файл у reklaam/ що починається з hero*)
$heroSrc = null;
foreach (glob(__DIR__ . '/reklaam/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) as $f) {
  if (preg_match('/^hero/i', basename($f))) { $heroSrc = 'reklaam/' . basename($f); break; }
}

// -------- Банери для КАРУСЕЛІ (усе, КРІМ hero*) + cache-buster
$bannerFiles = glob(__DIR__ . '/reklaam/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE);
$slides = [];
foreach ($bannerFiles as $f) {
  $base = basename($f);
  if (preg_match('/^hero/i', $base)) continue;      // виключаємо hero*
  $slides[] = 'reklaam/' . $base . '?v=' . filemtime($f);
}
$slides = array_values(array_unique($slides));       // на всяк випадок — без дублікатів

// -------- Допоміжне: зображення товару
function product_img($p, $fallback, $i=0){
  if (!empty($p['image']) && file_exists(__DIR__ . '/pildid/' . $p['image'])) {
    return 'pildid/' . basename($p['image']);
  }
  return $fallback[$i % max(1, count($fallback))] ?? '';
}
?>

<?php if ($heroSrc): ?>
<!-- ===== HERO (окремо від каруселі) ===== -->
<section class="hero mb-5">
  <div class="hero-wrap">
    <img src="<?php echo h($heroSrc); ?>" class="hero-img" alt="">
    <div class="hero-overlay">
      <a href="products.php" class="btn btn-brand btn-hero">Vaata tooteid</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== POPULAARSED TOOTED ===== -->
<section class="mb-5">
  <h3 class="mb-3">Populaarsed tooted</h3>
  <div class="row g-4">
    <?php foreach ($popularKeys as $pos => $k):
      $p   = $products[$k];
      $img = product_img($p, $images, $pos); ?>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card h-100 shadow-sm">
          <?php if ($img): ?>
            <img src="<?php echo h($img); ?>" class="card-img-top card-img-popular" alt="<?php echo h($p['name']); ?>">
          <?php endif; ?>

          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-1"><?php echo h($p['name']); ?></h5>
            <p class="text-muted small flex-grow-1"><?php echo h($p['desc']); ?></p>

            <!-- ОДНА ФОРМА: і кількість, і кнопка "Lisa" -->
            <form method="post" action="cart.php" class="mt-auto">
              <input type="hidden" name="action" value="add">
              <!-- важливо: id = ОРИГІНАЛЬНИЙ ключ товару -->
              <input type="hidden" name="id" value="<?php echo (int)$k; ?>">

              <div class="price-qty mb-2">
                <span class="price fw-bold">€<?php echo number_format($p['price'], 2); ?></span>
                <input type="number" name="qty" min="1" value="1"
                       class="form-control form-control-sm qty-input">
              </div>

              <button type="submit" class="btn btn-blue w-100">Lisa</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== НОВА КАРУСЕЛЬ (легкий слайдер, без hero*) ===== -->
<?php if (!empty($slides)): ?>
<section class="mb-5">
  <div class="promo-slider" id="promoSlider" aria-label="Reklaami karussell">
    <div class="promo-track">
      <?php foreach ($slides as $i => $src): ?>
        <div class="promo-slide<?php echo $i===0?' is-active':''; ?>">
          <img src="<?php echo h($src); ?>" alt="banner <?php echo $i+1; ?>">
        </div>
      <?php endforeach; ?>
    </div>

    <button class="promo-control prev" type="button" aria-label="Eelmine">&#10094;</button>
    <button class="promo-control next" type="button" aria-label="Järgmine">&#10095;</button>

    <div class="promo-dots">
      <?php foreach ($slides as $i => $_): ?>
        <button class="promo-dot<?php echo $i===0?' is-active':''; ?>" data-index="<?php echo $i; ?>" aria-label="Slide <?php echo $i+1; ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
