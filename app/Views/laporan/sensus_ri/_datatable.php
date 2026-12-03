<div class="card card-primary card-outline" id="card-datatable">
    <div class="card-header">
        <h5 class="card-title">Data Sensus Rawat Inap</h5>
        <div class="card-tools">
            <?php if (acl_permission(session()->get('role'), uri_string(), 'download')): ?>
                <div class="btn-group">
                    <button type="button" class="btn btn-tool dropdown-toggle" data-toggle="dropdown">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item btn-download-excel" data-mode="per-ruangan" style="cursor: pointer;">Download Excel (Per Ruangan)</a>
                        <a class="dropdown-item btn-download-excel" data-mode="total" style="cursor: pointer;">Download Excel (Total)</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <?= $this->include('component/filter/tanggal'); ?>
            <?= $this->include('component/filter/ruangan_single'); ?>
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
                            <th class="text-center align-middle">Ruangan</th>
                            <th class="text-center align-middle">Jumlah TT</th>
                            <th class="text-center align-middle">BOR</th>
                            <th class="text-center align-middle">LOS</th>
                            <th class="text-center align-middle">TOI</th>
                            <th class="text-center align-middle">BTO</th>
                            <th class="text-center align-middle">NDR</th>
                            <th class="text-center align-middle">GDR</th>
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
                        <li>Berdasarkan data kunjungan rawat inap yang sudah dimapping</li>
                        <li>Jika ada pasien rawat inap gabung yang belum dimapping, data rawat inap disamakan dengan data rawat inap pasien yang digabungkan</li>
                        <li>Filter tanggal:</li>
                        <ul class="my-0">
                            <li>Pasien yang masuk pada tanggal yang difilter</li>
                            <li>Pasien yang masuk sebelum tanggal yang difilter, tetapi masih dirawat pada tanggal yang difilter</li>
                        </ul>
                        <li>Jumlah tempat tidur sesuai data di menu pengaturan</li>
                        <li>ICD 10 utama dikosongkan untuk sementara</li>
                        <li>Pada <span class="font-weight-bold font-italic">excel data total</span>, data pasien digabungkan per no. rawat. Diambil waktu masuk pertama, waktu keluar terakhir, bed terakhir, status keluar terakhir, status gabung terakhir</li>
                        <li>Pasien yang sudah dimapping dan berstatus rawat gabung tidak dihitung di rekapitulasi</li>
                        <li><span class="font-weight-bold font-italic">Kenari Kelas 3</span> tidak dihitung di rekapitulasi</li>
                        <li><span class="font-weight-bold font-italic">Lama Dirawat:</span> Selisih waktu masuk dan keluar, minimal 1 jika bed selanjutnya beda ruangan</li>
                        <li><span class="font-weight-bold font-italic">Hari Perawatan:</span> Selisih waktu masuk dan keluar, termasuk hari pertama</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>