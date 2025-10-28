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
                    <p class="card-title text-md-left">Daftar Domain</p>
                  </div>
                  <div class="card-body">
                    <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr class="heading">
                          <th class="column-title">No</th>
                          <th class="column-title">Domain</th>
                          <th class="column-title">Keterangan</th>
                          <th class="column-title">Audit</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                        $no = 1;
                        foreach ($domain as $val) { ?>
                            <tr>
                              <td><?php echo $no++; ?></td>
                              <td><?php echo $val->domain; ?></td>
                              <td><?php echo $val->nama_domain; ?></td>
                              <?php if ($val->id_audit == 1) { ?>
                                <td><?php echo "IPPD"; ?></td>
                              <?php }else { ?>
                                <td><?php echo $val->nama_audit; ?></td>
                              <?php } ?>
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
