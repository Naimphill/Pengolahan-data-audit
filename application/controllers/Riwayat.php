<?php 
	/**
	 * 
	 */
	class Riwayat extends CI_Controller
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
  	public function riwayat($id_user)
      {
          //load data
          $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
          $data['riwayat'] = $this->Mdata->get_laporan_by_user($id_user)->result();
          $data['aktiv'] = $this->Mcrud->get_all_data('v_aktivitas')->result();
          $data['nilai'] = $this->Mcrud->get_all_data('v_penilaian')->result();
          $data['content'] = "user/riwayat";
          //load view
          $this->load->view('template_user', $data);
      }
    public function edit()
      {
          $id_user = $this->session->userdata('id_user');
          $id = $this->input->post('id_penilaian');
          $jawaban = $this->input->post('jawaban');
          $dataUpdate = array('jawaban' => $jawaban, 'status' => 'Menunggu', 'ket'=>'', 'tgl_laporan' =>date('Y-m-d H:i:s'));
          $this->Mcrud->update('tbl_penilaian', $dataUpdate, 'id_penilaian', $id);
          $this->session->set_flashdata('flash', 'Diedit');
          redirect('Riwayat/riwayat/'.$id_user);
      }
    public function print($id_aktiv)
      {
          
          //load data
          $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
          $data['domain'] = $this->Mcrud->get_all_data('v_domain')->result();
          $data['tahapan'] = $this->Mcrud->get_all_data('v_tahapan')->result();
          $data['aktiv'] = $this->Mcrud->get_all_data('v_aktivitas')->result();
          $data['indi'] = $this->Mcrud->get_all_data('v_indi')->result();
          $data['indikator'] = $this->Mcrud->get_all_data('tbl_indikator')->result();
          $data['file'] = $this->Mdata->get_print_by_aktivitas($id_aktiv)->result();
          $data['akt'] = $id_aktiv;
          //load view
          $this->load->view('user/print', $data);
      }
    public function pdf($id_aktiv)
      {
          //load library
          $this->load->library('dompdf_gen');
          //load data
          $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
          $data['file'] = $this->Mdata->get_pdf_by_aktivitas($id_aktiv)->result();

          // setting pdf
          $paper_size = 'A4';
          $orientation = 'landscape';
          $html = $this->output->get_output();
          $this->dompdf->set_paper($paper_size,$orientation);
          $this->dompdf->load_html($html);
          $this->dompdf->stream("Laporan_Audit.pdf");
          //load view
          $this->load->view('user/pdf', $data);
      }
    public function hapus($id)
      {
        $id_user = $this->session->userdata('id_user');
        $datawhere = array('id_penilaian' => $id);
        $data['riwayat'] = $this->Mcrud->hapus_data($datawhere, 'tbl_penilaian');        
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Riwayat/riwayat/'.$id_user);
      }
  	}
 ?>