<?php
// index.php
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Food Tracker Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        background-color: #fdfaf6; /* soft creme background */
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        color: #3c3c3c;
        padding: 50px 20px;
    }

    h1 {
        font-weight: 700;
        margin-bottom: 0.3rem;
        color: #2d2d2d;
        text-align: center;
    }

    p.text-muted {
        margin-bottom: 3rem;
        color: #6b6b6b;
        font-size: 0.95rem;
        text-align: center;
    }

    .card {
        border: none;
        border-radius: 1.25rem;
        padding: 2rem 1rem;
        text-align: center;
        background-color: #fffaf3; /* soft creme card */
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }

    .card-icon {
        font-size: 2.5rem;
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background-color: #e8e2d8; /* subtle icon background */
        color: #2d2d2d;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, background-color 0.3s;
    }

    .card-icon:hover {
        transform: scale(1.1);
        background-color: #d6cfc3;
    }

    .dashboard-title {
        font-weight: 600;
        font-size: 1.15rem;
        margin-top: 0.5rem;
        margin-bottom: 0.3rem;
        color: #2d2d2d;
    }

    .btn-lightest {
        background-color: #d6cfc3; /* subtle button color */
        color: #2d2d2d;
        border: none;
        font-weight: 600;
        transition: 0.3s;
        border-radius: 0.75rem;
    }

    .btn-lightest:hover {
        background-color: #c5bfae; /* slightly darker on hover */
        color: #1a1a1a;
    }

    @media (max-width: 767px) {
        .card {
            padding: 1.5rem 1rem;
        }
    }
</style>
</head>
<body>

<div class="container text-center">
  <h1>🍎 Food Tracker</h1>
  <p class="text-muted">Track products, batches, stock, and expiry alerts effortlessly</p>

  <div class="row g-4">

    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-icon"><i class="fas fa-cart-plus"></i></div>
        <h4 class="dashboard-title">Add Product</h4>
        <p class="small text-muted">Add a new item to your store</p>
        <a href="add_product.php" class="btn btn-lightest w-100">Go</a>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-icon"><i class="fas fa-layer-group"></i></div>
        <h4 class="dashboard-title">Add Batch</h4>
        <p class="small text-muted">Add stock with expiry dates</p>
        <a href="add_batch.php" class="btn btn-lightest w-100">Go</a>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-icon"><i class="fas fa-clipboard-list"></i></div>
        <h4 class="dashboard-title">Stock List</h4>
        <p class="small text-muted">See available stock by product</p>
        <a href="stock_list.php" class="btn btn-lightest w-100">Go</a>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-icon"><i class="fas fa-bell"></i></div>
        <h4 class="dashboard-title">Expiry Alerts</h4>
        <p class="small text-muted">Check items near expiry</p>
        <a href="expiry_alerts.php" class="btn btn-lightest w-100">Go</a>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
