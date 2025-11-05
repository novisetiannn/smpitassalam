<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Visi</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>visi/proses_ubah" method="POST">

   <div class="form-group">
       <label for="">Isi Visi</label>
       <input type="hidden" class="form-control form-control-user" name="id_visi" value="<?= $data['id_visi']?>" placeholder="Nama Pegawai" required>
       <input type="text" class="form-control form-control-user" name="isi_visi" value="<?= $data['isi_visi']?>" placeholder="Isi Misi" required>
   </div>
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->