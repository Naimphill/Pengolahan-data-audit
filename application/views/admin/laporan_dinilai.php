<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-md-12 grid-margin">
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
    </div>
    <?php foreach ($user as $us) { 
      $nmuser = $us->nama_lengkap;
      $id = $us->id_user; 
      if ($us->level == "2") {?>
      <div class="">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">                
              <div class="card-header">
                <p class="card-title text-md-left"><?php echo $nmuser; ?></p>
              </div>
            <div class="card-body">
            <table id="datatable" class="table table-striped table-bordered" style="width:100%">
              <thead>
                <tr class="heading">
                  <th class="column-title">No</th>
                  <th class="column-title">Indikator</th>
                  <th class="column-title">Jawaban</th>
                  <th class="column-title">Status</th>
                  <th class="column-title">tgl</th>
                  <th class="column-title">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no = 1;
                foreach ($laporan as $lap) { 
                  if ($lap->id_user == $id) {
                    if ($lap->status == "Menunggu") { echo "";
                    }else{ ?>
                    <?php $idp = $lap->id_penilaian; ?>
                    <tr>
                      <td><?php echo $no++; ?></td>
                      <td><?php echo "Indikator".$lap->id_indikator; ?></td>
                      <td><?php echo substr($lap->jawaban, 0,10)."..."; ?></td>
                      <td><mark><?php echo $lap->status; ?></mark></td>
                      <td><?php echo $lap->tgl_laporan; ?></td>
                      <td><a type="button" data-toggle="modal" data-target=".hh_<?php echo $idp; ?>" href="<?php //echo site_url('admin/laporan/save'); ?>">detail</a></td>
                    </tr>
                  <!-- Modal -->
                    <div class="modal fade hh_<?php echo $idp; ?>" id="<?php echo "indi".$lap->id_indikator; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Penilaian</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <form method="POST" action="<?php echo site_url('admin/Laporan/save_penilaian/'.$lap->id_penilaian); ?>">
                              <div class="mb-3">
                                <input type="hidden" class="form-control" id="exampleFormControlInput1" name="id_penilaian" value="<?php echo "Indikator".$lap->id_penilaian; ?>">
                                <input type="text" class="form-control" id="exampleFormControlInput1" name="id_indikator" value="<?php echo "Indikator".$lap->id_indikator; ?>" readonly=""><br>
                                <input type="text" class="form-control" id="exampleFormControlInput1" value="<?php echo $lap->nama_indikator; ?>" readonly="">
                              </div>
                              <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Jawaban</label>
                                <input type="email" class="form-control" id="exampleFormControlInput1"  value="<?php echo $lap->jawaban; ?>" readonly="">
                              </div>
                              <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Status</label>
                                <input type="text" name="ket" class="form-control" id="exampleFormControlInput1" value="<?php echo $lap->status; ?>" readonly>
                              </div>
                              <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Keterangan</label>
                                <input type="text" name="ket" class="form-control" id="exampleFormControlInput1" value="<?php echo $lap->ket; ?>" readonly>
                              </div>
                              <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">tgl laporan</label>
                                <input type="text" name="ket" class="form-control" id="exampleFormControlInput1" value="<?php echo $lap->tgl_laporan; ?>" readonly>
                              </div>
                              <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">tgl penilaian</label>
                                <input type="text" name="ket" class="form-control" id="exampleFormControlInput1" value="<?php echo $lap->tgl_penilaian; ?>" readonly>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php } } } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php } }?>
  </div>
</div>
        <!-- content-wrapper ends -->

    
