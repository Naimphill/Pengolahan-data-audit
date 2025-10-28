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
                    <p class="card-title text-md-left">Daftar Indikator</p>
                  </div>
                  <div class="card-body">
                    <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr class="heading">
                          <th class="column-title">No</th>
                          <th class="column-title">Indikator</th>
                          <th class="column-title">Keterangan</th>
                          <th class="column-title">Aktivitas</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                        $no = 1;
                        foreach ($indi as $val) { ?>
                            <tr>
                              <td><?php echo $no++; ?></td>
                              <td><?php echo $val->indikator; ?></td>
                              <td><?php echo substr($val->nama_indikator, 0, 60)."..."; ?></td>
                              <td><?php echo substr($val->nama_aktivitas, 0,20)."..."; ?></td>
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
