<?php
require_once '../includes/config.php';

// --- Handle Add to Cart (session cart) ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (isset($_POST['add_to_cart'])) {
    $pid = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['quantity']));
    if (!isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid] = 0;
    }
    $_SESSION['cart'][$pid] += $qty;
}
if (isset($_POST['remove_from_cart'])) {
    $pid = intval($_POST['remove_from_cart']);
    unset($_SESSION['cart'][$pid]);
}
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
}

// --- Handle Sale Submission ---
if (isset($_POST['submit_sale']) && !empty($_SESSION['cart'])) {
    $customer_id = intval($_POST['customer_id']);
    $status = 'completed';
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $product = $conn->query("SELECT price FROM products WHERE id=$pid")->fetch_assoc();
        $total = $product['price'] * $qty;
        $stmt = $conn->prepare('INSERT INTO sales (product_id, customer_id, quantity, total, sale_date) VALUES (?, ?, ?, ?, NOW())');
        if (!$stmt) {
            die('Prepare failed: ' . $conn->error);
        }
        $stmt->bind_param('iiid', $pid, $customer_id, $qty, $total);
        $stmt->execute();
        $stmt->close();
        // Update stock
        $conn->query("UPDATE products SET stock = stock - $qty WHERE id = $pid");
    }
    $_SESSION['cart'] = [];
    echo '<div style="color:green; font-weight:600; margin-bottom:16px;">Sale recorded successfully!</div>';
}

// --- Fetch products and customers ---
$products = $conn->query('SELECT * FROM products ORDER BY name ASC');
$customers = $conn->query('SELECT * FROM customers ORDER BY name ASC');

// --- Sales history ---
$sales = $conn->query('SELECT s.*, p.name as product, c.name as customer FROM sales s JOIN products p ON s.product_id=p.id JOIN customers c ON s.customer_id=c.id ORDER BY s.sale_date DESC LIMIT 10');
?>
<h2>Sales</h2>
<div style="margin-bottom: 24px;">
    <h3>Point of Sale (POS) / New Sale</h3>
    <form method="post" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap; margin-bottom:12px;">
        <select name="product_id" required style="padding:8px 10px; border-radius:5px; border:1px solid #ccc;">
            <option value="">Select Product</option>
            <?php foreach ($products as $p): ?>
                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?> ($<?php echo number_format($p['price'],2); ?>, Stock: <?php echo $p['stock']; ?>)</option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="quantity" min="1" value="1" style="width:70px; padding:8px 10px; border-radius:5px; border:1px solid #ccc;">
        <button type="submit" name="add_to_cart" style="padding:8px 18px; border-radius:5px; background:#4a4e69; color:#fff; border:none; font-weight:600;">Add to Cart</button>
        <button type="submit" name="clear_cart" style="padding:8px 18px; border-radius:5px; background:#c0392b; color:#fff; border:none; font-weight:600;">Clear Cart</button>
    </form>
    <?php if (!empty($_SESSION['cart'])): ?>
    <form method="post" style="margin-bottom:18px;">
        <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04);">
            <thead><tr style="background:#e0e7ef;"><th>Product</th><th>Qty</th><th>Price</th><th>Total</th><th>Remove</th></tr></thead>
            <tbody>
            <?php $cartTotal = 0; foreach ($_SESSION['cart'] as $pid => $qty):
                $prod = $conn->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
                $lineTotal = $prod['price'] * $qty;
                $cartTotal += $lineTotal;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($prod['name']); ?></td>
                    <td><?php echo $qty; ?></td>
                    <td>$<?php echo number_format($prod['price'],2); ?></td>
                    <td>$<?php echo number_format($lineTotal,2); ?></td>
                    <td><button type="submit" name="remove_from_cart" value="<?php echo $pid; ?>" style="color:#c0392b; background:none; border:none; font-weight:600; cursor:pointer;">Remove</button></td>
                </tr>
            <?php endforeach; ?>
            <tr><td colspan="3" style="text-align:right;"><b>Total:</b></td><td colspan="2"><b>$<?php echo number_format($cartTotal,2); ?></b></td></tr>
            </tbody>
        </table>
        <div style="margin-top:12px; display:flex; gap:12px; align-items:center;">
            <select name="customer_id" required style="padding:8px 10px; border-radius:5px; border:1px solid #ccc;">
                <option value="">Select Customer</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="submit_sale" style="padding:8px 18px; border-radius:5px; background:#228B22; color:#fff; border:none; font-weight:600;">Complete Sale</button>
        </div>
    </form>
    <?php endif; ?>
</div>
<h3>Sales History</h3>
<table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 8px rgba(34,34,59,0.04);">
    <thead>
        <tr style="background:#e0e7ef;">
            <th style="padding:10px;">ID</th>
            <th style="padding:10px;">Product</th>
            <th style="padding:10px;">Customer</th>
            <th style="padding:10px;">Qty</th>
            <th style="padding:10px;">Total</th>
            <th style="padding:10px;">Date</th>
            <th style="padding:10px;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $sales->fetch_assoc()): ?>
        <tr>
            <td style="padding:8px; text-align:center;">#<?php echo $row['id']; ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['product']); ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['customer']); ?></td>
            <td style="padding:8px; text-align:center;"><?php echo $row['quantity']; ?></td>
            <td style="padding:8px;">$<?php echo number_format($row['total'],2); ?></td>
            <td style="padding:8px; text-align:center;"><?php echo date('M d, Y H:i', strtotime($row['sale_date'])); ?></td>
            <td style="padding:8px; text-align:center;"><?php echo ucfirst($row['status'] ?? 'completed'); ?></td>
        </tr>
        <?php endwhile; ?>
        <?php if ($sales->num_rows === 0): ?>
        <tr><td colspan="7" style="text-align:center; color:#888; padding:18px;">No sales found.</td></tr>
        <?php endif; ?>
    </tbody>
</table> 