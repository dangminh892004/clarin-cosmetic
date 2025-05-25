<?php

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);

class ForgotPasswordMailerTemplate
{
    private $email;
    private $newPassword;

    public function __construct($email)
    {
        $this->email = filter_var($email, FILTER_SANITIZE_EMAIL); // Sanitize email input;
        $this->newPassword = $this->randomPasswordGenerator(); // Generate a random password
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = filter_var($email, FILTER_SANITIZE_EMAIL); // Sanitize email input
    }

    public function getNewPassword()
    {
        return $this->newPassword;
    }

    public function setNewPassword($newPassword)
    {
        $this->newPassword = $newPassword;
    }

    private function randomPasswordGenerator()
    {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 16; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass);
    }

    private function setSMPTConfiguration(PHPMailer $mail)
    {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = ""; // Sender's email address
        $mail->Password = ""; // Sender's email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465; // Or 587
        $mail->SMTPDebug = 0; // Set to 0 for production
        $mail->Debugoutput = 'html'; // Set to 'html' for debugging
        $mail->CharSet = 'UTF-8'; // Set character set to UTF-8

        $mail->setFrom(""); // Sender's email address
        $mail->addAddress($this->email); // Recipient's email address
        $mail->isHTML(true); // Set email format to HTML

        $mail->Subject = 'New Password Created'; // Set email subject
        $mail->Body = $this->emailTemplate(); // Set email body
    }

    private function emailTemplate()
    {
        return sprintf(
            "Hello, %s<br/>You have requested a new password for your account.<br/>Please use the following password to log in:<br/><br/>
            Your new password is: <h4>%s</h4><br/><br/>
            If you did not request this change, please ignore this email.<br/><br/>
            Thank you!<br/><br/>
            This is an automated message, please do not reply to this email.<br/><br/>",
            htmlspecialchars($this->email, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($this->newPassword, ENT_QUOTES, 'UTF-8')
        );
    }

    public function sendEmail()
    {
        global $mail;

        try {
            $this->setSMPTConfiguration($mail);
            return $mail->send(); // Email sent successfully
        } catch (Exception) {
            // Handle the error, log it, or return false
            error_log("Mailer Error: $mail->ErrorInfo");
            return false; // Email sending failed
        }
    }
}
