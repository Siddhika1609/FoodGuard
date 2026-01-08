<?php
// put this in a utilities file or at top of sell.php
function reduceStock($mysqli, $product_id, $qty_to_reduce, $reason = 'sale') {
    $mysqli->begin_transaction();
    $remaining = $qty_to_reduce;

    $sel = $mysqli->prepare("SELECT id, quantity_remaining FROM product_batches 
        WHERE product_id = ? AND quantity_remaining > 0 
        AND (expiry_date IS NULL OR expiry_date >= CURDATE())
        ORDER BY expiry_date ASC FOR UPDATE");
    $sel->bind_param('i', $product_id);
    $sel->execute();
    $res = $sel->get_result();

    $upd = $mysqli->prepare("UPDATE product_batches SET quantity_remaining = quantity_remaining - ? WHERE id = ?");
    $ins = $mysqli->prepare("INSERT INTO stock_movements (batch_id, product_id, change_qty, reason) VALUES (?,?,?,?)");

    while (($row = $res->fetch_assoc()) && $remaining > 0) {
        $take = min($row['quantity_remaining'], $remaining);
        $upd->bind_param('ii', $take, $row['id']);
        $upd->execute();

        $neg = -$take;
        $ins->bind_param('iiis', $row['id'], $product_id, $neg, $reason);
        $ins->execute();

        $remaining -= $take;
    }

    if ($remaining > 0) {
        $mysqli->rollback();
        return false; // not enough stock
    } else {
        $mysqli->commit();
        return true;
    }
}
?>
