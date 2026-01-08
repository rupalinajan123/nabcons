<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Contactus extends CI_Controller {

	function __construct() {

		parent::__construct();

		$this->arr_view_data = [];
	}
	

 	function no_zeros($str)
    {

		 
		$findme   = '0000';
		$pos = strpos($str, $findme);

		// Note our use of ===.  Simply == would not work as expected
		// because the position of 'a' was the 0th (first) character.
		if ($pos === false) {
		     return true;
		} else {


			if($this->session->userdata('nabcons_site_language')=='EN')
			{
				$this->form_validation->set_message('no_zeros','Enter valid mobile no');

			}
			else
			{
				
				$this->form_validation->set_message('no_zeros','मान्य मोबाइल नंबर दर्ज करें');
			}


		
		     return false;
		}
		 
    }
     

     public function alpha_numeric_dash_space($str)

	{

		if( ! preg_match("/^([-a-z0-9_ ])+$/i", $str))

		{

			if($this->session->userdata('nabcons_site_language')=='EN')
			{
				$this->form_validation->set_message('alpha_numeric_dash_space','Please enter alphanumeric only.');
			}
			else
			{
				$this->form_validation->set_message('alpha_numeric_dash_space','कृपया केवल अल्फ़ान्यूमेरिक दर्ज करें.');
			}
			return FALSE;

		}

		else

		{

			return TRUE;

		}

	}

	public function index()
	{

		$this->load->helper('security');
		if($this->input->post('submit'))
		{
			$this->form_validation->set_rules('prefix', 'Title', 'trim|required');
			$this->form_validation->set_rules('name', 'Full Name', 'trim|required|max_length[40]|min_length[1]|callback_alpha_numeric_dash_space');
			$this->form_validation->set_rules('email', 'Email', 'valid_email|trim|required');
			$this->form_validation->set_rules('country', 'Country', 'trim|required');
			$this->form_validation->set_rules('state', 'State', 'trim|required');
			$this->form_validation->set_rules('mobile_no', 'Mobile no', 'trim|required|numeric|min_length[10]|max_length[10]|callback_no_zeros');

			$this->form_validation->set_rules('isd', 'ISD', 'numeric');
			$this->form_validation->set_rules('std', 'STD', 'numeric');
			//$this->form_validation->set_rules('fax', 'fax', 'numeric');


			$this->form_validation->set_rules('message', 'Message', 'trim|required');
			$userIp=$this->input->ip_address();
			//$secret =  '6LelntsZAAAAAEDPDmDJkBFWuQdp4XikatOadhqf';
            //$secret = $this->config->item('google_secret');
            $secret = '6LenS0IpAAAAAM5weXKm2O3iMmfCJ9uNar-rQI3E';
			if($this->session->userdata('nabcons_site_language')=='EN')
			{
 				$this->form_validation->set_message('required', 'This field is required.');
 				$this->form_validation->set_message('valid_email', 'The Email field must contain a valid email address.');
 				$this->form_validation->set_message('min_length', 'Please enter minimum %s characters');
 			 	$this->form_validation->set_message('max_length', ' This   field cannot exceed  %s characters in length.');
 			 	$this->form_validation->set_message('numeric', 'This field  must contain only numbers.');
 				 

			}
			else
			{
				$this->form_validation->set_message('required', 'यह फ़ील्ड आवश्यक है.');
 				$this->form_validation->set_message('valid_email', 'ईमेल फ़ील्ड में एक मान्य ईमेल पता होना चाहिए।.');
				$this->form_validation->set_message('max_length', 'यह फ़ील्ड लंबाई में वर्णों से  %s अधिक नहीं हो सकती।.');
				$this->form_validation->set_message('min_length', 'कृपया न्यूनतम %s वर्ण दर्ज करें');
				$this->form_validation->set_message('numeric', 'इस फ़ील्ड में केवल संख्याएँ होनी चाहिए.');
 				
			}


	          /*  print_r('Google Recaptcha Successful');
	          exit;*/

	        if($this->form_validation->run() == TRUE)
	        {


	          	 $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
		          // //	 print_r($_POST); echo $recaptchaResponse;
	          	 if($recaptchaResponse =='')
	           {

			        if($this->session->userdata('nabcons_site_language')=='EN')
					{
	          	 		$this->session->set_flashdata('error_message'," Please fill google captcha");
	          	 	}else{
	          	 		$this->session->set_flashdata('error_message',"कृपया Google कैप्चा भरें");
	          	 	}


	          	 	redirect(base_url().'contactus');
	          	 }
	          	$url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$recaptchaResponse."&remoteip=".$userIp;

	          	 $ch = curl_init(); 
	          	 curl_setopt($ch, CURLOPT_URL, $url); 
	          	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
	          	 $output = curl_exec($ch); 
	          	 curl_close($ch);      

	           $status= json_decode($output, true);

	          	 if ($status['success']) 
	          	 {
	          		$prefix            = trim($this->input->post('prefix'));
	          		$address            = trim($this->input->post('address'));
	          		$register_newslter = trim($this->input->post('register_newslter'));
	          		$name              = trim($this->input->post('name'));
	          		$company_name      = trim($this->input->post('company_name'));
	          		$email             = trim($this->input->post('email'));
	          		$message           = trim($this->input->post('message'));
	          		$country           = trim($this->input->post('country'));
	          		$state             = trim($this->input->post('state'));
	          		$isd               = trim($this->input->post('isd'));
	          		$std               = trim($this->input->post('std'));
	          		$fax               = '';//trim($this->input->post('fax'));
	          		$mobile_no         = trim($this->input->post('mobile_no'));

	          		$this->db->where('id',$country);
	          		$country_name = $this->master_model->getRecords('nabcons_countries');


	          		$arr_insert = array(
	          			'prefix'            => $prefix,
	          			'register_newslter' => $register_newslter,
	          			'name'              => $name,
	          			'address'           => $address,
	          			'company_name'      => $company_name,
	          			'email'             => $email,
	          			'country'           => !empty($country_name)&&$country_name[0]['name']!=''?$country_name[0]['name']:'',
	          			'state'             => $state,
	          			'isd'               => $isd,
	          			'std'               => $std,
	          			'fax'               => $fax,
	          			'mobile_no'         => $mobile_no,
	          			'message'           => $message
	          		);
	          		$banner = $this->master_model->insertRecord('contactus',$arr_insert);
	          		$inserted_id = mysqli_insert_id($this->db->conn_id);

	          		if($inserted_id > 0)
	          		{     

	          			$message_email_type = "Hello Admin/Nodal Officer, <br><br/>";

	          			$message_email_type.= "You have a new contact enquiry. Please find the details bellow.";

	          			$message_email_type.= " <br/><br/>";
	          			$message_email_type .= "<strong>Name</strong> : " . $name . "<br/>";
	          			$message_email_type .= "<strong>Company Name</strong> : " . $company_name. "<br/>";
	          			$message_email_type .= "<strong>Email</strong> : " . $email. "<br/>";
	          			$message_email_type .= "<strong>Address</strong> : " . $address. "<br/><br/>";
	          			$message_email_type .= "<strong>Country</strong> : " . $country_name[0]['name'] . "<br/>";
	          			$message_email_type .= "<strong>State</strong> : " . $state . "<br/>";
	          			//$message_email_type .= "<strong>ISD</strong> : " . $isd . "<br/>";
	          			//$message_email_type .= "<strong>STD</strong> : " . $std . "<br/>";
	          			$message_email_type .= "<strong>Mobile No</strong> : " . $mobile_no. "<br/><br/>";
	          			//$message_email_type .= "<strong>FAX</strong> : " . $fax . "<br/>";

						$message_email_type .= "<strong>Message</strong> : " . $message. "<br/><br/>";
	          			$message_email_type.= " Regards, <br/>";
	          			$message_email_type.= "NABCONS Team";                        
                        
                        $this->db->where('country_id',$this->input->post('country'));
                        $this->db->where('name',$state);
                        $stateInformation = $this->master_model->getRecords('nabcons_states');
                        
                        if(!empty($stateInformation[0]['nodal_officer_email']))
                        {
                            $nodal_officer_email = $stateInformation[0]['nodal_officer_email'];
                        }
                        else
                        {
                        	$nodal_officer_email = $this->config->item('default_nodal_officer_email');
                        }
	          		   
	          		  
	          			$info_arr = array('from'=>$this->config->item('from_email'),

	          				'to'=>$nodal_officer_email,

	          				'subject'=> $this->config->item('PROJECT_NAME').' Contact Us Enquiry Received',

	          				'message'=>$message_email_type); 

	          			$this->emailsending->sendmail($info_arr);

	          			$this->session->set_flashdata('success_message',"Your request has been sent successfully.  ");
	          		}
	          		else
	          		{
	          			$this->session->set_flashdata('error_message'," Something went wrong while adding the contact us");
	          		}

	          		redirect(base_url().'contactus');
	          	}   
	          	else
	          	{
				   	// $this->session->set_flashdata('flashError', 'Sorry Google Recaptcha Unsuccessful!!');
	         		redirect(base_url().'contactus');        
	        	}
	        }else{
	          	 	// echo validation_errors();  
	        }
	      
	}

	      $arr_country  = $this->master_model->getRecords('nabcons_countries');
	      $arr_state  = $this->master_model->getRecords('nabcons_states');
	      //$this->db->where('is_delete','no');
          //$arr_contactus_information  = $this->master_model->getRecords('nabcons_update_contactus_details');
	     // $this->arr_view_data['arr_contactus_information']    =  $arr_contactus_information;
	      $this->arr_view_data['arr_country']    =  $arr_country;
	      $this->arr_view_data['arr_state']    =  $arr_state;
	      $this->arr_view_data['page_title']     =  " List";
	      $this->arr_view_data['middle_content'] =  "contactus";
	      $this->load->view('front/common_view',$this->arr_view_data);

	  }






	}