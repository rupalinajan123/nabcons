<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	 
	function __construct() {

        parent::__construct();
        
		$this->load->helper('captcha');
    }
	
	public function index(){
	
		$aData['msg'] = '';
		if($this->session->userdata('nabcons_id')!="") 
		{ redirect(base_url().'webmanager/admin/dashboard'); }


		if(isset($_POST['submit']))
		{  
			$this->form_validation->set_rules('username', 'Username', 'required');
			$this->form_validation->set_rules('password', 'Password', 'required');
			$this->form_validation->set_rules('captcha', 'Captcha', 'required',array('required' => 'Please enter captcha.'));
			
			
			if($this->form_validation->run() == TRUE){
				
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha || 1)
				{ 
 					$aPost = $this->input->post();
 					
					$aWhere = array(
					    'username'=>$aPost['username'],
					    //'password'=>sha1($aPost['password']) 
					    );

				//	$aWhere = array('username'=>$aPost['username']);
					$aUser = $this->master_model->getRecords('employee_master',$aWhere);

				//echo $this->db->last_query();die;
					//print_r($aUser); exit;
					if(!empty($aUser[0]))
					{
					    $stored_password_hash = $aUser[0]['password'];
					    if(password_verify($aPost['password'], $stored_password_hash)) {
					    
						    if($aUser[0]['user_status'] == "Active")
						    { 
    						//print_r($aUser); exit;
    						$this->session->set_userdata('nabcons_id',$aUser[0]['id']);
    						$this->session->set_userdata('nabcons_emp_id',$aUser[0]['emp_id']);
    						$this->session->set_userdata('nabcons_username',$aUser[0]['username']);
    						$this->session->set_userdata('nabcons_full_name',$aUser[0]['full_name']);
    						$this->session->set_userdata('nabcons_user_role',$aUser[0]['user_role']);
    						$this->session->set_userdata('nabcons_user_permission',$aUser[0]['permission']);
    						 /*$this->session->set_userdata('nabcons_usertype',$aUser[0]['user_type']);*/
    
    								redirect(base_url().'webmanager/admin/dashboard');		
    						  
    						}
    						else
    						{
    							$aData['msg'] = 'Your account is blocked by admin.';
    						}
    					}
    					else
    					{
    						//echo "test"; exit;
    						$aData['msg'] = 'Please enter correct login details.';
    					}
					}
					else
					{
						//echo "test"; exit;
						$aData['msg'] = 'Please enter correct login details.';
					}
					
				}
				else
				{ 
                	$aData['msg'] = 'Please Enter Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('admin/login',$aData);
	}

	
	public function refresh(){
        // Captcha configuration
        $config = array(
            'img_path'      => './captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 17,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
        );
        $captcha = create_captcha($config);
        
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
        
        // Display captcha image
        echo $captcha['image'];
    }	
	
	public function logout(){
		$this->session->unset_userdata('nabcons_id');
		$this->session->unset_userdata('nabcons_username');
		redirect(base_url().'webmanager/login');
	}
	
		
 
public function forgetpassword($status=''){
	    $aData['success_msg']='';
	    $aData['msg'] = '';
	    
	    if($status=='success')
	    {
	        $aData['success_msg'] = "Please take note that if your information is correct, an email with a link to reset your password will be issued to you. If not, kindly get in touch with NABCONS administration.";
	    }
 
	    if(isset($_POST['submit']))
		{ 
			$this->form_validation->set_rules('email', 'respective', 'required|valid_email');
			if($this->form_validation->run() == TRUE){
			    
			    
			        $aPost = $this->input->post();
					$aWhere = array('email'=>$aPost['email']);
					$aUser = $this->master_model->getRecords('employee_master',$aWhere);
					//print_r($aUser);exit;
					if(!empty($aUser[0]))
					{ 
						if($aUser[0]['user_status'] == "Active")
						{ 
						    //$random = rand(1000000,100);
						    // $length = 5;
						    //$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
						    // $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
          //                   $charactersLength = strlen($characters);
          //                   $random = '';
          //                   for ($i = 0; $i < $length; $i++) {
          //                       $random .= $characters[rand(0, $charactersLength - 1)];
          //                   }
                            
                        
						    // $this->master_model->updateRecord('employee_master',array('password'=>sha1($random)),array('id'=>$aUser[0]['id']));
						   	$link = base_url() . "webmanager/login/reset_password/".$aUser[0]['id'];
						    $msg = "Dear ".$aUser[0]['full_name'].", <br> 
							 
							To reset your password, just follow this link:<br><br>

							<b><a href='".$link."'>Create new password</a></b><br><br>
							This is part of the procedure to create a new password on the system. If you did not request a new password then please ignore this email and your password will remain the same.<br><br>

							Thank you,<br>
							NABCONS";

					        $subject = "ESDS: Forgot Password";                 
                                           

                            $info_arr = array('from'=>$this->config->item('from_email'),
                                            'to'=>$aPost['email'],
                                            'subject'=> $subject,
                                            'message'=>$msg); 
                            $this->emailsending->sendmail($info_arr);        
                            //======send to user end
						    
						 
							redirect(base_url().'webmanager/login/forgetpassword/success');		
						}
						else
						{
							$aData['msg'] = 'Your account is blocked by admin.';
						}				 
					}
					else
					{
						//echo "test"; exit;
						$aData['msg'] = 'Please take note that if your information is correct, an email with a link to reset your password will be issued to you. If not, kindly get in touch with NABCONS administration.';
					}
			    
			    
			    
			}
			else
			{
			    $aData['msg'] = 'Please take note that if your information is correct, an email with a link to reset your password will be issued to you. If not, kindly get in touch with NABCONS administration.';
			}
		}
	
		$this->load->view('admin/forgetpassword',$aData);
	}

	public function changepass(){
		$aData['msg'] = '';
		if($this->input->post('form_type')=='changepass_form'){
			$this->form_validation->set_rules('oldusername', 'Old Username', 'required');
			$this->form_validation->set_rules('newpassword', 'New Password', 'required');
			$this->form_validation->set_rules('conpassword', 'Confirm Password', 'required|matches[newpassword]');
			
			if($this->form_validation->run() == TRUE){
				$aPost = $this->input->post();
				$aWhere = array('id'=>$this->session->userdata('nabconid'));  //,'password'=>sha1($aPost['oldusername'])
				$aUser = $this->master_model->getRecords('employee_master',$aWhere);
				if(!empty($aUser[0])){
				    $stored_password_hash = $aUser[0]['password'];
				    if(password_verify($aPost['oldusername'], $stored_password_hash)) {
				    $password = password_hash($aPost['newpassword'], PASSWORD_BCRYPT);
					$this->master_model->updateRecord('employee_master',array('password'=>$password),array('id'=>$this->session->userdata('id')));
					$this->session->set_flashdata('success_message','Password changed.');
					redirect(base_url());
				    }else{
					$aData['msg'] = 'Old Password not match.';
				    }
				}else{
					$aData['msg'] = 'User not found.';
				}
            }
		}
		$this->load->view('admin/changepass',$aData);
	}

	public function reset_password($id)
	{
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|callback_email_matches['.$id.']'); 
		$this->form_validation->set_rules('password', 'Password', 'required|trim|callback_validate_password');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]|trim');
		
		if($this->form_validation->run()){
		    
		    $password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
			 
			$update_arr = array('email'=>$this->input->post('email'),
								'password'=> $password,  //sha1($this->input->post('password')),
								'updated_date'=>date('Y-m-d H:i:s')
								);
			$update = $this->master_model->updateRecord('employee_master',$update_arr,array('id' => $id));
			if($update){
				$this->session->set_flashdata('success','Your password has been reset successfully!'); 
				redirect('webmanager/login');
			}else{
				$this->session->set_flashdata('rp_error','Something went wrong. Please try again!'); 
			}
		}
		
		$this->load->view('admin/reset_password');
	}

	 public function email_matches($email,$id)
	 {  
		  
		 if ($email != '') {
			 $where = array('is_delete' => 'no','id'=>$id); 
			 $record = $this->master_model->getRecord("employee_master", $where);  
			 if($record && $record['email']==$email){
				return true;
			 }else{
				$this->form_validation->set_message('email_matches', 'The email id is invalid'); 
				return false; // email already taken
			 }
			  
		 }
		  
	 }

	 public function validate_password($str)
    {

    	 if (!preg_match("/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/", $str))
        {
            $this->form_validation->set_message('validate_password', "Password must contain at least one upper case, one lower case, one special character, one number, and at least 8 or more characters in lenght" );
            return FALSE;
        }
        else{
            return TRUE;
        }
	}	
}
