<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Events extends CI_Controller 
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
  		$this->event_id           = '';
		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/events";
		$this->module_title       = "Events";
		$this->module_url_slug    = "Events";
		$this->module_view_folder = "events/";     

	}

	public function index()
	{   
		/*$where = 'flag = 1';
		$order_by = array('event_id' =>'DESC');*/
		$this->db->where("flag = 1");
		$this->db->order_By('event_id','DESC');
		$event_info = $this->master_model->getRecords("nabcons_event_master");
		$this->data['page_title']      = 'News & Events';
		$this->data['module_title']    = $this->module_title;
		$this->data['module_url_path'] = $this->module_url_path;
		$this->data['event_info']       = $event_info;
		$this->data['middle_content']  = $this->module_view_folder."event_list";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}// End of index

	public function submit($action,$id)
 	{	 
		if(isset($_POST['submit']))
		{ 
			$this->form_validation->set_rules('title_english', 'Title in English',
				'required|min_length[3]');		
			$this->form_validation->set_rules('title_hindi', 'Title in Hindi',
				'required');	
			// $this->form_validation->set_rules('url', 'URL Title',
			// 	'required|min_length[2]|is_unique[nabcons_page_master.url ]');	
			$this->form_validation->set_rules('description_english', 'Description in English','required|min_length[5]');
			$this->form_validation->set_rules('description_hindi', 'Description in Hindi','required|min_length[5]');
			$this->form_validation->set_rules('start_date', 'Start Date','required');
			$this->form_validation->set_rules('end_date', 'End Date','required');
			//$this->form_validation->set_rules('status', 'Status', 'required');	
			// $eventId = trim($this->input->post('event_id'));
			// $filesStr = $this->input->post('filesStr');
			// $filePath = $targetDir = "uploads" . DIRECTORY_SEPARATOR . "Events" . DIRECTORY_SEPARATOR . $eventId . DIRECTORY_SEPARATOR;
			if ($this->form_validation->run() == TRUE )
			{
			if($action == 'add'){
				$this->title = 'add';
				
				$insert_data = array(
					//'event_id' => trim($this->input->post('event_id')),
					'title_english' => trim($this->input->post('title_english')),
					'title_hindi' => trim($this->input->post('title_hindi')),
					'desc_english' => trim($this->input->post('description_english')),
					'desc_hindi' => trim($this->input->post('description_hindi')),
					'start_date' => date('Y-m-d',strtotime($this->input->post('start_date'))),
					'end_date' => date('Y-m-d',strtotime($this->input->post('end_date'))),
					'flag'   => 1,
					'created_by' => $this->user_id,
					'created_dt' => date('Y-m-d H:i:s'),
					'modified_by' => '',
					'add_in_whats_new' => !empty($this->input->post('add_in_whats_new')) ? 'yes' : 'no',
					'modified_dt' => '',
				);

				$inserted_id=$this->master_model->insertRecord("nabcons_event_master",$insert_data);
				$this->event_id  = mysqli_insert_id($this->db->conn_id);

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

				$this->session->set_flashdata('success_message','Event Added Successfully');
				redirect($this->module_url_path);
				}
			}//add
			
			if($action == 'edit'){

				$eventId = trim($this->input->post('event_id'));

				$this->title = 'Update';
				//$where = "event_id = ".$eventId;
				$this->db->where("event_id = ".$eventId);
				$event_info = $this->master_model->getRecords("nabcons_event_master"); 
				$this->arr_view_data['event_data']  = $event_info;
				
				$update_data = array(
					//'event_id' => trim($this->input->post('event_id')),
					'title_english' => trim($this->input->post('title_english')),
					'title_hindi' => trim($this->input->post('title_hindi')),
					'desc_english' => trim($this->input->post('description_english')),
					'desc_hindi' => trim($this->input->post('description_hindi')),
					'start_date' => $this->input->post('start_date'),
					'end_date' => $this->input->post('end_date'),
					'flag'   => 1,
					'modified_by' => $this->user_id,
					'add_in_whats_new' => !empty($this->input->post('add_in_whats_new')) ? 'yes' : 'no',
					'modified_dt' => date('Y-m-d H:i:s'),
				);

			 
						
				if($this->master_model->updateRecord("nabcons_event_master",$update_data,array('event_id'=>$eventId)))
				{
					$this->session->set_flashdata('success_message','Event Updated Successfully');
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
			$event_id = $this->master_model->next_id("event_id", "nabcons_event_master");
			$this->arr_view_data['event_id'] = $event_id; 
		}
		if($action == 'edit'){
			$event_data = $this->master_model->getRecords("nabcons_event_master",array("event_id"=>$id));
			$this->title = 'Update';
			$this->arr_view_data['event_data']  = $event_data;
			$this->arr_view_data['event_id']  = $event_data[0]['event_id'];
		}

		$this->arr_view_data['page_title']      = 'News & Events';
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['action']		    = $action;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_event";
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

	public function removeImg($event_id){
		//$where = "event_id = ".$event_id;
		$this->db->where("event_id = ".$event_id);
		$image_info = $this->master_model->getRecords("nabcons_event_master");
		$filePathArr = explode('/', $_REQUEST['file_path']);

		$last_element = end($filePathArr); 
		$data = str_replace($last_element,"",$image_info[0]['file_name']);
		
		if (!empty($_REQUEST['file_path'])) {
			if (unlink($_REQUEST['file_path'])) { 
			    echo "1"; 
			    
			    $update_data = array(
					'file_name' => $data
				);
				$this->master_model->updateRecord("nabcons_event_master",$update_data,array('event_id'=>$event_id)); 
			} else {
			    echo "0";
			}
		} else {
		  echo "2";
		}
	}

	public function details($event_id){
		//$where = "event_id=".$event_id;
		$this->db->where("event_id = ".$event_id);
		$events = $this->master_model->getRecords("nabcons_event_master");

		$this->data['page_title']      = $this->module_title." Details";
		$this->data['module_title']    = $this->module_title." Details";
		$this->data['module_url_path'] = $this->module_url_path;
		$this->data['events']      	   = $events;
		$this->data['show']            = 'details';
		$this->data['middle_content']  = $this->module_view_folder."event_details";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}

	public function delete($id){
		$delete_data = array(
			'flag' => 0 //is_delete flag
		);
		if($this->master_model->updateRecord("nabcons_event_master",$delete_data,array('event_id'=>$id)))
		{
			$this->session->set_flashdata('success_message','Event Deleted successfully');
			redirect($this->module_url_path);	
		}
	}

	public function change_status($event_id, $stat)
    {
        
        if(is_numeric($event_id) && ($stat == '1' || $stat == '0') )
        {   
            $this->db->where('event_id',$event_id);
            $arr_data = $this->master_model->getRecords('nabcons_event_master');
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
            
            if($this->master_model->updateRecord('nabcons_event_master',$arr_update,array('event_id' => $event_id)))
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

    public function update_approval($event_id, $approval)
    {
		$this->db->where('event_id',$event_id);
        $arr_data = $this->master_model->getRecords('nabcons_event_master');
        // echo "<pre>";
        // print_r($arr_data);die;
        if(empty($arr_data))
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
            redirect($this->module_url_path);
        }   

        $arr_update =  array();

        if($approval == 'Pending')
        {
            $arr_update['is_approve'] = "Approve";
        }
            
        if($this->master_model->updateRecord('nabcons_event_master',$arr_update,array('event_id' => $event_id)))
        {
            $this->session->set_flashdata('success_message',$this->module_title.' Approved Successfully.');
            redirect($this->module_url_path);
        }
    }

}