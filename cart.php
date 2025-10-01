<?php
require __DIR__ . '/includes/header.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = []; // cart: [ ['id'=>int,'qty'=>int], ... ]
$products = read_flowers_csv();

function product_by_index($idx, $products) {
    return $products[$idx] ?? null;
}

$action = $_POST['action'] ?? $_GET['action'] ?? null;

if ($action === 'add') {
    $id  = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $qty = isset($_POST['qty']) ? max(1, (int)$_POST['qty']) : 1;
    if (product_by_index($id, $products)) {
        $found = false;
        foreach ($_SESSION['cart'] as &$row) {
            if ((int)$row['id'] === $id) { $row['qty'] += $qty; $found = true; break; }
        }
        unset($row);
        if (!$found) $_SESSION['cart'][] = ['id'=>$id, 'qty'=>$qty];
    }
    header('Location: cart.php'); exit;
}

if ($action === 'update') {
    if (!empty($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $key => $val) {
            $q = max(0, (int)$val);
            if (isset($_SESSION['cart'][$key])) {
                if ($q === 0) unset($_SESSION['cart'][$key]);
                else $_SESSION['cart'][$key]['qty'] = $q;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    $_SESSION['cart_vase'] = isset($_POST['vase']) ? (bool)$_POST['vase'] : false;
    header('Location: cart.php'); exit;
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    unset($_SESSION['cart_vase']);
    header('Location: cart.php'); exit;
}

$successId = null;
if ($action === 'checkout') {
    // Build items & total
    $items = [];
    $total = 0.0;
    foreach ($_SESSION['cart'] as $row) {
        $p = product_by_index((int)$row['id'], $products);
        if (!$p) continue;
        $qty   = max(1, (int)$row['qty']);
        $price = (float)$p['price'];
        $sum   = $price * $qty;
        $items[] = [
            'id'    => (int)$row['id'],
            'name'  => $p['name'],
            'qty'   => $qty,
            'price' => $price,
            'sum'   => $sum,
        ];
        $total += $sum;
    }
    $vase = !empty($_SESSION['cart_vase']);
    if ($vase) $total += 7.0;

    if (!empty($items)) {
        $orderId = generate_order_id();
        $order = [
            'order_id'  => $orderId,
            'created_at'=> date('c'),
            'items'     => $items,
            'vase'      => $vase,
            'total'     => round($total, 2),
        ];
        // ← Запис у data/order.txt
        save_order_to_file($order);

        // clear cart
        $_SESSION['cart'] = [];
        unset($_SESSION['cart_vase']);

        $successId = $orderId;
    }
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h2 class="mb-0">Ostukorv</h2>
  <form method="post" action="cart.php">
    <input type="hidden" name="action" value="clear">
    <button class="btn btn-outline-secondary btn-sm">Tühjenda</button>
  </form>
</div>

<?php if ($successId): ?>
  <div class="alert alert-success">
    Tellimus salvestatud! Tellimuse nr: <strong><?php echo h($successId); ?></strong>.
    <br>Jätka <a href="products.php">toodete sirvimist</a> või mine <a href="contact.php">kontaktilehele</a>.
  </div>
<?php endif; ?>

<?php if (empty($_SESSION['cart'])): ?>
  <div class="alert alert-info">Ostukorv on tühi.</div>
<?php else: ?>
  <form method="post" action="cart.php" class="mb-4">
    <input type="hidden" name="action" value="update">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Toode</th>
            <th class="text-end">Hind</th>
            <th style="width:120px">Kogus</th>
            <th class="text-end">Summa</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $subtotal = 0.0;
          foreach ($_SESSION['cart'] as $key => $row):
            $p = $products[(int)$row['id']] ?? null;
            if (!$p) continue;
            $qty = max(1, (int)$row['qty']);
            $price = (float)$p['price'];
            $sum = $price * $qty;
            $subtotal += $sum;
          ?>
          <tr>
            <td><?php echo h($p['name']); ?></td>
            <td class="text-end">€<?php echo number_format($price, 2); ?></td>
            <td>
              <input type="number" class="form-control form-control-sm" name="qty[<?php echo $key; ?>]" value="<?php echo $qty; ?>" min="0">
            </td>
            <td class="text-end">€<?php echo number_format($sum, 2); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3" class="text-end">Vahesumma</th>
            <th class="text-end">€<?php echo number_format($subtotal, 2); ?></th>
          </tr>
          <tr>
            <th colspan="3" class="text-end">
              <label class="form-check-label" for="vase">Lisada vaas (+€7.00)</label>
            </th>
            <th class="text-end">
              <input class="form-check-input" type="checkbox" id="vase" name="vase" <?php echo !empty($_SESSION['cart_vase'])?'checked':''; ?>>
            </th>
          </tr>
        </tfoot>
      </table>
    </div>
    <div class="d-flex gap-2 justify-content-end">
      <button class="btn btn-outline-primary" type="submit">Uuenda</button>
    </div>
  </form>

  <?php $total = $subtotal + (!empty($_SESSION['cart_vase']) ? 7.0 : 0.0); ?>
  <form method="post" action="cart.php" class="text-end">
    <input type="hidden" name="action" value="checkout">
    <div class="mb-2 fw-bold">Kokku: €<?php echo number_format($total, 2); ?></div>
    <button class="btn btn-blue">Esita tellimus</button>
  </form>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
