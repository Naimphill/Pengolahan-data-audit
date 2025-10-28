      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <?php if ($this->session->flashdata('flash')):  ?>
                    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
                    <?php unset($_SESSION['flash']); ?>
                <?php endif; ?>
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-bold mb-0">Adminpanel</h4>
                </div>
               <!--  <div>
                    <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                      <i class="ti-clipboard btn-icon-prepend"></i>Report
                    </button>
                </div> -->
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <a class="btn" href="<?php echo site_url('admin/domain') ?>">
                  <div class="card-body">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">Domain</h3>
                  </div>
                </div>
                </a>
              </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <a class="btn" href="<?php echo site_url('admin/tahapan') ?>">
                  <div class="card-body">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">Tahapan</h3>
                  </div>
                </div>
                </a>
              </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <a class="btn" href="<?php echo site_url('admin/aktivitas') ?>">
                  <div class="card-body">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">Aktivitas</h3>
                  </div>
                </div>
                </a>
              </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <a class="btn" href="<?php echo site_url('admin/indikator') ?>">
                  <div class="card-body">
                  <div class="d-flex flex-wrap justify-content-between justify-content-md-center align-items-center">
                    <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">Indikator</h3>
                  </div>
                </div>
                </a>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->