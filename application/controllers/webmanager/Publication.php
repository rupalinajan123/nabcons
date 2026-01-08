<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Publication extends CI_Controller 
{

	public function __construct()
  	{
   		parent::__construct();

		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/login'); 
		}
		
		// Check User Permission
		hasModuleAccess(3);//set same module id as in module_master table


  		$this->title = '';
  		$this->id           = '';
		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/publication";
		$this->module_title       = "Publication";
		$this->module_url_slug    = "Publication";
		$this->module_view_folder = "publication/";     

	}

	public function index()
	{   
		/*$where = 'flag = 1';
		$order_by = array('id' =>'DESC');*/
		$this->db->where("flag = 1");
		$this->db->order_By('id','DESC');
		$event_info = $this->master_model->getRecords("nabcons_publication");
		$this->data['page_title']      = 'Intenal Publication';
		$this->data['module_title']    = $this->module_title;
		$this->data['module_url_path'] = $this->module_url_path;
		$this->data['event_info']       = $event_info;
		$this->data['middle_content']  = $this->module_view_folder."publication_list";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}// End of index

	public function submit($action,$id)
 	{	 
       
		if(isset($_POST['submit']))
		{ 
           
			$this->form_validation->set_rules('title_english', 'Title in English','required|min_length[3]');		
			$this->form_validation->set_rules('title_hindi', 'Title in Hindi','required');	
			$this->form_validation->set_rules('start_date', 'Start Date','required');
			$this->form_validation->set_rules('end_date', 'End Date','required');

			if ($this->form_validation->run() == TRUE )
			{
              $file_name     = $_FILES['doc_name']['name'];
                $arr_extension = array('pdf','doc','docx');

                if($file_name!="")
                {               
                    $ext = explode('.',$_FILES['doc_name']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    if(!in_array($ext[1],$arr_extension))
                    {
                        $this->session->set_flashdata('error_message','Please Upload pdf/docx Files.');
                        redirect($this->module_url_path.'/add_publication');  
                    }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/publication_files/';
                $config['allowed_types'] = 'pdf|doc|docx'; 
                $config['max_size']      = 20480;
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                
				// print_r($config);exit;
                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('doc_name'))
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
                    $filename = $this->input->post('doc_name',TRUE);
                }  

			if($action == 'add'){
				$this->title = 'add';
              
				$insert_data = array(
					//'id' => trim($this->input->post('id')),
					'title_english' => trim($this->input->post('title_english')),
					'title_hindi' => trim($this->input->post('title_hindi')),
					'start_date' => date('Y-m-d',strtotime($this->input->post('start_date'))),
                    'flag'   => 1,
					'end_date' => date('Y-m-d',strtotime($this->input->post('end_date'))),
					'doc_name'    => $filename,
					'created_dt' => date('Y-m-d H:i:s'),
				);
				$inserted_id = $this->master_model->insertRecord("nabcons_publication",$insert_data);
				$this->id  = mysqli_insert_id($this->db->conn_id);

				$logs_data = array(
					'logs_title' => 'Add'.$this->module_title,
					'logs_description' => serialize($insert_data),
					//'logs_previous_data' => serialize($page_info),
					'logs_emp_id' =>$this->user_id,  
					'ip_address' => $this->ip,
					'log_type' => "Add",
					'log_created_on' => date('Y-m-d H:i:s')
				);

				if($this->master_model->insertRecord("logs_master",$logs_data))
				{

				$this->session->set_flashdata('success_message','Publication Added Successfully');
				redirect($this->module_url_path);
				}
			}//add
			
			if($action == 'edit'){
            //   echo "Hiii";exit;
				$eventId = trim($this->input->post('id'));
				$this->title = 'Update';
				//$where = "id = ".$eventId;
				$this->db->where("id = ".$eventId);
				$event_info = $this->master_model->getRecords("nabcons_publication"); 
				$this->arr_view_data['publication_data']  = $event_info;
				
				$update_data = array(
					//'id' => trim($this->input->post('id')),
					'title_english' => trim($this->input->post('title_english')),
					'title_hindi' => trim($this->input->post('title_hindi')),
					'start_date' => $this->input->post('start_date'),
					'end_date' => $this->input->post('end_date'),
				);

			 
						
				if($this->master_model->updateRecord("nabcons_publication",$update_data,array('id'=>$eventId)))
				{
					$this->session->set_flashdata('success_message','Publication Updated Successfully');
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
		}}
   //submit
		if($action == 'add'){
			$id = $this->master_model->next_id("id", "nabcons_publication");
			$this->arr_view_data['id'] = $id; 
		}
		if($action == 'edit'){
			$publication_data = $this->master_model->getRecords("nabcons_publication",array("id"=>$id));
			$this->title = 'Update';
			$this->arr_view_data['publication_data']  = $publication_data;
			$this->arr_view_data['id']  = $publication_data[0]['id'];
            // print_r($this->arr_view_data['publication_data']);exit;
		}

		$this->arr_view_data['page_title']      = 'International Publication';
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['action']		    = $action;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_publication";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	public function upload($id){

		// 5 minutes execution time
		@set_time_limit(5 * 60);

		// Settings
		$targetDir = "uploads" . DIRECTORY_SEPARATOR . "Events/" . $id . DIRECTORY_SEPARATOR; 
		//$targetDir = 'uploads';
		$cleanupTargetDir = true; // Remove old files
		$maxFileAge = 5 * 3600; // Temp file age in seconds

		// Create target dir
		if (!file_exists($targetDir)) {
			@mkdir($targetDir);
			chmod($targetDir, 644);
		}

		// Get a file name
		if (isset($_REQUEST["name"])) {
			$fileName = $_REQUEST["name"];
		} elseif (!empty($_FILES)) {
			$fileName = $_FILES["file"]["name"];
		} else {
			$fileName = uniqid("file_");
		}

		$filePath = $targetDir . DIRECTORY_SEPARATOR . $fileName;

		$this->session->userdata('filename', $fileName);
		$this->session->userdata('filpath', $filePath);

		// Chunking might be enabled
		$chunk = isset($_REQUEST["chunk"]) ? intval($_REQUEST["chunk"]) : 0;
		$chunks = isset($_REQUEST["chunks"]) ? intval($_REQUEST["chunks"]) : 0;

		// Remove old temp files	
		if ($cleanupTargetDir) {
			if (!is_dir($targetDir) || !$dir = opendir($targetDir)) {
				die('{"jsonrpc" : "2.0", "error" : {"code": 100, "message": "Failed to open temp directory."}, "id" : "id"}');
			}

			while (($file = readdir($dir)) !== false) {
				$tmpfilePath = $targetDir . DIRECTORY_SEPARATOR . $file;

				// If temp file is current file proceed to the next
				if ($tmpfilePath == "{$filePath}.part") {
					continue;
				}

				// Remove temp file if it is older than the max age and is not the current file
				if (preg_match('/\.part$/', $file) && (filemtime($tmpfilePath) < time() - $maxFileAge)) {
					@unlink($tmpfilePath);
				}
			}
			closedir($dir);
		}	

		// Open temp file
		if (!$out = @fopen("{$filePath}.part", $chunks ? "ab" : "wb")) {
			die('{"jsonrpc" : "2.0", "error" : {"code": 102, "message": "Failed to open output stream."}, "id" : "id"}');
		}

		if (!empty($_FILES)) {
			if ($_FILES["file"]["error"] || !is_uploaded_file($_FILES["file"]["tmp_name"])) {
				die('{"jsonrpc" : "2.0", "error" : {"code": 103, "message": "Failed to move uploaded file."}, "id" : "id"}');
			}

			// Read binary input stream and append it to temp file
			if (!$in = @fopen($_FILES["file"]["tmp_name"], "rb")) {
				die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
			}
		} else {	
			if (!$in = @fopen("php://input", "rb")) {
				die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
			}
		}

		while ($buff = fread($in, 4096)) {
			fwrite($out, $buff);
		}

		@fclose($out);
		@fclose($in);

		// Check if file has been uploaded
		if (!$chunks || $chunk == $chunks - 1) {
			// Strip the temp .part suffix off 
			rename("{$filePath}.part", $filePath);
		}

		// Return Success JSON-RPC response
		die('{"jsonrpc" : "2.0", "result" : null, "id" : "id"}');

	}

	public function removeImg($id){
		//$where = "id = ".$id;
		$this->db->where("id = ".$id);
		$image_info = $this->master_model->getRecords("nabcons_publication");
		$filePathArr = explode('/', $_REQUEST['file_path']);

		$last_element = end($filePathArr); 
		$data = str_replace($last_element,"",$image_info[0]['file_name']);
		
		if (!empty($_REQUEST['file_path'])) {
			if (unlink($_REQUEST['file_path'])) { 
			    echo "1"; 
			    
			    $update_data = array(
					'file_name' => $data
				);
				$this->master_model->updateRecord("nabcons_publication",$update_data,array('id'=>$id)); 
			} else {
			    echo "0";
			}
		} else {
		  echo "2";
		}
	}

	public function details($id){
		//$where = "id=".$id;
		$this->db->where("id = ".$id);
		$events = $this->master_model->getRecords("nabcons_publication");

		$this->data['page_title']      = $this->module_title." Details";
		$this->data['module_title']    = $this->module_title." Details";
		$this->data['module_url_path'] = $this->module_url_path;
		$this->data['events']      	   = $events;
		$this->data['show']            = 'details';
		$this->data['middle_content']  = $this->module_view_folder."publication_details";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}

	public function delete($id){
		$delete_data = array(
			'flag' => 0 //is_delete flag
            // 'id'=>$id
		);
		if($this->master_model->updateRecord("nabcons_publication",$delete_data,array('id'=>$id)))
		{
			$this->session->set_flashdata('success_message','Event Deleted successfully');
			redirect($this->module_url_path);	
		}
	}

	public function change_status($id, $stat)
    {
        
        if(is_numeric($id) && ($stat == '1' || $stat == '0') )
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_publication');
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
            
            if($this->master_model->updateRecord('nabcons_publication',$arr_update,array('id' => $id)))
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


}