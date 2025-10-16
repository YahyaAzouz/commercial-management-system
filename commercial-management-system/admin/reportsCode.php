<?php
require_once '../includes/config.php';
// Export CSV (basic)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="sales_report.csv"');
    $from = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01');
    $to = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Product', 'Customer', 'Qty', 'Total', 'Status']);
    $salesExport = $conn->query("SELECT s.*, p.name as product, c.name as customer FROM sales s JOIN products p ON s.product_id=p.id JOIN customers c ON s.customer_id=c.id WHERE s.sale_date BETWEEN '$from' AND '$to' ORDER BY s.sale_date DESC");
    while($row = $salesExport->fetch_assoc()) {
        fputcsv($out, [
            $row['sale_date'],
            $row['product'],
            $row['customer'],
            $row['quantity'],
            $row['total'],
            isset($row['status']) ? $row['status'] : ''
        ]);
    }
    fclose($out);
    exit();
}
// Date range selectors
$from = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01');
$to = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');

// Sales reports
$dailySales = $conn->query("SELECT DATE(sale_date) as day, SUM(total) as total FROM sales WHERE sale_date BETWEEN '$from' AND '$to' GROUP BY day ORDER BY day DESC LIMIT 7");
$monthlySales = $conn->query("SELECT DATE_FORMAT(sale_date, '%Y-%m') as month, SUM(total) as total FROM sales WHERE sale_date BETWEEN '$from' AND '$to' GROUP BY month ORDER BY month DESC LIMIT 6");
$yearlySales = $conn->query("SELECT YEAR(sale_date) as year, SUM(total) as total FROM sales WHERE sale_date BETWEEN '$from' AND '$to' GROUP BY year ORDER BY year DESC LIMIT 3");

// Top-selling products
$topProducts = $conn->query("SELECT p.name, SUM(s.quantity) as qty FROM sales s JOIN products p ON s.product_id=p.id WHERE s.sale_date BETWEEN '$from' AND '$to' GROUP BY s.product_id ORDER BY qty DESC LIMIT 5");

// Revenue by category
$revenueByCat = $conn->query("SELECT p.category, SUM(s.total) as revenue FROM sales s JOIN products p ON s.product_id=p.id WHERE s.sale_date BETWEEN '$from' AND '$to' GROUP BY p.category ORDER BY revenue DESC");

// Inventory turnover (simple: sales/stock)
$turnover = $conn->query("SELECT p.name, SUM(s.quantity) as sold, p.stock FROM sales s JOIN products p ON s.product_id=p.id WHERE s.sale_date BETWEEN '$from' AND '$to' GROUP BY s.product_id ORDER BY sold DESC LIMIT 5");

// Customer purchase patterns
$customerPatterns = $conn->query("SELECT c.name, COUNT(s.id) as orders, SUM(s.total) as spent FROM sales s JOIN customers c ON s.customer_id=c.id WHERE s.sale_date BETWEEN '$from' AND '$to' GROUP BY s.customer_id ORDER BY spent DESC LIMIT 5");
?>
<h2>Reports</h2>
<form method="get" style="margin-bottom: 18px; display: flex; gap: 12px; align-items: center;">
    <label>From: <input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>" style="padding: 6px 10px; border-radius: 5px; border: 1px solid #ccc;"></label>
    <label>To: <input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>" style="padding: 6px 10px; border-radius: 5px; border: 1px solid #ccc;"></label>
    <button type="submit" style="padding: 8px 18px; border-radius: 5px; background: #4a4e69; color: #fff; border: none; font-weight: 600;">Filter</button>
    <a href="?export=csv&from=<?php echo $from; ?>&to=<?php echo $to; ?>" style="margin-left:16px; color:#228B22; font-weight:600;">Export CSV</a>
</form>
<div style="margin-bottom: 32px;">
    <h3>Sales Reports (Daily)</h3>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>Date</th><th>Total Sales</th></tr></thead>
        <tbody>
        <?php while($row = $dailySales->fetch_assoc()): ?>
            <tr><td><?php echo $row['day']; ?></td><td>$<?php echo number_format($row['total'],2); ?></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <h3>Sales Reports (Monthly)</h3>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>Month</th><th>Total Sales</th></tr></thead>
        <tbody>
        <?php while($row = $monthlySales->fetch_assoc()): ?>
            <tr><td><?php echo $row['month']; ?></td><td>$<?php echo number_format($row['total'],2); ?></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <h3>Sales Reports (Yearly)</h3>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>Year</th><th>Total Sales</th></tr></thead>
        <tbody>
        <?php while($row = $yearlySales->fetch_assoc()): ?>
            <tr><td><?php echo $row['year']; ?></td><td>$<?php echo number_format($row['total'],2); ?></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<div style="margin-bottom: 32px;">
    <h3>Top-Selling Products</h3>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>Product</th><th>Quantity Sold</th></tr></thead>
        <tbody>
        <?php while($row = $topProducts->fetch_assoc()): ?>
            <tr><td><?php echo htmlspecialchars($row['name']); ?></td><td><?php echo $row['qty']; ?></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<div style="margin-bottom: 32px;">
    <h3>Revenue by Category</h3>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>Category</th><th>Revenue</th></tr></thead>
        <tbody>
        <?php while($row = $revenueByCat->fetch_assoc()): ?>
            <tr><td><?php echo htmlspecialchars($row['category']); ?></td><td>$<?php echo number_format($row['revenue'],2); ?></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<div style="margin-bottom: 32px;">
    <h3>Customer Purchase Patterns</h3>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>Customer</th><th>Orders</th><th>Total Spent</th></tr></thead>
        <tbody>
        <?php while($row = $customerPatterns->fetch_assoc()): ?>
            <tr><td><?php echo htmlspecialchars($row['name']); ?></td><td><?php echo $row['orders']; ?></td><td>$<?php echo number_format($row['spent'],2); ?></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<div style="margin-bottom: 32px;">
    <h3>Inventory Turnover</h3>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>Product</th><th>Sold</th><th>Current Stock</th></tr></thead>
        <tbody>
        <?php while($row = $turnover->fetch_assoc()): ?>
            <tr><td><?php echo htmlspecialchars($row['name']); ?></td><td><?php echo $row['sold']; ?></td><td><?php echo $row['stock']; ?></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<div style="margin-bottom: 32px;">
    <h3>Profit Margin Analysis</h3>
    <p style="color:#9a8c98;">(Profit margin analysis placeholder. Add cost data to products for real calculation.)</p>
</div>
<div style="margin-bottom: 32px;">
    <h3>Visual Graphs and Charts</h3>
    <p style="color:#9a8c98;">(Graph/chart placeholder. Integrate Chart.js or similar for real charts.)</p>
</div> 