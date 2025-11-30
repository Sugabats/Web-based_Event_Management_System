<?php
// FREE SMS USING GLOBE EMAIL-TO-SMS GATEWAY

$to = "09628859518@txt.globe.com.ph";   // your mobile number
$subject = "SMS Test from Asilo Elondo";
$message = "This is a FREE SMS test using email-to-SMS gateway.";
$headers = "From: asilo.elondo@yourdomain.com\r\n"; // MUST be real hosted email
$headers .= "Reply-To: asilo.elondo@yourdomain.com\r\n";

if (mail($to, $subject, $message, $headers)) {
    echo "SMS SENT! Check your phone.";
} else {
    echo "SMS FAILED!";
}
?>
