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
            url: '<?= base_url(); ?>laporan/sensus/ri/fetch-dt',
            type: 'POST',
            beforeSend: function() {
                loader.show();
            },
            data: function(data) {
                data.<?= csrf_token(); ?> = $('meta[name="csrf-token"]').attr('content');
                data.tanggalAwal = moment(new Date(filterTanggal.selectedDates[0])).isValid() ? moment(new Date(filterTanggal.selectedDates[0])).format('YYYY-MM-DD') : 'semua';
                data.tanggalAkhir = moment(new Date(filterTanggal.selectedDates[1])).isValid() ? moment(new Date(filterTanggal.selectedDates[1])).format('YYYY-MM-DD') : 'semua';
                data.ruangan = filterRuanganSingle.val();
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
                data: 'ruangan_nama',
                width: '150px',
                className: 'text-center align-middle',
            },
            {
                data: 'jumlah_tt',
                width: '80px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false
            },
            {
                data: 'bor',
                width: '80px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false
            },
            {
                data: 'los',
                width: '80px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false
            },
            {
                data: 'toi',
                width: '80px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false
            },
            {
                data: 'bto',
                width: '80px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false
            },
            {
                data: 'ndr',
                width: '80px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false
            },
            {
                data: 'gdr',
                width: '80px',
                className: 'text-center align-middle',
                orderable: false,
                searchable: false
            },
        ],
        lengthChange: false,
        info: false,
        paging: false,
        ordering: false,
        searching: false,
        lengthMenu: [
            [10, 50, 100, 500, 1000],
            [10, 50, 100, 500, 1000],
        ],
        pageLength: -1,
        language: languageDt(),
        drawCallback: function() {
            loader.hide();
        },
    });
</script>