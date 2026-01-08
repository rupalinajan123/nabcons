<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }

	 public  function date_compare($a, $b)
	{
	    $t1 = strtotime($a['start_date']);
	    $t2 = strtotime($b['start_date']);
	    return $t1 - $t2;
	}    

	 public function testdata()
	 {

	 	//$select = "name_english,name_hindi,career_date as start_date,"+'d'+"document as abc"; 
	 	$this->db->order_by('id','desc');
        $career_data  = $this->master_model->getRecords('nabcons_career',array('is_approve'=>'Approve','is_delete'=>'no','is_active'=>'yes','add_in_whats_new'=>'yes'),'name_english,name_hindi,document as career_doc, date(career_start_date) as start_date');
       // print_r($career_data);exit;
        $this->db->order_by('id','desc');
        $this->db->where('end_date >',date('Y-m-d'));
        $tender_data  = $this->master_model->getRecords('nabcons_tenders',array('is_approve'=>'Approve','is_delete'=>'no','is_active'=>'yes','add_in_whats_new'=>'yes'),'name_english,name_hindi,start_date,end_date,document as tender_doc');

        $this->db->order_by('event_id','desc');
        $event_data  = $this->master_model->getRecords('nabcons_event_master',array('is_approve'=>'Approve','status'=>1,'add_in_whats_new'=>'yes','flag'=>1),'title_english as name_english,title_hindi as name_hindi,start_date,end_date,event_id');
       
        // echo "<pre>";
        // print_r($career_data);die;
		 
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->order_by('sort','ASC');
        $banner  = $this->master_model->getRecords('nabcons_banners');
        
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_admin_approve','yes');
        $this->db->limit(5);
        $blog  = $this->master_model->getRecords('nabcons_blogs');

        //$where = "flag = 1";
        $testimonials  = $this->master_model->getRecords('nabcons_testimonial_master',array('flag'=>1));


        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $whtsnew  = $this->master_model->getRecords('nabcons_whats_new');
        $merge_array = array_merge($whtsnew,$career_data,$tender_data,$event_data);
	 
         

     	usort($merge_array, array("Home",'date_compare'));
        $whtsnew = array_reverse($merge_array);
        echo "<pre>";
         print_r($whtsnew);die;
	 }
		

	



	public function index()
	{ 
		// $this->db->where('career_date <',date('Y-m-d'));
		//$this->db->select(CONCAT('document', '.com'));
		//$select = "name_english,name_hindi,career_date as start_date,"+'d'+"document as abc"; 
		//$select = "name_english,name_hindi,career_date as start_date,"+'d'+"document as abc"; 
	 	$this->db->order_by('id','desc');
        $career_data  = $this->master_model->getRecords('nabcons_career',array('is_approve'=>'Approve','is_delete'=>'no','is_active'=>'yes','add_in_whats_new'=>'yes'),'name_english,name_hindi,document as career_doc, date(career_start_date) as start_date');
        // print_r($career_data);exit;
        // echo $this->db->last_query();die;
        $this->db->order_by('id','desc');
        $this->db->where('end_date >',date('Y-m-d'));
        $tender_data  = $this->master_model->getRecords('nabcons_tenders',array('is_approve'=>'Approve','is_delete'=>'no','is_active'=>'yes','add_in_whats_new'=>'yes'),'name_english,name_hindi,start_date,end_date,document as tender_doc');

        $this->db->order_by('event_id','desc');
        $event_data  = $this->master_model->getRecords('nabcons_event_master',array('is_approve'=>'Approve','status'=>1,'add_in_whats_new'=>'yes','flag'=>1),'title_english as name_english,title_hindi as name_hindi,start_date,end_date,event_id');
       
         
		 
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->order_by('sort','ASC');
        $banner  = $this->master_model->getRecords('nabcons_banners');
        
        


         $english_arr = array('both','english');
         $hindi_arr = array('both','hindi');

        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_admin_approve','yes');
        $this->db->where('type!=','internal');
        if($this->session->userdata('nabcons_site_language')=='EN')
        {
        	$this->db->where_in('language',$english_arr);	
        }
        else
        {
        	$this->db->where_in('language',$hindi_arr);	
        }

       // $this->db->where('type','external');
        //$this->db->or_where('type','both');
        // $this->db->limit(5);
        $blog  = $this->master_model->getRecords('nabcons_blogs');
        
        // print_r($blog);
        //  echo $this->db->last_query();
        //$where = "flag = 1";
        $testimonials  = $this->master_model->getRecords('nabcons_testimonial_master',array('flag'=>1));


        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $whtsnew  = $this->master_model->getRecords('nabcons_whats_new');
        $merge_array = array_merge($whtsnew,$career_data,$tender_data,$event_data);
		usort($merge_array, array("Home",'date_compare'));
        $whtsnew = array_reverse($merge_array);
	 


        $this->db->where('is_delete','no');
        $clients  = $this->master_model->getRecords('nabcons_clients');



        $page = 'mddesk';
		$page_type="complete";
		$this->db->where('status','Active');
		$this->db->where('url_word',$page);
		$md_desk = $this->master_model->getRecords('page_master',array('url_word'=>$page));


		$page = 'desk';
		$page_type="complete";
		$this->db->where('status','Active');
		$this->db->where('url_word',$page);
		$chairman_desk = $this->master_model->getRecords('page_master',array('url_word'=>$page));


		$this->db->where('is_delete','no');
		$this->db->order_by("year", "asc");
		$growthstory_data = $this->master_model->getRecords('nabcons_growthstory');
		
		$this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
        //$this->db->where('end_date >=',date('Y-m-d'));
        //$this->db->where('start_date <=',date('Y-m-d'));
        $arr_data  = $this->master_model->getRecords('nabcons_tenders');
        
        $this->db->order_by('id','desc');
        $circular_info =$this->master_model->getRecords("nabcons_circular");
       
						$data              = array('middle_content' => 'index',
						'banner'           => $banner,
						'chairman_desk'    => $chairman_desk,
						'md_desk'          => $md_desk,
						'blog'             => $blog, 
						'testimonials'     => $testimonials,
						'clients'          => $clients,
						'growthstory_data' => $growthstory_data,
						'whtsnew'          => $whtsnew,
						'arr_data'  =>$arr_data,
						'circular_info'=>$circular_info
						);
		
		$this->load->view('front/common_view',$data);	
	}

