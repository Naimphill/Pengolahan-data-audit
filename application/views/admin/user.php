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
                    <p class="card-title text-md-left">Daftar User</p>
                  </div>
                  <div class="card-body">
                    <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr class="heading">
                          <th class="column-title">No</th>
                          <th class="column-title">Nama</th>
                          <th class="column-title">Username</th>
                          <th class="column-title">Level</th>
                          <th class="column-title">Foto</th>
                          <th class="column-title">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                        $no = 1;
                        foreach ($user as $val) { ?>
                          <?php if ($val->level == 1) {
                            $val->level = "Admin";
                          }else{
                            $val->level = "User";
                          } ?>
                            <tr>
                              <td><?php echo $no++; ?></td>
                              <td><?php echo $val->nama_lengkap; ?></td>
                              <td><?php echo $val->username; ?></td>
                              <td><?php echo $val->level; ?></td>
                              <td>
                                <?php if ($val->foto == null) { ?>
                                  <img src="<?php echo base_url('upload_profil/p.jpg') ?>" alt="profile"/>
                                <?php }else{ ?>
                                <img src="<?php echo base_url('upload_profil/'. $val->foto) ?> "></td>
                                <?php } ?>
                              <td><a href="">Edit</a></td>
                            </tr>
                          <?php } ?>
                        </tbody>
                    </table>
                </div>
              </div>
            </div>


          </div>
        </div>
        <!-- content-wrapper ends -->
