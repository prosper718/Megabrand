<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Billboard Availability Control</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --info: #4895ef;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            color: #333;
            line-height: 1.6;
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 0;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }
        
        .logo {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .logo h1 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo span {
            color: var(--success);
        }
        
        .nav-links {
            list-style: none;
            padding: 0 15px;
        }
        
        .nav-links li {
            margin-bottom: 10px;
        }
        
        .nav-links a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .nav-links i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .welcome h2 {
            font-size: 24px;
            color: var(--dark);
        }
        
        .welcome p {
            color: var(--gray);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .notification {
            position: relative;
            cursor: pointer;
        }
        
        .notification i {
            font-size: 20px;
            color: var(--gray);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            font-size: 10px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        /* Dashboard Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .stat-card {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .total-billboards .icon-wrapper {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }
        
        .available-billboards .icon-wrapper {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }
        
        .booked-billboards .icon-wrapper {
            background: rgba(247, 37, 133, 0.1);
            color: var(--danger);
        }
        
        .stat-info h3 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: var(--gray);
            font-size: 14px;
        }
        
        /* Billboard Table */
        .billboard-table-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .table-header h3 {
            font-size: 20px;
            color: var(--dark);
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background: var(--light);
            padding: 8px 15px;
            border-radius: 8px;
            width: 250px;
        }
        
        .search-box i {
            color: var(--gray);
            margin-right: 10px;
        }
        
        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px 10px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }
        
        th {
            color: var(--gray);
            font-weight: 600;
            font-size: 14px;
        }
        
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        
        .status-available {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }
        
        .status-unavailable {
            background: rgba(247, 37, 133, 0.15);
            color: var(--danger);
        }
        
        .status-pending {
            color: #d17b00;
            font-weight: 600;
        }
        
        .status-verified {
            color: green;
            font-weight: 600;
        }
        
        .receipt-link {
            text-decoration: none;
            color: var(--primary);
            font-weight: bold;
        }
        
        .receipt-link:hover {
            text-decoration: underline;
        }
        
        .action-btn {
            padding: 8px 15px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .btn-available {
            background: var(--success);
            color: white;
        }
        
        .btn-unavailable {
            background: var(--danger);
            color: white;
        }
        
        .btn-edit {
            background: var(--info);
            color: white;
            margin-right: 8px;
        }
        
        .btn-add {
            background: var(--primary);
            color: white;
            margin-right: 8px;
        }
        
        .action-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        /* Add Billboard Form Styles */
        .add-billboard-form {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 25px;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: var(--gray);
            font-size: 14px;
            margin-top: 30px;
            border-top: 1px solid var(--light-gray);
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 15px;
            }
            
            .nav-links {
                display: flex;
                overflow-x: auto;
                padding-bottom: 10px;
            }
            
            .nav-links li {
                margin-bottom: 0;
                margin-right: 10px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .user-info {
                justify-content: center;
            }
            
            .table-header {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-box {
                width: 100%;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
        
        @media (max-width: 576px) {
            .main-content {
                padding: 10px;
            }
            
            .billboard-table-container {
                padding: 15px;
            }
            
            .card {
                padding: 15px;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .icon-wrapper {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .stat-info h3 {
                font-size: 20px;
            }
            
            .nav-links a {
                padding: 10px;
                font-size: 14px;
            }
            
            .logo h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h1><i class="fas fa-billboard"></i> Billboard<span>Admin</span></h1>
            </div>
            
            <ul class="nav-links">
                <li><a href="#" id="dashboardTab" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="#" id="billboardsTab"><i class="fas fa-map-marker-alt"></i> Billboards</a></li>
                <li><a href="#" id="bookingsTab"><i class="fas fa-calendar-alt"></i> Bookings</a></li>
                <li><a href="#" id="clientsTab"><i class="fas fa-users"></i> Clients</a></li>
                <li><a href="#" id="paymentsTab"><i class="fas fa-receipt"></i> Payments</a></li>
                <li><a href="#"><i class="fas fa-chart-bar"></i> Analytics</a></li>
                <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="admin_logout.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="welcome">
                    <h2>Billboard Availability Dashboard</h2>
                    <p>Manage and monitor all your billboard listings</p>
                </div>
                
                <div class="user-info">
                    <div class="notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    
                    <div class="user-profile">
                        <div class="user-avatar">AD</div>
                        <div>
                            <div>Admin User</div>
                            <div style="font-size: 12px; color: var(--gray);">Administrator</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards (Dashboard) -->
            <div class="stats-cards" id="dashboardSection">
                <div class="card total-billboards">
                    <div class="stat-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-billboard"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="total-billboards">13</h3>
                            <p>Total Billboards</p>
                        </div>
                    </div>
                </div>
                <div class="card available-billboards">
                    <div class="stat-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="available-billboards">0</h3>
                            <p>Available Billboards</p>
                        </div>
                    </div>
                </div>
                <div class="card booked-billboards">
                    <div class="stat-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="unavailable-billboards">0</h3>
                            <p>Unavailable Billboards</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Billboard Table (Billboards Tab) -->
            <div class="billboard-table-container" id="billboardsSection" style="display:none;">
                <div class="table-header">
                    <h3>Billboard Listings</h3>
                    <div>
                        <button class="action-btn btn-add" id="addBillboardBtn">
                            <i class="fas fa-plus"></i> Add Billboard
                        </button>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search billboards..." id="searchInput">
                        </div>
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Size</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="billboardTableBody">
                        <!-- Table rows will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Add Billboard Form (Billboards Tab) -->
            <div class="add-billboard-form" id="addBillboardForm" style="display:none;">
                <div class="table-header">
                    <h3>Add New Billboard</h3>
                </div>
                <form id="billboardForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="billboardName">Billboard Name *</label>
                            <input type="text" id="billboardName" name="billboardName" required>
                        </div>
                        <div class="form-group">
                            <label for="billboardSize">Size *</label>
                            <input type="text" id="billboardSize" name="billboardSize" placeholder="e.g., 25FT X 15FT" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="billboardLocation">Location *</label>
                        <textarea id="billboardLocation" name="billboardLocation" rows="3" required></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="billboardPrice">Price (per month)</label>
                            <input type="number" id="billboardPrice" name="billboardPrice" placeholder="e.g., 5000">
                        </div>
                        <div class="form-group">
                            <label for="billboardType">Type</label>
                            <select id="billboardType" name="billboardType">
                                <option value="Digital">Digital</option>
                                <option value="Static">Static</option>
                                <option value="Mobile">Mobile</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="billboardDescription">Description</label>
                        <textarea id="billboardDescription" name="billboardDescription" rows="4" placeholder="Add any additional details about this billboard..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="action-btn btn-unavailable" id="cancelBillboardBtn">Cancel</button>
                        <button type="submit" class="action-btn btn-available">Add Billboard</button>
                    </div>
                </form>
            </div>

            <!-- Booking Management Section (Bookings Tab) -->
            <div class="billboard-table-container" id="bookingsSection" style="display:none;">
                <div class="table-header">
                    <h3>All Bookings</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Billboard</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require_once '../db/config.php';
                        $result = $conn->query('SELECT b.id, u.name AS user_name, bb.location AS billboard_location, b.start_date, b.status, b.notes FROM bookings b JOIN users u ON b.user_id = u.id JOIN billboards bb ON b.billboard_id = bb.id ORDER BY b.created_at DESC');
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['billboard_location']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['start_date']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['notes']) . "</td>";
                                echo '<td>';
                                echo '<a href="../php/view_booking.php?id=' . $row['id'] . '" class="action-btn btn-edit" style="margin-right:6px;">Edit</a>';
                                echo '<a href="../php/delete_booking.php?id=' . $row['id'] . '" class="action-btn btn-unavailable" onclick="return confirm(\'Are you sure you want to delete this booking?\');">Delete</a>';
                                echo '</td>';
                                echo "</tr>";
                            }
                        } else {
                            echo '<tr><td colspan="7">No bookings found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Clients Section (Clients Tab) -->
            <div class="billboard-table-container" id="clientsSection" style="display:none;">
                <div class="table-header">
                    <h3>Registered Users</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require_once '../db/config.php';
                        $result = $conn->query('SELECT id, name, email, phone FROM users ORDER BY id DESC');
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo '<tr><td colspan="4">No users found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Payments Section (Payments Tab) -->
            <div class="billboard-table-container" id="paymentsSection" style="display:none;">
                <div class="table-header">
                    <h3>Uploaded Payment Receipts</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Payer Name</th>
                            <th>Email</th>
                            <th>Receipt</th>
                            <th>Status</th>
                            <th>Upload Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require_once '../db/config.php';
                        $query = mysqli_query($conn, "SELECT * FROM payment ORDER BY upload_date DESC");
                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['payer_name']}</td>
                                    <td>{$row['payer_email']}</td>
                                    <td><a class='receipt-link' href='uploads/receipts/{$row['receipt_file']}' target='_blank'>View</a></td>
                                    <td class='status-".strtolower($row['status'])."'>{$row['status']}</td>
                                    <td>{$row['upload_date']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No payments found yet.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <div class="footer">
                <p>&copy; 2023 BillboardAdmin. All rights reserved. | Version 2.1</p>
            </div>
        </div>
    </div>

    <script>
        // Billboard data - matching the data from billboards.php
        let billboards = [
            { id: 1, name: "Billboard 1", location: "ABUJA – ALONG BALLA MOHAMMED ROAD FTT NNPC GUZAPE", size: "25FT X 15FT", price: 5000, type: "Static", description: "" },
            { id: 2, name: "Billboard 2", location: "ABUJA – ALONG MURTALA MOHAMMED WAY BY MPAPE JUNCTION", size: "32FT X 20FT", price: 7500, type: "Static", description: "" },
            { id: 3, name: "Billboard 3", location: "ABUJA – LADI KWALI BY CONSTANTINE STREET FTT SHERATON HOTEL", size: "25FT X 15FT", price: 5000, type: "Static", description: "" },
            { id: 4, name: "Billboard 4", location: "ABUJA – OLUSEGUN OBASANJO WAY BY BOLINGO HOTEL FTT DEFENCE HEAD", size: "25FT X 15FT", price: 5000, type: "Static", description: "" },
            { id: 5, name: "Billboard 5", location: "ABUJA: ALONG OLADIPODIYA WAY BY DURUMI RECREATION GARDEN FTT PRINCE AND PRINCE JUNCTION", size: "118FT X 16FT", price: 15000, type: "Static", description: "" },
            { id: 6, name: "Billboard 6", location: "ABUJA - TAFAWA BALEWA WAY FTF UTC BY NEW CBN JUNCTION", size: "60FT X 20FT", price: 10000, type: "Static", description: "" },
            { id: 7, name: "Billboard 7", location: "ABUJA - NNAMDI AZIKIWE WAY BY TRAIN LINE FTT BERGER ROUNDABOUT", size: "100FT X 40FT", price: 20000, type: "Static", description: "" },
            { id: 8, name: "Billboard 8", location: "ABUJA - GWAGWALADA-LOKOJA EXP WAY BY UNIABUJA STAFF QUARTERS FTF ABUJA TO LOKOJA", size: "101FT X 33FT", price: 18000, type: "Static", description: "" },
            { id: 9, name: "Billboard 9", location: "ABUJA - MURTALA MOHAMMED WAY FTT DEI DEI AND KUBWA BY DUTSE JUNCTION", size: "190.5FT X 56.2FT", price: 25000, type: "Static", description: "" },
            { id: 10, name: "Billboard 10", location: "ABUJA - ALONG FUNMILAYO RANSON KUTI ROAD OPPOSITE SHAFA FILLING STATION FTT GARKI MARKET", size: "40FT X 17FT", price: 8000, type: "Static", description: "" },
            { id: 11, name: "Billboard 11", location: "ABUJA - ALONG BILLCLTON DRIVE BEFORE CORRECTIONAL CENTER HQ FTF AIRPORT", size: "70FT X 23FT", price: 12000, type: "Static", description: "" },
            { id: 12, name: "Billboard 12", location: "ABUJA - AIRPORT ROAD FTT AIRPORT CLOSE TO CHIKA JUNCTION", size: "100FT X 40FT", price: 20000, type: "Static", description: "" },
            { id: 13, name: "Billboard 13", location: "ABUJA - ALONG MUHAMMAD BUHARI OFF PRINTING AND MINITING FTF OLD CBN", size: "80FT X 30FT", price: 15000, type: "Static", description: "" }
        ];

        // Tab navigation for sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const dashboardTab = document.getElementById('dashboardTab');
            const billboardsTab = document.getElementById('billboardsTab');
            const bookingsTab = document.getElementById('bookingsTab');
            const clientsTab = document.getElementById('clientsTab');
            const paymentsTab = document.getElementById('paymentsTab');
            
            const dashboardSection = document.getElementById('dashboardSection');
            const billboardsSection = document.getElementById('billboardsSection');
            const bookingsSection = document.getElementById('bookingsSection');
            const clientsSection = document.getElementById('clientsSection');
            const paymentsSection = document.getElementById('paymentsSection');
            const addBillboardForm = document.getElementById('addBillboardForm');
            
            const addBillboardBtn = document.getElementById('addBillboardBtn');
            const cancelBillboardBtn = document.getElementById('cancelBillboardBtn');
            const billboardForm = document.getElementById('billboardForm');
            
            const logoutBtn = document.getElementById('logoutBtn');

            function showSection(section) {
                dashboardSection.style.display = 'none';
                billboardsSection.style.display = 'none';
                bookingsSection.style.display = 'none';
                clientsSection.style.display = 'none';
                paymentsSection.style.display = 'none';
                addBillboardForm.style.display = 'none';
                section.style.display = '';
            }

            function showBillboardForm() {
                dashboardSection.style.display = 'none';
                billboardsSection.style.display = 'none';
                bookingsSection.style.display = 'none';
                clientsSection.style.display = 'none';
                paymentsSection.style.display = 'none';
                addBillboardForm.style.display = '';
            }

            dashboardTab.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(dashboardSection);
                setActiveTab(dashboardTab);
            });
            
            billboardsTab.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(billboardsSection);
                setActiveTab(billboardsTab);
            });
            
            bookingsTab.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(bookingsSection);
                setActiveTab(bookingsTab);
            });
            
            clientsTab.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(clientsSection);
                setActiveTab(clientsTab);
            });
            
            paymentsTab.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(paymentsSection);
                setActiveTab(paymentsTab);
            });
            
            addBillboardBtn.addEventListener('click', function(e) {
                e.preventDefault();
                showBillboardForm();
                billboardForm.reset();
            });
            
            cancelBillboardBtn.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(billboardsSection);
            });
            
            billboardForm.addEventListener('submit', function(e) {
                e.preventDefault();
                addNewBillboard();
            });
            
            logoutBtn.addEventListener('click', function(e) {
                // Do not prevent default, allow navigation to logout
            });
            
            function setActiveTab(activeTab) {
                // Remove active class from all tabs
                document.querySelectorAll('.nav-links a').forEach(tab => {
                    tab.classList.remove('active');
                });
                
                // Add active class to clicked tab
                activeTab.classList.add('active');
            }

            // Show dashboard by default
            showSection(dashboardSection);
        });
        
        // Initialize availability data in localStorage if not exists
        function initializeAvailability() {
            if (!localStorage.getItem('billboardAvailability')) {
                const availability = {};
                for (let i = 1; i <= billboards.length; i++) {
                    availability[i] = true; // true means available
                }
                localStorage.setItem('billboardAvailability', JSON.stringify(availability));
            }
            
            // Initialize billboards data in localStorage if not exists
            if (!localStorage.getItem('billboardsData')) {
                localStorage.setItem('billboardsData', JSON.stringify(billboards));
            } else {
                // Load billboards from localStorage
                billboards = JSON.parse(localStorage.getItem('billboardsData'));
            }
        }

        // Load availability status for each billboard
        function loadAvailabilityStatus() {
            const availability = JSON.parse(localStorage.getItem('billboardAvailability'));
            
            // Update stats
            let availableCount = 0;
            let unavailableCount = 0;
            
            for (let i = 1; i <= billboards.length; i++) {
                if (availability[i]) {
                    availableCount++;
                } else {
                    unavailableCount++;
                }
            }
            
            document.getElementById('available-billboards').textContent = availableCount;
            document.getElementById('unavailable-billboards').textContent = unavailableCount;
            document.getElementById('total-billboards').textContent = billboards.length;
            
            // Populate table
            const tableBody = document.getElementById('billboardTableBody');
            tableBody.innerHTML = '';
            
            billboards.forEach(billboard => {
                const isAvailable = availability[billboard.id];
                const statusClass = isAvailable ? 'status-available' : 'status-unavailable';
                const statusText = isAvailable ? 'Available' : 'Unavailable';
                const buttonClass = isAvailable ? 'btn-unavailable' : 'btn-available';
                const buttonText = isAvailable ? 'Set Unavailable' : 'Set Available';
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${billboard.id}</td>
                    <td>${billboard.name}</td>
                    <td>${billboard.location}</td>
                    <td>${billboard.size}</td>
                    <td><span class="status ${statusClass}">${statusText}</span></td>
                    <td>
                        <button class="action-btn ${buttonClass}" data-id="${billboard.id}">${buttonText}</button>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
            
            // Add event listeners to buttons
            document.querySelectorAll('.action-btn').forEach(button => {
                if (button.id !== 'addBillboardBtn') {
                    button.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        toggleAvailability(id);
                    });
                }
            });
        }
        
        // Toggle availability for a billboard
        function toggleAvailability(id) {
            const availability = JSON.parse(localStorage.getItem('billboardAvailability'));
            availability[id] = !availability[id];
            localStorage.setItem('billboardAvailability', JSON.stringify(availability));
            
            loadAvailabilityStatus();
            alert(`Billboard ${id} status updated to: ${availability[id] ? 'Available' : 'Unavailable'}`);
        }
        
        // Add new billboard
        function addNewBillboard() {
            const form = document.getElementById('billboardForm');
            const formData = new FormData(form);
            
            // Get the next available ID
            const nextId = billboards.length > 0 ? Math.max(...billboards.map(b => b.id)) + 1 : 1;
            
            // Create new billboard object
            const newBillboard = {
                id: nextId,
                name: formData.get('billboardName'),
                location: formData.get('billboardLocation'),
                size: formData.get('billboardSize'),
                price: formData.get('billboardPrice') || 0,
                type: formData.get('billboardType'),
                description: formData.get('billboardDescription') || ''
            };
            
            // Add to billboards array
            billboards.push(newBillboard);
            
            // Update localStorage
            localStorage.setItem('billboardsData', JSON.stringify(billboards));
            
            // Update availability
            const availability = JSON.parse(localStorage.getItem('billboardAvailability'));
            availability[nextId] = true; // New billboards are available by default
            localStorage.setItem('billboardAvailability', JSON.stringify(availability));
            
            // Show success message and return to billboards list
            alert('Billboard added successfully!');
            showSection(document.getElementById('billboardsSection'));
            loadAvailabilityStatus();
        }
        
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchText = this.value.toLowerCase();
                const rows = document.querySelectorAll('#billboardTableBody tr');
                
                rows.forEach(row => {
                    const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const location = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    
                    if (name.includes(searchText) || location.includes(searchText)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAvailability();
            loadAvailabilityStatus();
        });
    </script>
</body>
</html>