<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Data Prestasi</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
    <a href="<?= base_url()?>prestasi/tambah_data" title="Tambah" class="btn btn-success btn-icon-split">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-plus"></i>
                                        </span>
                                        
                                    </a>
    </div>
    <div class="card-body">
        
      <?= $this->session->flashdata('pesan')?>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Gambar</th>
                        <th>Jenis Prestasi</th>
                        <th>Prestasi</th>
                        <th>Deskripsi Prestasi</th>
                        <th>Tahun Prestasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
               
                <tbody>
                    <?php
                    $no= 1;
                    foreach($data as $d){?>
                    <tr>
                        <td><?= $no++?></td>
                        <td>
                            <?php if (!empty($d['gambar'])) { ?>
                                <img src="<?= base_url('assets/gambar/prestasi/' . $d['gambar']) ?>" alt="Gambar" width="100">
                            <?php } else { ?>
                                Tidak ada gambar
                            <?php } ?>
                        </td>
                        <td><?= $d['jenis_prestasi']?></td>
                        <td><?= $d['prestasi']?></td>
                        <td><?= $d['deskripsi_prestasi']?></td>
                        <td><?= $d['tahun_prestasi']?></td>
                       
                        
                        <td>
                        <!-- <a href="<?= base_url('detail_prestasi/detail_data/'. $d['id_prestasi'])?>" title="Detail" class="btn btn-success btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </a> -->
                            <a href="<?= base_url('prestasi/ubah_data/'. $d['id_prestasi'])?>" title="Ubah" class="btn btn-primary btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fas fa-edit"></i>
                                </span>  
                            </a>
                            <a href="<?= base_url('prestasi/hapus_data/'. $d['id_prestasi'])?>" title="Hapus" class="btn btn-danger btn-icon-split" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <span class="icon text-white-50">
                                    <i class="fas fa-trash"></i>
                                </span>
                            </a>

                        </td>
                    </tr>
                    <?php }?>
                  
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
<!-- /.container-fluid -->