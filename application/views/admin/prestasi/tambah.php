<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Tambah Data Prestasi</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>prestasi/proses_tambah" method="POST" enctype="multipart/form-data">
<div class="form-group">
       <label for="">Gambar</label>
       <input type="file" class="form-control form-control-user" name="prestasi" accept="image/*" required>
   </div>
   <div class="form-group">
       <label for="">Jenis Prestasi</label>
       <input type="text" class="form-control form-control-user" name="jenis_prestasi" placeholder="Jenis" required>
   </div>
   <div class="form-group">
       <label for="">Prestasi</label>
       <input type="text" class="form-control form-control-user" name="prestasi" placeholder="Prestasi" required>
   </div>
   <div class="form-group">
       <label for="">Deskripsi Prestasi</label>
       <input type="text" class="form-control form-control-user" name="deskripsi_prestasi" placeholder="deskripsi" required>
   </div>
   <div class="form-group">
       <label for="">Tahun Prestasi</label>
       <input type="number" class="form-control form-control-user" name="tahun_prestasi" placeholder="Tahun" required>
   </div>
   
   
   
   <button type="submit" class="btn btn-primary ">
       Tambah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->