<script>
    $(document).on('click', '.btn-download-excel', function() {
        loader.show();

        $.ajax({
            url: '<?= base_url(); ?>laporan/sensus/ri/excel',
            type: 'POST',
            data: {
                <?= csrf_token(); ?>: $('meta[name="csrf-token"]').attr('content'),
                tanggalAwal: moment(new Date(filterTanggal.selectedDates[0])).isValid() ? moment(new Date(filterTanggal.selectedDates[0])).format('YYYY-MM-DD') : 'semua',
                tanggalAkhir: moment(new Date(filterTanggal.selectedDates[1])).isValid() ? moment(new Date(filterTanggal.selectedDates[1])).format('YYYY-MM-DD') : 'semua',
                ruangan: filterRuanganSingle.val(),
                mode: $(this).data('mode'),
            },
            xhrFields: {
                responseType: 'blob',
            },
            success: function(data, status, xhr) {
                let disposition = xhr.getResponseHeader('Content-Disposition');
                if (disposition && disposition.indexOf('filename=') !== -1) {
                    let matches = /filename="([^"]+)"/.exec(disposition);
                    if (matches != null && matches[1]) {
                        filename = matches[1];
                    }
                }
                let link = document.createElement('a');
                link.href = window.URL.createObjectURL(data);
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                link.remove();

                loader.hide();
            },
            error: function(data, status, xhr) {
                loader.hide();
                swalMessage('error');
            },
        });
    });
</script>