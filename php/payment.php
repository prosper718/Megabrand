<?php
// Start PHP session and include config at the top
session_start();
include __DIR__ . '/../db/config.php';

$error_message = '';
$success_message = '';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if file was uploaded
    if (!isset($_FILES['receipt']) || $_FILES['receipt']['error'] !== UPLOAD_ERR_OK) {
        $error_message = "Please select a file to upload.";
    } else {
        // Sanitize inputs
        $payer_name = mysqli_real_escape_string($conn, $_POST['payer_name']);
        $payer_email = mysqli_real_escape_string($conn, $_POST['payer_email']);
        
        // File upload handling
        $target_dir = "../uploads/receipts/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_name = basename($_FILES["receipt"]["name"]);
        $target_file = $target_dir . $file_name;
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file is an actual image or PDF
        $allowed_types = array("jpg", "jpeg", "png", "gif", "pdf");
        if (!in_array($fileType, $allowed_types)) {
            $error_message = "Sorry, only JPG, JPEG, PNG, GIF & PDF files are allowed.";
            $uploadOk = 0;
        }

        // Check file size (5MB limit)
        if ($_FILES["receipt"]["size"] > 5000000) {
            $error_message = "Sorry, your file is too large. Maximum size is 5MB.";
            $uploadOk = 0;
        }

        // Generate unique filename if file already exists
        if (file_exists($target_file)) {
            $file_name = time() . "_" . $file_name;
            $target_file = $target_dir . $file_name;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            if (empty($error_message)) {
                $error_message = "Sorry, your file was not uploaded.";
            }
        } else {
            if (move_uploaded_file($_FILES["receipt"]["tmp_name"], $target_file)) {
                // Insert into database
                $sql = "INSERT INTO payment (payer_name, payer_email, receipt_file, status) 
                        VALUES ('$payer_name', '$payer_email', '$file_name', 'pending')";
                
                if (mysqli_query($conn, $sql)) {
                    $success_message = "The file ". htmlspecialchars($file_name) . " has been uploaded and payment record created successfully!";
                    // Clear form fields
                    $_POST = array();
                } else {
                    $error_message = "Database error: " . mysqli_error($conn);
                }
            } else {
                $error_message = "Sorry, there was an error uploading your file.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paystack Payment Integration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 1000px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .info-panel {
            flex: 1;
            min-width: 300px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 30px;
        }
        
        .payment-panel {
            flex: 2;
            min-width: 400px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        
        .header {
            background: #0A4AA4;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            opacity: 0.9;
        }
        
        .content {
            padding: 30px;
        }
        
        .payment-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .form-section {
            flex: 1;
            min-width: 300px;
        }
        
        .summary-section {
            flex: 1;
            min-width: 250px;
            background: #f9fafc;
            border-radius: 10px;
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #0A4AA4;
        }
        
        .input-with-icon input {
            padding-left: 45px;
        }
        
        input, select {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus, select:focus {
            border-color: #0A4AA4;
            outline: none;
        }
        
        .card-details {
            display: flex;
            gap: 15px;
        }
        
        .card-details > div {
            flex: 1;
        }
        
        .pay-btn {
            background: #0A4AA4;
            color: white;
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        
        .pay-btn:hover {
            background: #08367c;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        
        .summary-title {
            font-weight: 600;
            color: #333;
        }
        
        .divider {
            height: 1px;
            background: #eee;
            margin: 20px 0;
        }
        
        .total {
            font-size: 18px;
            font-weight: 700;
        }
        
        .secure-note {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        
        .secure-note i {
            color: #0A4AA4;
            margin-right: 5px;
        }
        
        .payment-methods {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }
        
        .payment-method {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            width: 60px;
            text-align: center;
        }
        
        .info-icon {
            font-size: 24px;
            color: #0A4AA4;
            margin-bottom: 15px;
        }
        
        .info-panel h2 {
            margin-bottom: 20px;
            color: #0A4AA4;
        }
        
        .info-point {
            display: flex;
            margin-bottom: 20px;
        }
        
        .info-point i {
            color: #0A4AA4;
            font-size: 20px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .info-content h3 {
            margin-bottom: 5px;
        }
        
        .info-content p {
            color: #666;
            font-size: 15px;
        }

        /* Error and Success Messages */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-error {
            background-color: #fee;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .alert-success {
            background-color: #e8f5e8;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                gap: 15px;
            }
            
            .info-panel, .payment-panel {
                min-width: 100%;
                width: 100%;
            }
            
            .payment-container {
                flex-direction: column;
                gap: 20px;
            }
            
            .card-details {
                flex-direction: column;
                gap: 15px;
            }
            
            .header {
                padding: 20px 15px;
            }
            
            .header h1 {
                font-size: 20px;
            }
            
            .header p {
                font-size: 14px;
            }
            
            .content {
                padding: 20px;
            }
            
            .form-section h2, .summary-section h2 {
                font-size: 18px;
                margin-bottom: 15px;
            }
            
            input, select {
                padding: 12px;
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            .pay-btn {
                padding: 14px;
                font-size: 16px;
            }
            
            .info-panel {
                padding: 20px;
            }
            
            .info-panel h2 {
                font-size: 20px;
            }
            
            .info-point {
                flex-direction: column;
                margin-bottom: 15px;
            }
            
            .info-point i {
                margin-bottom: 8px;
                margin-right: 0;
            }
            
            .summary-section {
                padding: 15px;
            }
            
            .summary-item {
                margin-bottom: 12px;
            }
            
            .total {
                font-size: 16px;
            }
            
            .secure-note {
                font-size: 13px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .header {
                padding: 15px 10px;
            }
            
            .header h1 {
                font-size: 18px;
            }
            
            .content {
                padding: 15px;
            }
            
            .info-panel, .payment-panel {
                padding: 15px;
            }
            
            .form-section h2, .summary-section h2 {
                font-size: 17px;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
            
            .form-group label {
                font-size: 14px;
            }
            
            .summary-item {
                font-size: 14px;
            }
            
            .total {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="info-panel">
            <div class="info-icon">
                <i class="fas fa-university"></i>
            </div>
            <h2>Bank Transfer Payment</h2>
            <div style="margin-bottom: 20px; color: #333;">
                <strong>Account Name:</strong> ASEMAH OYINKRO<br>
                <strong>Bank Name:</strong> Sterling Bank<br>
                <strong>Account Number:</strong> <span style="font-size:1.2em;color:#0A4AA4;">0088786228</span><br>
                <strong>Type:</strong>
            </div>
            <div style="background:#f9fafc;padding:15px;border-radius:8px;color:#555;font-size:15px;">
                Please make your payment to the account above. Then upload your payment receipt below for verification. Your booking will be confirmed after we verify your payment.
            </div>
        </div>
        <div class="payment-panel">
            <div class="header">
                <h1>Upload Payment Receipt</h1>
                <p>Complete your payment by uploading your transfer receipt</p>
            </div>
            <div class="content">
                <!-- Display Error or Success Messages -->
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <div class="payment-container">
                    <form class="form-section" method="POST" enctype="multipart/form-data">
                        <h2>Payment Confirmation</h2>
                        <div class="form-group">
                            <label for="payer_name">Your Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="payer_name" name="payer_name" placeholder="Enter your name" value="<?php echo isset($_POST['payer_name']) ? htmlspecialchars($_POST['payer_name']) : ''; ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="payer_email">Your Email</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="payer_email" name="payer_email" placeholder="Enter your email" value="<?php echo isset($_POST['payer_email']) ? htmlspecialchars($_POST['payer_email']) : ''; ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="receipt">Upload Receipt (jpg, png, pdf)</label>
                            <input type="file" id="receipt" name="receipt" accept="image/*,application/pdf" required>
                        </div>
                        <button class="pay-btn" type="submit">Submit Receipt</button>
                        <div class="secure-note">
                            <i class="fas fa-lock"></i> Your upload is secure and confidential
                        </div>
                    </form>
                    
</body>
</html>