<!-- Footer -->
<footer class="footer py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <h5>SPMB</h5>
                <p>Poltekkes Kemenkes Jakarta III Membangun generasi tenaga kesehatan profesional dengan dedikasi tinggi untuk melayani masyarakat.</p>
                <div class="d-flex gap-3">
                    <a href="https://wa.me/6281113102256"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://www.facebook.com/POLTEKKES.JAKARTA3"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.youtube.com/channel/UChzyWfEnnmomSdNLkt6Iutw"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.instagram.com/polkesjakarta3"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@poltekkesjakarta3"><i class="fab fa-tiktok"></i></a>
                </div>
                <div id="histats_counter">
                    &nbsp;
                </div>
                <script type="text/javascript">
                    var _Hasync = _Hasync || [];
                    _Hasync.push(['Histats.start', '1,4926591,4,436,112,75,00011111']);
                    _Hasync.push(['Histats.fasi', '1']);
                    _Hasync.push(['Histats.track_hits', '']);
                    (function() {
                        var hs = document.createElement('script');
                        hs.type = 'text/javascript';
                        hs.async = true;
                        hs.src = ('//s10.histats.com/js15_as.js');
                        (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(hs);
                    })();
                </script><noscript><a href="/" target="_blank"><img src="//sstatic1.histats.com/0.gif?4926591&amp;101" alt="counter hit make" border="0"></a></noscript>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Program Studi</h5>
                <ul class="list-unstyled">
                    <?php if (!empty($program_studi_all)): ?>
                        <?php foreach ($program_studi_all as $prodi): ?>
                            <li>
                                <a href="<?= site_url('program-studi/' . $prodi->slug) ?>">
                                    <?= $prodi->jenjang ?> <?= $prodi->nama_prodi ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <?php if (count($program_studi_all) > 4): ?>
                            <li><a href="<?= site_url('program-studi') ?>">Lihat Semua...</a></li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li><a href="#">Kosong</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Layanan</h5>
                <ul class="list-unstyled">
                    <li><a href="#">Pendaftaran SPMB Prestasi</a></li>
                    <li><a href="#">Pendaftaran SPMB Bersama</a></li>
                    <li><a href="#">Pendaftaran SPMB RPL/Profesi</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Kontak</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-map-marker-alt me-2"></i>Jl. Arteri JORR Jatiwarna Pondok Melati Kota Bekasi Jawa Barat 17415</li>
                    <li><i class="fas fa-phone me-2"></i>(021) 84978693</li>
                    <li><i class="fas fa-envelope me-2"></i>sipenmaru@poltekkesjakarta3.ac.id</li>
                    <li><i class="fas fa-clock me-2"></i>Sen-Jum: 07:30-16:00</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom text-center pt-4 mt-4">
        <p class="mb-0">&copy; <?php echo date('Y') ?>. Designer By <a href="https://poltekkesjakarta3.ac.id/">PolkesJati</a>. All Rights Reserved. &mdash; Page rendered in <strong>{elapsed_time}</strong> seconds.</p>
    </div>
    </div>
</footer>
</div>
</div>