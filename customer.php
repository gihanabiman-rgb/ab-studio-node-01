<?php
/**
 * AB Studio - Customer Panel
 */

define('AB_STUDIO', true);

require_once 'db-config.php';
require_once 'includes/auth.php';

requireAuth('customer.php');

if (isAdmin()) {
    header('Location: admin.php');
    exit;
}

$pageTitle = 'My Account - AB Studio';
$pageDescription = 'Customer account dashboard for AB Studio.';
$pageStyles = ['customer'];

$currentUser = getCurrentUser();
$orders = [];

try {
    $orders = fetchAll(
        "SELECT order_id, service, price, status, created_at
         FROM orders
         WHERE user_id = ? OR email = ?
         ORDER BY created_at DESC
         LIMIT 20",
        [getCurrentUserId(), $currentUser['email'] ?? '']
    );
} catch (Exception $e) {
    $orders = [];
}

require_once 'includes/header.php';
?>

<section class="customer-panel">
    <div class="customer-wrap">
        <div class="panel-header">
            <h1>My Account</h1>
            <p>Welcome back, <?php echo htmlspecialchars($currentUser['full_name'] ?? ($_SESSION['user_name'] ?? 'Customer'), ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <div class="profile-grid">
            <div class="profile-card">
                <span class="label">Name</span>
                <strong><?php echo htmlspecialchars($currentUser['full_name'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <div class="profile-card">
                <span class="label">Email</span>
                <strong><?php echo htmlspecialchars($currentUser['email'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <div class="profile-card">
                <span class="label">Phone</span>
                <strong><?php echo htmlspecialchars($currentUser['phone'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <div class="profile-card">
                <span class="label">Total Orders</span>
                <strong><?php echo count($orders); ?></strong>
            </div>
        </div>

        <div class="orders-card">
            <h2>My Recent Orders</h2>

            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <p>No orders found yet.</p>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Service</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($order['service'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>LKR <?php echo number_format((float)$order['price'], 2); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower(preg_replace('/[^a-z]/i', '', (string)$order['status'])); ?>">
                                            <?php echo htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime((string)$order['created_at'])), ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
