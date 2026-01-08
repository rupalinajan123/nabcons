<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class VideoGallery extends CI_Controller 
{

	public function __construct()
  	{
   		parent::__construct();

		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/admin'); 
		}
		
		// Check User Permission
		hasModuleAccess(8);//set same module id as in module_master table


  		$this->title = '';
  		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/videoGallery";
		$this->module_title       = "Video Gallery";
		$this->module_url_slug    = "Video Gallery";
		$this->module_view_folder = "Video_gallery/";     

	}

	public function index()
	{ 
		/*$where = "flag = 1";
		$order_by = array('video_id' =>'DESC');*/
		$this->db->where("flag = 1");
		$this->db->order_by('video_id','DESC');
		$video_info = $this->master_model->getRecords("nabcons_video_master");
		$this->data['page_title']      = $this->module_title." List";
		$this->data['module_title']    = $this->module_title;
		$this->data['module_url_path'] = $this->module_url_path;
		$this->data['video_info']      = $video_info;
		$this->data['show']            = 'list';
		$this->data['middle_content']  = $this->module_view_folder."video_gallery";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}// End of index

	public function submit($action,$id)
 	{	
		if(isset($_POST['submit']))
		{
			$videoId = trim($this->input->post('video_id'));
			//$this->form_validation->set_rules('files', 'files', 'required');	
			$this->form_validation->set_rules('title', 'Title',
				'required');		
			$this->form_validation->set_rules('link', 'Link',
				'required');	
			if ($this->form_validation->run() == TRUE )
			{
				if(!empty($_FILES['files']['name'])){

		          $_FILES['file']['name'] = $_FILES['files']['name'];
		          $_FILES['file']['type'] = $_FILES['files']['type'];
		          $_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'];
		          $_FILES['file']['error'] = $_FILES['files']['error'];
		          $_FILES['file']['size'] = $_FILES['files']['size'];

		          $config['upload_path'] = 'uploads/Video Gallery/'.$videoId.'/';
		          if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE); 
		          $config['allowed_types'] = 'jpg|jpeg|png|gif';
		          $config['max_size'] = '5000'; // max_size in kb
		          $config['file_name'] = $_FILES['files']['name'];

		          $this->filePath = $config['upload_path'].$config['file_name'];

		          if($action == 'edit'){	
		            $img_data = array(
						'image' => $config['upload_path'].$config['file_name'],
					);
					$this->master_model->updateRecord("nabcons_video_master",$img_data,array('video_id'=>$videoId));
				  }
		 
		          $this->load->library('upload',$config); 
		 
		          if($this->upload->do_upload('file')){
		            $uploadData = $this->upload->data();
		            $filename = $uploadData['file_name'];

		            $data['totalFiles'][] = $filename;
		          }
		        }
		        else{
		        	$this->filePath = '';
		        }
			
				if($action == 'add'){

					$this->title = 'add';
					
			        $insert_array = array(
	 					//'video_id' => $videoId,
	 					'title'  => trim($this->input->post('title')),
	 					'title_hindi'  => trim($this->input->post('title_hindi')),
	 					'image' => $config['upload_path'].$config['file_name'],
	 					'link'    => trim($this->input->post('link')),
	 					'flag'   => 1,
	 					'created_by' => $this->user_id,
	 					'created_dt' => date('Y-m-d H:i:s'),
	 					'modified_by' => '',
	 					'modified_dt' => ''
	 				);	

	 				$inserted_id=$this->master_model->insertRecord("nabcons_video_master",$insert_array);

	 				$logs_data = array(
						'logs_title' => 'Add'.$this->module_title,
						'logs_description' => serialize($insert_array),
						//'logs_previous_data' => serialize($page_info),
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => "Add",
						'log_created_on' => date('Y-m-d H:i:s')
					);

					$this->master_model->insertRecord("logs_master",$logs_data);
	    			$this->session->set_flashdata('success_message','Video Added successfully');
				}//add
				if($action == 'edit'){

					//$where = "video_id = ".$videoId;
					$this->db->where("video_id = ".$videoId);
					$video_info = $this->master_model->getRecords("nabcons_video_master");
					
					if($this->filePath == ''){
						$this->filePath = trim($this->input->post('old_img'));
					}

					 $update_array = array(
	 					'title'  => trim($this->input->post('title')),
	 					'title_hindi'  => trim($this->input->post('title_hindi')),
	 					'image' => $this->filePath,
	 					'link'    => trim($this->input->post('link')),
	 					'modified_by' => $this->user_id,
	 					'modified_dt' => date('Y-m-d H:i:s')
	 				);	

					$this->master_model->updateRecord("nabcons_video_master",$update_array,array('video_id'=>$videoId));

						$logs_data = array(
						'logs_title' => 'Update'.$this->module_title,
						'logs_description' => serialize($update_array),
						'logs_previous_data' => NULL,
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => "Update",
						'log_created_on' => date('Y-m-d H:i:s')
						);

					$this->master_model->insertRecord("logs_master",$logs_data);
					$this->session->set_flashdata('success_message','Video Updated successfully');
				}
				redirect($this->module_url_path);
			}//validation
		}//submit

		if($action == 'add'){
			$video_id = $this->master_model->next_id("video_id", "nabcons_video_master");
			$this->arr_view_data['video_id'] = $video_id; 
		}
		if($action == 'edit'){
			$video_data = $this->master_model->getRecords("nabcons_video_master",array("video_id"=>$id));
			$this->title = 'Update';
			$this->arr_view_data['video_data']  = $video_data;
			$this->arr_view_data['video_id']  = $video_data[0]['video_id'];
		}

		$this->arr_view_data['page_title']      = $this->title." ".$this->module_title;
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['action']		    = $action;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_video";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	public function delete($id){

		$delete_data = array(
			'flag' => 0
		);
		if($this->master_model->updateRecord("nabcons_video_master",$delete_data,array('video_id'=>$id)))
		{
			$this->session->set_flashdata('success_message','Video Deleted successfully');
			redirect($this->module_url_path);	
		}
	}

	public function details($id){
		//$where = "video_id=".$id;
		$this->db->where("video_id = ".$id);
		$video_info = $this->master_model->getRecords("nabcons_video_master");

		$this->data['page_title']      = $this->module_title." Details";
		$this->data['module_title']    = $this->module_title." Details";
		$this->data['module_url_path'] = $this->module_url_path;
		$this->data['video_info']      = $video_info;
		$this->data['middle_content']  = $this->module_view_folder."video_details";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}

	public function removeImg($video_id){
		
		if (!empty($_REQUEST['file_path'])) {
			if (unlink($_REQUEST['file_path'])) { 
			    
			    $update_data = array(
					'image' => ''
				);
				$this->master_model->updateRecord("nabcons_video_master",$update_data,array('video_id'=>$video_id)); 
				echo "1"; 
			} else {
			    echo "0";
			}
		} else {
		  echo "2";
		}
	}

	public function change_status($video_id, $stat)
    {
        
        if(is_numeric($video_id) && ($stat == '1' || $stat == '0') )
        {   
            $this->db->where('video_id',$video_id);
            $arr_data = $this->master_model->getRecords('nabcons_video_master');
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
            
            if($this->master_model->updateRecord('nabcons_video_master',$arr_update,array('video_id' => $video_id)))
            {
                $this->session->set_flashdata('success_message',$this->module_title.' Status Updated Successfully.');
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

}// End of class