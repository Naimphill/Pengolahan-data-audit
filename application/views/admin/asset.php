<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="d-flex justify-content-between align-items-center">
                </div>
            </div>
        </div>
        <?php if ($this->session->flashdata('flash')):  ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
        <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
        <div class="">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-10">
                                <p class="card-title text-md-left">
                                    Data Assets "Barang"
                                </p>
                            </div>
                            <div class="col-md-2">
                                <a class="btn btn-primary" type="button" data-toggle="modal" data-target=".add" href="">Tambah</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr class="heading">
                                    <th class="column-title">No</th>
                                    <th class="column-title">Jenis</th>
                                    <th class="column-title">Merek</th>
                                    <th class="column-title">th Perolehan</th>
                                    <th class="column-title">Status</th>
                                    <th class="column-title">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                $no = 1;
                foreach ($kategori as $kat) { 
                  foreach ($barang as $key) {
                    if ($key->id_kat == $kat->id_kat) {
                        $idb = $key->id_barang;?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $kat->nama_kategori; ?></td>
                            <td><?php echo $key->merek; ?></td>
                            <td><?php echo $key->th_perolehan; ?></td>
                            <td><mark><?php echo $key->status; ?></mark></td>
                            <td>
                                <a type="button" data-toggle="modal" data-target=".hh_<?php echo $idb; ?>" href="">Edit</a> | 
                                <a class="tombolhapus" href="<?php echo site_url('admin/asset/barang_hapus/' . $idb) ?>">Hapus</a>
                            </td>
                        </tr>
                        <!-- Modal edit -->
                        <div class="modal fade hh_<?php echo $idb; ?>" id="" tabindex="-1" role="dialog"aria-labelledby="myLargeModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Tambah Data Barang</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="<?php echo site_url('admin/asset/edit_barang/'.$idb); ?>">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">Kategori Barang</label>
                                                <select class="form-control" name="id_kat">
                                                    <option value="<?php echo $kat->id_kat; ?>"><?php echo $kat->nama_kategori; ?></option>
                                                    <?php foreach ($kategori as $val) { ?>
                                                    <option value="<?php echo $val->id_kat; ?>">
                                                        <?php echo $val->nama_kategori; ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">Merek</label>
                                                <input type="text" name="merek" value="<?php echo $key->merek; ?>" class="form-control" id="exampleFormControlInput1">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">Tahun Perolehan</label>
                                                <input type="year" name="th_perolehan" value="<?php echo $key->th_perolehan; ?>" class="form-control" id="exampleFormControlInput1">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">Status</label>
                                                <select class="form-control" name="status">
                                                    <option value="<?php echo $key->status; ?>"><?php echo $key->status; ?></option>
                                                    <option value="Dipakai Normal">Dipakai Normal</option>
                                                    <option value="Dipakai Rusak">Dipakai Rusak</option>
                                                    <option value="Tidak Dipakai Normal">Tidak Dipakai Normal</option>
                                                    <option value="Tidak Dipakai Rusak">Tidak Dipakai Rusak</option>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Kirim</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } } }?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- content-wrapper ends -->
    <!-- Modal Add-->
    <div class="modal fade add" id="add" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Data Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="<?php echo site_url('admin/asset/add_barang'); ?>">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Kategori Barang</label>
                            <select class="form-control" name="id_kat">
                                <?php foreach ($kategori as $val) { ?>
                                    <option value="<?php echo $val->id_kat; ?>"><?php echo $val->nama_kategori; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Merek</label>
                            <input type="text" name="merek" class="form-control" id="exampleFormControlInput1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Tahun Perolehan</label>
                            <input type="year" name="th_perolehan" class="form-control" id="exampleFormControlInput1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Status</label>
                            <select class="form-control" name="status">
                                <option value="Dipakai Normal">Dipakai Normal</option>
                                <option value="Dipakai Rusak">Dipakai Rusak</option>
                                <option value="Tidak Dipakai Normal">Tidak Dipakai Normal</option>
                                <option value="Tidak Dipakai Rusak">Tidak Dipakai Rusak</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>