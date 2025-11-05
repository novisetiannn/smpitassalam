<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Galeri</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>galeri/proses_ubah" method="POST" enctype="multipart/form-data" >

    <div class="form-group">
       <label for="">Gambar</label>
       <input type="hidden" class="form-control form-control-user" name="id_foto" value="<?= $data['id_foto']?>" placeholder="Nama Pegawai" required>
       <input type="file" class="form-control form-control-user" name="gambar" accept="image/*" required>
   </div>
   
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->