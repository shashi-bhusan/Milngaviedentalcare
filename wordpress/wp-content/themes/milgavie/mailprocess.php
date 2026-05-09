<?php

error_log("Debugging started..."); // Log start

$patientname = $_POST['username'] ?? 'No Name';
$submitby = $_POST['emailid'] ?? 'No Email';
$patienttel = $_POST['mobileno'] ?? 'No Phone';
$patientmessage = $_POST['city'] ?? 'No Message';

// Email content
$orderemail = "Enquiry Form\n\n" .
    "Patient Name: $patientname\n" .
    "Email: $submitby\n" .
    "Patient Tel: $patienttel\n" .
    "Your Message: $patientmessage\n";

// Email headers
$toaddress = "info@milngaviedentalcare.com"; // Recipient Email
$subject = "Enquiry From Milngavie Dental Care Website";
$headers = "From: Milngavie Dental Care <$submitby>\r\n";
$headers .= "Reply-To: $submitby\r\n";
$headers .= "Cc: richasdentaldiary@gmail.com\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Attempt to send the email
if (mail($toaddress, $subject, $orderemail, $headers)) {
    error_log("Mail Sent Successfully to: $toaddress");
    echo json_encode(["status" => "success", "message" => "Email sent successfully"]);
} else {
    error_log("Mail Error: Failed to send email.");
    echo json_encode(["status" => "error", "message" => "Email failed to send. Check server mail settings."]);
}

?>