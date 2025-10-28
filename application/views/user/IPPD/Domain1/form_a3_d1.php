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
                  <form method="POST" action="<?php echo site_url('user/Ippd/Dom1/save_form_a3_d1') ?>">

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

                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 11</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi mengevaluasi desain Tata Kelola I&T instansi ?</label>
                      <textarea class="form-control" name="i11" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 12</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi mengevaluasi portofolio investasi, layanan dan aset terkait I&T, serta mengidentifikasi dan mengevaluasi setiap perubahan dalam manajemen yang akan mengoptimalkan penciptaan nilai ?</label>
                      <textarea class="form-control" name="i12" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 13</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi menguji dan mengevaluasi efek risiko terhadap penggunaan aplikasi dalam instansi, serta memastikan apakah risiko terhadap nilai instansi terkait dengan penggunaan aplikasi telah diidentifikasi dan dikelola ?</label>
                      <textarea class="form-control" name="i13" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 14</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi memeriksa dan mengevaluasi kebutuhan sumber daya layanan dan I&T (keuangan dan SDM) untuk memenuhi kebutuhan instansi secara optimal ?</label>
                      <textarea class="form-control" name="i14" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlTextarea1" class="form-label"><b>Indikator 15</b></label>
                      <label for="exampleFormControlTextarea1" class="form-label">Bagaimana instansi memeriksa dan mengevaluasi kebutuhan, keterlibatan dan pelaporan stakeholder, serta menetapkan prinsip-prinsip pelibatan dan komunikasi dengan para stakeholder ?</label>
                      <textarea class="form-control" name="i15" id="exampleFormControlTextarea1" rows="3" required=""></textarea>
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