<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Kurikulum</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>kurikulum/proses_ubah" method="POST">

   <div class="form-group">
       <label for="">Tahun</label>
       <input type="hidden" class="form-control form-control-user" name="id_kurikulum" value="<?= $data['id_kurikulum']?>" placeholder="tahun" required>
       <input type="text" class="form-control form-control-user" name="tahun" value="<?= $data['tahun']?>" placeholder="Tahun" required>
   </div>
   <div class="form-group">
       <label for="">Kurikulum</label>
       <input type="text" class="form-control form-control-user" name="kurikulum" value="<?= $data['kurikulum']?>" placeholder="Tempat Lahir" required>
   </div>
   
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->