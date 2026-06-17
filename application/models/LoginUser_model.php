<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginUser_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function login_pegawai($username, $password)
    {
        $query = $this->db->get_where('master_pegawai', array('peg_user' => $username));
        
        if ($query->num_rows() > 0) {
            $data_user = $query->row();
            
            if (!empty($data_user->peg_pass) && $data_user->peg_pass === md5($password)) {
                // Simpan session login pegawai
                $this->session->set_userdata(array(
                    'peg_nip'   => $data_user->peg_user,
                    'is_login'  => TRUE
                ));
                return TRUE;
            }
        }
        return FALSE;
    }

    public function login_uker($username, $password)
    {
        $query = $this->db->get_where('master_unit_kerja', array('uker_kode' => $username));
        
        if ($query->num_rows() > 0) {
            $data_user = $query->row();
            
            if (!empty($data_user->uker_pass) && $data_user->uker_pass === $password) { 
                // Simpan session login user
                $this->session->set_userdata(array(
                    'uker_kode' => $data_user->uker_kode,
                    'is_login'  => TRUE
                ));
                return TRUE;
            }
        }
        return FALSE;
    }
}
?>