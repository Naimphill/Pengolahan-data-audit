<?php 
	/**
	 * 
	 */
	class Inas extends CI_Controller
	{
	
	function __construct()
		{
			parent::__construct();
	    	$this->load->model('Mcrud');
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
    		// $data['produk'] = $this->Mcrud->get_all_data('v_produk')->result();
    		// $data['kategori'] = $this->Mcrud->get_all_data('tbl_kategori')->result();
    		// $data['newproduk'] = $this->Mfrontend->get_all_produk_terbaru()->result();
    		// $data['newkat'] = $this->Mfrontend->get_kategori_terbaru()->result();
    		$data['content'] = "user/Inas/index";
    	    //load view
    	    $this->load->view('template_admin', $data);
		}
	}
 ?>