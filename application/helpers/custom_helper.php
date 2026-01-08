<?php
	/*
	File_name 			: common_helper.php
	Developer  			: Sruthy S P
	Created on 			: 22-10-2020
	Description 		: to manage frequently used activities.
	Last Modified on 	:
	Last Modified By 	:
	Description 		:
	 */
	if (!defined('BASEPATH')) {
		exit('No direct script access allowed');
	} 
	
	function dateDiffInDays($date1, $date2 = '') {
		$date2 = $date2 != '' ? $date2 : date('Y-m-d');
		$diff = strtotime($date2) - strtotime($date1);
		return abs(round($diff / 86400));
	}
	
	/*below function used to convert date from unix timestamp to date*/
	function format_date($date) {
		return date('d-m-Y H:i:s', $date);
	}
	
	function createFromFormat($date) {
		$date_obj = DateTime::createFromFormat('d-m-Y', $date);
		$date = $date_obj->format('Y-m-d');
		return $date;
	}
	
	function get_years() {
		$year = date('Y');
		for ($i = 2018; $i <= $year; $i++) {
			$year_array[] = $i;
		}
		return $year_array;
	}
		


	function send_mail($sub = '', $html = '', $to_mail, $attachment = ''){
// 		require_once APPPATH . "/third_party/phpmail/PHPMailerAutoload.php";
        $this->load->library('phpmailer_lib');
        $mail = $this->phpmailer_lib->get_instance();
        
		//$mail->IsSMTP();
		//Enable SMTP debugging
		// 0 = off (for production use)
		// 1 = client messages
		// 2 = client and server messages
		$mail->SMTPDebug = 0;
	
		//Ask for HTML-friendly debug output
		$mail->Debugoutput = 'html';
		//$mail->SMTPSecure  = 'ssl';
		$mail->SMTPSecure = 'tls'; //tls
		//Set the hostname of the mail server
		$mail->Host = "mail.spochub.com"; // "https://cp-ht-4.webhostbox.net:2096"; // ref: https://mumbai2.theserverindia.com:2096
	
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
		//$mail->SMTPSecure = 'ssl'; //tls
		//Username to use for SMTP authentication
		//$mail->Username = "info@nathetyres.in";
		$mail->Username = "support@spochub.com";
		//Password to use for SMTP authentication 
		 $mail->Password = 'cdz1D&51';
		//Set who the message is to be sent from		
		$mail->SetFrom('support@spochub.com', 'SPOCHUB');
		//Set an alternative reply-to address
		$mail->addReplyTo('support@spochub.com', 'SPOCHUB');
		//Set who the message is to be sent to
		$mail->addAddress($to_mail, ''); 
		//$mail->addCC('bhagwan.sahane@esds.co.in', 'Bhagwan Sahane');
		//Set the subject line
		$mail->Subject = $sub;
		//Read an HTML message body from an external file, convert referenced images to embedded,
		//convert HTML into a basic plain-text alternative body
		$mail->Body = $html;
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
			//echo "Mailer Error: " . $mail->ErrorInfo;
			return false;
		} else {
			return true;
		}
	}
// function send_mail($sub = '', $html = '', $to_mail, $attachment = ''){
//     // require_once APPPATH . "/third_party/phpmail/PHPMailer.php";
//   require_once APPPATH . "/third_party/phpmail/src/PHPMailer.php";

//     $mail = new PHPMailer(TRUE);

//     // SMTP Configuration
//     $mail->isSMTP();
//     $mail->Host = "mail.spochub.com";
//     $mail->Port = 587;
//     $mail->SMTPSecure = 'tls';
//     $mail->SMTPAuth = true;
//     $mail->Username = "support@spochub.com";
//     $mail->Password = 'cdz1D&51';

//     // Set From, Reply-To, and To addresses
//     $mail->SetFrom('support@spochub.com', 'SPOCHUB');
//     $mail->addReplyTo('support@spochub.com', 'SPOCHUB');
//     $mail->addAddress($to_mail, '');

//     // Email content
//     $mail->Subject = $sub;
//     $mail->Body = $html;
//     $mail->IsHTML(true);

//     // Attachments
//     if ($attachment != '') {
//         $mail->addAttachment($attachment);
//     }

//     // Sending email
//     if (!$mail->send()) {
//         //echo "Mailer Error: " . $mail->ErrorInfo;
//         return false;
//     } else {
//         return true;
//     }
// }

	
	//check if user has access to module. check in sidebar
	function hasPermission($module_id)
	{    
		$has_access = false;
		$CI         = &get_instance();
		$permission  = $CI->session->userdata('nabcons_user_permission');
		if($permission){
			$permission_arr = explode(',',$permission);
			if(in_array($module_id,$permission_arr)){
				$has_access = true;
			}
		}
		/*if($has_access == false){
			if(in_array(1,$permission_arr)){
				redirect(base_url().'webmanager/admin/dashboard');// redirect to dashboard
			}else{
				redirect(base_url().'webmanager/login'); // redirect to login page
			}
		}else{
			return true;
		}*/
		 
		return $has_access;
	}
	function hasemployeepanelaccess()
	{ $CI         = &get_instance();
		$user_id  = $CI->session->userdata('nabcons_id');

		$emp_data =$CI->master_model->getRecords("nabcons_employee_master",array('id'=>$user_id));
        $emp_designation = $emp_data[0]['designation'];
        if($emp_designation == NULL || $emp_designation == null || $emp_designation == '')
        {
            redirect(base_url().'webmanager/admin/dashboard');
        }

	}
	//same as 'hasPermission' function above, added redirection here. check in controller
	function hasModuleAccess($module_id)
	{    
		$has_access = false;
		$permission_arr = array();
		$CI         = &get_instance();
		$permission  = $CI->session->userdata('nabcons_user_permission');
		$user_id  = $CI->session->userdata('nabcons_id');

		/* Check profile first */
		$emp_data =$CI->master_model->getRecords("nabcons_employee_master",array('id'=>$user_id));
        $emp_designation = $emp_data[0]['designation'];
        if($emp_designation == NULL || $emp_designation == null || $emp_designation == '')
        {
            redirect(base_url().'webmanager/admin/dashboard');
        }
		/* Check profile first */

		if($permission && !empty($permission)){
			$permission_arr = explode(',',$permission);
			if(in_array($module_id,$permission_arr)){
				$has_access = true;
			}
		}
		if($has_access == false){
			if(in_array(1,$permission_arr)){
				redirect(base_url().'webmanager/admin/dashboard');// redirect to dashboard
			}else{
				redirect(base_url().'webmanager/login/logout'); // redirect to login page
			}
		}else{
			return true;
		}
		 
		 
	}
	
	function get_user_details(){
		$CI         = &get_instance();
		$user_id  = $CI->session->userdata('nabcons_id');
		$record = $CI->master_model->getRecord('employee_master',array('id'=>$user_id));
		return $record; 
		
	}