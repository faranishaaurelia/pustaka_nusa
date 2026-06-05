<?php

// Tentukan prefix path

$depth = substr_count(dirname($_SERVER['PHP_SELF']), '/') - 1;

$prefix = str_repeat('../', max(0, $depth));



// Pastikan session aktif walau footer dipakai di banyak halaman

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}



$sudah_login = isset($_SESSION['user_id']);

$login_url = $prefix . 'login.php';

?>



<footer>

    <div class="footer-left">

        <div class="info-item">

            <i class="fas fa-map-marker-alt"></i>

            <div><strong>ALAMAT</strong><br>Jl. Tanimbar No.22, Malang</div>

        </div>

        <div class="info-item">

            <i class="fas fa-envelope"></i>

            <div><strong>EMAIL</strong><br>fanishaaurelia@gmail.com</div>

        </div>

        <div class="info-item">

            <i class="fas fa-phone-alt"></i>

            <div><strong>TELEPON</strong><br>+62 857-8450-5323</div>

        </div>

    </div>



    <div class="footer-right<?= $sudah_login ? '' : ' footer-perlu-login' ?>"

        <?= $sudah_login ? '' : ' data-login-url="' . htmlspecialchars($login_url) . '"' ?>>

        <strong>Tulis Saran</strong>



        <?php if (isset($_SESSION['saran_success'])): ?>

            <div style="color:green; font-size:0.8rem; text-align:center;">

                <?= $_SESSION['saran_success'];

                unset($_SESSION['saran_success']); ?>

            </div>

        <?php endif; ?>

        <?php if (isset($_SESSION['saran_error'])): ?>

            <div style="color:red; font-size:0.8rem; text-align:center;">

                <?= $_SESSION['saran_error'];

                unset($_SESSION['saran_error']); ?>

            </div>

        <?php endif; ?>



        <form action="<?= $prefix ?>proses/proses_saran.php" method="POST" id="form-saran">

            <div class="form-group">

                <input type="email" name="email" placeholder="Email"

                    value="<?= $sudah_login ? htmlspecialchars($_SESSION['email'] ?? '') : '' ?>"

                    <?= $sudah_login ? 'readonly' : '' ?>

                    required>

            </div>

            <div class="form-group">

                <input type="text" name="isi_saran" placeholder="Saran"

                    required>

            </div>

            <button type="submit" class="btn-submit">Kirim</button>

        </form>



        <div class="rating-section">

            <span>Beri Kami Nilai</span>

            <form action="<?= $prefix ?>proses/proses_rating.php" method="POST" id="form-rating">

                <div class="stars" id="stars-container">

                    <i class="fas fa-star" data-nilai="1"></i>

                    <i class="fas fa-star" data-nilai="2"></i>

                    <i class="fas fa-star" data-nilai="3"></i>

                    <i class="fas fa-star" data-nilai="4"></i>

                    <i class="fas fa-star" data-nilai="5"></i>

                </div>

                <input type="hidden" name="nilai" id="input-rating" value="0">

            </form>

        </div>

    </div>

</footer>



<script>
    (function() {

        const footerRight = document.querySelector('.footer-right');

        if (!footerRight) return;



        const loginUrl = footerRight.dataset.loginUrl;

        const sudahLogin = !loginUrl;



        if (!sudahLogin) {

            footerRight.querySelectorAll(

                '#form-saran input, #form-saran .btn-submit, #stars-container i'

            ).forEach(function(el) {

                el.addEventListener('click', function(e) {

                    e.preventDefault();

                    window.location.href = loginUrl;

                });

            });

            return;

        }



        function rate(nilai) {

            document.querySelectorAll('#stars-container i').forEach(function(star, index) {

                if (index < nilai) {

                    star.classList.add('active');

                } else {

                    star.classList.remove('active');

                }

            });

            document.getElementById('input-rating').value = nilai;

            document.getElementById('form-rating').submit();

        }



        document.querySelectorAll('#stars-container i').forEach(function(star) {

            star.addEventListener('click', function() {

                rate(parseInt(star.dataset.nilai, 10));

            });

        });

    })();
</script>