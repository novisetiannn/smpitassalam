<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Ubah Data Berita</h1>

<!-- DataTales Example -->
<!-- <div class="card shadow mb-4"> -->
<form class="user" action="<?= base_url()?>berita/proses_ubah" method="POST" enctype="multipart/form-data" >

   <div class="form-group">
       <label for="">Judul</label>
       <input type="hidden" class="form-control form-control-user" name="id_berita" value="<?= $data['id_berita']?>" placeholder="Nama Pegawai" required>
       <input type="text" class="form-control form-control-user" name="judul_berita" value="<?= $data['judul_berita']?>" placeholder="JUDUL" required>
   </div>
   <div class="form-group">
       <label for="">ISI</label>
       <input type="text" class="form-control form-control-user" name="isi" value="<?= $data['isi']?>" placeholder="ISI" required>
   </div>
   <div class="form-group">
       <label for="">Gambar</label>
       <input type="file" class="form-control form-control-user" name="berita" accept="image/*">
   </div>
   <div class="form-group">
       <img src="<?= base_url('assets/gambar/berita/' . $data['gambar']) ?>" alt="Gambar" width="100">
   </div>
   <button type="submit" class="btn btn-primary ">
       Ubah
    </button>
   <hr>

</form>
<!-- </div> -->

</div>
<!-- /.container-fluid -->