<!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-bold mb-0"><a href="<?php echo site_url('user/Ippd/Ippd') ?>">IPPD</a> -> Domain 1</h4>
                </div>
               <!--  <div>
                    <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                      <i class="ti-clipboard btn-icon-prepend"></i>Report
                    </button>
                </div> -->
              </div>
            </div>
          </div>
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                  <p class="card-title text-md-left">Domain 1 - Tata Kelola</p>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <h4 align="center">Aktivitas 1 - Evaluasi Tata Kelola</h4>
                    </div>
                    <div class="col-md-6">
                      <?php if (count($a1) < 1) { ?>
                        <h4 align="center"><a class="btn btn-primary" href="<?php echo site_url('user/Ippd/dom1/form_a1_d1') ?>"><b>Kerjakan</b><br><span style="font-size: 10px;">(Belum Dikerjakan)</span></a></h4>
                      <?php } ?>
                      <?php foreach ($a1 as $val) { ?>
                        <?php if ($val->status == "Ditolak") { ?>
                        <h4 align="center"><a class="btn btn-danger" href="<?php echo site_url('user/Ippd/dom1/detail_a1_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Ditolak)</span></a></h4>
                      <?php }elseif ($val->status == "Diterima") { ?>
                        <h4 align="center"><a class="btn btn-success" href="<?php echo site_url('user/Ippd/dom1/detail_a1_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Diterima)</span></a></h4>
                      <?php }elseif ($val->status == "Menunggu"){ ?>
                        <h4 align="center"><a class="btn btn-warning" href="<?php echo site_url('user/Ippd/dom1/detail_a1_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Menunggu di periksa)</span></a></h4>                        
                      <?php } } ?>
                    </div>
                  </div><hr>
                  <div class="row">
                    <div class="col-md-6">
                      <h4 align="center">Aktivitas 2 - Pengarahan Tata Kelola</h4>
                    </div>
                    <div class="col-md-6">
                      <?php if (count($a2) < 1) { ?>
                        <h4 align="center"><a class="btn btn-primary" href="<?php echo site_url('user/Ippd/dom1/form_a2_d1') ?>"><b>Kerjakan</b><br><span style="font-size: 10px;">(Belum Dikerjakan)</span></a></h4>
                      <?php } ?>
                      <?php foreach ($a2 as $val) { ?>
                        <?php if ($val->status == "Ditolak") { ?>
                        <h4 align="center"><a class="btn btn-danger" href="<?php echo site_url('user/Ippd/dom1/detail_a2_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Ditolak)</span></a></h4>
                      <?php }elseif ($val->status == "Diterima") { ?>
                        <h4 align="center"><a class="btn btn-success" href="<?php echo site_url('user/Ippd/dom1/detail_a2_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Diterima)</span></a></h4>
                      <?php }elseif ($val->status == "Menunggu"){ ?>
                        <h4 align="center"><a class="btn btn-warning" href="<?php echo site_url('user/Ippd/dom1/detail_a2_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Menunggu di periksa)</span></a></h4>
                      <?php } } ?>
                    </div>
                  </div><hr>
                  <div class="row">
                    <div class="col-md-6">
                      <h4 align="center">Aktivitas 3 - Pemantauan Tata Kelola</h4>
                    </div>
                    <div class="col-md-6">
                      <?php if (count($a3) < 1) { ?>
                        <h4 align="center"><a class="btn btn-primary" href="<?php echo site_url('user/Ippd/dom1/form_a3_d1') ?>"><b>Kerjakan</b><br><span style="font-size: 10px;">(Belum Dikerjakan)</span></a></h4>
                      <?php } ?>
                      <?php foreach ($a3 as $val) { ?>
                        <?php if ($val->status == "Ditolak") { ?>
                        <h4 align="center"><a class="btn btn-danger" href="<?php echo site_url('user/Ippd/dom1/detail_a3_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Ditolak)</span></a></h4>
                      <?php }elseif ($val->status == "Diterima") { ?>
                        <h4 align="center"><a class="btn btn-success" href="<?php echo site_url('user/Ippd/dom1/detail_a3_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Diterima)</span></a></h4>
                      <?php }elseif ($val->status == "Menunggu"){ ?>
                        <h4 align="center"><a class="btn btn-warning" href="<?php echo site_url('user/Ippd/dom1/detail_a3_d1') ?>"><b>Detail</b><br><span style="font-size: 10px;">(Menunggu di periksa)</span></a></h4>
                      <?php } } ?>
                    </div>
                  </div><hr>

                  <div class="row">
                    <div class="col-md-6">
                      <h4 align="center">Aktivitas 1 coba - Pemantauan Tata Kelola</h4>
                    </div>
                    <div class="col-md-6">
                      
                        <h4 align="center"><a class="btn btn-primary" href="<?php echo site_url('user/Ippd/dom1/form_coba') ?>"><b>Kerjakan</b><br><span style="font-size: 10px;">(Belum Dikerjakan)</span></a></h4>
                      
                    </div>
                  </div><hr>
                  
                </div>
              </div>
            </div>
        </div>
        <!-- content-wrapper ends -->