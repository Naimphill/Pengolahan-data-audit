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
                  <form method="POST" action="<?php echo site_url('user/Ippd/Dom1/save_form_a2_d1') ?>">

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
                      <input type="text" class="form-control" id="exampleFormControlInput1" value="Pengarahan Tata Kelola" readonly>
                      <input type="text" class="form-control" name="id_aktivitas" id="exampleFormControlInput1" value="2" hidden>
                    </div><br><hr><br>

                    <div class="mb-3">
                      <input type="text" class="form-control" name="status" id="exampleFormControlInput1" value="Menunggu" hidden>
                    </div>

                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 6</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi menginformasikan kepada pimpinan tentang prinsip-prinsip Tata Kelola I&T serta mendapatkan dukungan dan komitmen mereka, serta menetapkan informasi yang diperlukan untuk pengambilan keputusan yang tepat ?</label>
                      <textarea class="form-control" name="i6" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 7</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi mengarahkan prinsip manajemen nilai dan praktiknya untuk mewujudkan realisasi nilai optimal dari investasi terkait I&T di seluruh siklus hidup ekonominya ?</label>
                      <textarea class="form-control" name="i7" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 8</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi mengarahkan penerapan praktik manajemen risiko guna memberikan jaminan bahwa praktik manajemen risiko I&T telah sesuai ?</label>
                      <textarea class="form-control" name="i8" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 9</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi memastikan penerapan prinsip-prinsip manajemen sumberdaya untuk memungkinkan penggunaan sumberdaya layanan dan I&T secara optimal ?</label>
                      <textarea class="form-control" name="i9" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 10</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi memastikan keterlibatan stakeholder komunikasi dan pelaporannya, termasuk mekanisme untuk memastikan kualitas dan kelengkapan informasi, pengawasan pelaporan, serta menciptakan strategi komunikasi stakeholder ?</label>
                      <textarea class="form-control" name="i10" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="col-md-3">
                      <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">Kirim </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
        </div>
        <!-- content-wrapper ends -->