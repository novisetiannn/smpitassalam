<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Tambah Data Program Unggulan</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>program_unggulan/proses_tambah" method="POST" enctype="multipart/form-data">

   <div class="form-group">
       <label for="">Isi Program Unggulan</label>
       <input type="text" class="form-control form-control-user" name="program" placeholder="program" required>
   </div>
   
   <button type="submit" class="btn btn-primary ">
       Tambah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->