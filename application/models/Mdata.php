<?php 
    /**
     * 
     */
    class Mdata extends CI_Model
    {
        public function cek_login($u, $p)
        {
            $q = $this->db->get_where('tbl_user', array('username' => $u, 'password' => $p,));
            return $q;
        }
         public function get_domain_by_audit($id_audit)
        {
            $q = $this->db->get_where('v_domain', array('id_audit' => $id_audit));
            return $q;
        }
        public function get_audit_by_audit($id_audit)
        {
            $q = $this->db->get_where('tbl_audit', array('id_audit' => $id_audit));
            return $q;
        }
        public function get_tahapan_by_domain($id_domain)
        {
            $q = $this->db->get_where('v_tahapan', array('id_domain' => $id_domain));
            return $q;
        }

        public function get_domain_by_domain($id_domain)
        {
            $q = $this->db->get_where('tbl_domain', array('id_domain' => $id_domain));
            return $q;
        }
        public function get_aktivitas_by_tahapan($id_tahapan)
        {
            $q = $this->db->get_where('v_aktivitas', array('id_tahapan' => $id_tahapan));
            return $q;
        }

        public function get_tahapan_by_tahapan($id_tahapan)
        {
            $q = $this->db->get_where('tbl_tahapan', array('id_tahapan' => $id_tahapan));
            return $q;
        }
        public function get_indikator_by_aktivitas($id_aktivitas)
        {
            $q = $this->db->get_where('tbl_indikator', array('id_aktivitas' => $id_aktivitas));
            return $q;
        }

        public function get_aktivitas_by_aktivitas($id_aktivitas)
        {
            $q = $this->db->get_where('tbl_aktivitas', array('id_aktivitas' => $id_aktivitas));
            return $q;
        }
        public function get_all_id_indikator($id_aktivitas)
        {
            $q = $this->db->get_where('tbl_indikator', array('id_aktivitas' => $id_aktivitas));
            return $q;
        }
        public function get_jawaban_by_user($id_user)
        {
            $q = $this->db->get_where('tbl_jawaban', array('id_user' => $id_user));
            return $q;
        }
        public function get_laporan_by_user($id_user)
        {
            $q = $this->db->get_where('v_penilaian', array('id_user' => $id_user));
            return $q;
        }
        public function get_jawaban_by_aktivitas()
        {
            $q = $this->db->get_where('tbl_jawaban', array('id_user' => $id_user));
            return $q;
        }
        public function get_pdf_by_aktivitas($id_aktiv)
        {
            $q = $this->db->get_where('v_penilaian', array('id_aktivitas' => $id_aktiv));
            return $q;
        }
        public function get_print_by_aktivitas($id_aktiv)
        {
            $q = $this->db->get_where('v_penilaian', array('id_aktivitas' => $id_aktiv));
            return $q;
        }
        public function get_indiprint_by_aktivitas($id_aktiv)
        {
            $q = $this->db->get_where('tbl_indikator', array('id_aktivitas' => $id_aktiv));
            return $q;
        }



        public function join_indikator($id_aktiv) {
            $this->db->select('*');
            $this->db->from('tbl_indikator');
            $this->db->join('tbl_aktivitas','tbl_aktivitas.id_aktivitas=tbl_indikator.id_aktivitas');
            $this->db->join('tbl_tahapan','tbl_tahapan.id_tahapan=tbl_indikator.id_tahapan');
            $this->db->join('tbl_domain','tbl_domain.id_domain=tbl_indikator.id_domain');
            $this->db->join('tbl_audit','tbl_audit.id_audit=tbl_indikator.id_audit');
            $this->db->where($id_aktiv);
            $query = $this->db->get();
            return $query;
        }
            









        // public function get_a1d1_by_id()
        // {
        //     $id = $this->session->userdata('id');
        //     $q = $this->db->get_where('tbl_a1_d1', array('id_user' => $id));
        //     return $q;
        // }
        // public function get_a2d1_by_id()
        // {
        //     $id = $this->session->userdata('id');
        //     $q = $this->db->get_where('tbl_a2_d1', array('id_user' => $id));
        //     return $q;
        // }
        // public function get_a3d1_by_id()
        // {
        //     $id = $this->session->userdata('id');
        //     $q = $this->db->get_where('tbl_a3_d1', array('id_user' => $id));
        //     return $q;
        // }
        // public function get_coba()
        // {
        //     $id = $this->session->userdata('id');
        //     $q = $this->db->get_where('tbl_coba', array('id_user' => $id));
        //     return $q;
        // }

    }
?>
