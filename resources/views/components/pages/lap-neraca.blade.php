<x-DashboardLayout :title="$title ?? '' " :induk="$induk ?? '' " >
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                Filter Data
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="perumahan">Perusahaan :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Semua Perumahan</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="perumahan">Perumahan :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Semua Perumahan</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check">
                        <label>Jenis Laporan</label><br />
                        <label class="form-radio-label">
                            <input class="form-radio-input" type="radio" name="jenis" value="" checked="">
                            <span class="form-radio-sign">Rill</span>
                        </label>
                        <label class="form-radio-label ml-3">
                            <input class="form-radio-input" type="radio" name="jenis" value="">
                            <span class="form-radio-sign">Ajb</span>
                        </label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="perumahan">Bulan :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Januari</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="perumahan">Tahun :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>2024</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="perumahan">Jenis Laporan :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Tidak Rinci</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button class="btn btn-warning"><i class="fa fa-file-pdf"></i> Export PDF</button>
                <button class="btn btn-success"> <i class="fa fa-file-excel"></i> Export Excel</button>
            </div>
        </div>
    </div>
</x-DashboardLayout>