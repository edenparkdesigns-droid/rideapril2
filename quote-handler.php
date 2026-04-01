<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Check Honeypot: If this field has text, it's a bot.
    if (!empty($_POST['extra_info'])) {
        die("Spam detected.");
    }

    // 2. Sanitize inputs
    $pickup     = filter_var($_POST['pickup'], FILTER_SANITIZE_STRING);
    $dropoff    = filter_var($_POST['dropoff'], FILTER_SANITIZE_STRING);
    $date       = filter_var($_POST['date'], FILTER_SANITIZE_STRING);
    $time       = filter_var($_POST['time'], FILTER_SANITIZE_STRING);
    $passengers = filter_var($_POST['passengers'], FILTER_SANITIZE_STRING);
    $baby_seat  = filter_var($_POST['baby_seat'], FILTER_SANITIZE_STRING);
    $phone      = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);

    // 3. Build Email Body for Owner
    $ownerSubject = "New Quote Request - " . $pickup . " to " . $dropoff;
    $ownerBody = "Taxi Quote Request Details:\n";
    $ownerBody .= "---------------------------\n";
    $ownerBody .= "From: $pickup\n";
    $ownerBody .= "To: $dropoff\n";
    $ownerBody .= "Date: $date\n";
    $ownerBody .= "Time: $time\n";
    $ownerBody .= "Passengers: $passengers\n";
    $ownerBody .= "Baby Seat: $baby_seat\n";
    $ownerBody .= "Phone: $phone\n";
    $ownerBody .= "\n---------------------------\n";
    $ownerBody .= "Sent from SafeRide Maxi Taxi Website\n";

    // 4. Headers for Owner Email
    $ownerHeaders = "From: bookings@saferidemaxicabs.com.au\r\n";
    $ownerHeaders .= "Reply-To: $phone\r\n";
    $ownerHeaders .= "X-Mailer: PHP/" . phpversion();

    // 5. Build HTML Email for Customer
    $customerSubject = "Your SafeRide Booking Request Received!";
    $customerBody = "<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #0d9488 0%, #0a6b6b 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .header h1 { color: white; margin: 0; font-size: 24px; }
        .content { background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px; }
        .details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .details h3 { color: #0d9488; margin-top: 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #6b7280; }
        .value { color: #111827; }
        .cta { text-align: center; margin-top: 30px; }
        .cta a { display: inline-block; background: #0d9488; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #6b7280; }
        .social { margin-top: 20px; }
        .social a { color: #0d9488; text-decoration: none; margin: 0 10px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>🚕 Thank You for Your Booking Request!</h1>
        </div>
        <div class='content'>
            <p>Hi there,</p>
            <p>We've received your booking request and our team is working on it. Here's a summary of your request:</p>
            
            <div class='details'>
                <h3>Booking Details</h3>
                <div class='detail-row'>
                    <span class='label'>Pickup:</span>
                    <span class='value'>$pickup</span>
                </div>
                <div class='detail-row'>
                    <span class='label'>Drop-off:</span>
                    <span class='value'>$dropoff</span>
                </div>
                <div class='detail-row'>
                    <span class='label'>Date:</span>
                    <span class='value'>$date</span>
                </div>
                <div class='detail-row'>
                    <span class='label'>Time:</span>
                    <span class='value'>$time</span>
                </div>
                <div class='detail-row'>
                    <span class='label'>Passengers:</span>
                    <span class='value'>$passengers</span>
                </div>
                <div class='detail-row'>
                    <span class='label'>Baby Seat:</span>
                    <span class='value'>$baby_seat</span>
                </div>
            </div>
            
            <p><strong>What happens next?</strong></p>
            <ul>
                <li>Our team will review your request within 15 minutes</li>
                <li>We'll send you a confirmation with your fixed price</li>
                <li>You'll receive driver details before pickup</li>
            </ul>
            
            <div class='cta'>
                <a href='https://wa.me/61423753520'>Chat on WhatsApp</a>
            </div>
            
            <p style='margin-top: 30px;'>Questions? Reply to this email or call us at <strong>02 9078 6478</strong></p>
            
            <div class='footer'>
                <p><strong>SafeRide Maxi Taxi</strong><br>
                Sydney's Trusted Transport Service<br>
                ABN: 19 238 842 602</p>
                <div class='social'>
                    <a href='https://saferidemaxicabs.com.au'>Website</a> | 
                    <a href='tel:0290786478'>Call Us</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>";

    // 6. Headers for Customer Email (HTML)
    $customerHeaders = "From: SafeRide Maxi Taxi <bookings@saferidemaxicabs.com.au>\r\n";
    $customerHeaders .= "Reply-To: bookings@saferidemaxicabs.com.au\r\n";
    $customerHeaders .= "MIME-Version: 1.0\r\n";
    $customerHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";

    // 7. Send Emails
    $ownerEmailSent = mail("bookings@saferidemaxicabs.com.au", $ownerSubject, $ownerBody, $ownerHeaders);
    
    // Try to send customer confirmation (if phone looks like an email, skip)
    if (strpos($phone, '@') !== false) {
        $customerEmailSent = mail($phone, $customerSubject, $customerBody, $customerHeaders);
    }

    // 8. Redirect with success parameter
    if ($ownerEmailSent) {
        header("Location: /?submission=success&phone=" . urlencode($phone));
        exit();
    } else {
        header("Location: /?submission=error");
        exit();
    }
}
?>
