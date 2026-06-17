<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="<?php echo base_url(); ?>css/login.css" rel="stylesheet" type="text/css"/>
	<link href="<?php echo base_url();?>assets/img/logo-disnaker.png" rel="icon">
</head>
<body>
    <div class="container" id="container">
        <!-- Login -->
        <div class="form-container sign-in-container">
            <!-- Flash Message -->
        <?php if ($this->session->flashdata('pesan')): ?>
            <div><?php echo $this->session->flashdata('pesan'); ?></div>
        <?php endif; ?>
            <form method="POST" action="<?php echo site_url('LoginAdmin');?>">
                <h1>Login</h1>
                <span>or use your account</span>
                <div class="infield">
                    <input type="text" placeholder="Username" name="username" id="username" required />
                    <label></label>
                    
                </div>
                <div class="infield">
                    <input type="password" placeholder="Password" name="password" id="password" required />
                    <label></label>
                    
                </div>
				<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" />
                <a href="#" class="forgot">Forgot your password?</a>
                <button type="submit" class="btn btn-primary btn-user btn-block" name="login">Login</button>
            </form>
        </div>
        <!-- End Login -->

        <div class="overlay-container" id="overlayCon">
            <div class="overlay">
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Admin!</h1>
                    <p>Selamat datang kembali admin, selamat bertugas!</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="fontawesome/js/all.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/8.11.8/sweetalert2.all.min.js"></script>

    <script>
    $(document).ready(function() {
		$(".btn-primary").click(function() {
		var username = $("#username").val();
		var password = $("#password").val();

			if (username.length == "") {
				Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Username Wajib Diisi !'
				});
			} else if (password.length == "") {
				Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Password Wajib Diisi !'
				});
			} else {
				$.ajax({
                url: "<?php echo base_url() ?>index.php/LoginAdmin/loginadmin",
                type: "POST",
                data: {
					"username": username,
                    "password": password
                },
					success: function(response) {
						if (response.trim() == "success") {
							Swal.fire({
                            icon: 'success',
                            title: 'Login Berhasil!',
                            text: 'Anda akan diarahkan dalam 3 Detik',
                            timer: 3000,
                            showCancelButton: false,
                            showConfirmButton: false
							}).then(function() {
								window.location.href = "<?php echo base_url() ?>index.php/Admin";
							});
						} else if (response.trim() == "wrong_password") {
							Swal.fire({
                            icon: 'error',
                            title: 'Login Gagal!',
                            text: 'Password salah, silakan coba lagi!'
							});
						} else if (response.trim() == "user_not_found") {
							Swal.fire({
                            icon: 'error',
                            title: 'Login Gagal!',
                            text: 'Username tidak ditemukan!'
							});
						} else {
							Swal.fire({
                            icon: 'error',
                            title: 'Login Gagal!',
                            text: 'Terjadi kesalahan, silakan coba lagi!'
							});
						}
					},
					error: function(response) {
						Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: 'Server error!'
						});

                    console.log(response);
					}
				});
			}
		});
	});
    </script>
</body>
</html>
