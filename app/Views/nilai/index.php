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
                    <div class="table-responsive mt-4">
                        <table id="table-kelas" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-0 text-muted">Kelas</th>
                                    <th scope="col" class="px-0 text-muted">Tahun Ajaran</th>
                                    <th scope="col" class="px-0 text-muted">Semester</th>
                                    <th scope="col" class="px-0 text-muted">Rata-Rata Nilai</th>
                                    <th scope="col" class="px-0 text-muted">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($rekap)) : ?>
                                    <?php foreach ($rekap as $r) : ?>
                                        <tr>
                                            <td><?= esc($r['kelas']) ?></td>
                                            <td><?= esc($r['tahun']) ?></td>
                                            <td><?= esc($r['semester']) ?></td>
                                            <td><?= esc($r['rata_rata']) ?></td>
                                            <td>
                                                <a href="<?= base_url('nilai-pelajaran/detail/' . $siswa['id_siswa']) ?>" 
                                                class="btn btn-info btn-sm">Detail</a>
                                                <a href="<?= base_url('nilai-pelajaran/print/' . $siswa['id_siswa'] . '/' . $r['id']. '/' . $r['semb']) ?>" 
                                                class="btn btn-success btn-sm">Print Raport</a>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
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