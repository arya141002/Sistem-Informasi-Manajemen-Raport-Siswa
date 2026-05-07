<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Raport <?= esc($siswa['nama_lengkap']) ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header img { float: left; width: 70px; height: 70px; margin-right: 15px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 0; font-size: 12px; }

        .biodata { margin-bottom: 20px; border: 1px solid #000; padding: 10px; }
        .biodata table { width: 100%; border: none; }
        .biodata td { padding: 5px; border: none; }

        table.nilai { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.nilai th { background-color: #f2f2f2; border: 1px solid #000; padding: 8px; }
        table.nilai td { border: 1px solid #000; padding: 6px; text-align: center; }
        table.nilai tr:nth-child(even) { background-color: #fafafa; }

        .footer { margin-top: 40px; width: 100%; }
        .footer td { text-align: center; padding: 30px; }
        .footer .ttd { height: 60px; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <!-- kalau ada logo sekolah -->
        <!-- <img src="<?= base_url('images/logo-sekolah.png') ?>" alt="Logo"> -->
        <h2>SD ISLAMIC SCHOOL</h2>
        <p>Jl. Pendidikan No. 123, Jombang - Jawa Timur</p>
        <p>Telp: (0321) 123456 | Email: info@sekolahku.sch.id</p>
    </div>

    <!-- BIODATA SISWA -->
    <div class="biodata">
        <table>
            <tr>
                <td><strong>Nama Siswa</strong></td>
                <td>: <?= esc($siswa['nama_lengkap']) ?></td>
                <td><strong>NIS</strong></td>
                <td>: <?= esc($siswa['nis']) ?></td>
            </tr>
            <tr>
                <td><strong>Kelas</strong></td>
                <td>: <?= esc($kelas['nama_kelas']) ?></td>
                <td><strong>Tanggal Lahir</strong></td>
                <td>: <?= esc($siswa['tanggal_lahir']) ?></td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>: <?= esc($siswa['alamat']) ?></td>
                <td><strong>Tahun Ajaran</strong></td>
                <td>: <?= esc($tahun_ajaran['start_year'] .'/'. $tahun_ajaran['end_year']) ?></td>
            </tr>
        </table>
    </div>

    <!-- TABEL NILAI -->
    <h3 style="text-align:center; margin-bottom:10px;">Rekap Nilai</h3>
    <table class="nilai">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Nilai</th>
                <th>KKM</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $no = 1;
                foreach($nilai as $n) :
            ?>
                <tr>
                    <th><?= $no++?></th>
                    <th><?= $n['nama_mapel']?></th>
                    <td>
                        <?php 
                        $akhir = ($n['nilai_tugas'] * 0.6) + ($n['nilai_uts'] * 0.2) + ($n['nilai_uas'] * 0.2);
                        echo round($akhir, 2);
                        ?>
                    </td>
                    <th><?= $n['kkm']?></th>
                    <th><?= $n['catatan']?></th>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <table class="footer" style="width:100%; margin-top:40px; text-align:center;">
        <tr>
            <td style="width:50%;">Wali Kelas</td>
            <td style="width:50%;">Kepala Sekolah</td>
        </tr>
        <tr style="height:80px;"> <!-- ruang kosong untuk tanda tangan -->
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td><?= esc($wali_kelas['nama_lengkap']) ?></td>
            <td><u>Drs. H. Ahmad, S.Pd</u><br>Kepala Sekolah</td>
        </tr>
    </table>

</body>
</html>
