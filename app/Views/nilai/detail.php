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
                    <h4 class="card-title mb-4">Nilai Siswa</h4>
                    <div class="row mb-2">
                        <div class="col-md-6 d-flex">
                            <span class="fw-semibold me-2">Mata Pelajaran:</span>
                            <span><?= esc($mapel['nama_mapel']) ?></span>
                        </div>
                        <div class="col-md-6 d-flex">
                            <span class="fw-semibold me-2">Kelas:</span>
                            <span><?= esc($jadwal['nama_kelas']) ?></span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6 d-flex">
                            <span class="fw-semibold me-2">Tahun Ajaran:</span>
                            <span><?= esc($jadwal['start_year']) . ' - ' . esc($jadwal['end_year']) ?></span>
                        </div>
                        <div class="col-md-6 d-flex">
                            <span class="fw-semibold me-2">Semester:</span>
                            <span><?= esc($jadwal['nama']) ?></span>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="table-kelas" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-0 text-muted">Nama Siswa</th>
                                    <th scope="col" class="px-0 text-muted">Tugas Harian</th>
                                    <th scope="col" class="px-0 text-muted">Nilai UTS</th>
                                    <th scope="col" class="px-0 text-muted">Nilai UAS</th>
                                    <th scope="col" class="px-0 text-muted">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($nilai)) : ?>
                                    <?php foreach ($nilai as $j) : ?>
                                        <tr>
                                            <td><?= esc($j['nama_lengkap']) ?></td>
                                            <td><?= esc($j['nilai_tugas']) ?></td>
                                            <td><?= esc($j['nilai_uts']) ?></td>
                                            <td><?= esc($j['nilai_uas']) ?></td>
                                            <td>
                                                <button 
                                                    class="btn <?= (empty($j['nilai_tugas']) && empty($j['nilai_uts']) && empty($j['nilai_uas'])) ? 'btn-success' : 'btn-warning' ?> btn-sm btn-nilai"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#nilaiModal"
                                                    data-id="<?= $j['id_nilai'] ?>"
                                                    data-nama="<?= esc($j['nama_lengkap']) ?>"
                                                    data-tugas="<?= esc($j['nilai_tugas']) ?>"
                                                    data-uts="<?= esc($j['nilai_uts']) ?>"
                                                    data-uas="<?= esc($j['nilai_uas']) ?>">
                                                    <?= (empty($j['nilai_tugas']) && empty($j['nilai_uts']) && empty($j['nilai_uas'])) ? 'Input Nilai' : 'Edit Nilai' ?>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                                
                                <?php if (empty($nilai)) : ?>
                                <script>
                                    $(document).ready(function() {
                                        // Show modal notification when no grades exist
                                        let noGradesModal = `<div class="modal fade" id="noGradesModal" tabindex="-1" aria-labelledby="noGradesLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header bg-info text-white"><h5 class="modal-title" id="noGradesLabel">Informasi</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body text-center"><i class="ti ti-info-circle text-info" style="font-size: 2.5rem;"></i><p class="mt-3 mb-0">Belum ada nilai yang tersedia</p></div><div class="modal-footer justify-content-center"><button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button></div></div></div></div>`;
                                        
                                        // Remove any previous modal if exists
                                        $('#noGradesModal').remove();
                                        $('body').append(noGradesModal);
                                        
                                        // Show the modal
                                        let modal = new bootstrap.Modal(document.getElementById('noGradesModal'));
                                        modal.show();
                                    });
                                </script>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="nilaiModal" tabindex="-1" aria-labelledby="nilaiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formNilai" method="post" action="<?= BASEURLKU ?>nilai-pelajaran/simpan">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="nilaiModalLabel">Input Nilai</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_nilai" id="id_nilai">

                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" id="nama_siswa" class="form-control" readonly>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nilai Tugas</label>
                            <input type="number" name="nilai_tugas" id="nilai_tugas" class="form-control" min="0" max="100">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nilai UTS</label>
                            <input type="number" name="nilai_uts" id="nilai_uts" class="form-control" min="0" max="100">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nilai UAS</label>
                            <input type="number" name="nilai_uas" id="nilai_uas" class="form-control" min="0" max="100">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const buttons = document.querySelectorAll(".btn-nilai");
        const idField = document.getElementById("id_nilai");
        const namaField = document.getElementById("nama_siswa");
        const tugasField = document.getElementById("nilai_tugas");
        const utsField = document.getElementById("nilai_uts");
        const uasField = document.getElementById("nilai_uas");

        buttons.forEach(btn => {
            btn.addEventListener("click", function() {
                idField.value = this.dataset.id;
                namaField.value = this.dataset.nama;
                tugasField.value = this.dataset.tugas;
                utsField.value = this.dataset.uts;
                uasField.value = this.dataset.uas;

                // Ganti judul modal otomatis
                document.getElementById("nilaiModalLabel").innerText = this.innerText;
            });
        });
    });
</script>
<?= $this->endSection() ?>
