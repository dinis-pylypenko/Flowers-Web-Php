<?php
require __DIR__ . '/includes/header.php';
ensure_file(__DIR__ . '/data/orders.txt');

$ok = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name'] ?? '');
  $qty  = max(1, (int)($_POST['qty'] ?? 1));
  $price= (float)($_POST['price'] ?? 0);
  $vase = isset($_POST['vase']);
  $total = $qty * $price + ($vase ? 7 : 0);

  $line = date('Y-m-d H:i:s') . "\t" . $name . "\t" . $qty . "\t€" . number_format($total,2) . "\t" . ($vase?'vase':'no vase') . "\n";
  if (file_put_contents(__DIR__ . '/data/orders.txt', $line, FILE_APPEND)!==false) $ok = true; else $error='Ei saanud salvestada.';
}
?>
<h2 class="mb-4">Kalkulaator</h2>
<?php if($ok): ?>
  <div class="alert alert-success">Tellimus on salvestatud faili <code>data/orders.txt</code> — kokku: <strong>€<?php echo number_format($total,2); ?></strong></div>
<?php elseif($error): ?>
  <div class="alert alert-danger"><?php echo h($error); ?></div>
<?php endif; ?>
<form method="post" class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Kimbu nimi</label>
    <input name="name" class="form-control" placeholder="Roosi kimp" required>
  </div>
  <div class="col-md-2">
    <label class="form-label">Hind (€)</label>
    <input name="price" type="number" step="0.01" min="0" class="form-control" placeholder="15" required>
  </div>
  <div class="col-md-2">
    <label class="form-label">Kogus</label>
    <input name="qty" type="number" min="1" value="1" class="form-control" required>
  </div>
  <div class="col-md-4 align-self-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="vase" name="vase">
      <label class="form-check-label" for="vase">Lisada vaas (+7 €)</label>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Arvuta ja salvesta</button>
  </div>
</form>
<p class="text-muted small mt-3">Tulemus salvestatakse <code>data/orders.txt</code>.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
