
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="ICON" type="image/x-icon" href="logo/favicon.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $Nama="Helmi Arif Zulfikar";
        $Nim="102092400039";
        $Kelas="SI-08-A";
        $Prodi="Sistem Informasi";
        $Fakultas="Fakultas Rekayasa Industri";
    ?>
    <!-- profil -->
    <div class="myimage">
        <img src="logo/myimage.jpg" class="x-image">
    </div>

    <div class="lineup">
        <div>
            <h1>Halo,<?php echo $Nama ?></h1>
            <h3><?php echo $Nim ." | ". $Prodi ." | ". $Fakultas ?></h3>
        </div>
   
    </div>
    <!-- medsos -->
    <div class="icon">
        <a href="https://github.com/helmiarifzulfikar1424" target="_blank">
            <img src="logo/github2.jpeg"class="x-icon">
            <h3 class="icon-set">github</h3>
        </a>
        <a href="https://www.instagram.com/helmiarif_077?igsh=YzlxbzZ6NDNtb2tj&utm_source=qr" target="_blank">
            <img src="logo/insta.jpg.png" class="x-icon">
            <h3 class="icon-set">Instagram</h3></a>
        <a href="https://www.tiktok.com/@ellllllll_124?_t=ZS-907ytnabTG8&_r=1" target="_blank">
            <img src="logo/tiktok.png" class="x-icon">
            <h3 class="icon-set">TikTok</h3></a>
        <a href="https://www.linkedin.com/in/helmi-arif-89a776327?utm_source=share_via&utm_content=profile&utm_medium=member_ios" target="_blank">
            <img src="logo/linkedin.png" class="x-icon">
            <h3 class="icon-set">Linkedin</h3></a>
        
    </div>
    <!-- TABLE -->
    <table class="table">
        <tr>
            <th>NAMA</th>
            <td><?php echo $Nama ?></td></tr>
        <tr>
            <th>NIM</th>
            <td><?php echo $Nim ?></td></tr>
        <tr>
            <th>KELAS</th>
            <td><?php echo $Kelas ?></td></tr>
        <tr>
            <th>PRODI</th>
            <td><?php echo $Prodi ?></td></tr>
        <tr>
            <th>FAKULTAS</th>
            <td><?php echo $Fakultas ?></td>
        </tr>
    </table>
    <footer>
        <div class="x-footer">
            <?php 
                date_default_timezone_set("Asia/Jakarta");
                $dateTime = date("l, d m Y | H:i:s");
                echo "<h3>Tanggal dan Waktu Saat Ini:</h3>";
                echo $dateTime
            ?>
        </div>
    </footer>

</body>
</html>
