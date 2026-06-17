<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UnitKerja extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
		//check_role(2);
        $this->load->helper('url'); // Load helper untuk base_url()
        $this->load->database();    // Load database
        $this->load->model('UnitKerja_model'); // Load model
		$this->load->library(['session', 'form_validation']);
    }

    public function index() {
    if (!$this->session->userdata('peg_user')) {
			redirect('LoginUser');
		}

	// Ambil ID unit kerja dari session pengguna yang login
    $username = $this->session->userdata('peg_user');

    // Pastikan username tidak kosong
    if (!empty($username)) {
        // Ambil usulan hanya untuk unit kerja ini
        $data['usulan'] = $this->UnitKerja_model->get_usulan_by_unit($username);
        $data['master_layanan'] = $this->UnitKerja_model->get_all_layanan();
        $data['profile'] = $this->db->get_where('master_pegawai', ['peg_user' => $username])->row();

        // Pastikan data tidak null
        $data['master_layanan'] = $data['master_layanan'] ?: [];
        $data['usulan'] = $data['usulan'] ?: [];
		
		// Hitung total usulan
        $data['total_usulan'] = count($data['usulan']);
		
		$data['master_pangkat'] = $this->UnitKerja_model->get_all_pangkat();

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
		$jabatan_list = $this->UnitKerja_model->get_all_jabatan();
		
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

        $this->load->view('unit_kerja', $data); // Menampilkan halaman form
		}
	}


public function autocomplete_nama() {
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json");

    $name = $this->input->get('term');
    $uker_id = $this->session->userdata('uker_id'); // ambil dari session

    if (!$name || !$uker_id) {
        echo json_encode([]);
        return;
    }

    $this->db->select('master_pegawai.peg_nama, master_pegawai.peg_nip, master_unit_kerja.uker_nama, master_unit_kerja.uker_id, master_pegawai.peg_uker');
    $this->db->from('master_pegawai');
    $this->db->join('master_unit_kerja', 'master_pegawai.peg_uker = master_unit_kerja.uker_id', 'left');
    $this->db->like('master_pegawai.peg_nama', $name);
    $this->db->where('master_pegawai.peg_uker', $uker_id); // filter berdasarkan unit kerja yang login
    $this->db->limit(10);
    $query = $this->db->get();

    $result = [];
    foreach ($query->result() as $row) {
        $result[] = [
            'label' => $row->peg_nama,
            'value' => $row->peg_nama,
            'nip' => $row->peg_nip,
            'uker' => $row->uker_nama,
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


public function store()
	{
    $this->form_validation->set_rules('trans_nama', 'Nama Lengkap', 'required');
    $this->form_validation->set_rules('trans_nip', 'NIP', 'required');
    $this->form_validation->set_rules('trans_uker_id', 'Unit Kerja', 'required');
    $this->form_validation->set_rules('trans_layanan_id', 'Jenis Usulan', 'required');

    if ($this->form_validation->run() === FALSE) {
        $this->session->set_flashdata('redirect_anchor', 'form-usulan');
        redirect('UnitKerja');
    } else {
        // Proses upload file
        $config['upload_path'] = FCPATH . 'uploads/';
        $config['allowed_types'] = 'pdf';
        $config['encrypt_name']  = TRUE; // Agar nama file unik

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('trans_url')) {
            // Jika gagal upload
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('UnitKerja');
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
            if ($this->UnitKerja_model->insert_usulan($data)) {
                $this->session->set_flashdata('redirect_anchor', 'menu-usulan');
            } else {
                $this->session->set_flashdata('redirect_anchor', 'form-usulan');
            }

            redirect('UnitKerja');
        }
		}
	}


	// public function update_status()
	// {
		// $trans_id = $this->input->post('trans_id');
		// $status = $this->input->post('trans_status_layanan');
		// $pic = $this->input->post('trans_pic_layanan');

		// log_message('error', "Debug update_status: trans_id=$trans_id, status=$status, pic=$pic");

		// if (!empty($trans_id)) {
			// $data = [
				// 'trans_status_layanan' => $status,
				// 'trans_pic_layanan' => $pic
			// ];

			// $this->UnitKerja_model->update_usulan($trans_id, $data);
			// echo json_encode(['message' => 'Status dan PIC berhasil diperbarui.']);
		// } else {
			// echo json_encode(['message' => 'Gagal memperbarui status dan PIC.']);
		// }
	// }

	
	// public function update_pic()
	// {
		// $trans_id = $this->input->post('trans_id');
		// $pic_name = $this->input->post('trans_pic_layanan');

		// log_message('error', "Debug update_pic: trans_id=$trans_id, pic_name=$pic_name"); // Tambahkan log

		// if (!empty($trans_id) && !empty($pic_name)) {
			// $this->db->where('trans_id', $trans_id);
			// $this->db->update('trans_layanan', ['trans_pic_layanan' => $pic_name]);

			// echo json_encode(['message' => 'PIC berhasil diperbarui!']);
		// } else {
			// echo json_encode(['message' => 'Gagal memperbarui PIC!']);
		// }
	// }
	
	public function approve($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Approve']);

		//echo json_encode(['message' => 'Usulan berhasil disetujui!']);
		return;
	}
	
	public function reject($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Decline']);

		//echo json_encode(['message' => 'Usulan ditolak!']);
		return;
	}
	
		public function waiting($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Waiting']);

		//echo json_encode(['message' => 'Usulan dalam antrian']);
		return;
	}
	
		public function progress($id)
	{
		$this->db->where('trans_id', $id);
		$this->db->update('trans_layanan', ['trans_status_layanan' => 'Progress']);

		//echo json_encode(['message' => 'Usulan dalam proses pengerjaan']);
		return;
	}
	
	public function updateStatus()
{
    $trans_id = $this->input->post('trans_id');
    $aksi = $this->input->post('aksi'); // Approve, Decline, etc.
    $pic = $this->input->post('trans_pic_layanan');

    if (!$trans_id || !$aksi) {
        $this->session->set_flashdata('redirect_anchor', 'kelola-usulan');
        redirect('UnitKerja');
    }

    $update_data = [
        'trans_status_layanan' => $aksi,
        'trans_pic_layanan' => $pic
    ];

    // Cek apakah ada file hasil usulan yang diupload
    if (!empty($_FILES['trans_hasil_usulan']['name'])) {
        $config['upload_path']   = FCPATH . 'uploads/';
        $config['allowed_types'] = 'pdf';
        $config['encrypt_name']  = FALSE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('trans_hasil_usulan')) {
            $upload_data = $this->upload->data();
            $file_url = base_url('uploads/' . $upload_data['file_name']);
            $update_data['trans_hasil_usulan'] = $file_url;
        } else {
            $this->session->set_flashdata('error', 'Upload gagal: ' . $this->upload->display_errors());
            redirect('UnitKerja');
        }
    }

    // Update ke database
    $this->db->where('trans_id', $trans_id);
    $this->db->update('trans_layanan', $update_data);

    $this->session->set_flashdata('redirect_anchor', 'kelola-usulan');
    redirect('UnitKerja');
}
}
?>