<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <?php if(session()->get('role_id') == 1) { ?>
          <!--  Row 1 -->
    <div class="row">
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Siswa</h4>
                    <p class="card-text"><?= $jumlah_siswa ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Guru</h4>
                    <p class="card-text"><?= $jumlah_guru ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Kelas</h4>
                    <p class="card-text"><?= $jumlah_kelas ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Rata-rata Nilai</h4>
                    <p class="card-text"><?= number_format($rata_rata_nilai, 2) ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card w-100">
            <div class="card-body">
                <div class="d-md-flex align-items-center">
                <div>
                    <h4 class="card-title">Rata-rata Nilai Per Kelas</h4>
                </div>
                <div class="ms-auto">
                    <ul class="list-unstyled mb-0">
                    <li class="list-inline-item text-primary">
                        <span class="round-8 text-bg-primary rounded-circle me-1 d-inline-block"></span>
                        Semester Ganjil
                    </li>
                    <li class="list-inline-item text-info">
                        <span class="round-8 text-bg-info rounded-circle me-1 d-inline-block"></span>
                        Semester Genap
                    </li>
                    </ul>
                </div>
                </div>
                <div id="sales-overview" data-kelas='<?= json_encode($kelas) ?>' data-semester1='<?= json_encode($semester1) ?>' data-semester2='<?= json_encode($semester2) ?>' class="mt-4 mx-n6"></div>
            </div>
            </div>
        </div>
    </div>
    <?php } elseif (session()->get('role_id') == 2) { ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <table>
                        <tr>
                            <td style="width: 150px;">Nomor Induk</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 200px;"><?= $akun['nip'] ?></td>
                            <td style="width: 150px;">Nama</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 200px;"><?= $akun['nama_lengkap'] ?></td>
                            <td style="width: 150px;">Mata Pelajaran</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 200px;"><?= $akun['nama_mapel'] ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card w-100">
            <div class="card-body">
                <div class="d-md-flex align-items-center">
                <div>
                    <h4 class="card-title">Rata-rata Nilai Per Kelas</h4>
                </div>
                <div class="ms-auto">
                    <ul class="list-unstyled mb-0">
                    <li class="list-inline-item text-primary">
                        <span class="round-8 text-bg-primary rounded-circle me-1 d-inline-block"></span>
                        Semester 1
                    </li>
                    <li class="list-inline-item text-info">
                        <span class="round-8 text-bg-info rounded-circle me-1 d-inline-block"></span>
                        Semester 2
                    </li>
                    </ul>
                </div>
                </div>
                <div id="sales-overview" class="mt-4 mx-n6"></div>
            </div>
            </div>
        </div>
    </div>
    <?php } elseif (session()->get('role_id') == 3) { ?>
    <h1>Welcome, Siswa!</h1>
    <?php } ?>
</div>
<?= $this->endSection() ?>