<!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                
                  <div class="card-header">
                    <p class="card-title text-md-left">Profil</p>
                  </div>
                  <div class="card-body">
                  <p class="card-title text-md-left"><?php echo $user->nama_lengkap; ?></p>
                  <form>
                    <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Nama</label>
                      <input type="text" class="form-control" id="exampleFormControlInput1" value="<?php echo $user->nama_lengkap; ?>" readonly="">
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Username</label>
                      <input type="email" class="form-control" id="exampleFormControlInput1" value="<?php echo $user->username; ?>" readonly="">
                    </div>
                    <!-- <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Password</label>
                      <input type="password" class="form-control" id="exampleFormControlInput1" value="<?php //echo $user->password; ?>" readonly="">
                    </div> -->
                    <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Foto</label>
                    </div>
                    <!-- Button trigger modal -->
                      <?php if ($user->foto == null) {?>                      
                      <a type="button" data-toggle="modal" data-target=".bd-example-modal-lg"><img style="width: 200px; height: 200px;" src="<?php echo base_url('upload_profil/p.jpg') ?>" class="img-fluid" alt="<?php echo $user->nama_lengkap; ?>"></a>
                    <?php }else { ?>
                     <a type="button" data-toggle="modal" data-target=".bd-example-modal-lg"><img style="width: 200px; height: 200px;" src="<?php echo base_url('upload_profil/'. $user->foto) ?>" class="img-fluid" alt="<?php echo $user->nama_lengkap; ?>"></a>
                    <?php } ?>


                    <!-- Modal -->
                    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Foto</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <center>
                            <?php if ($user->foto == null) {?>                      
                                <img style="width: 700px; height: 700px;" src="<?php echo base_url('upload_profil/p.jpg') ?>" class="img-fluid" alt="<?php echo $user->nama_lengkap; ?>">
                              <?php }else { ?>
                                <img style="width: 700px; height: 700px;" src="<?php echo base_url('upload_profil/'. $user->foto) ?>" class="img-fluid" alt="<?php echo $user->nama_lengkap; ?>">
                              <?php } ?>
                            </center>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                      <br><br><center>
                    <div class="mb-3">
                      <a class="btn btn-lg btn-block btn-primary" href="<?php echo site_url('Dashboard/form_profile/' .$this->session->userdata('id_user')) ?>">Edit</a>
                    </div></center>
                  </form>
                </div>
              </div>
            </div>


          </div>
        </div>
        <!-- content-wrapper ends -->
