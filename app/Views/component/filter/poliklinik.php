<div class="col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
        <label class="mb-0">Poliklinik</label>
        <div class="select2-wrapper">
            <select id="filter-poliklinik" name="poliklinik" class="form-control select2-multiple" multiple style="width: 100%;">
                <?php foreach ($poliklinik as $row): ?>
                    <option value="<?= $row['id']; ?>" data-status="<?= $row['status']; ?>"><?= $row['nama']; ?></option>
                <?php endforeach; ?>
            </select>
            <div class="select2-actions">
                <button type="button" class="btn-action btn-check-all" title="Pilih Semua" data-target="filter-poliklinik">
                    <i class="fa fa-check"></i>
                </button>
                <button type="button" class="btn-action btn-uncheck-all" title="Hapus Semua" data-target="filter-poliklinik">
                    <i class="fa fa-xmark"></i>
                </button>
            </div>
        </div>
    </div>
</div>