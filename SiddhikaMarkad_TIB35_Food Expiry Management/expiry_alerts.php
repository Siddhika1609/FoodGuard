<?php
require 'config.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Expiry Alerts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #fdfaf6; /* soft creme background */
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

    .card {
        border-radius: 1rem;
        padding: 2rem;
        background-color: #fffaf3; /* soft creme card */
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table thead {
        background-color: #e8e2d8;
    }

    .table th, .table td {
        vertical-align: middle;
        border-color: #ddd5c1;
    }

    /* Row colors */
    .table-success { background-color: #dff0d8; }
    .table-warning { background-color: #fff4d6; }
    .table-danger { background-color: #f8d7da; }
</style>
</head>
<body>

<div class="container">

    <div class="card">
        <h2>⚠️ Expiry Alerts</h2>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Expiry Date</th>
                        <th>Days Left</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $alerts = $mysqli->query("
                    SELECT b.id, p.name, b.expiry_date,
                           DATEDIFF(b.expiry_date, CURDATE()) AS days_left,
                           b.quantity_remaining, p.alert_days
                    FROM product_batches b
                    JOIN products p ON p.id = b.product_id
                    WHERE b.quantity_remaining > 0
                      AND b.expiry_date IS NOT NULL
                    ORDER BY b.expiry_date ASC
                ");
                while($r = $alerts->fetch_assoc()):
                    $color = "success"; // green
                    if ($r['days_left'] < 0) {
                        $color = "danger"; // red
                    } elseif ($r['days_left'] <= $r['alert_days']) {
                        $color = "warning"; // yellow
                    }
                ?>
                    <tr class="table-<?= $color ?>">
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= $r['expiry_date'] ?></td>
                        <td><?= $r['days_left'] ?></td>
                        <td><?= $r['quantity_remaining'] ?></td>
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
