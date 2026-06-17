<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User - Usulan Pegawai</title>
    <link href="<?php echo base_url(); ?>assets/css/login.css" rel="stylesheet" type="text/css"/>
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
            <form method="POST" action="<?php echo site_url('LoginUser');?>">
                <h1>Login</h1>
                <span>atau gunakan akun anda</span>
                <div class="infield">
                    <input type="text" placeholder="Nomor Induk Pegawai" name="username" id="username" required 
					value="<?= set_value('name')?>" />
                    <label></label>
                    <?php echo form_error('username', '<div class="text-small text-danger"></div>')?>
                </div>
                <div class="infield">
                    <input type="password" placeholder="Password" name="password" id="password" required 
					value="<?= set_value('password')?>" />
                    <label></label>
                    <?php echo form_error('password', '<div class="text-small text-danger"></div>')?>
                </div>
                <button type="submit" class="btn btn-primary btn-user btn-block" name="login">Login</button>
            </form>
        </div>
        <!-- End Login -->


        <div class="overlay-container" id="overlayCon">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Good Day!</h1>
                    <p>Welcome Back to the website, have a nice day!</p>
                    <button>User</button>
                </div>
                
                <div class="overlay-panel overlay-right">
                    <h1>Halo, User!</h1>
                    <p>Masukkan Nomor Induk Pegawai dan Password Anda dengan Benar</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>