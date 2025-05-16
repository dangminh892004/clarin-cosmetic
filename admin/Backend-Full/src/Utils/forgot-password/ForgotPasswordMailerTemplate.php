<?php

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);

// $msgPass = mysqli_query($con, "UPDATE Users SET `Password` = '$newPassword' WHERE `Email` = '{$_POST["email"]}'");

// if ($mail->send()) {
//     echo "<script>location.href = '../htmls/reset-pass.php';</script>";
// } else {
//     echo "<script>alert('Failed sending email.');</script>";
//     return false;
// }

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

    public function getNewPassword()
    {
        return $this->newPassword;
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
        // $mail->Username = 'noreply.safecarz@gmail.com';
        // $mail->Password = 'cfrxeycgcqvopdrp';
        // $mail->SMTPSecure = 'ssl';
        $mail->Username = getenv('SMTP_USERNAME');
        $mail->Password = getenv('SMTP_PASSWORD');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465; // Or 587
        $mail->SMTPDebug = 0; // Set to 0 for production
        $mail->Debugoutput = 'html'; // Set to 'html' for debugging
        $mail->CharSet = 'UTF-8'; // Set character set to UTF-8

        $mail->setFrom('noreply.safecarz@gmail.com'); // Sender's email address
        $mail->addAddress($_POST["email"]); // Recipient's email address
        $mail->isHTML(true); // Set email format to HTML

        $mail->Subject = 'New Password Created'; // Set email subject
        $mail->Body = $this->emailTemplate(); // Set email body
    }

    public function emailTemplate()
    {
        return sprintf(
            "Hello, %s<br/>It seems that you have forgotten your password. Do not worry, because our system has generated a new password for you.
            <br/>Your new password is: <h4>%s</h4>",
            htmlspecialchars($this->email, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($this->newPassword, ENT_QUOTES, 'UTF-8')
        );
    }
}
