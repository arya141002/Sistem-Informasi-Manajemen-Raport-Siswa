<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Tahun Ajaran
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
                                <h4 class="card-title mb-0">Tahun Ajaran</h4>
                            </div>
                            <div class="ms-auto d-flex align-items-center">
                                <form class="d-flex me-2 mb-3" id="form-cari-tahun" onsubmit="return false;">
                                    <input class="form-control me-2" type="search" id="input-cari-tahun" placeholder="Cari tahun ajaran..." aria-label="Cari">
                                </form>
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahmapelModal">
                                    + Tambah Tahun Ajaran
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="table-mapel" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-0 text-muted">Tahun Ajaran</th>
                                    <th scope="col" class="px-0 text-muted">
                                    Aksi
                                    </th>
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
<div class="modal fade" id="tambahmapelModal" tabindex="-1" aria-labelledby="tambahmapelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahmapelModalLabel">Tambah mapel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="start_year" class="form-label">Tahun Mulai</label>
                                <select class="form-select" id="start_year" name="start_year" required>
                                    <option value="" disabled selected>Pilih Tahun Mulai</option>
                                    <?php
                                        $currentYear = date('Y');
                                        for ($year = $currentYear; $year >= 2000; $year--): 
                                    ?>
                                        <option value="<?= $year ?>"><?= $year ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="start_end" class="form-label">Tahun Selesai</label>
                                <select class="form-select" id="end_year" name="end_year" required>
                                    <option value="" disabled selected>Pilih Tahun Selesai</option>
                                    <?php
                                        $currentYear = date('Y');
                                        for ($year = $currentYear + 1; $year >= 2001; $year--): 
                                    ?>
                                        <option value="<?= $year ?>"><?= $year ?></option>
                                    <?php endfor; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Tahun selesai harus diisi.
                                </div>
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

<div class="modal fade" id="editmapelModal" tabindex="-1" aria-labelledby="editmapelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="editmapelModalLabel">Edit mapel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <input type="hidden" id="id" name="id">
                                <label for="start_yeare" class="form-label">Tahun Mulai</label>
                                <select class="form-select" id="start_yeare" name="start_year" required>
                                    <option value="" disabled selected>Pilih Tahun Mulai</option>
                                    <?php
                                        $currentYear = date('Y');
                                        for ($year = $currentYear; $year >= 2000; $year--): 
                                    ?>
                                        <option value="<?= $year ?>"><?= $year ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="end_yeare" class="form-label">Tahun Selesai</label>
                                <select class="form-select" id="end_yeare" name="end_year" required>
                                    <option value="" disabled selected>Pilih Tahun Selesai</option>
                                    <?php
                                        $currentYear = date('Y');
                                        for ($year = $currentYear + 1; $year >= 2001; $year--): 
                                    ?>
                                        <option value="<?= $year ?>"><?= $year ?></option>
                                    <?php endfor; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Tahun selesai harus diisi.
                                </div>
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
            url: "<?= BASEURLKU ?>tahun-ajaran/data",
            method: "GET",
            dataType: "html", // karena server kirim HTML
            success: function(response) {
                if ( response.status !== 'success' && response.trim() === '' ) {
                    $('#data-loader').html('<td colspan="4" class="text-center text-danger">Tidak Ada Data</td>');
                    return;
                }
                $('#data-loader').remove();
                $('#table-mapel tbody').html(response);
            },
            error: function() {
                $('#data-loader').html('<td colspan="4" class="text-center text-danger">Gagal memuat data</td>');
            }
        });
    }

    function filtermapelTable() {
        var keyword = $('#input-cari-mapel').val().toLowerCase();
        var found = false;
        $('#table-mapel tbody tr').each(function() {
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
        $('#table-mapel tbody .not-found-row').remove();
        if (!found && keyword !== '') {
            $('#table-mapel tbody').append(
                '<tr class="not-found-row"><td colspan="4" class="text-center text-danger">Data tidak ditemukan</td></tr>'
            );
        }
    }

    $('#btn-cari-mapel').on('click', function() {
        filtermapelTable();
    });

    $('#input-cari-mapel').on('input', function() {
        filtermapelTable();
    });

    $('#input-cari-mapel').on('keypress', function(e) {
        if (e.which === 13) {
            $('#btn-cari-mapel').click();
        }
    });

    function save(){
        let start_year = $('#start_year').val();
        let end_year = $('#end_year').val();
        if(start_year == '' || end_year == ''){
            $('#form-error').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }

        $.ajax({
            url: "<?= BASEURLKU ?>tahun-ajaran/store",
            method: "POST",
            dataType: "json",
            data: {
                start_year: start_year,
                end_year: end_year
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
                        .text('Data mapel berhasil disimpan.');
                    setTimeout(function() {
                        $('#form-error').text('').removeClass('text-success').css('border', '');
                        $('#tambahmapelModal').modal('hide');
                        $('#tambahmapelModal form')[0].reset();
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
                url: "<?= BASEURLKU ?>tahun-ajaran/hapus/" + id,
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
            url: "<?= BASEURLKU ?>tahun-ajaran/edit/" + id,
            method: "GET",
            dataType: "json",
            success: function(response) {
                if(response.status == 'success'){
                    let mapel = response.data;
                    $('#editmapelModalLabel').text('Edit mapel');
                    $('#id').val(mapel.id);
                    $('#start_yeare').val(mapel.start_year);
                    $('#end_yeare').val(mapel.end_year);
                    $('#editmapelModal').modal('show');

                    // Ubah tombol simpan menjadi update
                    $('.modal-footer button.btn-primary').off('click').on('click', function() {
                        update(id);
                    }).text('Update');
                } else {
                    alert(response.message || 'Gagal memuat data mapel');
                }
            },
            error: function() {
                alert('Gagal memuat data mapel');
            }
        });
    }

    function update(id){
        let start_year = $('#start_yeare').val();
        let end_year = $('#end_yeare').val();
        if(start_year == '' || end_year == ''){
            $('#form-errore').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }
        $.ajax({
            url: "<?= BASEURLKU ?>tahun-ajaran/update",
            method: "POST",
            dataType: "json",
            data: {
                id: id,
                start_year: start_year,
                end_year: end_year
            },
            success: function(response) {
                if(response.status == 'success'){
                    $('#editmapelModal').modal('hide');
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