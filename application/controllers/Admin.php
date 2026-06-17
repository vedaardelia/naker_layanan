<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
		//check_role(1);
        $this->load->helper('url'); // Load helper untuk base_url()
        $this->load->database();    // Load database
        $this->load->model('Admin_model'); // Load model
    }

    public function index()
    {
        // Cek apakah pengguna sudah login
        if (!$this->session->userdata('peg_user')) {
            redirect('LoginUser');
        }

        $username = $this->session->userdata('peg_user');

        // Ambil data usulan berdasarkan unit kerja pengguna
        $data['master_unit_kerja'] = $this->Admin_model->get_all_unit_kerja();
        $data['master_layanan'] = $this->Admin_model->get_all_layanan();
        $data['usulan'] = $this->Admin_model->get_all_usulan();
		$data['profile'] = $this->db->get_where('master_pegawai', ['peg_user' => $username])->row();


        // Hitung total usulan
        $data['total_usulan'] = count($data['usulan']);
		
		$data['master_pangkat'] = $this->Admin_model->get_all_pangkat();

        // Inisialisasi variabel status
        $belum_ditugaskan = 0;
		$dikerjakan = 0;
        $disetujui = 0;
        $ditolak = 0;

        // Hitung jumlah usulan berdasarkan status
        foreach ($data['usulan'] as $usulan) {
            switch ($usulan->trans_status_layanan) {
                case 'Belum Ditugaskan':
                    $belum_ditugaskan++;
                    break;
				case 'Dikerjakan':
                    $dikerjakan++;
                    break;
                case 'Disetujui':
                    $disetujui++;
                    break;
                case 'Ditolak':
                    $ditolak++;
                    break;
            }
        }

        // Masukkan data jumlah status ke dalam array data
        $data['belum_ditugaskan'] = $belum_ditugaskan;
		$data['dikerjakan'] = $dikerjakan;
        $data['disetujui'] = $disetujui;
        $data['ditolak'] = $ditolak;

        // Pastikan tidak ada nilai NULL yang dikirim ke view
        foreach ($data['usulan'] as &$usulan) {
            $usulan->uker_nama = $usulan->uker_nama ?? 'Tidak Diketahui';
        }
		
				$jabatan_list = $this->Admin_model->get_all_jabatan();
		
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
		
		// Ambil profil dengan JOIN agar nama unit kerja tampil
        $this->db->select('master_pegawai.*, master_unit_kerja.uker_nama');
        $this->db->from('master_pegawai');
        $this->db->join('master_unit_kerja', 'master_pegawai.peg_uker = master_unit_kerja.uker_id', 'left');
        $this->db->where('master_pegawai.peg_user', $username);
        $data['profile'] = $this->db->get()->row();

        $this->load->view('admin', $data); // Menampilkan halaman admin dengan data
    }
	
	// Fungsi Autocomplete Nama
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
	
	public function autocomplete_pic() {
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json");

		$name = $this->input->get('term');

		if (!$name) {
			echo json_encode([]);
			return;
		}
		
		$this->db->select('pic_nama');
		$this->db->from('master_pic');
		$this->db->like('pic_nama', $name);
		$this->db->limit(10);
		$query = $this->db->get();

    $result = [];
    foreach ($query->result() as $row) {
        $result[] = [
            'label' => $row->pic_nama, // Yang ditampilkan di dropdown
            'value' => $row->pic_nama, // Nama yang dimasukkan ke input
        ];
	}

    echo json_encode($result);
	}

	//Input Usulan Pegawai
	public function store()
	{
    $this->form_validation->set_rules('trans_nama', 'Nama Lengkap', 'required');
    $this->form_validation->set_rules('trans_nip', 'NIP', 'required');
    $this->form_validation->set_rules('trans_uker_id', 'Unit Kerja', 'required');
    $this->form_validation->set_rules('trans_layanan_id', 'Jenis Usulan', 'required');

    if ($this->form_validation->run() === FALSE) {
        $this->session->set_flashdata('redirect_anchor', 'form-usulan');
        redirect('Admin');
    } else {
        // Proses upload file
        $config['upload_path'] = FCPATH . 'uploads/';
        $config['allowed_types'] = 'pdf';
        $config['encrypt_name']  = FALSE; // Agar nama file unik

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('trans_url')) {
            // Jika gagal upload
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('Admin');
        } else {
            // Jika upload berhasil
            $upload_data = $this->upload->data();
            $file_url = base_url('uploads/' . $upload_data['file_name']);

            // Ambil data dari form + file
            $data = [
                'trans_nama' => $this->input->post('trans_nama'),
                'trans_nip' => preg_replace('/\s+/', '', $this->input->post('trans_nip')),
                'trans_uker_id' => $this->input->post('trans_uker_id'),
                'trans_layanan_id' => $this->input->post('trans_layanan_id'),
                'trans_status_layanan' => 'Belum Ditugaskan',
                'trans_url' => $file_url
            ];

            // Simpan data ke database
            if ($this->Admin_model->insert_usulan($data)) {
                $this->session->set_flashdata('redirect_anchor', 'menu-kelola');
            } else {
                $this->session->set_flashdata('redirect_anchor', 'form-usulan');
            }

            redirect('Admin');
        }
		}
	}
	public function approve($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Disetujui']);

		//echo json_encode(['message' => 'Usulan berhasil disetujui!']);
		return;
	}
	
	public function reject($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Ditolak']);

		//echo json_encode(['message' => 'Usulan ditolak!']);
		return;
	}
	
		public function waiting($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Belum Ditugaskan']);

		//echo json_encode(['message' => 'Usulan dalam antrian']);
		return;
	}
	
		public function progress($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Dikerjakan']);

		//echo json_encode(['message' => 'Usulan dalam proses pengerjaan']);
		return;
	}
	
	public function updateStatus()
{
    $trans_id = $this->input->post('trans_id');
    $aksi = $this->input->post('aksi'); // Approve, Decline, etc.
    $pic = $this->input->post('trans_pic_layanan');

    if (!$trans_id || !$aksi) {
        $this->session->set_flashdata('redirect_anchor', 'menu-kelola');
        redirect('Admin');
    }

    $update_data = [
        'trans_status_layanan' => $aksi,
        'trans_pic_layanan' => $pic
    ];

    // Cek apakah ada file hasil usulan yang diupload
    if (!empty($_FILES['trans_hasil_usulan']['name'])) {
        $config['upload_path']   = FCPATH . 'uploads/';
        $config['allowed_types'] = 'pdf';
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('trans_hasil_usulan')) {
            $upload_data = $this->upload->data();
            $file_url = base_url('uploads/' . $upload_data['file_name']);
            $update_data['trans_hasil_usulan'] = $file_url;
        } else {
            $this->session->set_flashdata('error', 'Upload gagal: ' . $this->upload->display_errors());
            redirect('Admin');
        }
    }

    // Update ke database
    $this->db->where('trans_id', $trans_id);
    $this->db->update('trans_layanan', $update_data);

    $this->session->set_flashdata('redirect_anchor', 'menu-kelola');
    redirect('Admin');
}

public function hapus_usulan() {
    $trans_id = $this->input->post('trans_id');

    // Debug
    if (!$trans_id) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'trans_id kosong']);
        return;
    }

    if ($this->Admin_model->hapus_usulan($trans_id)) {
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus di database']);
    }
}


}
?>