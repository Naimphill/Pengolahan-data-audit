<?php 
class Asset extends CI_Controller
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
        $data['kategori'] = $this->Mcrud->get_all_data('tbl_kategori')->result();
        $data['barang'] = $this->Mcrud->get_all_data('tbl_barang')->result();
        $data['content'] = "admin/asset";
        //load view
        $this->load->view('template_admin', $data);
    }
    public function kategori()
    {
        //load data
        $data['kategori'] = $this->Mcrud->get_all_data('tbl_kategori')->result();
        $data['barang'] = $this->Mcrud->get_all_data('tbl_barang')->result();
        $data['content'] = "admin/kategori";
        //load view
        $this->load->view('template_admin', $data);
    }
    public function add_kategori()
    {

        $nama_kategori = $this->input->post('nama_kategori');
        $jenis = $this->input->post('jenis');
        $dataInsert = array(
            'nama_kategori' => $nama_kategori,
            'jenis' => $jenis
        );
        $this->Mcrud->insert('tbl_kategori', $dataInsert);
        $this->session->set_flashdata('flash', 'Disimpan');
        redirect('admin/asset/kategori');

    }

    public function edit_kategori($id_kat)
    {
        $id = $id_kat; 
        $nama_kategori = $this->input->post('nama_kategori');
        $jenis = $this->input->post('jenis');
        $dataupdate = array(
            'nama_kategori' => $nama_kategori,
            'jenis' => $jenis
        );
        $this->Mcrud->update('tbl_kategori', $dataupdate, 'id_kat', $id);
        $this->session->set_flashdata('flash', 'Disimpan');
        redirect('admin/asset/kategori');

    }
    public function kategori_hapus($id)
    {
        $datawhere = array('id_kat' => $id);
        $data['kat'] = $this->Mcrud->hapus_data($datawhere, 'tbl_kategori');
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('admin/asset/kategori');
    }

    public function add_barang()
    {

        $id_kat = $this->input->post('id_kat');
        $merek = $this->input->post('merek');
        $th_perolehan = $this->input->post('th_perolehan');
        $status = $this->input->post('status');
        $dataInsert = array(
            'id_kat' => $id_kat,
            'merek' => $merek,
            'th_perolehan' => $th_perolehan,
            'status' => $status
        );
        $this->Mcrud->insert('tbl_barang', $dataInsert);
        $this->session->set_flashdata('flash', 'Disimpan');
        redirect('admin/asset');

    }

    public function edit_barang($id_barang)
    {
        $id = $id_barang;
        $id_kat = $this->input->post('id_kat');
        $merek = $this->input->post('merek');
        $th_perolehan = $this->input->post('th_perolehan');
        $status = $this->input->post('status');
        $dataupdate = array(
            'id_kat' => $id_kat,
            'merek' => $merek,
            'th_perolehan' => $th_perolehan,
            'status' => $status
        );
        $this->Mcrud->update('tbl_barang', $dataupdate, 'id_barang', $id);
        $this->session->set_flashdata('flash', 'Disimpan');
        redirect('admin/asset');

    }
    public function barang_hapus($id)
    {
        $datawhere = array('id_barang' => $id);
        $data['kat'] = $this->Mcrud->hapus_data($datawhere, 'tbl_barang');
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('admin/asset');
    }

}
    
?>