<?php
require_once '../includes/config.php';
require_once '../includes/role.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Removed role-based access check so all logged-in users can access settings
// User management (basic)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    if ($username && $_POST['password']) {
        $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
        $stmt->bind_param('ss', $username, $password);
        $stmt->execute();
        $stmt->close();
    }
}
if (isset($_POST['delete_user'])) {
    $uid = intval($_POST['delete_user']);
    $conn->query("DELETE FROM users WHERE id=$uid");
}
$users = $conn->query('SELECT * FROM users ORDER BY id ASC');
?>
<h2>Settings</h2>
<div style="margin-bottom: 32px;">
    <h3>User Management</h3>
    <form method="post" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap; margin-bottom:12px;">
        <input type="text" name="username" placeholder="Username" required style="padding:8px 10px; border-radius:5px; border:1px solid #ccc;">
        <input type="password" name="password" placeholder="Password" required style="padding:8px 10px; border-radius:5px; border:1px solid #ccc;">
        <button type="submit" name="add_user" style="padding:8px 18px; border-radius:5px; background:#4a4e69; color:#fff; border:none; font-weight:600;">Add User</button>
    </form>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(34,34,59,0.04); margin-bottom:12px;">
        <thead><tr style="background:#e0e7ef;"><th>ID</th><th>Username</th><th>Action</th></tr></thead>
        <tbody>
        <?php while($user = $users->fetch_assoc()): ?>
            <tr>
                <td style="padding:8px; text-align:center;">#<?php echo $user['id']; ?></td>
                <td style="padding:8px;"><?php echo htmlspecialchars($user['username']); ?></td>
                <td style="padding:8px; text-align:center;">
                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                    <form method="post" style="display:inline;">
                        <button type="submit" name="delete_user" value="<?php echo $user['id']; ?>" style="color:#c0392b; background:none; border:none; font-weight:600; cursor:pointer;">Delete</button>
                    </form>
                    <?php else: ?>
                    <span style="color:#888;">Current User</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<div style="margin-bottom: 32px;"><h3>Role Permissions</h3><p style="color:#9a8c98;">(Role permissions placeholder. Add roles/permissions logic for real use.)</p></div>
<div style="margin-bottom: 32px;"><h3>Store Information</h3><p style="color:#9a8c98;">(Store info settings placeholder.)</p></div>
<div style="margin-bottom: 32px;"><h3>Tax Rates Configuration</h3><p style="color:#9a8c98;">(Tax rates settings placeholder.)</p></div>
<div style="margin-bottom: 32px;"><h3>Currency Settings</h3><p style="color:#9a8c98;">(Currency settings placeholder.)</p></div>
<div style="margin-bottom: 32px;"><h3>Receipt/Invoice Template</h3><p style="color:#9a8c98;">(Receipt/invoice template customization placeholder.)</p></div>
<div style="margin-bottom: 32px;"><h3>Backup/Restore Database</h3><p style="color:#9a8c98;">(Backup/restore options placeholder.)</p></div>
<div style="margin-bottom: 32px;"><h3>System Preferences</h3><p style="color:#9a8c98;">(Language, timezone settings placeholder.)</p></div>
<div style="margin-bottom: 32px;"><h3>Email Notification Settings</h3><p style="color:#9a8c98;">(Email notification settings placeholder.)</p></div>
<div style="margin-bottom: 32px;"><h3>Password Change</h3><p style="color:#9a8c98;">(Password change functionality placeholder.)</p></div> 