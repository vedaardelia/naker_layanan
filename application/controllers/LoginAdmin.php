<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginAdmin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form')); // Load helper URL dan form
        $this->load->library(array('form_validation', 'session')); // Load form validation dan session
    }
    
    public function index()
    {
        if ($this->session->userdata('username')) {
			redirect('admin');
		}
		
		$this->form_validation->set_rules('username', 'Kode Unit Kerja', 'required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');
		
		if($this->form_validation->run() == false) {
			$data['title'] = 'Login Page';
			$this->load->view('login_admin');
		} else {
			$this->loginadmin();
		}
    }
	
	public function loginadmin()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		
		$this->db->where('username', $username);
		$query = $this->db->get('master_admin');
		
		$user = $query->row_array();
		
		if($user) {
			$userdata = [
                'username' => $user['username'],  // Store NIP
                'logged_in' => TRUE  // Login flag
            ];
			$this->session->set_userdata($userdata);
			redirect('Admin');
		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Username atau Password salah!</div>');
			redirect('LoginAdmin');
		}

    }


    public function logout()
    {
        $this->session->unset_userdata('username');
		$this->session->unset_userdata('is_login');
		redirect('LoginAdmin');
    }
}
?>