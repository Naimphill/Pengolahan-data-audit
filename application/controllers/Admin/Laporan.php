<?php 
	/**
	 * 
	 */
	class Laporan extends CI_Controller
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
    		$data['laporan'] = $this->Mcrud->get_all_data('v_penilaian')->result();
    		$data['user'] = $this->Mcrud->get_all_data('tbl_user')->result();
    		$data['aktivitas'] = $this->Mcrud->get_all_data('v_aktivitas')->result();
    		$data['content'] = "admin/laporan";
    	    //load view
    	    $this->load->view('template_admin', $data);
    }
    public function save_penilaian($id_penilaian)
    {
        $id = $id_penilaian;
        $status = $_POST['status'];
        $ket = $_POST['ket'];
        $dataupdate = array(
            'status' => $status,
            'ket' => $ket,
            'tgl_penilaian' =>date('Y-m-d H:i:s')
        );    
        $this->Mcrud->update('tbl_penilaian', $dataupdate, 'id_penilaian', $id);
        $this->session->set_flashdata('flash', 'Disimpan');
        redirect('admin/laporan/');
    }
    public function laporan_dinilai()
    {
    		//load data
    		$data['laporan'] = $this->Mcrud->get_all_data('v_penilaian')->result();
    		$data['user'] = $this->Mcrud->get_all_data('tbl_user')->result();
    		$data['aktivitas'] = $this->Mcrud->get_all_data('v_aktivitas')->result();
    		$data['content'] = "admin/laporan_dinilai";
    	    //load view
    	    $this->load->view('template_admin', $data);
    }
  }
 ?>
