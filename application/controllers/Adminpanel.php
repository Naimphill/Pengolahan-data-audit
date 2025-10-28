<?php 
	/**
	 * 
	 */
	class Adminpanel extends CI_Controller
	{
	
    function __construct()
    {
    	parent::__construct();
     	 	$this->load->model('Mcrud');
          $this->load->model('Mdata');
        $this->cek_login();
    }
    public function cek_login()
    {
        if (empty($this->session->userdata('username'))) {
            $this->session->set_flashdata('flash', 'Harus Login');
            redirect('login');
        }
    }
    public function index()
    {
    		//load data
    		// $data['audit'] = $this->Mcrud->get_all_data('tbl_audit')->result();
    		// $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
    		$data['content'] = "adminpanel";
    	    //load view
    	    $this->load->view('template_admin', $data);
    }
  }
 ?>