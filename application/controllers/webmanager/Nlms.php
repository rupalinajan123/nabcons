<?php 
//   Controller for: nlms page
// Author: Satish Aurange
// last updated : 29-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Nlms extends CI_Controller {

	function __construct() {

        parent::__construct();
        if($this->session->userdata('nabcons_id')=="") 
        { 
            redirect(base_url().'webmanager/login'); 
        }
		
		// Check User Permission
		hasModuleAccess(18);//set same module id as in module_master table


        $this->load->helper('nlms_helper');
        $this->arr_view_data      = [];
        $this->user_id            =  $this->session->userdata('nabcons_id');
		$this->emp_id             =  $this->session->userdata('nabcons_emp_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/nlms/leads";
        $this->module_title       = "NLMS";
        $this->module_url_slug    = "nlms";
        $this->module_view_folder = "leads/";    
    }


    public function internaluserlead()
    {
	   //$this->load->view('front/internallead');
      $aData['msg'] = '';
      if(isset($_POST['submit']))
      {

        $this->form_validation->set_rules('name', 'Name','required');
        $this->form_validation->set_rules('emailid', 'Email','required');
        $this->form_validation->set_rules('mobile', 'Mobile Number','required');
        $this->form_validation->set_rules('source_of_lead', 'Source of Lead','required');
        $this->form_validation->set_rules('lead_description', 'Lead Description','required');
        $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
        $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');


        if($this->form_validation->run() == FALSE)
        {
         $this->internaluserlead();
     }
     else
     {
       $inputCaptcha = $this->input->post('captcha');
       $sessCaptcha = $this->session->userdata('captchaCode');    

       if($inputCaptcha == $sessCaptcha)
       {
        $file_name     = $_FILES['document']['name'];
        $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

        if($file_name!="")
        {               
            $ext = explode('.',$_FILES['document']['name']); 
            $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

            if(!in_array($ext[1],$arr_extension))
            {
                $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                redirect(base_url().'nlms/internaluserlead');
                            //redirect($this->module_url_path);  
            }
        }
        $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

        $config['upload_path']   = './uploads/leads/internal/';
        $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
        $config['max_size']      = '40000';
        $config['file_name']     =  $file_name_to_dispaly;
        $config['overwrite']     =  TRUE;

        $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    $arr_insert = array(
					'name'   => trim($this->input->post('name')),
                        'emailid'   => trim($this->input->post('emailid')),
                        'mobile'   => trim($this->input->post('mobile')),
                        'type_of_lead'   => trim($this->input->post('type_of_lead')),
                        'source_of_lead'   => trim($this->input->post('source_of_lead')),
                        'area_of_operation'   => trim($this->input->post('area_of_operation')),
                        'source_of_lead'   => trim($this->input->post('source_of_lead')),
    						  //'type_of_service'   => trim($this->input->post('type_of_service')),
                        'lead_description'   => trim($this->input->post('lead_description')),
                        'document'   => $filename,
                        'link'   => trim($this->input->post('link')));
                    $banner = $this->master_model->insertRecord('nabcons_internaluserlead',$arr_insert);

                    $this->session->set_flashdata('success_message',"Lead Added Successfully.");
                    redirect(base_url().'nlms/internaluserlead');
                }
                else
                { 
                	$aData['msg'] = 'Please Add Valid Captcha';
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
        $this->load->view('front/internallead',$aData);
		//$this->load->view('admin/login',$aData);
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


	 
 
public function assessmentcommercial()
{
		//$this->load->view('front/assessment_deriving_commercial');


  $aData['msg'] = '';
  if(isset($_POST['submit']))
  {
      $this->form_validation->set_rules('name', 'Name','required');
      $this->form_validation->set_rules('emailid', 'Email','required');
      $this->form_validation->set_rules('mobile', 'Mobile Number','required');
      $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
      $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
      $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
      $this->form_validation->set_rules('lead_description', 'Lead Description','required');
      $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
      $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
      $this->form_validation->set_rules('other1', 'Other 1','required');
      $this->form_validation->set_rules('other2', 'Other 2','required');
      $this->form_validation->set_rules('other3', 'Other 3','required');
      $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
      $this->form_validation->set_rules('specialization', 'Specialization','required');
      $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
      $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
      $this->form_validation->set_rules('total_staff', 'Total Staff','required');
      $this->form_validation->set_rules('remark', 'Remark','required');
      $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
      $this->form_validation->set_rules('action', 'Action','required');
      $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');


      if($this->form_validation->run() == FALSE)
      {
         $this->assessmentcommercial();
     }
     else
     {
       $inputCaptcha = $this->input->post('captcha');
       $sessCaptcha = $this->session->userdata('captchaCode');    

       if($inputCaptcha == $sessCaptcha)
       {
           $file_name     = $_FILES['document']['name'];
           $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

           if($file_name!="")
           {               
            $ext = explode('.',$_FILES['document']['name']); 
            $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

            if(!in_array($ext[1],$arr_extension))
            {
                $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                redirect(base_url().'nlms/assessmentcommercial');
                            //redirect($this->module_url_path);  
            }
        }
        $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

        $config['upload_path']   = './uploads/leads/assessmentcommercial/';
        $config['allowed_types'] = '*'; 
        $config['max_size']      = '40000';
        $config['file_name']     =  $file_name_to_dispaly;
        $config['overwrite']     =  TRUE;

        $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
                    $arr_insert = array('name'   => trim($this->input->post('name')),
                        'emailid'   => trim($this->input->post('emailid')),
                        'mobile'   => trim($this->input->post('mobile')),
                        'type_of_lead'   => trim($this->input->post('type_of_lead')),
                        'area_of_operation'   => trim($this->input->post('area_of_operation')),
                        'type_of_service'   => trim($this->input->post('type_of_service')),
                        'lead_description'   => trim($this->input->post('lead_description')),
                        'document'   => $filename,
                        'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
                        'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
                        'other1'   => trim($this->input->post('other1')),
                        'other2'   => trim($this->input->post('other2')),
                        'other3'   => trim($this->input->post('other3')),
                        'total_years_operation'   => trim($this->input->post('total_years_operation')),
                        'specialization'   => trim($this->input->post('specialization')),
                        'years_of_experience'   => trim($this->input->post('years_of_experience')),
                        'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
                        'total_staff'   => trim($this->input->post('total_staff')),
                        'other_details'   => trim($this->input->post('other_details')),
                        'remark'   => trim($this->input->post('remark')),
                        'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
                        'action'   => trim($this->input->post('action')),
                        'assign_employee'   => trim($this->input->post('assign_employee')),
                        'link'   => trim($this->input->post('link')));
                    $banner = $this->master_model->insertRecord('nabcons_assessment_deriving_commercial',$arr_insert);
                    $this->session->set_flashdata('success_message',"Assessment Added Successfully.");
                    redirect(base_url().'nlms/assessmentcommercial');
                }
                else
                { 
                	$aData['msg'] = 'Please Add Valid Captcha';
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
        $this->load->view('front/assessment_deriving_commercial',$aData);
		//$this->load->view('admin/login',$aData);
    }

	// Developed: Satish Aurange
	// Last Updated 23-10-2020
    public function assessmentstage()
    {
		//$this->load->view('front/assessmentstage');


      $aData['msg'] = '';
      if(isset($_POST['submit']))
      {
          $this->form_validation->set_rules('name', 'Name','required');
          $this->form_validation->set_rules('emailid', 'Email','required');
          $this->form_validation->set_rules('mobile', 'Mobile Number','required');
          $this->form_validation->set_rules('core_sector_business', 'Core Sector of Business','required');
          $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
          $this->form_validation->set_rules('lead_description', 'Lead Description','required');
          $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
          $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
          $this->form_validation->set_rules('other1', 'Other 1','required');
          $this->form_validation->set_rules('other2', 'Other 2','required');
          $this->form_validation->set_rules('other3', 'Other 3','required');
          $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
          $this->form_validation->set_rules('specialization', 'Specialization','required');
          $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
          $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
          $this->form_validation->set_rules('total_staff', 'Total Staff','required');
          $this->form_validation->set_rules('remark', 'Remark','required');
          $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
          $this->form_validation->set_rules('action', 'Action','required');
          $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');


          if($this->form_validation->run() == FALSE)
          {
             $this->assessmentstage();
         }
         else
         {
           $inputCaptcha = $this->input->post('captcha');
           $sessCaptcha = $this->session->userdata('captchaCode');    

           if($inputCaptcha == $sessCaptcha)
           {
               $file_name     = $_FILES['document']['name'];
               $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

               if($file_name!="")
               {               
                $ext = explode('.',$_FILES['document']['name']); 
                $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                if(!in_array($ext[1],$arr_extension))
                {
                    $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                    redirect(base_url().'nlms/assessmentstage');
                            //redirect($this->module_url_path);  
                }
            }
            $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

            $config['upload_path']   = './uploads/leads/assessmentstage/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
            $config['max_size']      = '40000';
            $config['file_name']     =  $file_name_to_dispaly;
            $config['overwrite']     =  TRUE;

            $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
                    $arr_insert = array('name'   => trim($this->input->post('name')),
                        'emailid'   => trim($this->input->post('emailid')),
                        'mobile'   => trim($this->input->post('mobile')),
                        'core_sector_business'   => trim($this->input->post('core_sector_business')),
                        'type_of_service'   => trim($this->input->post('type_of_service')),
                        'lead_description'   => trim($this->input->post('lead_description')),
                        'document'   => $filename,
                        'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
                        'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
                        'other1'   => trim($this->input->post('other1')),
                        'other2'   => trim($this->input->post('other2')),
                        'other3'   => trim($this->input->post('other3')),
                        'total_years_operation'   => trim($this->input->post('total_years_operation')),
                        'specialization'   => trim($this->input->post('specialization')),
                        'years_of_experience'   => trim($this->input->post('years_of_experience')),
                        'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
                        'total_staff'   => trim($this->input->post('total_staff')),
                        'other_details'   => trim($this->input->post('other_details')),
                        'remark'   => trim($this->input->post('remark')),
                        'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
                        'action'   => trim($this->input->post('action')),
                        'assign_employee'   => trim($this->input->post('assign_employee')),
                        'link'   => trim($this->input->post('link')));
                    $this->master_model->insertRecord('nabcons_assessment_stage',$arr_insert);

                    $this->session->set_flashdata('success_message',"Assessment Stage Added Successfully.");
                    redirect(base_url().'nlms/assessmentstage');
                }
                else
                { 
                	$aData['msg'] = 'Please Add Valid Captcha';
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
        $this->load->view('front/assessmentstage',$aData);
		//$this->load->view('admin/login',$aData);
    }

	// Developed: Satish Aurange
	// Last Updated 28-10-2020
    public function verticalsubmission()
    {
		
      $vertical_submission_record = $this->master_model->getRecords("nabcons_verticalsubmission",array('lead_id'=>$this->uri->segment('4')));
      
      $aData['msg'] = '';
      if(isset($_POST['submit']) || isset($_POST['save_as_draft']))
      {
          
          $this->form_validation->set_rules('costempid', 'Employee Id','required');
          $this->form_validation->set_rules('costempname', 'Employee Name','required');
          $this->form_validation->set_rules('costfinalsubmissiondate', 'Date of Final Submission','required');

          if($this->form_validation->run() == TRUE)
          {
                $arr_insert = array(
                'lead_id'=>$this->uri->segment(4),
                'costempid'   => trim($this->input->post('costempid')),
                'costempname'   => trim($this->input->post('costempname')),
                'costfinalsubmissiondate'   => trim($this->input->post('costfinalsubmissiondate')));


              
             if(!empty($vertical_submission_record))
             {
                 
                $this->master_model->updateRecord('nabcons_verticalsubmission',$arr_insert,array('lead_id'=>$vertical_submission_record[0]['lead_id']));
                if($this->input->post('save_as_draft')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 0
                  );

                  $this->master_model->updateRecord("nabcons_verticalsubmission",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                }

                if($this->input->post('submit')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 1
                  );
                  $this->master_model->updateRecord("nabcons_verticalsubmission",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                  $assign_emp_data = array(
                   
                    'costing_by'=>$this->input->post('costempid'),
                    'vertical_submission_date' => date('Y-m-d')
                  );
                  
                  $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                }
              }
              else {
                  
                $this->master_model->insertRecord('nabcons_verticalsubmission',$arr_insert);

                if($this->input->post('save_as_draft')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 0
                  );

                  $this->master_model->updateRecord("nabcons_verticalsubmission",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                }
                
                if($this->input->post('submit')!='')
                {
                  $assign_emp_data = array(
                    'costing_by'=>$this->input->post('costempid'),
                    'vertical_submission_date' => date('Y-m-d')
                  );
                  
                  $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                  
                    
                  $assign_flag = array(
                    'final_submit' => 1
                  );
                  
                  $this->master_model->updateRecord("nabcons_verticalsubmission",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                  
                }
              }

             $this->session->set_flashdata('success_message',"Vertical Submission Added Successfully.");
             redirect($this->module_url_path);


         }
     }
    
    $page_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment(4)));
    $this->arr_view_data['page_info']       = $page_info;
   
     $this->arr_view_data['vertical_submission_record'] = $vertical_submission_record;
     $this->arr_view_data['page_title']      = "Vertical Spoc Allotment";
     $this->arr_view_data['module_title']    = $this->module_title;
     $this->arr_view_data['module_url_path'] = $this->module_url_path;

     $this->arr_view_data['middle_content']  = $this->module_view_folder."add_vertical_submission";
     $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	   //$this->load->view('admin/login',$aData);
 }

 public function prebidquery()
 {
		$prebid_query_record = $this->master_model->getRecords("nabcons_prebid_query",array('lead_id'=>$this->uri->segment('4')));


  $aData['msg'] = '';
  if(isset($_POST['submit']) || isset($_POST['save_as_draft']))
  {

    $this->form_validation->set_rules('document', 'Copy of Prebid Query','callback_handle_upload[add]');
    $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
    $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
    $this->form_validation->set_rules('remark', 'Remark','required');
    $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');

    if($this->form_validation->run() == TRUE)
    {

        $file_name     = $_FILES['document']['name'];
        $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
        $config['upload_path']   = './uploads/leads/prebidquery/';
        $config['allowed_types'] = '*'; 
        $config['max_size']      = '40000';
        $config['file_name']     =  $file_name_to_dispaly;
        $config['overwrite']     =  TRUE;

        $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors(); 
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect(base_url().'webmanager/nlms/leads');
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    

                    $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                         'lead_id'=>$this->uri->segment(4),
                        'uploaded_date'   => $this->input->post('uploaded_date'),
                        'assign_for_review'   => trim($this->input->post('assign_for_review')),
                        'assign_emp_name'   => trim($this->input->post('assign_emp_name')),
                        'copy_prebid_query'   => $filename,
                        'remark'   => trim($this->input->post('remark')));

                if(!empty($prebid_query_record))
                {
                  $this->master_model->updateRecord('nabcons_prebid_query',$arr_insert,array('lead_id'=>$prebid_query_record[0]['lead_id']));
                  if($this->input->post('save_as_draft')!='')
                  {
                    $assign_flag = array(
                      'final_submit' => 0
                    );

                    $this->master_model->updateRecord("nabcons_prebid_query",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                  }
                  if($this->input->post('submit')!='')
                  {
                    $assign_flag = array(
                      'final_submit' => 1
                    );
                    $this->master_model->updateRecord("nabcons_prebid_query",$assign_flag,array('lead_id'=>$this->uri->segment(4)));

                    $assign_emp_data = array(
                      'prebid_query_date'=>date('Y-m-d'),
                      'prebid_meeting_by'=>$this->input->post('assign_emp_name')
                    );

                   $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                  }
                }
                if(empty($prebid_query_record)) {
                  $this->master_model->insertRecord('nabcons_prebid_query',$arr_insert);
                  if($this->input->post('save_as_draft')!='')
                  {
                    $assign_flag = array(
                      'final_submit' => 0
                    );

                    $this->master_model->updateRecord("nabcons_prebid_query",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                  }
                  if($this->input->post('submit')!='')
                  {
                    $assign_flag = array(
                      'final_submit' => 1
                    );
                    $this->master_model->updateRecord("nabcons_prebid_query",$assign_flag,array('lead_id'=>$this->uri->segment(4)));

                    $assign_emp_data = array(
                      'prebid_query_date'=>date('Y-m-d'),
                      'prebid_meeting_by'=>$this->input->post('assign_emp_name')
                    );

                   $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                  }
                }


                  


                    $this->session->set_flashdata('success_message',"Prebid Query Added Successfully.");
                    redirect(base_url().'webmanager/nlms/leads');


                }

            }

            $this->arr_view_data['prebid_query_record'] = $prebid_query_record;
            $this->arr_view_data['page_title']      = $this->module_title." Prebid Query";
            $this->arr_view_data['module_title']    = $this->module_title;
            $this->arr_view_data['module_url_path'] = $this->module_url_path;

            $this->arr_view_data['middle_content']  = $this->module_view_folder."prebid_query_form";
            $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
        }


	// Developed: Satish Aurange
	// Last Updated 28-10-2020
    public function prebidmeeting()
    { 
	
          $prebid_meeting_record = $this->master_model->getRecords("nabcons_prebid_meeting",array('lead_id'=>$this->uri->segment('4')));
          $aData['msg'] = '';
          if(isset($_POST['submit']) || isset($_POST['save_as_draft']))
          {

            $this->form_validation->set_rules('document', 'Copy of Prebid Meeting','callback_handle_upload[add]');
            $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
            $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
            $this->form_validation->set_rules('remark', 'Remark','required');
            $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');


            if($this->form_validation->run() == TRUE)
            {
               $file_name     = $_FILES['document']['name'];

               $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

               $config['upload_path']   = './uploads/leads/prebidmeeting/';
               $config['allowed_types'] = '*'; 
               $config['max_size']      = '40000';
               $config['file_name']     =  $file_name_to_dispaly;
               $config['overwrite']     =  TRUE;

               $this->load->library('upload',$config);
               $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                       $data['error'] = $this->upload->display_errors();
                       $this->session->set_flashdata('error_message',$this->upload->display_errors());
                       redirect(base_url().'webmanager/nlms/leads');  
                   }

                   if($file_name!="")
                   {
                    $file_name = $this->upload->data();
                    $filename = $file_name_to_dispaly;
                }

                else
                {
                    $filename = $this->input->post('document',TRUE);
                }


                $arr_insert = array(
                    'lead_id'=>$this->uri->segment(4),
                    'uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                    'uploaded_date'   => $this->input->post('uploaded_date'),
                    'assign_for_review'   => trim($this->input->post('assign_for_review')),
                    'assign_emp_name'   => trim($this->input->post('assign_emp_name')),
                    'copy_prebid_meeting'   => $filename,
                    'remark'   => trim($this->input->post('remark')));


                

              if(!empty($prebid_meeting_record))
              {
                $this->master_model->updateRecord('nabcons_prebid_meeting',$arr_insert,array('lead_id'=>$this->uri->segment('4')));
                if($this->input->post('save_as_draft')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 0
                  );

                  $this->master_model->updateRecord("nabcons_prebid_meeting",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                }
                if($this->input->post('submit')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 1
                  );
                  $this->master_model->updateRecord("nabcons_prebid_meeting",$assign_flag,array('lead_id'=>$this->uri->segment(4)));

                  $assign_emp_data = array(
                    'prebid_meeting_date'=>date('Y-m-d'),
                    'costing_by'=>$this->input->post('assign_emp_name')
                  );

                  $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                }
              }
              if(empty($prebid_meeting_record))
              {
                $this->master_model->insertRecord('nabcons_prebid_meeting',$arr_insert);
                if($this->input->post('save_as_draft')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 0
                  );

                  $this->master_model->updateRecord("nabcons_prebid_meeting",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                }
                if($this->input->post('submit')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 1
                  );
                  $this->master_model->updateRecord("nabcons_prebid_meeting",$assign_flag,array('lead_id'=>$this->uri->segment(4)));

                  $assign_emp_data = array(
                    'prebid_meeting_date'=>date('Y-m-d'),
                    'costing_by'=>$this->input->post('assign_emp_name')
                  );

                  $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                }
              }

                 


                $this->session->set_flashdata('success_message',"Employee Dashboard Prebid Meeting Added Successfully.");
                redirect(base_url().'webmanager/nlms/leads');
            }
        }
        $this->arr_view_data['prebid_meeting_record'] = $prebid_meeting_record;
        $this->arr_view_data['page_title']      = $this->module_title." Prebid Meeting";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;

        $this->arr_view_data['middle_content']  = $this->module_view_folder."prebid_meeting_form";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

	// Developed: Satish Aurange
	// Last Updated 28-10-2020
    public function costing()
    {
		  $costing_record = $this->master_model->getRecords("nabcons_costing",array('lead_id'=>$this->uri->segment('4')));

      $aData['msg'] = '';
      if(isset($_POST['submit']) || isset($_POST['save_as_draft']))
      {
       $this->form_validation->set_rules('document', 'Copy of Prebid Meeting','callback_handle_upload[add]');

       $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
       $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
       $this->form_validation->set_rules('remark', 'Remark','required');
       $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');


       if($this->form_validation->run() == TRUE)
       {
         $file_name     = $_FILES['document']['name'];
         $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

         $config['upload_path']   = './uploads/leads/costing/';
         $config['allowed_types'] = '*'; 
         $config['max_size']      = '40000';
         $config['file_name']     =  $file_name_to_dispaly;
         $config['overwrite']     =  TRUE;

         $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('document'))
                {  
                    $data['error'] = $this->upload->display_errors();
                    $this->session->set_flashdata('error_message',$this->upload->display_errors());
                   redirect(base_url().'webmanager/nlms/leads');
                }

                if($file_name!="")
                {
                    $file_name = $this->upload->data();
                    $filename = $file_name_to_dispaly;
                }

                else
                {
                    $filename = $this->input->post('document',TRUE);
                }
                

                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                    'lead_id'=>$this->uri->segment(4),  
                    'uploaded_date'   => $this->input->post('uploaded_date'),
                    'assign_for_review'   => trim($this->input->post('assign_for_review')),
                    'assign_emp_name'   => trim($this->input->post('assign_emp_name')),

                    'copy_of_costing'   => $filename,
                    'remark'   => trim($this->input->post('remark')));
                
                

              if(!empty($costing_record))
              {
                $this->master_model->updateRecord('nabcons_costing',$arr_insert,array('lead_id'=>$costing_record[0]['lead_id']));
                if($this->input->post('save_as_draft')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 0
                  );

                  $this->master_model->updateRecord("nabcons_costing",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                }
                if($this->input->post('submit')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 1
                  );
                  $this->master_model->updateRecord("nabcons_costing",$assign_flag,array('lead_id'=>$this->uri->segment(4)));

                  $assign_emp_data = array(
                    'closing_lead_by'=>trim($this->input->post('assign_for_review')),
                    'costing_date'=>date('Y-m-d')
                  );
                    
                    
                    // Email sent start
                    $leadInfo = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment('4')));
                    
                    if(!empty($leadInfo))
                      {
                          $leadName = $leadInfo[0]['name'];
                      }
                      else
                      {
                          $leadName = '';
                      }
                          $emp_record = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$this->input->post('assign_for_review')));
                          if(!empty($emp_record))
                          {
                              $empEmail = $emp_record[0]['email'];
                              $empName = $emp_record[0]['full_name'];
                              
                              $message_email_type = "Hello, <strong>". $empName ."</strong> <br/><br/>";
                              $message_email_type.= "You are Assigned for Final Vertical Submission for following Lead.<br/><br/>";
                              $message_email_type.= "Lead Name: <strong>". $leadName ."</strong> <br/><br/>";
                            
                              $message_email_type.= " Regards, <br/>";
                              $message_email_type.= "NABCONS Team";
                               
                              $info_arr = array('from'=>$this->config->item('from_email'),
                
                                  'to'=>$empEmail,
                
                                  'subject'=> $this->config->item('PROJECT_NAME').' Alert',
                
                                  'message'=>$message_email_type); 
                            
                                $this->emailsending->sendmail($info_arr);
                            
                                  
                          }
              // Email sent end
                  $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                }
              }

              if(empty($costing_record))
              {
                $this->master_model->insertRecord('nabcons_costing',$arr_insert);
                if($this->input->post('save_as_draft')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 0
                  );

                  $this->master_model->updateRecord("nabcons_costing",$assign_flag,array('lead_id'=>$this->uri->segment(4)));
                }
                if($this->input->post('submit')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 1
                  );
                  $this->master_model->updateRecord("nabcons_costing",$assign_flag,array('lead_id'=>$this->uri->segment(4)));

                  $assign_emp_data = array(
                    'closing_lead_by'=>trim($this->input->post('assign_for_review')),
                    'costing_date'=>date('Y-m-d')
                  );
                  
                  
                  
                  // Email sent start
                    $leadInfo = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment('4')));
                    
                    if(!empty($leadInfo))
                      {
                          $leadName = $leadInfo[0]['name'];
                      }
                      else
                      {
                          $leadName = '';
                      }
                          $emp_record = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$this->input->post('assign_for_review')));
                          if(!empty($emp_record))
                          {
                              $empEmail = $emp_record[0]['email'];
                              $empName = $emp_record[0]['full_name'];
                              
                              $message_email_type = "Hello, <strong>". $empName ."</strong> <br/><br/>";
                              $message_email_type.= "You are Assigned for Final Vertical Submission for following Lead.<br/><br/>";
                              $message_email_type.= "Lead Name: <strong>". $leadName ."</strong> <br/><br/>";
                            
                              $message_email_type.= " Regards, <br/>";
                              $message_email_type.= "NABCONS Team";
                               
                              $info_arr = array('from'=>$this->config->item('from_email'),
                
                                  'to'=>$empEmail,
                
                                  'subject'=> $this->config->item('PROJECT_NAME').' Alert',
                
                                  'message'=>$message_email_type); 
                            
                                $this->emailsending->sendmail($info_arr);
                            
                                  
                          }
              // Email sent end

                  $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));
                }
              }
                  
                    

                $this->session->set_flashdata('success_message',"Employee Dashboard for Costing Added Successfully.");
                redirect(base_url().'webmanager/nlms/leads');
            }


        }
        
        
        if(!empty($costing_record))
        {
            $page_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$costing_record[0]['lead_id']));
            $this->arr_view_data['page_info']       = $page_info;
        }
        
        $ld_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment(4)));
        $this->arr_view_data['ld_info']       = $ld_info;
        
        $date_record = $this->master_model->getRecords("nabcons_assessment_verification",array('ldid'=>$this->uri->segment('4')));
        $this->arr_view_data['date_record'] = $date_record;

        $documents_record = $this->master_model->getRecords("nabcons_extra_documents",array('ldid' => $this->uri->segment('4')));

        $this->arr_view_data['documents_record'] = $documents_record;

        // $assessment_record = $this->master_model->getRecords("nabcons_assessment",array('ldid'=>$this->uri->segment('4')));
        // $this->arr_view_data['assessment_record'] = $assessment_record;

        // echo "<pre>";
        // print_r($assessment_record);die;
        
        $emid = $this->session->userdata('nabcons_emp_id');
        $emp_name = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$emid));
        $this->arr_view_data['emp_name']       = $emp_name;
        
        $this->arr_view_data['costing_record'] = $costing_record;
        $this->arr_view_data['page_title']      = $this->module_title." Costing and Documentation";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."costing_form";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }


    public function finalverticalsubmission()
    {
        $final_vertical_submission_record = $this->master_model->getRecords("nabcons_final_vertical_submission",array('lead_id'=>$this->uri->segment('4')));
        
      $aData['msg'] = '';
      $aData = array();
	  $aData['error'] = '';
      if(isset($_POST['submit']))
      {
    //   $this->form_validation->set_rules('image[]', 'Copy of Final Quote','callback_handle_upload[add]');
       $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
       $this->form_validation->set_rules('remark', 'Remark','required');
       $this->form_validation->set_rules('assign_for_review', 'Assign Cordinator for Review','required');
       $this->form_validation->set_rules('assign_emp_name', 'Employee Name','required');


       if($this->form_validation->run() == TRUE)
       {
        
                    $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                        'lead_id'=>$this->uri->segment(4),
                        'assign_for_review'   => trim($this->input->post('assign_for_review')),
                        
                        'assign_emp_name'   => trim($this->input->post('assign_emp_name')),
                        'remark'   => trim($this->input->post('remark')));
                    $this->master_model->insertRecord('nabcons_final_vertical_submission',$arr_insert);

                     
                   $assign_emp_data = array(
                    'final_vertical_submission_date'=>date('Y-m-d'),
                     'closing_lead_by'=>$this->input->post('assign_for_review')

                  );
                  
                  
                  
                  
                  
                  
                  
                  // Code for multiple upload
                  $assessment_id =  $this->db->insert_id();
						if(!empty($_FILES['image']['name']))
						{
							 if (!empty($_FILES['image']) && !empty($_FILES['image']['name']))
							 {
							 	$aPost = $this->input->post();
							$countfiles = count($_FILES['image']['name']);
							$aFile = array();
							$bFile = array();
							$files = $_FILES;
							for($i = 0; $i < $countfiles; $i++)
							{ 

								$file_name     = $_FILES['image']['name'][$i];
								$_FILES['image']['name'] = $files['image']['name'][$i];
								$_FILES['image']['type'] = $files['image']['type'][$i];
								$_FILES['image']['tmp_name'] = $files['image']['tmp_name'][$i];
								$_FILES['image']['error'] = $files['image']['error'][$i];
								$_FILES['image']['size'] = $files['image']['size'][$i];    
								$file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
								$config['upload_path']   = './uploads/leads/finalsubmission/';
								$config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip|PNG|JPG|JPEG';
								$config['overwrite'] = TRUE;
								$config['file_name'] = $file_name_to_dispaly;
								//$config['image_document_about'] =$_POST['image_document_about'][$i];
								$this->load->library('upload',$config);
								$this->upload->initialize($config);

								if(!$this->upload->do_upload('image'))
								{
									$aData['error'] = $this->upload->display_errors();
									redirect($this->module_url_path.'/finalverticalsubmission/'.$id);

								}else{
									$aFile[] = $this->upload->data();
								}
							}

							if($aData['error'] == '')
							{  
               
								for($i = 0; $i < count($aFile); $i++){
									$insert_data = array(
										'ldid	'     => $this->uri->segment('4'),
										'submitted_from'     => 'finalverticalsubmission',
										'document_about	'     => $_POST['default_document_about'][$i],
										'document'      => $aFile[$i]['file_name']
									);

									$res = $this->master_model->insertRecord("nabcons_extra_documents",$insert_data);

								}
							}
							 }
							

						}
						// code for multi upload end
                
                
                
                // Email sent start
                    $leadInfo = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment('4')));
                    
                    if(!empty($leadInfo))
                      {
                          $leadName = $leadInfo[0]['name'];
                      }
                      else
                      {
                          $leadName = '';
                      }
                          $emp_record = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$this->input->post('assign_for_review')));
                          if(!empty($emp_record))
                          {
                              $empEmail = $emp_record[0]['email'];
                              $empName = $emp_record[0]['full_name'];
                              
                              $message_email_type = "Hello, <strong>". $empName ."</strong> <br/><br/>";
                              $message_email_type.= "You are Assigned for Close Lead for following Lead.<br/><br/>";
                              $message_email_type.= "Lead Name: <strong>". $leadName ."</strong> <br/><br/>";
                            
                              $message_email_type.= " Regards, <br/>";
                              $message_email_type.= "NABCONS Team";
                               
                              $info_arr = array('from'=>$this->config->item('from_email'),
                
                                  'to'=>$empEmail,
                
                                  'subject'=> $this->config->item('PROJECT_NAME').' Alert',
                
                                  'message'=>$message_email_type); 
                            
                                $this->emailsending->sendmail($info_arr);
                            
                                  
                          }
              // Email sent end
              
              
                $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));

                    $this->session->set_flashdata('success_message',"Final Vertical Submission submitted Successfully.");
                   redirect(base_url().'webmanager/nlms/leads');
                }


            }
            
            if(!empty($final_vertical_submission_record))
            {
            $page_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$final_vertical_submission_record[0]['lead_id']));
            $this->arr_view_data['page_info']       = $page_info;
            }
            $emid = $this->session->userdata('nabcons_emp_id');
            $emp_name = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$emid));
            $this->arr_view_data['emp_name']       = $emp_name;
            
            $ld_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment(4)));
            $this->arr_view_data['ld_info']       = $ld_info;
            
            $this->db->where('submitted_from','finalverticalsubmission');
			$this->arr_view_data['finalquoteDoc'] =$finalquoteDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $this->uri->segment(4)));
            
            $Copy_of_Costing = $this->master_model->getRecords("nabcons_costing",array('lead_id'=>$this->uri->segment('4')));
            $this->arr_view_data['Copy_of_Costing'] = $Copy_of_Costing;
            
            $this->arr_view_data['final_vertical_submission_record'] = $final_vertical_submission_record;
            $this->arr_view_data['page_title']      = $this->module_title." Final Vertical Submission";
            $this->arr_view_data['module_title']    = $this->module_title;
            $this->arr_view_data['module_url_path'] = $this->module_url_path;
            $this->arr_view_data['middle_content']  = $this->module_view_folder."final_submission_form";
            $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
        }


	 
        public function closinglead()
        {
		   $closing_lead_record = $this->master_model->getRecords("nabcons_closing_lead",array('lead_id'=>$this->uri->segment('4')));	

          $aData['msg'] = '';
          $aData = array();
	      $aData['error'] = '';
          if(isset($_POST['submit']))
          {
            $this->form_validation->set_rules('cordinatorname', 'Cordinator Name','required');
            $this->form_validation->set_rules('closingremark', 'Closing Remarks','required');
            $this->form_validation->set_rules('status', 'Status','required');
            $this->form_validation->set_rules('date', 'Date','required');


            if($this->form_validation->run() == TRUE)
            {

                $arr_insert = 
                array(
                  'lead_id'   => $this->uri->segment(4),
                  'cordinatorname'   => trim($this->input->post('cordinatorname')),
                'closingremark'   => trim($this->input->post('closingremark')),
                'status'   => trim($this->input->post('status')),
                'date'   => trim($this->input->post('date')));
                $this->master_model->insertRecord('nabcons_closing_lead',$arr_insert);
                   
                  $assign_emp_data = array(
                    'closing_lead_date'=>date('Y-m-d'),
                    'lead_final_status'=>trim($this->input->post('status'))
                  );
                
                
                
                
                
                // Code for multiple upload
                  $assessment_id =  $this->db->insert_id();
						if(!empty($_FILES['image']['name']))
						{
							 if (!empty($_FILES['image']) && !empty($_FILES['image']['name']))
							 {
							 	$aPost = $this->input->post();
							$countfiles = count($_FILES['image']['name']);
							$aFile = array();
							$bFile = array();
							$files = $_FILES;
							for($i = 0; $i < $countfiles; $i++)
							{ 

							    //as same number of files are present, no need of separate for loop for image and thumbnail image

								
								$file_name     = $_FILES['image']['name'][$i];
								$_FILES['image']['name'] = $files['image']['name'][$i];
								$_FILES['image']['type'] = $files['image']['type'][$i];
								$_FILES['image']['tmp_name'] = $files['image']['tmp_name'][$i];
								$_FILES['image']['error'] = $files['image']['error'][$i];
								$_FILES['image']['size'] = $files['image']['size'][$i];    
								$file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
								$config['upload_path']   = './uploads/leads/closinglead/';
								$config['allowed_types'] = 'pdf|doc|zip|PDF';
								$config['overwrite'] = TRUE;
								$config['file_name'] = $file_name_to_dispaly;
								//$config['image_document_about'] =$_POST['image_document_about'][$i];
								$this->load->library('upload',$config);
								$this->upload->initialize($config);

								if(!$this->upload->do_upload('image'))
								{
									$aData['error'] = $this->upload->display_errors();
									redirect($this->module_url_path.'/closinglead/'.$id);

								}else{
									$aFile[] = $this->upload->data();
								}
							}

							if($aData['error'] == '')
							{  
               
								for($i = 0; $i < count($aFile); $i++){
									$insert_data = array(
										'ldid	'     => $this->uri->segment('4'),
										'submitted_from'     => 'closinglead',
										'document_about	'     => $_POST['default_document_about'][$i],
										'document'      => $aFile[$i]['file_name']
									);

									$res =    $this->master_model->insertRecord("nabcons_extra_documents",$insert_data);

								}
							}
							 }
							

						}
						// code for multi upload end
						
				
						
                $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$this->uri->segment(4)));

                $this->session->set_flashdata('success_message',"Lead Status Updated Successfully.");
                redirect(base_url().'webmanager/nlms/leads');
            }
        
            }
           
           if(!empty($closing_lead_record))
            {
            $page_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$closing_lead_record[0]['lead_id']));
            $this->arr_view_data['page_info']       = $page_info;
            }
            $this->arr_view_data['closing_lead_record'] = $closing_lead_record;
            
            $emid = $this->session->userdata('nabcons_emp_id');
            $emp_name = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$emid));
            $this->arr_view_data['emp_name']       = $emp_name;
            
            $this->db->where('submitted_from','closinglead');
			$this->arr_view_data['closeleadDoc'] =$closeleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $this->uri->segment(4)));
 
            $this->arr_view_data['page_title']      = $this->module_title." Closing the Lead";
            $this->arr_view_data['module_title']    = $this->module_title;
            $this->arr_view_data['module_url_path'] = $this->module_url_path;
            $this->arr_view_data['middle_content']  = $this->module_view_folder."close_lead_form.php";
            $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
}

	// Developed: Satish Aurange
	// Last Updated 28-10-2020
