<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $website = htmlspecialchars(trim($_POST['website']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($email) && !empty($message)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $receiver = "mahmoudzmohmeda89@gmail.com";
            $subject = "Message from $name";
            $body = "Name: $name\nEmail: $email\nPhone: $phone\nWebsite: $website\n\nMessage:\n$message";
            $headers = "From: $name <$email>\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            if (mail($receiver, $subject, $body, $headers)) {
                echo "Your message has been sent successfully.";
            } else {
                echo "Sorry, failed to send your message. Please try again later.";
            }
        } else {
            echo "Enter a valid email address.";
        }
    } else {
        echo "Email and message are required.";
    }
}
?>
