<?php 
//   Controller for: Advisory
// Author: Samadhan Bachhav
// last updated : 08-12-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Advisory extends CI_Controller {

  function __construct() { 

        //hasemployeepanelaccess();



        parent::__construct();
        if($this->session->userdata('nabcons_id')=="") 
        { 
            redirect(base_url().'webmanager/login'); 
            
        }
        $this->load->helper('nlms_helper');
        $this->arr_view_data      = [];
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->advisory_access    =  hasPermission(22);
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/advisory";
        $this->module_title       = "Resources";
        $this->module_url_slug    = "advisory";
        $this->module_view_folder = "advisory/";    
    }


  
  public function add()
  { hasemployeepanelaccess();
    if ($this->advisory_access == false) 
    {
        redirect($this->module_url_path); 
    } 
      $db_bread="";

    if(isset($_POST['submit']))

    {
        $this->form_validation->set_rules('title', 'Title','required');   
        $this->form_validation->set_rules('type', 'Type','required');
        $this->form_validation->set_rules('description', 'Description','required');
        $this->form_validation->set_rules('department', 'Department','required');   
        $this->form_validation->set_rules('date', 'Date','required');
        $this->form_validation->set_rules('document[]','Documents', 'callback_handle_upload[add]');
        
        
        if ($this->form_validation->run() == TRUE )
        {
                $data = array();
                $count = count($_FILES['document']['name']);
       
                for($i=0;$i<$count;$i++){
       
                if(!empty($_FILES['document']['name'][$i])){

                    $file_name_to_dispaly = $this->config->item('project_name').''.round(microtime(true)).'_'.str_replace(' ','',$_FILES['document']['name'][$i]);
         
                  $_FILES['file']['name'] = $_FILES['document']['name'][$i];
                  $_FILES['file']['type'] = $_FILES['document']['type'][$i];
                  $_FILES['file']['tmp_name'] = $_FILES['document']['tmp_name'][$i];
                  $_FILES['file']['error'] = $_FILES['document']['error'][$i];
                  $_FILES['file']['size'] = $_FILES['document']['size'][$i];

                  $config['upload_path'] = './uploads/advisory/';
                  if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE); 
                  $config['allowed_types'] = 'pdf|doc|docx|txt|xls|xlsx';
                  $config['max_size'] = '100000'; // max_size in kb
                  $config['file_name'] = $file_name_to_dispaly;
                  $config['overwrite']     =  TRUE;
         
                  $this->load->library('upload',$config); 
                  $this->upload->initialize($config); // Important

                  if(!$this->upload->do_upload('file'))
                  {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path.'/add');  
                  }
         
                  if($this->upload->do_upload('file')){
                    $uploadData = $this->upload->data();
                    $filename = $uploadData['file_name'];

                    $data['totalFiles'][] = $filename;
                  }
                  
                }
              }

                    if(!empty($data['totalFiles']))
                    {
                        $totalFiles = implode('***',$data['totalFiles']);
                    }

            
            $title              = trim($this->input->post('title'));
            $type           =  trim($this->input->post('type'));
                        $description           =  trim($this->input->post('description'));
                        $department           =  trim($this->input->post('department'));
            $date            = trim($this->input->post('date'));
            $insert_data = array(
                        'title' => $title,
                        'type' => $type,
                                                'description'=>$description,
                                                'department'=>$department,
                        'date' => date('Y-m-d',strtotime($date)),
                                                'uploaded_by'=>$this->user_id,
                                                'uploaded_date'=>date('Y-m-d H:i:s'),
                        'documents' => $totalFiles,
                        );

                  

              $inserted_id=$this->master_model->insertRecord("nabcons_advisory",$insert_data);

              $inserted_id = mysqli_insert_id($this->db->conn_id);
               
                            $last_modified     = date('Y-m-d H:i:s');
                            
                $logs_data = array(

                      'logs_title'         => 'Add'.$this->module_title,
                      
                      'logs_description'   => serialize($insert_data),
                      
                      'logs_previous_data' => NULL,
                      
                      'logs_emp_id'        =>$this->user_id,  
                      
                      'ip_address'         => $this->ip,
                      
                      'log_type'           => "Add",
                      
                      'log_created_on'     => $last_modified

                  );

                  $this->master_model->insertRecord("logs_master",$logs_data);
                  

              $this->session->set_flashdata('success_message','Advisory added successfully');
              
              redirect($this->module_url_path);

        }

    }

    $advisory_dept =$this->master_model->getRecords("nabcons_dept_master",'','',array('id'=>'desc'));
        $this->arr_view_data['advisory_dept']      = $advisory_dept;
    $this->arr_view_data['page_title']      = " Add Resource";
    $this->arr_view_data['module_title']    = $this->module_title;
    $this->arr_view_data['module_url_path'] = $this->module_url_path;
    $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
    $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 
  }
  
  public function index($var='')
  {  hasemployeepanelaccess();
      // echo $this->advisory_access;die; 
      if(!empty($var))
      {
        if(is_numeric($var))
        {
          $this->db->where('nabcons_advisory.id',$var);
        }
        else
        {
          $var = str_replace('_', ' ', $var);
          $this->db->where('nabcons_advisory.type',$var);
        }
      }

        $this->db->join("nabcons_dept_master", 'nabcons_advisory.department=nabcons_dept_master.id');
      $advisory_info =$this->master_model->getRecords("nabcons_advisory",'',array('nabcons_advisory.*', 'nabcons_dept_master.title as deptname'),array('nabcons_advisory.id'=>'desc'));
      
      //echo $this->db->last_query();exit;
      $extraTitle = '';
      if($var!='')
      {
          $extraTitle = ucfirst(str_replace('_',' ',$var));
      } 

    
      $this->arr_view_data['extraTitle']      = $extraTitle;
      $this->arr_view_data['page_title']      = $this->module_title." List";
      $this->arr_view_data['module_title']    = $this->module_title;
      $this->arr_view_data['module_url_path'] = $this->module_url_path;
      $this->arr_view_data['advisory_info']       = $advisory_info;
      $this->arr_view_data['advisory_access']       = $this->advisory_access;
      $this->arr_view_data['middle_content']  = $this->module_view_folder."advisory_list";
      $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
  }
  
  
  public function edit($id)
    {   
    hasemployeepanelaccess();
    if ($id=='' || $this->advisory_access == false) 
        {
            redirect($this->module_url_path); 
        }   

        if(is_numeric($id))
        {   
            
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_advisory');
            
            if($this->input->post('submit'))
            { 
                $this->form_validation->set_rules('title', 'Title','required');     
                $this->form_validation->set_rules('type', 'Type','required');
                $this->form_validation->set_rules('description', 'Description','required');
                $this->form_validation->set_rules('department', 'Department','required');       
                $this->form_validation->set_rules('date', 'Date','required');
                $this->form_validation->set_rules('document[]','Documents', 'callback_handle_upload[edit]');
             
                if($this->form_validation->run() == TRUE)
                {

                   $old_document_name = $this->input->post('old_document_name');
                   $totalFiles = $old_document_name;
                     

                     $count = count($_FILES['document']['name']);
                     //echo '>>'.$count;exit;

                    if(isset($_FILES['document']['name']))
                    {
                        
                        $data = array();
                        
                        for($i=0;$i<$count;$i++){
               
                        if(!empty($_FILES['document']['name'][$i])){

                            $file_name_to_dispaly = $this->config->item('project_name').''.round(microtime(true)).'_'.str_replace(' ','',$_FILES['document']['name'][$i]);
                 
                          $_FILES['file']['name'] = $_FILES['document']['name'][$i];
                          $_FILES['file']['type'] = $_FILES['document']['type'][$i];
                          $_FILES['file']['tmp_name'] = $_FILES['document']['tmp_name'][$i];
                          $_FILES['file']['error'] = $_FILES['document']['error'][$i];
                          $_FILES['file']['size'] = $_FILES['document']['size'][$i];

                          $config['upload_path'] = './uploads/advisory/';
                          if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE); 
                          $config['allowed_types'] = 'pdf|doc|docx|txt|xls|xlsx';
                          $config['max_size'] = '100000'; // max_size in kb
                          $config['file_name'] = $file_name_to_dispaly;
                          $config['overwrite']     =  TRUE;
                 
                          $this->load->library('upload',$config); 
                          $this->upload->initialize($config); // Important

                          if(!$this->upload->do_upload('file'))
                          {  
                                $data['error'] = $this->upload->display_errors();
                                $this->session->set_flashdata('error_message',$this->upload->display_errors());
                                redirect($this->module_url_path.'/edit/'.$id);  
                          }
                 
                          if($this->upload->do_upload('file')){
                            $uploadData = $this->upload->data();
                            $filename = $uploadData['file_name'];

                            $data['totalFiles'][] = $filename;
                          }
                          
                        }
                      }
                        
                        if(!empty($data['totalFiles']))
                        {
                            $totalFiles = implode('***',$data['totalFiles']);

                            if($old_document_name != '')
                            {
                              $explodeDoc  = explode('***',$old_document_name);
                              for($j=0;$j<count($explodeDoc);$j++)
                              {
                                //unlink prevoius documents
                                if($explodeDoc[$j]!='') unlink('./uploads/advisory/'.$explodeDoc[$j]);
                              }
                            }

                        }
                    
                    }
                   
                
                    $title              = trim($this->input->post('title'));
                    $type           =  trim($this->input->post('type'));
                    $description           =  trim($this->input->post('description'));
                    $department           =  trim($this->input->post('department'));
                    $date            = trim($this->input->post('date'));
                   

                    $arr_update = array(
                        'title' => $title,
                        'type' => $type,
                        'description'=>$description,
                        'department'=>$department,
                        'date' => date('Y-m-d',strtotime($date)),
                        'documents' => $totalFiles,
                        
                    );
                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('nabcons_advisory',$arr_update,$arr_where);
                     
                    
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
                        $this->session->set_flashdata('success_message',$this->module_title." Updated Successfully.");
                    }

                    else
                    {
                        $this->session->set_flashdata('error_message'," Something Went Wrong While Updating The ".ucfirst($this->module_title).".");
                    }
                    redirect($this->module_url_path);
                }   
                
            }
            
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid Selection Of Record');
            redirect($this->module_url_path);
        }
         
        $advisory_dept =$this->master_model->getRecords("nabcons_dept_master",'','',array('id'=>'desc'));
        $this->arr_view_data['advisory_dept']      = $advisory_dept;
        $this->arr_view_data['advisory_info']        = $arr_data;
        $this->arr_view_data['page_title']      = "Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."edit";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }


    public function details()
    {   hasemployeepanelaccess();
        $id = $this->uri->segment(4);
        if($id=='')
        {
            redirect(base_url().'webmanager/advisory');
        }

        $aWhere = array('nabcons_advisory.id'=>$id);
        $this->db->order_by('nabcons_advisory.id','desc');
        $this->db->join("nabcons_dept_master", 'nabcons_advisory.department=nabcons_dept_master.id');
        $this->db->join("nabcons_employee_master", 'nabcons_advisory.uploaded_by=nabcons_employee_master.id');
        $arr_data = $this->master_model->getRecords('nabcons_advisory',$aWhere,array('nabcons_advisory.*', 'nabcons_dept_master.title as deptname','nabcons_employee_master.full_name'));
        //echo $this->db->last_query();exit;
        if(count($arr_data)==0)
        {
            redirect(base_url().'webmanager/advisory');
        }

        $this->arr_view_data['page_title']      = $this->module_title." Details";
        $this->arr_view_data['module_title']    = $this->module_title." Details";
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['arr_data']       = $arr_data;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."advisory_details";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data); 
        
    }
    public function common_information()
    {   
            hasemployeepanelaccess();
            $advisories_info =$this->master_model->getRecords("nabcons_advisory",array('type'=>'Advisories'),array('id','title'),array('id'=>'desc'),'0','3');
            $policies_info =$this->master_model->getRecords("nabcons_advisory",array('type'=>'Policies'),array('id','title'),array('id'=>'desc'),'0','3');
            $guidelines_info =$this->master_model->getRecords("nabcons_advisory",array('type'=>'Guidelines'),array('id','title'),array('id'=>'desc'),'0','3');
            $publications_info =$this->master_model->getRecords("nabcons_advisory",array('type'=>'Publications'),array('id','title'),array('id'=>'desc'),'0','3');
            $otherresources_info =$this->master_model->getRecords("nabcons_advisory",array('type'=>'Other Resources'),array('id','title'),array('id'=>'desc'),'0','3');
            $circular_info =$this->master_model->getRecords("nabcons_circular",'',array('id','circular_title'),array('id'=>'desc'),'0','3');

            $this->arr_view_data['page_title']      = "Data Repository";
            $this->arr_view_data['module_title']    = $this->module_title;
            $this->arr_view_data['module_url_path'] = $this->module_url_path;
            $this->arr_view_data['advisories_info']       = $advisories_info;
            $this->arr_view_data['policies_info']       = $policies_info;
            $this->arr_view_data['guidelines_info']       = $guidelines_info;
            $this->arr_view_data['publications_info']       = $publications_info;
            $this->arr_view_data['otherresources_info']       = $otherresources_info;
            $this->arr_view_data['circular_info']       = $circular_info;
            $this->arr_view_data['middle_content']  = $this->module_view_folder."common_information";
            $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

    function handle_upload($type,$secondval)
    {   
        if($secondval=="add")
        {
            $count = count($_FILES['document']['name']);
            if($_FILES['document']['name']!='')
            {
                for($i=0;$i<$count;$i++)
                {
                  if(!empty($_FILES['document']['name'][$i]))
                  {
                      $except = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');
                      if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['document']['name'][$i]))
                      {
                      $this->form_validation->set_message('handle_upload','Please Upload Valid File Type.');
                       return false;  
                      }
                  }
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
            $count = count($_FILES['document']['name']);
            if($_FILES['document']['name']!='')
            {
                for($i=0;$i<$count;$i++)
                {
                  if(!empty($_FILES['document']['name'][$i]))
                  {
                      $except = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');
                      if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['document']['name'][$i]))
                      {
                       $this->form_validation->set_message('handle_upload','Please Upload Valid File Type.');
                       return false;  
                      }
                  }
              }
            }   
                 
        }
    }
  
}