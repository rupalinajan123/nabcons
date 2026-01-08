<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;

class Phpmailer_lib {

    protected $mail;

    public function __construct() {
        $this->load();
    }

    public function load() {
        require_once APPPATH.'third_party/phpmail/PHPMailer.php';
        require_once APPPATH.'third_party/phpmail/Exception.php';
        require_once APPPATH.'third_party/phpmail/SMTP.php';
        
        $this->mail = new PHPMailer;
    }

    public function get_instance() {
        return $this->mail;
    }
}

