<?php 
	/**
	 * 
	 */
	class Login extends CI_Controller
	{
		
		function __construct()
		{
			parent::__construct();
        	$this->load->model('Mlogin');
		}
		public function index()
    	{
    	    $this->load->view('login');
    	}
	
    	public function register()
    	{
    	    $this->load->view('register');
    	}
	
    	public function aksi_login()
    	{
    	    $this->load->model('Mlogin');
    	    $u = $_POST['username'];
    	    $p = md5($_POST['password']);	
    	    $cek = $this->Mlogin->cek_login($u,$p)->num_rows();
            $result = $this->Mlogin->cek_login($u, $p)->result();
    	    if ($cek==1) {

                foreach ($result as $sess) {
                // $sess_data['logged_in'] = 'Sudah Loggin';
                $sess_data['id_user'] = $sess->id_user;
                $sess_data['username'] = $sess->username;
                $sess_data['password'] = $sess->password;
                $sess_data['nama_lengkap'] = $sess->nama_lengkap; 
                $sess_data['level'] = $sess->level;   
                $sess_data['foto'] = $sess->foto;
                $this->session->set_userdata($sess_data);
                }

    	    //     $data_session = array(
    	    //         'username' => $u,
         //            'id' => $result[0]->id_user,
    	    //         'status' => 'login'
    	    //     );
    	    //     $this->session->set_userdata($data_session);
                if ($this->session->userdata('level')=='1') {
    	           redirect('Adminpanel');
                }
                elseif ($this->session->userdata('level')=='2') {
                    redirect('Dashboard');
                }
    	    }else {
    	        redirect('login');
    	    }
    	}

 // public function aksi_login()
 //    {
 //        $username = $_POST['username'];
 //        $password = md5($_POST['password']);
 //        // $password = md5($pass);

 //        $data = array('username' => $username,
 //            'password' => $password
 //        );

 //        $hasil = $this->Mlogin->Get_user($data);
 //        if ($hasil->num_rows() == 1) {
 //            foreach ($hasil->result() as $sess) {
 //                // $sess_data['logged_in'] = 'Sudah Loggin';
 //                $sess_data['id_user'] = $sess->id_user;
 //                $sess_data['username'] = $sess->username;
 //                $sess_data['password'] = $sess->password;
 //                $sess_data['nama_lengkap'] = $sess->nama_lengkap;   
 //                $sess_data['foto'] = $sess->foto;
 //                $this->session->set_userdata($sess_data);
 //           }
 //            redirect('Dashboard');
 //        }
 //        else {
 //            redirect('login');
 //        }
 //    }

    	public function save_register()
    	{
    	    $this->load->model('Mcrud');
    	    $nama_lengkap = $this->input->post('nama_lengkap');
    	    $username = $this->input->post('username');
    	    $password = md5($_POST['password']);
    	    $dataInsert = array(
    	        'nama_lengkap' => $nama_lengkap,
    	        'username' => $username,
    	        'password' => $password,
                'level' => '2'
    	    );
    	    $this->Mcrud->insert('tbl_user', $dataInsert);
    	    $this->session->set_flashdata('flash', 'Disimpan');
    	    redirect('login');
    	}
	
    	public function logout()
    	{
    	    $this->session->sess_destroy();
    	    redirect('login');
    	}
	}
 ?>