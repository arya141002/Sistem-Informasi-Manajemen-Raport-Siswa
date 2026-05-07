<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Kelas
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
                                <h4 class="card-title mb-0">Kelas</h4>
                            </div>
                            <div class="ms-auto d-flex align-items-center">
                                <form class="d-flex me-2 mb-3" id="form-cari-kelas" onsubmit="return false;">
                                    <input class="form-control me-2" type="search" id="input-cari-kelas" placeholder="Cari kelas..." aria-label="Cari">
                                </form>
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahkelasModal">
                                    + Tambah Kelas
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="table-kelas" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-0 text-muted">
                                    Nama Kelas
                                    </th>
                                    <th scope="col" class="px-0 text-muted">Wali Kelas</th>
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
<div class="modal fade" id="tambahkelasModal" tabindex="-1" aria-labelledby="tambahkelasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahkelasModalLabel">Tambah kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kelas</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="wali_kelas" class="form-label">Wali Kelas</label>
                                <select class="form-control" id="wali_kelas" name="wali_kelas" required>
                                    <option value="">-- Pilih Wali Kelas --</option>
                                    <?php foreach($guru as $g): ?>
                                        <option value="<?= $g['id'] ?>"><?= $g['nama_lengkap'] ?></option>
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

<div class="modal fade" id="editkelasModal" tabindex="-1" aria-labelledby="editkelasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="editkelasModalLabel">Edit kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="namae" class="form-label">Nama Kelas</label>
                                <input type="text" class="form-control" id="namae" name="namae" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="wali_kelase" class="form-label">Wali Kelas</label>
                                <select class="form-control" id="wali_kelase" name="wali_kelase" required>
                                    <option value="">-- Pilih Wali Kelas --</option>
                                    <?php foreach($guru as $g): ?>
                                        <option value="<?= $g['id'] ?>"><?= $g['nama_lengkap'] ?></option>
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
<div class="modal fade" id="naikkelas" tabindex="-1" aria-labelledby="naikkelasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        data();
    });
    function data(){
        $.ajax({
            url: "<?= BASEURLKU ?>kelas/data",
            method: "GET",
            dataType: "html", // karena server kirim HTML
            success: function(response) {
                $('#data-loader').remove();
                $('#table-kelas tbody').html(response);
            },
            error: function() {
                $('#data-loader').html('<td colspan="4" class="text-center text-danger">Gagal memuat data</td>');
            }
        });
    }

    function filterkelasTable() {
        var keyword = $('#input-cari-kelas').val().toLowerCase();
        var found = false;
        $('#table-kelas tbody tr').each(function() {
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
        $('#table-kelas tbody .not-found-row').remove();
        if (!found && keyword !== '') {
            $('#table-kelas tbody').append(
                '<tr class="not-found-row"><td colspan="4" class="text-center text-danger">Data tidak ditemukan</td></tr>'
            );
        }
    }

    $('#btn-cari-kelas').on('click', function() {
        filterkelasTable();
    });

    $('#input-cari-kelas').on('input', function() {
        filterkelasTable();
    });

    $('#input-cari-kelas').on('keypress', function(e) {
        if (e.which === 13) {
            $('#btn-cari-kelas').click();
        }
    });

    function save(){
        let nama = $('#nama').val();
        let wali_kelas = $('#wali_kelas').val();
        if(nama == '' || wali_kelas == ''){
            $('#form-error').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }

        $.ajax({
            url: "<?= BASEURLKU ?>kelas/store",
            method: "POST",
            dataType: "json",
            data: {
                nama: nama,
                wali_kelas: wali_kelas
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
                        .text('Data kelas berhasil disimpan.');
                    setTimeout(function() {
                        $('#form-error').text('').removeClass('text-success').css('border', '');
                        $('#tambahkelasModal').modal('hide');
                        $('#tambahkelasModal form')[0].reset();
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
                url: "<?= BASEURLKU ?>kelas/hapus/" + id,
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
            url: "<?= BASEURLKU ?>kelas/edit/" + id,
            method: "GET",
            dataType: "json",
            success: function(response) {
                if(response.status == 'success'){
                    let kelas = response.data;
                    $('#editkelasModalLabel').text('Edit kelas');
                    $('#namae').val(kelas.nama_kelas);
                    $('#wali_kelase').val(kelas.id_wali_kelas).change();
                    $('#form-errore').text('');
                    $('#editkelasModal').modal('show');

                    // Ubah tombol simpan menjadi update
                    $('.modal-footer button.btn-primary').off('click').on('click', function() {
                        update(id);
                    }).text('Update');
                } else {
                    alert(response.message || 'Gagal memuat data kelas');
                }
            },
            error: function() {
                alert('Gagal memuat data kelas');
            }
        });
    }

    function update(id){
        let nama = $('#namae').val();
        let wali_kelase = $('#wali_kelase').val();
        if(nama == '' || wali_kelase == ''){
            $('#form-errore').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }
        $.ajax({
            url: "<?= BASEURLKU ?>kelas/update",
            method: "POST",
            dataType: "json",
            data: {
                id: id,
                nama: nama,
                wali_kelase: wali_kelase
            },
            success: function(response) {
                if(response.status == 'success'){
                    $('#editkelasModal').modal('hide');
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