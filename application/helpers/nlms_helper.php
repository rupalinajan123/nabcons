<?php
	/*
	File_name 			: nlms_helper.php
	Developer  			: Sruthy S P
	Created on 			: 11-09-2020
	Description 		: to manage frequently used activities.
	Last Modified on 	:
	Last Modified By 	:
	Description 		:
	 */
	if (!defined('BASEPATH')) {
		exit('No direct script access allowed');
	}
	
	function is_record_exists($table,$field,$value)
	{  
		$CI =& get_instance();
		$CI->db->where($field,$value); 
		$result  = $CI->master_model->getRecord($table);

		if(!empty($result))
		{
			return true;
		}else{
			return false;
		}
		 
	}

 	 

	 