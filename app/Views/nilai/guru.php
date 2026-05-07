<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Kelas Guru
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Nilai Siswa</h4>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <select id="filter-semester" class="form-select" style="width: 150px;" onchange="applyFilter()">
                            <option value="" disabled selected>Pilih Semester</option>
                            <?php foreach($semester as $s): ?>
                                <option value="<?= $s['id'] ?>" 
                                    <?= ($s['id'] == $semester_active) ? 'selected' : '' ?>>
                                    <?= $s['nama'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select id="filter-tahun" class="form-select" style="width: 180px;" onchange="applyFilter()">
                            <option value="" disabled selected>Pilih Tahun Ajaran</option>
                            <?php foreach($tahun_ajaran as $t): ?>
                                <option value="<?= $t['id'] ?>" 
                                    <?= ($t['id'] == $tajar_active) ? 'selected' : '' ?>>
                                    <?= $t['start_year'] . ' - ' . $t['end_year'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <form class="d-flex me-2 mb-3" id="form-cari-kelas" onsubmit="return false;">
                            <input class="form-control me-2" type="search" id="input-cari-kelas" placeholder="Cari kelas..." aria-label="Cari">
                        </form>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="table-kelas" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-0 text-muted">Mata Pelajaran</th>
                                    <th scope="col" class="px-0 text-muted">Kelas</th>
                                    <th scope="col" class="px-0 text-muted">Tahun Ajaran</th>
                                    <th scope="col" class="px-0 text-muted">Semester</th>
                                    <th scope="col" class="px-0 text-muted">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jadwal)) : ?>
                                    <?php foreach ($jadwal as $j) : ?>
                                        <tr>
                                            <td><?= esc($j['nama_mapel']) ?></td>
                                            <td><?= esc($j['nama_kelas']) ?></td>
                                            <td><?= esc($j['start_year']) . ' - ' . esc($j['end_year']) ?></td>
                                            <td><?= esc($j['semester_nama']) ?></td>
                                            <td>
                                                <a href="<?= base_url('nilai-pelajaran/detail/'.$j['id_jadwal']) ?>" 
                                                class="btn btn-info btn-sm">
                                                Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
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
</script>
<?= $this->endSection() ?>