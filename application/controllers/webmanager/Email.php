<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Email extends CI_Controller {
	 
	function __construct() {

        parent::__construct(); 
 		
 		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/admin'); 
		}

		$this->load->model('Emailsending');

	 }

	public function index()
	{ 
		$email_arr = array( 'from' => 'wadnerepriya52@gmail.com', 
							'to' => 'priyanka.wadnere@esds.co.in', 
							'subject' => 'Hello, This is test mail', 
							'message' => "What is Lorem Ipsum Lorem Ipsum is simply dummy text of the printing and typesetting industry Lorem Ipsum has been the industry's standard dummy text ever since the 1500s when an unknown printer took a galley of type and scrambled it to make a type specimen book it has"
						);

		$this->Emailsending->sendmail($email_arr);
	}// End of index

}