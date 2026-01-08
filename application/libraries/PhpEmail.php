<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Phpmailer_lib
{
    protected $mail;

    public function __construct(){
        log_message('Debug', 'Phpmailer_lib class is loaded.');
        $this->load();
    }

    public function load(){
        require_once APPPATH.'third_party/PHPMailer/Exception.php';
        require_once APPPATH.'third_party/PHPMailer/PHPMailer.php';
        require_once APPPATH.'third_party/PHPMailer/SMTP.php';
       
        $this->mail = new PHPMailer;
    }

    public function get_mail_instance() {
        return $this->mail;
    }
}
