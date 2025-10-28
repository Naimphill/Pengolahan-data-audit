
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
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
                    <p class="card-title text-md-left">Edit Profil</p>
                  </div>
                  <div class="card-body">
                  <p class="card-title text-md-left"><?php echo $user->nama_lengkap; ?></p>
                  <form enctype="multipart/form-data" method="POST" action="<?php echo site_url('Dashboard/save_profile'); ?>">
                    <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Nama</label>
                      <input type="text" class="form-control" name="nama_lengkap" id="exampleFormControlInput1" value="<?php echo $user->nama_lengkap; ?>">
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Username</label>
                      <input type="email" class="form-control" name="username" id="exampleFormControlInput1" value="<?php echo $user->username; ?>">
                    </div>
                    <!-- <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Password</label>
                      <input type="password" class="form-control" id="exampleFormControlInput1" value="<?php //echo $user->password; ?>" readonly="">
                    </div> -->
                    <div class="mb-3">
                      <label for="exampleFormControlInput1" class="form-label">Foto lama</label>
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
                    </div><br><br><br>
                      <label for="exampleFormControlInput1" class="form-label">Upload Foto Baru</label>

                    <div class="input-group mb-3">
                      <div class="custom-file">
                        <input id="file-upload" type="file" name="foto" class="custom-file-input" id="inputGroupFile01">
                        <label class="custom-file-label" id="file-name">Choose file</label>
                      </div>
                    </div>
                    <center><div class="mb-3">
                      <button type="submit" class="btn btn-primary">Save</button>
                      <a class="btn btn-danger" href="javascript:window.history.go(-1);">Back</a>
                    </div></center>
                  </form>
                </div>
              </div>
            </div>


          </div>
        </div>
        <!-- content-wrapper ends -->
<script>
  document.querySelector("#file-upload").onchange = function(){
    document.querySelector("#file-name").textContent = this.files[0].name;
  }
</script>

  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>