<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Tambah Data Misi</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>misi/proses_tambah" method="POST" enctype="multipart/form-data">

   <div class="form-group">
       <label for="">Isi Misi</label>
       <input type="text" class="form-control form-control-user" name="isi_misi" placeholder="Isi Misi" required>
   </div>
   
   <button type="submit" class="btn btn-primary ">
       Tambah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->