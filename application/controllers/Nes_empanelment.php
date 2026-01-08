<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Nes_empanelment extends CI_Controller {
	 
	function __construct() {

        parent::__construct(); 
 		//$this->lang->load('nes','english');
		$this->load->helper('nes_helper'); 
	 }
	
	//Login
	public function index($id='')
	{
	    if(!empty($id))
	    {
	        $u_id=$id;
	        $result_e = $this->master_model->getRecord('nes_register',array('id'=>$u_id,'is_active' => 1,'is_deleted' => 0));
	        if($result_e)
	        {
	            if($result_e['is_email_verified']==0)
	            {
	                $update = $this->master_model->updateRecord('nes_register',array('is_email_verified'=>1),array('id' => $u_id));
	                $this->session->set_flashdata('login_success','Email verification successfully completed.');
	                redirect('nes_empanelment');
	            }
	            else
	            {  
	                redirect('nes_empanelment'); 
	            }
	        }
	        else
	        {  
	            redirect('nes_empanelment'); 
	        }
	    }
	    
		/*if(is_nes_logged_in()){
			redirect('nes_empanelment/dashboard');
		}*/
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');
		$valid = true; 
		
		if($this->form_validation->run()!==false){ 
			//google re captcha validation
			$recaptchaResponse = trim($this->input->post('g-recaptcha-response')); 
			$userIp=$this->input->ip_address();  
			$secret = '6LenS0IpAAAAAM5weXKm2O3iMmfCJ9uNar-rQI3E';
// 			$secret = $this->config->item('google_secret');

			$url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$recaptchaResponse."&remoteip=".$userIp;
			$ch = curl_init(); 
			curl_setopt($ch, CURLOPT_URL, $url); 
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

			$output = curl_exec($ch); 
			curl_close($ch);

			$status= json_decode($output, true);
			//$status['success']=true;
			if (!$status['success']) { 
				$valid = false; 
				$this->session->set_flashdata('login_error', 'Google Recaptcha not Verified.');
			} 
			
		 	if($valid){
				$email = $this->input->post('email');
				$password = $this->input->post('password');
				
				//$password = md5($this->input->post('password'));
				//$password = $this->encrypt->encode($password);
				$filter_array = array('email' => $email,
										//'password' => $password,
										'is_active' => 1,
										'is_deleted' => 0
									); 
							
				$filter_result = $this->master_model->getRecord('nes_register',$filter_array);
				// echo $this->db->last_query(); 
				// print_r($filter_result);exit;
    				if($filter_result){
    				    $stored_password_hash = $filter_result['password'];
    				    if(password_verify($password, $stored_password_hash)) {
    				    
    				    if($filter_result['is_email_verified']==1)
				        { //print_r($filter_result );exit;
				            $result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $filter_result['id']));
                            if(is_array($result) && count($result)>0)
                            {
                                
                                $vertical_status = $result['vertical_status'];
                                if($vertical_status!='Pending')
                                {
                                    $this->session->set_flashdata('login_error','Your Application Request is Already '.$vertical_status.'.');
                                }
                                else
                                {
                                    $this->session->set_userdata('nes_login_id',$filter_result['id']);
            					    $this->session->set_userdata('nes_email',$filter_result['email']);
            					    $this->session->set_userdata('nes_type',$filter_result['empanelment_type']);
            					    redirect('nes_empanelment_type');   
                                }
                            }
                            else
                            {
                                $this->session->set_userdata('nes_login_id',$filter_result['id']);
        					    $this->session->set_userdata('nes_email',$filter_result['email']);
        					    $this->session->set_userdata('nes_type',$filter_result['empanelment_type']);
        					    redirect('nes_empanelment_type');
                            }
				        }
        				else
        				{
        				    $link = '<a href="javascript:void(0)" onclick="resend_email('.$filter_result['id'].')">If verification email not received, to resend click here</a>';
        				    $this->session->set_flashdata('login_error','Email verification not completed. Please verify your email address. '.$link);
        				}
    				}else{
    					$this->session->set_flashdata('login_error','Invalid password');
    					//redirect('nes_empanelment');
    				}	
    					
    				}else{
    					$this->session->set_flashdata('login_error','Invalid email');
    					//redirect('nes_empanelment');
    				}
			}
		}
		
		
		$data['middle_content'] = 'empanelment/index';
		$this->load->view('front/common_view',$data);	
	}
	
	// accept_declaration
	public function accept_declaration()
	{ 
		$this->form_validation->set_rules('accept', 'Accept', 'callback_agree_terms');
		if($this->form_validation->run()){ 
			$this->session->set_userdata('nes_declaration',true);
			redirect('nes_empanelment/register');
		}
		$data['middle_content'] = 'empanelment/accept_declaration';
		$this->load->view('front/common_view',$data);
	}
	
	public function resend_verification_email($id='')
	{
	    $id = $this->input->post('id');
	    if($id=='')
	    {
	        $this->session->set_flashdata('login_error','Something went wrong.');
	        echo 0;
	    }
	    else
	    {
	        $result_e = $this->master_model->getRecord('nes_register',array('id'=>$id,'is_active' => 1,'is_deleted' => 0));
	        if($result_e)
	        {
	        //send email verification
				$link = base_url() . "nes_empanelment/index/".$id;
			    $msg = "Dear ".$result_e['name'].", <br> 
							 
							To verify your email, just click this link:<br><br>

							<b><a href='".$link."'>Verify Email Address</a></b><br><br>
							This is part of the procedure to create a new account on the system. If you did not request to create a new account then 
							please ignore this email.<br><br>


							Thank you,<br>
							NABCONS";
				   
				   $info_arr = array('from'=>$this->config->item('from_email'),
	          				'to'=>$result_e['email'],
	          				'subject'=> 'NABCONS - Email Verification',
	          				'message'=>$msg); 
	          			$this->emailsending->sendmail($info_arr);
	          			
	          			$this->session->set_flashdata('login_success','Verification email sent successfully. Please check your email address.');
	          			echo 1;
				//send email verification end
	        }
	        else
	        {
	            $this->session->set_flashdata('login_error','Something went wrong.');
	            echo 0;
	        }
	    }
	}
	
	// Registration
	public function register()
	{  
	    ini_set("allow_url_fopen", 1);
		/*if(is_nes_logged_in()){
			redirect('nes_empanelment/dashboard');
		}*/
		
// 		if(!$this->session->userdata('nes_declaration')){
// 			redirect('nes_empanelment/accept_declaration'); 
// 		}
		 // Check Validation
		$this->form_validation->set_rules('name', 'Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|callback_email_exists'); 
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[20]|callback_is_password_strong|trim');
        $this->form_validation->set_rules('cpassword', 'Confirm password', 'required|matches[password]|trim');
		$this->form_validation->set_rules('phone', 'Phone', 'required|callback_phone_required|trim');
		$this->form_validation->set_rules('ep_for', 'Empanelment for', 'required|trim'); 
		$this->form_validation->set_rules('accept', 'Accept', 'callback_agree_terms');
        
		$valid = true; 
		
		if($this->form_validation->run()){ 
// 			google re captcha validation
			$recaptchaResponse = trim($this->input->post('g-recaptcha-response')); 
        	$userIp=$this->input->ip_address();     
        	$secret = $this->config->item('google_secret');
        	$url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$recaptchaResponse."&remoteip=".$userIp;
			$ch = curl_init(); 
	          	 curl_setopt($ch, CURLOPT_URL, $url); 
	          	 curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 

				 curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
				 curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	        $output = curl_exec($ch); 
	          	 curl_close($ch);      

	           $status= json_decode($output, true);
			   //$status['success']=true;
			if (!$status['success']) { 
				$valid = false; 
				$this->session->set_flashdata('reg_error', 'Google Recaptcha not Verified.');
			} 
			 //$valid = TRUE;
			 
			if($valid){
				$name = $this->input->post('name');
				$email = $this->input->post('email');
				//$password = md5($this->input->post('password'));	
				$password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
				$ep_for = $this->input->post('ep_for');
				$phone = $this->input->post('phone');
				if(substr($phone,0,3) != "+91"){
					$phone = "+91 ".$phone;
				} 
				//$password = $this->encrypt->encode($password);
				$insert_array = array('name' => $name,
										'email' => $email,
										'password' => $password,
										'phone' => $phone,
										'empanelment_type' => $ep_for,
										'is_active' => 1,
										'is_deleted' => 0,
										'added_date' => date('Y-m-d H:i:s')
									); 
							
				$insert_id = $this->master_model->insertRecord('nes_register',$insert_array,true);
				
                $u_id=$insert_id;
				
				//send email verification
				$link = base_url() . "nes_empanelment/index/".$u_id;
			    $msg = "Dear ".$name.", <br> 
							 
							To verify your email, just click this link:<br><br>

							<b><a href='".$link."'>Verify Email Address</a></b><br><br>
							This is part of the procedure to create a new account on the system. If you did not request to create a new account then 
							please ignore this email.<br><br>


							Thank you,<br>
							NABCONS";
					  
				   //$res = send_mail('NABCONS - Reset Password', $msg, $email);
				   
				   $info_arr = array('from'=>$this->config->item('from_email'),
	          				'to'=>$email,
	          				'subject'=> 'NABCONS - Email Verification',
	          				'message'=>$msg); 
	          			$this->emailsending->sendmail($info_arr);
			
				//send email verification end
				
				if($insert_id){
					$this->session->set_flashdata('login_success','Registration successfully completed. Email verification link sent on your email, please verify your email address before login.');
					redirect('nes_empanelment'); 
				}else{
					$this->session->set_flashdata('reg_error','Something went wrong. Please try again!'); 
				}
			}
		}
		$data['middle_content'] = 'empanelment/register';
		$this->load->view('front/common_view',$data);	
	}
	
	// forget password
	public function forgot_password()
	{
		#$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|callback_email_registered');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
		if($this->form_validation->run()){ 
			$email = $this->input->post('email');
			$record = $this->master_model->getRecord('nes_register',array('email'=>$email,'is_deleted'=>0));
			
			$result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $record['id']));
            if(count($result)>0)
            {
                $vertical_status = $result['vertical_status'];
                if($vertical_status!='Pending')
                {
                    $this->session->set_flashdata('fp_error','Your Application Request is Already '.$vertical_status.'.');
                    redirect('nes_empanelment/forgot_password');
                    exit;
                }
            }
            
			$link = base_url() . "nes_empanelment/reset_password/".$record['id'];
			$msg = "Dear ".$record['name'].", <br> 
							 
							To reset your password, just follow this link:<br><br>

							<b><a href='".$link."'>Create new password</a></b><br><br>
							This is part of the procedure to create a new password on the system. If you did not request a new password then 
							please ignore this email and your password will remain the same.<br><br>


							Thank you,<br>
							NABCONS";
					  
				   //$res = send_mail('NABCONS - Reset Password', $msg, $email);
				   
				   $info_arr = array('from'=>$this->config->item('from_email'),
	          				'to'=>$email,
	          				'subject'=> 'NABCONS - Reset Password',
	          				'message'=>$msg); 
	          			$this->emailsending->sendmail($info_arr);
				   
				   
				   
				   //if($res){
				   if($info_arr){
					   $this->session->set_flashdata('fp_success','Please check your email for more details.'); 
				   }else{
					   $this->session->set_flashdata('fp_error','Something went wrong. Please try again!'); 
				   }
		}
		$data['middle_content'] = 'empanelment/forgot_password';
		$this->load->view('front/common_view',$data);	
	}
	
	// Reset password
	public function reset_password($id)
	{
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|callback_email_matches['.$id.']'); 
		$this->form_validation->set_rules('password', 'Password', 'required|trim');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]|trim');
		
		if($this->form_validation->run()){ 
			 
			$update_arr = array('email'=>$this->input->post('email'),
								//'password'=>md5($this->input->post('password')),
								'password'=>password_hash($this->input->post('password'), PASSWORD_BCRYPT),
								'updated_date'=>date('Y-m-d H:i:s')
								);
			$update = $this->master_model->updateRecord('nes_register',$update_arr,array('id' => $id));
			if($update){
				$this->session->set_flashdata('login_success','Your password has been reset successfully!'); 
				redirect('nes_empanelment');
			}else{
				$this->session->set_flashdata('rp_error','Something went wrong. Please try again!'); 
			}
		}
		
		$data['middle_content'] = 'empanelment/reset_password';
		$this->load->view('front/common_view',$data);
	}
	
	//add user callbacks
	 public function email_exists($email)
	 {  
		  
		 if ($email != '') {
			 $where = array('is_deleted' => 0,'email'=>$email); 
			 $record_count = $this->master_model->getRecordCount("nes_register", $where);  
			 if($record_count && $record_count>0){
				$this->form_validation->set_message('email_exists', 'The email id already exists'); 
				return false; // email already taken
			 }else{
				 return true; //email not taken
			 }
			  
		 }
		  
	 }
	
	// phone number validation
	//add user callbacks
	 public function phone_required($phone)
	 {  
		  
		 if ($phone && $phone!= "+91") { 
		 //	if(!preg_match('/^[0-9 +-]*$/', $phone)){	
		 if(!preg_match('/^[1-9]{1}[0-9]+/', $phone)){	
		 
				$this->form_validation->set_message('phone_required', 'The Mobile number is not valid!'); 
				return false;
			}  
		 }else{
			 $this->form_validation->set_message('phone_required', 'The Mobile number field is required'); 
			 return false;
		 }
		 return true; 
	 }
	 
	 // check if mail id exist in database
	 public function email_registered($email)
	 {  
		  
		 if ($email != '') {
			 $where = array('is_deleted' => 0,'email'=>$email); 
			 $record_count = $this->master_model->getRecordCount("nes_register", $where);  
			 if($record_count && $record_count>0){
				return true;
			 }else{
				$this->form_validation->set_message('email_registered', 'Invalid email address'); //The email id is not registered
				return false; // email already taken
			 }
			  
		 }
		  
	 }
	 
	 // check if mail id exist in database
	 public function email_matches($email,$id)
	 {  
		  
		 if ($email != '') {
			 $where = array('is_deleted' => 0,'id'=>$id); 
			 $record = $this->master_model->getRecord("nes_register", $where);  
			 if($record && $record['email']==$email){
				return true;
			 }else{
				$this->form_validation->set_message('email_matches', 'The email id is invalid'); 
				return false; // email already taken
			 }
			  
		 }
		  
	 }
	 
	 public function agree_terms() {
		if (isset($_POST['accept'])){
			return true;
		}
		$this->form_validation->set_message('agree_terms', 'Please read the instructions and accept declaration for further proceeding');
		return false;
	}
	
	public function is_password_strong($password)
	{
	   if (preg_match('#[0-9]#', $password) && preg_match('#[a-zA-Z]#', $password)) {
		 return TRUE;
	   }
    
	   $this->form_validation->set_message('is_password_strong', 'The password must contain letters and numbers');
	   return FALSE;
	}
	
	public function profile()
	{  
		$data['record'] = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0));  
		if($data['record'] && isset($data['record']['empanelment_type'])){
			$empanelment = array('1' => 'Consultant Agency',
								'2' => 'Consultant Individual',
								'3' => 'Vendor Agency',
								'4' => 'Vendor Individual'
								);
			$data['record']['empanelment_type'] = $empanelment[$data['record']['empanelment_type']];
		} 
		$data['middle_content'] = 'empanelment/profile';
		$this->load->view('front/common_view',$data); 
	}
	
	public function nes_logout()
	{
		$this->session->sess_destroy();
        redirect('nes_empanelment');
	}
