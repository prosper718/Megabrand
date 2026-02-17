<?php
$name = $_GET['name'] ?? '';
$email = $_GET['email'] ?? '';
$phone = $_GET['phone'] ?? '';
$location = $_GET['location'] ?? '';
$date = $_GET['date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$notes = $_GET['notes'] ?? '';

$admin_phone = "2348038363350"; // new admin WhatsApp number
$dashboard_link = "https://" . $_SERVER['HTTP_HOST'] . "/Megabrand/admin/admin_login.php";
$encoded_link = urlencode($dashboard_link);
$message = "New Booking:%0AName: $name%0AEmail: $email%0APhone: $phone%0ALocation: $location%0AStart Date: $date%0AEnd Date: $end_date%0ANotes: $notes%0AAdmin+Dashboard:+$encoded_link";
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <title>Thank You - Mega Brand</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
                    body {
                        background: linear-gradient(120deg, #0b1d3a 0%, #09294c 100%);
                        font-family: 'Inter', sans-serif;
                        margin: 0;
                        padding: 0;
                        min-height: 100vh;
                        color: #f1f5f9;
                    }
                    .thankyou-container {
                        max-width: 600px;
                        margin: 3rem auto;
                        padding: 2.5rem 2rem;
                        background: rgba(20, 30, 50, 0.98);
                        border-radius: 18px;
                        box-shadow: 0 8px 32px rgba(31,38,135,0.18);
                        text-align: center;
                    }
                    h2 {
                        color: #ffae00;
                        font-size: 2.2rem;
                        font-weight: 800;
                        margin-bottom: 1rem;
                    }
            ul {
                list-style: none;
                padding: 0;
                margin: 1.5rem 0 2rem 0;
                text-align: left;
            }
                    ul li {
                        background: rgba(36, 48, 70, 0.95);
                        margin-bottom: 0.7rem;
                        padding: 0.8rem 1rem;
                        border-radius: 8px;
                        font-size: 1.08rem;
                        box-shadow: 0 2px 8px rgba(31,38,135,0.12);
                        color: #f1f5f9;
                    }
                    strong {
                        color: #ffae00;
                    }
            .whatsapp-btn {
                display: inline-block;
                background: linear-gradient(90deg,#25D366,#128C7E);
                color: white;
                padding: 0.85rem 1.5rem;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 700;
                font-size: 1.08rem;
                box-shadow: 0 4px 16px rgba(37,211,102,0.12);
                transition: background 0.3s, transform 0.2s;
                margin-top: 1.5rem;
            }
            .whatsapp-btn:hover {
                background: linear-gradient(90deg,#128C7E,#25D366);
                transform: scale(1.05);
            }
            @media (max-width: 700px) {
                .thankyou-container {
                    padding: 1.2rem 0.5rem;
                }
                h2 {
                    font-size: 1.5rem;
                }
                ul li {
                    font-size: 1rem;
                }
            }
        </style>
</head>
<body>
    <section class="thankyou-container">
        <h2>Thank You, <?php echo htmlspecialchars($name); ?>!</h2>
        <p>Your booking has been received. Here is the summary:</p>
        <ul>
            <li><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></li>
            <li><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></li>
            <li><strong>Billboard Location:</strong> <?php echo htmlspecialchars($location); ?></li>
            <li><strong>Start Date:</strong> <?php echo htmlspecialchars($date); ?></li>
            <li><strong>End Date:</strong> <?php echo htmlspecialchars($end_date); ?></li>
            <li><strong>Message:</strong> <?php echo htmlspecialchars($notes); ?></li>
        </ul>
        <a href="https://wa.me/<?php echo $admin_phone; ?>?text=<?php echo $message; ?>" class="whatsapp-btn">
            Send Booking Info to Admin on WhatsApp
        </a>
        <br><br>
        <a href="../index.php" class="home-btn" style="display:inline-block;background:#3b82f6;color:white;padding:0.85rem 1.5rem;border-radius:8px;text-decoration:none;font-weight:700;font-size:1.08rem;box-shadow:0 4px 16px rgba(59,130,246,0.12);transition:background 0.3s,transform 0.2s; margin-right: 10px;">Return to Home Page</a>
        <a href="payment.php" class="payment-btn" style="display:inline-block;background:#ffae00;color:#0b1d3a;padding:0.85rem 1.5rem;border-radius:8px;text-decoration:none;font-weight:700;font-size:1.08rem;box-shadow:0 4px 16px rgba(255,174,0,0.12);transition:background 0.3s,transform 0.2s;">Make Payment</a>
    </section>
</body>
</html>
