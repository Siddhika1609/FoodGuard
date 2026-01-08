<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $batch_code = $_POST['batch_code'] ?: null;
    $quantity = intval($_POST['quantity']);
    $purchase_date = $_POST['purchase_date'] ?: null;
    $expiry_date = $_POST['expiry_date'] ?: null;
    $cost = floatval($_POST['cost'] ?? 0);

    $mysqli->begin_transaction();
    $stmt = $mysqli->prepare("INSERT INTO product_batches (product_id, batch_code, quantity, quantity_remaining, purchase_date, expiry_date, cost) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param('isisssd', $product_id, $batch_code, $quantity, $quantity, $purchase_date, $expiry_date, $cost);
    $stmt->execute();
    $batch_id = $mysqli->insert_id;

    $mov = $mysqli->prepare("INSERT INTO stock_movements (batch_id, product_id, change_qty, reason) VALUES (?,?,?,?)");
    $reason = 'initial stock';
    $mov->bind_param('iiis', $batch_id, $product_id, $quantity, $reason);
    $mov->execute();

    $mysqli->commit();
    header('Location: add_batch.php?ok=1');
    exit;
}
$products = $mysqli->query("SELECT id, name FROM products ORDER BY name");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add Batch</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        background-color: #fdfaf6; /* subtle creme background */
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        color: #3c3c3c;
        padding: 40px;
    }

    .form-container {
        max-width: 550px;
        margin: 60px auto;
        padding: 2.5rem 2rem;
        background-color: #fffaf3; /* soft creme card */
        border-radius: 1.25rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .form-container:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }

    h3 {
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #2d2d2d;
        text-align: center;
    }

    .form-control, .form-select {
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        border: 1px solid #e0dcd4;
        transition: 0.3s;
        background-color: #fdfaf6;
    }
    .form-control:focus, .form-select:focus {
        border-color: #c8bfae;
        box-shadow: 0 0 10px rgba(200,191,174,0.2);
        outline: none;
        background-color: #fffaf3;
    }

    .btn-primary {
        border-radius: 0.75rem;
        padding: 0.65rem 1.2rem;
        background-color: #c8bfae; /* soft creme button */
        border: none;
        font-weight: 600;
        color: #2d2d2d;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background-color: #b0a893;
        color: #1a1a1a;
    }

    .alert-success {
        margin-top: 1rem;
        border-radius: 0.75rem;
        background-color: #e6f2e8;
        color: #155724;
        border: none;
    }

    @media (max-width: 767px) {
        body {
            padding: 20px;
        }
        h3 {
            font-size: 1.25rem;
        }
    }
</style>
</head>
<body>

<div class="form-container">
  <h3><i class="fas fa-plus-square me-2"></i>Add Stock Batch</h3>

  <form method="post">
    <div class="mb-3">
      <select name="product_id" class="form-select" required>
        <option value="">Select product</option>
        <?php while($p = $products->fetch_assoc()): ?>
          <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="mb-3">
      <input name="batch_code" class="form-control" placeholder="Batch code (optional)">
    </div>
    <div class="mb-3">
      <input name="quantity" type="number" class="form-control" placeholder="Quantity" required>
    </div>
    <div class="mb-3">
      <input name="purchase_date" type="date" class="form-control">
    </div>
    <div class="mb-3">
      <input name="expiry_date" type="date" class="form-control">
    </div>
    <div class="mb-3">
      <input name="cost" type="number" step="0.01" class="form-control" placeholder="Cost per unit">
    </div>
    <div class="d-grid">
      <button class="btn btn-primary">Add Batch</button>
    </div>
  </form>

  <?php if(isset($_GET['ok'])): ?>
    <div class="alert alert-success text-center">✅ Batch added successfully!</div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
