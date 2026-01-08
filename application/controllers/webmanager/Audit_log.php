<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Audit_log extends CI_Controller{

	public function __construct()
	{
		parent::__construct();
	    $this->arr_view_data            = [];
        if($this->session->userdata('nabcons_id')=="") 
        { 
                redirect(base_url().'webmanager/login'); 
        }

	   
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/audit_log";
        $this->module_title       = "Audit Log";
        $this->module_url_slug    = "Audit Log";
        $this->module_view_folder = "audit_log/";    
        $this->load->library('upload');
	}

	public function index()
	{   
		//$this->db->order_by('id','desc');
        //$arr_data = $this->master_model->getRecords('logs_master');
        //$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
	}
 
   


    public function details($id)
    {   
        
        $this->db->where('id',$id);
        $arr_data = $this->master_model->getRecords('logs_master');
        $user_data = $this->master_model->getRecords('employee_master',array('id' => $arr_data[0]['logs_emp_id']));
   
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['user_data']       = $user_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."page_details";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
    }

    function getLists()
    {
        $data = $row = array();
        //print_r($_POST);exit;

        if(isset($_POST['order']))
        {
            $column_order = array(null, 'logs_title','ip_address','log_type','id');
            $this->db->order_by($column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }
        else
        {
            $this->db->order_by('id','desc');
        }
        
        if(!empty($_POST['search']['value']))
        {
            $this->db->where('logs_title="'.$_POST['search']['value'].'" or ip_address="'.$_POST['search']['value'].'" or log_type= "'.$_POST['search']['value'].'" ');
        }
        $arr_data = $this->master_model->getRecords('logs_master','','','',$_POST['start'],$_POST['length']);
        //echo $this->db->last_query();exit;
        
        $i = $_POST['start'];
        foreach($arr_data as $member){
                    $i++;
                    $data[] = array(
                        $i, 
                        $member['logs_title'], 
                        $member['ip_address'], 
                        $member['log_type'],
                        $member['log_created_on'], 
                        '<a href="'.$this->module_url_path.'/details/'.$member['id'].'"><button class="btn btn-success btn-sm">View</button></a>'
                    );
        }
        //print_r($data);exit;

        $recordtot = $this->master_model->getRecordCount('logs_master');
        if(!empty($_POST['search']['value']))
        {
            $this->db->where('logs_title="'.$_POST['search']['value'].'" or ip_address="'.$_POST['search']['value'].'" or log_type= "'.$_POST['search']['value'].'" ');
        }
        $recordfilter = $this->master_model->getRecordCount('logs_master');
        
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $recordtot,
            "recordsFiltered" =>$recordfilter ,
            "data" => $data,
        );
        
        // Output to JSON format
        echo json_encode($output);
    }
    
    
    
    
    
    function action()
	{
         ini_set('memory_limit', '256M');
		$this->load->library("PHPExcel");
		$object = new PHPExcel();

		$object->setActiveSheetIndex(0);

		$table_columns = array("Module Title","Logs Description", "Logs Previous Description", "Added By", "Ip Address,","Log Type", "Log Created On");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
        
        $startDate = date('Y-m-d',strtotime($this->input->post('start_date')));
        $endDate = date('Y-m-d',strtotime($this->input->post('end_date')));
        
        $this->db->where("log_created_on BETWEEN '$startDate' AND '$endDate'");
		$logs_data = $this->master_model->getRecords('nabcons_logs_master');
        
		$excel_row = 2;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['logs_emp_id']);
		    $employ_data = $this->master_model->getRecords('employee_master');
		    if(!empty($employ_data[0]['full_name']))
		    {
		        $emply_name = $employ_data[0]['full_name'];
		    }
		    else
		    {
		        $emply_name = 'NA';
		    }
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['logs_title']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['logs_description']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row['logs_previous_data']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $emply_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['ip_address']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['log_type']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['log_created_on']);
			
			$excel_row++;
		}

		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Logs Data.xls"');
		$object_writer->save('php://output');
	}
}