<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Program Unggulan</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>program_unggulan/proses_ubah" method="POST">

   <div class="form-group">
       <label for="">Isi Program Unggulan</label>
       <input type="hidden" class="form-control form-control-user" name="id_program" value="<?= $data['id_program']?>" placeholder="Program Unggulan" required>
       <input type="text" class="form-control form-control-user" name="program" value="<?= $data['program']?>" placeholder="Isi Program Unggulan" required>
   </div>
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->