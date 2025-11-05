
<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Data Foto prestasi</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
    <a href="<?= base_url()?>detail_prestasi/tambah_data/<?= $id_prestasi?>" title="Tambah" class="btn btn-success btn-icon-split">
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
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
               
                <tbody>
                    <?php
                    $no= 1;
                    foreach($data as $d){?>
                    <tr>
                        <td><?= $no++?></td>
                        <td><img src="<?= base_url('assets/gambar/prestasi/' . $d['foto']) ?>" alt="Gambar prestasi" width="100"></td>

                        
                        
                        <td>
                            <a href="<?= base_url('detail_prestasi/ubah_data/'. $d['id_foto'])?>" title="Ubah" class="btn btn-primary btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fas fa-edit"></i>
                                </span>  
                            </a>
                            <a href="<?= base_url('detail_prestasi/hapus_data/'. $d['id_foto'])?>" title="Hapus" class="btn btn-danger btn-icon-split" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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