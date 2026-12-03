<div class="card card-primary card-outline d-none" id="card-form">
    <div class="card-header">
        <h5 class="card-title">Data Rawat Inap Berdasarkan No. Rawat</h5>
        <div class="card-tools"></div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group">
                    <label class="mb-0">No. Rawat dan No. RM</label>
                    <input type="text" id="filter-form-pasien" name="filter-form-pasien" class="form-control" disabled="">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label class="mb-0">No. Rawat dan No. RM Bayi</label>
                    <textarea id="filter-form-bayi" name="filter-form-bayi" class="form-control" rows="1" disabled=""></textarea>
                </div>
            </div>
        </div>
        <hr class="mt-2 mb-4">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="table-form-non-gabung" class="table table-sm table-bordered table-hover mb-0 d-none">
                        <thead>
                            <tr>
                                <th class="text-center align-middle" style="min-width: 150px;">Kode Kamar</th>
                                <th class="text-center align-middle" style="min-width: 200px;">Diagnosa Awal</th>
                                <th class="text-center align-middle" style="min-width: 150px;">Status Keluar</th>
                                <th class="text-center align-middle" style="min-width: 170px;">Tanggal Masuk</th>
                                <th class="text-center align-middle" style="min-width: 150px;">Jam Masuk</th>
                                <th class="text-center align-middle" style="min-width: 170px;">Tanggal Keluar</th>
                                <th class="text-center align-middle" style="min-width: 150px;">Jam Keluar</th>
                                <th class="text-center align-middle" style="min-width: 250px;">Catatan</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <table id="table-form-gabung" class="table table-sm table-bordered table-hover mb-0 d-none">
                        <thead>
                            <tr>
                                <th class="text-center align-middle" style="min-width: 150px;">Kode Kamar</th>
                                <th class="text-center align-middle" style="min-width: 200px;">Diagnosa Awal</th>
                                <th class="text-center align-middle" style="min-width: 150px;">Status Keluar</th>
                                <th class="text-center align-middle" style="min-width: 170px;">Tanggal Masuk</th>
                                <th class="text-center align-middle" style="min-width: 150px;">Jam Masuk</th>
                                <th class="text-center align-middle" style="min-width: 170px;">Tanggal Keluar</th>
                                <th class="text-center align-middle" style="min-width: 150px;">Jam Keluar</th>
                                <th class="text-center align-middle" style="min-width: 350px;">Mapping<br>(No. Rawat | Status Rawat Gabung)</th>
                                <th class="text-center align-middle" style="min-width: 250px;">Catatan</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button type="button" class="btn btn-primary float-right" id="btn-form-refresh">Refresh</button>
        <button type="button" class="btn btn-outline-primary float-right mr-2" id="btn-form-kembali">Kembali</button>
    </div>
</div>