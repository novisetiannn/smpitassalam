

  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div class="hero-container" data-aos="zoom-in" data-aos-delay="100">
      <h1 class="mb-4 pb-0">BERITA<br><span>SMP IT ASSALAM</span></h1>
    </div>
  </section><!-- End Hero Section -->
<section id="berita" class="section-with-bg">

<div class="container" data-aos="fade-up">
  <div class="section-header">
    <h2>berita</h2>
    
  </div>

  <div class="row" data-aos="fade-up" data-aos-delay="100">
    <?php $no= 1; foreach($data as $d){?>
      <div class="col-lg-3 col-md-6">
        <div class="hotel">
          <div class="hotel-img">
            <img src="<?= base_url('assets/gambar/berita/' . $d['gambar']) ?>" alt="Hotel 1" class="img-fluid">
          </div>
          <h3 class="text-center"><a href="<?= base_url('landing_page/baca_berita/'. $d['id_berita'] )?>"><?= $d['judul_berita']?></a></h3>
          <p class="text-center"><?= longdate_indo($d['tgl_berita'])?></p>
          <!-- <div class="stars">
            </div> -->
          </div>
        </div>
        <?php }?>
  </div>
    
    
    

</section><!-- End Hotels Section -->