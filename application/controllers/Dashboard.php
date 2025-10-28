<?php 
	/**
	 * 
	 */
	class Dashboard extends CI_Controller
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
        $id_user = $this->session->userdata('id_user');
   			$data['audit'] = $this->Mcrud->get_all_data('tbl_audit')->result();
   			$data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
        $data['riwayat'] = $this->Mdata->get_laporan_by_user($id_user)->result();
   			$data['content'] = "dashboard";
   		    //load view
   		    $this->load->view('template_user', $data);
		}
	public function profile($id_user)
   	{
   		//load data
   		$datauser = array('id_user'=>$id_user);
   		$data['user'] = $this->Mcrud->get_by_id('tbl_user', $datauser)->row_object();
   		$data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
   		$data['content'] = "user/profile";
   	    //load view
   	    $this->load->view('template_user', $data);
	}
       public function form_profile($id_user)
       {
           //load data
           $datauser = array('id_user'=>$id_user);
           $data['user'] = $this->Mcrud->get_by_id('tbl_user', $datauser)->row_object();
           $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
           $data['content'] = "user/form_profile";
           //load view
           $this->load->view('template_user', $data);
       }
       public function save_profile()
       {
            $id = $this->session->userdata('id_user');
            $nama_lengkap = $this->input->post('nama_lengkap');
            $username = $this->input->post('username');
            //setting file foto
            $config['upload_path'] = './upload_profil/';
            $config['allowed_types'] = 'jpg|png|jpeg|PNG';

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $config['file_name'] =time().$data_file['file_name'];
                $data_file = $this->upload->data();
                $foto = $data_file['file_name'];
                $dataInsert = array(
                    'nama_lengkap' => $nama_lengkap,
                    'username' => $username,
                    'foto' => $foto
                );    
                $this->Mcrud->update('tbl_user', $dataInsert, 'id_user', $id);
                $this->session->set_flashdata('flash', 'Disimpan');
                redirect('Dashboard');
        }else{
                $dataInsert = array(
                    'nama_lengkap' => $nama_lengkap,
                    'username' => $username
                );    
                $this->Mcrud->update('tbl_user', $dataInsert, 'id_user', $id);
                $this->session->set_flashdata('flash', 'Disimpan');
                redirect('Dashboard');
           }
           
       }

        public function riwayat($id_user)
        {
            //load data
            $data['kat'] = $this->Mcrud->get_all_data('tbl_audit')->result();
            $data['riwayat'] = $this->Mdata->get_jawaban_by_user($id_user)->result();
            $data['content'] = "user/riwayat";
            //load view
            $this->load->view('template_user', $data);
        }
  	}
 ?>