<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Notification extends CI_Controller{

	public function __construct()
	{
		parent::__construct();
	    $this->arr_view_data            = [];
	   
      
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/notification";
        $this->module_title       = "Notification";
        $this->module_url_slug    = "notification";
        $this->module_view_folder = "notification/";    
        $this->load->library('upload');
	}

	public function index()
	{   
		

        if($this->input->post('submit'))
        {


            $chk = $this->input->post('arr_email');

            if(!empty($chk))
            {   
                $arr_where     = array(
                                        "id" => 1
                                       );
               $template   =  $this->master_model->updateRecord('email_template',$arr_update,$arr_where);
               
               $from_email = isset($template['0']['from_mail'])&&$template['0']['from_mail']!=''?$template['0']['from_mail']:'';
               $bcc        = isset($template['0']['bcc'])&&$template['0']['bcc']!=''?$template['0']['bcc']:'';
               $body       = isset($template['0']['body'])&&$template['0']['body']!=''?$template['0']['body']:'';

                for($i=0;$i<count($chk);$i++) 
                {
                    $user     = $this->master_model->getRecords('user',array('id' => $chk['id'])); 
                    $email    = !isset($user[0]['email'])&&$user[0]['email']!=''?$user[0]['email']:'';
                    $fullname = !isset($user[0]['fullname'])&&$user[0]['fullname']!=''?$user[0]['fullname']:'';

/*
                    $message_email_type = "Hello Admin, <br><br/>";

                    $message_email_type.= "Contact us details has been shared. Please check the details as below ";

                    $message_email_type.= " <br/><br/><br/>";
                    $message_email_type .= "<strong>Name</strong> : " . $name . "<br/>";
                    $message_email_type .= "<strong>Company Name</strong> : " . $company_name. "<br/>";
                    $message_email_type .= "<strong>Email</strong> : " . $email. "<br/>";
                    $message_email_type .= "<strong>Address</strong> : " . $address. "<br/><br/>";
                    $message_email_type .= "<strong>Country</strong> : " . !empty($country_name)&&$country_name[0]['name']!=''?$country_name[0]['name']:'' . "<br/>";
                    $message_email_type .= "<strong>State</strong> : " . $state . "<br/>";
                    $message_email_type .= "<strong>ISD</strong> : " . $isd . "<br/>";
                    $message_email_type .= "<strong>STD</strong> : " . $std . "<br/>";
                    $message_email_type .= "<strong>Mobile No</strong> : " . $mobile_no. "<br/>";
                    $message_email_type .= "<strong>FAX</strong> : " . $fax . "<br/>";



                    $message_email_type.= " Regards, <br/>";

                    $message_email_type.= $this->config->item('PROJECT_NAME')." Team";



                    $info_arr = array('from'=>'esdstesting1@esds.co.in',

                        'to'=>$this->config->item('ADMIN_EMAIl'),

                        'subject'=> $this->config->item('PROJECT_NAME').' Contact Us Enquiery Received',

                        'message'=>$message_email_type); 

                    $this->emailsending->sendmail($info_arr);*/


                }
            }

        }

    
        $this->db->order_by('id','desc');
        $this->db->where('register_newslter','yes');
        $arr_data = $this->master_model->getRecords('nabcons_contactus');

        $this->arr_view_data['listing_page']    = 'yes';
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
	}
 
    

    public function edit($id = 1)
    {   

 		if ($id=='') 
        {
            redirect($this->module_url_path); 
        }   

        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('email_template');
            if($this->input->post('submit'))
            {   
                $this->form_validation->set_rules('from_mail', 'From Email', 'trim|valid_email|max_length[255]');
                $this->form_validation->set_rules('body', 'Email Body', 'trim|required');
                $this->form_validation->set_rules('bcc', 'BCC', 'trim|valid_email');
               
                
                

             
                if($this->form_validation->run() == TRUE)
                {

                	$old_img_name = $this->input->post('old_attachment');
                    if(!empty($_FILES['document']) && $_FILES['document']['name'] !='')
                    {
                    $file_name     = $_FILES['document']['name'];
                    
                   
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['document'];
                   

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).str_replace(' ','_',$file_name['name']);
                    
                    //print_r($file_name_to_dispaly);
                    //print_r($file_name);die;
                   
                    $config['upload_path']   = './uploads/email_attachment/';
                    $config['allowed_types'] = '*';  
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path); 
                    }
                    if($file_name['name']!="")
                    {   
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                }
                else
                {
                    $filename = $old_img_name;
                }
               
                $from_mail = trim($this->input->post('from_mail'));
                $body      = trim($this->input->post('body'));
                $bcc       = trim($this->input->post('bcc'));
                
               
 
                $arr_update = array(
                     'from_mail'  => $from_mail,
                     'body'       => $body,
                     'bcc'        => $bcc,
                     'attachment' => $filename
                );
                    $arr_where     = array(
                                        "id" => 1
                                       );
                   $this->master_model->updateRecord('email_template',$arr_update,$arr_where);
                     
                    
                    if($id > 0)
                    {              
                        $logs_data = array(

                                                'logs_title' => 'Update '.$this->module_title,

                                                'logs_description' => serialize($arr_update),

                                                'logs_previous_data' => serialize($arr_data),

                                                'logs_emp_id' =>$this->user_id,  

                                                'ip_address' => $this->ip,

                                                'log_type' => "Update ",

                                                'log_created_on' =>  date('Y-m-d H:i:s') 

                                        );

                                        $this->master_model->insertRecord("logs_master",$logs_data);
                       /*Activity Log*/
                        $this->session->set_flashdata('success_message',$this->module_title." updated successfully.");
                    }

                    else
                    {
                        $this->session->set_flashdata('error_message'," Something went wrong while adding the ".strtolower($this->module_title).".");
                    }
                    redirect($this->module_url_path.'/edit');
                }   
            }
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
            redirect($this->module_url_path);
        }
         
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = " Edit Email Template";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }


   
  

    
 
}