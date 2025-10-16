<?php
require_once '../includes/config.php';
// Add notes column if not exists (one-time check)
$conn->query("ALTER TABLE customers ADD COLUMN notes TEXT NULL") or true;

// Handle add customer form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_customer'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $notes = trim($_POST['notes']);
    if ($name && $email) {
        $stmt = $conn->prepare('INSERT INTO customers (name, email, notes) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $email, $notes);
        $stmt->execute();
        $stmt->close();
    }
}
// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = 'SELECT * FROM customers';
$params = [];
if ($search !== '') {
    $sql .= ' WHERE name LIKE ? OR email LIKE ?';
    $like = "%$search%";
    $params = [$like, $like];
}
$sql .= ' ORDER BY id DESC';
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param('ss', ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>Customers</h2>
<form method="get" style="margin-bottom: 18px; display: flex; gap: 12px; align-items: center;">
    <input type="text" name="search" placeholder="Search customers or email" value="<?php echo htmlspecialchars($search); ?>" style="padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc;">
    <button type="submit" style="padding: 8px 18px; border-radius: 5px; background: #4a4e69; color: #fff; border: none; font-weight: 600;">Search</button>
</form>
<form method="post" style="margin-bottom: 28px; background: #f8fafc; padding: 18px 18px 8px 18px; border-radius: 8px; box-shadow: 0 1px 6px rgba(34,34,59,0.04);">
    <h3 style="margin-top:0;">Add New Customer</h3>
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <input type="text" name="name" placeholder="Customer Name" required style="flex:2; padding: 8px 10px; border-radius: 5px; border: 1px solid #ccc;">
        <input type="email" name="email" placeholder="Email" required style="flex:2; padding: 8px 10px; border-radius: 5px; border: 1px solid #ccc;">
        <input type="text" name="notes" placeholder="Notes/Remarks" style="flex:2; padding: 8px 10px; border-radius: 5px; border: 1px solid #ccc;">
        <button type="submit" name="add_customer" style="padding: 8px 18px; border-radius: 5px; background: #22223b; color: #fff; border: none; font-weight: 600;">Add</button>
    </div>
</form>
<table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 8px rgba(34,34,59,0.04);">
    <thead>
        <tr style="background:#e0e7ef;">
            <th style="padding:10px;">ID</th>
            <th style="padding:10px;">Name</th>
            <th style="padding:10px;">Email</th>
            <th style="padding:10px;">Notes</th>
            <th style="padding:10px;">Created At</th>
            <th style="padding:10px;">Total Purchases</th>
            <th style="padding:10px;">Avg. Purchase</th>
            <th style="padding:10px;">Contact</th>
            <th style="padding:10px;">Details</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <?php
            // Analytics
            $cid = $row['id'];
            $purchases = $conn->query("SELECT COUNT(*), COALESCE(SUM(total),0), COALESCE(AVG(total),0) FROM sales WHERE customer_id=$cid")->fetch_row();
        ?>
        <tr>
            <td style="padding:8px; text-align:center;">#<?php echo $row['id']; ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['name']); ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['email']); ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['notes']); ?></td>
            <td style="padding:8px; text-align:center;"><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td style="padding:8px; text-align:center;"><b><?php echo $purchases[0]; ?></b></td>
            <td style="padding:8px; text-align:center;">$<?php echo number_format($purchases[2],2); ?></td>
            <td style="padding:8px; text-align:center;"><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" style="color:#4a4e69; text-decoration:underline;">Email</a></td>
            <td style="padding:8px; text-align:center;"><a href="?details=<?php echo $row['id']; ?>" style="color:#4a4e69; text-decoration:underline;">View</a></td>
        </tr>
        <?php endwhile; ?>
        <?php if ($result->num_rows === 0): ?>
        <tr><td colspan="9" style="text-align:center; color:#888; padding:18px;">No customers found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php
// Customer details view
if (isset($_GET['details'])) {
    $cid = intval($_GET['details']);
    $cust = $conn->query("SELECT * FROM customers WHERE id=$cid")->fetch_assoc();
    $history = $conn->query("SELECT s.*, p.name as product FROM sales s JOIN products p ON s.product_id=p.id WHERE s.customer_id=$cid ORDER BY s.sale_date DESC");
    echo '<div style="margin-top:32px; background:#fff; border-radius:10px; box-shadow:0 2px 8px rgba(34,34,59,0.06); padding:24px;">';
    echo '<h3>Customer Details: '.htmlspecialchars($cust['name']).'</h3>';
    echo '<p><b>Email:</b> '.htmlspecialchars($cust['email']).'<br>';
    echo '<b>Notes:</b> '.htmlspecialchars($cust['notes']).'<br>';
    echo '<b>Created At:</b> '.htmlspecialchars($cust['created_at']).'</p>';
    echo '<h4>Purchase History</h4>';
    if ($history->num_rows > 0) {
        echo '<ul style="padding-left:18px;">';
        while($sale = $history->fetch_assoc()) {
            echo '<li>'.$sale['quantity'].' x '.htmlspecialchars($sale['product']).' ($'.number_format($sale['total'],2).') on '.date('M d, Y H:i', strtotime($sale['sale_date'])).'</li>';
        }
        echo '</ul>';
    } else {
        echo '<p style="color:#888;">No purchases found.</p>';
    }
    echo '</div>';
}
$stmt->close();
?> 