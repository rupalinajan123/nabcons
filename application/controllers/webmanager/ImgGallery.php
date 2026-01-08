<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class ImgGallery extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();

    if ($this->session->userdata('nabcons_id') == "")
    {
      redirect(base_url() . 'webmanager/admin');
    }

    // Check User Permission
    hasModuleAccess(7); //set same module id as in module_master table


    $this->title = '';
    $this->arr_view_data      = [];
    $this->user_id            =  $this->session->userdata('nabcons_id');
    $this->name               =  $this->session->userdata('nabcons_username');
    $this->ip                 =  $this->input->ip_address();
    $this->module_url_path    =  base_url() . $this->config->item('admin_panel_slug') . "/imgGallery";
    $this->module_title       = "Image Gallery";
    $this->module_url_slug    = "Image Gallery";
    $this->module_view_folder = "Image_gallery/";
  }

  public function index()
  {
    /*$where = "flag = 1";
		$order_by = array('img_id' =>'DESC');*/
    $this->db->where("flag = 1");
    $this->db->order_by('img_id', 'DESC');
    $image_info = $this->master_model->getRecords("nabcons_image_master");
    $this->data['page_title']      = $this->module_title . " List";
    $this->data['module_title']    = $this->module_title;
    $this->data['module_url_path'] = $this->module_url_path;
    $this->data['image_info']      = $image_info;
    $this->data['show']            = 'list';
    $this->data['middle_content']  = $this->module_view_folder . "img_gallery";
    $this->load->view('admin/layout/admin_combo', $this->data);
  } // End of index

  public function submit($action, $id)
  {
    if (isset($_POST['submit']))
    {
      $imgId = trim($this->input->post('img_id'));

      $filesStr = $this->input->post('filesStr');
      $filePath = $targetDir = "uploads" . DIRECTORY_SEPARATOR . "Image_Gallery" . DIRECTORY_SEPARATOR . $imgId . DIRECTORY_SEPARATOR;

      if ($action == 'add')
      {

        $this->title = 'add';

        $insert_array = array(
          //'img_id' => $imgId,
          'title'  => trim($this->input->post('title')),
          'title_hindi'  => trim($this->input->post('title_hindi')),
          'file_name' => $filesStr,
          'file_path' => $filePath,
          'flag'  => 1,
          'created_by' => $this->user_id,
          'created_dt' => date('Y-m-d H:i:s'),
          'modified_by' => '',
          'modified_dt' => ''
        );

        $inserted_id = $this->master_model->insertRecord("nabcons_image_master", $insert_array);

        $logs_data = array(
          'logs_title' => 'Add' . $this->module_title,
          'logs_description' => serialize($insert_array),
          //'logs_previous_data' => serialize($page_info),
          'logs_emp_id' => $this->user_id,
          'ip_address' => $this->ip,
          'log_type' => "Add",
          'log_created_on' => date('Y-m-d H:i:s')
        );

        $this->master_model->insertRecord("logs_master", $logs_data);
        $this->session->set_flashdata('success_message', 'Images Added successfully.');
      } //add
      if ($action == 'edit')
      {

        //$where = "img_id = ".$imgId;
        $this->db->where("img_id = " . $imgId);
        $image_info = $this->master_model->getRecords("nabcons_image_master");
        $files = $image_info[0]['file_name'] . '|' . $filesStr;

        $update_array = array(
          'title'  => trim($this->input->post('title')),
          'title_hindi'  => trim($this->input->post('title_hindi')),
          'file_name' => $files,
          'file_path' => $filePath,
          'modified_by' => $this->user_id,
          'modified_dt' => date('Y-m-d H:i:s')
        );

        $this->master_model->updateRecord("nabcons_image_master", $update_array, array('img_id' => $imgId));

        $logs_data = array(
          'logs_title' => 'Update' . $this->module_title,
          'logs_description' => serialize($update_array),
          'logs_previous_data' => NULL,
          'logs_emp_id' => $this->user_id,
          'ip_address' => $this->ip,
          'log_type' => "Update",
          'log_created_on' => date('Y-m-d H:i:s')
        );

        $this->master_model->insertRecord("logs_master", $logs_data);
        $this->session->set_flashdata('success_message', 'Images Updated successfully');
      }

      redirect($this->module_url_path);
    } //submit

    if ($action == 'add')
    {
      $img_id = $this->master_model->next_id("img_id", "nabcons_image_master");
      $this->arr_view_data['img_id'] = $img_id;
    }
    if ($action == 'edit')
    {
      $image_data = $this->master_model->getRecords("nabcons_image_master", array("img_id" => $id));
      $this->title = 'Update';
      $this->arr_view_data['image_data']  = $image_data;
      $this->arr_view_data['img_id']  = $image_data[0]['img_id'];
    }

    $this->arr_view_data['page_title']      = $this->title . " " . $this->module_title;
    $this->arr_view_data['module_title']    = $this->module_title;
    $this->arr_view_data['action']        = $action;
    $this->arr_view_data['module_url_path'] = $this->module_url_path;
    $this->arr_view_data['middle_content']  = $this->module_view_folder . "add_image";
    $this->load->view('admin/layout/admin_combo', $this->arr_view_data);
  }

  public function upload($id)
  {

    // 5 minutes execution time
    @set_time_limit(5 * 60);

    // Settings
    $targetDir = "uploads" . DIRECTORY_SEPARATOR . "Image_Gallery/" . $id . DIRECTORY_SEPARATOR;
    //$targetDir = 'uploads';
    $cleanupTargetDir = true; // Remove old files
    $maxFileAge = 5 * 3600; // Temp file age in seconds

    // Create target dir
    if (!file_exists($targetDir))
    {
      // @mkdir($targetDir);
      // chmod($targetDir, 644);
      @mkdir($targetDir, 0755, true);
      chmod($targetDir, 0755);
    }

    // Get a file name
    if (isset($_REQUEST["name"]))
    {
      $fileName = $_REQUEST["name"];
    }
    elseif (!empty($_FILES))
    {
      $fileName = $_FILES["file"]["name"];
    }
    else
    {
      $fileName = uniqid("file_");
    }

    $filePath = $targetDir . DIRECTORY_SEPARATOR . $fileName;

    $this->session->userdata('filename', $fileName);
    $this->session->userdata('filpath', $filePath);

    // Chunking might be enabled
    $chunk = isset($_REQUEST["chunk"]) ? intval($_REQUEST["chunk"]) : 0;
    $chunks = isset($_REQUEST["chunks"]) ? intval($_REQUEST["chunks"]) : 0;

    // Remove old temp files	
    if ($cleanupTargetDir)
    {
      if (!is_dir($targetDir) || !$dir = opendir($targetDir))
      {
        die('{"jsonrpc" : "2.0", "error" : {"code": 100, "message": "Failed to open temp directory."}, "id" : "id"}');
      }

      while (($file = readdir($dir)) !== false)
      {
        $tmpfilePath = $targetDir . DIRECTORY_SEPARATOR . $file;

        // If temp file is current file proceed to the next
        if ($tmpfilePath == "{$filePath}.part")
        {
          continue;
        }

        // Remove temp file if it is older than the max age and is not the current file
        if (preg_match('/\.part$/', $file) && (filemtime($tmpfilePath) < time() - $maxFileAge))
        {
          @unlink($tmpfilePath);
        }
      }
      closedir($dir);
    }

    // Open temp file
    if (!$out = @fopen("{$filePath}.part", $chunks ? "ab" : "wb"))
    {
      die('{"jsonrpc" : "2.0", "error" : {"code": 102, "message": "Failed to open output stream."}, "id" : "id"}');
    }

    if (!empty($_FILES))
    {
      if ($_FILES["file"]["error"] || !is_uploaded_file($_FILES["file"]["tmp_name"]))
      {
        die('{"jsonrpc" : "2.0", "error" : {"code": 103, "message": "Failed to move uploaded file."}, "id" : "id"}');
      }

      // Read binary input stream and append it to temp file
      if (!$in = @fopen($_FILES["file"]["tmp_name"], "rb"))
      {
        die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
      }
    }
    else
    {
      if (!$in = @fopen("php://input", "rb"))
      {
        die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
      }
    }

    while ($buff = fread($in, 4096))
    {
      fwrite($out, $buff);
    }

    @fclose($out);
    @fclose($in);

    // Check if file has been uploaded
    if (!$chunks || $chunk == $chunks - 1)
    {
      // Strip the temp .part suffix off 
      rename("{$filePath}.part", $filePath);
    }

    // Return Success JSON-RPC response
    die('{"jsonrpc" : "2.0", "result" : null, "id" : "id"}');
  }

  public function removeImg($imgId)
  {
    //$where = "img_id = ".$img_id;
    $this->db->where("img_id = " . $imgId);
    $image_info = $this->master_model->getRecords("nabcons_image_master");

    $filePathArr = explode('/', $_REQUEST['file_path']);

    $last_element = end($filePathArr);

    $data = str_replace($last_element, "", $image_info[0]['file_name']);

    $data = str_replace("||", "|", $data);

    if (!empty($_REQUEST['file_path']))
    {
      if (unlink($_REQUEST['file_path']))
      {
        echo "1";

        $update_data = array(
          'file_name' => $data
        );
        $this->master_model->updateRecord("nabcons_image_master", $update_data, array('img_id' => $imgId));
      }
      else
      {
        echo "0";
      }
    }
    else
    {
      echo "2";
    }
  }

  public function details($id)
  {

    $imgId = $this->uri->segment(4);

    //$where = "img_id = 14";

    $this->db->where("img_id", $imgId);
    $image_info = $this->master_model->getRecords("nabcons_image_master");
    /*echo $img_id; 
		print_r($image_info);
		die;*/

    $this->data['page_title']      = $this->module_title . " Details";
    $this->data['module_title']    = $this->module_title . " Details";
    $this->data['module_url_path'] = $this->module_url_path;
    $this->data['image_info']      = $image_info;
    $this->data['show']            = 'details';
    $this->data['middle_content']  = $this->module_view_folder . "image_details";
    $this->load->view('admin/layout/admin_combo', $this->data);
  }

  public function delete($id)
  {
    $image_record = $this->master_model->getRecords('image_master', array('img_id' => $id));
    $img_array = explode('|', $image_record[0]['file_name']);
    foreach ($img_array as $key => $value)
    {
      @unlink($_SERVER['DOCUMENT_ROOT'] . '/nabcons/uploads/Image_Gallery/' . $id . '/' . $img_array[$key]);
    }
    @rmdir($_SERVER['DOCUMENT_ROOT'] . '/nabcons/uploads/Image_Gallery/' . $id);

    // echo "<pre>";
    // print_r($image_record);die;
    $delete_data = array(
      'flag' => 0
    );
    if ($this->master_model->updateRecord("nabcons_image_master", $delete_data, array('img_id' => $id)))
    {
      $this->session->set_flashdata('success_message', 'Image Deleted successfully.');
      redirect($this->module_url_path);
    }
  }
}
