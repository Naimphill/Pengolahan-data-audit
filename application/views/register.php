<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Kominfo Pati</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?php echo base_url('assets/template/vendors/ti-icons/css/themify-icons.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets/template/vendors/base/vendor.bundle.base.css'); ?>">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?php echo base_url('assets/template/css/style.css'); ?>">
  <!-- endinject -->
  <link rel="shortcut icon" href="<?php echo base_url('assets/template/images/komlog1.png'); ?>" />
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo">
                <img src="<?php echo base_url('assets/template/images/komlog1.png'); ?>">
              </div> 
              <h4>Pengguna Baru?</h4>
              <h6 class="font-weight-light">Silahkan isi form dibawah ini untuk Register!</h6>
              <form class="pt-3" method="POST" action="<?php echo site_url('login/save_register') ?>">
                <div class="form-group">
                  <label><b>Nama Lengkap</b></label>
                  <input type="text" class="form-control form-control-lg" name="nama_lengkap" id="exampleInputUsername1" placeholder="Nama Lengkap">
                </div>
                <div class="form-group">
                  <label><b>Email</b></label>
                  <input type="email" class="form-control form-control-lg" name="username" id="exampleInputEmail1" placeholder="example@mail.com">
                </div>
                
                <div class="form-group">
                  <label><b>Password</b></label>
                  <input type="password" class="form-control form-control-lg" name="password" id="exampleInputPassword1" placeholder="Password">
                </div>
                <div class="mb-4">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" class="form-check-input">
                      Setuju Semua Syarat & Ketentuan
                    </label>
                  </div>
                </div>
                <div class="mt-3">
                  <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">Sign Up</button>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  Sudah punya akun? <a href="<?php echo site_url('login') ?>" class="text-primary">Masuk</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?php echo base_url('assets/template/vendors/base/vendor.bundle.base.js'); ?>"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="<?php echo base_url('assets/template/js/off-canvas.js'); ?>"></script>
  <script src="<?php echo base_url('assets/template/js/hoverable-collapse.js'); ?>"></script>
  <script src="<?php echo base_url('assets/template/js/template.js'); ?>"></script>
  <script src="<?php echo base_url('assets/template/js/todolist.js'); ?>"></script>
  <!-- endinject -->
</body>

</html>
