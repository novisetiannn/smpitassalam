<section id="hero">
    <div class="hero-container" data-aos="zoom-in" data-aos-delay="100">
      <h1 class="mb-4 pb-0">PRESTASI<br><span>SMP IT ASSALAM</span></h1>
    </div>
  </section><!-- End Hero Section -->
<section id="prestasi" class="section-with-bg">

<div class="container" data-aos="fade-up">
  <div class="section-header">
    <h2>Prestasi</h2>
    
  </div>

  <div class="row" data-aos="fade-up" data-aos-delay="100">
  <?php $no= 1; foreach($data as $d){?>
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
  </div>
    
    
    

</section><!-- End Hotels Section -->