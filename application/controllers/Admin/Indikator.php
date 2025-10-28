<?php 
	/**
	 * 
	 */
	class Indikator extends CI_Controller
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
    		$data['indi'] = $this->Mcrud->get_all_data('v_indi')->result();
    		$data['content'] = "admin/indikator";
    	    //load view
    	    $this->load->view('template_admin', $data);
    }
  }
 ?>