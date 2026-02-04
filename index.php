<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anniversary 1 Year - Nightfall</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
    $page = isset($_GET['p']) ? (int)$_GET['p'] : 0;
    ?>

    <div class="main-universe">
        <div class="stars-layer"></div>
        
        <?php if ($page === 0): ?>
            <canvas id="fxCanvas"></canvas>
            <div class="frame-wrapper">
                <div class="glass-card main-card-large">
                    <div class="card-header">ANNIVERSARY 1 YEAR</div>
                    <div class="card-content">
                        <img src="bucin.jpg" class="silhouette-img-large" alt="Pembuka">
                        <div class="card-text">
                            <h2>MY LOVERS</h2>
                            <p>Satu tahun perjalanan yang luar biasa, ribuan detik kenangan yang tak ternilai. Terima kasih telah menjadi bagian terindah dan paling bermakna dalam setiap langkahku menatap masa depan kita bersama.</p>
                            <div class="btn-group">
                                <a href="?p=1" class="explore-btn">EXPLORE 🌟</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="container container-large">
                <div class="glass-slide content-anim">
                    <div class="slide-body-content">
                        <?php
                        switch ($page) {
                            case 1:
                                echo "<h2 class='gold-text'>The Beginning</h2>";
                                echo "<p class='long-text'>Semuanya dimulai dari sebuah ketidaksengajaan yang kini tumbuh menjadi hal paling berharga dalam hidupku. Aku masih ingat bagaimana awal kita bertemu, dan tak menyangka bahwa setahun kemudian, kamu adalah orang yang paling aku syukuri keberadaannya. Terima kasih telah datang, menetap, dan memberikan warna-warna cerah pada hari-hariku yang dulu terasa biasa saja. Bersamamu, hidup bukan lagi tentang bertahan, tapi tentang merayakan setiap momen.</p>";
                                break;
                            case 2:
                                echo "<h2 class='gold-text'>Our Memories</h2>";
                                echo "<img src='foto1.jpg' class='slide-img-portrait-large'>";
                                echo "<p class='caption-text'>Tiap tawa yang kita bagi dan tiap tantangan yang kita lalui bersama, semuanya tersimpan rapi dalam memori ini. Aku selalu tersenyum saat melihat kembali foto-foto kita, menyadari betapa banyaknya kebahagiaan yang telah kita bangun. Aku bersyukur memiliki seseorang seperti kamu yang bisa diajak berbagi segalanya tanpa perlu merasa takut atau ragu.</p>";
                                break;
                            case 3:
                                echo "<h2 class='gold-text'>LDR Spirit</h2>";
                                echo "<p class='long-text'>Jarak mungkin memisahkan kita untuk sementara, membuat kita tidak bisa selalu menggenggam tangan atau sekadar bersandar setiap saat rindu melanda. Tapi aku percaya, jarak jugalah yang mendewasakan rasa percaya kita dan membuat setiap detik pertemuan kita nantinya menjadi berkali-kali lipat lebih berharga. Meski kita berjauhan, doa-doaku selalu sampai lebih dulu untuk menjagamu di sana. Semangat ya pejuang jarakku, aku menunggumu pulang dengan rindu yang semakin bertumbuh setiap harinya.</p>";
                                break;
                            case 4:
                                echo "<div class='mixed-layout-large'>
                                        <img src='foto2.jpg' class='slide-img-circle-large'>
                                        <div class='mixed-text'>
                                            <h2 class='gold-text'>My Support System</h2>
                                            <p class='long-text-small'>Terima kasih karena selalu ada, bahkan saat aku merasa duniaku sedang runtuh dan aku hampir menyerah pada keadaan. Kamu bukan sekadar pasangan bagiku; kamu adalah tempatku bercerita, tempatku berkeluh kesah, dan tempat satu-satunya di mana aku bisa menjadi diriku sendiri seutuhnya tanpa topeng apa pun. Keberadaanmu adalah kekuatanku, pelabuhan tenangku di tengah badai kehidupan yang kadang begitu melelahkan.</p>
                                        </div>
                                      </div>";
                                break;
                            case 5:
                                echo "<h2 class='gold-text'>Sweet Words</h2>";
                                echo "<p class='long-text'>Aku menyukai segala hal tentangmu—caramu menatapku dengan penuh kasih, caramu berbicara dengan antusias tentang mimpi-mimpimu, dan caramu memperlakukanku dengan penuh kelembutan yang tak pernah aku temukan pada orang lain. Bagiku, tidak ada hadiah yang lebih istimewa daripada waktu dan perhatian yang kita lewatkan bersama. Kamu adalah kebahagiaan sederhana yang selalu ingin aku jaga selamanya, hingga tahun-tahun berikutnya datang menyapa.</p>";
                                break;
                            case 6:
                                echo "<h2 class='gold-text'>Future Dreams</h2>";
                                echo "<img src='foto3.jpg' class='slide-img-portrait-large'>";
                                echo "<p class='caption-text'>Mari kita terus melangkah maju, membangun satu demi satu mimpi-mimpi kecil yang suatu saat nanti akan menjadi kenyataan besar bagi kita. Aku tidak sabar untuk melihat perjalanan seperti apa lagi yang akan kita lalui, tawa seperti apa lagi yang akan kita bagi, dan tahun-tahun berikutnya yang akan kita jalani dengan penuh cinta yang tak pernah luntur oleh waktu.</p>";
                                break;
                            case 7:
                                echo "<h2 class='gold-text'>Happy Anniversary</h2>";
                                echo "<p class='long-text'>Selamat satu tahun, sayang. Semoga kita selalu dikuatkan dalam menghadapi segala rintangan yang mungkin ada di depan, dan selalu dijaga dalam setiap langkah perjalanan cinta kita. Terima kasih untuk setahun yang luar biasa ini, terima kasih telah menjadi bagian dari ceritaku. Mari kita rayakan hari-hari esok selamanya bersamaku. I love you more than words can ever say, to the moon and back, forever and always! ❤️</p>";
                                break;
                        }
                        ?>
                    </div>

                    <div class="slide-footer">
                        <span class="page-count"><?php echo $page; ?> / 7</span>
                        <?php if ($page < 7): ?>
                            <a href="?p=<?php echo $page + 1; ?>" class="action-btn">Next Story →</a>
                        <?php else: ?>
                            <a href="index.php" class="action-btn">Restart Journey ❤️</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="script.js"></script>
</body>
</html>