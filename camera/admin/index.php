<?php
session_start();

// Check admin login
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php?redirect=admin/index.php');
    exit;
}

require_once '../config/database.php';

// Get statistics
$database = new Database();
$db = $database->getConnection();

// Total Orders
$stmt = $db->prepare("SELECT COUNT(*) as total FROM orders");
$stmt->execute();
$total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Revenue
$stmt = $db->prepare("SELECT SUM(total_amount) as revenue FROM orders WHERE status = 'completed'");
$stmt->execute();
$revenue = $stmt->fetch(PDO::FETCH_ASSOC)['revenue'] ?? 0;

// Total Customers
$stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
$stmt->execute();
$total_customers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Products
$stmt = $db->prepare("SELECT COUNT(*) as total FROM products");
$stmt->execute();
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Recent Orders
$stmt = $db->prepare("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$stmt->execute();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent Contacts
$stmt = $db->prepare("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - XEDIC Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="page-header">
        <div>
            <h1>Dashboard</h1>
            <p class="text-muted">Chào mừng <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></p>
        </div>
        <div class="page-header-actions">
            <a href="orders.php" class="btn btn-primary">
                <i class="fas fa-shopping-cart"></i> Đơn Hàng
            </a>
        </div>
    </div>
    
    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <div class="card-stat">
            <div class="stat-icon primary">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-label">Tổng Đơn Hàng</div>
            <div class="stat-value"><?php echo number_format($total_orders); ?></div>
        </div>
        
        <div class="card-stat success">
            <div class="stat-icon success">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-label">Doanh Thu</div>
            <div class="stat-value"><?php echo number_format($revenue, 0, ',', '.'); ?> VNĐ</div>
        </div>
        
        <div class="card-stat warning">
            <div class="stat-icon warning">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-label">Khách Hàng</div>
            <div class="stat-value"><?php echo number_format($total_customers); ?></div>
        </div>
        
        <div class="card-stat danger">
            <div class="stat-icon danger">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-label">Sản Phẩm</div>
            <div class="stat-value"><?php echo number_format($total_products); ?></div>
        </div>
    </div>
    
    <!-- Recent Orders -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="table-container">
                <div style="padding: 20px; border-bottom: 2px solid var(--border-color);">
                    <h5 style="margin: 0;">Đơn Hàng Gần Đây</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mã Đơn</th>
                                <th>Khách Hàng</th>
                                <th>Tổng Tiền</th>
                                <th>Trạng Thái</th>
                                <th>Ngày Tạo</th>
                                <th>Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($recent_orders) > 0): ?>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($order['order_code']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                        <td><?php echo number_format($order['total_price'], 0, ',', '.'); ?> VNĐ</td>
                                        <td>
                                            <span class="status <?php echo strtolower($order['status']); ?>">
                                                <?php 
                                                    $status_text = [
                                                        'pending' => 'Chờ xử lý',
                                                        'processing' => 'Đang xử lý',
                                                        'completed' => 'Hoàn thành',
                                                        'cancelled' => 'Hủy'
                                                    ];
                                                    echo $status_text[$order['status']] ?? ucfirst($order['status']);
                                                ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="action-btn view">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Không có đơn hàng nào
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Recent Contacts -->
        <div class="col-lg-4">
            <div class="table-container">
                <div style="padding: 20px; border-bottom: 2px solid var(--border-color);">
                    <h5 style="margin: 0;">Liên Hệ Gần Đây</h5>
                </div>
                <div style="max-height: 400px; overflow-y: auto;">
                    <?php if (count($recent_contacts) > 0): ?>
                        <?php foreach ($recent_contacts as $contact): ?>
                            <div style="padding: 15px; border-bottom: 1px solid var(--border-color);">
                                <p style="margin-bottom: 5px;"><strong><?php echo htmlspecialchars($contact['name']); ?></strong></p>
                                <p style="margin-bottom: 5px; font-size: 12px; color: var(--text-light);">
                                    <?php echo htmlspecialchars($contact['email']); ?>
                                </p>
                                <p style="margin: 0; font-size: 12px; color: var(--text-light);">
                                    <?php echo date('d/m/Y H:i', strtotime($contact['created_at'])); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            Không có liên hệ nào
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
