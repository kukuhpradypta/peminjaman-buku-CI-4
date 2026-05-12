<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?= base_url('admin/master-data-buku'); ?>">Master Data Buku</a></li>
            <li class="active">Edit Data Buku</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Edit Buku</h3>
                    <hr />
                    <form action="<?php echo base_url('admin/update-buku');?>" method="post" enctype="multipart/form-data">
                        <div class="form-group col-md-6">
                            <label>Judul Buku</label>
                            <input type="text" class="form-control" name="judul_buku" value="<?= $data_buku['judul_buku']; ?>" placeholder="Masukkan Judul Buku" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Pengarang</label>
                            <input type="text" class="form-control" name="pengarang" value="<?= $data_buku['pengarang']; ?>" placeholder="Masukkan Nama Pengarang" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Penerbit</label>
                            <input type="text" class="form-control" name="penerbit" value="<?= $data_buku['penerbit']; ?>" placeholder="Masukkan Nama Penerbit" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Tahun</label>
                            <input type="text" class="form-control" name="tahun" value="<?= $data_buku['tahun']; ?>" placeholder="Masukkan Tahun" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Jumlah Eksemplar</label>
                            <input type="text" class="form-control" name="jumlah_eksemplar" value="<?= $data_buku['jumlah_eksemplar']; ?>" placeholder="Masukkan Jumlah Eksemplar" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Kategori Buku</label>
                            <select class="form-control" name="kategori_buku" required="required">
                                <option value="">-- Pilih Kategori Buku --</option>
                                <?php foreach ($data_kategori as $kategori) { ?>
                                <option value="<?= $kategori['id_kategori']; ?>" <?= ($kategori['id_kategori'] == $data_buku['id_kategori']) ? 'selected' : ''; ?>><?= $kategori['nama_kategori']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Keterangan</label>
                            <input type="text" class="form-control" name="keterangan" value="<?= $data_buku['keterangan']; ?>" placeholder="Masukkan Keterangan">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Rak</label>
                            <select class="form-control" name="rak" required="required">
                                <option value="">-- Pilih Rak --</option>
                                <?php foreach ($data_rak as $rak) { ?>
                                <option value="<?= $rak['id_rak']; ?>" <?= ($rak['id_rak'] == $data_buku['id_rak']) ? 'selected' : ''; ?>><?= $rak['nama_rak']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Cover Buku</label><br>
                            <img src="<?= base_url('Assets/CoverBuku/' . $data_buku['cover_buku']); ?>" width="300" class="img-responsive" style="margin-bottom:10px;"><br>
                            <input type="file" class="form-control" name="cover_buku">
                            <small class="text-muted">Format file yang diizinkan : jpg, jpeg, png Maksimal ukuran 1 MB</small>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>E-Book</label><br>
                            <iframe src="<?= base_url('Assets/E-Book/' . $data_buku['e_book']); ?>" width="100%" height="300" style="margin-bottom:10px;"></iframe><br>
                            <input type="file" class="form-control" name="e_book">
                            <small class="text-muted">Format file yang diizinkan : pdf Maksimal ukuran 10 MB</small>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <button type="reset" class="btn btn-danger">Batal</button>
                        </div>
                        <div style="clear:both;"></div>
                    </form>
                </div>
            </div>
        </div>
    </div><!--/.row-->

</div>
