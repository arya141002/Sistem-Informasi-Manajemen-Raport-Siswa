<?= $this->extend('layout/index') ?>

<?= $this->section('title') ?>
Dashboard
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
                                <h4 class="card-title mb-0">Guru</h4>
                            </div>
                            <div class="ms-auto d-flex align-items-center">
                                <form class="d-flex me-2 mb-3" id="form-cari-guru" onsubmit="return false;">
                                    <input class="form-control me-2" type="search" id="input-cari-guru" placeholder="Cari guru..." aria-label="Cari">
                                </form>
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahGuruModal">
                                    + Tambah Guru
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="table-guru" class="table mb-0 text-nowrap varient-table align-middle fs-3">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-0 text-muted">
                                    Nomor Induk
                                    </th>
                                    <th scope="col" class="px-0 text-muted">Nama</th>
                                    <th scope="col" class="px-0 text-muted">
                                    Mata Pelajaran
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
<div class="modal fade" id="tambahGuruModal" tabindex="-1" aria-labelledby="tambahGuruModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg untuk memperbesar modal -->
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahGuruModalLabel">Tambah Guru</h5>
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
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="nomor_induk" class="form-label">Nomor Induk</label>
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
                                <label for="mapel" class="form-label">Mata Pelajaran</label>
                                <select class="form-select" id="mapel" name="mapel" required>
                                    <option value="" disabled selected>Pilih Mata Pelajaran</option>
                                    <?php foreach($mapel as $m): ?>
                                        <option value="<?= $m['kode_mapel'] ?>"><?= $m['nama_mapel'] ?></option>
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
                                <label for="usernamee" class="form-label">Username</label>
                                <input type="text" class="form-control" id="usernamee" name="usernamee" required>
                            </div>
                            <div class="mb-3">
                                <label for="namae" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="namae" name="namae" required>
                            </div>
                            <div class="mb-3">
                                <label for="nomor_induke" class="form-label">Nomor Induk</label>
                                <input type="text" class="form-control" id="nomor_induke" name="nomor_induke" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahire" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahire" name="tanggal_lahire" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="passworde" class="form-label">Password</label>
                                <input type="password" class="form-control" id="passworde" name="passworde" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamate" class="form-label">Alamat</label>
                                <input type="text" class="form-control" id="alamate" name="alamate" required>
                            </div>
                            <div class="mb-3">
                                <label for="mapele" class="form-label">Mata Pelajaran</label>
                                <select class="form-select" id="mapele" name="mapele" required>
                                    <option value="" disabled selected>Pilih Mata Pelajaran</option>
                                    <?php foreach($mapel as $m): ?>
                                        <option value="<?= $m['kode_mapel'] ?>"><?= $m['nama_mapel'] ?></option>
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
            url: "<?= BASEURLKU ?>guru/data",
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
        let username = $('#username').val();
        let nama = $('#nama').val();
        let nomor_induk = $('#nomor_induk').val();
        let password = $('#password').val();
        let alamat = $('#alamat').val();
        let mapel = $('#mapel').val();
        let tanggal_lahir = $('#tanggal_lahir').val();
        if(username == '' || nama == '' || nomor_induk == '' || password == '' || alamat == '' || mapel == '' || tanggal_lahir == ''){
            $('#form-error').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }

        $.ajax({
            url: "<?= BASEURLKU ?>guru/store",
            method: "POST",
            dataType: "json",
            data: {
                username: username,
                nama: nama,
                nomor_induk: nomor_induk,
                password: password,
                alamat: alamat,
                mapel: mapel,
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
                        .text('Data guru berhasil disimpan.');
                    
                    // Close the modal and reset the form
                    $('#tambahGuruModal').modal('hide');
                    $('#tambahGuruModal form')[0].reset();
                    
                    // Show success modal notification
                    // Remove previous success modal if exists
                    $('#successAddModal').remove();
                    
                    let successHtml = `
                        <div class="modal fade" id="successAddModal" tabindex="-1" aria-labelledby="successAddLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="successAddLabel">Berhasil</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <i class="ti ti-circle-check text-success" style="font-size:2rem;"></i>
                                        <p class="mt-3 mb-0">Data guru berhasil ditambahkan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    $('body').append(successHtml);
                    
                    // Show the modal immediately after appending to DOM
                    let successModal = new bootstrap.Modal(document.getElementById('successAddModal'));
                    successModal.show();
                    
                    setTimeout(function() {
                        if($('#successAddModal').length) {
                            let modalInstance = bootstrap.Modal.getInstance(document.getElementById('successAddModal'));
                            if(modalInstance) {
                                modalInstance.hide();
                            }
                            $('#successAddModal').remove();
                        }
                        data(); // reload datatable
                    }, 5000);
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
                url: "<?= BASEURLKU ?>guru/hapus/" + id,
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
            url: "<?= BASEURLKU ?>guru/edit/" + id,
            method: "GET",
            dataType: "json",
            success: function(response) {
                if(response.status == 'success'){
                    let guru = response.data;
                    $('#editGuruModalLabel').text('Edit Guru');
                    $('#usernamee').val(guru.username).prop('disabled', true);
                    $('#namae').val(guru.nama_lengkap);
                    $('#nomor_induke').val(guru.nip);
                    $('#tanggal_lahire').val(guru.tanggal_lahir);
                    $('#alamate').val(guru.alamat);
                    $('#mapele').val(guru.mapel);
                    $('#passworde').parent().hide(); // Sembunyikan field password saat edit
                    $('#editGuruModal').modal('show');

                    // Ubah tombol simpan menjadi update
                    $('#editGuruModal .modal-footer button.btn-primary').off('click').on('click', function() {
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
        let nama = $('#namae').val();
        let nomor_induk = $('#nomor_induke').val();
        let alamat = $('#alamate').val();
        let mapel = $('#mapele').val();
        let tanggal_lahir = $('#tanggal_lahire').val();
        if(nama == '' || nomor_induk == '' || alamat == '' || mapel == '' || tanggal_lahir == ''){
            $('#form-errore').text('Semua field harus diisi').css({
                'border': '1px solid #dc3545',
                'padding': '4px',
                'border-radius': '4px'
            });
            return;
        }
        $.ajax({
            url: "<?= BASEURLKU ?>guru/update",
            method: "POST",
            dataType: "json",
            data: {
                id: id,
                nama: nama,
                nomor_induk: nomor_induk,
                alamat: alamat,
                mapel: mapel,
                tanggal_lahir: tanggal_lahir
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