<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Misi</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>misi/proses_ubah" method="POST">

   <div class="form-group">
       <label for="">Isi Misi</label>
       <input type="hidden" class="form-control form-control-user" name="id_misi" value="<?= $data['id_misi']?>" placeholder="Nama Pegawai" required>
       <input type="text" class="form-control form-control-user" name="isi_misi" value="<?= $data['isi_misi']?>" placeholder="Isi Misi" required>
   </div>
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->