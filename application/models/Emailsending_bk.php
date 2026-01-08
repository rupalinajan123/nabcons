<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class emailsending extends CI_Model
{ 
	public function __construct()
	{
		parent::__construct();
		$this->load->library('email');
	}

	// SMTP email setting here
	public function setting_smtp()
	{
		$permission = TRUE;
		
		if($permission == TRUE)
		{
			$config['protocol']    	= 'smtp';
			$config['smtp_host']    = 'smtp.office365.com';
			$config['smtp_port']    = '587';
			$config['smtp_crypto']  = 'tls';
			$config['smtp_timeout'] = '7';
			$config['smtp_user']    = 'donotreply@nabcons.in';
			$config['smtp_pass']    = 'Abhi@2023';
			$config['charset']    	= 'utf-8';
			$config['newline']    	= "\r\n";
			$config['crlf']    		= "\r\n";
			$config['mailtype'] 	= 'html'; // or html
			$config['validation'] 	= TRUE; // bool whether to validate email or not  
			$this->email->initialize($config);
		}
	}
  
	public function sendmail($info_arr)
	{	
    	/*$this->setting_smtp();
		
 		$this->email->clear(TRUE);
 		$this->email->set_newline("\r\n");
 		$this->email->from($info_arr['from'],$this->config->item('from_email_name'));
 		$this->email->to($info_arr['to']);
 		$this->email->subject($info_arr['subject']);
 		$this->email->set_mailtype("html");
 		$data['base_url'] = base_url();
 		//$data['other_info'] = $other_info;
 		//$this->email->message($this->load->view('email/'.$info_arr['view'], $data, TRUE));
		$this->email->message($info_arr['message']);
		if(!$this->email->send(FALSE))
		{ 
			#$this->email->print_debugger();
			#echo $this->email->print_debugger(array('headers'));  exit;
		}
		else
		{
			return true;
		}*/


		require_once APPPATH . "/third_party/phpmail/PHPMailerAutoload.php";
		
		//$CI = & get_instance();
		
		$mail = new PHPMailer();
		$mail->IsSMTP();
		//Enable SMTP debugging
		// 0 = off (for production use)
		// 1 = client messages
		// 2 = client and server messages
		$mail->SMTPDebug = 0;
	    
		//Ask for HTML-friendly debug output
		$mail->Debugoutput = 'html';
		//$mail->SMTPSecure  = 'ssl';
		//$mail->SMTPSecure = 'tls'; //tls
		$mail->SMTPSecure = 'tls';
		//Set the hostname of the mail server
		
		$mail->Host = 'smtp.office365.com';
	
		//Set the SMTP port number - likely to be 25, 465 or 587
		//$mail->Port = 587;
		//$mail->Port = 25;
		$mail->Port = '587';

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
		 
		
		$mail->Username = 'donotreply@nabcons.in';
		
		$mail->Password = 'Abhi@2023';
		
		$mail->SetFrom($info_arr['from'], $this->config->item('from_email_name'));
		
		$mail->addReplyTo('donotreply@nabcons.in', 'Nabcons');
		
		$mail->addAddress($info_arr['to'], ''); 
		
		$mail->Subject = $info_arr['subject'];
		//Read an HTML message body from an external file, convert referenced images to embedded,
		//convert HTML into a basic plain-text alternative body
		$mail->Body = $info_arr['message'];
		$mail->IsHTML(true);
		// $mail->msgHTML(file_get_contents('contents.html'), dirname(__FILE__));
		// Replace the plain text body with one created manually
		//    $mail->AltBody = 'This is a plain-text message body';
		//Attach an image file
		if ($attachment != '') {
			$mail->addAttachment($attachment);
		}
		//send the message, check for errors

		if (!$mail->send()) {
			#echo "Mailer Error: " . $mail->ErrorInfo; exit;
			#return false;
		} else {
			#echo "Success"; exit;
			return true;
		}



	}

	public function sendmail_attach($info_arr,$other_info,$path)
	{
		/*$this->setting_smtp();
		$this->email->clear(TRUE);
		$this->email->set_newline("\r\n");
		$this->email->from($info_arr['from']," ");
		$this->email->to($info_arr['to']);
		$this->email->subject($info_arr['subject']);
		$this->email->set_mailtype("html");
		$data['base_url']=base_url();
		$this->email->message($this->load->view('email/'.$info_arr['view'],$other_info,true)); 
		$this->email->attach($path);
		if($this->email->send())
		{return true;}     */

		require_once APPPATH . "/third_party/phpmail/PHPMailerAutoload.php";
		
		//$CI = & get_instance();
		
		$mail = new PHPMailer();
		$mail->IsSMTP();
		//Enable SMTP debugging
		// 0 = off (for production use)
		// 1 = client messages
		// 2 = client and server messages
		$mail->SMTPDebug = 0;
	    
		//Ask for HTML-friendly debug output
		$mail->Debugoutput = 'html';
		//$mail->SMTPSecure  = 'ssl';
		//$mail->SMTPSecure = 'tls'; //tls
		$mail->SMTPSecure = 'tls';
		//Set the hostname of the mail server
		
		$mail->Host = 'smtp.office365.com';
	
		//Set the SMTP port number - likely to be 25, 465 or 587
		//$mail->Port = 587;
		//$mail->Port = 25;
		$mail->Port = '587';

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
		 
		
		$mail->Username = 'donotreply@nabcons.in';
		
		$mail->Password = 'Abhi@2023';
		
		$mail->SetFrom($info_arr['from'], $this->config->item('from_email_name'));
		
		$mail->addReplyTo('donotreply@nabcons.in', 'Nabcons');
		
		$mail->addAddress($info_arr['to'], ''); 
		
		$mail->Subject = $info_arr['subject'];
		//Read an HTML message body from an external file, convert referenced images to embedded,
		//convert HTML into a basic plain-text alternative body
		$mail->Body = $this->load->view('email/'.$info_arr['view'],$other_info,true);
		$mail->IsHTML(true);
		// $mail->msgHTML(file_get_contents('contents.html'), dirname(__FILE__));
		// Replace the plain text body with one created manually
		//    $mail->AltBody = 'This is a plain-text message body';
		//Attach an image file
		if ($path != '') {
			$mail->addAttachment($path);
		}
		//send the message, check for errors

		if (!$mail->send()) {
			#echo "Mailer Error: " . $mail->ErrorInfo; exit;
			#return false;
		} else {
			#echo "Success"; exit;
			return true;
		}



	}

}

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\SMTP;
// use PHPMailer\PHPMailer\Exception;

