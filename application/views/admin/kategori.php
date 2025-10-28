<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="d-flex justify-content-between align-items-center">
                </div>
            </div>
        </div>
        <?php if ($this->session->flashdata('flash')): ?>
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
                                    Data Kategori Assets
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
                                    <th class="column-title">Nama Kategori</th>
                                    <th class="column-title">Jenis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($kategori as $kat) {
                                    $idk = $kat->id_kat; ?>
                                <tr>
                                    <td>
                                        <?php echo $no++; ?>
                                    </td>
                                    <td>
                                        <?php echo $kat->nama_kategori; ?>
                                    </td>
                                    <td>
                                        <?php echo $kat->jenis; ?>
                                    </td>
                                    <td>
                                        <a type="button" data-toggle="modal" data-target=".hh_<?php echo $idk; ?>"href="">Edit</a> | 
                                        <a class="tombolhapus" href="<?php echo site_url('admin/asset/kategori_hapus/'. $idk) ?>">Hapus</a>
                                    </td>
                                </tr>
                                <!-- Modal Edit-->
                                <div class="modal fade hh_<?php echo $idk; ?>" id="hh_<?php echo $idk; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Kategori Barang</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST" action="<?php echo site_url('admin/asset/edit_kategori/'.$idk); ?>">
                                                    <div class="mb-3">
                                                        <label for="exampleFormControlInput1" class="form-label">Jenis Barang</label>
                                                        <input type="text" class="form-control" name="nama_kategori" value="<?php echo $kat->nama_kategori; ?>" id="exampleFormControlInput1">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="exampleFormControlInput1" class="form-label">Status</label>
                                                        <select class="form-control" name="jenis">
                                                            <option value="<?php echo $kat->jenis; ?>"><?php echo $kat->jenis; ?></option>
                                                            <option value="Elektronik">Elektronik</option>
                                                            <option value="Non-Elektronik">Non-Elektronik</option>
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
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- content-wrapper ends -->

<!-- Modal Add-->
<div class="modal fade add" id="add" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Kategori</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?php echo site_url('admin/asset/add_kategori'); ?>">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Jenis Barang</label>
                        <input type="text" class="form-control" name="nama_kategori" id="exampleFormControlInput1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Status</label>
                        <select class="form-control" name="jenis">
                            <option value="Elektronik">Elektronik</option>
                            <option value="Non-Elektronik">Non-Elektronik</option>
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