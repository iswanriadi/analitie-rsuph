<script>
    const filterTanggal = $('#filter-tanggal').flatpickr({
        locale: 'id',
        mode: 'range',
        dateFormat: 'd/m/Y',
        defaultDate: [
            '<?= date('d/m/Y'); ?>',
            '<?= date('d/m/Y'); ?>',
        ],
    });
    const filterTanggalMasuk = $('#filter-tanggal-masuk').flatpickr({
        locale: 'id',
        mode: 'range',
        dateFormat: 'd/m/Y',
    });
    const filterTanggalKeluar = $('#filter-tanggal-keluar').flatpickr({
        locale: 'id',
        mode: 'range',
        dateFormat: 'd/m/Y',
        defaultDate: [
            '<?= date('d/m/Y'); ?>',
            '<?= date('d/m/Y'); ?>',
        ],
    });
    const filterPoliklinik = $('#filter-poliklinik').select2({
        language: 'id',
        closeOnSelect: false,
    });
    const filterRuangan = $('#filter-ruangan').select2({
        language: 'id',
        closeOnSelect: false,
    });
    const filterRuanganSingle = $('#filter-ruangan-single').select2({
        language: 'id',
    });
    const filterDokter = $('#filter-dokter').select2({
        language: 'id',
        closeOnSelect: false,
    });
    const filterPenjamin = $('#filter-penjamin').select2({
        language: 'id',
        closeOnSelect: false,
    });
    const filterStatusRegistrasi = $('#filter-status-registrasi').select2({
        language: 'id',
        closeOnSelect: false,
    });
    const filterStatusKamarInap = $('#filter-status-kamar-inap').select2({
        language: 'id',
        closeOnSelect: false,
    });
    const filterStatusMappingRi = $('#filter-status-mapping-ri').select2({
        language: 'id',
        closeOnSelect: false,
    });
    const filterStatusRawatGabung = $('#filter-status-rawat-gabung').select2({
        language: 'id',
        closeOnSelect: false,
    });

    $('.select2-multiple').on('change', function() {
        $(this).next('.select2-container').find('.select2-selection__rendered').prepend(`
            <li class="select2-selection__choice on">${$(this).select2('data').length} item dipilih</li>
        `);
    });
    $('.select2-multiple > option[data-status="1"]').prop('selected', 'true');
    $('.select2-multiple').trigger('change');

    $('.btn-check-all, .btn-uncheck-all').on('click', function() {
        const select = $('#' + $(this).data('target'));
        const checked = $(this).hasClass('btn-check-all');
        select.find('option').prop('selected', checked);
        select.trigger('change');
    });
</script>