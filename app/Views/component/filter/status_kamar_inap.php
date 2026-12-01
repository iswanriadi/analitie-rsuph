<div class="col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
        <label class="mb-0">Status Keluar</label>
        <div class="select2-wrapper">
            <select id="filter-status-kamar-inap" name="status-kamar-inap" class="form-control select2-multiple" multiple style="width: 100%;">
                <?php foreach ($statusKamarInap as $row): ?>
                    <option value="<?= $row['id']; ?>" data-status="<?= $row['status']; ?>"><?= $row['nama']; ?></option>
                <?php endforeach; ?>
            </select>
            <div class="select2-actions">
                <button type="button" class="btn-action btn-check-all" title="Pilih Semua" data-target="filter-status-kamar-inap">
                    <i class="fa fa-check"></i>
                </button>
                <button type="button" class="btn-action btn-uncheck-all" title="Hapus Semua" data-target="filter-status-kamar-inap">
                    <i class="fa fa-xmark"></i>
                </button>
            </div>
        </div>
    </div>
</div>