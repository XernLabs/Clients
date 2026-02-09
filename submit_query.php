<?php
header('Content-Type: application/json');
$response = ['success' => false, 'message' => 'An unknown error occurred.'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect form data
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $phoneNumber = filter_input(INPUT_POST, 'phoneNumber', FILTER_SANITIZE_STRING); // NEW FIELD
    $eventType = filter_input(INPUT_POST, 'eventType', FILTER_SANITIZE_STRING);
    $eventDate = filter_input(INPUT_POST, 'eventDate', FILTER_SANITIZE_STRING);
    $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_STRING);
    $budget = filter_input(INPUT_POST, 'budget', FILTER_SANITIZE_STRING);
    $source = filter_input(INPUT_POST, 'source', FILTER_SANITIZE_STRING);

    // Basic validation (Updated to include phoneNumber)
    if (empty($name) || empty($phoneNumber) || empty($eventType) || empty($eventDate) || empty($location) || empty($budget)) {
        $response['message'] = 'All required fields (Name, Phone Number, Event Type, Date, Location, Budget) must be filled.';
        http_response_code(400); // Bad Request
        echo json_encode($response);
        exit;
    }

    // Email details
    $to = 'query@xernlabs.in';
    $subject = 'NEW LEAD: Event Scheduling Query - ' . $eventType;
    $headers = 'From: noreply@yourwebsite.com' . "\r\n" .
               'Reply-To: noreply@yourwebsite.com' . "\r\n" .
               'Content-Type: text/html; charset=UTF-8' . "\r\n" .
               'X-Mailer: PHP/' . phpversion();

    // Email Body (HTML for good format) - Updated to include Phone Number
    $email_body = "
    <html>
    <head>
        <title>New Event Lead from Website</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background-color: #f9f9f9; }
            h2 { color: #3b82f6; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
            .data-point { margin-bottom: 15px; padding: 10px; background-color: #fff; border-radius: 5px; border-left: 5px solid #10b981; }
            .label { font-weight: bold; display: block; color: #555; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>New Event Scheduling Lead</h2>
            <p>A new query has been submitted via the website scheduling form. Please follow up immediately.</p>

            <div class='data-point'>
                <span class='label'>Source:</span>
                " . htmlspecialchars($source) . " (Via Website Scheduling Form)
            </div>

            <div class='data-point'>
                <span class='label'>Name:</span>
                " . htmlspecialchars($name) . "
            </div>
            
            <div class='data-point'>
                <span class='label'>Phone Number:</span>
                " . htmlspecialchars($phoneNumber) . "
            </div>

            <div class='data-point'>
                <span class='label'>Event Type:</span>
                " . htmlspecialchars($eventType) . "
            </div>

            <div class='data-point'>
                <span class='label'>Date of Event:</span>
                " . htmlspecialchars($eventDate) . "
            </div>

            <div class='data-point'>
                <span class='label'>Location:</span>
                " . htmlspecialchars($location) . "
            </div>

            <div class='data-point'>
                <span class='label'>Estimated Budget:</span>
                " . htmlspecialchars($budget) . "
            </div>

            <p style='margin-top: 20px; font-size: 0.9em; color: #888;'>This lead was generated automatically from your website. Do not reply to this email.</p>
        </div>
    </body>
    </html>";

    // Attempt to send the email
    if (mail($to, $subject, $email_body, $headers)) {
        $response['success'] = true;
        $response['message'] = 'Email sent successfully.';
    } else {
        http_response_code(500); // Internal Server Error
        $response['message'] = 'Email sending failed on the server. Check PHP mail configuration.';
    }
} else {
    http_response_code(405); // Method Not Allowed
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>