public function switchlanguage() 
{
   $lang_val= $this->session->userdata('site_lang');
   if($lang_val == 'EN')
      $language = 'MA';
  else
      $language = 'EN';
  $this->session->set_userdata('site_lang', $language);
        //redirect(base_url().'home');
        // $this->load->view('front/switchlanguage');
  redirect(base_url().'nlms/switchlanguageview');
}

public function switchlanguageview()
{
  $this->load->view('front/switchlanguage');	
}


	// Developed: Satish Aurange
	// Last Updated 24-10-2020
public function internalleadadd()
{
   $this->form_validation->set_rules('name', 'Name','required');
   $this->form_validation->set_rules('emailid', 'Email','required');
   $this->form_validation->set_rules('mobile', 'Mobile Number','required');
   $this->form_validation->set_rules('source_of_lead', 'Source of Lead','required');
   $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    //$this->form_validation->set_rules('link', 'Link','required');
   $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
   $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
	   // $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    //$this->form_validation->set_rules('document', 'Document','required');

   if($this->form_validation->run() == FALSE)
   {
     $this->internaluserlead();
 }
 else
 {

   $file_name     = $_FILES['document']['name'];
   $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

   if($file_name!="")
   {               
    $ext = explode('.',$_FILES['document']['name']); 
    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
    if(!in_array($ext[1],$arr_extension))
    {
        $this->session->set_flashdata('error_message','Please upload png/jpg files.');
        redirect(base_url().'nlms/internaluserlead');
                            //redirect($this->module_url_path);  
    }
}
$file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

$config['upload_path']   = './uploads/leads/internal/';
$config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
$config['max_size']      = '40000';
$config['file_name']     =  $file_name_to_dispaly;
$config['overwrite']     =  TRUE;

$this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
                    $arr_insert = array('name'   => trim($this->input->post('name')),
                        'emailid'   => trim($this->input->post('emailid')),
                        'mobile'   => trim($this->input->post('mobile')),
                        'type_of_lead'   => trim($this->input->post('type_of_lead')),
                        'source_of_lead'   => trim($this->input->post('source_of_lead')),
                        'area_of_operation'   => trim($this->input->post('area_of_operation')),
                        'source_of_lead'   => trim($this->input->post('source_of_lead')),
    						  //'type_of_service'   => trim($this->input->post('type_of_service')),
                        'lead_description'   => trim($this->input->post('lead_description')),
                        'document'   => $filename,
                        'link'   => trim($this->input->post('link')));
                    $banner = $this->master_model->insertRecord('nabcons_internaluserlead',$arr_insert);

                    $this->session->set_flashdata('success_message',"Lead Added Successfully.");
                    redirect(base_url().'nlms/internaluserlead');

                }
            }


	// Developed: Satish Aurange
	// Last Updated 26-10-2020
            public function externalleadadd()
            {
               $this->form_validation->set_rules('name', 'Name','required');
               $this->form_validation->set_rules('emailid', 'Email','required');
               $this->form_validation->set_rules('mobile', 'Mobile Number','required');
               $this->form_validation->set_rules('core_sector_business', 'Sector of Business','required');
               $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    //$this->form_validation->set_rules('link', 'Link','required');
               $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    //$this->form_validation->set_rules('document', 'Document','required');

               if($this->form_validation->run() == FALSE)
               {
                 $this->externaluserlead();
             }
             else
             {
               $file_name     = $_FILES['document']['name'];
               $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

               if($file_name!="")
               {               
                $ext = explode('.',$_FILES['document']['name']); 
                $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                if(!in_array($ext[1],$arr_extension))
                {
                    $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                    redirect($this->module_url_path);  
                }
            }
            $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

            $config['upload_path']   = './uploads/leads/external/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
            $config['max_size']      = '40000';
            $config['file_name']     =  $file_name_to_dispaly;
            $config['overwrite']     =  TRUE;

            $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('document'))
                {  
                    $data['error'] = $this->upload->display_errors();
                    $this->session->set_flashdata('error_message',$this->upload->display_errors());
                    redirect($this->module_url_path);  
                }

                if($file_name!="")
                {
                    $file_name = $this->upload->data();
                    $filename = $file_name_to_dispaly;
                }

                else
                {
                    $filename = $this->input->post('document',TRUE);
                }

                $arr_insert = array('name'   => trim($this->input->post('name')),

                    'emailid'   => trim($this->input->post('emailid')),
                    'mobile'   => trim($this->input->post('mobile')),
                    'core_sector_business'   => trim($this->input->post('core_sector_business')),
                    'type_of_service'   => trim($this->input->post('type_of_service')),
                    'lead_description'   => trim($this->input->post('lead_description')),
                    'document'   => $filename,
                    'link'   => trim($this->input->post('link')));
                $this->master_model->insertRecord('nabcons_externaluserlead',$arr_insert);
                $this->session->set_flashdata('success_message',"Lead Added Successfully.");
                redirect(base_url().'nlms/externaluserlead');
            }

        }








	// Developed: Satish Aurange
	// Last Updated 27-10-2020
        public function assessmentcommercialadd()
        {
           $this->form_validation->set_rules('name', 'Name','required');
           $this->form_validation->set_rules('emailid', 'Email','required');
           $this->form_validation->set_rules('mobile', 'Mobile Number','required');
           $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
           $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
           $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
           $this->form_validation->set_rules('lead_description', 'Lead Description','required');
           $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
           $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
           $this->form_validation->set_rules('other1', 'Other 1','required');
           $this->form_validation->set_rules('other2', 'Other 2','required');
           $this->form_validation->set_rules('other3', 'Other 3','required');
           $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
           $this->form_validation->set_rules('specialization', 'Specialization','required');
           $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
           $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
           $this->form_validation->set_rules('total_staff', 'Total Staff','required');
           $this->form_validation->set_rules('remark', 'Remark','required');
           $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
           $this->form_validation->set_rules('action', 'Action','required');
           $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');


           if($this->form_validation->run() == FALSE)
           {
             $this->assessmentcommercial();
         }
         else
         {

           $file_name     = $_FILES['document']['name'];
           $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

           if($file_name!="")
           {               
            $ext = explode('.',$_FILES['document']['name']); 
            $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

            if(!in_array($ext[1],$arr_extension))
            {
                $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                redirect(base_url().'nlms/assessmentcommercial');
                            //redirect($this->module_url_path);  
            }
        }
        $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

        $config['upload_path']   = './uploads/leads/assessmentcommercial/';
        $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
        $config['max_size']      = '40000';
        $config['file_name']     =  $file_name_to_dispaly;
        $config['overwrite']     =  TRUE;

        $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
                    $arr_insert = array('name'   => trim($this->input->post('name')),
                        'emailid'   => trim($this->input->post('emailid')),
                        'mobile'   => trim($this->input->post('mobile')),
                        'type_of_lead'   => trim($this->input->post('type_of_lead')),
                        'area_of_operation'   => trim($this->input->post('area_of_operation')),
                        'type_of_service'   => trim($this->input->post('type_of_service')),
                        'lead_description'   => trim($this->input->post('lead_description')),
                        'document'   => $filename,
                        'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
                        'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
                        'other1'   => trim($this->input->post('other1')),
                        'other2'   => trim($this->input->post('other2')),
                        'other3'   => trim($this->input->post('other3')),
                        'total_years_operation'   => trim($this->input->post('total_years_operation')),
                        'specialization'   => trim($this->input->post('specialization')),
                        'years_of_experience'   => trim($this->input->post('years_of_experience')),
                        'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
                        'total_staff'   => trim($this->input->post('total_staff')),
                        'other_details'   => trim($this->input->post('other_details')),
                        'remark'   => trim($this->input->post('remark')),
                        'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
                        'action'   => trim($this->input->post('action')),
                        'assign_employee'   => trim($this->input->post('assign_employee')),
                        'link'   => trim($this->input->post('link')));
                    $banner = $this->master_model->insertRecord('nabcons_assessment_deriving_commercial',$arr_insert);
                    $this->session->set_flashdata('success_message',"Assessment Added Successfully.");
                    redirect(base_url().'nlms/assessmentcommercial');

                }
            }






	// Developed: Satish Aurange
	// Last Updated 28-10-2020
            public function assessmentstageadd()
            {
               $this->form_validation->set_rules('name', 'Name','required');
               $this->form_validation->set_rules('emailid', 'Email','required');
               $this->form_validation->set_rules('mobile', 'Mobile Number','required');
               $this->form_validation->set_rules('core_sector_business', 'Core Sector of Business','required');
               $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
               $this->form_validation->set_rules('lead_description', 'Lead Description','required');
               $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
               $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
               $this->form_validation->set_rules('other1', 'Other 1','required');
               $this->form_validation->set_rules('other2', 'Other 2','required');
               $this->form_validation->set_rules('other3', 'Other 3','required');
               $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
               $this->form_validation->set_rules('specialization', 'Specialization','required');
               $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
               $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
               $this->form_validation->set_rules('total_staff', 'Total Staff','required');
               $this->form_validation->set_rules('remark', 'Remark','required');
               $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
               $this->form_validation->set_rules('action', 'Action','required');
               $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');


               if($this->form_validation->run() == FALSE)
               {
                 $this->assessmentstage();
             }
             else
             {

               $file_name     = $_FILES['document']['name'];
               $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

               if($file_name!="")
               {               
                $ext = explode('.',$_FILES['document']['name']); 
                $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                if(!in_array($ext[1],$arr_extension))
                {
                    $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                    redirect(base_url().'nlms/assessmentstage');
                            //redirect($this->module_url_path);  
                }
            }
            $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

            $config['upload_path']   = './uploads/leads/assessmentstage/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
            $config['max_size']      = '40000';
            $config['file_name']     =  $file_name_to_dispaly;
            $config['overwrite']     =  TRUE;

            $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
                    $arr_insert = array('name'   => trim($this->input->post('name')),
                        'emailid'   => trim($this->input->post('emailid')),
                        'mobile'   => trim($this->input->post('mobile')),
                        'core_sector_business'   => trim($this->input->post('core_sector_business')),
                        'type_of_service'   => trim($this->input->post('type_of_service')),
                        'lead_description'   => trim($this->input->post('lead_description')),
                        'document'   => $filename,
                        'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
                        'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
                        'other1'   => trim($this->input->post('other1')),
                        'other2'   => trim($this->input->post('other2')),
                        'other3'   => trim($this->input->post('other3')),
                        'total_years_operation'   => trim($this->input->post('total_years_operation')),
                        'specialization'   => trim($this->input->post('specialization')),
                        'years_of_experience'   => trim($this->input->post('years_of_experience')),
                        'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
                        'total_staff'   => trim($this->input->post('total_staff')),
                        'other_details'   => trim($this->input->post('other_details')),
                        'remark'   => trim($this->input->post('remark')),
                        'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
                        'action'   => trim($this->input->post('action')),
                        'assign_employee'   => trim($this->input->post('assign_employee')),
                        'link'   => trim($this->input->post('link')));
                    $banner = $this->master_model->insertRecord('nabcons_assessment_stage',$arr_insert);

                    $this->session->set_flashdata('success_message',"Assessment Stage Added Successfully.");
                    redirect(base_url().'nlms/assessmentstage');

                }
            }





	// Developed: Satish Aurange
	// Last Updated 29-10-2020
            public function verticalsubmissionadd()
            {
               $this->form_validation->set_rules('pqempid', 'Employee Id','required');
               $this->form_validation->set_rules('pqempname', 'Employee Name','required');
               $this->form_validation->set_rules('pqfinalsubmissiondate', 'Date of Final Submission','required');
               $this->form_validation->set_rules('pmempid', 'Employee Id','required');
               $this->form_validation->set_rules('pmempname', 'Employee Name','required');
               $this->form_validation->set_rules('pmfinalsubmissiondate', 'Date of Final Submission','required');
               $this->form_validation->set_rules('costempid', 'Employee Id','required');
               $this->form_validation->set_rules('costempname', 'Employee Name','required');
               $this->form_validation->set_rules('costfinalsubmissiondate', 'Date of Final Submission','required');
               $this->form_validation->set_rules('leadlastsubmissiondate', 'Last date of Submission','required');
               $this->form_validation->set_rules('action', 'Action Taken','required');
               $this->form_validation->set_rules('remark', 'Remark','required');


               if($this->form_validation->run() == FALSE)
               {
                 $this->verticalsubmission();
             }
             else
             {
               $arr_insert = array('pqempid'   => trim($this->input->post('pqempid')),
                'pqempname'   => trim($this->input->post('pqempname')),
                'pqfinalsubmissiondate'   => trim($this->input->post('pqfinalsubmissiondate')),
                'pmempid'   => trim($this->input->post('pmempid')),
                'pmempname'   => trim($this->input->post('pmempname')),
                'pmfinalsubmissiondate'   => trim($this->input->post('pmfinalsubmissiondate')),
                'costempid'   => trim($this->input->post('costempid')),
                'costempname'   => trim($this->input->post('costempname')),
                'costfinalsubmissiondate'   => trim($this->input->post('costfinalsubmissiondate')),
                'leadlastsubmissiondate'   => trim($this->input->post('leadlastsubmissiondate')),
                'action'   => trim($this->input->post('action')),
                'remark'   => trim($this->input->post('remark')));
               $this->master_model->insertRecord('nabcons_verticalsubmission',$arr_insert);

               $this->session->set_flashdata('success_message',"Vertical Submission Added Successfully.");
               redirect(base_url().'nlms/verticalsubmission');

           }
       }







    // Developed: Satish Aurange
	// Last Updated 29-10-2020
       public function prebidqueryadd()
       {
           $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
           $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
           $this->form_validation->set_rules('remark', 'Remark','required');
           $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');

           if($this->form_validation->run() == TRUE)
           {
               $file_name     = $_FILES['copy_prebid_query']['name'];
               $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

               if($file_name!="")
               {               
                $ext = explode('.',$_FILES['copy_prebid_query']['name']); 
                $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                if(!in_array($ext[1],$arr_extension))
                {
                    $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                    redirect(base_url().'nlms/employeedashboardprebidquery');
                            //redirect($this->module_url_path);  
                }
            }
            $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

            $config['upload_path']   = './uploads/leads/employeedashboardprebidquery/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
            $config['max_size']      = '40000';
            $config['file_name']     =  $file_name_to_dispaly;
            $config['overwrite']     =  TRUE;

            $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('copy_prebid_query'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('copy_prebid_query',TRUE);
                    }
                    

                    $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                        'uploaded_date'   => trim($this->input->post('uploaded_date')),
                        'assign_for_review'   => trim($this->input->post('assign_for_review')),
                        'copy_prebid_query'   => $filename,
                        'remark'   => trim($this->input->post('remark')));
                    $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_query',$arr_insert);

                    $this->session->set_flashdata('success_message',"Employee Dashboard Prebid Query Added Successfully.");
                    redirect(base_url().'nlms/employeedashboardprebidquery');

                }
            }




	// Developed: Satish Aurange
	// Last Updated 29-10-2020
            public function employeedashboardprebidmeetingadd()
            {
               $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
               $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
               $this->form_validation->set_rules('remark', 'Remark','required');
               $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');

               if($this->form_validation->run() == FALSE)
               {
                 $this->employeedashboardprebidmeeting();
             }
             else
             {
               $file_name     = $_FILES['copy_prebid_meeting']['name'];
               $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

               if($file_name!="")
               {               
                $ext = explode('.',$_FILES['copy_prebid_meeting']['name']); 
                $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                if(!in_array($ext[1],$arr_extension))
                {
                    $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                    redirect(base_url().'nlms/employeedashboardprebidmeeting');
                            //redirect($this->module_url_path);  
                }
            }
            $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

            $config['upload_path']   = './uploads/leads/employeedashboardprebidmeeting/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
            $config['max_size']      = '40000';
            $config['file_name']     =  $file_name_to_dispaly;
            $config['overwrite']     =  TRUE;

            $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('copy_prebid_meeting'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('copy_prebid_meeting',TRUE);
                    }
                    

                    $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                        'uploaded_date'   => trim($this->input->post('uploaded_date')),
                        'assign_for_review'   => trim($this->input->post('assign_for_review')),
                        'copy_prebid_meeting'   => $filename,
                        'remark'   => trim($this->input->post('remark')));
                    $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_meeting',$arr_insert);

                    $this->session->set_flashdata('success_message',"Employee Dashboard Prebid Meeting Added Successfully.");
                    redirect(base_url().'nlms/employeedashboardprebidmeeting');
                }
            }





	// Developed: Satish Aurange
	// Last Updated 29-10-2020
            public function employeedashboardcostingadd()
            {
               $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
               $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
               $this->form_validation->set_rules('remark', 'Remark','required');
               $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');

               if($this->form_validation->run() == FALSE)
               {
                 $this->employeedashboardcosting();
             }
             else
             {
               $file_name     = $_FILES['copy_of_costing']['name'];
               $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

               if($file_name!="")
               {               
                $ext = explode('.',$_FILES['copy_of_costing']['name']); 
                $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                if(!in_array($ext[1],$arr_extension))
                {
                    $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                    redirect(base_url().'nlms/employeedashboardcosting');
                            //redirect($this->module_url_path);  
                }
            }
            $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

            $config['upload_path']   = './uploads/leads/employeedashboardcosting/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
            $config['max_size']      = '40000';
            $config['file_name']     =  $file_name_to_dispaly;
            $config['overwrite']     =  TRUE;

            $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('copy_of_costing'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('copy_of_costing',TRUE);
                    }
                    

                    $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                        'uploaded_date'   => trim($this->input->post('uploaded_date')),
                        'assign_for_review'   => trim($this->input->post('assign_for_review')),
                        'copy_of_costing'   => $filename,
                        'remark'   => trim($this->input->post('remark')));
                    $this->master_model->insertRecord('nabcons_costing',$arr_insert);

                    $this->session->set_flashdata('success_message',"Employee Dashboard for Costing Added Successfully.");
                    redirect(base_url().'nlms/employeedashboardcosting');
                }
            }



    // Developed: Satish Aurange
	// Last Updated 29-10-2020
            public function finalverticalsubmissionadd()
            {
               $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
               $this->form_validation->set_rules('remark', 'Remark','required');
               $this->form_validation->set_rules('assign_for_review', 'Assign Cordinator for Review','required');

               if($this->form_validation->run() == FALSE)
               {
                 $this->finalverticalsubmission();
             }
             else
             {
               $file_name     = $_FILES['copy_of_final_quote']['name'];
               $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

               if($file_name!="")
               {               
                $ext = explode('.',$_FILES['copy_of_final_quote']['name']); 
                $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                if(!in_array($ext[1],$arr_extension))
                {
                    $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                    redirect(base_url().'nlms/finalverticalsubmission');

                }
            }
            $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

            $config['upload_path']   = './uploads/leads/finalverticalsubmission/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
            $config['max_size']      = '40000';
            $config['file_name']     =  $file_name_to_dispaly;
            $config['overwrite']     =  TRUE;

            $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('copy_of_final_quote'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('copy_of_final_quote',TRUE);
                    }
                    

                    $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
                        'assign_for_review'   => trim($this->input->post('assign_for_review')),
                        'copy_of_final_quote'   => $filename,
                        'remark'   => trim($this->input->post('remark')));
                    $this->master_model->insertRecord('nabcons_final_vertical_submission',$arr_insert);

                    $this->session->set_flashdata('success_message',"Final Vertical Submission Added Successfully.");
                    redirect(base_url().'nlms/finalverticalsubmission');
                }
            }








	// Developed: Satish Aurange
	// Last Updated 29-10-2020
            public function closingleadadd()
            {
               $this->form_validation->set_rules('cordinatorname', 'Cordinator Name','required');
               $this->form_validation->set_rules('closingremark', 'Closing Remarks','required');
               $this->form_validation->set_rules('status', 'Status','required');
               $this->form_validation->set_rules('date', 'Date','required');

               if($this->form_validation->run() == FALSE)
               {
                 $this->closinglead();
             }
             else
             {
               $arr_insert = array('cordinatorname'   => trim($this->input->post('cordinatorname')),
                'closingremark'   => trim($this->input->post('closingremark')),
                'status'   => trim($this->input->post('status')),
                'date'   => trim($this->input->post('date')));
               $this->master_model->insertRecord('nabcons_closing_lead',$arr_insert);

               $this->session->set_flashdata('success_message',"Closing the Lead Added Successfully.");
               redirect(base_url().'nlms/closinglead');

           }
       }
       function handle_upload($type,$secondval)
       {

        if($secondval=="add")
        {
            if (isset($_FILES['document']) && !empty($_FILES['document']['name']))
            {
                $except = array('pdf','PDF','DOCX','docx','xlsx','doc','DOC');

                if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['document']['name']))
                {
                    $this->form_validation->set_message('handle_upload','Please Upload Valid File Type.');
                    return false;  
                }
            }
            else
            {
                $this->form_validation->set_message('handle_upload', $this->module_title." Document Is Required. ");
                return false;
            }


        }
        else
        {  
            if (isset($_FILES['document']) && !empty($_FILES['document']['name']))
            {

                $except = array('pdf','PDF');

                if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['document']['name']))
                {
                    $this->form_validation->set_message('handle_upload','Please Upload PDF File.');
                    return false;  
                }


            } 

        }
    }

    /* Lead section started here added by padmshri */
    public function leads()
	{ 	    
	        $startDate = date('Y-m-d 00:00:00',strtotime($this->input->post('start_date')));
            $endDate = date('Y-m-d 23:59:59',strtotime($this->input->post('end_date')));
            
            if($this->input->post('area_of_operation')!='')
    		{
    			$this->db->where('leads.sectors_or_area_of_operation = "'.trim($this->input->post('area_of_operation')).'"');
    		}
    		if($this->input->post('start_date')!='')
    		{
    			$this->db->where('leads.last_modified >= "'.$startDate.'"');
    		}
    		if($this->input->post('end_date')!='')
    		{
    			$this->db->where('leads.last_modified <= "'.$endDate.'"');
    		}
            
            //$this->db->where("leads.last_modified BETWEEN '$startDate' AND '$endDate'");
	    
	        $this->db->join("assessment", 'assessment.ldid=leads.leadid','left');
			$lead_info =$this->master_model->getRecords("leads",'',array('assessment.*','leads.*','leads.last_modified as leaddate'),array('leadid'=>'desc'));
			//echo $this->db->last_query();exit;
      
			$this->arr_view_data['page_title']      = $this->module_title." List";
			$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['lead_info']       = $lead_info;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."lead_list";
		 
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}


	function handle_upload_leads($type,$secondval)
    {
              
            if($secondval=="add")
            {
                if (isset($_FILES['document']) && !empty($_FILES['document']['name']))
                {
                    $except = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

                    if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['document']['name']))
                    {
                      $this->form_validation->set_message('handle_upload_leads','Please Upload  PNG/JPG/JPEG/PDF/ZIP/DOC  File.');
                     return false;  
                    }
                    
                    
                }
                else
                {
                    $this->form_validation->set_message('handle_upload_leads', $this->module_title." Image  Is Required. ");
                    return false;
                 }

 
            }
            else
            {  
                if (isset($_FILES['document']) && !empty($_FILES['document']['name']))
                {
                    
                       $except = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

                        if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['image_name']['name']))
                        {
                          $this->form_validation->set_message('handle_upload_leads','Please Upload PNG/JPG/JPEG/PDF/ZIP/DOC File.');
                         return false;  
                        }
                        
                    
                } 
                 
            }
      }
    function handle_upload_image($type,$secondval)
    {   
        if($secondval=="add")
        {
            $count = count($_FILES['image']['name']);
            if($_FILES['image']['name']!='')
            {
                for($i=0;$i<$count;$i++)
                {
                  if(!empty($_FILES['image']['name'][$i]))
                  {
                      $except = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
                      if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['image']['name'][$i]))
                      {
                      $this->form_validation->set_message('handle_upload_image','Please Upload PNG/JPG/JPEG/PDF/ZIP/DOC File.');
                       return false;  
                      }
                  }
              }
            }
            else
            {
               $this->form_validation->set_message('handle_upload_image', $this->module_title." Document Is Required. ");
                return false;
            }
        }
        else
        {  
            $count = count($_FILES['image']['name']);
            if($_FILES['image']['name']!='')
            {
                for($i=0;$i<$count;$i++)
                {
                  if(!empty($_FILES['image']['name'][$i]))
                  {
                      $except = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
                      if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['image']['name'][$i]))
                      {
                       $this->form_validation->set_message('handle_upload_image','Please Upload PNG/JPG/JPEG/PDF/ZIP/DOC File.');
                       return false;  
                      }
                  }
              }
            }   
                 
        }
    }
 
	

	public function add_leads()
 	{
 	    $db_bread="";

		if(isset($_POST['submit']))

		{
		    $aData = array();
					$aData['error'] = '';
        
				$this->form_validation->set_rules('name', 'Name','required');		
				$this->form_validation->set_rules('emailid', 'Email','required');		
				$this->form_validation->set_rules('mobile', 'Mobile','required');
				$this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
				$this->form_validation->set_rules('source_of_lead', 'Source of Lead','required');
				$this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
				$this->form_validation->set_rules('lead_description', 'Lead Description','required|max_length[1500]');
				//$this->form_validation->set_rules('document', 'Document','callback_handle_upload_leads[add]');
				$this->form_validation->set_rules('image[]','Documents', 'callback_handle_upload_image[add]');

				if ($this->form_validation->run() == TRUE )
				{
				        
						
						$name              = trim($this->input->post('name'));
						
						$emailid           =  trim($this->input->post('emailid'));
						
						$mobile            = trim($this->input->post('mobile'));
						
						$type_of_lead      = trim($this->input->post('type_of_lead'));
						
						$source_of_lead    = trim($this->input->post('source_of_lead'));
						
						$area_of_operation = trim($this->input->post('area_of_operation'));
						
						$lead_description  = trim($this->input->post('lead_description'));
						
						//$document_about  = trim($this->input->post('document_about'));
						
						$link              = trim($this->input->post('link'));
						
						$last_modified     = date('Y-m-d H:i:s')	;
						
						$leadtype          = '0';  //0 for Internal Lead, 1 for External Lead
                        
                        $lead_added_by =  $this->session->userdata('nabcons_emp_id');
                        
						$insert_data = array(

												'lead_added_by' => $lead_added_by,
												
												'name' => $name,

												'emailid' => $emailid,

												'mobile' => $mobile,

												'type_of_lead' => $type_of_lead,

												'source_of_lead' => $source_of_lead,
												
												'sectors_or_area_of_operation' => $area_of_operation,
												
												'lead_description' => $lead_description,
												
												'link' => $link,
											
												'last_modified' =>$last_modified,

												'leadtype' => $leadtype 

												);

                            $this->db->where('name',$name);
							$leadRecord = $this->master_model->getRecords("nabcons_leads");
							
							if(empty($leadRecord))
							{
							    $inserted_id=$this->master_model->insertRecord("nabcons_leads",$insert_data);
							}
							
							$inserted_id = mysqli_insert_id($this->db->conn_id);
							
							
							
							
							
							
							
							///////////// Nandkishor , leads extra document code
							
							$assessment_id =  $this->db->insert_id();
					if(!empty($_FILES['image']['name']))
					{
					$countfiles = count($_FILES['image']['name']);
					
						if($countfiles>0)
						{
							 if (isset($_FILES['image']) && !empty($_FILES['image']['name']))
							 {
							 	$aPost = $this->input->post();
							$countfiles = count($_FILES['image']['name']);
							$aFile = array();
							$bFile = array();
							$files = $_FILES;
							for($i = 0; $i < $countfiles; $i++)
							{ 

							    //as same number of files are present, no need of separate for loop for image and thumbnail image

								$file_name     = $_FILES['image']['name'][$i];
								$_FILES['image']['name'] = $files['image']['name'][$i];
								$_FILES['image']['type'] = $files['image']['type'][$i];
								$_FILES['image']['tmp_name'] = $files['image']['tmp_name'][$i];
								$_FILES['image']['error'] = $files['image']['error'][$i];
								$_FILES['image']['size'] = $files['image']['size'][$i];    
								$file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
								$config['upload_path']   = './uploads/leads/document/';
								$config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip|PNG|JPG|JPEG';
								$config['overwrite'] = TRUE;
								$config['file_name'] = $file_name_to_dispaly;
								//$config['image_document_about'] =$_POST['image_document_about'][$i];
								$this->load->library('upload',$config);
								$this->upload->initialize($config);

								if(!$this->upload->do_upload('image'))
								{
									$aData['error'] = $this->upload->display_errors();
									$this->session->set_flashdata('error_message',"Please select valid file formate ");
									redirect($this->module_url_path.'/add_leads/');

								}else{
									$aFile[] = $this->upload->data();
								}


							}

							if($aData['error'] == '')
							{  
							    
               
								for($i = 0; $i < count($aFile); $i++){
									$insert_data = array(
										'ldid	'     => $assessment_id,
										'submitted_from'     => 'lead',
										'document_about	'     =>$_POST['image_document_about'][$i],
										'document'      => $aFile[$i]['file_name']
									);

									$res =    $this->master_model->insertRecord("nabcons_extra_documents",$insert_data);

								}
							}
							 }
							

						}
				}
						
						
						// Nandkishor , Leads extra document code end


								$logs_data = array(

											'logs_title'         => 'Add'.$this->module_title,
											
											'logs_description'   => serialize($insert_data),
											
											'logs_previous_data' => NULL,
											
											'logs_emp_id'        =>$this->emp_id,  
											
											'ip_address'         => $this->ip,
											
											'log_type'           => "Add",
											
											'log_created_on'     => $last_modified

									);

									$this->master_model->insertRecord("logs_master",$logs_data);

									

							$this->session->set_flashdata('success_message','Lead added successfully');

							//redirect($this->module_url_path."/edit/".$inserted_id);
							
							redirect($this->module_url_path.'/leads');

				}

		}

		$firstbread = $this->master_model->getRecords("breadcrums",array("index"=>1));
 
 		$secondbread = $this->master_model->getRecords("breadcrums",array("index"=>2));
 
 		$thirdbread = $this->master_model->getRecords("breadcrums",array("index"=>3));

		//print_r($secondbread); exit;

		$this->arr_view_data['page_title']      = " Add Leads";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['secondbread']     = $secondbread;
		$this->arr_view_data['thirdbread']      = $thirdbread;
		$this->arr_view_data['firstbread']      = $firstbread;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_lead";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 
	}

	public function lead_details()
	{
    if(isset($_POST['submit']))
    {
      $leadId = $this->input->post('leadId');
      
      $assign_emp_id = $this->input->post('assign_employee');
      $assign_emp_name = $this->input->post('assign_employee_name');
      if(!empty($assign_emp_id))
      {
        $assign_arr = array('assesment_by' => $assign_emp_id,
                            'lead_assigned_by' => $this->session->userdata('nabcons_emp_id'),
                            'lead_assigned_date' => date('Y-m-d')
        );
        $result = $this->master_model->updateRecord("nabcons_leads",$assign_arr,array('leadid'=>$leadId));
        
        if($result == 1)
        {
          
          $leadInfo = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$leadId));
          
          if(!empty($leadInfo))
          {
              $leadName = $leadInfo[0]['name'];
          }
          else
          {
              $leadName = '';
          }
          
          $emp_record = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$assign_emp_id));
          if(!empty($emp_record))
          {
              $empEmail = $emp_record[0]['email'];
              $empName = $emp_record[0]['full_name'];
              
              
	            $message_email_type = "Hello, <strong>". $empName ."</strong> <br/><br/>";
                $message_email_type.= "You are Assigned as a BDU Coordinator for following Lead.<br/><br/>";
      			$message_email_type.= "Lead Name: <strong>". $leadName ."</strong> <br/><br/>";
      			
      			$message_email_type.= " Regards, <br/>";
      			$message_email_type.= "NABCONS Team"; 
	          			
               
          	  $info_arr = array('from'=>$this->config->item('from_email'),

          				'to'=>$empEmail,

          				'subject'=> $this->config->item('PROJECT_NAME').' Alert',

          				'message'=>$message_email_type); 
            
            
          	 $this->emailsending->sendmail($info_arr);
          	 
	          			
          }
          
          $this->session->set_flashdata('success_message','Assessment Assign Successfully');
          redirect($this->module_url_path.'/lead_details/'.$leadId.'');
        }

      }
    }

		$id        = $this->uri->segment(4);
		$lead_info =  $this->master_model->getRecords("nabcons_leads",array("leadid"=>$id));
		
		$this->db->where('submitted_from','lead');
		$this->arr_view_data['exleadDoc'] =$exleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $id));
 
		$this->arr_view_data['page_title']         = " Detail ".$this->module_title;
		$this->arr_view_data['module_title']       = $this->module_title;
		$this->arr_view_data['module_url_path']    = $this->module_url_path;
		
		$this->arr_view_data['lead_info']          = $lead_info;
		$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($lead_info[0]['last_modified']));
		$this->arr_view_data['middle_content']     = $this->module_view_folder."lead_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}

  /* Lead Status Functionality started here added by Suraj */
  public function lead_status()
  {
    $id = $this->uri->segment(4);
    $lead_info =  $this->master_model->getRecords("nabcons_leads",array("leadid"=>$id));
    $assessment_info =  $this->master_model->getRecords("nabcons_assessment",array("ldid"=>$id));
    $assessment_verification_info =  $this->master_model->getRecords("nabcons_assessment_verification",array("ldid"=>$id));
    $vertical_submission_info =  $this->master_model->getRecords("nabcons_verticalsubmission",array("lead_id"=>$id));
    $prebid_query_info =  $this->master_model->getRecords("nabcons_prebid_query",array("lead_id"=>$id));
    $prebid_meeting_info =  $this->master_model->getRecords("nabcons_prebid_meeting",array("lead_id"=>$id));
    $costing_info =  $this->master_model->getRecords("nabcons_costing",array("lead_id"=>$id));
    $final_vertical_submission_info =  $this->master_model->getRecords("nabcons_final_vertical_submission",array("lead_id"=>$id));
    // echo "<pre>";
    // print_r($final_vertical_submission_info);die;
    $this->arr_view_data['page_title']         = " Detail ".$this->module_title;
    $this->arr_view_data['module_title']       = $this->module_title;
    $this->arr_view_data['module_url_path']    = $this->module_url_path;
    
    $this->arr_view_data['lead_info']          = $lead_info;
    $this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($lead_info[0]['last_modified']));
    $this->arr_view_data['middle_content']     = $this->module_view_folder."lead_status";
    $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
  }
  /* Lead status end */

	/* Lead section started here added by padmshri */
	/*Assessment start here */

	public function removeDocument()
	{
		$arr_data = array();
		$id=$this->input->post('id');
		$this->db->where('id',$id);
		$this->db->where('submitted_from','assessment');
		$arr_data  = $this->master_model->getRecords('nabcons_extra_documents'); 
		$str = '';

		if(!empty($arr_data))
		{
			 $this->db->where('submitted_from','assessment');
			$this->master_model->deleteRecord('nabcons_extra_documents',array('id' => $id));
			$str = "done";
		}
		else
		{
			$str = "error";
		}
		echo $str;
	}

	public function get_employee()
	{
		$arr_data = array();
		$id=$this->input->post('emp_id');
// 		$this->db->where('id',$id);
		//$arr_data  = $this->master_model->getRecords('employee'); 
		$this->db->where('emp_id',$id);
		$arr_data  = $this->master_model->getRecords('employee_master'); 
		$str = '';

		if(!empty($arr_data))
		{
			$str = $arr_data[0]['full_name'];
		}
		else
		{
			$str = "error";
		}
		echo $str;
	}



	public function addcommercial()
	{
  	            $id = $this->uri->segment(4);
				$isExists = array();
				$isExists = $this->master_model->getRecords('nabcons_assessment',array('ldid' => $id));
				$this->arr_view_data['emp_name'] = '';
				if(!empty($isExists) && count($isExists) > 0)
				{	
					$empData = getEmpoloyee($isExists[0]['assign_employee']);
					$this->arr_view_data['emp_name'] = !empty($empData)&&$empData['full_name']!=''?$empData['full_name']:'';
                    $this->db->where('submitted_from','assessment');
					$this->arr_view_data['extraDoc'] =$extraDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $id));
				}
        

				$page_info = $data['department_info'] =   $this->master_model->getRecords("nabcons_leads",array("leadid"=>$id));

				if(isset($_POST['submit']) || isset($_POST['save_as_draft']))
				{
					$aData = array();
					$aData['error'] = '';
					$this->form_validation->set_rules('name', 'Name','required');
					$this->form_validation->set_rules('emailid', 'Email','required');
					$this->form_validation->set_rules('mobile', 'Mobile Number','required');
					$this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
					$this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
					$this->form_validation->set_rules('type_of_services', 'Type of Service','required');
				//	$this->form_validation->set_rules('lead_descriptions', 'Lead Description','required');
					$this->form_validation->set_rules('date_of_issue', 'Date of Issue of RFP/RFQ/REOI/Inquiry','required');
					$this->form_validation->set_rules('date_of_submission_bid', 'Date of Submission of Bid/Quote','required');
					$this->form_validation->set_rules('action', 'Action','required');
					$this->form_validation->set_rules('assign_employee', 'Assign Employee','required');	
					if ($this->form_validation->run() == TRUE )
					{
         
						$leadid                   = trim($this->input->post('leadid'));
						$leadName                     = trim($this->input->post('name'));
						$emailid                  =  trim($this->input->post('emailid'));
						$mobile                   = trim($this->input->post('mobile'));
						$type_of_lead             = trim($this->input->post('type_of_lead'));
                        $lead_description         = trim($this->input->post('lead_description'));
						$area_of_operation        = trim($this->input->post('area_of_operation'));
						$type_of_services         = trim($this->input->post('type_of_services'));
						$lead_description         = trim($this->input->post('lead_descriptions'));
						$link                     = trim($this->input->post('link'));
					
						$sectoral_eligibility       = trim($this->input->post('sectoral_eligibility'));
						$financial_eligibility       = trim($this->input->post('financial_eligibility'));
						$experience_eligibility       = trim($this->input->post('experience_eligibility'));
						$human_resource_eligibility       = trim($this->input->post('human_resource_eligibility'));
						$details       = trim($this->input->post('details'));
						
						$date_of_issue = trim($this->input->post('date_of_issue'));
						
						$last_date_sending_query = trim($this->input->post('last_date_sending_query'));
						$date_of_prebid_meeting = trim($this->input->post('date_of_prebid_meeting'));
						$date_of_submission_bid = trim($this->input->post('date_of_submission_bid'));
						
						$date_submission_tender = trim($this->input->post('date_submission_tender'));
						$date_technical_bid_opening = trim($this->input->post('date_technical_bid_opening'));
						$date_financial_bid_opening = trim($this->input->post('date_financial_bid_opening'));
						$date_presentation = trim($this->input->post('date_presentation'));
						$action                   = trim($this->input->post('action'));
						$assign_employee          = trim($this->input->post('assign_employee'));
						
						if($sectoral_eligibility == 'yes')
						{
						    $sec_eli = 'yes';
						}
						else
						{
						    $sec_eli = 'no';
						}
						
						if($financial_eligibility == 'yes')
						{
						    $fin_eli = 'yes';
						}
						else
						{
						    $fin_eli = 'no';
						}
						
						if($experience_eligibility == 'yes')
						{
						    $exp_eli = 'yes';
						}
						else
						{
						    $exp_eli = 'no';
						}
						
						if($human_resource_eligibility == 'yes')
						{
						    $hum_eli = 'yes';
						}
						else
						{
						    $hum_eli = 'no';
						}
						
						
						$last_modified = date('Y-m-d H:i:S');
						
						$update_data = array(

							'ldid' => $leadid,
							
							'sectoral_eligibility'=>$sec_eli,
							'financial_eligibility'=>$fin_eli,
							'experience_eligibility'=>$exp_eli,
							'human_resource_eligibility'=>$hum_eli,
							'details'=>$details,
							'action'=>$action,
							'assign_employee'=>$assign_employee,
							'date_of_issue'=>$date_of_issue,
				            'last_date_sending_query'=>$last_date_sending_query,
				            'date_of_prebid_meeting'=>$date_of_prebid_meeting,
				            'date_of_submission_bid'=>$date_of_submission_bid,
			
				            'date_submission_tender'=>$date_submission_tender,
				            'date_technical_bid_opening'=>$date_technical_bid_opening,
				            'date_financial_bid_opening'=>$date_financial_bid_opening,
				            'date_presentation'=>$date_presentation,
						
							'last_modified' =>$last_modified
						);


						$logs_data = array(

							'logs_title' => 'Update'.$this->module_title,

							'logs_description' => serialize($update_data),

							'logs_previous_data' => serialize($page_info),

							'logs_emp_id' =>$this->emp_id,  

							'ip_address' => $this->ip,

							'log_type' => "Update",

							'log_created_on' => $last_modified

						);


						$this->master_model->insertRecord("logs_master",$logs_data);
             

						if(!empty($isExists) && count($isExists) > 0)
						{
              $lead_data = array('type_of_lead'=> $type_of_lead,'sectors_or_area_of_operation'=> $area_of_operation,'type_of_service'=>$type_of_services, 'lead_description' => $lead_description);
              $this->master_model->updateRecord("nabcons_leads",$lead_data,array('leadid'=>$this->uri->segment('4')));
							$this->master_model->updateRecord("nabcons_assessment",$update_data,array('	adcid' => $isExists[0]['adcid']));
							$this->session->set_flashdata('success_message','Assessment Updated successfully');
						}
						else
						{
              $lead_data = array('type_of_lead'=> $type_of_lead,'sectors_or_area_of_operation'=> $area_of_operation,'type_of_service'=>$type_of_services, 'lead_description' => $lead_description);
              $this->master_model->updateRecord("nabcons_leads",$lead_data,array('leadid'=>$this->uri->segment('4')));
              $lead_data = array('type_of_lead'=> $type_of_lead,'sectors_or_area_of_operation'=> $area_of_operation,'type_of_service'=>$type_of_services);
              $this->master_model->updateRecord("nabcons_leads",$lead_data,array('leadid'=>$this->uri->segment('4')));
							$this->master_model->insertRecord("nabcons_assessment",$update_data);
							$this->session->set_flashdata('success_message','Assessment Added successfully');
						}

            if($this->input->post('save_as_draft')!='')
            {
              $assign_flag = array(
                'final_submit' => 0
              );

              $this->master_model->updateRecord("nabcons_assessment",$assign_flag,array('ldid'=>$leadid));
            }
            if($this->input->post('submit')!='')
            {
                
              $assign_flag = array(
                'final_submit' => 1
              );
              $this->master_model->updateRecord("nabcons_assessment",$assign_flag,array('ldid'=>$leadid));

               $assign_emp_data = array(
                'verification_by'=>$assign_employee,
                'assesment_date' => date('Y-m-d')
              );
              
              // Email sent start
          $emp_record = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$assign_employee));
          
          if(!empty($emp_record))
          {
              $empEmail = $emp_record[0]['email'];
              $empName = $emp_record[0]['full_name'];
              
              $message_email_type = "Hello, <strong>". $empName ."</strong> <br/><br/>";
              $message_email_type.= "You have been Assigned for Assessment Verification and Vertical Allotment for following Lead.<br/><br/>";
              $message_email_type.= "Lead Name: <strong>". $leadName ."</strong> <br/><br/>";
            
              $message_email_type.= " Regards, <br/>";
              $message_email_type.= "NABCONS Team";
               
              $info_arr = array('from'=>$this->config->item('from_email'),

                  'to'=>$empEmail,

                  'subject'=> $this->config->item('PROJECT_NAME').' Alert',

                  'message'=>$message_email_type); 
                  
            if($action == 'Forward')
            {
                $this->emailsending->sendmail($info_arr);
            }
                  
          }
              // Email sent end
              
              
              
              $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$leadid));

            }
	

						$assessment_id =  $this->db->insert_id();
						if($id>0)
						{
							 if (!empty($_FILES['image']) && !empty($_FILES['image']['name']))
							 {
							 	$aPost = $this->input->post();
							$countfiles = count($_FILES['image']['name']);
							$aFile = array();
							$bFile = array();
							$files = $_FILES;
							for($i = 0; $i < $countfiles; $i++)
							{ 

							    //as same number of files are present, no need of separate for loop for image and thumbnail image

								
								$file_name     = $_FILES['image']['name'][$i];
								$_FILES['image']['name'] = $files['image']['name'][$i];
								$_FILES['image']['type'] = $files['image']['type'][$i];
								$_FILES['image']['tmp_name'] = $files['image']['tmp_name'][$i];
								$_FILES['image']['error'] = $files['image']['error'][$i];
								$_FILES['image']['size'] = $files['image']['size'][$i];    
								$file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
								$config['upload_path']   = './uploads/leads/document/';
								$config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip|PNG|JPG|JPEG';
								$config['overwrite'] = TRUE;
								$config['file_name'] = $file_name_to_dispaly;
								//$config['image_document_about'] =$_POST['image_document_about'][$i];
								$this->load->library('upload',$config);
								$this->upload->initialize($config);

								if(!$this->upload->do_upload('image'))
								{
									$aData['error'] = $this->upload->display_errors();
									//$this->session->set_flashdata('error_message',"Please select valid file formate ");
									redirect($this->module_url_path.'/addcommercial/'.$id);

								}else{
									$aFile[] = $this->upload->data();
								}
								


							}

							if($aData['error'] == '')
							{  
                // echo "<pre>";print_r($aFile);die;
								for($i = 0; $i < count($aFile); $i++){
									$insert_data = array(
										'ldid	'     => $this->uri->segment('4'),
										'submitted_from'     => 'assessment',
										'document_about	'     => $_POST['default_document_about'][$i],
										'document'      => $aFile[$i]['file_name']
									);

									$res =    $this->master_model->insertRecord("nabcons_extra_documents",$insert_data);

								}
							}
							 }
							

						}
						  redirect(base_url().'webmanager/nlms/leads');	
					//	redirect($this->module_url_path);
					}

				}

 
				
                if(!empty($isExists))
                {
 					$this->arr_view_data['page_title']         = "Edit  Assessment";
				}
				else
				{
 					$this->arr_view_data['page_title']         = "Add Assessment";
				}
                
                $this->db->where('submitted_from','lead');
				$this->arr_view_data['exleadDoc'] =$exleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $id));
			
			$ld_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment(4)));
            $this->arr_view_data['ld_info']       = $ld_info;
      
				$this->arr_view_data['assementData']       = $isExists;
				$this->arr_view_data['page_info']          = $page_info;
				$this->arr_view_data['module_title']       = $this->module_title;
				$this->arr_view_data['module_url_path']    = $this->module_url_path;
 
				$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($page_info[0]['last_modified']));
				
        $this->arr_view_data['middle_content']  = $this->module_view_folder."addcommercial";
				$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
			}
	/*Assessment end  here */

  public function verification()
  {
      $db_bread="";
      $id = $this->uri->segment(4);
      $this->arr_view_data['emp_name'] = '';
      $isExists = array();
      $isExists  =  $assesment_records = $this->master_model->getRecords('assessment',array('ldid' => $id));
      if(!empty($isExists) )
      {

        $empData = getEmpoloyee($isExists[0]['assign_employee']);
        $this->arr_view_data['emp_name'] = !empty($empData)&&$empData['full_name']!=''?$empData['full_name']:'';
      }
       
      
      $this->db->join('leads','leads.leadid=assessment.ldid','left');
      $lead_info = $this->master_model->getRecords("assessment",array("leads.leadid"=>$id));

      $ass_verification_record = $this->master_model->getRecords("assessment_verification",array('ldid'=>$id));
    
      if(isset($_POST['submit']) || isset($_POST['save_as_draft']))
      {
    
      
      $this->form_validation->set_rules('action', 'Action','required');
      $this->form_validation->set_rules('assign_employee', 'Assign Employee','required'); 
          if ($this->form_validation->run() == TRUE )
          {
            $leadName       = trim($this->input->post('name'));
            $sectoral_eligibility       = trim($this->input->post('sectoral_eligibility'));
			$financial_eligibility       = trim($this->input->post('financial_eligibility'));
			$experience_eligibility       = trim($this->input->post('experience_eligibility'));
			$human_resource_eligibility       = trim($this->input->post('human_resource_eligibility'));
			$details       = trim($this->input->post('details'));
          $remark = trim($this->input->post('remark'));
          $date_of_issue = trim($this->input->post('date_of_issue'));
			$last_date_sending_query = trim($this->input->post('last_date_sending_query'));
			$date_of_prebid_meeting = trim($this->input->post('date_of_prebid_meeting'));
			$date_of_submission_bid = trim($this->input->post('date_of_submission_bid'));
          $date_submission_tender = trim($this->input->post('date_submission_tender'));
			$date_technical_bid_opening = trim($this->input->post('date_technical_bid_opening'));
			$date_financial_bid_opening = trim($this->input->post('date_financial_bid_opening'));
			$date_presentation = trim($this->input->post('date_presentation'));
              
              $action = trim($this->input->post('action'));
              $assign_employee = trim($this->input->post('assign_employee'));
            
            if($sectoral_eligibility == 'yes')
						{
						    $sec_eli = 'yes';
						}
						else
						{
						    $sec_eli = 'no';
						}
						
						if($financial_eligibility == 'yes')
						{
						    $fin_eli = 'yes';
						}
						else
						{
						    $fin_eli = 'no';
						}
						
						if($experience_eligibility == 'yes')
						{
						    $exp_eli = 'yes';
						}
						else
						{
						    $exp_eli = 'no';
						}
						
						if($human_resource_eligibility == 'yes')
						{
						    $hum_eli = 'yes';
						}
						else
						{
						    $hum_eli = 'no';
						}
						

              $last_modified = date('Y-m-d H:i:S');
              $update_data = array(
                          'adcid' => $id,
                          'ldid'  => $lead_info[0]['ldid'],
                            'sectoral_eligibility'=>$sec_eli,
    						'financial_eligibility'=>$fin_eli,
    						'experience_eligibility'=>$exp_eli,
    						'human_resource_eligibility'=>$hum_eli,
    						'details'=>$details,
                          'remark'=>$remark,
                          'action'=>$action,
                          'assign_employee'=>$assign_employee,
                          'date_of_issue'=>$date_of_issue,
				            'last_date_sending_query'=>$last_date_sending_query,
				            'date_of_prebid_meeting'=>$date_of_prebid_meeting,
				            'date_of_submission_bid'=>$date_of_submission_bid,
                          'date_submission_tender'=>$date_submission_tender,
				            'date_technical_bid_opening'=>$date_technical_bid_opening,
				            'date_financial_bid_opening'=>$date_financial_bid_opening,
				            'date_presentation'=>$date_presentation,
                          'last_modified' =>$last_modified
                          );
              
                  
                  $logs_data = array(

                      'logs_title' => 'Update'.$this->module_title,

                      'logs_description' => serialize($update_data),

                      'logs_previous_data' => serialize($lead_info),

                      'logs_emp_id' =>$this->emp_id,  

                      'ip_address' => $this->ip,

                      'log_type' => "Update",

                      'log_created_on' => $last_modified

                  );

                   
                    $this->master_model->insertRecord("logs_master",$logs_data);

                    // $assign_arr = array('vertical_submission_by'=>$assign_employee);


                    if(!empty($isExists) && count($isExists) > 0)
                    {
                         
                    
                    if(empty($ass_verification_record))
                    {
                      $this->master_model->insertRecord("assessment_verification",$update_data);

                      if($this->input->post('save_as_draft')!='')
                      {
                        $assign_flag = array(
                          'final_submit' => 0
                        );

                        $this->master_model->updateRecord("assessment_verification",$assign_flag,array('ldid'=>$id));
                      }
                      if($this->input->post('submit')!='')
                      {
                        $assign_flag = array(
                          'final_submit' => 1
                        );
                        $this->master_model->updateRecord("assessment_verification",$assign_flag,array('ldid'=>$id));

                        $assign_emp_data = array(
                          'vertical_submission_by'=>$assign_employee,
                          'verification_date' => date('Y-m-d')
                        );
                        
                        // Email sent start
                        $leadInfo = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment('4')));
                        if(!empty($leadInfo))
                          {
                              $leadName = $leadInfo[0]['name'];
                          }
                          else
                          {
                              $leadName = '';
                          }
                          $emp_record = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$assign_employee));
                          
                          if(!empty($emp_record))
                          {
                              $empEmail = $emp_record[0]['email'];
                              $empName = $emp_record[0]['full_name'];
                             
                              $message_email_type = "Hello, <strong>". $empName ."</strong> <br/><br/>";
                              $message_email_type.= "You have been  Assigned for Costing task for following Lead.<br/><br/>";
                              $message_email_type.= "Lead Name: <strong>". $leadName ."</strong> <br/><br/>";
                            
                              $message_email_type.= " Regards, <br/>";
                              $message_email_type.= "NABCONS Team";
                               
                              $info_arr = array('from'=>$this->config->item('from_email'),
                
                                  'to'=>$empEmail,
                
                                  'subject'=> $this->config->item('PROJECT_NAME').' Alert',
                
                                  'message'=>$message_email_type); 
                            if($action == 'Forward')
                            {
                                $this->emailsending->sendmail($info_arr);
                            }
                                  
                          }
              // Email sent end
                        $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$id));
                      }
                    }

                    if(!empty($ass_verification_record))
                    {
                      // echo "<pre>";
                      // print_r($update_data);die;
                      $this->master_model->updateRecord("assessment_verification",$update_data,array('ldid'=>$ass_verification_record[0]['ldid']));
                      if($this->input->post('save_as_draft')!='')
                      {
                        $assign_flag = array(
                          'final_submit' => 0
                        );

                        $this->master_model->updateRecord("assessment_verification",$assign_flag,array('ldid'=>$id));
                      }
                      if($this->input->post('submit')!='')
                      {
                        $assign_flag = array(
                          'final_submit' => 1
                        );
                        $this->master_model->updateRecord("assessment_verification",$assign_flag,array('ldid'=>$id));

                        $assign_emp_data = array(
                          'vertical_submission_by'=>$assign_employee,
                          'verification_date' => date('Y-m-d')
                        );
                        
                        
                        
                        // Email sent start
                        $leadInfo = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$this->uri->segment('4')));
                    if(!empty($leadInfo))
                      {
                          $leadName = $leadInfo[0]['name'];
                      }
                      else
                      {
                          $leadName = '';
                      }
                          $emp_record = $this->master_model->getRecords("nabcons_employee_master",array("emp_id"=>$assign_employee));
                          if(!empty($emp_record))
                          {
                              $empEmail = $emp_record[0]['email'];
                              $empName = $emp_record[0]['full_name'];
                              
                              $message_email_type = "Hello, <strong>". $empName ."</strong> <br/><br/>";
                              $message_email_type.= "You have been  Assigned Costing task for following Lead.<br/><br/>";
                              $message_email_type.= "Lead Name: <strong>". $leadName ."</strong> <br/><br/>";
                            
                              $message_email_type.= " Regards, <br/>";
                              $message_email_type.= "NABCONS Team";
                               
                              $info_arr = array('from'=>$this->config->item('from_email'),
                
                                  'to'=>$empEmail,
                
                                  'subject'=> $this->config->item('PROJECT_NAME').' Alert',
                
                                  'message'=>$message_email_type); 
                            if($action == 'Forward')
                            {
                                $this->emailsending->sendmail($info_arr);
                            }
                                  
                          }
                        // Email sent end
              
              
                        $this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$id));
                      }
                    }

                    $this->session->set_flashdata('success_message','Verification Added successfully');
                       
                    }
                    else
                    {
                        redirect(base_url().'webmanager/nlms/leads');
                    } 
                    
                      redirect(base_url().'webmanager/nlms/leads');
          }

      }
      
      $page_info = $data['department_info'] =   $this->master_model->getRecords("nabcons_leads",array("leadid"=>$lead_info[0]['ldid']));
      $assessmt_info = $data['assessmt_info'] =   $this->master_model->getRecords("nabcons_assessment",array("ldid"=>$lead_info[0]['ldid']));
      $ver_info = $data['ver_info'] =   $this->master_model->getRecords("nabcons_assessment_verification",array("ldid"=>$lead_info[0]['ldid']));
      $this->arr_view_data['ver_info']       = $ver_info;
      $this->db->where('submitted_from','lead');
      $this->arr_view_data['exleadDoc'] =$exleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $lead_info[0]['ldid']));
      $this->db->where('submitted_from','assessment');
	  $this->arr_view_data['exassesDoc'] =$exassesDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $lead_info[0]['ldid']));
	  
     
      $this->arr_view_data['page_title']      = $this->module_title." Assessment Verification and Vertical Allotment";
      $this->arr_view_data['page_info']       = $page_info;
      $this->arr_view_data['assessmt_info']       = $assessmt_info;
      
      
      
      $this->arr_view_data['module_title']    = $this->module_title;
      $this->arr_view_data['module_url_path'] = $this->module_url_path;
      $this->arr_view_data['lead_info']       =     $lead_info;
      $this->arr_view_data['ass_verification']  =    $assesment_records;
      $this->arr_view_data['ass_verification_record'] = $ass_verification_record;
       
      
      $this->arr_view_data['middle_content']  = $this->module_view_folder."verification";
      $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
  }
  
  //generate_pdf
	function generate_pdf($lead_id='')
	{
	    if($lead_id=='') redirect(base_url().'webmanager/nlms/leads');
	    
	    $this->load->library('pdf');
        $lead_html='';
        $assesment_html='';
        $verification_html='';
        $verification_submission_html='';
        $costing_html='';
        $close_lead_html='';
        
        
	    
	    $lead_info =   $this->master_model->getRecords("nabcons_leads",array("leadid"=>$lead_id));
	    
        $assessmt_info  =   $this->master_model->getRecords("nabcons_assessment",array("ldid"=>$lead_id));
        $ver_info  =   $this->master_model->getRecords("assessment_verification",array("ldid"=>$lead_id));
        $assessment_ver_info =   $this->master_model->getRecords("nabcons_assessment_verification",array("ldid"=>$lead_id));
        $vertical_submission_info =   $this->master_model->getRecords("nabcons_verticalsubmission",array("lead_id"=>$lead_id));
        $costing_info =   $this->master_model->getRecords("nabcons_costing",array("lead_id"=>$lead_id)); 
        $closing_lead_info =   $this->master_model->getRecords("nabcons_closing_lead",array("lead_id"=>$lead_id));
        
        $this->db->where('submitted_from','lead');
        $exleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $lead_id));
        $this->db->where('submitted_from','assessment');
    	$exassesDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $lead_id));
    	
    	$this->db->where('submitted_from','closinglead');
		$closeleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $lead_id));
    	
    	
		
		//activity
		$lead_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">';
        
			$lead_html.= '<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px; width:50%"><strong>Name</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['name'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Type of Lead</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['type_of_lead'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Email ID</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['emailid'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Mobile Number</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['mobile'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Type of Service</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['type_of_services'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Source of Lead</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['source_of_lead'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Area of Operation</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['sectors_or_area_of_operation'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Lead Description</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['lead_description'].'</td>
            </tr>';
            
            foreach($exleadDoc as  $key => $res  ){
                
            $lead_html.= '<tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Document</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><a  class="lead-prev-doc" href="'.base_url().'uploads/leads/document/'.$res['document'].'" target="_blank" >'.ucfirst($res['document_about']).'</a></td>
            </tr>';
            }
            
            $lead_html.= '<tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Link</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.wordwrap($lead_info[0]['link'],60,"<br>\n",TRUE).'</td>
            </tr>';
            
            $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$lead_info[0]['lead_added_by']));
            
            $lead_html.= '<tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Lead Added By</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$emp_nm[0]['full_name'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Lead Status</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['lead_final_status'].'</td>
            </tr>';
            
            
            $lead_html.= '<tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Assesment Assign to Employee ID</strong></td>
              <td  style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$lead_info[0]['assesment_by'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Lead Date</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.date('d-m-Y',strtotime($lead_info[0]['last_modified'])).'</td>
            </tr>';
            
            $lead_html.= '</tbody>
          </table></p>';
          
          $assesment_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">';
        
        $eligibitlity='';
        if(!empty($assessmt_info) && $assessmt_info[0]['sectoral_eligibility'] == 'yes') { $eligibitlity.= 'Sectoral Eligibility, '; }
        if(!empty($assessmt_info) && $assessmt_info[0]['financial_eligibility'] == 'yes') { $eligibitlity.= 'Financial Eligibility, '; }
        if(!empty($assessmt_info) && $assessmt_info[0]['experience_eligibility'] == 'yes') { $eligibitlity.= 'Experience Eligibility, '; }
        if(!empty($assessmt_info) && $assessmt_info[0]['human_resource_eligibility'] == 'yes') { $eligibitlity.= 'Human Resource Eligibility'; }
        
        //===assesment
        if(!empty($assessmt_info)) { $assign_employee = $assessmt_info[0]['assign_employee']; } else { $assign_employee = $lead_info[0]['lead_assigned_by']; }
        
        if($assessmt_info[0]['date_of_issue']!='' && $assessmt_info[0]['date_of_issue']!='0000-00-00')
        $assessmt_info[0]['date_of_issue'] =date('d-m-Y',strtotime($assessmt_info[0]['date_of_issue'])); 
        else
        $assessmt_info[0]['date_of_issue'] ='';
        
        if($assessmt_info[0]['last_date_sending_query']!='' && $assessmt_info[0]['last_date_sending_query']!='0000-00-00')
        $assessmt_info[0]['last_date_sending_query'] =date('d-m-Y',strtotime($assessmt_info[0]['last_date_sending_query'])); 
        else
        $assessmt_info[0]['last_date_sending_query'] ='';
        
        if($assessmt_info[0]['date_of_prebid_meeting']!='' && $assessmt_info[0]['date_of_prebid_meeting']!='0000-00-00')
        $assessmt_info[0]['date_of_prebid_meeting'] =date('d-m-Y',strtotime($assessmt_info[0]['date_of_prebid_meeting'])); 
        else
        $assessmt_info[0]['date_of_prebid_meeting'] ='';
        
        if($assessmt_info[0]['date_submission_tender']!='' && $assessmt_info[0]['date_submission_tender']!='0000-00-00')
        $assessmt_info[0]['date_submission_tender'] =date('d-m-Y',strtotime($assessmt_info[0]['date_submission_tender'])); 
        else
        $assessmt_info[0]['date_submission_tender'] ='';
        
        if($assessmt_info[0]['date_of_submission_bid']!='' && $assessmt_info[0]['date_of_submission_bid']!='0000-00-00')
        $assessmt_info[0]['date_of_submission_bid'] =date('d-m-Y',strtotime($assessmt_info[0]['date_of_submission_bid'])); 
        else
        $assessmt_info[0]['date_of_submission_bid'] ='';
        
        if($assessmt_info[0]['date_technical_bid_opening']!='' && $assessmt_info[0]['date_technical_bid_opening']!='0000-00-00')
        $assessmt_info[0]['date_technical_bid_opening'] =date('d-m-Y',strtotime($assessmt_info[0]['date_technical_bid_opening'])); 
        else
        $assessmt_info[0]['date_technical_bid_opening'] ='';
        
        if($assessmt_info[0]['date_presentation']!='' && $assessmt_info[0]['date_presentation']!='0000-00-00')
        $assessmt_info[0]['date_presentation'] =date('d-m-Y',strtotime($assessmt_info[0]['date_presentation'])); 
        else
        $assessmt_info[0]['date_presentation'] ='';
        
        if($assessmt_info[0]['date_financial_bid_opening']!='' && $assessmt_info[0]['date_financial_bid_opening']!='0000-00-00')
        $assessmt_info[0]['date_financial_bid_opening'] =date('d-m-Y',strtotime($assessmt_info[0]['date_financial_bid_opening'])); 
        else
        $assessmt_info[0]['date_financial_bid_opening'] ='';
        
        
        $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$lead_info[0]['lead_assigned_by']));
		$assesment_html.= '<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px; width:50%"><strong>Details</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['details'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Eligibility</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$eligibitlity.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Issue of RFP/RFQ/REOI/Inquiry</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['date_of_issue'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Last Date for sending Queries to Client</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['last_date_sending_query'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Pre-bid meeting if any</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['date_of_prebid_meeting'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Submission of EMD/Tender Fees if any</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['date_submission_tender'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Submission of Bid/Quote</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['date_of_submission_bid'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Technical Bid Opening</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['date_technical_bid_opening'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Presentation if any</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['date_presentation'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Financial Bid Opening</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['date_financial_bid_opening'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Action</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessmt_info[0]['action'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Assign for Review Id</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assign_employee.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Employee Name</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$emp_nm[0]['full_name'].'</td>
            </tr>';
        $assesment_html.= '</tbody>
          </table></p>';    
            
        //=======
        $verification_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">';
        $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$lead_info[0]['vertical_submission_by']));
        $verification_html.= '<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Remark by Vertical Head</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$ver_info[0]['remark'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Action</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$assessment_ver_info[0]['action'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Assign Employee</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$ver_info[0]['assign_employee'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Employee Name</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$emp_nm[0]['full_name'].'</td>
            </tr>';
            
            $verification_html.= '</tbody>
          </table></p>'; 
        //======
        if($vertical_submission_info[0]['costfinalsubmissiondate']!='' && $vertical_submission_info[0]['costfinalsubmissiondate']!='0000-00-00')
        $vertical_submission_info[0]['costfinalsubmissiondate']=date('d-m-Y',strtotime($vertical_submission_info[0]['costfinalsubmissiondate']));
        else
        $vertical_submission_info[0]['costfinalsubmissiondate']='';
        
        
        $verification_submission_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">';
        $verification_submission_html.= '<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>
           <tr>
              <td colspan="4" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Assign Employee for Costing and Document</strong></td>
            </tr>  
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Employee Id</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$vertical_submission_info[0]['costempid'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Employee Name</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$vertical_submission_info[0]['costempname'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date of Final Submission</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$vertical_submission_info[0]['costfinalsubmissiondate'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong></strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"></td>
            </tr>';   
        
        $verification_submission_html.= '</tbody>
          </table></p>';  
          
          //========
          //costing
          if($costing_info[0]['uploaded_date']!='' && $costing_info[0]['uploaded_date']!='0000-00-00') 
          $costing_info[0]['uploaded_date'] = date('d-m-Y',strtotime($costing_info[0]['uploaded_date']));
          else
          $costing_info[0]['uploaded_date'] = '';
          
          
          if($costing_info[0]['copy_of_costing']!='')
          $costing_info[0]['copy_of_costing'] = '<a href="'.base_url().'uploads/leads/costing/'.$costing_info[0]['copy_of_costing'].'" target="_blank" >Copy of Costing or Other Document</a>';
          
          $costing_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">';
        $costing_html.= '<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Copy of Costing or Other Document</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$costing_info[0]['copy_of_costing'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Uploaded by Employee</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$costing_info[0]['uploaded_by_employee'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Uploaded Date</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$costing_info[0]['uploaded_date'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Remark</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$costing_info[0]['remark'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Assign for Review Id</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$costing_info[0]['assign_for_review'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Employee Name</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$costing_info[0]['assign_emp_name'].'</td>
            </tr>';   
        
        $costing_html.= '</tbody>
          </table></p>';
          
          //========
          //close lead
          $close_lead_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">';
        $close_lead_html.= '<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>';
           
           foreach($closeleadDoc as  $key => $res  ){ 
                          
            $close_lead_html.= '<tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Final Quote Document</strong></td>
              <td colspan="3" style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><a  class="lead-prev-doc" href="'.base_url().'uploads/leads/closinglead/'.$res['document'].'" target="_blank" >'.ucfirst($res['document_about']).'</a></td>
            </tr>';
                            
                          
            }
           
            if($closing_lead_info[0]['date']!='' && $closing_lead_info[0]['date']!='0000-00-00') 
            $closing_lead_info[0]['date'] = date('d-m-Y',strtotime($closing_lead_info[0]['date']));
            else
            $closing_lead_info[0]['date'] = '';
            
            $close_lead_html.= '<tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Cordinator Name</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$closing_lead_info[0]['cordinatorname'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Closing Remark</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$closing_lead_info[0]['closingremark'].'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Status</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$closing_lead_info[0]['status'].'</td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%"><strong>Date</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:50%">'.$closing_lead_info[0]['date'].'</td>
            </tr>';   
            
            
            
        
        $close_lead_html.= '</tbody>
          </table></p>';
        
        
        
        $layout = '<!DOCTYPE html><html><head></head>
        <body style=""><div>
      <table border="0" cellpadding="0" cellspacing="0" class="body" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; ">
      <tr>
        <td class="container" style="font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; Margin: 0 auto;  padding: 10px; ">
          <div class="content" style="box-sizing: border-box; display: block; Margin: 0 auto; max-width: 1000px; padding: 10px;">
            <table border="0" class="main" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background: #ffffff; border-radius: 3px;">
              <tr>
              <td width="50%"><img src="'.base_url().'assets/admin/images/logo.png" alt="Logo" width="300px" height="70px" /></td>
              <td width="50%" style="text-align:center;">
                <b style="color: #293a4a; font-size: 16px;">Lead - '.$lead_info[0]['name'].'</b>
            </td> 
              </tr>
              <tr>
                <td colspan="2" style="color: #293a4a;text-align: right;"><hr style="border-bottom:solid #293a4a;"></td>
              </tr>
              <tr>
                <td colspan="2">
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Lead Details</b>
                          </p>
                        '.$lead_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Assessment Details</b>
                          </p>
                        '.$assesment_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>NLMS Assessment Verification and Vertical Allotment</b>
                          </p>
                        '.$verification_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Vertical Spoc Allotment</b>
                          </p>
                        '.$verification_submission_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>NLMS Costing and Documentation</b>
                          </p>
                        '.$costing_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>NLMS Closing the Lead</b>
                          </p>
                        '.$close_lead_html.'
                </td>
              </tr>
            </table>
          </div>
        </td>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
      </tr>
    </table>
    </div></body></html>';
        
    
		
        $leadname = $lead_info[0]['name'];
        
        $name = $pdfname = 'Lead-'.time();
        
        $upload_path   = '';
        
        $this->pdf->createPDF($layout, $upload_path.$name, TRUE);
        echo '1';
	}
	
	//=======generate excel
	function generate_excel()
	{
	    
        ini_set('memory_limit', '256M');
		$this->load->library("PHPExcel");
		$object = new PHPExcel();
		

		$object->setActiveSheetIndex(0);

		$table_columns = array("Name","Type of Lead", "Email ID", "Mobile Number", "Type of Service","Source of Lead","Area of Operation","Lead Description","Document","Link","Lead Added By","Lead Status","Assesment Assign to Employee ID","Lead Date",
		"Details","Eligibility","Date of Issue of RFP/RFQ/REOI/Inquiry","Last Date for sending Queries to Client","Date of Pre-bid meeting if any","Date of Submission of EMD/Tender Fees if any",
		"Date of Submission of Bid/Quote","Date of Technical Bid Opening","Date of Presentation if any","Date of Financial Bid Opening","Action","Assign for Review Id","Employee Name","Remark by Vertical Head",
		"Action","Assign Employee","Employee Name","Employee Id","Employee Name","Date of Final Submission","Copy of Costing or Other Document","Uploaded by Employee","Uploaded Date",
		"Remark","Assign for Review Id","Employee Name","Final Quote Document","Cordinator Name","Closing Remark","Status","Date");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 2, $field);
			$column++;
		}
		
		$startDate = date('Y-m-d 00:00:00',strtotime($this->input->get('start_date')));
        $endDate = date('Y-m-d 23:59:59',strtotime($this->input->get('end_date')));
        
        if($this->input->get('area_of_operation')!='')
		{
			$this->db->where('sectors_or_area_of_operation = "'.trim($this->input->get('area_of_operation')).'"');
		}
		if($this->input->get('start_date')!='')
		{
			$this->db->where('last_modified >= "'.$startDate.'"');
		}
		if($this->input->get('end_date')!='')
		{
			$this->db->where('last_modified <= "'.$endDate.'"');
		}
		
		$this->db->order_by('leadid','desc');
		$lead_info =   $this->master_model->getRecords("nabcons_leads");
        
		$excel_row = 3;
        
		foreach($lead_info as $row)
		{
		    $assessmt_info  =   $this->master_model->getRecords("nabcons_assessment",array("ldid"=>$row['leadid']));
            $ver_info  =   $this->master_model->getRecords("assessment_verification",array("ldid"=>$row['leadid']));
            $assessment_ver_info =   $this->master_model->getRecords("nabcons_assessment_verification",array("ldid"=>$row['leadid']));
            $vertical_submission_info =   $this->master_model->getRecords("nabcons_verticalsubmission",array("lead_id"=>$row['leadid']));
            $costing_info =   $this->master_model->getRecords("nabcons_costing",array("lead_id"=>$row['leadid'])); 
            $closing_lead_info =   $this->master_model->getRecords("nabcons_closing_lead",array("lead_id"=>$row['leadid']));
            
            $this->db->where('submitted_from','lead');
            $exleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $row['leadid']));
            $this->db->where('submitted_from','assessment');
        	$exassesDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $row['leadid']));
        	
        	$this->db->where('submitted_from','closinglead');
    		$closeleadDoc= $this->master_model->getRecords('nabcons_extra_documents',array('ldid' =>  $row['leadid']));
		    
		    
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['type_of_lead']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row['emailid']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['mobile']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['type_of_service']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['source_of_lead']);
			
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['sectors_or_area_of_operation']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row['lead_description']);
			$leaddoclink='';
			$leaddoclinkcnt=1;
			foreach($exleadDoc as  $key => $res  ){
			  $leaddoclink.=$leaddoclinkcnt.". ".ucfirst($res['document_about']).": ".base_url()."uploads/leads/document/".$res['document']."\n ";
			  $leaddoclinkcnt++;
			}
			$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $leaddoclink);
			$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row['link']);
			
			$emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$row['lead_added_by']));
			$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $emp_nm[0]['full_name']);
			
			$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $row['lead_final_status']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $row['assesment_by']);
			
			$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, date('d-m-Y',strtotime($row['last_modified'])));
			
		//assesement	
		$eligibitlity='';
        if(!empty($assessmt_info) && $assessmt_info[0]['sectoral_eligibility'] == 'yes') { $eligibitlity.= 'Sectoral Eligibility, '; }
        if(!empty($assessmt_info) && $assessmt_info[0]['financial_eligibility'] == 'yes') { $eligibitlity.= 'Financial Eligibility, '; }
        if(!empty($assessmt_info) && $assessmt_info[0]['experience_eligibility'] == 'yes') { $eligibitlity.= 'Experience Eligibility, '; }
        if(!empty($assessmt_info) && $assessmt_info[0]['human_resource_eligibility'] == 'yes') { $eligibitlity.= 'Human Resource Eligibility'; }
        
        //===assesment
        if(!empty($assessmt_info)) { $assign_employee = $assessmt_info[0]['assign_employee']; } else { $assign_employee = $lead_info[0]['lead_assigned_by']; }
        
        if($assessmt_info[0]['date_of_issue']!='' && $assessmt_info[0]['date_of_issue']!='0000-00-00')
        $assessmt_info[0]['date_of_issue'] =date('d-m-Y',strtotime($assessmt_info[0]['date_of_issue'])); 
        else
        $assessmt_info[0]['date_of_issue'] ='';
        
        if($assessmt_info[0]['last_date_sending_query']!='' && $assessmt_info[0]['last_date_sending_query']!='0000-00-00')
        $assessmt_info[0]['last_date_sending_query'] =date('d-m-Y',strtotime($assessmt_info[0]['last_date_sending_query'])); 
        else
        $assessmt_info[0]['last_date_sending_query'] ='';
        
        if($assessmt_info[0]['date_of_prebid_meeting']!='' && $assessmt_info[0]['date_of_prebid_meeting']!='0000-00-00')
        $assessmt_info[0]['date_of_prebid_meeting'] =date('d-m-Y',strtotime($assessmt_info[0]['date_of_prebid_meeting'])); 
        else
        $assessmt_info[0]['date_of_prebid_meeting'] ='';
        
        if($assessmt_info[0]['date_submission_tender']!='' && $assessmt_info[0]['date_submission_tender']!='0000-00-00')
        $assessmt_info[0]['date_submission_tender'] =date('d-m-Y',strtotime($assessmt_info[0]['date_submission_tender'])); 
        else
        $assessmt_info[0]['date_submission_tender'] ='';
        
        if($assessmt_info[0]['date_of_submission_bid']!='' && $assessmt_info[0]['date_of_submission_bid']!='0000-00-00')
        $assessmt_info[0]['date_of_submission_bid'] =date('d-m-Y',strtotime($assessmt_info[0]['date_of_submission_bid'])); 
        else
        $assessmt_info[0]['date_of_submission_bid'] ='';
        
        if($assessmt_info[0]['date_technical_bid_opening']!='' && $assessmt_info[0]['date_technical_bid_opening']!='0000-00-00')
        $assessmt_info[0]['date_technical_bid_opening'] =date('d-m-Y',strtotime($assessmt_info[0]['date_technical_bid_opening'])); 
        else
        $assessmt_info[0]['date_technical_bid_opening'] ='';
        
        if($assessmt_info[0]['date_presentation']!='' && $assessmt_info[0]['date_presentation']!='0000-00-00')
        $assessmt_info[0]['date_presentation'] =date('d-m-Y',strtotime($assessmt_info[0]['date_presentation'])); 
        else
        $assessmt_info[0]['date_presentation'] ='';
        
        if($assessmt_info[0]['date_financial_bid_opening']!='' && $assessmt_info[0]['date_financial_bid_opening']!='0000-00-00')
        $assessmt_info[0]['date_financial_bid_opening'] =date('d-m-Y',strtotime($assessmt_info[0]['date_financial_bid_opening'])); 
        else
        $assessmt_info[0]['date_financial_bid_opening'] ='';
        
        
        $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$row['lead_assigned_by']));
        
        
        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $assessmt_info[0]['details']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $eligibitlity);
        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $assessmt_info[0]['date_of_issue']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $assessmt_info[0]['last_date_sending_query']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $assessmt_info[0]['date_of_prebid_meeting']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, $assessmt_info[0]['date_submission_tender']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $excel_row, $assessmt_info[0]['date_of_submission_bid']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(21, $excel_row, $assessmt_info[0]['date_technical_bid_opening']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(22, $excel_row, $assessmt_info[0]['date_presentation']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(23, $excel_row, $assessmt_info[0]['date_financial_bid_opening']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(24, $excel_row, $assessmt_info[0]['action']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(25, $excel_row, $assign_employee);
        $object->getActiveSheet()->setCellValueByColumnAndRow(26, $excel_row, $emp_nm[0]['full_name']);
        
        //verification
        $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$row['vertical_submission_by']));
        $object->getActiveSheet()->setCellValueByColumnAndRow(27, $excel_row, $ver_info[0]['remark']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(28, $excel_row, $assessment_ver_info[0]['action']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(29, $excel_row, $ver_info[0]['assign_employee']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(30, $excel_row, $emp_nm[0]['full_name']);
        
        //======
        if($vertical_submission_info[0]['costfinalsubmissiondate']!='' && $vertical_submission_info[0]['costfinalsubmissiondate']!='0000-00-00')
        $vertical_submission_info[0]['costfinalsubmissiondate']=date('d-m-Y',strtotime($vertical_submission_info[0]['costfinalsubmissiondate']));
        else
        $vertical_submission_info[0]['costfinalsubmissiondate']='';
        
        
        $object->getActiveSheet()->setCellValueByColumnAndRow(31, $excel_row, $vertical_submission_info[0]['costempid']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(32, $excel_row, $vertical_submission_info[0]['costempname']);
        $object->getActiveSheet()->setCellValueByColumnAndRow(33, $excel_row, $vertical_submission_info[0]['costfinalsubmissiondate']);
        

        //========
          //costing
          if($costing_info[0]['uploaded_date']!='' && $costing_info[0]['uploaded_date']!='0000-00-00') 
          $costing_info[0]['uploaded_date'] = date('d-m-Y',strtotime($costing_info[0]['uploaded_date']));
          else
          $costing_info[0]['uploaded_date'] = '';
          
          
          if($costing_info[0]['copy_of_costing']!='')
          $costing_info[0]['copy_of_costing'] = base_url().'uploads/leads/costing/'.$costing_info[0]['copy_of_costing'];
          
          
          $object->getActiveSheet()->setCellValueByColumnAndRow(34, $excel_row, $costing_info[0]['copy_of_costing']);
          $object->getActiveSheet()->setCellValueByColumnAndRow(35, $excel_row, $costing_info[0]['uploaded_by_employee']);
          $object->getActiveSheet()->setCellValueByColumnAndRow(36, $excel_row, $costing_info[0]['uploaded_date']);
          $object->getActiveSheet()->setCellValueByColumnAndRow(37, $excel_row, $costing_info[0]['remark']);
          $object->getActiveSheet()->setCellValueByColumnAndRow(38, $excel_row, $costing_info[0]['assign_for_review']);
          $object->getActiveSheet()->setCellValueByColumnAndRow(39, $excel_row, $costing_info[0]['assign_emp_name']);
          
         
        //========
          //close lead
           $final_quote_doc='';
           $final_quote_doc_cnt = 1;
           foreach($closeleadDoc as  $key => $res  ){ 
            $final_quote_doc.=$final_quote_doc_cnt.". ".ucfirst($res['document_about']).": ".base_url()."uploads/leads/closinglead/".$res['document']."\n ";
            $final_quote_doc_cnt++;
            }
           
            if($closing_lead_info[0]['date']!='' && $closing_lead_info[0]['date']!='0000-00-00') 
            $closing_lead_info[0]['date'] = date('d-m-Y',strtotime($closing_lead_info[0]['date']));
            else
            $closing_lead_info[0]['date'] = '';
            
            $object->getActiveSheet()->setCellValueByColumnAndRow(40, $excel_row, $final_quote_doc);
            $object->getActiveSheet()->setCellValueByColumnAndRow(41, $excel_row, $closing_lead_info[0]['cordinatorname']);
            $object->getActiveSheet()->setCellValueByColumnAndRow(42, $excel_row, $closing_lead_info[0]['closingremark']);
            $object->getActiveSheet()->setCellValueByColumnAndRow(43, $excel_row, $closing_lead_info[0]['status']);
            $object->getActiveSheet()->setCellValueByColumnAndRow(44, $excel_row, $closing_lead_info[0]['date']);
		
		
			
			
			$excel_row++;
		}
		
		$object->getActiveSheet()->getStyle('I1:I'.$object->getActiveSheet()->getHighestRow())
            ->getAlignment()->setWrapText(true); 
        $object->getActiveSheet()->getColumnDimension('I')->setWidth(70); 
        
        $object->getActiveSheet()->getStyle('AI1:AI'.$object->getActiveSheet()->getHighestRow())
            ->getAlignment()->setWrapText(true); 
        $object->getActiveSheet()->getColumnDimension('AI')->setWidth(70); 
		
		$object->getActiveSheet()->getStyle('AO1:AO'.$object->getActiveSheet()->getHighestRow())
            ->getAlignment()->setWrapText(true); 
        $object->getActiveSheet()->getColumnDimension('AO')->setWidth(70); 
    
        $object->getActiveSheet()->getStyle('A2:AS2')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        $object->getActiveSheet()->mergeCells('A1:N1');
        $object->getActiveSheet()->mergeCells('O1:AA1');
        $object->getActiveSheet()->mergeCells('AB1:AE1');
        $object->getActiveSheet()->mergeCells('AF1:AH1');
        
        $object->getActiveSheet()->mergeCells('AI1:AN1');
        $object->getActiveSheet()->mergeCells('AO1:AS1');
        
        $object->getActiveSheet()->setCellValue('A1', 'Lead Details');
        $object->getActiveSheet()->setCellValue('O1', 'Assessment Details');
        $object->getActiveSheet()->setCellValue('AB1', 'NLMS Assessment Verification and Vertical Allotment');
        $object->getActiveSheet()->setCellValue('AF1', 'Vertical Spoc Allotment');
        $object->getActiveSheet()->setCellValue('AI1', 'NLMS Costing and Documentation');
        $object->getActiveSheet()->setCellValue('AO1', 'NLMS Closing the Lead');
        
        $object->getActiveSheet()->getStyle('A1:N1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'fcba03'
            )
        ));
        $object->getActiveSheet()->getStyle('O1:AA1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f0fc03'
            )
        ));
        $object->getActiveSheet()->getStyle('AB1:AE1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'a1eda8'
            )
        ));
        $object->getActiveSheet()->getStyle('AF1:AH1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'a1e7ed'
            )
        ));
        $object->getActiveSheet()->getStyle('AI1:AN1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'c4a1ed'
            )
        ));
        $object->getActiveSheet()->getStyle('AO1:AS1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'eda1b4'
            )
        ));
        
        $style = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            )
        );
        $object->getActiveSheet()->getStyle("A1:N1")->applyFromArray($style);
        $object->getActiveSheet()->getStyle("O1:AA1")->applyFromArray($style);
        $object->getActiveSheet()->getStyle("AB1:AE1")->applyFromArray($style);
        $object->getActiveSheet()->getStyle("AF1:AH1")->applyFromArray($style);
        $object->getActiveSheet()->getStyle("AI1:AN1")->applyFromArray($style);
        $object->getActiveSheet()->getStyle("AO1:AS1")->applyFromArray($style);
		
		// Rename sheet
        $object->getActiveSheet()->setTitle('Leads');
        
		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Leads-'.time().'.xls"');
		$object_writer->save('php://output');
	}


  function generate_pdf_report()
  {
      
      
    $this->load->library('pdf');

    $lead_generated =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('lead_assigned_by="" or lead_assigned_by is null ');
    $lead_allocation =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('lead_assigned_by!="" ');
    //$this->db->where('verification_by="" ');
    $this->db->where('(vertical_submission_by="" or vertical_submission_by is null) ');
    $lead_assessment =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('lead_assigned_by!="" ');
    //$this->db->where('verification_by="" ');
    $this->db->where('(vertical_submission_by="" or vertical_submission_by is null) ');
    $lead_verticla =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('vertical_submission_by!="" ');
    $this->db->where('(costing_by="" or costing_by is null) ');
    $lead_verticla_s =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('costing_by!="" ');
    $this->db->where('(closing_lead_by="" or closing_lead_by is null) ');
    $lead_costing =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('costing_by!="" ');
    $this->db->where('closing_lead_by!="" ');
    $this->db->where('(lead_final_status="" or lead_final_status is null) ');
    $lead_Submission =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('costing_by!="" ');
    $this->db->where('closing_lead_by!="" ');
    $this->db->where('lead_final_status!="" ');
    $this->db->where('lead_final_status!="Put On Hold" ');
    $lead_Submited =$this->master_model->getRecordCount("nabcons_leads");

    $this->db->where('costing_by!="" ');
    $this->db->where('closing_lead_by!="" ');
    $this->db->where('lead_final_status!="" ');
    $this->db->where('lead_final_status="Put On Hold" ');
    $lead_Submited_on_hold =$this->master_model->getRecordCount("nabcons_leads");

    //---------

    $lead_quote_submited =$this->master_model->getRecordCount("nabcons_leads",array('type_of_lead'=>'QUOTE'));

    $lead_eoi_submited =$this->master_model->getRecordCount("nabcons_leads",array('type_of_lead'=>'EOI'));

    $lead_bid_submited =$this->master_model->getRecordCount("nabcons_leads",array('type_of_lead'=>'BID'));
      
    $assesment_html= '<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>
           
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px; width:70%"><strong>Lead Generated</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_generated.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px; width:70%"><strong>Leads Pending At BDU Allocation Stage</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_allocation.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:70%"><strong>Leads Under BDU Assessment State</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_assessment.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:70%"><strong>Leads pending for vertical allotment</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_verticla.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:70%"><strong>Leads Pending at Vertical Spock Allotment</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_verticla_s.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:70%"><strong>Leads Pending at Vertical Costing Submission</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_costing.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:70%"><strong>Leads Pending for Final Submission</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_Submission.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:70%"><strong>Leads Submitted</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_Submited.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:70%"><strong>Leads Submitted On Hold</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_Submited_on_hold.'</td>
            </tr>';

            
            
        $assesment_html.= '</tbody>
          </table></p>';  

          $verification_html='<table width="100%" border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
           <tbody>
           
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px; width:70%"><strong>Quote Submitted</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_quote_submited.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px; width:70%"><strong>EOI Submitted</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_eoi_submited.'</td>
            </tr>
            <tr>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px; width:70%"><strong>Bids Submitted</strong></td>
              <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;width:30%">'.$lead_bid_submited.'</td>
            </tr>'; 

          $verification_html.= '</tbody>
          </table></p>'; 
        
        
        
        $layout = '<!DOCTYPE html><html><head></head>
        <body style=""><div>
      <table border="0" cellpadding="0" cellspacing="0" class="body" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; ">
      <tr>
        <td class="container" style="font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; Margin: 0 auto;  padding: 10px; ">
          <div class="content" style="box-sizing: border-box; display: block; Margin: 0 auto; max-width: 1000px; padding: 10px;">
            <table border="0" class="main" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background: #ffffff; border-radius: 3px;">
              <tr>
              <td width="50%"><img src="'.base_url().'assets/admin/images/logo.png" alt="Logo" width="300px" height="70px" /></td>
              <td width="50%" style="text-align:center;">
                <b style="color: #293a4a; font-size: 16px;">Leads Report</b>
            </td> 
              </tr>
              <tr>
                <td colspan="2" style="color: #293a4a;text-align: right;"><hr style="border-bottom:solid #293a4a;"></td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Lead Management</b>
                          </p>
                        '.$assesment_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Lead Classification</b>
                          </p>
                        '.$verification_html.'
                </td>
              </tr>
            </table>
          </div>
        </td>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
      </tr>
    </table>
    </div></body></html>';
        
        $name = $pdfname = 'Lead-Report-'.time();
        
        $upload_path   = '';
        
        $this->pdf->createPDF($layout, $upload_path.$name, TRUE);
        echo '1';
  }

  public function lead_report()
  {       
      $this->arr_view_data['page_title']      = $this->module_title." List";
      $this->arr_view_data['module_title']    = $this->module_title;
      $this->arr_view_data['module_url_path'] = $this->module_url_path;
      $this->arr_view_data['lead_info']       = '';
      $this->arr_view_data['middle_content']  = $this->module_view_folder."lead_report";
     
      $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
  }
  

  public function lead_overview_report()
  {       
       $this->db->join("assessment", 'assessment.ldid=leads.leadid','left');
      $lead_info =$this->master_model->getRecords("leads",'',array('assessment.*','leads.*','leads.last_modified as leaddate'),array('leadid'=>'desc'));

      $this->arr_view_data['page_title']      = $this->module_title." List";
      $this->arr_view_data['module_title']    = $this->module_title;
      $this->arr_view_data['module_url_path'] = $this->module_url_path;
      $this->arr_view_data['lead_info']       = $lead_info;
      $this->arr_view_data['middle_content']  = $this->module_view_folder."lead_overview_report";
     
      $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
  }

  //=======generate excel
  function generate_excel_overview_report()
  {
      
    ini_set('memory_limit', '256M');
    $this->load->library("PHPExcel");
    $object = new PHPExcel();
    

    $object->setActiveSheetIndex(0);

    $table_columns = array("Type Of Lead","Area of Operations", "Lead Date", "Submission Date", "Pending Action","Pending At","Pending Since (Days)");

    $column = 0;

    foreach($table_columns as $field)
    {
      $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
      $column++;
    }
    
    
    $this->db->join("assessment", 'assessment.ldid=leads.leadid','left');
      $lead_info =$this->master_model->getRecords("leads",'',array('assessment.*','leads.*','leads.last_modified as leaddate'),array('leadid'=>'desc'));
        
    $excel_row = 2;
        
    foreach($lead_info as $info)
    {
        $assmt_info =  $this->master_model->getRecords("nabcons_assessment",array("ldid"=>$info['leadid']));
        $ver_info =  $this->master_model->getRecords("nabcons_assessment_verification",array("ldid"=>$info['leadid']));
        $vert_info =  $this->master_model->getRecords("nabcons_verticalsubmission",array("lead_id"=>$info['leadid']));
      
          
        if(empty($info['lead_assigned_by']) )
        {
              $msg = 'Leads Pending At BDU Allocation Stage';
              $pendingAtName = 'BDU';
        }
        else if(!empty($info['lead_assigned_by']) && $info['vertical_submission_by']=='')
        {
            $msg = 'Leads Under BDU Assessment State';
            $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['lead_assigned_by']));
            $pendingAtName = $pendingAt[0]['full_name'];
        }
        else if(!empty($info['lead_assigned_by']) && $info['vertical_submission_by']=='')
        {
              $msg = 'Leads pending for vertical allotment';
              $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['lead_assigned_by']));
              $pendingAtName = $pendingAt[0]['full_name'];
        }
        
        else if(!empty($info['vertical_submission_by']) && empty($info['costing_by']) )
        {
              $msg = 'Leads Pending at Vertical Spock Allotment';
              $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['vertical_submission_by']));
              $pendingAtName = $pendingAt[0]['full_name'];
        }
      else if(!empty($info['costing_by']) && empty($info['closing_lead_by']) )
      {
              $msg = 'Leads Pending at Vertical Costing Submission';
              $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['costing_by']));
              $pendingAtName = $pendingAt[0]['full_name'];
      }
      
      else if(!empty($info['costing_by']) && !empty($info['closing_lead_by']) && empty($info['lead_final_status']) )
      {
              $msg = 'Leads Pending for Final Submission';
              $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['closing_lead_by']));
              $pendingAtName = $pendingAt[0]['full_name'];
      }
      
      else if(!empty($info['costing_by']) && !empty($info['closing_lead_by']) && !empty($info['lead_final_status']) && $info['lead_final_status']!='Put On Hold' )
      {
            $msg = 'Leads Submitted';
            $pendingAtName = '';
      }
      else if(!empty($info['costing_by']) && !empty($info['closing_lead_by']) && !empty($info['lead_final_status']) && $info['lead_final_status']=='Put On Hold' )
      {
            $msg = 'Leads Submitted On Hold';
            $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['closing_lead_by']));
              $pendingAtName = $pendingAt[0]['full_name'];
      }

      $date1 = date_create(date('Y-m-d',strtotime($info['last_modified'])));
      $date2 = date_create(date('Y-m-d'));

      //difference between two dates
      $diff = date_diff($date1,$date2);

      //count days
      $no_of_days = $diff->format("%a");
      $no_of_days = $no_of_days.' Days';



      $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $info['type_of_lead']);
      $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $info['sectors_or_area_of_operation']);
      $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, date('d-m-Y',strtotime($info['leaddate'])));
      $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, date('d-m-Y',strtotime($info['last_modified'])));
      $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $msg);
      $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $pendingAtName);
      $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $no_of_days);
      
      $excel_row++;
    }

    $object->getActiveSheet()->getStyle('A1:G1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'c4a1ed'
            )
        ));
    
    // Rename sheet
    $object->getActiveSheet()->setTitle('Leads Overview Report');
        
    $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Leads-Overview-Report-'.time().'.xls"');
    $object_writer->save('php://output');
  }
  
  
  
  public function getCSRFToken()
	{
	    echo $this->security->get_csrf_hash();
	}

}

