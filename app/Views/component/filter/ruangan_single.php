<div class="col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
        <label class="mb-0">Ruangan</label>
        <select id="filter-ruangan-single" name="ruangan" class="form-control" style="width: 100%;">
            <option value="semua">Semua</option>
            <?php foreach ($ruangan as $row): ?>
                <option value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>