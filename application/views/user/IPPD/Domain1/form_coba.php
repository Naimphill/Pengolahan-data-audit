<!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-bold mb-0"><a href="<?php echo site_url('user/Ippd/Ippd') ?>">IPPD</a> -> <a href="<?php echo site_url('user/Ippd/dom1') ?> ">Domain 1</a> -> Aktivitas 1</h4>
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
                  <p class="card-title text-md-left">Domain 1 - Aktivitas 1</p>
                </div>
                <div class="card-body">
                  <form method="POST" action="<?php echo site_url('user/Ippd/Dom1/save_coba') ?>">

                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label">Kriteria Penilaian Insfrastruktur SPBE</label>
                      <input type="text" class="form-control"  id="exampleFormControlInput1" value="IPPD" readonly>
                      <input type="text" class="form-control" name="id_audit" id="exampleFormControlInput1" value="1" hidden>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label">Domain</label>
                      <input type="text" class="form-control"  id="exampleFormControlInput1" value="Tata Kelola" readonly>
                      <input type="text" class="form-control" name="id_domain" id="exampleFormControlInput1" value="1" hidden>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label">Tahapan</label>
                      <input type="text" class="form-control" id="exampleFormControlInput1" value="-" readonly>
                      <input type="text" class="form-control" name="id_tahapan" id="exampleFormControlInput1" value="1" hidden>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label">Aktivitas</label>
                      <input type="text" class="form-control" id="exampleFormControlInput1" value="Evaluasi Tata Kelola" readonly>
                      <input type="text" class="form-control" name="id_aktivitas" id="exampleFormControlInput1" value="1" hidden>
                    </div><br><hr><br>

                    <div class="mb-3">
                      <input type="text" class="form-control" name="status" id="exampleFormControlInput1" value="Menunggu" hidden>
                    </div>
                    <?php $i = 0;
                      foreach ($indi as $val) {
                        if (++$i == 6) break; ?>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b><?php echo $val->indikator ?></b></label>
                      <label for="exampleFormControlTextarea1" class="form-label"><?php echo $val->nama_indikator ?></label>
                      <textarea class="form-control" name="i<?php echo $i; ?>" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                  <?php } ?>
                    
                    <div class="col-md-3">
                      <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">Kirim </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
        </div>
        <!-- content-wrapper ends -->