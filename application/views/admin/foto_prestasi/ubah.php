<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Prestasi</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>detail_prestasi/proses_ubah" method="POST" enctype="multipart/form-data" >

<input type="hidden" class="form-control form-control-user" name="id_foto" value="<?= $data['id_foto']?>" placeholder="Nama Pegawai" required>
<input type="hidden" class="form-control form-control-user" name="id_prestasi" value="<?= $data['id_prestasi']?>" placeholder="Nama Pegawai" required>
<div class="form-group">
       <label for="">Gambar</label>
       <input type="file" class="form-control form-control-user" name="foto" accept="image/*" required>
   </div>
   <div class="form-group">
       <img src="<?= base_url('assets/gambar/prestasi/' . $data['foto']) ?>" alt="Gambar prestasi" width="100">
   </div>
   
   
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->