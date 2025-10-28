      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <?php if ($this->session->flashdata('flash')):  ?>
                    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
                    <?php unset($_SESSION['flash']); ?>
                <?php endif; ?>
              <?php
                $menunggu=0;
                $diterima=0;
                $ditolak=0;
               foreach ($riwayat as $riw) {
                if ($riw->status=="Menunggu") {
                  $menunggu++;
                }elseif ($riw->status=="Diterima") {
                  $diterima++;
                }else{
                  $ditolak++;
                }
              } ?>


          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-bold mb-0">Dashboard</h4>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body bg-success">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0" align="center"><?php echo $diterima+$ditolak+$menunggu; ?> <br>Dikirim</h3>
                  </div>
                </div>           
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body bg-warning">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0" align="center"><?php echo $menunggu; ?> <br>Menunggu</h3>
                  </div>
                </div>           
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body bg-danger">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0" align="center"><?php echo $ditolak; ?> <br>Ditolak</h3>
                  </div>
                </div>           
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body bg-primary">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0" align="center"><?php echo $diterima; ?> <br>Diterima</h3>
                  </div>
                </div>           
              </div>
            </div>
          </div>


          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-bold mb-0">Audit</h4>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <?php foreach ($audit as $val) { ?>
              <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <a class="btn" href="<?php echo site_url('user/Ippd/Ippd/domain/'.$val->id_audit) ?>">
                    <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                      <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0"><?php echo $val->nama_audit; ?></h3>
                    </div>
                  </div>
                  </a>                
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
        <!-- content-wrapper ends -->