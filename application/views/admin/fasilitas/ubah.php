<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Fasilitas</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>fasilitas/proses_ubah" method="POST" enctype="multipart/form-data" >

   <div class="form-group">
       <label for="">Nama Fasilitas</label>
       <input type="hidden" class="form-control form-control-user" name="id_fasilitas" value="<?= $data['id_fasilitas']?>" placeholder="Nama Pegawai" required>
       <input type="text" class="form-control form-control-user" name="nama_fasilitas" value="<?= $data['nama_fasilitas']?>" placeholder="JUDUL" required>
   </div>
   <div class="form-group">
       <label for="">Gambar</label>
       <input type="file" class="form-control form-control-user" name="foto_fasilitas" accept="image/*">
   </div>
   <div class="form-group">
       <img src="<?= base_url('assets/gambar/fasilitas/' . $data['foto_fasilitas']) ?>" alt="Gambar fasilitas" width="100">
   </div>
   
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->