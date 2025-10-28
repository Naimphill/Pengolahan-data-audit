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
                <h3>Riwayat Pengerjaan</h3>
              </div>
            </div>
          </div>
          <?php foreach ($aktiv as $key) {  
            $z=1;
            foreach ($riwayat as $xyz) { 
              $id_aktiv = $xyz->id_aktivitas; 
              if ($key->id_aktivitas == $id_aktiv) {  
                if ($z>1) {
                    echo "";
                  } else{ ?>
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                  <div class="card-header">
                    <p class="card-title text-md-left">Riwayat Pengerjaan "<?php echo $key->nama_aktivitas; ?>"</p>
                  </div>
                  <div class="card-body">
                    <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Indikator</th>
                          <th>Jawaban</th>
                          <th>Tanggal</th>
                          <th>Status</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                        $no = 1;
                        $diterima = 0;
                        $ditolak = 0;
                        $menunggu = 0;
                        foreach ($riwayat as $val) { 
                          $id_aktivitas = $val->id_aktivitas; 
                          if ($key->id_aktivitas == $id_aktivitas) {
                            $idp = $val->id_penilaian; ?>
                            <tr>
                              <td><?php echo $no++; ?></td>
                              <td><?php echo "Indikator ". $val->id_indikator; ?></td>
                              <td><?php echo substr($val->jawaban, 0,30); ?></td>
                              <td><?php echo $val->tgl_laporan; ?></td>
                              <?php if ($val->status=="Menunggu") { ?>
                              <td><mark style="background-color: orange; color: white;"><?php echo $val->status; ?></mark></td>
                              <td>
                                <a type="button" data-toggle="modal" data-target=".hh_<?php echo $idp; ?>" href="">detail</a>
                              </td>
                              <?php $menunggu++; } elseif ($val->status=="Diterima") { ?>
                              <td><mark style="background-color: blue; color: white;"><?php echo $val->status; ?></mark></td>
                              <td>
                                <a type="button" data-toggle="modal" data-target=".hh_<?php echo $idp; ?>" href="">Detail</a>
                              </td>
                              <?php $diterima++; } else { ?>
                              <td><mark style="background-color: red; color: white;"><?php echo $val->status; ?></mark></td>
                              <td>
                                <a type="button" data-toggle="modal" data-target=".hh_<?php echo $idp; ?>" href="">Detail</a>
                              </td>
                            <?php $ditolak++; } ?>
                            </tr>
                          <!-- Modal detail -->
                            <div class="modal fade hh_<?php echo $idp; ?>" id="<?php echo "indi".$val->id_indikator; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Detail <?php echo "Indikator ".$val->id_indikator; ?> </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <form>
                                     <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label"><?php echo "Indikator ".$val->id_indikator; ?> </label>
                                        <textarea type="text" class="form-control" id="exampleFormControlInput1" readonly=""><?php echo $val->nama_indikator; ?></textarea>
                                      </div>
                                      <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">Jawaban</label>
                                        <textarea type="text" class="form-control" id="exampleFormControlInput1"  readonly=""><?php echo $val->jawaban; ?></textarea>
                                      </div>
                                      <?php if ($val->status == "Menunggu") { ?>
                                      <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">status</label>
                                        <p><mark style="background-color: orange; color: white;">Menunggu</mark></p>
                                      </div>
                                      <?php }elseif ($val->status == "Diterima") { ?>
                                        <div class="mb-3">
                                          <label for="exampleFormControlInput1" class="form-label">status</label>
                                          <p><mark style="background-color:blue ; color: white;"><?php echo $val->status; ?></mark></p>
                                        </div>
                                        <?php }else { ?>
                                        <div class="mb-3">
                                          <label for="exampleFormControlInput1" class="form-label">status</label>
                                          <p><mark style="background-color:red ; color: white;"><?php echo $val->status; ?></mark></p>
                                        </div>
                                      <?php } if ($val->ket==NULL) {
                                        echo "";
                                      } else{?>
                                        <div class="mb-3">
                                          <label for="exampleFormControlInput1" class="form-label">Keterangan</label>
                                          <input type="text" class="form-control" id="exampleFormControlInput1" value="<?php echo $val->ket; ?>" readonly="">
                                        </div>
                                      <?php } ?>
                                    </form>
                                  </div>
                                  <div class="modal-footer">
                                    <?php if ($val->status == "Menunggu") { ?>
                                      <a type="button" class="btn btn-primary" data-toggle="modal" data-target=".edit_<?php echo $idp; ?>" href="" data-dismiss="modal">Edit</a>
                                      <a class="btn btn-warning tombolhapus" href="<?php echo site_url('Riwayat/hapus/'.$val->id_penilaian) ?>">hapus</a>
                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    <?php }elseif ($val->status == "Ditolak") { ?>
                                      <a type="button" class="btn btn-warning" data-toggle="modal" data-target=".edit_<?php echo $idp; ?>" href="" data-dismiss="modal">Revisi</a>
                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    <?php }else { ?>
                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    <?php } ?>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <!-- End Modal -->
                            <!-- Modal edit -->
                            <div class="modal fade edit_<?php echo $idp; ?>" id="<?php echo "indi".$val->id_indikator; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Detail <?php echo "Indikator ".$val->id_indikator; ?> </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <form action="<?php echo site_url('Riwayat/edit') ?>" method="POST">
                                      <input type="hidden" name="id_penilaian" value="<?php echo $val->id_penilaian; ?>">
                                     <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label"><?php echo "Indikator ".$val->id_indikator; ?> </label>
                                        <textarea type="text" class="form-control" id="exampleFormControlInput1" readonly=""><?php echo $val->nama_indikator; ?></textarea>
                                      </div>
                                      <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">Jawaban</label>
                                        <textarea type="text" name="jawaban" class="form-control" id="exampleFormControlInput1"><?php echo $val->jawaban; ?></textarea>
                                      </div>
                                        <?php if ($val->status == "Menunggu") { ?>
                                        <div class="mb-3">
                                          <label for="exampleFormControlInput1" class="form-label">status</label>
                                          <p><mark style="background-color: orange; color: white;">Menunggu</mark></p>
                                        </div>
                                        <?php }else { ?>
                                        <div class="mb-3">
                                          <label for="exampleFormControlInput1" class="form-label">status</label>
                                          <p><mark style="background-color:red ; color: white;"><?php echo $val->status; ?></mark></p>
                                        </div>
                                        <div class="mb-3">
                                          <label for="exampleFormControlInput1" class="form-label">Keterangan</label>
                                          <input type="text" class="form-control" id="exampleFormControlInput1" value="<?php echo $val->ket; ?>" readonly="">
                                        </div>
                                      <?php } ?>
                                      <button class="btn btn-primary">Save</button>
                                    </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <!-- End Modal -->
                          <?php } } ?>
                        </tbody>
                        
                    </table>
                </div>
                <div class="card-body">
                  <form action="<?php echo site_url('Riwayat/pdf') ?>" method="POST">
                    <input type="hidden" name="id_penilaian" value="<?php echo $val->id_penilaian; ?>">
                    <div class="row">
                      <div class="col-md-2">
                        <button class="btn btn-large btn-warning" type="button"><?php echo $menunggu; ?><br>Menunggu</button>
                      </div>
                      <div class="col-md-2">
                        <button class="btn btn-large btn-danger" type="button"><?php echo $ditolak; ?><br>Ditolak</button>
                      </div>
                      <div class="col-md-2">
                        <button class="btn btn-large btn-primary" type="button"><?php echo $diterima; ?><br>Diterima</button>
                      </div>
                      <?php 
                        $tot = $no-1;
                        if ($diterima == $tot) {?>

                      <div class="col-md-6">
                        <p align="right">
                        
                        <!-- <button ><i class="ti-file"></i> Save PDF</button> -->
                        <a class="btn btn-large btn-success" href="<?php echo site_url('Riwayat/print/'.$id_aktiv) ?>"><i class="ti-print"></i> Print</a>
                        </p>
                      </div>
                    <?php } ?>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        <?php $z++;
        } }else{
          echo "";
        } }  } ?>
        </div>
        <!-- content-wrapper ends -->
