<?php 
	/**
	 * 
	 */
	class Ippd extends CI_Controller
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

        public function domain($id_audit)
        {
            //load data
            $data['dom'] = $this->Mdata->get_domain_by_audit($id_audit)->result();
            $data['audit'] = $this->Mdata->get_audit_by_audit($id_audit)->row_object();
            $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
            $data['content'] = "user/IPPD/index";
            //load view
            $this->load->view('template_user', $data);
        }
        public function tahapan($id_domain)
        {
            //load data
            $data['tahapan'] = $this->Mdata->get_tahapan_by_domain($id_domain)->result();
            $data['domain'] = $this->Mdata->get_domain_by_domain($id_domain)->row_object();
            $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
            $data['content'] = "user/IPPD/tahapan";
            //load view
            $this->load->view('template_user', $data);
        }
        public function aktivitas($id_tahapan)
        {
            //load data
            $data['aktivitas'] = $this->Mdata->get_aktivitas_by_tahapan($id_tahapan)->result();
            $data['tahapan'] = $this->Mdata->get_tahapan_by_tahapan($id_tahapan)->row_object();
            $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
            $data['content'] = "user/IPPD/aktivitas";
            //load view
            $this->load->view('template_user', $data);
        }

        public function form_indikator($id_aktivitas)
        {
            //load data
            $data['indikator'] = $this->Mdata->get_indikator_by_aktivitas($id_aktivitas)->result();
            $data['aktivitas'] = $this->Mdata->get_aktivitas_by_aktivitas($id_aktivitas)->row_object();
            $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
            $data['all_id'] = $this->Mdata->get_all_id_indikator($id_aktivitas)->result();
            $id_user = $this->session->userdata('id_user');
            $data['riwayat'] = $this->Mdata->get_laporan_by_user($id_user)->result();
            $data['content'] = "user/IPPD/form_indikator";
            $data['idakt'] = $id_aktivitas;
            //load view
            $this->load->view('template_user', $data);
        }

        public function save_form_indikator()
        {
            $jumlah = $_POST['jumlah'];
            $jml = $jumlah + 1;
            $id_indikator = $_POST['id_indi'];
            for ($x=1; $x < $jml; $x++) { 
                $id_user = $this->session->userdata('id_user');
                $id_aktivitas = $_POST['id_aktivitas'];
                $id_tahapan = $_POST['id_tahapan'];
                $id_domain = $_POST['id_domain'];
                $id_audit = $_POST['id_audit'];
                $i = 'isi'.$x;
                $isi = $this->input->post($i);
                $dataInsert = array(
                    'id_user' => $id_user,
                    'id_audit' => $id_audit,
                    'id_domain' => $id_domain,
                    'id_tahapan' => $id_tahapan,
                    'id_aktivitas' => $id_aktivitas,
                    'id_indikator' => $id_indikator,
                    'isi'   => $isi
                );
                $this->Mcrud->insert('tbl_jawaban', $dataInsert);
                $id_indikator++;
            }
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Riwayat/riwayat/'.$id_user);
            
        }
        public function save_jawaban()
        {
            $jumlah = $_POST['jumlah'];
            $jml = $jumlah + 1;
            $id_indikator = $_POST['id_indi'];
            for ($x=1; $x < $jml; $x++) { 
                $id_user = $this->session->userdata('id_user');
                $id_aktivitas = $_POST['id_aktivitas'];
                $id_tahapan = $_POST['id_tahapan'];
                $id_domain = $_POST['id_domain'];
                $id_audit = $_POST['id_audit'];
                $i = 'isi'.$x;
                $isi = $this->input->post($i);
                $dataInsert = array(
                    'id_user' => $id_user,
                    'id_indikator' => $id_indikator,
                    'jawaban'   => $isi,
                    'status'    => 'Menunggu',
                    'tgl_laporan' =>date('Y-m-d H:i:s')
                );
                $this->Mcrud->insert('tbl_penilaian', $dataInsert);
                $id_indikator++;
            }
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Riwayat/riwayat/'.$id_user);
            
        }
        public function riwayat($id_user)
        {
            //load data
            $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
            $data['riwayat'] = $this->Mdata->get_laporan_by_user($id_user)->result();
            $data['time'] = $this->Mcrud->get_all_data('tbl_penilaian')->result();
            $data['content'] = "user/riwayat";
            //load view
            $this->load->view('template_user', $data);
        }
        



















	}
 ?>