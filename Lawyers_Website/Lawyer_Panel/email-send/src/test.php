<?php
include 'send_mail.php';

$sent = sendAppointmentEmail("waqasmultan230@gmail.com", "Test Mail", "This is a test email from PHPMailer.");

if ($sent) {
    echo "Mail sent successfully!";
} else {
    echo "Mail failed to send.";
}
?>