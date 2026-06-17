<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginAdmin_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
	
    public function login_admin($username, $password)
    {
		$this->db->select("*");
		$this->db->from("master_admin");
		$this->db->where("username", $username);
		$query = $this->db->get();
		$user = $query->row();
	
	if (!empty($user)) {

      if (password_verify($password, $user->password)) {

          return array($user);

      } else {

          return FALSE;

			}

    } else {

       return FALSE;

		}
	}
}
?>