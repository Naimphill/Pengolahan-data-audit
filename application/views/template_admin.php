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
  <!-- Sweet Alert -->
  <link rel="stylesheet" href="<?php echo base_url('assets/allert/package/dist/sweetalert2.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets/allert/package/dist/sweetalert2.min.css'); ?>">
  <!-- end seet allert -->
  <!-- Datatables -->
    <link rel="stylesheet" href="<?php echo base_url('assets/template/vendors/datatables/datatables.net-bs/css/dataTables.bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/template/vendors/datatables/datatables.net-buttons-bs/css/buttons.bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/template/vendors/datatables/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/template/vendors/datatables/datatables.net-responsive-bs/css/responsive.bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/template/vendors/datatables/datatables.net-scroller-bs/css/scroller.bootstrap.min.css'); ?>">
    <!-- End datatables -->
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="<?php echo site_url('Adminpanel') ?>"><img src="<?php echo base_url('assets/template/images/komlog1.png') ?>" class="mr-2" alt="logo"/></a>
        
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="ti-view-list"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
          <!-- <li class="nav-item nav-search d-none d-lg-block">
            <div class="input-group">
              <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                <span class="input-group-text" id="search">
                  <i class="ti-search"></i>
                </span>
              </div>
              <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
          </li> -->
        </ul>
        <ul class="navbar-nav navbar-nav-right">

          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <?php echo $this->session->userdata('nama_lengkap'); ?>
              <?php if ($this->session->userdata('foto') == null) { ?>
                <img src="<?php echo base_url('upload_profil/p.jpg') ?>" alt="profile"/>
              <?php }else{ ?>
              <img src="<?php echo base_url('upload_profil/'.$this->session->userdata('foto')) ?>" alt="profile"/>
              <?php } ?>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              
                <!--<a class="dropdown-item">
                <i class="ti-settings text-primary"></i>
                Edit
              </a> -->
              <a class="dropdown-item" href="<?php echo site_url('login/logout'); ?>">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="ti-view-list"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('Adminpanel') ?>">
              <i class="ti-shield menu-icon"></i>
              <span class="menu-title">Adminpanel</span>
            </a> 
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('admin/user') ?>">
              <i class="ti-user menu-icon"></i>
              <span class="menu-title">User</span>
            </a>
          </li><br>
          <span style="color:#6F6767 ;">Menu Audit</span>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="ti-view-list-alt menu-icon"></i>
              <span class="menu-title">Audit</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="<?php echo site_url('admin/domain') ?>">Domain</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo site_url('admin/Tahapan') ?>">Tahapan</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo site_url('admin/aktivitas') ?>">Aktivitas</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo site_url('admin/indikator') ?>">Indikator</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('admin/laporan/') ?>">
              <i class="ti-clipboard menu-icon"></i>
              <span class="menu-title">Laporan Audit</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('admin/laporan/laporan_dinilai/') ?>">
              <i class="ti-archive menu-icon"></i>
              <span class="menu-title">Laporan Dinilai</span>
            </a>
          </li><br>
          <span style="color:#6F6767 ;">Menu Assets</span>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('admin/asset/kategori') ?>">
              <i class="ti-clipboard menu-icon"></i>
              <span class="menu-title">Kategori Assets</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('admin/asset/') ?>">
              <i class="ti-clipboard menu-icon"></i>
              <span class="menu-title">Data Assets</span>
            </a>
          </li>
          <!--<li class="nav-item">
            <a class="nav-link" href="<?php //echo site_url('user/Ippd/Ippd') ?>">
              <i class="ti-layout-list-post menu-icon"></i>
              <span class="menu-title">IPPD</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php //echo site_url('user/Inas/Inas') ?>">
              <i class="ti-view-list-alt menu-icon"></i>
              <span class="menu-title">Infrastruktur Nasional</span>
            </a>
          </li> -->

          <!-- <li class="nav-item">
            <a class="nav-link" href="pages/forms/basic_elements.html">
              <i class="ti-layout-list-post menu-icon"></i>
              <span class="menu-title">Form elements</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pages/charts/chartjs.html">
              <i class="ti-pie-chart menu-icon"></i>
              <span class="menu-title">Charts</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pages/tables/basic-table.html">
              <i class="ti-view-list-alt menu-icon"></i>
              <span class="menu-title">Tables</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pages/icons/themify.html">
              <i class="ti-star menu-icon"></i>
              <span class="menu-title">Icons</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
              <i class="ti-user menu-icon"></i>
              <span class="menu-title">User Pages</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/samples/login.html"> Login </a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/samples/login-2.html"> Login 2 </a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/samples/register.html"> Register </a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/samples/register-2.html"> Register 2 </a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/samples/lock-screen.html"> Lockscreen </a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="documentation/documentation.html">
              <i class="ti-write menu-icon"></i>
              <span class="menu-title">Documentation</span>
            </a>
          </li> -->
        </ul>
      </nav>

      <?php $this->load->view($content); ?>
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © bootstrapdash.com 2020</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard templates</a> from Bootstrapdash.com</span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="<?php echo base_url('assets/template/vendors/base/vendor.bundle.base.js'); ?>"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="<?php echo base_url('assets/template/vendors/chart.js/Chart.min.js'); ?>"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo base_url('assets/template/js/off-canvas.js'); ?>"></script>
  <script src="<?php echo base_url('assets/template/js/hoverable-collapse.js'); ?>"></script>
  <script src="<?php echo base_url('assets/template/js/template.js'); ?>"></script>
  <script src="<?php echo base_url('assets/template/js/todolist.js'); ?>"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="<?php echo base_url('assets/template/js/dashboard.js'); ?>"></script>
  <!-- End custom js for this page-->
  <!-- Sweet Alert Script -->
  <script src="<?php echo base_url('assets/allert/package/dist/sweetalert2.all.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets/allert/package/dist/myalert.js'); ?>"></script>
  <!-- End sweet allert -->
  <!-- Datatables -->
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-bs/js/dataTables.bootstrap.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-buttons/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-buttons-bs/js/buttons.bootstrap.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-buttons/js/buttons.flash.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-buttons/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-buttons/js/buttons.print.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-keytable/js/dataTables.keyTable.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-responsive/js/dataTables.responsive.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-responsive-bs/js/responsive.bootstrap.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/datatables.net-scroller/js/dataTables.scroller.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/jszip/dist/jszip.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/pdfmake/build/pdfmake.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/vendors/datatables/pdfmake/build/vfs_fonts.js'); ?>"></script>
  <!-- End Datatables -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>

  <script>
    const flashData = $('.flash-data').data('flashdata');
    
    if(flashData){
        Swal.fire({
            title: 'Data',
            text: flashData + 'Behasil ',
            icon: 'success'
        });
    }
    
    // Tombol Hapus
    $('.tombolhapus').on('click', function(e){
        e.preventDefault();
        const href = $(this).attr('href');
    
        Swal.fire({
            title: 'Kamu Yakin?',
            text: "Data Akan Dihapus !",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Hapus !',
          }).then((result) => {
            if (result.isConfirmed) {
                document.location.href = href;
            }
          })
    });
    
    // Form Error
    
    // Login
    const loginFlash = $('.flash-login').data('flash');
    
    if(loginFlash){
    
        Swal.fire({
            title: loginFlash,
            text: 'Username atau Password tidak tersedia',
            icon: 'warning'
        });
    }
    var flashGagal = $('.gagal').data('flashdata');
    
        if (flashGagal) {
          Swal.fire({
            title: 'Data',
            text: flashGagal,
            icon: 'warning'
          });
    }
    var flashGagal = $('.harus-login').data('flashdata');
    
        if (flashGagal) {
          Swal.fire({
            title: 'Anda',
            text: flashGagal,
            icon: 'warning'
          });
    }
    // $this->session->set_flashdata('flash-gagal', 'telah tersedia');
  </script>

  
</body>

</html>

