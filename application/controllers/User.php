<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); // Load helper untuk base_url()
        $this->load->database();    // Load database
        $this->load->model('User_model'); // Load model
		$this->load->library('session');
		
    }

    public function index()
    {
        if (!$this->session->userdata('peg_user')) {
            redirect('LoginUser');
        }
    
        // Ambil NIP dari session user yang sedang login
        $username = $this->session->userdata('peg_user');
    
        // Ambil data layanan dan unit kerja
        $data['master_layanan'] = $this->User_model->get_all_layanan();
        $data['master_unit_kerja'] = $this->User_model->get_all_unit_kerja();
        
        // Ambil data usulan berdasarkan user yang sedang login
        $data['usulan'] = $this->User_model->get_usulan_by_user($username);
		
		$data['master_pangkat'] = $this->User_model->get_all_pangkat();
        
        // Pastikan `$data['usulan']` tidak null sebelum iterasi
        if (!is_array($data['usulan'])) {
            $data['usulan'] = [];
        }
    
        foreach ($data['usulan'] as &$usulan) {
            $usulan->uker_nama = $usulan->uker_nama ?? 'Tidak Diketahui';
        }
		$jabatan_list = $this->User_model->get_all_jabatan();
		
		 // Cek apakah data ada, jika kosong, beri array kosong
        if (!$jabatan_list) {
            $jabatan_list = [];
        }
		
		// Hapus duplikasi berdasarkan jabatan_nama
    $unique_jabatan = [];
    foreach ($jabatan_list as $j) {
        if (!isset($unique_jabatan[$j->jabatan_nama])) {
            $unique_jabatan[$j->jabatan_nama] = $j;
        }
    }
	
	// Kirim data ke view
        $data['master_jabatan'] = array_values($unique_jabatan);

		$data['hasil'] = null; // Set default hasil sebagai null
		
		
        // Ambil profil dengan JOIN agar nama unit kerja tampil
        $this->db->select('master_pegawai.*, master_unit_kerja.uker_nama');
        $this->db->from('master_pegawai');
        $this->db->join('master_unit_kerja', 'master_pegawai.peg_uker = master_unit_kerja.uker_id', 'left');
        $this->db->where('master_pegawai.peg_user', $username);
        $data['profile'] = $this->db->get()->row();
    
        $this->load->view('user', $data);
		
		
    }
	
	// private function update_profile()
	// {
		// $username = $this->session->userdata('peg_user');

		// $data = [
			// 'peg_nama' => $this->input->post('trans_nama'),
			// 'peg_uker' => $this->input->post('trans_uker_id')
		// ];

		// $this->db->where('peg_user', $username);
		// $this->db->update('master_pegawai', $data);

		// $this->session->set_flashdata('message', '<div class="alert alert-success">Profile berhasil diupdate!</div>');
		// redirect('User');  // balik ke halaman profile
	// }


	
	public function autocomplete_nama() {
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json");

		$name = $this->input->get('term');

		if (!$name) {
			echo json_encode([]);
			return;
		}

		// Query dengan JOIN untuk mendapatkan nama unit kerja
		$this->db->select('master_pegawai.peg_nama, master_pegawai.peg_nip, master_unit_kerja.uker_nama, master_unit_kerja.uker_id, master_pegawai.peg_uker');
		$this->db->from('master_pegawai');
		$this->db->join('master_unit_kerja', 'master_pegawai.peg_uker = master_unit_kerja.uker_id', 'left');
		$this->db->like('master_pegawai.peg_nama', $name);
		$this->db->limit(10);
		$query = $this->db->get();

    $result = [];
    foreach ($query->result() as $row) {
        $result[] = [
            'label' => $row->peg_nama, // Yang ditampilkan di dropdown
            'value' => $row->peg_nama, // Nama yang dimasukkan ke input
            'nip' => $row->peg_nip, // Data tambahan untuk input NIP
            'uker' => $row->uker_nama, // Nama unit kerja, bukan ID
			'uker_id' => $row->uker_id
        ];
	}

    echo json_encode($result);
	}

    // Simpan Usulan ke Database
    public function store()
    {
        $this->form_validation->set_rules('trans_nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('trans_nip', 'NIP', 'required');
        $this->form_validation->set_rules('trans_uker_id', 'Unit Kerja', 'required'); // Pastikan ID Unit Kerja dikirim
        $this->form_validation->set_rules('trans_layanan_id', 'Jenis Usulan', 'required');
    
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('redirect_anchor', 'form-usulan');
            redirect('User');
        } else {
            // Ambil ID Unit Kerja dari form
            $uker_id = $this->input->post('trans_uker_id');
            
            // Debugging untuk memastikan ID unit kerja tidak null
            if (empty($uker_id)) {
                die("Error: ID Unit Kerja tidak terkirim!");
            }
    
            // Proses upload file
            $config['upload_path'] = FCPATH . 'uploads/';
            $config['allowed_types'] = 'pdf';
            $config['encrypt_name']  = TRUE; // Agar nama file unik
    
            $this->load->library('upload', $config);
    
            if (!$this->upload->do_upload('trans_url')) {
                // Jika gagal upload
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('User');
            } else {
                // Jika upload berhasil
                $upload_data = $this->upload->data();
                $file_url = base_url('uploads/' . $upload_data['file_name']);
    
                // Ambil data dari form + file
                $data = [
                    'trans_nama' => $this->input->post('trans_nama'),
                    'trans_nip' => $this->input->post('trans_nip'),
                    'trans_uker_id' => $uker_id, // Pastikan ID Unit Kerja tersimpan
                    'trans_layanan_id' => $this->input->post('trans_layanan_id'),
                    'trans_status_layanan' => 'Belum Ditugaskan',
                    'trans_url' => $file_url,
                ];
    
                // Simpan data ke database
                if ($this->User_model->insert_usulan($data)) {
                    $this->session->set_flashdata('redirect_anchor', 'menu-usulan');
                } else {
                    $this->session->set_flashdata('redirect_anchor', 'form-usulan');
                }
    
                redirect('User');
            }
        }
    }
public function update_usulan()
{
    $id = $this->input->post('trans_id');
    $layanan_id = $this->input->post('trans_layanan_id');

    $data = ['trans_layanan_id' => $layanan_id];

    // Jika file diunggah
    if (!empty($_FILES['trans_url']['name'])) {
        $config['upload_path'] = FCPATH . 'uploads/';
        $config['allowed_types'] = 'pdf';
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('trans_url')) {
            $upload_data = $this->upload->data();
            $data['trans_url'] = base_url('uploads/' . $upload_data['file_name']);
        }
    }

    $this->db->where('trans_id', $id);
    $this->db->update('trans_layanan', $data);

    redirect('User');
}
}
?>