// class emailsending extends CI_Model
// { 
//     public function __construct()
//     {
//         parent::__construct();
//         $this->load->library('email');
//     }

//     // Configure SMTP settings
//     private function setting_smtp()
//     {
//         $mail = new PHPMailer(TRUE);

//         // SMTP Configuration
//         $mail->isSMTP();
//         $mail->Host       = 'smtp.office365.com';
//         $mail->SMTPAuth   = true;
//         $mail->Username   = 'donotreply@nabcons.in';
//         $mail->Password   = 'Abhi@2023';
//         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//         $mail->Port       = 587;

//         return $mail;
//     }

//     public function sendmail($info_arr)
//     {   
//         require_once APPPATH . "/third_party/phpmail/src/PHPMailer.php";
//         require_once APPPATH . "/third_party/phpmail/src/SMTP.php";
//         require_once APPPATH . "/third_party/phpmail/src/Exception.php";
        
//         $mail = $this->setting_smtp();

//         // Email content
//         $mail->setFrom($info_arr['from'], $this->config->item('from_email_name'));
//         $mail->addAddress($info_arr['to']);
//         $mail->Subject = $info_arr['subject'];
//         $mail->msgHTML($info_arr['message']);

//         // Attachments
//         if (!empty($info_arr['attachment'])) {
//             foreach ($info_arr['attachment'] as $attachment) {
//                 $mail->addAttachment($attachment);
//             }
//         }

//         // Sending email
//         if(!$mail->send()) {
//             return false;
//         } else {
//             return true;
//         }
//     }

//     public function sendmail_attach($info_arr, $other_info, $path)
//     {
//         require_once APPPATH . "/third_party/phpmail/src/PHPMailer.php";
//         require_once APPPATH . "/third_party/phpmail/src/SMTP.php";
//         require_once APPPATH . "/third_party/phpmail/src/Exception.php";
        
//         $mail = $this->setting_smtp();

//         // Email content
//         $mail->setFrom($info_arr['from'], $this->config->item('from_email_name'));
//         $mail->addAddress($info_arr['to']);
//         $mail->Subject = $info_arr['subject'];
//         $mail->msgHTML($this->load->view('email/'.$info_arr['view'], $other_info, true));

//         // Attachments
//         if ($path != '') {
//             $mail->addAttachment($path);
//         }

//         // Sending email
//         if(!$mail->send()) {
//             return false;
//         } else {
//             return true;
//         }
//     }
// }


?>