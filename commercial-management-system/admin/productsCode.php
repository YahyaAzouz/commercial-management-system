<?php
require_once '../includes/config.php';

// Handle add product form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    if ($name && $category && $price >= 0 && $stock >= 0) {
        $stmt = $conn->prepare('INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssdi', $name, $category, $price, $stock);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = 'SELECT * FROM products';
$params = [];
if ($search !== '') {
    $sql .= ' WHERE name LIKE ? OR category LIKE ?';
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
<h2>Products</h2>
<form method="get" style="margin-bottom: 18px; display: flex; gap: 12px; align-items: center;">
    <input type="text" name="search" placeholder="Search products or category" value="<?php echo htmlspecialchars($search); ?>" style="padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc;">
    <button type="submit" style="padding: 8px 18px; border-radius: 5px; background: #4a4e69; color: #fff; border: none; font-weight: 600;">Search</button>
</form>
<form method="post" style="margin-bottom: 28px; background: #f8fafc; padding: 18px 18px 8px 18px; border-radius: 8px; box-shadow: 0 1px 6px rgba(34,34,59,0.04);">
    <h3 style="margin-top:0;">Add New Product</h3>
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <input type="text" name="name" placeholder="Product Name" required style="flex:2; padding: 8px 10px; border-radius: 5px; border: 1px solid #ccc;">
        <input type="text" name="category" placeholder="Category" required style="flex:1; padding: 8px 10px; border-radius: 5px; border: 1px solid #ccc;">
        <input type="number" name="price" placeholder="Price" min="0" step="0.01" required style="width:100px; padding: 8px 10px; border-radius: 5px; border: 1px solid #ccc;">
        <input type="number" name="stock" placeholder="Stock" min="0" required style="width:80px; padding: 8px 10px; border-radius: 5px; border: 1px solid #ccc;">
        <button type="submit" name="add_product" style="padding: 8px 18px; border-radius: 5px; background: #22223b; color: #fff; border: none; font-weight: 600;">Add</button>
    </div>
</form>
<table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 8px rgba(34,34,59,0.04);">
    <thead>
        <tr style="background:#e0e7ef;">
            <th style="padding:10px;">ID</th>
            <th style="padding:10px;">Name</th>
            <th style="padding:10px;">Category</th>
            <th style="padding:10px;">Price</th>
            <th style="padding:10px;">Stock</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td style="padding:8px; text-align:center;">#<?php echo $row['id']; ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['name']); ?></td>
            <td style="padding:8px;"><?php echo htmlspecialchars($row['category']); ?></td>
            <td style="padding:8px;">$<?php echo number_format($row['price'], 2); ?></td>
            <td style="padding:8px; text-align:center; font-weight:600; color:
                <?php
                    if ($row['stock'] == 0) echo '#c0392b'; // red
                    elseif ($row['stock'] < 5) echo '#e67e22'; // orange
                    else echo '#228B22'; // green
                ?>;">
                <?php echo $row['stock']; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if ($result->num_rows === 0): ?>
        <tr><td colspan="5" style="text-align:center; color:#888; padding:18px;">No products found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php $stmt->close(); ?> 