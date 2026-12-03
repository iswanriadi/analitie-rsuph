<script>
    $(document).on('click', '#btn-data-refresh', function() {
        datatable.ajax.reload();
    });

    let datatable = $('#datatable').DataTable({
        processing: false,
        serverSide: true,
        responsive: true,
        deferRender: true,
        autoWidth: true,
        scrollX: true,
        ajax: {
            url: '<?= base_url(); ?>pd/mapping/ri-gabung/fetch-dt',
            type: 'POST',
            beforeSend: function() {
                loader.show();
            },
            data: function(data) {
                data.<?= csrf_token(); ?> = $('meta[name="csrf-token"]').attr('content');
                data.tanggalMasukAwal = moment(new Date(filterTanggalMasuk.selectedDates[0])).isValid() ? moment(new Date(filterTanggalMasuk.selectedDates[0])).format('YYYY-MM-DD') : 'semua';
                data.tanggalMasukAkhir = moment(new Date(filterTanggalMasuk.selectedDates[1])).isValid() ? moment(new Date(filterTanggalMasuk.selectedDates[1])).format('YYYY-MM-DD') : 'semua';
                data.tanggalKeluarAwal = moment(new Date(filterTanggalKeluar.selectedDates[0])).isValid() ? moment(new Date(filterTanggalKeluar.selectedDates[0])).format('YYYY-MM-DD') : 'semua';
                data.tanggalKeluarAkhir = moment(new Date(filterTanggalKeluar.selectedDates[1])).isValid() ? moment(new Date(filterTanggalKeluar.selectedDates[1])).format('YYYY-MM-DD') : 'semua';
                data.ruangan = filterRuangan.val();
                data.penjamin = filterPenjamin.val();
                data.statusKamarInap = filterStatusKamarInap.val();
                data.statusMappingRi = filterStatusMappingRi.val();
                data.statusRawatGabung = filterStatusRawatGabung.val();
            },
            dataSrc: function(result) {
                return result.data;
            },
            error: function(xhr) {
                loader.hide();
                swalMessage(xhr.status === 400 ? 'warning' : 'error', xhr.responseJSON?.message);
            },
        },
        columns: [{
                data: 'dt_masuk',
                width: '150px',
                className: 'text-center align-middle',
                searchable: false,
                render: function(data, type, row, meta) {
                    return moment(new Date(data)).format('DD-MM-YYYY HH:mm:ss');
                },
            },
            {
                data: 'dt_keluar',
                width: '150px',
                className: 'text-center align-middle',
                searchable: false,
                render: function(data, type, row, meta) {
                    return data ? moment(new Date(data)).format('DD-MM-YYYY HH:mm:ss') : data;
                },
            },
            {
                data: 'no_rawat',
                width: '150px',
                className: 'text-center align-middle',
            },
            {
                data: 'no_rm',
                width: '80px',
                className: 'text-center align-middle',
            },
            {
                data: 'ruangan_nama',
                width: '150px',
                className: 'text-center align-middle',
                searchable: false,
            },
            {
                data: 'cara_bayar',
                width: '150px',
                className: 'text-center align-middle',
                searchable: false,
            },
            {
                data: 'status_keluar',
                width: '150px',
                className: 'text-center align-middle',
                searchable: false,
            },
            {
                data: 'status_mapping',
                width: '150px',
                className: 'text-center align-middle',
                searchable: false,
                render: function(data, type, row, meta) {
                    if (data === 'Tidak perlu dimapping' || data === 'Sudah dimapping') {
                        return `<span class="badge badge-success p-1">${data}</span>`;
                    } else if (data === 'Perlu dimapping') {
                        return `<span class="badge badge-danger p-1">${data}</span>`;
                    }
                    return data;
                },
            },
            {
                data: 'mapping_no_rawat',
                width: '150px',
                className: 'text-center align-middle',
                searchable: false,
                render: function(data, type, row, meta) {
                    if (data === 'Belum') {
                        return `<span class="badge badge-danger p-1">${data}</span>`;
                    }
                    return data;
                },
            },
            {
                data: 'mapping_status_rawat_gabung',
                width: '80px',
                className: 'text-center align-middle',
                searchable: false,
                render: function(data, type, row, meta) {
                    if (data === 'Belum') {
                        return `<span class="badge badge-danger p-1">${data}</span>`;
                    }
                    return data;
                },
            },
            {
                data: 'catatan',
                width: '250px',
                className: 'text-left align-middle',
                orderable: false,
                searchable: false,
                render: function(data, type, row, meta) {
                    if (data) {
                        return data.replace(/\n/g, '<br>');
                    }
                    return data;
                },
            },
            {
                data: null,
                width: '150px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false,
                render: function(data, type, row, meta) {
                    return `<div class="btn-group">
                        <?= acl_permission(session()->get('role'), uri_string(), 'read') ? '<button class="btn btn-outline-primary btn-sm ${data.status_mapping == "Tidak perlu dimapping" ? "btn-kunjungan-non-gabung" : "btn-kunjungan-gabung"}" title="Detail" data-id="${data.id}"><i class="fa-solid fa-eye"></i></button>' : ''; ?>
                    </div>`;
                },
            },
        ],
        ordering: false,
        searching: false,
        lengthMenu: [
            [10, 50, 100, 500, 1000],
            [10, 50, 100, 500, 1000],
        ],
        pageLength: 10,
        language: languageDt(),
        drawCallback: function() {
            loader.hide();
        },
    });
</script>