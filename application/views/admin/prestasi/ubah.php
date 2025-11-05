<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Prestasi</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>prestasi/proses_ubah" method="POST" enctype="multipart/form-data" >


   <div class="form-group">
       <label for="">Jenis Prestasi</label>
       
       <input type="text" class="form-control form-control-user" name="jenis_prestasi" value="<?= $data['jenis_prestasi']?>" placeholder="JUDUL" required>
   </div>
   <div class="form-group">
       <label for="">Prestasi</label>
       
       <input type="text" class="form-control form-control-user" name="prestasi" value="<?= $data['prestasi']?>" placeholder="JUDUL" required>
   </div>
   <div class="form-group">
       <label for="">Deskripsi Prestasi</label>
       <input type="hidden" class="form-control form-control-user" name="id_prestasi" value="<?= $data['id_prestasi']?>" placeholder="Nama Pegawai" required>
       <input type="text" class="form-control form-control-user" name="deskripsi_prestasi" value="<?= $data['deskripsi_prestasi']?>" placeholder="JUDUL" required>
   </div>
   <div class="form-group">
       <label for="">Tahun Prestasi</label>
       
       <input type="text" class="form-control form-control-user" name="tahun_prestasi" value="<?= $data['tahun_prestasi']?>" placeholder="JUDUL" required>
   </div>
   
   <div class="form-group">
       <label for="">Gambar</label>
       <input type="file" class="form-control form-control-user" name="prestasi" accept="image/*">
   </div>
   <div class="form-group">
       <img src="<?= base_url('assets/gambar/prestasi/' . $data['gambar']) ?>" alt="Gambar" width="100">
   </div>
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->