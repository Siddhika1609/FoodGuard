<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $sku = $_POST['sku'] ?? null;
    $category_id = intval($_POST['category_id'] ?? 0) ?: null;
    $unit = $_POST['unit'] ?? 'pcs';
    $alert_days = intval($_POST['alert_days'] ?? 7);
    $store_id = intval($_POST['store_id'] ?? 0) ?: null;

    $stmt = $mysqli->prepare("INSERT INTO products (store_id, category_id, name, sku, unit, alert_days) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param('iissii', $store_id, $category_id, $name, $sku, $unit, $alert_days);
    $stmt->execute();
    header('Location: add_product.php?ok=1');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add Product</title>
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
  <h3><i class="fas fa-box me-2"></i>Add Product</h3>

  <form method="post">
    <div class="mb-3">
      <input name="name" required class="form-control" placeholder="Product name">
    </div>
    <div class="mb-3">
      <input name="sku" class="form-control" placeholder="SKU">
    </div>
    <div class="mb-3">
      <input name="unit" class="form-control" placeholder="Unit (kg / pcs)">
    </div>
    <div class="mb-3">
      <input name="alert_days" type="number" class="form-control" placeholder="Alert days (e.g. 7)">
    </div>
    <div class="d-grid">
      <button class="btn btn-primary">Add Product</button>
    </div>
  </form>

  <?php if(isset($_GET['ok'])): ?>
    <div class="alert alert-success text-center">✅ Product added successfully!</div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
