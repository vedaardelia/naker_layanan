<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman User - Usulan Pegawai</title>
	<!-- CSS -->
    <link href="<?php echo base_url();?>assets/css/user.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo base_url();?>assets/img/logo-disnaker.png" rel="icon">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    
	<script>
    var baseUrl = "<?= site_url('User/autocomplete_nama'); ?>"; // Gunakan site_url()
	</script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <!-- Load CSS & JS lainnya -->
    <script src="<?= base_url('assets/js/user.js'); ?>"></script>
	<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</head>
<body>
    <!-- =============== Navigation ================ -->
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#" id="menu-landing">
                        <span class="icon">
                            <img name="logo-disnaker" src="<?php echo base_url()?>assets/img/logo-disnaker.png"></img>
                        </span>
                        <h2 class="title">Halaman User</h2>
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
                    <a href="#" id="menu-form-usulan">
                        <span class="icon">
                            <ion-icon name="clipboard-outline"></ion-icon>
                        </span>
                        <span class="title">Form Usulan</span>
                    </a>
                </li>
                <li>
                    <a href="#" id="menu-usulan">
                        <span class="icon">
                            <ion-icon name="list-outline"></ion-icon>
                        </span>
                        <span class="title">Usulan Saya</span>
                    </a>
                </li>
				<li>
				<a href="#" id="menu-hitung">
				<span class="icon">
				<ion-icon name="calculator-outline"></ion-icon>
				</span>
				<span class="title">Perhitungan SKP</span>
				</li>
                <li>
                    <a href="<?php echo site_url('LoginUser/logout');?>">
                        <span class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Log Out</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- ========================= Halaman Selamat Datang ==================== -->
        <div class="main">
			<div class="topbar" id="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
            </div>
			
			
			<div class="landing" id="landing">
                <h1>Selamat Datang di Halaman User</h1>
                <p>Silakan pilih menu di navigasi untuk melanjutkan.</p>
            </div>
			
			<div class="details" id="kelola-akun" style="display: none;">
                <div class="recentKelola">
                    <div class="cardHeader">
                        <h2>Informasi Akun</h2>
                    </div>
					<form id="form-input">
					<div class="form-group">
						<label for="nama">Nama Lengkap</label>
						<input type="text" id="akun_nama" name="akun_nama" readonly value="<?= htmlspecialchars ($profile->peg_nama, ENT_QUOTES, 'UTF-8'); ?>" readonly>
					</div>
					<div class="form-group">
						<label for="nip">Nomor Induk Pegawai</label>
						<input type="text" id="akun_nip" name="akun_nip" readonly value="<?= htmlspecialchars ($profile->peg_user, ENT_QUOTES, 'UTF-8'); ?>">
					</div>
					<div class="form-group">
						<label for="uker">Unit Kerja</label>
						<input type="text" id="akun_uker" name="akun_uker" readonly value="<?= htmlspecialchars ($profile->uker_nama, ENT_QUOTES, 'UTF-8'); ?>">
					</div>
					<div class="form-group">
						<label for="uker">Jenis Kelamin</label>
						<input type="text" id="akun_jk" name="akun_jk" readonly value="<?= htmlspecialchars ($profile->peg_jk, ENT_QUOTES, 'UTF-8'); ?>">
					</div>
					<div class="form-group">
						<label for="uker">Tempat Lahir</label>
						<input type="text" id="akun_tmpt" name="akun_tmpt" readonly value="<?= htmlspecialchars ($profile->peg_tmpt_lahir, ENT_QUOTES, 'UTF-8'); ?>">
					</div>
					<div class="form-group">
						<label for="uker">Tanggal Lahir</label>
						<input type="text" id="akun_tgl" name="akun_tgl" readonly value="<?= htmlspecialchars ($profile->peg_tgl_lahir, ENT_QUOTES, 'UTF-8'); ?>">
					</div>
					</form>
                </div>
            </div>
			
	<!-- Form Usulan -->
	<div class="form-usulan" id="form-usulan" style="display: none;">
        <div class="recentForm" id="form-usulan">
            <div class="cardHeader">
                <h2>Form Usulan Kepegawaian</h2>
            </div>
            <form id="form-input" method="POST" action="<?php echo site_url('User/store'); ?>" enctype="multipart/form-data">
                    <div class="form-group">
						<label for="nama">Nama Lengkap</label>
						<input type="text" id="input_nama" name="trans_nama" readonly value="<?= htmlspecialchars ($profile->peg_nama, ENT_QUOTES, 'UTF-8'); ?>" readonly>
					</div>
					<div class="form-group">
						<label for="nip">Nomor Induk Pegawai</label>
						<input type="text" id="input_nip" name="trans_nip" readonly value="<?= htmlspecialchars ($profile->peg_user, ENT_QUOTES, 'UTF-8'); ?>">
					</div>
					<div class="form-group">
						<label for="uker">Unit Kerja</label>
						<input type="text" id="input_uker" name="trans_uker_id" readonly value="<?= htmlspecialchars ($profile->uker_nama, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" id="input_uker_id" name="trans_uker_id" value="<?= htmlspecialchars($profile->peg_uker, ENT_QUOTES, 'UTF-8'); ?>">
					</div>

                <div class="form-group">
                    <label for="jenis_usulan">Jenis Usulan</label>
                    <select id="jenis_usulan" name="trans_layanan_id" required>
                        <option value="">Pilih Jenis Usulan</option>
                        <?php foreach ($master_layanan as $l) : ?>
                            <option value="<?= htmlspecialchars($l->id_layanan, ENT_QUOTES, 'UTF-8') ?>" <?= set_select('trans_layanan_id', $l->id_layanan); ?>>
                                <?= htmlspecialchars($l->nama_layanan, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php echo form_error('trans_layanan_id', '<small class="text-danger">', '</small>'); ?>
                </div>

                <div class="form-group">
                    <label for="surat_usulan">Surat Usulan</label>
					<input type="file" name="trans_url" id="surat_usulan" accept=".pdf" required value="<?= set_value('trans_url') ?>">
                    <?php echo form_error('trans_url', '<small class="text-danger">', '</small>'); ?>
                </div>

                <button type="submit" class="submit-btn">Submit</button>
            </form>
        </div>
    </div>
	
    <!-- ================ Tabel Usulan User ================= -->
    <div class="details" id="daftar-usulan" style="display: none;">
		<div class="recentOrders" id="daftar-usulan">
        <div class="cardHeader">
            <h2>Daftar Usulan User</h2>
        </div>
		<?php if (empty($usulan)) : ?>
			<p>Belum ada usulan yang diajukan.</p>
		<?php else : ?>
			<table id="tabel-daftar-usulan" class="display">
				<thead>
					<tr>
						<td>ID</td>
						<td>Nama</td>
						<td>NIP</td>
						<td>Unit Kerja</td>
						<td>Jenis Usulan</td>
						<td>Surat Usulan</td>
						<td>Status</td>
						<td>PIC</td>
						<td>Hasil Usulan</td>
						<td>Edit File</td>
					</tr>
				</thead>
				<tbody>
					<?php $no = 1; ?>
					<?php foreach ($usulan as $u) : ?>
						<tr>
							<td><?= $no++; ?></td>
							<td><?= htmlspecialchars($u->trans_nama, ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?= htmlspecialchars($u->trans_nip, ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?= htmlspecialchars($u->uker_nama, ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?= htmlspecialchars($u->nama_layanan, ENT_QUOTES, 'UTF-8'); ?></td>
							<td>
							<?php if (!empty($u->trans_url)): ?>
							<a href="<?= htmlspecialchars($u->trans_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank">Lihat</a>
							<?php else: ?>
							Tidak Ada Bukti
							<?php endif; ?>
							</td>
							<td>
								<span class="status <?= strtolower(str_replace(' ', '', $u->trans_status_layanan)); ?>">
								<?= htmlspecialchars($u->trans_status_layanan, ENT_QUOTES, 'UTF-8'); ?>
								</span>
							</td>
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
							 <?php if ($u->trans_status_layanan == 'Belum Ditugaskan') : ?>
								<button class="btn-edit" onclick='openModal(<?= json_encode($u); ?>)'>
									<ion-icon name="create-outline"></ion-icon>
								</button>
							<?php else : ?>
								<span class="text-muted">
								Usulan sudah tidak dapat diubah
								</span>
							<?php endif ?>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<?php endif; ?>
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
            <input type="text" id="input_nama" name="trans_nama" readonly value="<?= htmlspecialchars($profile->peg_nama, ENT_QUOTES, 'UTF-8'); ?>" readonly>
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
        <button type="button" class="submit-button" id="hitung">Hitung</button>
		</form>
		</div>
		</div>
		</div>
    </div>
	
    <!-- Modal Hasil Usulan -->
	<div id="modal-hasil-usulan" class="custom-modal">
		<div class="custom-modal-content">
        <span class="close-button" onclick="closeModal()">&times;</span>
        <form id="form-edit-usulan" method="POST" action="<?= site_url('User/update_usulan'); ?>" enctype="multipart/form-data">
            <input type="hidden" name="trans_id" id="modal_trans_id">

            <div class="form-group">
                <label>Nama</label>
                <input type="text" id="modal_nama" readonly>
            </div>
            <div class="form-group">
                <label>NIP</label>
                <input type="text" id="modal_nip" readonly>
            </div>
            <div class="form-group">
                <label>Unit Kerja</label>
                <input type="text" id="modal_uker" readonly>
            </div>
            <div class="form-group">
                <label>Jenis Usulan</label>
                <select name="trans_layanan_id" id="modal_layanan" required>
                    <option value="">Pilih Jenis Usulan</option>
                    <?php foreach ($master_layanan as $l) : ?>
                        <option value="<?= $l->id_layanan ?>"><?= $l->nama_layanan ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Surat Usulan (PDF)</label>
                <input type="file" name="trans_url" accept=".pdf">
            </div>
            <button type="submit" class="submit-btn">Simpan Perubahan</button>
        </form>
		</div>
	</div>
	
	    <!-- Modal Hasil Perhitungan -->
	<div id="modal-hasil-hitung" class="custom-modal" style="display:none;">
		<div class="custom-modal-content">
        <span class="close-button" onclick="closeModal()">&times;</span>
        <div id="result"></div>
		</div>
	</div>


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

    toggle.onclick = function () {
        navigation.classList.toggle("active");
        main.classList.toggle("active");
    };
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
    document.getElementById("modal-hasil-usulan").style.display = "none";
    document.getElementById("modal-hasil-hitung").style.display = "none"; 
}

$(document).ready(function () {
    console.log("Memulai inisialisasi DataTables...");

    if ($("#tabel-daftar-usulan").length > 0) {
        $("#tabel-daftar-usulan").DataTable({
            paging: true, // Pagination aktif
            searching: true, // Pencarian aktif
            ordering: true, // Sort aktif
            lengthChange: true, // Dropdown jumlah data
            info: true, // Menampilkan informasi jumlah data
            responsive: true, // Tabel responsif
            autoWidth: false, // Hindari lebar otomatis yang berantakan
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
        });
        console.log("✅ DataTables berhasil diterapkan pada #tabel-daftar-usulan.");
    } else {
        console.warn("⚠️ Tabel #tabel-daftar-usulan tidak ditemukan.");
    }

    // Event listener untuk menu-hitung
    $("#menu-hitung").on("click", function() {
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
        $("#perhitungan").show();
        $("#topbar").show();
    });

    // Event listener untuk menu-landing
    $("#menu-landing").on("click", function() {
        // Sembunyikan semua elemen
        $("#perhitungan").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
        $("#landing").show();
        $("#topbar").show();
    });

    // Event listener untuk menu-akun
    $("#menu-akun").on("click", function() {
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#perhitungan").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").hide();
        $("#kelola-akun").show();
        $("#topbar").show();
    });

    // Event listener untuk form-usulan
    $("#menu-form-usulan").on("click", function() {
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#perhitungan").hide();
        $("#daftar-usulan").hide();
        $("#form-usulan").show();
        $("#topbar").show();
    });
	
	    // Event listener untuk form-usulan
    $("#menu-usulan").on("click", function() {
        // Sembunyikan semua elemen
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#perhitungan").hide();
        $("#daftar-usulan").show();
        $("#form-usulan").hide();
        $("#topbar").show();
    });

    // Penanganan redirect_anchor
    <?php if ($this->session->flashdata('redirect_anchor') == 'menu-usulan'): ?>
        // Tampilkan menu usulan dan sembunyikan yang lain
        $("#landing").hide();
        $("#kelola-akun").hide();
        $("#form-usulan").hide();
        $("#daftar-usulan").show();
        $("#perhitungan").hide();
        $("#topbar").show();
		$("#cardBox").show();
    <?php endif; ?>
	
    document.getElementById("surat_usulan").addEventListener("change", function(event) {
        var file = event.target.files[0];
        if (file) {
            console.log("File dipilih:", file.name);
        }
    });

    // Perhitungan SKP
    $("#hitung").on("click", function() {
        hitungKredit();  
    });

    function hitungKredit() {
        const nama = document.getElementById("input_nama").value; // Ganti dengan ID yang sesuai
        const pangkatGolongan = document.getElementById("gol").value;
        const jabatan = document.getElementById("jabatan").value;
        const angkaKredit = parseFloat(document.getElementById("ak").value);
        const predikat = document.getElementById("predikat").value;
        const now = new Date();
        const bulanKredit = now.getMonth(); // Januari = 0
        const tahunKredit = now.getFullYear();

        if (!nama || !pangkatGolongan || !jabatan || isNaN(angkaKredit) || !predikat) {
            alert("Harap isi semua data dengan benar!");
            return;
        }

        // Target angka kredit per golongan
        const targetKredit = {
        "III/a": 50, "III/b": 100, "III/c": 200, "III/d": 300,
        "IV/a": 400, "IV/b": 550, "IV/c": 700, "IV/d": 850, "IV/e": 1050
    };

    // Poin kenaikan per tahun berdasarkan predikat kerja
    const poinPrediksi = { "Sangat Baik": 18.75, "Baik": 12 };

    const poinPerTahun = poinPrediksi[predikat];
    const pertumbuhanBulanan = poinPerTahun / 12;
    const targetKreditJabatan = targetKredit[pangkatGolongan];

    if (!targetKreditJabatan) {
        alert("Pangkat/Golongan tidak ditemukan dalam daftar target kredit.");
        return;
    }

    const totalKreditBaru = angkaKredit + (pertumbuhanBulanan * bulanKredit);
    const sisaKredit = Math.max(0, targetKreditJabatan - totalKreditBaru);

    // Perkiraan bulan untuk mencapai target kredit (tanpa tahun)
    let bulanNaik = sisaKredit > 0 ? Math.ceil(sisaKredit / (poinPerTahun / 12)) : 0;
    let teksBulanNaik = (bulanNaik > 0) ? `${bulanNaik} bulan lagi` : "Sudah memenuhi syarat";

        const result = `
            <h2>Hasil Perhitungan</h2>
            <p><strong>Nama:</strong><br> ${nama}</p>
            <p><strong>Pangkat/Golongan:</strong><br> ${pangkatGolongan}</p>
            <p><strong>Jabatan:</strong><br> ${jabatan}</p>
            <p><strong>Kekurangan Angka Kredit:</strong><br> ${sisaKredit}</p>
            <p><strong>Perkiraan Kenaikan Pangkat:</strong><br> ${teksBulanNaik}</p>
        `;
        showResult(result);
    }

    function showResult(result) {
        document.getElementById("result").innerHTML = result;
        document.getElementById("modal-hasil-hitung").style.display = "flex"; 
    }
});

</script>

	<style>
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

/* Kotak Output */
.output {
    background: rgba(255, 255, 255, 0.2);
    padding: 15px;
    border-radius: 8px;
    display: none;
    border: 2px solid #ff8800;
    box-shadow: 0px 4px 10px rgba(255, 136, 0, 0.5);
    margin-top: 20px;
}
	</style>
</body>
</html>