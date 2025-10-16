<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
// Summary statistics
$totalProducts = $conn->query('SELECT COUNT(*) FROM products')->fetch_row()[0];
$totalCustomers = $conn->query('SELECT COUNT(*) FROM customers')->fetch_row()[0];
$totalSales = $conn->query('SELECT COUNT(*) FROM sales')->fetch_row()[0];

// Low stock alerts
$lowStock = $conn->query('SELECT name, stock FROM products WHERE stock < 5 ORDER BY stock ASC LIMIT 5');

// Today's sales summary
$today = date('Y-m-d');
$todaySales = $conn->query("SELECT COUNT(*), COALESCE(SUM(total),0) FROM sales WHERE DATE(sale_date) = '$today'")->fetch_row();

// Recent sales for notifications
$recentSales = $conn->query('SELECT s.id, p.name, c.name as customer, s.quantity, s.total, s.sale_date FROM sales s JOIN products p ON s.product_id=p.id JOIN customers c ON s.customer_id=c.id ORDER BY s.sale_date DESC LIMIT 5');
?>
<h2>Admin Dashboard</h2>
<p style="font-size:1.2em; color:#4a4e69; font-weight:500; margin-bottom: 18px;">
    Welcome<?php if (isset($_SESSION['username'])) echo ', <b>' . htmlspecialchars($_SESSION['username']) . '</b>'; ?> to your commercial management system!
</p>
<div style="margin: 32px 0 0 0; padding: 24px; background: #f8fafc; border-radius: 10px; box-shadow: 0 2px 12px rgba(34,34,59,0.06);">
    <ul style="list-style:none; padding:0; margin:0; font-size:1.15em;">
        <li style="margin-bottom:10px;"><b>Summary statistics:</b> total sales: <b><?php echo $totalSales; ?></b>, products: <b><?php echo $totalProducts; ?></b>, customers: <b><?php echo $totalCustomers; ?></b></li>
        <li style="margin-bottom:10px;"><b>Recent sales chart/graph</b> <span style="color:#9a8c98;">(chart placeholder)</span></li>
        <li style="margin-bottom:10px;"><b>Low stock alerts</b>
            <?php if ($lowStock->num_rows > 0): ?>
                <ul style="margin: 6px 0 0 18px; font-size:0.98em;">
                    <?php while($row = $lowStock->fetch_assoc()): ?>
                        <li><?php echo htmlspecialchars($row['name']); ?>: <span style="color:<?php echo $row['stock'] == 0 ? '#c0392b' : '#e67e22'; ?>; font-weight:600;">Stock <?php echo $row['stock']; ?></span></li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <span style="color:#228B22;">All products in stock</span>
            <?php endif; ?>
        </li>
        <li style="margin-bottom:10px;"><b>Today's sales summary</b>: <?php echo $todaySales[0]; ?> sale(s), $<?php echo number_format($todaySales[1],2); ?></li>
        <li style="margin-bottom:10px;"><b>Quick links</b>:
            <a href="products.php" style="margin-left:10px; color:#4a4e69; text-decoration:underline;">Products</a>
            <a href="customers.php" style="margin-left:10px; color:#4a4e69; text-decoration:underline;">Customers</a>
            <a href="sales.php" style="margin-left:10px; color:#4a4e69; text-decoration:underline;">Sales</a>
            <a href="reports.php" style="margin-left:10px; color:#4a4e69; text-decoration:underline;">Reports</a>
        </li>
        <li style="margin-bottom:0;"><b>System notifications</b>:
            <ul style="margin: 6px 0 0 18px; font-size:0.98em;">
                <?php while($row = $recentSales->fetch_assoc()): ?>
                    <li>Sale #<?php echo $row['id']; ?>: <?php echo htmlspecialchars($row['customer']); ?> bought <?php echo $row['quantity']; ?> x <?php echo htmlspecialchars($row['name']); ?> ($<?php echo number_format($row['total'],2); ?>) on <?php echo date('M d, H:i', strtotime($row['sale_date'])); ?></li>
                <?php endwhile; ?>
                <?php if ($recentSales->num_rows == 0): ?>
                    <li>No recent sales.</li>
                <?php endif; ?>
            </ul>
        </li>
    </ul>
</div> 