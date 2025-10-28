<!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-bold mb-0"><a style="color: black" href="javascript:window.history.go(-1);"><- <?php echo $aktivitas->aktivitas ." - ".$aktivitas->nama_aktivitas; ?></a></h4>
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
                  <p class="card-title text-md-left"></p>
                </div>
                <div class="card-body">
                  <form method="POST" action="<?php echo site_url('user/Ippd/Ippd/save_jawaban') ?>">
                    <?php $i=0;
                    foreach ($all_id as $data) { 
                      if (++$i == 2) break; ?>
                    <div class="mb-3">
                      <input type="hidden" class="form-control" name="id_audit" id="exampleFormControlInput1" value="<?php echo $data->id_audit ?>">
                    </div>
                    <div class="mb-3">
                      <input type="hidden" class="form-control" name="id_domain" id="exampleFormControlInput1" value="<?php echo $data->id_domain ?>">
                    </div>
                    <div class="mb-3">
                      <input type="hidden" class="form-control" name="id_tahapan"id="exampleFormControlInput1" value="<?php echo $data->id_tahapan ?>">
                    </div>
                    <div class="mb-3">
                      <input type="hidden" class="form-control" name="id_aktivitas"id="exampleFormControlInput1" value="<?php echo $data->id_aktivitas ?>">
                    </div>
                    <div class="mb-3">
                      <input type="hidden" class="form-control" name="id_indi"id="exampleFormControlInput1" value="<?php echo $data->id_indikator ?>">
                    </div>
                  <?php } ?>

                    <!-- <div class="mb-3">
                      <input type="text" class="form-control" name="status" id="exampleFormControlInput1" value="Menunggu" hidden>
                    </div> -->
                    <?php $i = 1;
                      foreach ($indikator as $val) {
                        // if (++$i == 6) break; ?>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b><?php echo $val->indikator ?></b></label>
                      <label for="exampleFormControlTextarea1" class="form-label"><?php echo $val->nama_indikator ?></label>
                      <textarea class="form-control" name="<?php echo "isi".$i; ?>" id="exampleFormControlTextarea1" rows="3" required=""></textarea>

                      <input type="hidden" class="form-control" id="exampleFormControlInput1" value="<?php echo $i++; ?>">
                    </div>
                  <?php } ?>
                    <input type="hidden" class="form-control" name="jumlah" id="exampleFormControlInput1" value="<?php echo $i = $i-1; ?>">
                    <div class="col-md-3">
                      <button type="submit"  class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn tombolkirim">Kirim </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
        </div>
        <!-- content-wrapper ends -->