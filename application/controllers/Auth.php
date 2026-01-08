<?php 
// Author: Suraj Malpure
// last updated : 04-12-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
      	$this->load->helper('captcha');
	 }
	
	public function index()
	{
		$this->arr_view_data['msg'] = '';
		if(isset($_POST['submit']))
		{  
			$this->form_validation->set_rules('username', 'Username', 'required');
			$this->form_validation->set_rules('password', 'Password', 'required');
			
			if($this->form_validation->run() == TRUE)
			{
				
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{ 
 					$aPost = $this->input->post();
					$aWhere = array(
					    'email'=>$aPost['username'],
					    //'password'=>sha1($aPost['password']),
						'user_status'=>"Active"
						);

					//$aWhere = array('username'=>$aPost['username']);
					$aUser = $this->master_model->getRecords('employee_master',$aWhere);
					//print_r($aUser); exit;
					if(!empty($aUser[0]))
					{
					    $stored_password_hash = $aUser[0]['password'];
					    if(password_verify($aPost['password'], $stored_password_hash)) {
						 
    						$this->session->set_userdata('nabcons_front_id',$aUser[0]['id']);
    						$this->session->set_userdata('nabcons_front_username',$aUser[0]['username']);
    						$this->session->set_userdata('nabcons_front_full_name',$aUser[0]['full_name']);
    						$this->session->set_userdata('nabcons_front_user_role',$aUser[0]['user_role']);
    						$this->session->set_userdata('nabcons_front_emp_id',$aUser[0]['emp_id']);
    						 
    						redirect(base_url().'blog/show_internal_blogs');
					    }
					    else
					    {
					        $this->arr_view_data['msg'] = 'Please enter correct password.';
					    }
					}
					else
					{
					 
						$this->arr_view_data['msg'] = 'Please enter correct username.';
					}
					
				}
				else
				{ 
                	$this->arr_view_data['msg'] = 'Please Enter Valid Captcha';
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
		$this->arr_view_data['captchaImg'] = $captcha['image'];


	 
		$this->arr_view_data['middle_content']   = 'login';
		$this->load->view('front/common_view',$this->arr_view_data);	
	}


	public function refresh()
	{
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
	
	public function logout()
	{
		$this->session->unset_userdata('nabcons_front_id');
		$this->session->unset_userdata('nabcons_front_username');
		$this->session->unset_userdata('nabcons_front_full_name');
		$this->session->unset_userdata('nabcons_front_user_role');
		$this->session->unset_userdata('nabcons_front_emp_id');
		redirect(base_url().'auth');
	}
}