<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin - Usulan Pegawai</title>
    <link href="<?php echo base_url(); ?>assets/css/admin.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/img/logo-disnaker.png" rel="icon">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <script>
        var baseUrlNama = "<?= site_url('Admin/autocomplete_nama'); ?>";
        var baseUrlPic = "<?= site_url('Admin/autocomplete_pic'); ?>";
        var baseUrlHapusUsulan = "<?= site_url('Admin/hapus_usulan'); ?>";
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- Load CSS & JS lainnya -->
    <script src="<?= base_url('assets/js/admin.js'); ?>"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</head>

<body>
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#" id="menu-landing">
                        <span class="icon">
                            <img name="logo-disnaker" src="<?php echo base_url() ?>assets/img/logo-disnaker.png">
                        </span>
                        <h2 class="title">Halaman Admin</h2>
                    </a>
                </li>
                <li>
                    <a href="#" id="menu-akun">
                        <span class="icon">
                            <ion-icon name="person-outline"></ion-icon>
                        </span>
                        <span class="title">Akun Saya</span>
                    </a>
                </li>
                <li>
                    <a href="#" id="menu-dashboard">
                        <span class="icon">
                            <ion-icon name="bar-chart-outline"></ion-icon>
                        </span>
                        <span class="title">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#" id="menu-form">
                        <span class="icon">
                            <ion-icon name="clipboard-outline"></ion-icon>
                        </span>
                        <span class="title">Form Usulan</span>
                    </a>
                </li>
                <li>
                    <a href="#" id="menu-kelola">
                        <span class="icon">
                            <ion-icon name="list-outline"></ion-icon>
                        </span>
                        <span class="title">Kelola Usulan</span>
                    </a>
                </li>
				<li>
				<a href="#" id="menu-hitung">
				<span class="icon">
				<ion-icon name="calculator-outline"></ion-icon>
				</span>
				<span class="title">Perhitungan Angka Kredit</span>
				</li>
                <li>
                    <a href="<?php echo site_url('LoginUser/logout'); ?>">
                        <span class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Log Out</span>
                    </a>
                </li>
            
            </ul>
        </div>

        <div class="main">
		<div class="topbar" id="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
            </div>
			
			
			<div class="landing" id="landing">
                <h1>Selamat Datang di Halaman Admin</h1>
                <p>Silakan pilih menu di navigasi untuk melanjutkan.</p>
            </div>

            <div class="cardBox" id="cardBox" style="display: none;">
                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $total_usulan; ?></div>
                        <div class="cardName">Total Usulan</div>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $belum_ditugaskan; ?></div>
                        <div class="cardName">Belum Ditugaskan</div>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $dikerjakan; ?></div>
                        <div class="cardName">Dikerjakan</div>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $disetujui; ?></div>
                        <div class="cardName">Disetujui</div>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $ditolak; ?></div>
                        <div class="cardName">Ditolak</div>
                    </div>
                </div>
            </div>

            <!-- Kelola Akun -->
            <div class="details" id="kelola-akun" style="display: none;">
                <div class="recentKelola">
                    <div class="cardHeader">
                        <h2>Informasi Akun</h2>
                    </div>
                    <form id="form-input">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="akun_nama" name="akun_nama" readonly
                                value="<?= htmlspecialchars($profile->peg_nama, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="nip">Nomor Induk Pegawai</label>
                            <input type="text" id="akun_nip" name="akun_nip" readonly
                                value="<?= htmlspecialchars($profile->peg_user, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="uker">Unit Kerja</label>
                            <input type="text" id="akun_uker" name="akun_uker" readonly
                                value="<?= htmlspecialchars($profile->uker_nama, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="uker">Jenis Kelamin</label>
                            <input type="text" id="akun_jk" name="akun_jk" readonly
                                value="<?= htmlspecialchars($profile->peg_jk, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="uker">Tempat Lahir</label>
                            <input type="text" id="akun_tmpt" name="akun_tmpt" readonly
                                value="<?= htmlspecialchars($profile->peg_tmpt_lahir, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="uker">Tanggal Lahir</label>
                            <input type="text" id="akun_tgl" name="akun_tgl" readonly
                                value="<?= htmlspecialchars($profile->peg_tgl_lahir, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form Usulan -->
            <div class="form-usulan" id="form-usulan" style="display:none;">
                <div class="recentForm">
                    <div class="cardHeader">
                        <h2>Form Usulan Kepegawaian</h2>
                    </div>
                    <form id="form-input" method="POST" action="<?php echo site_url('Admin/store'); ?>"
                        enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="input_nama" name="trans_nama" placeholder="Masukkan Nama..."
                                required>
                        </div>
						
                        <div class="form-group">
                            <label for="nip">Nomor Induk Pegawai</label>
                            <input type="text" id="input_nip" name="trans_nip" readonly value="<?= set_value('trans_nip')?>">
                        </div>

                        <div class="form-group">
                            <label for="uker">Unit Kerja</label>
                            <input type="text" id="input_uker" name="trans_uker_id" readonly
                                value="<?= set_value('trans_uker_id') ?>">
                            <input type="hidden" id="input_uker_id" name="trans_uker_id" required>
                        </div>

                        <div class="form-group">
                            <label for="jenis_usulan">Jenis Usulan</label>
                            <select id="jenis_usulan" name="trans_layanan_id" required>
                                <option value="">Pilih Jenis Usulan</option>
                                <?php foreach ($master_layanan as $l): ?>
                                    <option value="<?= htmlspecialchars($l->id_layanan, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= set_select('trans_layanan_id', $l->id_layanan); ?>>
                                        <?= htmlspecialchars($l->nama_layanan, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php echo form_error('trans_layanan_id', '<small class="text-danger">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="surat_usulan">Dokumen Pendukung (Surat Usulan)</label>
                            <input type="file" name="trans_url" id="surat_usulan" accept=".pdf" required
                                value="<?= set_value('trans_url') ?>">
                            <?php echo form_error('trans_url', '<small class="text-danger">', '</small>'); ?>
                        </div>

                        <button type="submit" class="submit-btn">Submit</button>
                    </form>
                </div>
            </div>


            <!-- Daftar Usulan User -->
            <div class="details" id="daftar-usulan" style="display: none;">
                <div class="recentOrders">
                    <div class="cardHeader" style="width:100%">
                        <h2>Daftar Usulan User</h2>
                    </div>
                    <table id="tabel-daftar-usulan" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Unit Kerja</th>
                                <th>Jenis Usulan</th>
                                <th>Surat Usulan</th>
                                <th>Status</th>
                                <th class="hidden-th" style="display: none;"></th>
                                <th>PIC</th>
                                <th>Hasil Usulan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; // Mulai nomor urut dari 1 ?>
                            <?php foreach ($usulan as $u): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($u->trans_nama, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($u->trans_nip, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= isset($u->uker_nama) ? $u->uker_nama : 'Tidak Diketahui'; ?></td>
                                    <!-- Menampilkan uker_nama -->
                                    <td><?= isset($u->nama_layanan) ? $u->nama_layanan : 'Tidak Diketahui'; ?></td>
                                    <td>
                                        <?php if (!empty($u->trans_url)): ?>
                                            <a href="<?= htmlspecialchars($u->trans_url, ENT_QUOTES, 'UTF-8') ?>"
                                                target="_blank">Lihat</a>
                                        <?php else: ?>
                                            Tidak Ada Bukti
                                        <?php endif; ?>
                                    </td>
                                    <td>
										<span class="status <?= strtolower(str_replace(' ', '', $u->trans_status_layanan)); ?>">
											<?= htmlspecialchars($u->trans_status_layanan, ENT_QUOTES, 'UTF-8'); ?>
										</span>
									</td>
                                    <td class="hidden-td" style="display: none;"><?= $u->trans_id; ?></td>
                                    <td>
                                        <?php
                                        $pic = isset($u->trans_pic_layanan) ? trim($u->trans_pic_layanan) : '';
                                        echo !empty($pic) ? htmlspecialchars($pic, ENT_QUOTES, 'UTF-8') : 'Belum Ada PIC';
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        $hasil = isset($u->trans_hasil_usulan) ? trim($u->trans_hasil_usulan) : '';
                                        if (!empty($hasil)) {
                                            echo '<a href="' . htmlspecialchars($hasil, ENT_QUOTES, 'UTF-8') . '" target="_blank">Lihat</a>';
                                        } else {
                                            echo 'Belum Ada Hasil Usulan';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>


            <!-- Kelola Usulan -->
            <div class="details" id="kelola-usulan" style="display: none;">
                <div class="recentKelola" id="kelola-usulan" style="width:100%">
                    <div class="cardHeader" style="width:100%">
                        <h2>Kelola Usulan User</h2>
                    </div>
					 <div id="notif" style="display: none; font-size: 14px; padding: 6px 10px; margin-bottom: 8px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;">
						Usulan berhasil dihapus.
					</div>

								<table id="tabel-kelola-usulan" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Unit Kerja</th>
                                <th>Jenis Usulan</th>
                                <th>Surat Usulan</th>
                                <th>Status</th>
                                <th class="hidden-th" style="display: none;"></th>
                                <th>PIC</th>
                                <th>Hasil Usulan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; // Mulai nomor urut dari 1 ?>
                            <?php foreach ($usulan as $u): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($u->trans_nama, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($u->trans_nip, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= isset($u->uker_nama) ? $u->uker_nama : 'Tidak Diketahui'; ?></td>
                                    <!-- Menampilkan uker_nama -->
                                    <td><?= isset($u->nama_layanan) ? $u->nama_layanan : 'Tidak Diketahui'; ?></td>
                                    <td>
                                        <?php if (!empty($u->trans_url)): ?>
                                            <a href="<?= htmlspecialchars($u->trans_url, ENT_QUOTES, 'UTF-8') ?>"
                                                target="_blank">Lihat</a>
                                        <?php else: ?>
                                            Tidak Ada Bukti
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status <?= strtolower(str_replace(' ', '', $u->trans_status_layanan)); ?>">
											<?= htmlspecialchars($u->trans_status_layanan, ENT_QUOTES, 'UTF-8'); ?>
										</span>
                                    </td>
                                    <td class="hidden-td" style="display: none;"><?= $u->trans_id; ?></td>
                                    <td>
                                        <?php
                                        $pic = isset($u->trans_pic_layanan) ? trim($u->trans_pic_layanan) : '';
                                        echo !empty($pic) ? htmlspecialchars($pic, ENT_QUOTES, 'UTF-8') : 'Belum Ada PIC';
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        $hasil = isset($u->trans_hasil_usulan) ? trim($u->trans_hasil_usulan) : '';
                                        if (!empty($hasil)) {
                                            echo '<a href="' . htmlspecialchars($hasil, ENT_QUOTES, 'UTF-8') . '" target="_blank">Lihat</a>';
                                        } else {
                                            echo 'Belum Ada Hasil Usulan';
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <button class="btn-edit"> <ion-icon name="create-outline"></ion-icon> </button>
										<button class="btn-delete" data-trans-id="<?= $u->trans_id; ?>">
											<ion-icon name="trash-outline"></ion-icon>
										</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
<!-- Perhitungan SKP -->
<div class="details" id="perhitungan" style="display: none;">
	<div class="formSKP" id="perhitungan">
    <div class="cardHeader">
        <h2>Form Satuan Kredit Pegawai</h2>
    </div>
    <form id="kreditForm">
        <div class="form-group">
            <label class="form-hitung-1">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" readonly value="<?= htmlspecialchars($profile->peg_nama, ENT_QUOTES, 'UTF-8'); ?>" readonly>
        </div>
        <div class="form-group">
            <label class="form-hitung-1">Golongan/Pangkat:</label>
            <select id="gol" class="pilihan-input" name="gol" required>
                <option value="">Pilih Golongan/Pangkat</option>
                <?php foreach ($master_pangkat as $p) : ?>
                    <option value="<?= htmlspecialchars($p->pangkat_gol, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($p->pangkat_gol, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-hitung-1">Jabatan:</label>
            <select id="jabatan" class="pilihan-input" name="jabatan" required>
                <option value="">Pilih Jabatan</option>
                <?php foreach ($master_jabatan as $j) : ?>
                    <option value="<?= htmlspecialchars($j->jabatan_nama, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($j->jabatan_nama, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-hitung-1">Angka Kredit:</label>
            <input type="number" id="ak" class="kotak-input" name="ak" min="0" placeholder="Masukkan Angka Kredit" required> 
        </div>
        <div class="form-group">
            <label class="form-hitung-1">Prediksi Predikat Kerja:</label>
            <select id="predikat" class="pilihan-input" name="predikat" required>
                <option value="">Pilih Predikat Kerja</option>
                <option value="Baik">Baik</option>
                <option value="Sangat Baik">Sangat Baik</option>
            </select>
        </div>
        <button type="button" class="submit-button" id="count">Hitung</button>
		</form>
		</div>
		</div>
        </div>
    </div>

    <div id="customModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Data</h2>
            <div id="modalDetail">
                <form id="aksi-input" method="POST" action="<?php echo site_url('Admin/updateStatus'); ?>"
                    enctype="multipart/form-data">
                    <input type="hidden" id="modalTransId" name="trans_id">
                    <div class="form-group-modal">
                        <label for="modalNama"><strong>Nama</strong></label>
                        <span id="modalNama" class="form-control" readonly></span>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalNip"><strong>NIP</strong></label>
                        <span id="modalNip" class="form-control" readonly></span>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalUker"><strong>Unit Kerja</strong></label>
                        <span id="modalUker" class="form-control" readonly></span>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalUsulan"><strong>Jenis Usulan</strong></label>
                        <span id="modalUsulan" class="form-control" readonly></span>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalBukti"><strong>Bukti</strong></label>
                        <span id="modalBukti" class="form-control" readonly></span>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalStatus"><strong>Status</strong></label>
                        <span id="modalStatus" class="form-control" readonly></span>
                    </div>
                    <div class="form-group-modal">
                        <label for="aksi"><strong>Ubah Status</strong></label>
                        <select id="aksi" name="aksi" class="form-control">
                            <option value="Disetujui" class="approve">Disetujui</option>
                            <option value="Ditolak" class="reject">Ditolak</option>
                            <option value="Belum Ditugaskan" class="waiting">Belum Ditugaskan</option>
                            <option value="Dikerjakan" class="progress">Dikerjakan</option>
                        </select>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalPIC"><strong>PIC</strong></label>
                        <input type="text" id="input_pic" name="trans_pic_layanan" class="form-control"
                            placeholder="Masukkan Nama...">
                    </div>
                    <div class="form-group-modal">
                        <label for="modalHasil"><strong>File Hasil</strong></label>
                        <input type="file" name="trans_hasil_usulan" id="hasil_usulan" accept=".pdf">
                        <?php echo form_error('trans_hasil_usulan', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    <div class="form-group-modal">
                        <input type="submit" value="Simpan" class="btn-submit">
                    </div>
                </form>
            </div>
        </div>
    </div>
	
	<!-- Modal Hasil Perhitungan -->
	<div id="modal-hasil-hitung" class="custom-modal" style="display:none;">
		<div class="custom-modal-content">
        <span class="close-button" onclick="closeModal()">&times;</span>
        <div id="result"></div>
		</div>
	</div>

    <!-- =========== Scripts =========  -->

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Add active link class
    let list = document.querySelectorAll(".navigation li");
    list.forEach(item => {
        // Hover effect
        item.addEventListener("mouseover", function () {
            list.forEach(el => el.classList.remove("hovered")); // Remove 'hovered' from all items
            this.classList.add("hovered"); // Add 'hovered' to the hovered item
        });

        item.addEventListener("mouseout", function () {
            this.classList.remove("hovered");
        });

        // Maintain active class on click
        item.addEventListener("click", function () {
            list.forEach(el => el.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // Menu Toggle
    let toggle = document.querySelector(".toggle");
    let navigation = document.querySelector(".navigation");
    let main = document.querySelector(".main");

    if (toggle) {
        toggle.onclick = function () {
            navigation.classList.toggle("active");
            main.classList.toggle("active");
        };
    }
});

function openModal(data) {
    // Mengisi data modal untuk usulan
    document.getElementById("modal_trans_id").value = data.trans_id;
    document.getElementById("modal_nama").value = data.trans_nama;
    document.getElementById("modal_nip").value = data.trans_nip;
    document.getElementById("modal_uker").value = data.uker_nama;
    document.getElementById("modal_layanan").value = data.trans_layanan_id;

    // Menampilkan modal hasil usulan
    document.getElementById("modal-hasil-usulan").style.display = "flex"; 
}

function closeModal() {
    // Menutup semua modal
    document.getElementById("modal-hasil-hitung").style.display = "none"; 
}

$(document).ready(function () {
    console.log("Document ready - JavaScript loaded");
    
    // Formula hitung SKP
    $(document).on("click", "#count", function() {
        hitungKredit();  
    });
    
function hitungKredit() {
    console.log("Function hitungKredit dipanggil");

    const nama = document.getElementById("nama") ? document.getElementById("nama").value : 
                $("#nama").length ? $("#nama").val() : "";
    const pangkatGolongan = document.getElementById("gol") ? document.getElementById("gol").value : 
                           $("#gol").length ? $("#gol").val() : "";
    const jabatan = document.getElementById("jabatan") ? document.getElementById("jabatan").value : 
                   $("#jabatan").length ? $("#jabatan").val() : "";
    const angkaKredit = document.getElementById("ak") ? parseFloat(document.getElementById("ak").value) || 0 : 
                       $("#ak").length ? parseFloat($("#ak").val()) || 0 : 0;
    const predikat = document.getElementById("predikat") ? document.getElementById("predikat").value : 
                    $("#predikat").length ? $("#predikat").val() : "";

    console.log("Data input:", {nama, pangkatGolongan, jabatan, angkaKredit, predikat});

    const now = new Date();
    const bulanKredit = now.getMonth() + 1; // Januari = 1
    const tahunKredit = now.getFullYear();

    if (!nama.trim() || !pangkatGolongan || !jabatan.trim() || isNaN(angkaKredit) || angkaKredit < 0 || !predikat) {
        alert("Harap isi semua data dengan benar!");
        console.log("Validasi gagal");
        return;
    }

    const targetKredit = {
        "III/a": 50, "III/b": 100, "III/c": 200, "III/d": 300,
        "IV/a": 400, "IV/b": 550, "IV/c": 700, "IV/d": 850, "IV/e": 1050
    };

    const poinPrediksi = { 
        "Sangat Baik": 18.75, 
        "Baik": 12 
    };

    const poinPerTahun = poinPrediksi[predikat];
    const pertumbuhanBulanan = poinPerTahun / 12;
    const targetKreditJabatan = targetKredit[pangkatGolongan];

    if (!targetKreditJabatan) {
        alert("Pangkat/Golongan tidak ditemukan dalam daftar target kredit.");
        return;
    }

    if (!poinPerTahun) {
        alert("Predikat kerja tidak valid.");
        return;
    }

    const totalKreditBaru = angkaKredit + (pertumbuhanBulanan * bulanKredit);
    const sisaKredit = Math.max(0, targetKreditJabatan - totalKreditBaru);

    let bulanNaik = sisaKredit > 0 ? Math.ceil(sisaKredit / pertumbuhanBulanan) : 0;

    let teksBulanNaik;
    if (sisaKredit <= 0) {
        teksBulanNaik = "Sudah memenuhi syarat";
    } else if (bulanNaik === 0) {
        teksBulanNaik = "Kurang dari 1 bulan lagi";
    } else {
        teksBulanNaik = `${bulanNaik} bulan lagi`;
    }

    const result = `
        <h2>Hasil Perhitungan</h2>
        <p><strong>Nama:</strong><br> ${nama}</p>
        <p><strong>Pangkat/Golongan:</strong><br> ${pangkatGolongan}</p>
        <p><strong>Jabatan:</strong><br> ${jabatan}</p>
        <p><strong>Angka Kredit Saat Ini:</strong><br> ${angkaKredit}</p>
        <p><strong>Target Angka Kredit:</strong><br> ${targetKreditJabatan}</p>
        <p><strong>Kekurangan Angka Kredit:</strong><br> ${sisaKredit.toFixed(2)}</p>
        <p><strong>Perkiraan Kenaikan Pangkat:</strong><br> ${teksBulanNaik}</p>
    `;

    console.log("Hasil perhitungan siap ditampilkan");
    showResult(result);
}


    function showResult(result) {
        console.log("Function showResult dipanggil");
        
        // Pastikan elemen modal ada
        const modalElement = document.getElementById("modal-hasil-hitung");
        const resultElement = document.getElementById("result");
        
        if (!modalElement) {
            console.error("Modal dengan ID 'modal-hasil-hitung' tidak ditemukan!");
            // Buat modal secara dinamis jika tidak ada
            return;
        }
        
        if (!resultElement) {
            console.error("Element dengan ID 'result' tidak ditemukan!");
            alert("Element result tidak ditemukan. Pastikan HTML modal sudah lengkap.");
            return;
        }
        
        // Isi konten dan tampilkan modal
        resultElement.innerHTML = result;
        modalElement.style.display = "flex";
        
        console.log("Modal berhasil ditampilkan");
    }

    // Event handler untuk menutup modal ketika klik di luar modal
    $(document).on('click', '#modal-hasil-hitung', function(event) {
        if (event.target.id === 'modal-hasil-hitung') {
            $("#modal-hasil-hitung").hide();
            console.log("Modal ditutup (klik di luar)");
        }
    });
    
    // Event listener untuk menu navigation - diperbaiki
    $(document).on("click", "#menu-hitung", function() {
        console.log("Menu hitung diklik");
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
        $("#kelola-usulan").hide();
        $("#cardBox").hide();
        // Tampilkan form perhitungan SKP
        $("#perhitungan").show();
        console.log("Form perhitungan ditampilkan");
    });
    
    $(document).on("click", "#menu-landing", function() {
        console.log("Menu landing diklik");
        // Sembunyikan semua elemen
        $("#perhitungan").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
        $("#kelola-usulan").hide();
        $("#cardBox").hide();
        // Tampilkan landing
        $("#landing").show();
        console.log("Landing ditampilkan");
    });
    
    $(document).on("click", "#menu-akun", function() {
        console.log("Menu akun diklik");
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#perhitungan").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
        $("#kelola-usulan").hide();
        $("#cardBox").hide();
        // Tampilkan kelola akun
        $("#kelola-akun").show();
        console.log("Kelola akun ditampilkan");
    });
    
    $(document).on("click", "#menu-dashboard", function() {
        console.log("Menu dashboard diklik");
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#perhitungan").hide();
        $("#kelola-usulan").hide();
        // Tampilkan daftar usulan dan cardBox
        $("#daftar-usulan").show();
        $("#cardBox").show();
        console.log("Dashboard ditampilkan");
    });
    
    $(document).on("click", "#menu-form", function() {
        console.log("Menu form diklik");
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#perhitungan").hide();
        $("#daftar-usulan").hide();
        $("#kelola-usulan").hide();
        $("#cardBox").hide();
        // Tampilkan form usulan
        $("#form-usulan").show();
        console.log("Form usulan ditampilkan");
    });
    
    $(document).on("click", "#menu-kelola", function() {
        console.log("Menu kelola diklik");
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
        $("#perhitungan").hide();
        // Tampilkan kelola usulan dan cardBox
        $("#kelola-usulan").show();
        $("#cardBox").show();
        console.log("Kelola usulan ditampilkan");
    });
	
	<?php if ($this->session->flashdata('redirect_anchor') == 'menu-kelola'): ?>
        // Tampilkan menu usulan dan sembunyikan yang lain
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
		$("#kelola-usulan").show();
        $("#perhitungan").hide();
        $("#topbar").show();
		$("#cardBox").show();
    <?php endif; ?>
    
    // Button Edit Usulan
    $(document).on('click', '.btn-edit', function () {
        let row = $(this).closest('tr');

        let id = row.find('td:eq(7)').text(); // Asumsi kolom pertama adalah ID
        let nama = row.find('td:eq(1)').text();
        let nip = row.find('td:eq(2)').text();
        let uker = row.find('td:eq(3)').text();
        let usulan = row.find('td:eq(4)').text();
        let bukti = row.find('td:eq(5)').find('a').length
            ? row.find('td:eq(5)').find('a').attr('href')
            : 'Tidak Ada Bukti';
        let status = row.find('td:eq(6)').text().trim();
        let pic = row.find('td:eq(8)').text();
        let hasil = row.find('td:eq(9)').text();

        // Isi modal
        $('#modalTransId').val(id);
        $('#modalNama').text(nama);
        $('#modalNip').text(nip);
        $('#modalUker').text(uker);
        $('#modalUsulan').text(usulan);
        $('#modalPIC').text(pic);
        if (bukti !== 'Tidak Ada Bukti') {
            $('#modalBukti').html(`<a href="${bukti}" target="_blank">Lihat</a>`);
        } else {
            $('#modalBukti').text('Tidak Ada Bukti');
        }
        $('#modalStatus').text(status);
        $('#modalHasil').text(hasil);

        $('#customModal').show();
    });
	
	// Button Hapus Usulan
	$(document).ready(function () {
    // Gunakan event delegation: delegasikan ke tbody
    $('#tabel-kelola-usulan tbody').on('click', '.btn-delete', function () {
        const button = $(this);
        const transId = button.data('trans-id');

        console.log("ID yang akan dihapus:", transId); // Debugging

        if (!transId) {
            alert("ID tidak ditemukan.");
            return;
        }

        if (confirm('Yakin ingin menghapus usulan ini?')) {
            $.ajax({
                url: baseUrlHapusUsulan, // pastikan variabel ini sudah didefinisikan
                type: 'POST',
                data: { trans_id: transId },
                dataType: 'json',
                success: function (response) {
                    console.log('Response:', response);
                    if (response.status === 'success') {
                        // ✅ Tampilkan notifikasi
                        $('#notif').stop(true, true).fadeIn().delay(2000).fadeOut();

                        // ✅ Hapus baris dari tabel
                        button.closest('tr').fadeOut(300, function () {
                            $(this).remove();
                        });
                    } else {
                        alert('Gagal menghapus usulan.');
                    }
                },
                error: function (xhr) {
                    console.error('Error:', xhr.responseText);
                    alert('Terjadi kesalahan saat menghapus.');
                }
            });
        }
    });
});


    // Klik luar modal
    $(window).click(function (event) {
        if (event.target.id === 'customModal') {
            $('#customModal').hide();
        }
    });

    console.log("Memulai inisialisasi DataTables...");

    // Inisialisasi DataTables dengan delay untuk memastikan tabel sudah ter-render
    setTimeout(function() {
        initDataTables();
    }, 500);

    function initDataTables() {
        const tableConfig = {
            paging: true,
            searching: true,
            ordering: true,
            lengthChange: true,
            info: true,
            responsive: true,
            autoWidth: false,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "→",
                    previous: "←"
                }
            }
        };

        // Cek dan inisialisasi tabel daftar usulan
        if ($("#tabel-daftar-usulan").length > 0 && !$.fn.DataTable.isDataTable('#tabel-daftar-usulan')) {
            try {
                $("#tabel-daftar-usulan").DataTable(tableConfig);
                console.log("✅ DataTables berhasil diterapkan pada #tabel-daftar-usulan.");
            } catch (error) {
                console.error("❌ Error inisialisasi DataTables untuk #tabel-daftar-usulan:", error);
            }
        } else if ($("#tabel-daftar-usulan").length === 0) {
            console.warn("⚠️ Tabel #tabel-daftar-usulan tidak ditemukan.");
        }

        // Cek dan inisialisasi tabel kelola usulan
        if ($("#tabel-kelola-usulan").length > 0 && !$.fn.DataTable.isDataTable('#tabel-kelola-usulan')) {
            try {
                $("#tabel-kelola-usulan").DataTable(tableConfig);
                console.log("✅ DataTables berhasil diterapkan pada #tabel-kelola-usulan.");
            } catch (error) {
                console.error("❌ Error inisialisasi DataTables untuk #tabel-kelola-usulan:", error);
            }
        } else if ($("#tabel-kelola-usulan").length === 0) {
            console.warn("⚠️ Tabel #tabel-kelola-usulan tidak ditemukan.");
        }
    }
    
    // Autocomplete untuk input nama
    if (typeof baseUrlNama !== 'undefined') {
        $("#input_nama").autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: baseUrlNama,
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term },
                    success: function (data) {
                        response(data);
                    },
                    error: function (xhr, status, error) {
                        console.error("Error fetching data:", xhr.status, error);
                    }
                });
            },
            minLength: 2,
            select: function (event, ui) {
                $("#input_nama").val(ui.item.value);
                $("#input_nip").val(ui.item.nip);
                $("#input_uker").val(ui.item.uker);
                $("#input_uker_id").val(ui.item.uker_id);
                return false;
            }
        }).autocomplete("instance")._renderItem = function (ul, item) {
            return $("<li>")
                .append("<div>" + item.label + "</div>")
                .appendTo(ul);
        };
    } else {
        console.warn("baseUrlNama tidak didefinisikan - autocomplete nama tidak aktif");
    }

    // Autocomplete untuk input PIC
    if (typeof baseUrlPic !== 'undefined') {
        $("#input_pic").autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: baseUrlPic,
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term },
                    success: function (data) {
                        response(data);
                    },
                    error: function (xhr, status, error) {
                        console.error("Error fetching data:", xhr.status, error);
                    }
                });
            },
            minLength: 2,
            appendTo: "#customModal",
            select: function (event, ui) {
                $("#input_pic").val(ui.item.value);
                return false;
            }
        }).autocomplete("instance")._renderItem = function (ul, item) {
            return $("<li>")
                .append("<div>" + item.label + "</div>")
                .appendTo(ul);
        };
    } else {
        console.warn("baseUrlPic tidak didefinisikan - autocomplete PIC tidak aktif");
    }

    
    
    console.log("Semua event handler telah diinisialisasi");
});
</script>

    <style>
        :root {
            --blue: #191970;
            --white: #fff;
            --gray: #555;
            --black1: #222;
            --black2: #999;
            --orange: #ff6500;
            --yellow: #fff44f;
        }

        .form-usulan {
            position: relative;
            width: 100%;
            padding: 20px;
            /* margin-top: 10px; */
        }

        .form-usulan .recentForm {
            position: relative;
            display: grid;
            min-height: 600px;
            background: var(--white);
            padding: 20px;
            box-shadow: 0 7px 25px rgba(0, 0, 0, 0.08);
            border-radius: 20px;
        }

        .form-usulan .cardHeader {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: var(--black1);
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--gray);
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }

        .form-group input:focus {
            border-color: var(--orange);
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--gray);
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
            background-color: white;
            appearance: none;
            /* Menghilangkan default dropdown style pada beberapa browser */
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        .form-group select:focus {
            border-color: var(--orange);
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .submit-btn {
            width: 100%;
            padding: 10px;
            background: var(--orange);
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background: var(--yellow);
        }

        .form-group input[type="file"] {
            border: none;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-group input[type="file"]::file-selector-button {
            background: var(--blue);
            color: var(--white);
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .form-group input[type="file"]::file-selector-button:hover {
            background: var(--orange);
        }
		
		#result {
	align-items: center;
	padding-top: 25px;
	padding-bottom: 25px;
	justify-content: center;
	text-align: center;
}

#result h2 {
	padding-bottom: 20px;
	font-size: 30px;
}

#result p {
	padding-bottom: 10px;
	font-size: 18px;
}

.submit-button {
                background-color: #FF6500;
                color: white;
                padding: 10px 15px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px;
                width: 97%;
				margin-top: 5px;
               }

.submit-button:hover {
                background-color: #fff44f
				}
.custom-modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.6);
    justify-content: center;
    align-items: center;
	animation: fadeIn 0.4s ease-in-out;
}

.custom-modal-content {
    background: #fff;
    padding: 25px;
    width: 90%;
    max-width: 500px;
    border-radius: 10px;
    position: relative;
}

.close-button {
    position: absolute;
    top: 8px; right: 15px;
    font-size: 22px;
    cursor: pointer;
}
    </style>
</body>

</html>