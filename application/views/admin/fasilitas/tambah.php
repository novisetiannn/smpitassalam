<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Tambah Data Fasilitas</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>fasilitas/proses_tambah" method="POST" enctype="multipart/form-data">

   <div class="form-group">
       <label for="">Nama Fasilitas</label>
       <input type="text" class="form-control form-control-user" name="nama_fasilitas" placeholder="Judul" required>
   </div>
   <div class="form-group">
       <label for="">Gambar</label>
       <input type="file" class="form-control form-control-user" name="foto_fasilitas" accept="image/*" required>
   </div>
   
   
   <button type="submit" class="btn btn-primary ">
       Tambah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->