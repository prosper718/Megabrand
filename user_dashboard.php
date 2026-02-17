<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

require_once 'db/config.php';
$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare('SELECT name, email, phone FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $phone);
$stmt->fetch();
$stmt->close();

// Fetch bookings
$bookings = [];
$stmt = $conn->prepare('SELECT id, billboard_id, start_date, end_date, created_at 
                        FROM bookings 
                        WHERE user_id = ? 
                        ORDER BY start_date DESC');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();

// Fetch notifications
$notifications = [];
$stmt = $conn->prepare('SELECT message, created_at 
                        FROM notifications 
                        WHERE user_id = ? 
                        ORDER BY created_at DESC LIMIT 5');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}
$stmt->close();

// Fetch payment history from the 'payment' table (not 'payments')
$payments = [];
if ($conn->query("SHOW TABLES LIKE 'payment'")->num_rows) {
    $stmt = $conn->prepare('SELECT id, payer_name, payer_email, receipt_file, status, upload_date 
                            FROM payment 
                            WHERE payer_email = ? 
                            ORDER BY upload_date DESC');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $payments[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Mega Brand</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a237e;
            --primary-light: #534bae;
            --primary-dark: #000051;
            --secondary: #f3f4f6;
            --accent: #ff6d00;
            --text: #333333;
            --text-light: #666666;
            --success: #4caf50;
            --warning: #ff9800;
            --error: #f44336;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: var(--text);
            line-height: 1.6;
        }
        
        .navbar {
            background: linear-gradient(120deg, var(--primary), var(--primary-light));
            color: #fff;
            padding: 0.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.4rem;
        }
        
        .logo i {
            margin-right: 10px;
            font-size: 1.6rem;
        }
        
        .nav-links a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .dashboard-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .welcome-section h2 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .welcome-section p {
            color: var(--text-light);
        }
        
        .btn {
            background: var(--primary);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            box-shadow: var(--card-shadow);
            border: none;
            cursor: pointer;
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .btn:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--hover-shadow);
        }
        
        .btn-accent {
            background: var(--accent);
        }
        
        .btn-accent:hover {
            background: #ff851b;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 24px;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .card-title {
            font-size: 1.2rem;
            color: var(--primary);
            display: flex;
            align-items: center;
        }
        
        .card-title i {
            margin-right: 10px;
            color: var(--primary-light);
        }
        
        .card-actions {
            display: flex;
            gap: 10px;
        }
        
        .icon-btn {
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.3s;
        }
        
        .icon-btn:hover {
            color: var(--primary);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--text);
        }
        
        tr:hover {
            background-color: #f9f9f9;
        }
        
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }
        
        .status-completed {
            background: #e8f5e9;
            color: var(--success);
        }
        
        .status-pending {
            background: #fff8e1;
            color: var(--warning);
        }
        
        .status-cancelled {
            background: #ffebee;
            color: var(--error);
        }
        
        .status-verified {
            background: #e8f5e9;
            color: var(--success);
        }
        
        .receipt-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .receipt-link:hover {
            color: var(--primary-light);
            text-decoration: underline;
        }
        
        .notifications {
            list-style: none;
        }
        
        .notifications li {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: flex-start;
        }
        
        .notifications li:last-child {
            border-bottom: none;
        }
        
        .notification-icon {
            margin-right: 12px;
            color: var(--primary-light);
            font-size: 1.1rem;
        }
        
        .notification-content {
            flex: 1;
        }
        
        .notification-time {
            color: var(--text-light);
            font-size: 0.85rem;
            margin-top: 4px;
        }
        
        .profile-form {
            display: grid;
            gap: 15px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
        }
        
        .form-control {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: border 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 2px rgba(26, 35, 126, 0.1);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 15px;
            background: rgba(26, 35, 126, 0.1);
            color: var(--primary);
        }
        
        .stat-content h3 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            color: var(--primary);
        }
        
        .stat-content p {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 30px 0;
            color: var(--text-light);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }
        
        .empty-state p {
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 0.8rem 1rem;
            }
            
            .nav-links a {
                margin-left: 10px;
                padding: 6px 8px;
                font-size: 0.9rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            table {
                font-size: 0.85rem;
            }
            
            table th, table td {
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <i class="fas fa-billboard"></i>
            <span>Mega Brand</span>
        </div>
        <div class="nav-links">
            <a href="billboard.php"><i class="fas fa-plus"></i> New Booking</a>
            <a href="php/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="welcome-section">
                <h2>Welcome back, <?php echo htmlspecialchars($name); ?>!</h2>
                <p>Here's your booking dashboard and activity summary</p>
            </div>
            <div style="display: flex; gap: 15px; align-items: center;">
                <a href="billboard.php" class="btn btn-accent">
                    <i class="fas fa-plus-circle"></i> Make a New Booking
                </a>
                <a href="php/payment.php" class="btn btn-accent" style="background: #0A4AA4;">
                    <i class="fas fa-credit-card"></i> Make Payment
                </a>
            </div>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo count($bookings); ?></h3>
                    <p>Total Bookings</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo count($notifications); ?></h3>
                    <p>Unread Notifications</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo count($payments); ?></h3>
                    <p>Payment Receipts</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar-alt"></i> My Bookings</h3>
                    <div class="card-actions">
                        <button class="icon-btn"><i class="fas fa-sync-alt"></i></button>
                        <button class="icon-btn"><i class="fas fa-ellipsis-v"></i></button>
                    </div>
                </div>
                
                <?php if (count($bookings) === 0): ?>
                    <div class="empty-state">
                        <i class="far fa-calendar-times"></i>
                        <p>You have no bookings yet</p>
                        <a href="billboard.php" class="btn">Make Your First Booking</a>
                    </div>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Billboard ID</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($b['billboard_id']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($b['start_date'])); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($b['end_date'])); ?></td>
                                    <td>
                                        <a href="php/view_booking.php?id=<?php echo $b['id']; ?>" class="btn btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bell"></i> Notifications</h3>
                    <div class="card-actions">
                        <button class="icon-btn"><i class="fas fa-check-double"></i></button>
                        <button class="icon-btn"><i class="fas fa-ellipsis-v"></i></button>
                    </div>
                </div>
                
                <?php if (count($notifications) === 0): ?>
                    <div class="empty-state">
                        <i class="far fa-bell-slash"></i>
                        <p>No notifications at this time</p>
                    </div>
                <?php else: ?>
                    <ul class="notifications">
                        <?php foreach ($notifications as $n): ?>
                            <li>
                                <i class="fas fa-info-circle notification-icon"></i>
                                <div class="notification-content">
                                    <?php echo htmlspecialchars($n['message']); ?>
                                    <div class="notification-time">
                                        <?php echo date('M j, Y g:i A', strtotime($n['created_at'])); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-circle"></i> Profile Management</h3>
                </div>
                
                <form class="profile-form" method="post" action="php/update_profile.php">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>">
                    </div>
                    
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </form>
            </div>
            
            <!-- Updated Payment History Section -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-receipt"></i> Payment Receipts</h3>
                    <div class="card-actions">
                        <button class="icon-btn" onclick="refreshPayments()"><i class="fas fa-sync-alt"></i></button>
                    </div>
                </div>
                
                <?php if (count($payments) === 0): ?>
                    <div class="empty-state">
                        <i class="far fa-credit-card"></i>
                        <p>No payment receipts found</p>
                        <p style="font-size: 0.9rem; margin-bottom: 15px;">Upload your payment receipts to track your payment status</p>
                        <a href="php/payment.php" class="btn">
                            <i class="fas fa-upload"></i> Upload Receipt
                        </a>
                    </div>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Receipt ID</th>
                                    <th>Name</th>
                                    <th>Receipt File</th>
                                    <th>Status</th>
                                    <th>Upload Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $p): ?>
                                <tr>
                                    <td>#<?php echo htmlspecialchars($p['id']); ?></td>
                                    <td><?php echo htmlspecialchars($p['payer_name']); ?></td>
                                    <td>
                                        <a href="../uploads/receipts/<?php echo htmlspecialchars($p['receipt_file']); ?>" 
                                           class="receipt-link" target="_blank">
                                            <i class="fas fa-file-pdf"></i> View Receipt
                                        </a>
                                    </td>
                                    <td>
                                        <span class="status status-<?php echo strtolower($p['status']); ?>">
                                            <?php echo htmlspecialchars($p['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($p['upload_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top: 15px; text-align: center;">
                        <a href="php/payment.php" class="btn btn-sm">
                            <i class="fas fa-plus"></i> Upload New Receipt
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-headset"></i> Support Center</h3>
                </div>
                
                <div style="text-align: center; padding: 20px 0;">
                    <i class="fas fa-headset" style="font-size: 3rem; color: var(--primary-light); margin-bottom: 15px;"></i>
                    <p style="margin-bottom: 20px;">Our support team is here to help you with any questions or issues</p>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="mailto:support@megabrand.com" class="btn" style="justify-content: center;">
                            <i class="fas fa-envelope"></i> Email Support
                        </a>
                        <a href="tel:+1234567890" class="btn" style="justify-content: center; background: var(--secondary); color: var(--text);">
                            <i class="fas fa-phone"></i> Call Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Simple animations and interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in effect to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s, transform 0.5s';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });
            
            // Refresh buttons
            const refreshButtons = document.querySelectorAll('.icon-btn .fa-sync-alt');
            refreshButtons.forEach(btn => {
                btn.closest('.icon-btn').addEventListener('click', function() {
                    this.classList.add('rotating');
                    setTimeout(() => {
                        this.classList.remove('rotating');
                        location.reload();
                    }, 1000);
                });
            });
        });
        
        function refreshPayments() {
            location.reload();
        }
    </script>
</body>
</html>