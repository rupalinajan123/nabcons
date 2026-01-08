<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_logs extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Load Dependencies
 	}

	// List all your items
	public function report()
	{	
		$member_details=array();
		$this->db->group_by('f_year');
		$this->db->order_by("f_year", "desc");
		$assesment_fy = $this->master_model->getRecords('crwc_signature_master','','f_year');
		$department_info = $this->master_model->getRecords("department_master",array('dept_status'=>'Active'));
		$grade_info = $this->master_model->getRecords("grade_master",array('grade_status'=>'Active'));
		
		if(isset($_POST['submit']))
		{
			$member_details =array();	
			$where=array();
			if($_POST['fyear'])
			{
			$f_year=$this->input->post('fyear');
			$where['f_year']=$f_year;
			}
 
			if($_POST['emp_grade'])
			{
			$grade=$this->input->post('emp_grade');
			$where['emp_grade']=$grade;
			}
			if($_POST['department']){
			$department=$this->input->post('department');
			$where['emp_department']=$department;
			}
			if($_POST['employee']){
			$employee=$this->input->post('employee');
			$where['emp_id']=$employee;
			}
			if($where || 1){
				  //$this->db->join('employee_master','employee_master.emp_department=department_master.dept_id','left');
				  
				  $this->db->join('employee_master e','e.emp_id = crwc_logs_master.for_emp_id','left'); 
				  $this->db->join('department_master d','e.emp_department=d.dept_id','left');
				 $this->db->join('employee_master','employee_master.emp_id = crwc_logs_master.logs_emp_id','left');
				$member_details =  $this->master_model->getRecords("crwc_logs_master",$where,'crwc_logs_master.*,employee_master.emp_id,employee_master.emp_grade,employee_master.emp_department,employee_master.emp_name,e.emp_name as for_emp,e.emp_grade as for_grade,e.emp_department as for_dept,d.dept_name as for_dept_name',array('log_id'=>'DESC')); 
				
			 	 
 			}
  			//  echo "<pre>";
 			//    echo $this->db->last_query();
 			//  print_r($member_details);
 			// die;
		}
		//$member_details =  $this->master_model->getRecords("crwc_logs_master");
 	 	
		$query = $this->db->query("SELECT *  FROM `crwc_employee_master` WHERE `is_deleted` != '1'");
		$Officer_info = $query->result_array();
 		$data=array('middle_content'=>'audit_log_report',
					'member_details'=>$member_details ,
					'assesment_fy'=>$assesment_fy,
					'grade_info'=>$grade_info,
					'member_details'=>$member_details ,
					'department_info'=>$department_info,
					'Officer_info'=>$Officer_info,
					'page_title'=>'Admin Report');
		// echo "<pre>";print_r($data);			
		$this->load->view('masters/admin_combo',$data);			
 	}
 	// Add a new item
	
	public function details($log_id = false)
	{	 
 		if($log_id)
		{
			$this->db->join('employee_master','employee_master.emp_id = crwc_logs_master.logs_emp_id');
			$log_details =  $this->master_model->getRecords("crwc_logs_master",
			
			array('crwc_logs_master.log_id'=>$log_id),'crwc_logs_master.*,employee_master.emp_id,employee_master.emp_grade,employee_master.emp_department,employee_master.emp_name');		
		}

		//this the the PDF filename that user will get to download
		$pdfFilePath = "audit_log_report_".$log_id.".pdf";
		
		//load mPDF library
		$this->load->library('m_pdf');

		$this->m_pdf->pdf->autoScriptToLang = true;
		$this->m_pdf->pdf->baseScript = 1;
		$this->m_pdf->pdf->autoVietnamese = true;
		$this->m_pdf->pdf->autoArabic = true;
		$this->m_pdf->pdf->autoLangToFont = true; //SET THE LANGUAGE TO HINDI

		$stylesheet = file_get_contents(FCPATH . 'css/bootstrap/css/bootstrap.min.css');
		$this->m_pdf->pdf->setFooter('{PAGENO}');
		$this->m_pdf->pdf->WriteHTML($stylesheet,1);

		$stylesheet = file_get_contents(FCPATH . 'css/style.css');
		$this->m_pdf->pdf->WriteHTML($stylesheet,1);
		
		//generate the PDF from the given html
		$data=array(//'middle_content'=>'audit_log_details',
					'log_details'=>$log_details ,
					'page_title'=>'Audit Log Details');
		$html = $this->load->view('masters/audit_log_details',$data, true);
		$this->m_pdf->pdf->WriteHTML($html, 2);
		
		//download it.
		$this->m_pdf->pdf->Output(); 	
	}
}

/* End of file Audit_logs.php */
/* Location: ./application/controllers/masters/Audit_logs.php */
