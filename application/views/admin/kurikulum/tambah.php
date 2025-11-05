<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Tambah Data Kurikulum</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>kurikulum/proses_tambah" method="POST" enctype="multipart/form-data">

   <div class="form-group">
       <label for="">Tahun</label>
       <input type="text" class="form-control form-control-user" name="tahun" placeholder="Tahun" required>
   </div>
   <div class="form-group">
       <label for="">Kurikulum</label>
       <input type="text" class="form-control form-control-user" name="kurikulum" placeholder="Kurikulum" required>
   </div>
   
   <button type="submit" class="btn btn-primary ">
       Tambah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->