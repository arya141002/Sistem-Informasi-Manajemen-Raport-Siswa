<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Jadwal Mengajar
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center">
                        <div class="d-flex w-100 align-items-center">
                            <div>
                                <h4 class="card-title mb-0">Jadwal Mengajar</h4>
                            </div>
                            <div class="ms-auto d-flex align-items-center">
                                <form class="d-flex me-2 mb-3" id="form-cari-jadwal" onsubmit="return false;">
                                    <input class="form-control me-2" type="search" id="input-cari-jadwal" placeholder="Cari jadwal..." aria-label="Cari">
                                </form>
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">
                                    + Tambah Jadwal
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="table-guru" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                 <tr>
                                    <th scope="col" class="px-0 text-muted">Mata Pelajaran</th>
                                    <th scope="col" class="px-0 text-muted">Kelas</th>
                                    <th scope="col" class="px-0 text-muted">Guru</th>
                                    <th scope="col" class="px-0 text-muted">Hari</th>
                                    <th scope="col" class="px-0 text-muted">Semester</th>
                                    <th scope="col" class="px-0 text-muted">Tahun Ajaran</th>
                                    <th scope="col" class="px-0 text-muted">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <tr id="data-loader">
                                    <td colspan="3" class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-labelledby="tambahJadwalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahJadwalModalLabel">Tambah Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="guru" class="form-label">Guru</label>
                                <select class="form-select" id="guru" name="guru" required>
                                    <option value="" disabled selected>Pilih Guru</option>
                                    <?php foreach($guru as $g): ?>
                                        <option value="<?= $g['id'] ?>"><?= $g['nama_lengkap'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="mapel" class="form-label">Mata Pelajaran</label>
                                <select class="form-select" id="mapel" name="mapel" required>
                                    <option value="" disabled selected>Pilih Mata Pelajaran</option>
                                    <?php foreach($mapel as $m): ?>
                                        <option value="<?= $m['id_mapel'] ?>"><?= $m['nama_mapel'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="semester" class="form-label">Semester</label>
                                <select class="form-select" id="semester" name="semester" required>
                                    <option value="" disabled selected>Pilih Semester</option>
                                    <?php foreach($semester as $s): ?>
                                        <option value="<?= $s['id'] ?>"><?= $s['nama'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <select class="form-select" id="kelas" name="kelas" required>
                                    <option value="" disabled selected>Pilih Kelas</option>
                                    <?php foreach($kelas as $k): ?>
                                        <option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="hari" class="form-label">Hari</label>
                                <select class="form-select" id="hari" name="hari" required>
                                    <option value="" disabled selected>Pilih Kelas</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jum'at</option>
                                    <option value="Sabtu">Sabtu</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                                <select class="form-select" id="tahun_ajaran" name="tahun_ajaran" required>
                                    <option value="" disabled selected>Pilih Tahun Ajaran</option>
                                    <?php foreach($tahun_ajaran as $t): ?>
                                        <option value="<?= $t['id'] ?>"><?= $t['start_year'] . ' - ' . $t['end_year'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="me-auto text-start">
                        <span id="form-errore" class="text-danger"></span>
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" onclick="save()" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editGuruModal" tabindex="-1" aria-labelledby="editGuruModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="editGuruModalLabel">Edit Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gurue" class="form-label">Guru</label>
                                <select class="form-select" id="gurue" name="gurue" required>
                                    <option value="" disabled selected>Pilih Guru</option>
                                    <?php foreach($guru as $g): ?>
                                        <option value="<?= $g['id'] ?>"><?= $g['nama_lengkap'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="mapele" class="form-label">Mata Pelajaran</label>
                                <select class="form-select" id="mapele" name="mapele" required>
                                    <option value="" disabled selected>Pilih Mata Pelajaran</option>
                                    <?php foreach($mapel as $m): ?>
                                        <option value="<?= $m['id_mapel'] ?>"><?= $m['nama_mapel'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="semestere" class="form-label">Semester</label>
                                <select class="form-select" id="semestere" name="semestere" required>
                                    <option value="" disabled selected>Pilih Semester</option>
                                    <?php foreach($semester as $s): ?>
                                        <option value="<?= $s['id'] ?>"><?= $s['nama'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelase" class="form-label">Kelas</label>
                                <select class="form-select" id="kelase" name="kelase" required>
                                    <option value="" disabled selected>Pilih Kelas</option>
                                    <?php foreach($kelas as $k): ?>
                                        <option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="harie" class="form-label">Hari</label>
                                <select class="form-select" id="harie" name="harie" required>
                                    <option value="" disabled selected>Pilih Kelas</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jum'at</option>
                                    <option value="Sabtu">Sabtu</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="tahun_ajarane" class="form-label">Tahun Ajaran</label>
                                <select class="form-select" id="tahun_ajarane" name="tahun_ajarane" required>
                                    <option value="" disabled selected>Pilih Tahun Ajaran</option>
                                    <?php foreach($tahun_ajaran as $t): ?>
                                        <option value="<?= $t['id'] ?>"><?= $t['start_year'] . ' - ' . $t['end_year'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="me-auto text-start">
                        <span id="form-error" class="text-danger"></span>
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        data();
    });
    function data(){
        $.ajax({
            url: "<?= BASEURLKU ?>jadwal/data",
            method: "GET",
            dataType: "html", // karena server kirim HTML
            success: function(response) {
                $('#data-loader').remove();
                $('#table-guru tbody').html(response);
            },
            error: function() {
                $('#data-loader').html('<td colspan="4" class="text-center text-danger">Gagal memuat data</td>');
            }
        });
    }

    function filterGuruTable() {
        var keyword = $('#input-cari-guru').val().toLowerCase();
        var found = false;
        $('#table-guru tbody tr').each(function() {
            // Skip loader row if present
            if ($(this).attr('id') === 'data-loader') return;
            var rowText = $(this).text().toLowerCase();
            if (keyword === '') {
                $(this).show();
                found = true;
            } else if (rowText.indexOf(keyword) > -1) {
                $(this).show();
                found = true;
            } else {
                $(this).hide();
            }
        });
        // Remove previous "not found" row if exists
        $('#table-guru tbody .not-found-row').remove();
        if (!found && keyword !== '') {
            $('#table-guru tbody').append(
                '<tr class="not-found-row"><td colspan="4" class="text-center text-danger">Data tidak ditemukan</td></tr>'
            );
        }
    }

    $('#btn-cari-guru').on('click', function() {
        filterGuruTable();
    });

    $('#input-cari-guru').on('input', function() {
        filterGuruTable();
    });

    $('#input-cari-guru').on('keypress', function(e) {
        if (e.which === 13) {
            $('#btn-cari-guru').click();
        }
    });

    function save(){
        let guru = $('#guru').val();
        let mapel = $('#mapel').val();
        let kelas = $('#kelas').val();
        let semester = $('#semester').val();
        let hari = $('#hari').val();
        let tahun_ajaran = $('#tahun_ajaran').val();

        if(guru == '' || mapel == '' || kelas == '' || semester == '' || hari == '' || tahun_ajaran == ''){
            $('#form-error').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }

        $.ajax({
            url: "<?= BASEURLKU ?>jadwal/store",
            method: "POST",
            dataType: "json",
            data: {
                guru: guru,
                mapel: mapel,
                kelas: kelas,
                semester: semester,
                hari: hari,
                tahun_ajaran: tahun_ajaran
            },
            success: function(response) {
                if(response.status == 'success'){
                    $('#form-error')
                        .removeClass('text-danger')
                        .addClass('text-success')
                        .css({
                            'border': '1px solid #198754',
                            'padding': '4px',
                            'border-radius': '4px'
                        })
                        .text('Data guru berhasil disimpan.');
                    setTimeout(function() {
                        $('#form-error').text('').removeClass('text-success').css('border', '');
                        $('#tambahJadwalModal').modal('hide');
                        $('#tambahJadwalModal form')[0].reset();
                        data();
                    }, 2000);
                } else {
                    $('#form-error').text(response.message).css({
                        'border': '1px solid #dc3545',
                        'padding': '4px',
                        'border-radius': '4px'
                    });
                }
            },
            error: function() {
                $('#form-error').text('Gagal menyimpan data').css({
                    'border': '1px solid #dc3545',
                    'padding': '4px',
                    'border-radius': '4px'
                });
            }
        });
    }

    function hapus(id){
        // Custom confirm modal
        let modalHtml = `
            <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="confirmDeleteLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size:2rem;"></i>
                    <p class="mt-3 mb-0">Apakah anda yakin ingin menghapus data ini?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
                </div>
                </div>
            </div>
            </div>
        `;
        // Remove previous modal if exists
        $('#confirmDeleteModal').remove();
        $('body').append(modalHtml);
        let modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        modal.show();

        $('#confirmDeleteBtn').off('click').on('click', function() {
            modal.hide();
            $('#confirmDeleteBtn').prop('disabled', true).text('Menghapus...');
            $.ajax({
                url: "<?= BASEURLKU ?>jadwal/hapus/" + id,
                method: "POST",
                dataType: "json",
                success: function(response) {
                    if (response.status === 'success') {
                        let successHtml = `
                            <div class="modal fade" id="successDeleteModal" tabindex="-1" aria-labelledby="successDeleteLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title" id="successDeleteLabel">Berhasil</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <i class="bi bi-check-circle-fill text-success" style="font-size:2rem;"></i>
                                            <p class="mt-3 mb-0">Data berhasil dihapus.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        // Remove previous success modal if exists
                        $('#successDeleteModal').remove();
                        $('body').append(successHtml);
                        let successModal = new bootstrap.Modal(document.getElementById('successDeleteModal'));
                        successModal.show();
                        setTimeout(function() {
                            successModal.hide();
                            $('#successDeleteModal').remove();
                            data();
                        }, 1500);
                    } else {
                        alert(response.message || 'Gagal menghapus data');
                    }
                },
                error: function() {
                    alert('Gagal menghapus data');
                },
                complete: function() {
                    $('#confirmDeleteBtn').prop('disabled', false).text('Hapus');
                    $('#confirmDeleteModal').modal('hide');
                }
            });
        });
    }

    function edit(id){
        $.ajax({
            url: "<?= BASEURLKU ?>jadwal/edit/" + id,
            method: "GET",
            dataType: "json",
            success: function(response) {
                if(response.status == 'success'){
                    let jadwal = response.data;
                    $('#editGuruModalLabel').text('Edit Guru');
                    $('#gurue').val(jadwal.id_guru).change();
                    $('#mapele').val(jadwal.id_mapel).change();
                    $('#kelase').val(jadwal.id_kelas).change();
                    $('#semestere').val(jadwal.id_semester).change();
                    $('#harie').val(jadwal.hari);
                    $('#tahun_ajarane').val(jadwal.id_tahun_ajaran).change();
                    $('#form-errore').text('');
                    $('#passworde').parent().hide(); // Sembunyikan field password saat edit
                    $('#editGuruModal').modal('show');

                    // Ubah tombol simpan menjadi update
                    $('.modal-footer button.btn-primary').off('click').on('click', function() {
                        update(id);
                    }).text('Update');
                } else {
                    alert(response.message || 'Gagal memuat data guru');
                }
            },
            error: function() {
                alert('Gagal memuat data guru');
            }
        });
    }

    function update(id){
        let guru = $('#gurue').val();
        let mapel = $('#mapele').val();
        let semester = $('#semestere').val();
        let kelas = $('#kelase').val();
        let hari = $('#harie').val();
        let tahun_ajaran = $('#tahun_ajarane').val();
        if(guru == '' || mapel == '' || semester == '' || kelas == '' || hari == '' || tahun_ajaran == ''){
            $('#form-errore').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }
        $.ajax({
            url: "<?= BASEURLKU ?>jadwal/update",
            method: "POST",
            dataType: "json",
            data: {
                id: id,
                guru: guru,
                mapel: mapel,
                semester: semester,
                kelas: kelas,
                hari: hari,
                tahun_ajaran: tahun_ajaran
            },
            success: function(response) {
                if(response.status == 'success'){
                    $('#editGuruModal').modal('hide');
                    let successHtml = `
                        <div class="modal fade" id="successEditModal" tabindex="-1" aria-labelledby="successEditLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="successEditLabel">Berhasil</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <i class="bi bi-check-circle-fill text-success" style="font-size:2rem;"></i>
                                        <p class="mt-3 mb-0">Data berhasil diubah.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    // Remove previous success modal if exists
                    $('#successEditModal').remove();
                    $('body').append(successHtml);
                    let successModal = new bootstrap.Modal(document.getElementById('successEditModal'));
                    successModal.show();
                    setTimeout(function() {
                        successModal.hide();
                        $('#successEditModal').remove();
                        data(); // reload datatable
                    }, 3000);
                } else {
                    $('#form-errore').text(response.message).css({
                        'border': '1px solid #dc3545',
                        'padding': '4px',
                        'border-radius': '4px'
                    });
                }
            },
            error: function() {
                $('#form-errore').text('Gagal mengupdate data').css({
                    'border': '1px solid #dc3545',
                    'padding': '4px',
                    'border-radius': '4px'
                });
            }
        });
    }
</script>
<?= $this->endSection() ?>