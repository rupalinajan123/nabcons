<?php
require_once "phpmail/PHPMailerAutoload.php";

$mail = new PHPMailer();
$mail->IsSMTP();

//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
$mail->SMTPDebug = 3;

//Ask for HTML-friendly debug output
$mail->Debugoutput = 'html';

//Set the hostname of the mail server
$mail->Host = "smtp.office365.com";

//Set the SMTP port number - likely to be 25, 465 or 587
$mail->Port = 587;

$mail->SMTPOptions = [
        'ssl'=> [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
        ]
    ];

//Whether to use SMTP authentication
$mail->SMTPAuth = true;

// secure transfer enabled REQUIRED for Gmail
$mail->SMTPSecure = 'tls'; //tls

//Username to use for SMTP authentication
$mail->Username = "donotreply@nabcons.in";

//Password to use for SMTP authentication
$mail->Password = 'Abhishek@2023'; //'Nabard@2020';

//Set who the message is to be sent from
$mail->SetFrom('donotreply@nabcons.in', 'NABCONS');

//Set an alternative reply-to address
#$mail->addReplyTo('xxxxxxxx@xxxx.xx', 'xxxxxxx');

//Set who the message is to be sent to
$mail->addAddress('samadhan.bachhav@esds.co.in', 'Samadhan Bachhav');
//$mail->addAddress('bhagwansahane89@gmail.com', 'Bhagwan Sahane');

//$mail->addCC('bvsahane89@gmail.com', 'Bhagwan Sahane');

//Set the subject line
$mail->Subject = "Thank You for Registration.";

//Read an HTML message body from an external file, convert referenced images to embedded,
//convert HTML into a basic plain-text alternative body
$mail->Body = "Thank You for Registration.";
$mail->IsHTML(true);

//$mail->msgHTML(file_get_contents('contents.html'), dirname(__FILE__));

//Replace the plain text body with one created manually
//$mail->AltBody = 'This is a plain-text message body';

//Attach an image file
//$mail->addAttachment('images/phpmailer_mini.png');

//send the message, check for errors
if (!$mail->send()) {
	echo "Mailer Error: " . $mail->ErrorInfo;
	//return false;
} else {
	echo "Email sent!";
	//return true;
}

?>