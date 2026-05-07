<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Siswa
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
                                <h4 class="card-title mb-0">Siswa</h4>
                            </div>
                            <div class="ms-auto d-flex align-items-center">
                                <form class="d-flex me-2 mb-3" id="form-cari-siswa" onsubmit="return false;">
                                    <input class="form-control me-2" type="search" id="input-cari-siswa" placeholder="Cari siswa..." aria-label="Cari">
                                </form>
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahsiswaModal">
                                    + Tambah Siswa
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="table-siswa" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-0 text-muted">
                                    Nomor Induk Siswa
                                    </th>
                                    <th scope="col" class="px-0 text-muted">Nama Lengkap</th>
                                    <th scope="col" class="px-0 text-muted">
                                    Kelas
                                    </th>
                                    <th scope="col" class="px-0 text-muted">
                                    Alamat
                                    </th>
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
<div class="modal fade" id="tambahsiswaModal" tabindex="-1" aria-labelledby="tambahsiswaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahsiswaModalLabel">Tambah siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="nomor_induk" class="form-label">Nomor Induk Siswa</label>
                                <input type="text" class="form-control" id="nomor_induk" name="nomor_induk" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <input type="text" class="form-control" id="alamat" name="alamat" required>
                            </div>
                            <div class="mb-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <select class="form-control" id="kelas" name="kelas" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach($kelas as $k): ?>
                                        <option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option>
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

<div class="modal fade" id="editsiswaModal" tabindex="-1" aria-labelledby="editsiswaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="editsiswaModalLabel">Edit siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="usernamee" class="form-label">Username</label>
                                <input type="text" class="form-control" id="usernamee" name="usernamee" required>
                            </div>
                            <div class="mb-3">
                                <label for="namae" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="namae" name="namae" required>
                            </div>
                            <div class="mb-3">
                                <label for="nomor_induke" class="form-label">Nomor Induk Siswa</label>
                                <input type="text" class="form-control" id="nomor_induke" name="nomor_induke" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahire" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahire" name="tanggal_lahire" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamate" class="form-label">Alamat</label>
                                <input type="text" class="form-control" id="alamate" name="alamate" required>
                            </div>
                            <div class="mb-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <select class="form-control" id="kelase" name="kelase" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach($kelas as $k): ?>
                                        <option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option>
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
            url: "<?= BASEURLKU ?>siswa/data",
            method: "GET",
            dataType: "html", // karena server kirim HTML
            success: function(response) {
                $('#data-loader').remove();
                $('#table-siswa tbody').html(response);
            },
            error: function() {
                $('#data-loader').html('<td colspan="4" class="text-center text-danger">Gagal memuat data</td>');
            }
        });
    }

    function filtersiswaTable() {
        var keyword = $('#input-cari-siswa').val().toLowerCase();
        var found = false;
        $('#table-siswa tbody tr').each(function() {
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
        $('#table-siswa tbody .not-found-row').remove();
        if (!found && keyword !== '') {
            $('#table-siswa tbody').append(
                '<tr class="not-found-row"><td colspan="4" class="text-center text-danger">Data tidak ditemukan</td></tr>'
            );
        }
    }

    $('#btn-cari-siswa').on('click', function() {
        filtersiswaTable();
    });

    $('#input-cari-siswa').on('input', function() {
        filtersiswaTable();
    });

    $('#input-cari-siswa').on('keypress', function(e) {
        if (e.which === 13) {
            $('#btn-cari-siswa').click();
        }
    });

    function save(){
        let username = $('#username').val();
        let nama = $('#nama').val();
        let nomor_induk = $('#nomor_induk').val();
        let password = $('#password').val();
        let alamat = $('#alamat').val();
        let kelas = $('#kelas').val();
        let tanggal_lahir = $('#tanggal_lahir').val();
        if(username == '' || nama == '' || nomor_induk == '' || password == '' || alamat == '' || kelas == '' || tanggal_lahir == ''){
            $('#form-error').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }

        $.ajax({
            url: "<?= BASEURLKU ?>siswa/store",
            method: "POST",
            dataType: "json",
            data: {
                username: username,
                nama: nama,
                nomor_induk: nomor_induk,
                password: password,
                alamat: alamat,
                kelas: kelas,
                tanggal_lahir: tanggal_lahir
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
                        .text('Data siswa berhasil disimpan.');
                    setTimeout(function() {
                        $('#form-error').text('').removeClass('text-success').css('border', '');
                        $('#tambahsiswaModal').modal('hide');
                        $('#tambahsiswaModal form')[0].reset();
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
                url: "<?= BASEURLKU ?>siswa/hapus/" + id,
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
            url: "<?= BASEURLKU ?>siswa/edit/" + id,
            method: "GET",
            dataType: "json",
            success: function(response) {
                if(response.status == 'success'){
                    let siswa = response.data;
                    $('#editsiswaModalLabel').text('Edit siswa');
                    $('#usernamee').val(siswa.username).prop('disabled', true);
                    $('#namae').val(siswa.nama_lengkap);
                    $('#nomor_induke').val(siswa.nis);
                    $('#tanggal_lahire').val(siswa.tanggal_lahir);
                    $('#alamate').val(siswa.alamat);
                    $('#kelase').val(siswa.kelas).change();
                    $('#passworde').parent().hide(); // Sembunyikan field password saat edit
                    $('#editsiswaModal').modal('show');

                    // Ubah tombol simpan menjadi update
                    $('.modal-footer button.btn-primary').off('click').on('click', function() {
                        update(id);
                    }).text('Update');
                } else {
                    alert(response.message || 'Gagal memuat data siswa');
                }
            },
            error: function() {
                alert('Gagal memuat data siswa');
            }
        });
    }

    function update(id){
        let nama = $('#namae').val();
        let nomor_induk = $('#nomor_induke').val();
        let alamat = $('#alamate').val();
        let kelas = $('#kelase').val();
        let tanggal_lahir = $('#tanggal_lahire').val();
        if(nama == '' || nomor_induk == '' || alamat == '' || kelas == '' || tanggal_lahir == ''){
            $('#form-errore').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }
        $.ajax({
            url: "<?= BASEURLKU ?>siswa/update",
            method: "POST",
            dataType: "json",
            data: {
                id: id,
                nama: nama,
                nomor_induk: nomor_induk,
                alamat: alamat,
                kelas: kelas,
                tanggal_lahir: tanggal_lahir
            },
            success: function(response) {
                if(response.status == 'success'){
                    $('#editsiswaModal').modal('hide');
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