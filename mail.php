<?php
header('Content-Type: application/json'); // Set response type to JSON

$response = [
    'code' => true,
    'success' => false,
    'err' => '',
    'field' => ''
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $number = htmlspecialchars(trim($_POST['number']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Basic validation
    if (empty($name)) {
        $response['code'] = false;
        $response['field'] = 'name';
        $response['err'] = 'Name is required.';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['code'] = false;
        $response['field'] = 'email';
        $response['err'] = 'Valid email is required.';
    } elseif (empty($number)) {
        $response['code'] = false;
        $response['field'] = 'number';
        $response['err'] = 'Mobile number is required.';
    } elseif (empty($message)) {
        $response['code'] = false;
        $response['field'] = 'message';
        $response['err'] = 'Message is required.';
    } else {
        // Email details
        $to = "support@innovateitt.com"; // Replace with your email
        $subject = "New Contact Form Submission";
        $headers = "From: " . $email . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Email body
        $body = "You have received a new message from the contact form on your website:\n\n";
        $body .= "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Mobile Number: $number\n";
        $body .= "Message:\n$message\n";

        // Attempt to send email
        if (mail($to, $subject, $body, $headers)) {
            $response['success'] = true;
            $response['message'] = "Your message has been sent successfully.";
        } else {
            $response['code'] = false;
            $response['err'] = "There was an error sending your message.";
        }
    }
}

// Return JSON response
echo json_encode($response);
?>
