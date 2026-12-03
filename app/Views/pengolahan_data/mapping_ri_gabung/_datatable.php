<div class="card card-primary card-outline" id="card-datatable">
    <div class="card-header">
        <h5 class="card-title">Data Rawat Inap Gabung</h5>
        <div class="card-tools"></div>
    </div>
    <div class="card-body">
        <div class="row">
            <?= $this->include('component/filter/tanggal_masuk'); ?>
            <?= $this->include('component/filter/tanggal_keluar'); ?>
            <?= $this->include('component/filter/ruangan'); ?>
            <?= $this->include('component/filter/penjamin'); ?>
            <?= $this->include('component/filter/status_kamar_inap'); ?>
            <?= $this->include('component/filter/status_mapping_ri'); ?>
            <?= $this->include('component/filter/status_rawat_gabung'); ?>
            <div class="col-12">
                <div class="form-group">
                    <button type="button" class="btn btn-primary" id="btn-data-refresh">Refresh Data</button>
                </div>
            </div>
        </div>
        <hr class="mt-2 mb-4">
        <div class="row">
            <div class="col-12">
                <table id="datatable" class="table table-sm table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center align-middle">Tanggal Masuk</th>
                            <th class="text-center align-middle">Tanggal Keluar</th>
                            <th class="text-center align-middle">No. Rawat</th>
                            <th class="text-center align-middle">No. RM</th>
                            <th class="text-center align-middle">Ruangan</th>
                            <th class="text-center align-middle">Cara Bayar</th>
                            <th class="text-center align-middle">Status Keluar</th>
                            <th class="text-center align-middle">Status Mapping</th>
                            <th class="text-center align-middle">No. Rawat Mapping</th>
                            <th class="text-center align-middle">Status Rawat Gabung</th>
                            <th class="text-center align-middle">Catatan</th>
                            <th class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        <hr class="mt-2 mb-4">
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info mb-0">
                    <i class="icon fa-solid fa-exclamation-circle"></i><span class="font-weight-bold font-italic">Informasi</span>
                    <ul class="my-0">
                        <li>Data yang ditampilkan adalah data kamar inap SIMRS tanpa rawat inap gabung</li>
                        <li>Jika ada pasien yang digabungkan di SIMRS, diperlukan data mapping (no. rawat dan status rawat gabung)</li>
                        <li>No. rawat mapping adalah no. rawat pemilik asli data kamar inap</li>
                        <li>Status rawat gabung adalah status yang menunjukkan apakah pasien telah digabungkan atau tidak</li>
                        <li>Catatan:
                            <ul class="my-0">
                                <li>Tanggal dan jam masuk tidak diisi</li>
                                <li>Tanggal dan jam keluar tidak diisi</li>
                                <li>Tanggal dan jam masuk tidak sama dengan tanggal dan jam keluar kamar sebelumnya</li>
                                <li>Tanggal dan jam keluar tidak sama dengan tanggal dan jam masuk kamar berikutnya</li>
                                <li>Kamar inap selain terakhir seharusnya cara keluar 'Pindah Kamar'</li>
                                <li>Kamar inap terakhir seharusnya cara keluar bukan 'Pindah Kamar'</li>
                                <li>Tanggal dan jam keluar mundur dari tanggal dan jam masuk</li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>