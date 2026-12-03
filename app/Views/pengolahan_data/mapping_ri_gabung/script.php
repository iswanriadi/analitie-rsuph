<script>
    let id = null;
    let statusGabung = null;
    let dataKamarInap = null;
    let tanggalMasuk = [];
    let jamMasuk = [];
    let tanggalKeluar = [];
    let jamKeluar = [];

    function resetForm() {
        $('#filter-form-pasien').val('');
        $('#filter-form-bayi').val('');
        $('#table-form-non-gabung').addClass('d-none');
        $('#table-form-non-gabung tbody').empty();
        $('#table-form-gabung').addClass('d-none');
        $('#table-form-gabung tbody').empty();
    }

    $(document).on('click', '#btn-form-kembali', function() {
        $('#card-form').addClass('d-none');
        $('#card-datatable').removeClass('d-none');
        datatable.ajax.reload();
    });

    $(document).on('click', '#btn-form-refresh', function() {
        if (statusGabung === 'non-gabung') {
            refreshFormNonGabung();
        } else if (statusGabung === 'gabung') {
            refreshFormGabung();
        }
    });

    $(document).on('click', '.btn-kunjungan-non-gabung', function() {
        id = $(this).data('id');
        statusGabung = 'non-gabung';

        $('#card-datatable').addClass('d-none');
        $('#card-form').removeClass('d-none');
        refreshFormNonGabung();
    });

    $(document).on('click', '.btn-kunjungan-gabung', function() {
        id = $(this).data('id');
        statusGabung = 'gabung';

        $('#card-datatable').addClass('d-none');
        $('#card-form').removeClass('d-none');
        refreshFormGabung();
    });

    async function refreshFormNonGabung() {
        resetForm();
        $('#table-form-non-gabung').removeClass('d-none');

        try {
            loader.show();

            const response = await fetch(`<?= base_url(); ?>pd/mapping/ri-gabung/${id}/non-gabung`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            });

            const result = await response.json();

            if (response.status !== 200) {
                swalMessage(response.status === 400 ? 'warning' : 'error', result.message);
                return;
            }

            $('#filter-form-pasien').val(result.data.noRawatRm.pasien);
            $('#filter-form-bayi').val('-');
            dataKamarInap = result.data.kamarInap;
            tanggalMasuk = [];
            jamMasuk = [];
            tanggalKeluar = [];
            jamKeluar = [];

            $.each(result.data.kamarInap, function(index, row) {
                $('#table-form-non-gabung tbody').append(`<tr data-row="${index}">
                    <td class="text-center align-middle">${row.kode_kamar}</td>
                    <td class="text-center align-middle">${row.diagnosa_awal}</td>
                    <td class="text-center align-middle">${row.status_keluar}</td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-tanggal-masuk-${index}" name="form-tanggal-masuk-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-tanggal-masuk" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-jam-masuk-${index}" name="form-jam-masuk-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-jam-masuk" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-tanggal-keluar-${index}" name="form-tanggal-keluar-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-tanggal-keluar" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-jam-keluar-${index}" name="form-jam-keluar-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-jam-keluar" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-left align-middle">${row.catatan}</td>
                </tr>`);

                tanggalMasuk[index] = $(`#form-tanggal-masuk-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    dateFormat: 'd/m/Y',
                    defaultDate: moment(row.tanggal_masuk, 'YYYY-MM-DD').toDate(),
                });
                jamMasuk[index] = $(`#form-jam-masuk-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    enableTime: true,
                    noCalendar: true,
                    enableSeconds: true,
                    time_24hr: true,
                    dateFormat: 'H:i:S',
                    defaultDate: row.jam_masuk,
                });
                tanggalKeluar[index] = $(`#form-tanggal-keluar-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    dateFormat: 'd/m/Y',
                    defaultDate: moment(row.tanggal_keluar, 'YYYY-MM-DD').toDate(),
                });
                jamKeluar[index] = $(`#form-jam-keluar-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    enableTime: true,
                    noCalendar: true,
                    enableSeconds: true,
                    time_24hr: true,
                    dateFormat: 'H:i:S',
                    defaultDate: row.jam_keluar,
                });
            });
        } catch (error) {
            swalMessage('error');
        } finally {
            loader.hide();
        }
    }

    async function refreshFormGabung() {
        resetForm();
        $('#table-form-gabung').removeClass('d-none');

        try {
            loader.show();

            const response = await fetch(`<?= base_url(); ?>pd/mapping/ri-gabung/${id}/gabung`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            });

            const result = await response.json();

            if (response.status !== 200) {
                swalMessage(response.status === 400 ? 'warning' : 'error', result.message);
                return;
            }

            $('#filter-form-pasien').val(result.data.noRawatRm.pasien);
            $('#filter-form-bayi').val(result.data.noRawatRm.bayi);
            dataKamarInap = result.data.kamarInap;
            tanggalMasuk = [];
            jamMasuk = [];
            tanggalKeluar = [];
            jamKeluar = [];

            $.each(result.data.kamarInap, function(index, row) {
                $('#table-form-gabung tbody').append(`<tr data-row="${index}">
                    <td class="text-center align-middle">${row.kode_kamar}</td>
                    <td class="text-center align-middle">${row.diagnosa_awal}</td>
                    <td class="text-center align-middle">${row.status_keluar}</td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-tanggal-masuk-${index}" name="form-tanggal-masuk-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-tanggal-masuk" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-jam-masuk-${index}" name="form-jam-masuk-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-jam-masuk" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-tanggal-keluar-${index}" name="form-tanggal-keluar-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-tanggal-keluar" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <input type="text" id="form-jam-keluar-${index}" name="form-jam-keluar-${index}" class="form-control flatpickr" style="background-color: #fff;" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-jam-keluar" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-center align-middle"><div class="input-group px-2">
                        <span class="input-group-prepend"><span class="badge badge-${row.mapping_no_rawat ? 'success' : 'danger'} d-inline-flex align-items-center justify-content-center" style="width: 40px; border-top-right-radius: 0; border-bottom-right-radius: 0;">${row.mapping_no_rawat ? 'Sudah' : 'Belum'}</span></span>
                        <input type="text" value="${row.mapping_no_rawat ?? ''}" id="form-mapping-no-rawat-${index}" name="form-mapping-no-rawat-${index}" class="form-control" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?>>
                        <span class="input-group-append"><span class="input-group-text"><input type="checkbox" ${row.mapping_is_gabung == 1 ? 'checked=""' : ''} id="form-mapping-is-gabung-${index}" name="form-mapping-is-gabung-${index}" <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '' : 'disabled=""'; ?> title="Gabungkan?"></span></span>
                        <?= acl_permission(session()->get('role'), uri_string(), 'update') ? '<span class="input-group-append"><button class="btn btn-primary btn-form-simpan-mapping" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button></span>' : ''; ?>
                    </div></td>
                    <td class="text-left align-middle">${row.catatan}</td>
                </tr>`);

                tanggalMasuk[index] = $(`#form-tanggal-masuk-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    dateFormat: 'd/m/Y',
                    defaultDate: moment(row.tanggal_masuk, 'YYYY-MM-DD').toDate(),
                });
                jamMasuk[index] = $(`#form-jam-masuk-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    enableTime: true,
                    noCalendar: true,
                    enableSeconds: true,
                    time_24hr: true,
                    dateFormat: 'H:i:S',
                    defaultDate: row.jam_masuk,
                });
                tanggalKeluar[index] = $(`#form-tanggal-keluar-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    dateFormat: 'd/m/Y',
                    defaultDate: moment(row.tanggal_keluar, 'YYYY-MM-DD').toDate(),
                });
                jamKeluar[index] = $(`#form-jam-keluar-${index}`).flatpickr({
                    locale: 'id',
                    mode: 'single',
                    enableTime: true,
                    noCalendar: true,
                    enableSeconds: true,
                    time_24hr: true,
                    dateFormat: 'H:i:S',
                    defaultDate: row.jam_keluar,
                });
            });
        } catch (error) {
            swalMessage('error');
        } finally {
            loader.hide();
        }
    }

    async function simpanForm(url, row, data) {
        try {
            loader.show();

            const response = await fetch(`<?= base_url(); ?>pd/mapping/ri-gabung/simpan/${url}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfMeta.getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    row: row,
                    data: data,
                }),
            });

            const result = await response.json();

            if (response.status === 200) {
                if ($('#table-form-non-gabung').is(':visible')) {
                    refreshFormNonGabung();
                } else if ($('#table-form-gabung').is(':visible')) {
                    refreshFormGabung();
                }
                swalMessage('success', result.message);
            } else {
                swalMessage(response.status === 400 ? 'warning' : 'error', result.message);
            }
        } catch (error) {
            swalMessage('error');
        } finally {
            loader.hide();
        }
    }

    $(document).on('click', '.btn-form-simpan-tanggal-masuk', function() {
        let index = $(this).closest('tr').data('row');
        let row = dataKamarInap[index];

        if (!moment(new Date(tanggalMasuk[index].selectedDates[0])).isValid()) {
            Swal.fire({
                icon: 'error',
                text: 'Terjadi kesalahan, data tidak valid',
            });
        }

        simpanForm('tanggal-masuk', row, moment(new Date(tanggalMasuk[index].selectedDates[0])).format('YYYY-MM-DD'));
    });

    $(document).on('click', '.btn-form-simpan-jam-masuk', function() {
        let index = $(this).closest('tr').data('row');
        let row = dataKamarInap[index];

        if (!moment(new Date(jamMasuk[index].selectedDates[0])).isValid()) {
            Swal.fire({
                icon: 'error',
                text: 'Terjadi kesalahan, data tidak valid',
            });
        }

        simpanForm('jam-masuk', row, moment(new Date(jamMasuk[index].selectedDates[0])).format('HH:mm:ss'));
    });

    $(document).on('click', '.btn-form-simpan-tanggal-keluar', function() {
        let index = $(this).closest('tr').data('row');
        let row = dataKamarInap[index];

        if (!moment(new Date(tanggalKeluar[index].selectedDates[0])).isValid()) {
            Swal.fire({
                icon: 'error',
                text: 'Terjadi kesalahan, data tidak valid',
            });
        }

        simpanForm('tanggal-keluar', row, moment(new Date(tanggalKeluar[index].selectedDates[0])).format('YYYY-MM-DD'));
    });

    $(document).on('click', '.btn-form-simpan-jam-keluar', function() {
        let index = $(this).closest('tr').data('row');
        let row = dataKamarInap[index];

        if (!moment(new Date(jamKeluar[index].selectedDates[0])).isValid()) {
            Swal.fire({
                icon: 'error',
                text: 'Terjadi kesalahan, data tidak valid',
            });
        }

        simpanForm('jam-keluar', row, moment(new Date(jamKeluar[index].selectedDates[0])).format('HH:mm:ss'));
    });

    $(document).on('click', '.btn-form-simpan-mapping', function() {
        let index = $(this).closest('tr').data('row');
        let row = dataKamarInap[index];

        data = {
            mapping_no_rawat: $(`#form-mapping-no-rawat-${index}`).val(),
            mapping_is_gabung: $(`#form-mapping-is-gabung-${index}`).is(':checked') ? 1 : 0,
        };

        simpanForm('mapping', row, data);
    });
</script>