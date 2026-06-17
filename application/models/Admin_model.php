<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Fungsi untuk mengambil semua unit kerja
    public function get_all_unit_kerja()
    {
        return $this->db->get('master_unit_kerja')->result();
    }
	
	// mengambil unit kerja sesuai autocomplete
	public function get_unit_kerja_by_id($id)
	{
		return $this->db->get_where('master_unit_kerja', ['uker_id' => $id])->row();
	}

	
	// Fungsi untuk mengambil semua layanan (Jenis Usulan)
    public function get_all_layanan()
    {
        return $this->db->get('master_layanan')->result();
    }
	
	// Fungsi untuk mengambil semua usulan
   public function get_all_usulan()
	{
		$this->db->select('trans_layanan.*, master_unit_kerja.uker_nama, master_layanan.nama_layanan, trans_layanan.trans_status_layanan');
		$this->db->from('trans_layanan');
		$this->db->join('master_unit_kerja', 'trans_layanan.trans_uker_id = master_unit_kerja.uker_id', 'left');
		$this->db->join('master_layanan', 'trans_layanan.trans_layanan_id = master_layanan.id_layanan', 'left');
		return $this->db->get()->result();
	}
	
	// Fungsi untuk insert data usulan
    public function insert_usulan($data)
    {
        return $this->db->insert('trans_layanan', $data);
    }
	
	public function insert_file($file_url) {
        $data = array(
            'file_url' => $file_url
        );
        return $this->db->insert('trans_layanan', $data);
    }
	
	// Menghitung total usulan
    public function get_total_usulan()
    {
        return $this->db->count_all('trans_layanan');
    }

    // Menghitung jumlah usulan berdasarkan status
    public function get_usulan_by_status($status)
    {
        $this->db->where('trans_status_layanan', $status);
        return $this->db->count_all_results('trans_layanan');
    }
	
	public function hapus_usulan($trans_id) {
		$this->db->where('trans_id', $trans_id);
		return $this->db->delete('trans_layanan');
	}
	
	public function get_all_pangkat() {
        return $this->db->get('master_pangkat')->result();
    }
	
	public function get_all_jabatan() {
        //return $this->db->get('master_jabatan')->result();
		$query = $this->db->query("select jabatan_nama from master_jabatan group by 1");
		return $query->result();
    }
}
?>