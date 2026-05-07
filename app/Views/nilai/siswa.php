<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Nilai Siswa
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <div class="container-fluid">
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Nilai Saya</h4>

                    <!-- Filter -->
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <!-- Filter Semester -->
                        <select id="filter-semester" class="form-select w-auto" onchange="applyFilter()">
                            <option value="" disabled selected>Pilih Semester</option>
                            <?php foreach($semester as $s): ?>
                                <option value="<?= $s['id'] ?>" 
                                    <?= ($s['id'] == $semester_active) ? 'selected' : '' ?>>
                                    <?= $s['nama'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <!-- Filter Tahun Ajaran -->
                        <select id="filter-tahun" class="form-select w-auto" onchange="applyFilter()">
                            <option value="" disabled selected>Pilih Tahun Ajaran</option>
                            <?php foreach($tahun_ajaran as $t): ?>
                                <option value="<?= $t['id'] ?>" 
                                    <?= ($t['id'] == $tajar_active) ? 'selected' : '' ?>>
                                    <?= $t['start_year'] . ' - ' . $t['end_year'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <!-- Tombol Print -->
                        <button type="button" class="btn btn-primary" onclick="printLaporan()">
                            <i class="fa fa-print me-1"></i> Print
                        </button>

                        <!-- Info Kelas (pojok kanan) -->
                        <div class="d-flex align-items-center ms-auto">
                            <span class="fw-semibold me-1">Kelas:</span>
                            <span><?= $kelas['nama_kelas'] ?? 'Tidak Dikenali' ?></span>
                        </div>
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle fs-3">
                            <thead class="table-light">
                                <tr>
                                    <th>Mata Pelajaran</th>
                                    <th>Nilai Harian</th>
                                    <th>Nilai UTS</th>
                                    <th>Nilai UAS</th>
                                    <th>Nilai Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($nilai as $n) :?>
                                    <tr>
                                        <td><?= esc($n['nama_mapel']) ?></td>
                                        <td><?= esc($n['nilai_tugas']) ?></td>
                                        <td><?= esc($n['nilai_uts']) ?></td>
                                        <td><?= esc($n['nilai_uas']) ?></td>
                                        <td>
                                            <?php 
                                                $nilai_akhir = ($n['nilai_tugas'] * 0.6) + 
                                                            ($n['nilai_uts'] * 0.2) + 
                                                            ($n['nilai_uas'] * 0.2);
                                                echo number_format($nilai_akhir, 2); // 2 angka di belakang koma
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
function applyFilter() {
    let semester = document.getElementById("filter-semester").value;
    let tahun    = document.getElementById("filter-tahun").value;

    window.location.href = "?semester=" + semester + "&tahun=" + tahun;
}

function printLaporan() {
    // 1. Ambil nilai dari dropdown filter
    const semester = document.getElementById("filter-semester").value;
    const tahun    = document.getElementById("filter-tahun").value;
    const userId   = "<?= session()->get('user_id') ?>";

    // 2. Validasi sederhana
    if (!semester || !tahun) {
        alert("Silakan pilih semester dan tahun ajaran terlebih dahulu.");
        return;
    }

    // 3. Susun URL sesuai urutan parameter di Controller: 
    // public function print($id_siswa, $id_tahun_ajaran, $semester)
    const url = `/nilai-pelajaran/print/${userId}/${tahun}/${semester}`;

    // 4. Buka di tab baru (memicu download PDF dari Dompdf)
    window.open(url, '_blank');
}

</script>

<?= $this->endSection() ?>