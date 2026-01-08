<?php 
//   Controller for: nlms page
// Author: Satish Aurange
// last updated : 29-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Nes extends CI_Controller {

	function __construct() {

        parent::__construct();
        if($this->session->userdata('nabcons_id')=="") 
        { 
            redirect(base_url().'webmanager/login'); 
        }
		
		// Check User Permission
		hasModuleAccess(17);//set same module id as in module_master table

		$this->load->library('pdf');
         
        $this->arr_view_data      = array();
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/nes";
        $this->module_title       = "NES";
        $this->module_url_slug    = "nes";
        $this->module_view_folder = "nes/";    

    }

    /* Lead section started here added by padmshri */
    public function index()
	{
			 
	}
	
	public function consultant_agency()
	{
    	    if($this->session->userdata('nabcons_user_role')=='User')
    	    {
    	    	$this->db->where('vertical_head ="'.$this->session->userdata('nabcons_emp_id').'" 
		        or (vertical_maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
		        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
		        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
		        or vertical_maker="'.$this->session->userdata('nabcons_emp_id').'") ');
		        $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
		        //echo '>>'.$this->db->last_query();exit;
		        $assign_idepartments = '0';
				if(!empty($corpo_dept_data)){
					$assign_idepartments = array_column($corpo_dept_data, 'title'); 
					$assign_idepartments  = implode('","',$assign_idepartments);

				}

    	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
    	        //if($aUser[0]['designation']=='VP')
    	        //{
    	            $login_sector = $aUser[0]['department'];
    	            $this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'" and title in ("'.$assign_idepartments.'"))');
    	        //}
    	        //else
    	        //{
    	         //   $this->db->where('nabcons_nes_basic_details.id=0 ');
    	        //}
    	    }
    	    
    	    //search start
    	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->post('start_date')));
            $endDate = date('Y-m-d 23:59:59',strtotime($this->input->post('end_date')));
    		if($this->input->post('start_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
    		}
    		if($this->input->post('end_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
    		}
    		$this->db->where('nes_basic_details.final_submit =1');
	        //search end
	    	
			$where = array('nes_register.empanelment_type'=>1);
			$fields = 'nes_basic_details.*';
			$order_by = array('nes_basic_details.id'=>'desc');
			$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
			$record =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
			$this->arr_view_data['page_title']      = $this->module_title." Consultant Agency List";
			$this->arr_view_data['module_title']    = "Consultant Agency List";
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['record']       = $record;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."consultant_agency_list";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}
	
	
	
	
	
	function consultant_agency_export()
	{
        ini_set('memory_limit', '256M');
		$this->load->library("PHPExcel");
		$object = new PHPExcel();

		$object->setActiveSheetIndex(0);
		

		$table_columns = array("General_Id","Name of the Agency", "Core sector of business","Other sectors of business","Services","Nature of organization","Date of Establishment / Incorporation","Whether Single State or Multiple State Organization?","States","Number of Years of Establishment","Name of head of the organization","Designation of head of the organization","Registered office address","State","Pincode","Correspondence office address","Correspondence State","Correspondence Pincode","Email","Primary Contact Name","Primary Contact Email","Primary Contact Mobile","Secondary Contact Name","Secondary Contact Email","Secondary Contact Mobile","PAN card number","PAN Doc","GST number","GST Doc","MSME number","MSME Doc","DIPA number","DIPA Doc","Bank account number","Bank Doc","IFSC code","Are you empaneled with Government Agency?","Empanelled Description","Vertical Status","Added Date","Updated Date");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
        if($this->session->userdata('nabcons_user_role')=='User')
	    {
	    	$this->db->where('vertical_head ="'.$this->session->userdata('nabcons_emp_id').'" 
	        or (vertical_maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
	        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
	        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
	        or vertical_maker="'.$this->session->userdata('nabcons_emp_id').'") ');
	        $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
	        //echo '>>'.$this->db->last_query();exit;
	        $assign_idepartments = '0';
			if(!empty($corpo_dept_data)){
				$assign_idepartments = array_column($corpo_dept_data, 'title'); 
				$assign_idepartments  = implode('","',$assign_idepartments);

			}

	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
	        //if($aUser[0]['designation']=='VP')
	        //{
	            $login_sector = $aUser[0]['department'];
	            $this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'" and title in ("'.$assign_idepartments.'"))');
	        //}
	        //else
	        //{
	         //   $this->db->where('nabcons_nes_basic_details.id=0 ');
	        //}
	    }
	    
	    //search start
	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->get('start_date')));
        $endDate = date('Y-m-d 23:59:59',strtotime($this->input->get('end_date')));
		if($this->input->get('start_date')!='')
		{
			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
		}
		if($this->input->get('end_date')!='')
		{
			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
		}
		$this->db->where('nes_basic_details.final_submit =1');
        //search end

		$where = array('nes_register.empanelment_type'=>1);
		$fields = 'nes_basic_details.*';
		$order_by = array('nes_basic_details.id'=>'desc');
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$consultant_agency_data =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
        
		$excel_row = 2;
        
		foreach($consultant_agency_data as $row)
		{
		    //print_r($row); exit();
		    
		    $this->db->where('id in ('.$row['coresector'].')');
    		$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
    		
    		$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$row['sector'].")", "nes_sector_master.title" ); 				 
			$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $sector_master[0]['title']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $record['sectors']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['service']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['nature_of_organization']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, date('d-m-Y',strtotime($row['incorporation_date'])));
			$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row['state_single_multiple']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row['state_single_multiple_stored']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row['years_establishment']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $row['head_name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $row['head_designation']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $row['address']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $row['state']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $row['pincode']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $row['corraddress']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $row['corr_state']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $row['corr_pincode']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $row['email']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, $row['pricontactname']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(20, $excel_row, $row['pricontactemail']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(21, $excel_row, $row['phone']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(22, $excel_row, $row['seccontactname']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(23, $excel_row, $row['seccontactemail']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(24, $excel_row, $row['seccontact']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(25, $excel_row, $row['pan_card_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(26, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$row['pan_card_doc']);
			
			$object->getActiveSheet()->setCellValueByColumnAndRow(27, $excel_row, $row['gst_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(28, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$row['gst_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(29, $excel_row, $row['msme_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(30, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$row['msme_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(31, $excel_row, $row['dipa_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(32, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$row['dipa_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(33, $excel_row, $row['bank_account_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(34, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$row['bank_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(35, $excel_row, $row['ifsc_code']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(36, $excel_row, $row['empanelled']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(37, $excel_row, $row['empanelled_desc']);

			$object->getActiveSheet()->setCellValueByColumnAndRow(38, $excel_row, $row['vertical_status']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(39, $excel_row, $row['added_date']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(40, $excel_row, $row['updated_date']);
			
			
			
			$excel_row++;
		}

		$object->getActiveSheet()->setTitle('General');
		$k=0;

		$excel_row = 2;
		$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['hsn_sac'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['hsn_sac'])>0)
			        $object->getActiveSheet()->setTitle('HSN SAC Details');
	        	}

	        	

			}
			
	        
	        
	        
			foreach ($record['hsn_sac'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		
		

    	//===================experiance
        $excel_row = 2;
        $j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['experience_arr'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Designation","From Date","To Date","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['experience_arr'])>0)
			        $object->getActiveSheet()->setTitle('Experience Details');
	        	}
	        	

			}
	        
	        
			
	        
			foreach ($record['experience_arr'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['designation']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['from_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['to_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$value['doc']);
				
				$excel_row++;
			}
        
		}
		


    

    	//=========language
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$row['nes_login_id']));

			if(count($record['language'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Language","Read","Write","Speak");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['language'])>0)
			        $object->getActiveSheet()->setTitle('Language');
	        	}

	        	
			}
	        
	        
			foreach ($record['language'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['language']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['read']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['write']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['speak']);
				
				$excel_row++;
			}
        
		}
		

    	//computer proficiency

    	//=========computer_proficiency
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['computer_proficiency'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['computer_proficiency'])>0)
			        $object->getActiveSheet()->setTitle('Computer Proficiency');

	        	}
			}
	        
	        
			foreach ($record['computer_proficiency'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		

    	//=========Awards
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['awards'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['awards'])>0)
			        $object->getActiveSheet()->setTitle('Awards');
	        	}
			}
	        
	        
			foreach ($record['awards'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		


    	//=========assignments
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['assignments'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Year","Assignment","Duration","Location","Client","Position","Activity","Weightage","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['assignments'])>0)
			        $object->getActiveSheet()->setTitle('Assignments');
	        	}
			}
	        
	        
			foreach ($record['assignments'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['assignment']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['location']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['client']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['position']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value['activity']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value['weigtage']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$value['work_order_doc']);

				
				$excel_row++;
			}
        
		}
		


    	//=========qualification
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['qualification'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Name","Age","Degree","Institute","Sector","Year","Degree Document","Experience Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['qualification'])>0)
			        $object->getActiveSheet()->setTitle('Qualification');
	        	}
			}
	        
	        
			foreach ($record['qualification'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['name']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['age']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['degree']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['sector']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['year']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$value['degree_doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, base_url().'assets/uploads/nes/consultant_agency/'.$value['exp_doc']);
				
				$excel_row++;
			}
        
		}
		

     //financial_details
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['financial_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Financial Year","Turn Over","Net Worth","Profit");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['financial_details'])>0)
			        $object->getActiveSheet()->setTitle('Financial Details');
	        	}
			}
	        
	        
			foreach ($record['financial_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['financial_year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['turn_over']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['net_worth']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['profit']);
				
				$excel_row++;
			}
        
		}
		

    //educational_details
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$row['nes_login_id']));

			if(count($record['educational_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Course Details","Passing Year","University/Institute","Duration","Percentage/Grade");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['educational_details'])>0)
			        $object->getActiveSheet()->setTitle('Educational Details');
	        	}
			}
	        
	        
			foreach ($record['educational_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['coursedetails']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['passingyear']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['university_or_institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['percentage_or_grade']);
				
				$excel_row++;
			}
        
		}
		

    //manpower_details
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_agency_data as $row)
		{
			$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['manpower_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Total Manpower","No of Specialist Manpower","Presence");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['manpower_details'])>0)
			        $object->getActiveSheet()->setTitle('Manpower Details');

	        	}
			}
	        
	        
			foreach ($record['manpower_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['total_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['specialist_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['presence']);
				
				$excel_row++;
			}
        
		}
		

    // right-to-left worksheet
        $object->getActiveSheet()->setRightToLeft(false);
        $object->setActiveSheetIndex(0);



		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Consultant Agency List.xls"');
		$object_writer->save('php://output');
	}
	
	
	
	
	public function consultant_individual()
	{
	        if($this->session->userdata('nabcons_user_role')=='User')
    	    {
    	    	$this->db->where('vertical_head ="'.$this->session->userdata('nabcons_emp_id').'" 
		        or (vertical_maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
		        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
		        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
		        or vertical_maker="'.$this->session->userdata('nabcons_emp_id').'") ');
		        $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
		        //echo '>>'.$this->db->last_query();exit;
		        $assign_idepartments = '0';
				if(!empty($corpo_dept_data)){
					$assign_idepartments = array_column($corpo_dept_data, 'title'); 
					$assign_idepartments  = implode('","',$assign_idepartments);

				}

    	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
    	        //if($aUser[0]['designation']=='VP')
    	        //{
    	            $login_sector = $aUser[0]['department'];
    	            $this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'" and title in ("'.$assign_idepartments.'"))');
    	        //}
    	        //else
    	        //{
    	        //    $this->db->where('nabcons_nes_basic_details.id=0 ');
    	        //}
    	    }
    	    
    	    //search start
    	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->post('start_date')));
            $endDate = date('Y-m-d 23:59:59',strtotime($this->input->post('end_date')));
    		if($this->input->post('start_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
    		}
    		if($this->input->post('end_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
    		}
    		$this->db->where('nes_basic_details.final_submit =1');
	        //search end
	    
	    
			$where = array('nes_register.empanelment_type'=>2);
			$fields = 'nes_basic_details.*';
			$order_by = array('nes_basic_details.id'=>'desc');
			$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
			$record =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
			
			//echo $this->db->last_query(); print_r($record); exit;
			$this->arr_view_data['page_title']      = $this->module_title." Consultant Individual List";
			$this->arr_view_data['module_title']    = "Consultant Individual List";
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['record']       = $record;
			
			
			$this->arr_view_data['middle_content']  = $this->module_view_folder."consultant_individual_list";
		 
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}
	
	
	
	function consultant_individual_export()
	{
        ini_set('memory_limit', '256M');
		$this->load->library("PHPExcel");
		$object = new PHPExcel();

		$object->setActiveSheetIndex(0);

		$table_columns = array("General_Id","Name of the individual", "Date of birth","Gender","Category","Email Id","Contact details","State","Pincode","Address","PAN card number","PAN card Doc","Aadhar card number","Aadhar card Doc","GST number","GST Doc","MSME number","MSME Doc","DIPA number","DIPA Doc","Bank account number","Bank account Doc","IFSC code","Core Sector for Empanelment","Other Sectors for Empanelment","Area of expertise","Total Number of Experience in Years","Do you have membership in any Institution?","Enter membership detail","Do you have past experience in research ?","Enter experience in research detail","Do you have past experience in consultancy ?","Enter experience in consultancy detail","CV","Reference","Vertical Status","Added Date","Updated Date");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
        if($this->session->userdata('nabcons_user_role')=='User')
	    {
	    	$this->db->where('vertical_head ="'.$this->session->userdata('nabcons_emp_id').'" 
	        or (vertical_maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
	        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
	        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
	        or vertical_maker="'.$this->session->userdata('nabcons_emp_id').'") ');
	        $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
	        //echo '>>'.$this->db->last_query();exit;
	        $assign_idepartments = '0';
			if(!empty($corpo_dept_data)){
				$assign_idepartments = array_column($corpo_dept_data, 'title'); 
				$assign_idepartments  = implode('","',$assign_idepartments);

			}

	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
	        //if($aUser[0]['designation']=='VP')
	        //{
	            $login_sector = $aUser[0]['department'];
	            $this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'" and title in ("'.$assign_idepartments.'"))');
	        //}
	        //else
	        //{
	        //    $this->db->where('nabcons_nes_basic_details.id=0 ');
	        //}
	    }
	    
	    //search start
	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->get('start_date')));
        $endDate = date('Y-m-d 23:59:59',strtotime($this->input->get('end_date')));
		if($this->input->get('start_date')!='')
		{
			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
		}
		if($this->input->get('end_date')!='')
		{
			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
		}
		$this->db->where('nes_basic_details.final_submit =1');
        //search end

		$where = array('nes_register.empanelment_type'=>2);
		$fields = 'nes_basic_details.*';
		$order_by = array('nes_basic_details.id'=>'desc');
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$consultant_individual_data =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
        
		$excel_row = 2;

		// echo "<pre>";
  //       print_r($consultant_individual_data);die;
        
		foreach($consultant_individual_data as $row)
		{
		    if($row['coresector']!=NULL && is_numeric($row['coresector']))
		    {
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$row['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		    } 
		    
			if($row['sector']!=NULL)
			{
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$row['sector'].")", "nes_sector_master.title" ); 				 
				$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		    }
		    
		    
    		$records = array(); 
    		$fields = "nes_basic_details.*,nes_area_expertise_master.title as area_of_expertise";
    		$this->db->join("nes_area_expertise_master", 'nes_area_expertise_master.id = nes_basic_details.area_of_expertise','left'); 	 
    		$records =  $this->master_model->getRecord("nes_basic_details",array("nes_basic_details.id"=>$row['id']),$fields);
			
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, date('d-m-Y',strtotime($row['dob'])));
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['gender']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['category']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['email']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['phone']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row['state']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row['pincode']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row['address']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $row['pan_card_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$row['pan_card_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $row['aadhar_card_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$row['aadhar_card_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $row['gst_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$row['gst_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $row['msme_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$row['msme_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $row['dipa_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$row['dipa_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(20, $excel_row, $row['bank_account_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(21, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$row['bank_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(22, $excel_row, $row['ifsc_code']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(23, $excel_row, $record['coresectors']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(24, $excel_row, $record['sectors']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(25, $excel_row, $records['area_of_expertise']);


			$object->getActiveSheet()->setCellValueByColumnAndRow(26, $excel_row, $row['experience']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(27, $excel_row, $row['have_membership']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(28, $excel_row, $row['membership_details']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(29, $excel_row, $row['have_pastexp_in_research']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(30, $excel_row, $row['pastexp_in_research_details']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(31, $excel_row, $row['have_pastexp_in_consultancy']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(32, $excel_row, $row['pastexp_in_consultancy_details']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(33, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$row['cv']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(34, $excel_row, $row['reference']);



			$object->getActiveSheet()->setCellValueByColumnAndRow(35, $excel_row, $row['vertical_status']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(36, $excel_row, $row['added_date']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(37, $excel_row, $row['updated_date']);
			
			$excel_row++;
		}

		$object->getActiveSheet()->setTitle('General');
		$k=0;

		$excel_row = 2;
		$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['hsn_sac'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['hsn_sac'])>0)
			        $object->getActiveSheet()->setTitle('HSN SAC Details');
	        	}

	        	

			}
			
	        
	        
	        
			foreach ($record['hsn_sac'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		
		

    	//===================experiance
        $excel_row = 2;
        $j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['experience_arr'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Designation","From Date","To Date","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['experience_arr'])>0)
			        $object->getActiveSheet()->setTitle('Experience Details');
	        	}
	        	

			}
	        
	        
			
	        
			foreach ($record['experience_arr'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['designation']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['from_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['to_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$value['doc']);
				
				$excel_row++;
			}
        
		}
		


    

    	//=========language
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$row['nes_login_id']));

			if(count($record['language'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Language","Read","Write","Speak");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['language'])>0)
			        $object->getActiveSheet()->setTitle('Language');
	        	}

	        	
			}
	        
	        
			foreach ($record['language'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['language']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['read']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['write']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['speak']);
				
				$excel_row++;
			}
        
		}
		

    	//computer proficiency

    	//=========computer_proficiency
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['computer_proficiency'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}
					// Rename 2nd sheet
					if(count($record['computer_proficiency'])>0)
			        $object->getActiveSheet()->setTitle('Computer Proficiency');

	        	}
			}
	        
	        
			foreach ($record['computer_proficiency'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		

    	//=========Awards
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['awards'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['awards'])>0)
			        $object->getActiveSheet()->setTitle('Awards');
	        	}
			}
	        
	        
			foreach ($record['awards'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		


    	//=========assignments
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['assignments'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Year","Assignment","Duration","Location","Client","Position","Activity","Weightage","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['assignments'])>0)
			        $object->getActiveSheet()->setTitle('Assignments');
	        	}
			}
	        
	        
			foreach ($record['assignments'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['assignment']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['location']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['client']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['position']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value['activity']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value['weigtage']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$value['work_order_doc']);

				
				$excel_row++;
			}
        
		}
		


    	//=========qualification
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['qualification'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Name","Age","Degree","Institute","Sector","Year","Degree Document","Experience Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['qualification'])>0)
			        $object->getActiveSheet()->setTitle('Qualification');
	        	}
			}
	        
	        
			foreach ($record['qualification'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['name']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['age']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['degree']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['sector']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['year']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$value['degree_doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, base_url().'assets/uploads/nes/consultant_individual/'.$value['exp_doc']);
				
				$excel_row++;
			}
        
		}
		

     //financial_details
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['financial_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Financial Year","Turn Over","Net Worth","Profit");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['financial_details'])>0)
			        $object->getActiveSheet()->setTitle('Financial Details');
	        	}
			}
	        
	        
			foreach ($record['financial_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['financial_year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['turn_over']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['net_worth']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['profit']);
				
				$excel_row++;
			}
        
		}
		

    //educational_details
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$row['nes_login_id']));

			if(count($record['educational_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Course Details","Passing Year","University/Institute","Duration","Percentage/Grade");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['educational_details'])>0)
			        $object->getActiveSheet()->setTitle('Educational Details');
	        	}
			}
	        
	        
			foreach ($record['educational_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['coursedetails']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['passingyear']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['university_or_institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['percentage_or_grade']);
				
				$excel_row++;
			}
        
		}
		

    //manpower_details
    	$excel_row = 2;
    	$j=0;
		foreach($consultant_individual_data as $row)
		{
			$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['manpower_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Total Manpower","No of Specialist Manpower","Presence");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['manpower_details'])>0)
			        $object->getActiveSheet()->setTitle('Manpower Details');
	        	}
			}
	        
	        
			foreach ($record['manpower_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['total_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['specialist_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['presence']);
				
				$excel_row++;
			}
        
		}
		

    // right-to-left worksheet
        $object->getActiveSheet()->setRightToLeft(false);
        $object->setActiveSheetIndex(0);

		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Consultant Individual List.xls"');
		$object_writer->save('php://output');
	}
	
	
	
	public function vendor_agency()
	{
	        if($this->session->userdata('nabcons_user_role')=='User')
    	    {
    	    	//====vendor emapanelmet team
				$this->db->where('role = "Vendor Empanelment Team" and (head ="'.$this->session->userdata('nabcons_emp_id').'" 
		        or (maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
		        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
		        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
		        or maker="'.$this->session->userdata('nabcons_emp_id').'")) ');
		        $corpo_module_data  = $this->master_model->getRecords('nabcons_module_setting');
		        //echo '>>'.$this->db->last_query();exit;

    	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
    	        if(count($corpo_module_data)>0) //if($aUser[0]['designation']=='VP')
    	        {
    	            $login_sector = $aUser[0]['department'];
    	            //$this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'")');
    	        }
    	        else
    	        {
    	            $this->db->where('nabcons_nes_basic_details.id=0 ');
    	        }
    	    }
    	    
    	    //search start
    	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->post('start_date')));
            $endDate = date('Y-m-d 23:59:59',strtotime($this->input->post('end_date')));
    		if($this->input->post('start_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
    		}
    		if($this->input->post('end_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
    		}
    		$this->db->where('nes_basic_details.final_submit =1');
	        //search end
	    
	    
			$where = array('nes_register.empanelment_type'=>3);
			$fields = 'nes_basic_details.*';
			$order_by = array('nes_basic_details.id'=>'desc');
			$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
			$record =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
			$this->arr_view_data['page_title']      = $this->module_title." Vendor Agency List";
			$this->arr_view_data['module_title']    = "Vendor Agency List";
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['record']       = $record;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."vendor_agency_list";
		 
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}
	
	
	function vendor_agency_export()
	{
        ini_set('memory_limit', '256M');
		$this->load->library("PHPExcel");
		$object = new PHPExcel();

		$object->setActiveSheetIndex(0);

		$table_columns = array("General_Id","Name of the Agency", "Nature of organization","Email id","Mobile Number","Primary Contact Name","Primary Contact Email","Primary Contact Designation","Primary Contact No","Secondary Contact Name","Secondary Contact Email","Secondary Contact Designation","Secondary Contact No","Register Address","State","Pincode","Correspondence address","Correspondence State","Correspondence Pincode","PAN card number","PAN card Doc","GST number","GST Doc","MSME number","MSME Doc","DIPA number","DIPA Doc","Bank account number","Bank account Doc","IFSC code","Core Sector for Epanelment","Sector of Services","Are you empaneled with Government Agency?","Empanelled Description","Vertical Status","Added Date","Updated Date");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
        if($this->session->userdata('nabcons_user_role')=='User')
	    {
	    	//====vendor emapanelmet team
			$this->db->where('role = "Vendor Empanelment Team" and (head ="'.$this->session->userdata('nabcons_emp_id').'" 
	        or (maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
	        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
	        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
	        or maker="'.$this->session->userdata('nabcons_emp_id').'")) ');
	        $corpo_module_data  = $this->master_model->getRecords('nabcons_module_setting');
	        //echo '>>'.$this->db->last_query();exit;

	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
	        if(count($corpo_module_data)>0) //if($aUser[0]['designation']=='VP')
	        {
	            $login_sector = $aUser[0]['department'];
	            //$this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'")');
	        }
	        else
	        {
	            $this->db->where('nabcons_nes_basic_details.id=0 ');
	        }
	    }
	    
	    //search start
	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->get('start_date')));
        $endDate = date('Y-m-d 23:59:59',strtotime($this->input->get('end_date')));
		if($this->input->get('start_date')!='')
		{
			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
		}
		if($this->input->get('end_date')!='')
		{
			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
		}
		$this->db->where('nes_basic_details.final_submit =1');
        //search end

		$where = array('nes_register.empanelment_type'=>3);
		$fields = 'nes_basic_details.*';
		$order_by = array('nes_basic_details.id'=>'desc');
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$vendor_agency_data =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
        
		$excel_row = 2;
        
		foreach($vendor_agency_data as $row)
		{
		    if($row['coresector']!=NULL)
		    {
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$row['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		    } 
		
    
            $sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$row['sector'].")", "nes_sector_master.title" ); 				 
			$records['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		
			
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row['nature_of_organization']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['email']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['phone']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['pricontactname']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['pricontactemail']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row['pridesination']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row['pricontactno']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row['seccontactname']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $row['seccontactemail']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $row['secdesignation']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $row['seccontact']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $row['address']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $row['state']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $row['pincode']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $row['corraddress']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $row['corr_state']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $row['corr_pincode']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, $row['pan_card_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(20, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$row['pan_card_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(21, $excel_row, $row['gst_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(22, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$row['gst_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(23, $excel_row, $row['msme_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(24, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$row['msme_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(25, $excel_row, $row['dipa_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(26, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$row['dipa_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(27, $excel_row, $row['bank_account_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(28, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$row['bank_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(29, $excel_row, $row['ifsc_code']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(30, $excel_row, $record['coresectors']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(31, $excel_row, $records['sectors']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(32, $excel_row, $row['empanelled']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(33, $excel_row, $row['empanelled_desc']);

			$object->getActiveSheet()->setCellValueByColumnAndRow(34, $excel_row, $row['vertical_status']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(35, $excel_row, $row['added_date']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(36, $excel_row, $row['updated_date']);
			
			$excel_row++;
		}

		$object->getActiveSheet()->setTitle('General');
		$k=0;

		$excel_row = 2;
		$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['hsn_sac'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['hsn_sac'])>0)
			        $object->getActiveSheet()->setTitle('HSN SAC Details');
	        	}

	        	

			}
			
	        
	        
	        
			foreach ($record['hsn_sac'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		
		

    	//===================experiance
        $excel_row = 2;
        $j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['experience_arr'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Designation","From Date","To Date","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['experience_arr'])>0)
			        $object->getActiveSheet()->setTitle('Experience Details');
	        	}
	        	

			}
	        
	        
			
	        
			foreach ($record['experience_arr'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['designation']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['from_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['to_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$value['doc']);
				
				$excel_row++;
			}
        
		}
		


    

    	//=========language
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$row['nes_login_id']));

			if(count($record['language'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Language","Read","Write","Speak");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['language'])>0)
			        $object->getActiveSheet()->setTitle('Language');
	        	}

	        	
			}
	        
	        
			foreach ($record['language'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['language']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['read']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['write']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['speak']);
				
				$excel_row++;
			}
        
		}
		

    	//computer proficiency

    	//=========computer_proficiency
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['computer_proficiency'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}
					// Rename 2nd sheet
					if(count($record['computer_proficiency'])>0)
			        $object->getActiveSheet()->setTitle('Computer Proficiency');

	        	}
			}
	        
	        
			foreach ($record['computer_proficiency'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		

    	//=========Awards
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['awards'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['awards'])>0)
			        $object->getActiveSheet()->setTitle('Awards');
	        	}
			}
	        
	        
			foreach ($record['awards'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		


    	//=========assignments
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['assignments'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Year","Assignment","Duration","Location","Client","Position","Activity","Weightage","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['assignments'])>0)
			        $object->getActiveSheet()->setTitle('Assignments');
	        	}
			}
	        
	        
			foreach ($record['assignments'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['assignment']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['location']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['client']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['position']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value['activity']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value['weigtage']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$value['work_order_doc']);

				
				$excel_row++;
			}
        
		}
		


    	//=========qualification
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['qualification'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Name","Age","Degree","Institute","Sector","Year","Degree Document","Experience Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['qualification'])>0)
			        $object->getActiveSheet()->setTitle('Qualification');
	        	}
			}
	        
	        
			foreach ($record['qualification'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['name']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['age']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['degree']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['sector']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['year']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$value['degree_doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, base_url().'assets/uploads/nes/vendor_agency/'.$value['exp_doc']);
				
				$excel_row++;
			}
        
		}
		

     //financial_details
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['financial_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Financial Year","Turn Over","Net Worth","Profit");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['financial_details'])>0)
			        $object->getActiveSheet()->setTitle('Financial Details');
	        	}
			}
	        
	        
			foreach ($record['financial_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['financial_year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['turn_over']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['net_worth']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['profit']);
				
				$excel_row++;
			}
        
		}
		

    //educational_details
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$row['nes_login_id']));

			if(count($record['educational_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Course Details","Passing Year","University/Institute","Duration","Percentage/Grade");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['educational_details'])>0)
			        $object->getActiveSheet()->setTitle('Educational Details');
	        	}
			}
	        
	        
			foreach ($record['educational_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['coursedetails']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['passingyear']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['university_or_institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['percentage_or_grade']);
				
				$excel_row++;
			}
        
		}
		

    //manpower_details
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_agency_data as $row)
		{
			$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['manpower_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Total Manpower","No of Specialist Manpower","Presence");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['manpower_details'])>0)
			        $object->getActiveSheet()->setTitle('Manpower Details');
	        	}
			}
	        
	        
			foreach ($record['manpower_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['total_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['specialist_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['presence']);
				
				$excel_row++;
			}
        
		}
		

    // right-to-left worksheet
        $object->getActiveSheet()->setRightToLeft(false);
        $object->setActiveSheetIndex(0);

		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Vendor Agency List.xls"');
		$object_writer->save('php://output');
	}
	
	
	
	public function vendor_individual()
	{
	        if($this->session->userdata('nabcons_user_role')=='User')
    	    {
    	    	//====vendor emapanelmet team
				$this->db->where('role = "Vendor Empanelment Team" and (head ="'.$this->session->userdata('nabcons_emp_id').'" 
		        or (maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
		        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
		        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
		        or maker="'.$this->session->userdata('nabcons_emp_id').'")) ');
		        $corpo_module_data  = $this->master_model->getRecords('nabcons_module_setting');
		        //echo '>>'.$this->db->last_query();exit;

    	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
    	        if(count($corpo_module_data)>0)  //if($aUser[0]['designation']=='VP')
    	        {
    	            $login_sector = $aUser[0]['department'];
    	            //$this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'")');
    	        }
    	        else
    	        {
    	            $this->db->where('nabcons_nes_basic_details.id=0 ');
    	        }
    	    }
    	    
    	    //search start
    	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->post('start_date')));
            $endDate = date('Y-m-d 23:59:59',strtotime($this->input->post('end_date')));
    		if($this->input->post('start_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
    		}
    		if($this->input->post('end_date')!='')
    		{
    			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
    		}
    		$this->db->where('nes_basic_details.final_submit =1');
	        //search end
	    
			$where = array('nes_register.empanelment_type'=>4);
			$fields = 'nes_basic_details.*';
			$order_by = array('nes_basic_details.id'=>'desc');
			$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
			$record =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
			$this->arr_view_data['page_title']      = $this->module_title." Vendor Individual List";
			//$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_title']    = "Vendor Individual List";
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['record']       = $record;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."vendor_individual_list";
		 
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}
	
	
	
	function vendor_individual_export()
	{
        ini_set('memory_limit', '256M');
		$this->load->library("PHPExcel");
		$object = new PHPExcel();

		$object->setActiveSheetIndex(0);

		$table_columns = array("General_Id","Name of the Individual", "Name of Organization/Agency","Email id","Mobile Number","Register Address","State","Pincode","Correspondence address","Correspondence State","Correspondence Pincode","PAN card number","PAN card Doc","Aadhar card number","Aadhar card Doc","GST number","GST Doc","MSME number","MSME Doc","DIPA number","DIPA Doc","Bank account number","Bank Doc","IFSC code","Core Sector for Epanelment","Sector of Services","Are you empaneled with Government Agency?","Empanelled Description","Vertical Status","Added Date","Updated Date");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
        if($this->session->userdata('nabcons_user_role')=='User')
	    {
	    	//====vendor emapanelmet team
			$this->db->where('role = "Vendor Empanelment Team" and (head ="'.$this->session->userdata('nabcons_emp_id').'" 
	        or (maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
	        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
	        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
	        or maker="'.$this->session->userdata('nabcons_emp_id').'")) ');
	        $corpo_module_data  = $this->master_model->getRecords('nabcons_module_setting');
	        //echo '>>'.$this->db->last_query();exit;

	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
	        if(count($corpo_module_data)>0)  //if($aUser[0]['designation']=='VP')
	        {
	            $login_sector = $aUser[0]['department'];
	            //$this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'")');
	        }
	        else
	        {
	            $this->db->where('nabcons_nes_basic_details.id=0 ');
	        }
	    }
	    
	    //search start
	    $startDate = date('Y-m-d 00:00:00',strtotime($this->input->get('start_date')));
        $endDate = date('Y-m-d 23:59:59',strtotime($this->input->get('end_date')));
		if($this->input->get('start_date')!='')
		{
			$this->db->where('nes_basic_details.added_date >= "'.$startDate.'"');
		}
		if($this->input->get('end_date')!='')
		{
			$this->db->where('nes_basic_details.added_date <= "'.$endDate.'"');
		}
		$this->db->where('nes_basic_details.final_submit =1');
        //search end

		$where = array('nes_register.empanelment_type'=>4);
		$fields = 'nes_basic_details.*';
		$order_by = array('nes_basic_details.id'=>'desc');
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$vendor_individual_data =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
        
		$excel_row = 2;
        
		foreach($vendor_individual_data as $row)
		{
		    if($row['coresector']!=NULL)
		    {
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$row['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		   } 
	
		$this->db->where('id in ('.$row['sector'].')');
		$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
		$records['sectors'] =  ($sectors)?implode(",",array_column($sector_master,'title')):"";
        	
        	
        	$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row['org_name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['email']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['phone']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['address']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['state']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row['pincode']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row['corraddress']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row['corr_state']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $row['corr_pincode']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $row['pan_card_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$row['pan_card_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $row['aadhar_card_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$row['aadhar_card_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $row['gst_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$row['gst_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $row['msme_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$row['msme_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, $row['dipa_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(20, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$row['dipa_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(21, $excel_row, $row['bank_account_no']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(22, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$row['bank_doc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(23, $excel_row, $row['ifsc_code']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(24, $excel_row, $record['coresectors']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(25, $excel_row, $records['sectors']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(26, $excel_row, $row['empanelled']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(27, $excel_row, $row['empanelled_desc']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(28, $excel_row, $row['vertical_status']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(29, $excel_row, $row['added_date']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(30, $excel_row, $row['updated_date']);
			
			$excel_row++;
		}

		$object->getActiveSheet()->setTitle('General');
		$k=0;

		$excel_row = 2;
		$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['hsn_sac'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}
					// Rename 2nd sheet
					if(count($record['hsn_sac'])>0)
        			$object->getActiveSheet()->setTitle('HSN SAC Details');
	        	}

	        	

			}
			
	        
	        
	        
			foreach ($record['hsn_sac'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		
		
		

    	//===================experiance
        $excel_row = 2;
        $j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['experience_arr'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Designation","From Date","To Date","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['experience_arr'])>0)
			        $object->getActiveSheet()->setTitle('Experience Details');
	        	}
	        	

			}
	        
	        
			
	        
			foreach ($record['experience_arr'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['designation']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['from_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['to_date']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$value['doc']);
				
				$excel_row++;
			}
        
		}
		


    

    	//=========language
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$row['nes_login_id']));

			if(count($record['language'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Language","Read","Write","Speak");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['language'])>0)
			        $object->getActiveSheet()->setTitle('Language');
	        	}

	        	
			}
	        
	        
			foreach ($record['language'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['language']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['read']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['write']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['speak']);
				
				$excel_row++;
			}
        
		}
		

    	//computer proficiency

    	//=========computer_proficiency
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['computer_proficiency'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}
					// Rename 2nd sheet
					if(count($record['computer_proficiency'])>0)
			        $object->getActiveSheet()->setTitle('Computer Proficiency');

	        	}
			}
	        
	        
			foreach ($record['computer_proficiency'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		

    	//=========Awards
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['awards'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Title","Document","Added Date");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['awards'])>0)
			        $object->getActiveSheet()->setTitle('Awards');
	        	}
			}
	        
	        
			foreach ($record['awards'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['title']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$value['doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['added_date']);
				
				$excel_row++;
			}
        
		}
		


    	//=========assignments
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['assignments'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Year","Assignment","Duration","Location","Client","Position","Activity","Weightage","Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['assignments'])>0)
			        $object->getActiveSheet()->setTitle('Assignments');
	        	}
			}
	        
	        
			foreach ($record['assignments'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['assignment']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['location']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['client']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['position']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value['activity']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value['weigtage']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$value['work_order_doc']);

				
				$excel_row++;
			}
        
		}
		


    	//=========qualification
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$row['id'],'is_deleted'=>0)); 

			if(count($record['qualification'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Name","Age","Degree","Institute","Sector","Year","Degree Document","Experience Document");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['qualification'])>0)
			        $object->getActiveSheet()->setTitle('Qualification');
	        	}
			}
	        
	        
			foreach ($record['qualification'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['name']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['age']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['degree']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['sector']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value['year']);

				$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$value['degree_doc']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, base_url().'assets/uploads/nes/vendor_individual/'.$value['exp_doc']);
				
				$excel_row++;
			}
        
		}
		

     //financial_details
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['financial_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Financial Year","Turn Over","Net Worth","Profit");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['financial_details'])>0)
			        $object->getActiveSheet()->setTitle('Financial Details');
	        	}
			}
	        
	        
			foreach ($record['financial_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['financial_year']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['turn_over']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['net_worth']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['profit']);
				
				$excel_row++;
			}
        
		}
		

    //educational_details
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$row['nes_login_id']));

			if(count($record['educational_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Course Details","Passing Year","University/Institute","Duration","Percentage/Grade");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['educational_details'])>0)
			        $object->getActiveSheet()->setTitle('Educational Details');
	        	}
			}
	        
	        
			foreach ($record['educational_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['coursedetails']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['passingyear']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['university_or_institute']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value['duration']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value['percentage_or_grade']);
				
				$excel_row++;
			}
        
		}
		

    //manpower_details
    	$excel_row = 2;
    	$j=0;
		foreach($vendor_individual_data as $row)
		{
			$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$row['id'],'is_deleted'=>0));

			if(count($record['manpower_details'])>0)
			{
				if($j==0)
				{
					$k++;
					$object->createSheet();
	        		$object->setActiveSheetIndex($k);
	        		$j=1;

	        		$table_columns=array();
			        $table_columns = array("General_Id","Total Manpower","No of Specialist Manpower","Presence");

					$column = 0;

					foreach($table_columns as $field)
					{
						$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
						$column++;
					}

					// Rename 2nd sheet
					if(count($record['manpower_details'])>0)
			        $object->getActiveSheet()->setTitle('Manpower Details');
	        	}
			}
	        
	        
			foreach ($record['manpower_details'] as $key => $value) 
			{
			    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['id']);
			    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value['total_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value['specialist_manpower']);
				$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value['presence']);
				
				$excel_row++;
			}
        
		}
		

    // right-to-left worksheet
        $object->getActiveSheet()->setRightToLeft(false);
        $object->setActiveSheetIndex(0);

		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Vendor Individual List.xls"');
		$object_writer->save('php://output');
	}
	
	
	
	public function consultant_agency_details()
	{ 
		$id = $this->uri->segment(4);
		$this->consultant_empanelment_validation($id);
		$record = array(); 		 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		 
		if($id && $id>0){ 
			if($record['sector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
				$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		} 
		
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			
			$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['assignment_details'] = $this->master_model->getRecords("nabcons_nes_bd_name_of_assignment_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$id,'is_deleted'=>0));
		}else{
			redirect($this->module_url_path."/consultant_agency");
		}
		
		$this->db->where('id in ('.$record['coresector'].')');
		$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
		$this->arr_view_data['sector_master']         =$sector_master;
 
		$this->arr_view_data['page_title']         = " Consultant Agency Detail";
		$this->arr_view_data['module_title']       = "Consultant Agency : ".$record['name'];
		$this->arr_view_data['module_url_path']    = $this->module_url_path.'/consultant_agency';
		
		$this->arr_view_data['lead_info']          = $record;
		$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
		$this->arr_view_data['record']       = $record;
		$this->arr_view_data['middle_content']     = $this->module_view_folder."consultant_agency_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}

	public function consultant_individual_details()
	{ 
		$id = $this->uri->segment(4);
		$this->consultant_empanelment_validation($id);
		$record = array(); 
		$fields = "nes_basic_details.*,nes_area_expertise_master.title as area_of_expertise";
		$this->db->join("nes_area_expertise_master", 'nes_area_expertise_master.id = nes_basic_details.area_of_expertise','left'); 	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("nes_basic_details.id"=>$id),$fields);
		
		$record['coresectors'] =''; 
		if($id && $id>0){
		    if($record['coresector']!=NULL && is_numeric($record['coresector'])){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		} 
		    
			if($record['sector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
				$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		} 
		
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$record['nes_login_id']));
			$record['education'] = $this->master_model->getRecords("nes_bd_education", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$record['nes_login_id']));
		}else{
			redirect($this->module_url_path."/consultant_individual");
		}
 
		$this->arr_view_data['page_title']         = " Consultant Individual Detail";
		$this->arr_view_data['module_title']       = "Consultant Individual : ".$record['name'];
		$this->arr_view_data['module_url_path']    = $this->module_url_path.'/consultant_individual';
		
		$this->arr_view_data['lead_info']          = $record;
		$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
		$this->arr_view_data['record']       = $record;
		$this->arr_view_data['middle_content']     = $this->module_view_folder."consultant_individual_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}
	
	public function vendor_agency_details()
	{ 
		$id = $this->uri->segment(4);
		$this->vendor_empanelment_validation($id);
		$record = array();  	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		if($id && $id>0){
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['financials'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			
		}else{
			redirect($this->module_url_path."/vendor_individual");
		}
		$record['coresectors'] =''; 
		if($record['coresector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		} 
		
		$this->db->where('id in ('.$record['sector'].')');
		$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
		
        $this->arr_view_data['sector_master']       = $sector_master;
 
		$this->arr_view_data['page_title']         = " Vendor Agency Detail";
		$this->arr_view_data['module_title']       = "Vendor Agency : ".$record['name'];
		$this->arr_view_data['module_url_path']    = $this->module_url_path.'/vendor_agency';
		
		$this->arr_view_data['lead_info']          = $record;
		$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
		$this->arr_view_data['record']       = $record;
		$this->arr_view_data['middle_content']     = $this->module_view_folder."vendor_agency_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}
	
	public function vendor_individual_details()
	{ 
		$id = $this->uri->segment(4);
		$this->vendor_empanelment_validation($id);
		$record = array();  	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		if($id && $id>0){
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
		}else{
			redirect($this->module_url_path."/vendor_individual");
		}
		$record['coresectors'] =''; 
		if($record['coresector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		} 
	
		$this->db->where('id in ('.$record['sector'].')');
		$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
		
        $this->arr_view_data['sector_master']       = $sector_master;
 
		$this->arr_view_data['page_title']         = " Vendor Individual Detail";
		$this->arr_view_data['module_title']       = "Vendor Individual : ".$record['name'];
		$this->arr_view_data['module_url_path']    = $this->module_url_path.'/vendor_individual';
		
		$this->arr_view_data['lead_info']          = $record;
		$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
		$this->arr_view_data['record']       = $record;
		$this->arr_view_data['middle_content']     = $this->module_view_folder."vendor_individual_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}

	public function consultant_individual_generate_pdf()
	{
		$id = $this->uri->segment(4);
		$this->consultant_empanelment_validation($id);
		$record = array(); 
		$fields = "nes_basic_details.*,nes_area_expertise_master.title as area_of_expertise";
		$this->db->join("nes_area_expertise_master", 'nes_area_expertise_master.id = nes_basic_details.area_of_expertise','left'); 	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("nes_basic_details.id"=>$id),$fields);
		
		$record['coresectors'] =''; 
		if($id && $id>0){
		    if($record['coresector']!=NULL && is_numeric($record['coresector'])){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
		    
			if($record['sector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
				$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
		
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$record['nes_login_id']));
			$record['education'] = $this->master_model->getRecords("nes_bd_education", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$record['nes_login_id']));
		}

		// echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('admin/nes/pdf/consultant_individual_pdf_view',$this->arr_view_data, true);

		$name = 'Consultant_Individual';
		$this->pdf->createPDF($html, $name, TRUE);
        echo '1'; 

	    // $this->pdf->set_paper('A4', 'portrait');
	    // $this->pdf->loadHtml($html);

	    // $this->pdf->render();
	    //$this->pdf->stream($name.".pdf",array('Attachment'=>true));
	    // $output =  $this->pdf->output();

	    // $this->pdf->stream($name,array('Attachment'=>1));
	}

	public function consultant_agency_generate_pdf()
	{
		$id = $this->uri->segment(4);
		$this->consultant_empanelment_validation($id);
		$record = array(); 		 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		 
		if($id && $id>0){ 
			if($record['sector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
				$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
		
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			
			$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['assignment_details'] = $this->master_model->getRecords("nabcons_nes_bd_name_of_assignment_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$id,'is_deleted'=>0));
		}

		// echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('admin/nes/pdf/consultant_agency_pdf_view',$this->arr_view_data, true);

		$name = 'Consultant_Agency';
		$this->pdf->createPDF($html,$name,TRUE);
        echo '1'; 

	    // $this->pdf->set_paper('A4', 'portrait');
	    // $this->pdf->loadHtml($html);

	    // $this->pdf->render();
	    //$this->pdf->stream($name.".pdf",array('Attachment'=>true));
	    // $output =  $this->pdf->output();

	    // $this->pdf->stream($name,array('Attachment'=>1));
	}

	public function vendor_agency_generate_pdf()
	{
		$id = $this->uri->segment(4);
		$this->vendor_empanelment_validation($id);
		$record = array();  	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		if($id && $id>0){
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['financials'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			
		}
		$record['coresectors'] =''; 
		if($record['coresector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		}

		$this->db->where('id in ('.$record['sector'].')');
		$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
		
        $this->arr_view_data['sector_master']       = $sector_master;

		// echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('admin/nes/pdf/vendor_agency_pdf_view',$this->arr_view_data, true);

		$name = 'Vendor_Agency';
		$this->pdf->createPDF($html, $name, TRUE);
        echo '1'; 

	    // $this->pdf->set_paper('A4', 'portrait');
	    // $this->pdf->loadHtml($html);

	    // $this->pdf->render();
	    //$this->pdf->stream($name.".pdf",array('Attachment'=>true));
	    // $output =  $this->pdf->output();

	    // $this->pdf->stream($name,array('Attachment'=>1));
	}

	public function vendor_individual_generate_pdf()
	{
		$id = $this->uri->segment(4);
		$this->vendor_empanelment_validation($id);
		$record = array();  	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		if($id && $id>0){
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
		}
		$record['coresectors'] =''; 
		if($record['coresector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		} 

		// echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('admin/nes/pdf/vendor_individual_pdf_view',$this->arr_view_data, true);

		$name = 'Vendor_Individual';
		$this->pdf->createPDF($html, $name, TRUE);
        echo '1'; 

	    // $this->pdf->set_paper('A4', 'portrait');
	    // $this->pdf->loadHtml($html);

	    // $this->pdf->render();
	    //$this->pdf->stream($name.".pdf",array('Attachment'=>true));
	    // $output =  $this->pdf->output();

	    // $this->pdf->stream($name,array('Attachment'=>1));
	}

	
	
	public function changeStatus()
    {
        $id = $this->uri->segment(4);
        $status = $this->uri->segment(5);
        $method = $this->uri->segment(6);

        if($id=='' or $status=='')
        {
        	if($method!='')
            redirect($this->module_url_path.'/'.$method); 
        	else
        	redirect($this->module_url_path.'/consultant_agency'); 	
            exit;
        }


        if(isset($_POST['submit']))
        {
            $this->form_validation->set_rules('status', 'Status','required');
            $this->form_validation->set_rules('remark', 'Remark','required');
            
            if($this->form_validation->run() == TRUE)
            {
                $newstatus = trim($this->input->post('status'));
                $remark = trim($this->input->post('remark'));
                if($this->master_model->updateRecord("nabcons_nes_basic_details",array('vertical_status'=>$newstatus,'vertical_remark'=>$remark),array('id'=>$id)))
                {
                    //send email to user
                    $project_e = $this->master_model->getRecord('nabcons_nes_basic_details',array('id'=>$id));
                    $result_e = $this->master_model->getRecord('nabcons_nes_register',array('id'=>$project_e['nes_login_id']));
                    $method1 = str_replace('_',' ',$method);
                    
                    if($result_e)
                    {
                        if($newstatus=='Rejected')
                        {
                            $msg = "Dear ".$result_e['name'].", <br> 
        							 
        							Your empanelment application for ".$method1." is declined. <br>
        							".$remark."<br><br>
        							Thanks and Regards,<br>
        							NABCONS";
                        }
                        if($newstatus=='Approved')
                        {
                            $msg = "Dear ".$result_e['name'].", <br> 
        							 
        							Your empanelment application for ".$method1." is successfully approved. <br><br>
        						
        							Thanks and Regards,<br>
        							NABCONS";
                        }
                        
            			$info_arr = array('from'=>$this->config->item('from_email'),
                      				'to'=>$result_e['email'],
                      				'subject'=> 'NABCONS - Empanelment Status',
                      				'message'=>$msg); 
                        $this->emailsending->sendmail($info_arr);
                    }
                    //send email end
                    
                    $this->session->set_flashdata('success_message','Status Changed Successfully.');   
                    redirect($this->module_url_path.'/'.$method);   
                }
                else
                {
                    $this->session->set_flashdata('error_message','Error while updating status.');
                    redirect($this->module_url_path.'/'.$method);   
                }
                
            }
        }

        $arr_data = $this->master_model->getRecords('nabcons_nes_basic_details',array('id'=>$id));
        $this->arr_view_data['page_title']      = $this->module_title." Change Status";
        $this->arr_view_data['module_title']    = $this->module_title." Change Status";
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['arr_data']       = $arr_data;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."changestatus";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);


    }
    
    //validations
    public function consultant_empanelment_validation($id)
    {
    	if($this->session->userdata('nabcons_user_role')=='User')
	    {
	    	$this->db->where('vertical_head ="'.$this->session->userdata('nabcons_emp_id').'" 
	        or (vertical_maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
	        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
	        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
	        or vertical_maker="'.$this->session->userdata('nabcons_emp_id').'") ');
	        $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
	        //echo '>>'.$this->db->last_query();exit;
	        $assign_idepartments = '0';
			if(!empty($corpo_dept_data)){
				$assign_idepartments = array_column($corpo_dept_data, 'title'); 
				$assign_idepartments  = implode('","',$assign_idepartments);

			}

	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
	        //if($aUser[0]['designation']=='VP')
	        //{
	            $login_sector = $aUser[0]['department'];
	            $this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'" and title in ("'.$assign_idepartments.'"))');
	        //}
	        //else
	        //{
	         //   $this->db->where('nabcons_nes_basic_details.id=0 ');
	        //}
	    }
   
		$where = array("nabcons_nes_basic_details.id"=>$id);
		$fields = 'nes_basic_details.*';
		$order_by = array('nes_basic_details.id'=>'desc');
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$record =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
		//echo $this->db->last_query();exit;
		if(count($record)==0)
		{
			$this->session->set_flashdata('error_message','Invalid Selection Of Record');
            redirect(base_url().'webmanager/nes/consultant_agency');
		}


    }


    public function vendor_empanelment_validation($id)
    {
    	if($this->session->userdata('nabcons_user_role')=='User')
	    {
	    	//====vendor emapanelmet team
			$this->db->where('role = "Vendor Empanelment Team" and (head ="'.$this->session->userdata('nabcons_emp_id').'" 
	        or (maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
	        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
	        or maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
	        or maker="'.$this->session->userdata('nabcons_emp_id').'")) ');
	        $corpo_module_data  = $this->master_model->getRecords('nabcons_module_setting');
	        //echo '>>'.$this->db->last_query();exit;

	        $aUser = $this->master_model->getRecords('employee_master',array('id'=>$this->session->userdata('nabcons_id')));
	        if(count($corpo_module_data)>0)  //if($aUser[0]['designation']=='VP')
	        {
	            $login_sector = $aUser[0]['department'];
	            //$this->db->where('nabcons_nes_basic_details.coresector in (select id from nabcons_nes_sector_master where title="'.$login_sector.'")');
	        }
	        else
	        {
	            $this->db->where('nabcons_nes_basic_details.id=0 ');
	        }
	    }
        
	 
		$where = array("nabcons_nes_basic_details.id"=>$id);
		$fields = 'nes_basic_details.*';
		$order_by = array('nes_basic_details.id'=>'desc');
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$record =$this->master_model->getRecords("nes_basic_details",$where, $fields, $order_by);
		if(count($record)==0)
		{
			$this->session->set_flashdata('error_message','Invalid Selection Of Record');
            redirect(base_url().'webmanager/nes/vendor_agency');
		}


    }


    public function all_empanelment_list()
    {
    	$all_empanelement_data = [];
    	// get Consultant Agency data
    	$this->db->where('nes_basic_details.vertical_status ="Approved" ');
    	$this->db->where('nes_basic_details.final_submit =1');
    	$consultant_agency_where = array('nes_register.empanelment_type'=>1);
		$consultant_agency_fields = 'nes_basic_details.*';
		$consultant_agency_order_by = array('nes_basic_details.id'=>'desc');
		$this->db->select("nes_register.*");
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$consultant_agency_data = $this->master_model->getRecords("nes_basic_details",$consultant_agency_where, $consultant_agency_fields, $consultant_agency_order_by);

		//echo $this->db->last_query();exit;

		if(!empty($consultant_agency_data)) {
			$all_empanelement_data[] = $consultant_agency_data;
		}

		// get Consultant Individual data
		$this->db->where('nes_basic_details.vertical_status ="Approved" ');
		$this->db->where('nes_basic_details.final_submit =1');
		$consultant_individual_where = array('nes_register.empanelment_type'=>2);
		$consultant_individual_fields = 'nes_basic_details.*';
		$consultant_individual_order_by = array('nes_basic_details.id'=>'desc');
		$this->db->select("nes_register.*");
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$consultant_individual_data = $this->master_model->getRecords("nes_basic_details",$consultant_individual_where, $consultant_individual_fields, $consultant_individual_order_by);

		if(!empty($consultant_individual_data)) {
			$all_empanelement_data[] = $consultant_individual_data;
		}

		// get Vendor Agency data
		$this->db->where('nes_basic_details.vertical_status ="Approved" ');
		$this->db->where('nes_basic_details.final_submit =1');
		$vendor_agency_where = array('nes_register.empanelment_type'=>3);
		$vendor_agency_fields = 'nes_basic_details.*';
		$vendor_agency_order_by = array('nes_basic_details.id'=>'desc');
		$this->db->select("nes_register.*");
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$vendor_agency_data = $this->master_model->getRecords("nes_basic_details",$vendor_agency_where, $vendor_agency_fields, $vendor_agency_order_by);

		if(!empty($vendor_agency_data)) {
			$all_empanelement_data[] = $vendor_agency_data;
		}

		// get Vendor Individual data
		$this->db->where('nes_basic_details.vertical_status ="Approved" ');
		$this->db->where('nes_basic_details.final_submit =1');
		$vendor_individual_where = array('nes_register.empanelment_type'=>4);
		$vendor_individual_fields = 'nes_basic_details.*';
		$vendor_individual_order_by = array('nes_basic_details.id'=>'desc');
		$this->db->select("nes_register.*");
		$this->db->join("nes_register", 'nes_register.id=nes_basic_details.nes_login_id','inner');
		$vendor_individual_data =$this->master_model->getRecords("nes_basic_details",$vendor_individual_where, $vendor_individual_fields, $vendor_individual_order_by);

		if(!empty($vendor_individual_data)) {
			$all_empanelement_data[] = $vendor_individual_data;
		}
		// echo "<pre>";
		// print_r($all_empanelement_data);die;

		$this->arr_view_data['page_title']      = $this->module_title." Empanelment List";
		//$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_title']    = "Empanelment List";
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['all_empanelement_data']       = $all_empanelement_data;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."all_empanelment_list";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
		
    }

    public function all_empanelment_details()
    {
    	$id = $this->uri->segment(4);
    	$empanelment_type = $this->uri->segment(5);
    	if($empanelment_type == 1)
    	{
			$this->consultant_empanelment_validation($id);
			$record = array(); 		 
			$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
			 
			if($id && $id>0){ 
				if($record['sector']!=NULL){
					$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
					$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
			
				$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0)); 
				$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$id,'is_deleted'=>0)); 
				$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$id,'is_deleted'=>0)); 
				
				$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['assignment_details'] = $this->master_model->getRecords("nabcons_nes_bd_name_of_assignment_details", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			}else{
				redirect($this->module_url_path."/consultant_agency");
			}
			
			$this->db->where('id in ('.$record['coresector'].')');
			$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
			$this->arr_view_data['sector_master']         =$sector_master;
	 
			$this->arr_view_data['page_title']         = "Consultant Agency Detail";
			$this->arr_view_data['module_title']       = "Consultant Agency : ".$record['name'];
			$this->arr_view_data['module_url_path']    = $this->module_url_path.'/all_empanelment_list';
			
			$this->arr_view_data['lead_info']          = $record;
			$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
			$this->arr_view_data['record']       = $record;
			$this->arr_view_data['middle_content']     = $this->module_view_folder."consultant_agency_details";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
		}

		if($empanelment_type == 2)
    	{
    		$this->consultant_empanelment_validation($id);
			$record = array(); 
			$fields = "nes_basic_details.*,nes_area_expertise_master.title as area_of_expertise";
			$this->db->join("nes_area_expertise_master", 'nes_area_expertise_master.id = nes_basic_details.area_of_expertise','left'); 	 
			$record =  $this->master_model->getRecord("nes_basic_details",array("nes_basic_details.id"=>$id),$fields);
			
			$record['coresectors'] =''; 
			if($id && $id>0){
			    if($record['coresector']!=NULL && is_numeric($record['coresector'])){
					$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
					$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
			    
				if($record['sector']!=NULL){
					$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
					$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
			
				$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$record['nes_login_id']));
				$record['education'] = $this->master_model->getRecords("nes_bd_education", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$record['nes_login_id']));
			}else{
				redirect($this->module_url_path."/consultant_individual");
			}
	 
			$this->arr_view_data['page_title']         = " Consultant Individual Detail";
			$this->arr_view_data['module_title']       = "Consultant Individual : ".$record['name'];
			$this->arr_view_data['module_url_path']    = $this->module_url_path.'/all_empanelment_list';
			
			$this->arr_view_data['lead_info']          = $record;
			$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
			$this->arr_view_data['record']       = $record;
			$this->arr_view_data['middle_content']     = $this->module_view_folder."consultant_individual_details";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    	}

    	if($empanelment_type == 3)
    	{
    		$this->vendor_empanelment_validation($id);
			$record = array();  	 
			$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
			if($id && $id>0){
				$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['financials'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
				
			}else{
				redirect($this->module_url_path."/vendor_individual");
			}
			$record['coresectors'] =''; 
			if($record['coresector']!=NULL){
					$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
					$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
			
			$this->db->where('id in ('.$record['sector'].')');
			$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
			
	        $this->arr_view_data['sector_master']       = $sector_master;
	 
			$this->arr_view_data['page_title']         = " Vendor Agency Detail";
			$this->arr_view_data['module_title']       = "Vendor Agency : ".$record['name'];
			$this->arr_view_data['module_url_path']    = $this->module_url_path.'/all_empanelment_list';
			
			$this->arr_view_data['lead_info']          = $record;
			$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
			$this->arr_view_data['record']       = $record;
			$this->arr_view_data['middle_content']     = $this->module_view_folder."vendor_agency_details";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    	}

    	if($empanelment_type == 4)
    	{
    		$this->vendor_empanelment_validation($id);
			$record = array();  	 
			$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
			if($id && $id>0){
				$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
				$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
			}else{
				redirect($this->module_url_path."/vendor_individual");
			}
			$record['coresectors'] =''; 
			if($record['coresector']!=NULL){
					$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
					$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
		
			$this->db->where('id in ('.$record['sector'].')');
			$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
			
	        $this->arr_view_data['sector_master']       = $sector_master;
	 
			$this->arr_view_data['page_title']         = " Vendor Individual Detail";
			$this->arr_view_data['module_title']       = "Vendor Individual : ".$record['name'];
			$this->arr_view_data['module_url_path']    = $this->module_url_path.'/all_empanelment_list';
			
			$this->arr_view_data['lead_info']          = $record;
			$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($record['updated_date']));
			$this->arr_view_data['record']       = $record;
			$this->arr_view_data['middle_content']     = $this->module_view_folder."vendor_individual_details";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    	}
    }
}