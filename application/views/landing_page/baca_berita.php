 <!-- ======= Hotels Section ======= -->
 <section id="hotels" class="section-with-bg">

  <div class="container" data-aos="fade-up">
    <div class="section-header">
      <h2>Berita</h2>
      
    </div>

    <div class="row" data-aos="fade-up" data-aos-delay="100">


      <div class="col-lg-12 col-md-6">
        <div class="hotel">
          <div class="hotel-img text-center">
            <img src="<?= base_url('assets/gambar/berita/' . $berita['gambar']) ?>" height="500px" alt="Hotel 1">
          </div>

          <div class="row" data-aos="fade-up" data-aos-delay="100">
            <?php $no= 1; foreach($foto as $d){?>
            <div class="col-lg-3 col-md-6">
              <div class="hotel">
                <div class="hotel-img">
                  <img src="<?= base_url('assets/gambar/berita/' . $d['foto']) ?>" alt="Hotel 1" class="img-fluid">
                </div>
              </div>
            </div>
            <?php }?>
          </div>

          <div class="stars">
            <i><?= longdate_indo($berita['tgl_berita'])?></i><br>
            <center>

              <h2><b><?= $berita['judul_berita']?></b></h2>
            </center>
          </div>
          <p><?= $berita['isi']?></p>
        </div>
      </div>
      
      
    </div>
      

</section><!-- End Hotels Section -->