// 	public function downloadfile($file)
// 	{
// 	      $this->load->helper('download');
// 		if(is_nes_logged_in() === false){
// 			redirect('nes_empanelment');
// 		} 
// 		else
// 		{
// 			$file1 = explode('___',$file);
// 			$file = $file1[0].'/'.$file1[1];

// 			$data = file_get_contents(base_url().'assets/uploads/nes/'.$file); // Read the file's contents
// 			$name = $file1[1];
// 			force_download($name, $data);
//       }
       
// 	}
    public function downloadfile($file)
    {
       $this->load->helper('download');

    if (is_nes_logged_in() === false) {
        redirect('nes_empanelment');
    } else {
    
        $file_parts = explode('___', $file);

        if (count($file_parts) === 2) {
            $directory = $file_parts[0];
            $filename = $file_parts[1];

            if (preg_match('/^[a-zA-Z0-9_\-]+$/', $directory) && preg_match('/^[a-zA-Z0-9_\-]+\.(jpg|jpeg|png|pdf|docx?)$/', $filename)) {
                $file_path = FCPATH . 'assets/uploads/nes/' . $directory . '/' . $filename;

                if (file_exists($file_path)) {
                    $data = file_get_contents($file_path);

                    force_download($filename, $data);
                } else {
                    show_error('File not found.', 404);
                }
            } else {
                show_error('Invalid file.', 400);
            }
        } else {
            show_error('Invalid file parameter.', 400);
        }
    }
}

}