// 	public function date_compare($element1, $element2) { 
//     $datetime1 = strtotime($element1['datetime']); 
//     $datetime2 = strtotime($element2['datetime']); 
//     return $datetime1 - $datetime2; 
// }  
  
 

	public function old_contactus()
	{ 

		$this->load->helper('security');

		 
		if($this->input->post('submit'))
		{
		 

		 	$this->form_validation->set_rules('prefix', 'Prefix', 'trim|required');
		 	$this->form_validation->set_rules('address', 'Address', 'trim|required');
            $this->form_validation->set_rules('name', 'Full Name', 'trim|required');
            $this->form_validation->set_rules('company_name', 'Company name', 'trim|required');
            $this->form_validation->set_rules('email', 'Email', 'valid_email|trim|required');
            $this->form_validation->set_rules('country', 'Country', 'trim|required');
            $this->form_validation->set_rules('state', 'State', 'trim|required');
            $this->form_validation->set_rules('isd', 'ISD', 'trim|required|numeric|min_length[3]|max_length[3]');
            $this->form_validation->set_rules('std', 'STD', 'trim|required|numeric|min_length[4]|max_length[4]');
            $this->form_validation->set_rules('fax', 'Fax', 'trim|required|numeric|min_length[4]|max_length[10]');
            $this->form_validation->set_rules('mobile_no', 'Mobile no', 'trim|required|numeric|min_length[10]');
            $this->form_validation->set_rules('message', 'Message', 'trim|required');
            	
            $userIp=$this->input->ip_address();
            //$secret =  '6LelntsZAAAAAEDPDmDJkBFWuQdp4XikatOadhqf';
			$secret = $this->config->item('google_secret');
           	
           	 $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
           //	 print_r($_POST); echo $recaptchaResponse;
           	 if($recaptchaResponse =='')
           	 {
           	 	  $this->session->set_flashdata('error_message'," Please fill google captcha");
	                 
	                 
	                redirect(base_url().'/home/contactus');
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
	          /*  print_r('Google Recaptcha Successful');
	            exit;*/

	            if($this->form_validation->run() == TRUE)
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
					$fax               = trim($this->input->post('fax'));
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

	 					$message_email_type = "Hello Admin, <br><br/>";

						$message_email_type.= "Contact us details has been shared. Please check the details as below ";

						$message_email_type.= " <br/><br/><br/>";
						$message_email_type .= "<strong>Name</strong> : " . $name . "<br/>";
						$message_email_type .= "<strong>Company Name</strong> : " . $company_name. "<br/>";
						$message_email_type .= "<strong>Email</strong> : " . $email. "<br/>";
						$message_email_type .= "<strong>Address</strong> : " . $address. "<br/>";
						$message_email_type .= "<strong>Country</strong> : " . !empty($country_name)&&$country_name[0]['name']!=''?$country_name[0]['name']:'' . "<br/>";
						$message_email_type .= "<strong>State</strong> : " . $state . "<br/>";
						$message_email_type .= "<strong>ISD</strong> : " . $isd . "<br/>";
						$message_email_type .= "<strong>STD</strong> : " . $std . "<br/>";
						$message_email_type .= "<strong>Mobile No</strong> : " . $mobile_no. "<br/>";
						$message_email_type .= "<strong>FAX</strong> : " . $fax . "<br/>";



						$message_email_type.= " Regards, <br/>";

						$message_email_type.= $this->config->item('PROJECT_NAME')." Team";



						$info_arr = array('from'=>$this->config->item('from_email'),

							'to'=>$this->config->item('from_email'),

							'subject'=> $this->config->item('PROJECT_NAME').' Contact Us Enquiery Received',

							'message'=>$message_email_type); 

						$this->emailsending->sendmail($info_arr);





	                	$this->session->set_flashdata('success_message'," The contact us has been sent successfully  ");
	                }
					else
	                {
	                    $this->session->set_flashdata('error_message'," Something went wrong while adding the contact us");
	                }
	                 
	                redirect(base_url().'/home/contactus');
	            }   
	            else{
	            	// echo validation_errors();  
	            }
	        }else{
	            $this->session->set_flashdata('flashError', 'Sorry Google Recaptcha Unsuccessful!!');
	        }

         
		}



		$arr_country  = $this->master_model->getRecords('nabcons_countries');

		$this->arr_view_data['arr_country']    =  $arr_country;
		$this->arr_view_data['page_title']     =  " List";
		$this->arr_view_data['middle_content'] =  "contactus";
        $this->load->view('front/common_view',$this->arr_view_data);
      
	}


	public function get_state() 
	{ 
		$arr_country = array();
						$id=$this->input->post('country');
						$this->db->where('country_id',$id);
		$arr_country  = $this->master_model->getRecords('nabcons_states'); 
		$str = '';

		  if($this->session->userdata('nabcons_site_language')=='EN') {  
				$str=$str . "\"-Select-\"".",";
		 	}else{
		 			$str=$str . "\"-राज्य चुनें*-\"".",";
			}

		foreach($arr_country as $key => $value)
		{
			$str=$str . "\"$value[name]\"".",";
		}
		$str=substr($str,0,(strLen($str)-1)); // Removing the last char , from the string
		echo "new Array($str)";
		 
	}

	public function ch_lang()
	{
		echo "Hii";
			$currunt=$this->input->post('lan');

			if($currunt=="EN")
			{
				$this->session->set_userdata('nabcons_site_language', 'EN');
			}
			else
			{
				$this->session->set_userdata('nabcons_site_language', 'HI');
			}
			echo $this->session->userdata('nabcons_site_language');		exit;
	}

	public function events()
	{ 
        $event_data  = $this->master_model->getRecords('nabcons_event_master');

		$this->arr_view_data['event_data']     = $event_data;
		$this->arr_view_data['page_title']     = "Events";
		$this->arr_view_data['middle_content'] = 'events'; //view
		$this->load->view('front/common_view',$this->arr_view_data);

		//$this->load->view('front/events',$this->arr_view_data);
      
	}

	public function logout()
	{
		$this->session->sess_destroy();
        redirect(base_url());
	}

}