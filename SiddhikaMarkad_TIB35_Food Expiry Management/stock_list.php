<?php
require 'config.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Stock List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #fdfaf6; /* subtle creme background */
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        color: #3c3c3c;
        padding: 40px 20px;
    }

    h2 {
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 1rem;
        text-align: center;
    }

    .table thead {
        background-color: #e8e2d8;
    }

    .table th, .table td {
        vertical-align: middle;
        border-color: #ddd5c1;
    }

    .card {
        border-radius: 1rem;
        padding: 1.5rem;
        background-color: #fffaf3;
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>
</head>
<body>

<div class="container">

    <div class="card">
        <h2>📦 Stock Summary</h2>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Available</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $stock = $mysqli->query("
                    SELECT p.id, p.name,
                           COALESCE(SUM(b.quantity_remaining),0) as available
                    FROM products p
                    LEFT JOIN product_batches b
                      ON b.product_id = p.id 
                      AND (b.expiry_date IS NULL OR b.expiry_date >= CURDATE())
                    GROUP BY p.id
                ");
                while($row = $stock->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= $row['available'] ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
