<?php
session_start();

// IMPORTANT: Replace with your actual Paystack secret key
$paystack_secret_key = 'YOUR_PAYSTACK_SECRET_KEY';

$reference = isset($_GET['reference']) ? $_GET['reference'] : '';

if (empty($reference)) {
    // Redirect or show an error if no reference is provided
    header('Location: ../index.php?error=payment_reference_missing');
    exit();
}

// The URL to verify the transaction
$url = 'https://api.paystack.co/transaction/verify/' . rawurlencode($reference);

// Initialize cURL
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $paystack_secret_key
]);

// Execute the request
$result = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

$status = 'error';
$message = 'An unknown error occurred.';

if ($err) {
    // cURL error occurred
    $message = 'Payment verification failed. Please contact support. Error: ' . $err;
} else {
    $response = json_decode($result, true);
    if (isset($response['status']) && $response['status'] === true && isset($response['data']['status']) && $response['data']['status'] === 'success') {
        // Payment was successful
        $status = 'success';
        $message = 'Your payment was successful!';
        
        // TODO: IMPORTANT!
        // Here you should update your database. 
        // For example, find the booking associated with this transaction and mark it as 'Paid'.
        // $booking_id = $response['data']['metadata']['booking_id']; // If you pass metadata
        // update_booking_status($booking_id, 'Paid');

    } else {
        // Paystack returned an error
        $message = 'Payment verification failed. Reason: ' . ($response['message'] ?? 'Could not verify transaction.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Verification - Mega Brand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #0b1d3a 0%, #09294c 100%);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            max-width: 600px;
            width: 100%;
            padding: 2.5rem 2rem;
            background: rgba(20, 30, 50, 0.98);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(31,38,135,0.18);
            text-align: center;
        }
        h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .success {
            color: #25D366;
        }
        .error {
            color: #dc3545;
        }
        p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
        a.home-btn {
            display: inline-block;
            margin-top: 2rem;
            background: #3b82f6;
            color: white;
            padding: 0.85rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.2s;
        }
        a.home-btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($status === 'success'): ?>
            <h2 class="success">Payment Successful!</h2>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php else: ?>
            <h2 class="error">Payment Failed</h2>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <a href="../index.php" class="home-btn">Return to Home Page</a>
    </div>
</body>
</html>
