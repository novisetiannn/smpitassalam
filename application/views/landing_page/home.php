

  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div class="hero-container" data-aos="zoom-in" data-aos-delay="100">
      <h1 class="mb-4 pb-0">SELAMAT DATANG<br><span>SMP IT ASSALAM</span></h1>
    </div>
  </section><!-- End Hero Section -->

  <main id="">

  <section id="berita" class="section-with-bg">

<div class="container" data-aos="fade-up">
  <div class="section-header">
    <h2>berita</h2>
    
  </div>

  <div class="row" data-aos="fade-up" data-aos-delay="100">
    <?php $no= 1; foreach($berita as $d){?>
      <div class="col-lg-3 col-md-6">
        <div class="hotel">
          <div class="hotel-img">
            <img src="<?= base_url('assets/gambar/berita/' . $d['gambar']) ?>" alt="Hotel 1" class="img-fluid">
          </div>
          <h3 class="text-center"><a class="text-danger" href="<?= base_url('landing_page/baca_berita/'. $d['id_berita'] )?>"><b><?= $d['judul_berita']?></b></a></h3>
          <p class="text-center"><?= longdate_indo($d['tgl_berita'])?></p>
          <!-- <div class="stars">
            </div> -->
          </div>
        </div>
        <?php }?>
        <div class="row" data-aos="fade-up" data-aos-delay="100">
    <div class="col-md-10"> <!-- Bagian utama dengan lebar 10 kolom -->
        <!-- Konten lainnya di sini -->
    </div>
    <div class="col-md-2 text-right"> <!-- Bagian untuk "View all" dengan lebar 2 kolom dan posisi teks ke kanan -->
        <a class="text" href="<?= base_url('landing_page/view_all_berita')?>">View all</a>
    </div>
</div>
  </div>
    
    
    

