<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Emailsending extends CI_Model
{ 
    public function __construct()
    {
        parent::__construct();
        $this->load->library('email');
        $this->load->library('phpmailer_lib'); //  custom PHPMailer library
    }
    
     public function sendmail($info_arr) {
        $mail = $this->phpmailer_lib->get_instance(); 

        // Check if $mail is not null
        if ($mail !== null) {
            try {
                // Configure SMTP settings
                $mail->isSMTP();
                $mail->Host = 'smtp.office365.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'donotreply@nabcons.in';
                $mail->Password = 'Abhi@2023';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                // Set email content
                $mail->setFrom($info_arr['from'], $this->config->item('from_email_name'));
                $mail->addReplyTo('donotreply@nabcons.in', 'Nabcons');
                $mail->addAddress($info_arr['to']);
                $mail->Subject = $info_arr['subject'];
                $mail->Body = $info_arr['message'];

                // Send email
                if ($mail->send()) {
                    return true;
                } else {
                    return false;
                }
            } catch (Exception $e) {
                // Handle exceptions
                log_message('error', 'Message could not be sent. Mailer Error: ' . $mail->ErrorInfo);
                return false;
            }
        } else {
            // Handle case where PHPMailer instance is null
            log_message('error', 'PHPMailer instance is null.');
            return false;
        }
    }

    public function sendmail_attach($info_arr, $other_info, $path)
    {
        // Load PHPMailer instance from custom library
        $mail = $this->phpmailer_lib->get_instance();

        // Set SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.office365.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'donotreply@nabcons.in';
        $mail->Password   = 'Abhi@2023';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Set email content
        $mail->setFrom($info_arr['from'], $this->config->item('from_email_name'));
        $mail->addAddress($info_arr['to']);
        $mail->addReplyTo('donotreply@nabcons.in', 'Nabcons');
        $mail->Subject = $info_arr['subject'];
        $mail->msgHTML($this->load->view('email/'.$info_arr['view'], $other_info, true));

        // Attachments
        if ($path != '') {
            $mail->addAttachment($path);
        }

        // Send email
        if(!$mail->send()) {
            return false;
        } else {
            return true;
        }
    }
}
