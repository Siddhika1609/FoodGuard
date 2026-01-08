<?php
require 'config.php';
$warning_days = 7;

$stmt = $mysqli->prepare("
  SELECT b.id, p.name, b.expiry_date, b.quantity_remaining, DATEDIFF(b.expiry_date, CURDATE()) as days_left
  FROM product_batches b JOIN products p ON p.id=b.product_id
  WHERE b.quantity_remaining>0 AND b.expiry_date IS NOT NULL
  AND b.expiry_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
  ORDER BY b.expiry_date ASC
");
$stmt->bind_param('i', $warning_days);
$stmt->execute();
$res = $stmt->get_result();

while ($r = $res->fetch_assoc()) {
    // For now just print. Later: send email / SMS / create alert row.
    echo "{$r['name']} — expires {$r['expiry_date']} (in {$r['days_left']} days), qty: {$r['quantity_remaining']}\n";
}
