<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginUser extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('form_validation', 'session')); // Load form validation dan session
    }
    
    public function index()
    {
		if ($this->session->userdata('peg_user')) {
			$this->redirect_by_role();
		}
		
        $this->form_validation->set_rules('username', 'NIP', 'required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');
		
		if($this->form_validation->run() == false) {
			$data['title'] = 'Login Page';
			$this->load->view('login_user');
		} else {
			$this->login();
		}
		
    }
	
	public function login()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		
		$password_hash = md5($password);
		
		$this->db->select('peg_user, peg_pass, peg_user_akses, peg_uker, peg_nama, peg_tmpt_lahir, peg_tgl_lahir, peg_jk');
		$this->db->where('peg_user', $username);
		$query = $this->db->get('master_pegawai');
		
		$user = $query->row_array();
		
		if($user && $user['peg_pass'] === $password_hash) {
			$role = isset($user['role']) ? $user['role'] : 3;
			
			$userdata = [
                'peg_user' => $user['peg_user'],  // Store NIP
                'logged_in' => TRUE,
				'role' => $user['peg_user_akses'],
				'peg_pass' => $user['peg_pass'],
				'peg_nama' => $user['peg_nama'],
				'peg_jk' => $user['peg_jk'],
				'peg_tmpt_lahir' => $user['peg_tmpt_lahir'],
				'peg_tgl_lahir' => $user['peg_tgl_lahir'],
				'uker_id' => $user['peg_uker']
            ];
			$this->session->set_userdata($userdata);
			$this->redirect_by_role();
		} else {
			//echo "Incorrect Password!";
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Username atau Password salah!</div>');
			redirect('LoginUser');
		}
	}
	
	private function redirect_by_role() {
		$role = $this->session->userdata('role');
		switch ($role) {
			case 1:
				redirect('admin');
				break;
			case 2:
				redirect('UnitKerja');
				break;
			case 3:
				redirect('user');
				break;
			default:
				$this->logout();
				break;
		}
	}
	
	/* public function loginuker()
	{
		$username = $this->input->post('username1');
		$password = $this->input->post('password1');
		
		$this->db->where('uker_kode', $username);
		$query = $this->db->get('master_unit_kerja');
		
		$user = $query->row_array();
		
		if($user) {
			$userdata = [
                'uker_kode' => $user['uker_kode'],
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($userdata);
			
			redirect('UnitKerja');
		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Username atau Password salah!</div>');
			redirect('LoginUser');
		}
	} */

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(site_url('LoginUser'));
    }
}
?>