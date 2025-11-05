<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Tambah Data Berita</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>berita/proses_tambah" method="POST" enctype="multipart/form-data">

<div class="form-group">
       <label for="">Gambar</label>
       <input type="file" class="form-control form-control-user" name="berita" accept="image/*" required>
   </div>
   <div class="form-group">
       <label for="">Judul</label>
       <input type="text" class="form-control form-control-user" name="judul_berita" placeholder="Judul" required>
   </div>
   <div class="form-group">
       <label for="">ISI</label>
       <input type="text" class="form-control form-control-user" name="isi" placeholder="ISI Berita" required>
   </div>
   
   
   <button type="submit" class="btn btn-primary ">
       Tambah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->