</section><!-- End Hotels Section -->

    <section id="visi" class="section-with-bg ">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2>Visi</h2>
        </div>
        <p class="text-center"><?= $visi['isi_visi']?></p>

        <div class="section-header">
          <h2>Misi</h2>
        </div>
        <ul class="mb-4">
        <?php $no= 1; 
        foreach($misi as $d){?>
           <li><?= $d['isi_misi']?></li>
          <?php }?>
        </ul>

      </div>
    </section><!-- End Hero Section -->

    

    <!-- ======= Hotels Section ======= -->
    <section id="pengelola" class="section-with-bg">

      <div class="container" data-aos="fade-up">
        <div class="section-header">
          <h2>Pengelola sekolah</h2>
        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="100">


        <table id="example2" class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jabatan</th>
                <th>Pendidikan Terakhir</th>
              </tr>
            </thead>
            <tbody>
            <?php
                    $no= 1;
                    foreach($pengelola as $d){?>
                    <tr>
                        <td><?= $no++?></td>
                        <td><?= $d['nama_pegawai']?></td>
                        <td><?= $d['tempat_lahir']?></td>
                        <td><?= date('d/m/Y', strtotime($d['tanggal_lahir'])) ?></td>
                        <td><?= $d['jabatan']?></td>
                        <td><?= $d['pendidikan_terakhir']?></td>
                    </tr>
                    <?php }?>
            </tbody>
          </table>
          
          
        </div>
          

    </section><!-- End Hotels Section -->

    <!-- Kurikulum Section -->
    <section id="kurikulum" class="section-with-bg">
      <div class="container" data-aos="fade-up">
        <div class="section-header ">
          <h2>Kurikulum</h2>
          
        </div>

        <div class="tab-content row justify-content-center" data-aos="fade-up" data-aos-delay="200">

        <table id="example2" class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Tahun</th>
                <th>Keterangan Kurikulum</th>

              </tr>
            </thead>
            <tbody>
            <?php
                    $no= 1;
                    foreach($kurikulum as $d){?>
                    <tr>
                        <td><?= $no++?></td>
                        <td><?= $d['tahun']?></td>
                        <td><?= $d['kurikulum']?></td>
                    </tr>
                    <?php }?>
            </tbody>
          </table>

          

        </div>

      </div>

    </section><!-- End kurikulum Section -->

    <!-- ======= prestasi ======= -->
    <section id="hotels" class="section-with-bg">

      <div class="container" data-aos="fade-up">
        <div class="section-header">
          <h2>prestasi</h2>
          
        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="100">


          <?php $no= 1; foreach($prestasi as $d){?>
          <div class="col-lg-4 col-md-6">
            <div class="hotel">
              <div class="hotel-img">
                <img src="<?= base_url('assets/gambar/prestasi/' . $d['gambar']) ?>" alt="Hotel 1" class="img-fluid">
              </div>
              <h3><a href="#"><?= $d['jenis_prestasi']?></a></h3>
              <div class="stars">
                <i class=""><?= $d['prestasi']?></i>
                <i class=""><?= $d['tahun_prestasi']?></i>
              </div>
              <p><?= $d['deskripsi_prestasi']?></p>
            </div>
          </div>
          <?php }?>
          <div class="row" data-aos="fade-up" data-aos-delay="100">
            <div class="col-md-10"> <!-- Bagian utama dengan lebar 10 kolom -->
                <!-- Konten lainnya di sini -->
            </div>
            <div class="col-md-2 text-right"> <!-- Bagian untuk "View all" dengan lebar 2 kolom dan posisi teks ke kanan -->
                <a class="text" href="<?= base_url('landing_page/view_all_prestasi')?>">View all</a>
            </div>
        </div>

          
        </div>
          

    </section><!-- End prestasi Section -->

    <!-- ======= Ekstrakurikuler Section ======= -->
    <section id="eskuls">
      <div class="container" data-aos="fade-up">
        <div class="section-header">
          <h2>Ekstrakurikuler</h2>
        </div>

        <div class="row">
          <?php foreach($ekstrakurikuler as $d){?>
          <div class="col-lg-4 col-md-6">
            <div class="eskul" data-aos="fade-up" data-aos-delay="100">
              <img src="<?= base_url('assets/gambar/ekstrakurikuler/' . $d['foto_eskul']) ?>" alt="Speaker 1" class="img-fluid">
              <div class="details">
                <h3><a href="eskul-details.html"><?= $d['nama_eskul']?></a></h3>
                <!-- <p>Quas alias incidunt</p> -->
              </div>
            </div>
          </div>
          <?php }?>
          
        </div>
      </div>

    </section><!-- End Fasilitas Section -->

    <!-- ======= Fasilitas Section ======= -->
    <section id="speakers">
      <div class="container" data-aos="fade-up">
        <div class="section-header">
          <h2>Fasilitas</h2>
        </div>

        <div class="row">
          <?php foreach($fasilitas as $d){?>
          <div class="col-lg-4 col-md-6">
            <div class="speaker" data-aos="fade-up" data-aos-delay="100">
              <img src="<?= base_url('assets/gambar/fasilitas/' . $d['foto_fasilitas']) ?>" alt="Speaker 1" class="img-fluid">
              <div class="details">
                <h3><a href="speaker-details.html"><?= $d['nama_fasilitas']?></a></h3>
                <!-- <p>Quas alias incidunt</p> -->
              </div>
            </div>
          </div>
          <?php }?>
          
        </div>
      </div>

    </section><!-- End Fasilitas Section -->

    <!-- ======= program unggulan Section ======= -->
    <section id="program">
      <div class="container" data-aos="fade-up">
        <div class="section-header">
          <h2>Program Unggulan</h2>
        </div>

        <div class="row">
        <ul class="mb-4">
        <?php $no= 1; 
        foreach($program as $d){?>
           <li><?= $d['program']?></li>
          <?php }?>
        </ul>
          
        </div>
      </div>

    </section><!-- End program unggulan Section -->
    

    
    <!-- ======= Contact Section ======= -->
    <section id="contact" class="section-bg">

      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2>Contact Us</h2>
        </div>

        <div class="row contact-info">

          <div class="col-md-4">
            <div class="contact-address">
              <i class="bi bi-instagram"></i>
              <h3>Instagram</h3>
              <address>@smp_it_assalam_pelaihari</address>
            </div>
          </div>

          <div class="col-md-4">
            <div class="contact-phone">
              <i class="bi bi-phone"></i>
              <h3>Phone Number</h3>
              <p><a href="tel:+155895548855">085245440071</a></p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="contact-email">
              <i class="bi bi-envelope"></i>
              <h3>Email</h3>
              <p><a href="mailto:info@example.com">.com</a></p>
            </div>
          </div>

        </div>

        <!-- <div class="form">
          <form action="forms/contact.php" method="post" role="form" class="php-email-form">
            <div class="row">
              <div class="form-group col-md-6">
                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
              </div>
              <div class="form-group col-md-6 mt-3 mt-md-0">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
              </div>
            </div>
            <div class="form-group mt-3">
              <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
            </div>
            <div class="form-group mt-3">
              <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
            </div>
            <div class="my-3">
              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Your message has been sent. Thank you!</div>
            </div>
            <div class="text-center"><button type="submit">Send Message</button></div>
          </form>
        </div> -->

      </div>
    </section>
    <!-- End Contact Section -->

  </main><!-- End #main -->

 