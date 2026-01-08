<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Testimonials extends CI_Controller 
{

	public function __construct()
  	{
   		parent::__construct();

		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/admin'); 
		}
		
		// Check User Permission
		hasModuleAccess(9);//set same module id as in module_master table

  		$this->title = '';
  		$this->event_id           = '';
		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/testimonials";
		$this->module_title       = "Testimonials";
		$this->module_url_slug    = "Testimonials";
		$this->module_view_folder = "testimonials/";     
		$this->filePath = '';

		$this->load->library('form_validation'); 
	}

	public function index()
	{ 
		/*$where = 'flag = 1';
		$order_by = array('tstmonial_id' =>'DESC');*/
		$this->db->where("flag = 1");
		$this->db->order_by('tstmonial_id','DESC');
		$testimonials_info = $this->master_model->getRecords("nabcons_testimonial_master");
		$this->data['page_title']      = $this->module_title." List";
		$this->data['module_title']    = $this->module_title;
		$this->data['module_url_path'] = $this->module_url_path;
		$this->data['testimonials_info'] = $testimonials_info;
		$this->data['middle_content']  = $this->module_view_folder."testimonial_list";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}// End of index

	public function submit($action,$id)
 	{	
		if(isset($_POST['submit']))
		{
			$tstmonialId = trim($this->input->post('tstmonial_id'));
			$this->form_validation->set_rules('title', 'Title in English',
				'required');	
			$this->form_validation->set_rules('title_hindi', 'Title in Hindi',
				'required');		
			$this->form_validation->set_rules('description', 'Description in English',
				'required');	
			$this->form_validation->set_rules('description_hindi', 'Description in Hindi',
				'required');
			$this->form_validation->set_rules('person_name', 'Person Name in English',
				'required');	
			$this->form_validation->set_rules('pname_hindi', 'Person Name in Hindi',
				'required');	
			$this->form_validation->set_rules('designation', 'Designation in English','required');
			$this->form_validation->set_rules('designation_hindi', 'Designation in Hindi','required');
			$this->form_validation->set_rules('company_addr', 'Company Address in English','required');
			$this->form_validation->set_rules('company_addr_hindi', 'Company Address n Hindi','required');
			
			if ($this->form_validation->run() == TRUE )
			{

				if(!empty($_FILES['files']['name'])){

		          $_FILES['file']['name'] = $_FILES['files']['name'];
		          $_FILES['file']['type'] = $_FILES['files']['type'];
		          $_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'];
		          $_FILES['file']['error'] = $_FILES['files']['error'];
		          $_FILES['file']['size'] = $_FILES['files']['size'];

		          $config['upload_path'] = 'uploads/testimonials/'.$tstmonialId.'/';
		          if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE); 
		          $config['allowed_types'] = 'jpg|jpeg|png|gif';
		          $config['max_size'] = '5000'; // max_size in kb
		          $config['file_name'] = $_FILES['files']['name'];

		          $this->filePath = $config['upload_path'].$config['file_name'];

		          if($action == 'edit'){	
		            $img_data = array(
						'image' => $config['upload_path'].$config['file_name'],
					);
					$this->master_model->updateRecord("nabcons_testimonial_master",$img_data,array('tstmonial_id'=>$id));
				  }
		 
		          $this->load->library('upload',$config); 
		 
		          if($this->upload->do_upload('file')){
		            $uploadData = $this->upload->data();
		            $filename = $uploadData['file_name'];

		            $data['totalFiles'][] = $filename;
		          }
		        }
		        if($action == 'add'){
					$this->title = 'add';
					
			        $insert_data = array(
						//'tstmonial_id' => trim($this->input->post('tstmonial_id')),
						'title' => trim($this->input->post('title')),
						'title_hindi' => trim($this->input->post('title_hindi')),
						'description' => trim($this->input->post('description')),
						'description_hindi' => trim($this->input->post('description_hindi')),
						'image' => $config['upload_path'].$config['file_name'],
						'person_name' => trim($this->input->post('person_name')),
						'pname_hindi' => trim($this->input->post('pname_hindi')),
						'designation' => trim($this->input->post('designation')),
						'designation_hindi' => trim($this->input->post('designation_hindi')),
						'company_addr' => trim($this->input->post('company_addr')),
						'company_addr_hindi' => trim($this->input->post('company_addr_hindi')),
						'flag'   => 1,
						'created_by' => $this->user_id,
						'created_dt' => date('Y-m-d H:i:s'),
						'modified_by' => '',
						'modified_dt' => '',
					);

					$inserted_id = $this->master_model->insertRecord("nabcons_testimonial_master",$insert_data);

					$this->testimonial_id  = mysqli_insert_id($this->db->conn_id);

					$logs_data = array(
						'logs_title' => 'Add'.$this->module_title,
						'logs_description' => serialize($insert_data),
						//'logs_previous_data' => serialize($page_info),
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => "Add",
						'log_created_on' => date('Y-m-d H:i:s')
					);

					$this->master_model->insertRecord("logs_master",$logs_data);

					$this->session->set_flashdata('success_message','Testimonial added successfully');

					redirect($this->module_url_path);
				}//add

		        if($action == 'edit'){
					$tstmonial_id = $this->input->post('tstmonial_id');

					$testimonial_data = $this->master_model->getRecords("nabcons_testimonial_master",array("tstmonial_id"=>$id));
					$this->title = 'Update';

					$this->arr_view_data['testimonial_data']  = $testimonial_data;

					$update_data = array(
						'title' => trim($this->input->post('title')),
						'title_hindi' => trim($this->input->post('title_hindi')),
						'description' => trim($this->input->post('description')),
						'description_hindi' => trim($this->input->post('description_hindi')),
						'image' => $this->filePath,
						'person_name' => trim($this->input->post('person_name')),
						'pname_hindi' => trim($this->input->post('pname_hindi')),
						'designation' => trim($this->input->post('designation')),
						'designation_hindi' => trim($this->input->post('designation_hindi')),
						'company_addr' => trim($this->input->post('company_addr')),
						'company_addr_hindi' => trim($this->input->post('company_addr_hindi')),
						'modified_by' => $this->user_id,
						'modified_dt' => date('Y-m-d H:i:s'),
					);
							
					if($this->master_model->updateRecord("nabcons_testimonial_master",$update_data,array('tstmonial_id'=>$tstmonial_id)))
					{
						$this->session->set_flashdata('success_message','Testimonial updated successfully');
						redirect($this->module_url_path);	
					}

					$logs_data = array(
						'logs_title' => 'Update'.$this->module_title,
						'logs_description' => serialize($update_data),
						'logs_previous_data' => NULL,
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => "Update",
						'log_created_on' => date('Y-m-d H:i:s')
						);

					$this->master_model->insertRecord("logs_master",$logs_data);
				}//edit
				
			}//validation
		}//submit
		if($action == 'add'){
			$tstmonial_id = $this->master_model->next_id("tstmonial_id", "nabcons_testimonial_master");
			$this->arr_view_data['tstmonial_id'] = $tstmonial_id; 
		}
		if($action == 'edit'){
			$testimonial_data = $this->master_model->getRecords("nabcons_testimonial_master",array("tstmonial_id"=>$id));
			$this->title = 'Update';
			$this->arr_view_data['testimonial_data']  = $testimonial_data;
			$this->arr_view_data['tstmonial_id']  = $testimonial_data[0]['tstmonial_id'];
		}
		$this->arr_view_data['page_title']      = $this->title." ".$this->module_title;
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['action']		    = $action;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_testimonial";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	public function delete($id){
		$delete_data = array(
			'flag' => 0
		);
		if($this->master_model->updateRecord("nabcons_testimonial_master",$delete_data,array('tstmonial_id'=>$id)))
		{
			$this->session->set_flashdata('success_message','Data Deleted successfully');
			redirect($this->module_url_path);	
		}
	}

	public function details($tstmonial_id)
	{
		$this->db->where("tstmonial_id = ".$tstmonial_id);
		$testimonials =  $this->master_model->getRecords("nabcons_testimonial_master");

		$this->arr_view_data['page_title']         = " Detail ".$this->module_title;
		$this->arr_view_data['module_title']       = $this->module_title;
		$this->arr_view_data['module_url_path']    = $this->module_url_path;
		$this->arr_view_data['testimonials']   = $testimonials;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."testimonial_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}

	public function change_status($id,$stat)
    {
        
        if(is_numeric($id) && ($stat == '1' || $stat == '0') )
        {   
            $this->db->where('tstmonial_id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_testimonial_master');
            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid selection of record');
                redirect($this->module_url_path);
            }   

            $arr_update =  array();

            if($stat == '1')
            {
                $arr_update['status'] = "0";
                $logs_title        = "In-active";
                $logs_description  = $this->module_title.' deactivated by '.$this->name;
                $log_type          = "Inactive";
            }
            else
            {
                $arr_update['status'] = "1";
                $logs_title        = "Active";
                $logs_description  = $this->module_title.' activated by '.$this->name;
                $log_type          = "Active";
            }
            
            if($this->master_model->updateRecord('nabcons_testimonial_master',$arr_update,array('tstmonial_id' => $id)))
            {
                $this->session->set_flashdata('success_message',$this->module_title.' status updated successfully.');
            }
            else
            {
                $this->session->set_flashdata('error_message','Oops,something went wrong while updating the record status.');
            }
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
        }
        redirect($this->module_url_path);   
    }

    public function removeImg($tstmonial_id){
		
		if (!empty($_REQUEST['file_path'])) {
			if (unlink($_REQUEST['file_path'])) { 
			    
			    $update_data = array(
					'image' => ''
				);
				$this->master_model->updateRecord("nabcons_testimonial_master",$update_data,array('tstmonial_id'=>$tstmonial_id)); 
				echo "1"; 
			} else {
			    echo "0";
			}
		} else {
		  echo "2";
		}
	}

}// End of class