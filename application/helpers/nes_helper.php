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

 	function is_nes_logged_in() {
		$CI =& get_instance();
		if($CI->session->userdata('nes_login_id')>0){
			return true;
		}else{
			return false;
		}
	}
	 
	
	function getEmpoloyee($emp_id)
	{
		$arr_data = array();
		$CI =& get_instance();
		$CI->db->where('id',$emp_id);
		$arr_data  = $CI->master_model->getRecords('employee');

		if(!empty($arr_data))
		{
			return $arr_data[0];
		} 
		return $arr_data;
	}
function get_icone($file_name)
{


	$icone = "md md-folder";
	if(isset($file_name) && !empty($file_name))
	{	
		$extension = array(); 
		$extension = explode(".",$file_name);
		 
		$ext = $extension ? $extension[1] : '';
		$arr_img = array('jpg','jpeg','gif','png','tiff','JPG','JPEG','PNG','TIFF');
		$arr_xls = array('xlsx','xlsm','xltx','xltm','csv');
		$arr_ppt = array('ppt','pot','pps');
		if($ext == 'pdf' || $ext == "PDF")
		{
			$icone = "fa fa-file-pdf-o";
		}
		else if($ext == 'DOC' || $ext == "doc" || $ext == 'docx' || $ext == "DOCX" || $ext == "docm" || $ext == "dotx" || $ext == "dotm" || $ext == "docb")
		{
			$icone = "fa fa-file";
		}
		else if(in_array($ext,$arr_img))
		{
			$icone = "fa fa-picture-o";
		}
		else if(in_array($ext,$arr_xls))
		{
			$icone = "fa fa-file-excel-o";
		}
		else if(in_array($ext,$arr_ppt))
		{
			$icone = "fa-file-powerpoint-o fa";
		}
		 
	}
	return $icone;
}
	function cut_str($str,$no)
	{
		$newStr = '';
		if(strlen($str) > $no)
		{ 
			$newStr =  substr($str,0,$no).'...'; 
		} 
		else 
		{
			
			$newStr = $str; 
		}	
		return $newStr;
	}

	function access_page() { 
		$CI =& get_instance();
		$nes_type = $CI->session->userdata('nes_type');
		$url_arr = array('', 'consultant_agency', 'consultant_individual',  'vendor_agency', 'vendor_individual');
		if($nes_type){
			$url = ($url_arr[$nes_type])?"nes_empanelment_type/".$url_arr[$nes_type]:"nes_empanelment"; 
		}else{
			$url = "nes_empanelment";
		}
		redirect($url);
	} 
	
	/*function send_mail($sub = '', $html = '', $to_mail, $attachment = ''){
		require_once APPPATH . "/third_party/phpmail/PHPMailerAutoload.php";
		$mail = new PHPMailer();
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
		//$mail->addCC('sruthy.pillai@esds.co.in', 'Sruthy Pillai');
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


	
	}*/
	 
	function checkSum_aadhar_digit($partial) {
		$dihedral = array(
						array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9),
						array(1, 2, 3, 4, 0, 6, 7, 8, 9, 5),
						array(2, 3, 4, 0, 1, 7, 8, 9, 5, 6),
						array(3, 4, 0, 1, 2, 8, 9, 5, 6, 7),
						array(4, 0, 1, 2, 3, 9, 5, 6, 7, 8),
						array(5, 9, 8, 7, 6, 0, 4, 3, 2, 1),
						array(6, 5, 9, 8, 7, 1, 0, 4, 3, 2),
						array(7, 6, 5, 9, 8, 2, 1, 0, 4, 3),
						array(8, 7, 6, 5, 9, 3, 2, 1, 0, 4),
						array(9, 8, 7, 6, 5, 4, 3, 2, 1, 0));
		$permutation = array(
						array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9),
						array(1, 5, 7, 6, 2, 8, 3, 0, 9, 4),
						array(5, 8, 0, 3, 7, 9, 6, 1, 4, 2),
						array(8, 9, 1, 6, 0, 4, 3, 5, 2, 7),
						array(9, 4, 5, 3, 1, 2, 6, 8, 7, 0),
						array(4, 2, 8, 6, 5, 7, 3, 9, 0, 1),
						array(2, 7, 9, 3, 8, 0, 6, 4, 1, 5),
						array(7, 0, 4, 6, 9, 1, 3, 2, 5, 8));
	
		$inverse = array(0, 4, 3, 2, 1, 5, 6, 7, 8, 9);
	
		settype($partial, "string");
		$partial = strrev($partial);
		$digitIndex = 0;
		for ($i = 0; $i < strlen($partial); $i++) {
			$digitIndex = $dihedral[$digitIndex][$permutation[($i + 1) % 8][$partial[$i]]];
		}
		return $inverse[$digitIndex];
	}
 
	 function is_aadhar_valid($num) {
		settype($num, "string");
		$expectedDigit = substr($num, -1);
		$actualDigit = checkSum_aadhar_digit(substr($num, 0, -1));
		return ($expectedDigit == $actualDigit) ? $expectedDigit == $actualDigit : 0;
	}

	function has_form_access($type_id) { 
		$CI =& get_instance();
		$valid = false;
		$login_id = $CI->session->nes_login_id;
		/*if(!$login_id){
			$valid = false;
		}*/
		$record = $CI->master_model->getRecord("nes_register", array('id'=>$login_id,'is_deleted'=>0),array('empanelment_type'));
		if($record && $record['empanelment_type'] == $type_id){
			$valid = true;
		}
		return $valid;
		
	}
	
	function send_registration_mail($id, $type){  
		$CI =& get_instance();
		$record = $CI->master_model->getRecord("nabcons_nes_basic_details", array('id'=>$id,'is_deleted'=>0));
		
		$msg = "Dear ".$record['name'].", <br> 
							 
							Welcome to <b>NABCONS Empanelment System</b>!<br><br>
							Please review the details below. <br><br>							
							<table>
							<tr><td>Name</td><td>".$record['name']."</td></tr><tr><td>Email id</td><td>".$record['email']."</td></tr><tr><td>Contact details</td><td>".$record['phone']."</td></tr><tr><td>Pan card number</td><td>".$record['pan_card_no']."</td></tr></table><br><br>
							  

							Thanks and Regards,<br>
							NABCONS";
					  
				   $res = send_mail('NAPCONS - Empanelment Registration', $msg, $record['email']);
	}
	
	