<?php 
	/**
	 * 
	 */
	class Dom1 extends CI_Controller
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
    		$data['a1'] = $this->Mdata->get_a1d1_by_id()->result();
            $data['a2'] = $this->Mdata->get_a2d1_by_id()->result();
            $data['a3'] = $this->Mdata->get_a3d1_by_id()->result();
    		$data['content'] = "user/IPPD/Domain1/index";
    	    //load view
    	    $this->load->view('template_admin', $data);
		}
		public function form_a1_d1()
    	{
    		//load data
            $data['indi'] = $this->Mcrud->get_all_data('tbl_indikator')->result();
    		$data['content'] = "user/IPPD/Domain1/form_a1_d1";
    	    //load view
    	    $this->load->view('template_admin', $data);
		}
        public function save_form_a1_d1()
        {
            $id_user = $this->session->userdata('id');
            $id_audit = $this->input->post('id_audit');
            $id_domain = $this->input->post('id_domain');
            $id_tahapan = $this->input->post('id_tahapan');
            $id_aktivitas = $this->input->post('id_aktivitas');
            $status = $this->input->post('status');

            $i1 = $this->input->post('i1');
            $i2 = $this->input->post('i2');
            $i3 = $this->input->post('i3');
            $i4 = $this->input->post('i4');
            $i5 = $this->input->post('i5');

            $dataInsert = array(
                'id_user' => $id_user,
                'id_audit' => $id_audit,
                'id_domain' => $id_domain,
                'id_tahapan' => $id_tahapan,
                'id_aktivitas' => $id_aktivitas,
                'i1' => $i1,
                'i2' => $i2,
                'i3' => $i3,
                'i4' => $i4,
                'i5' => $i5,
                'tgl' => date('Y-m-d H:i:s'),
                'status' => $status
            );
            $this->Mcrud->insert('tbl_a1_d1', $dataInsert);
            redirect('user/Ippd/Dom1');
            
        }
		public function detail_a1_d1()
    	{
    		//load data
            $data['indi'] = $this->Mdata->get_a1d1_by_id()->result();
    		$data['content'] = "user/IPPD/Domain1/detail_a1_d1";
    	    //load view
    	    $this->load->view('template_admin', $data);
		}
//----------------------------------------------------------------------------
        public function form_a2_d1()
        {
            //load data
            $data['indi'] = $this->Mcrud->get_all_data('tbl_indikator')->result();
            $data['content'] = "user/IPPD/Domain1/form_a2_d1";
            //load view
            $this->load->view('template_admin', $data);
        }
        public function save_form_a2_d1()
        {
            $id_user = $this->session->userdata('id');
            $id_audit = $this->input->post('id_audit');
            $id_domain = $this->input->post('id_domain');
            $id_tahapan = $this->input->post('id_tahapan');
            $id_aktivitas = $this->input->post('id_aktivitas');
            $status = $this->input->post('status');

            $i6 = $this->input->post('i6');
            $i7 = $this->input->post('i7');
            $i8 = $this->input->post('i8');
            $i9 = $this->input->post('i9');
            $i10 = $this->input->post('i10');

            $dataInsert = array(
                'id_user' => $id_user,
                'id_audit' => $id_audit,
                'id_domain' => $id_domain,
                'id_tahapan' => $id_tahapan,
                'id_aktivitas' => $id_aktivitas,
                'i6' => $i6,
                'i7' => $i7,
                'i8' => $i8,
                'i9' => $i9,
                'i10' => $i10,
                'tgl' => date('Y-m-d H:i:s'),
                'status' => $status
            );
            $this->Mcrud->insert('tbl_a2_d1', $dataInsert);
            redirect('user/Ippd/Dom1');
            
        }
        public function detail_a2_d1()
        {
            //load data
            $data['indi'] = $this->Mdata->get_a2d1_by_id()->result();
            $data['content'] = "user/IPPD/Domain1/detail_a2_d1";
            //load view
            $this->load->view('template_admin', $data);
        }
//----------------------------------------------------------------------------
        public function form_a3_d1()
        {
            //load data
            $data['content'] = "user/IPPD/Domain1/form_a3_d1";
            $data['indi'] = $this->Mcrud->get_all_data('tbl_indikator')->result();
            //load view
            $this->load->view('template_admin', $data);
        }
        public function save_form_a3_d1()
        {
            $id_user = $this->session->userdata('id');
            $id_audit = $this->input->post('id_audit');
            $id_domain = $this->input->post('id_domain');
            $id_tahapan = $this->input->post('id_tahapan');
            $id_aktivitas = $this->input->post('id_aktivitas');
            $status = $this->input->post('status');

            $i6 = $this->input->post('i6');
            $i7 = $this->input->post('i7');
            $i8 = $this->input->post('i8');
            $i9 = $this->input->post('i9');
            $i10 = $this->input->post('i10');

            $dataInsert = array(
                'id_user' => $id_user,
                'id_audit' => $id_audit,
                'id_domain' => $id_domain,
                'id_tahapan' => $id_tahapan,
                'id_aktivitas' => $id_aktivitas,
                'i6' => $i6,
                'i7' => $i7,
                'i8' => $i8,
                'i9' => $i9,
                'i10' => $i10,
                'tgl' => date('Y-m-d H:i:s'),
                'status' => $status
            );
            $this->Mcrud->insert('tbl_a3_d1', $dataInsert);
            redirect('user/Ippd/Dom1');
            
        }
        public function detail_a3_d1()
        {
            //load data
            $data['indi'] = $this->Mdata->get_a1d1_by_id()->result();
            $data['content'] = "user/IPPD/Domain1/detail_a3_d1";
            //load view
            $this->load->view('template_admin', $data);
        }

//------------------------------------------------------------------------
        public function form_coba()
        {
            //load data
            $data['indi'] = $this->Mcrud->get_all_data('tbl_indikator')->result();
            $data['content'] = "user/IPPD/Domain1/form_coba";
            //load view
            $this->load->view('template_admin', $data);
        }
        public function save_coba()
        {
            for ($x=1; $x < 6; $x++) { 
                $id_user = $this->session->userdata('id');
                $id_aktivitas = $this->input->post('id_aktivitas');
                $i = 'i'.$x;
                $isi = $this->input->post($i);
                $dataInsert = array(
                    'id_user' => $id_user,
                    'id_aktivitas' => $id_aktivitas,
                    'id_indikator' => $x,
                    'isi'   => $isi
                );
                $this->Mcrud->insert('tbl_jawaban', $dataInsert);
            }
            
            redirect('user/Ippd/Dom1');
            
        }
        public function detail_coba()
        {
            //load data
            $data['indi'] = $this->Mdata->get_coba()->result();
            $data['content'] = "user/IPPD/Domain1/detail_coba";
            //load view
            $this->load->view('template_admin', $data);
        }
	}
 ?>