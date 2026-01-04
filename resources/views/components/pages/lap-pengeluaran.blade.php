<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                Filter Data
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tanggal">Dari Tanggal :</label>
                        <input type="date" class="form-control" id="tanggal">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tanggal">Sampai Tanggal :</label>
                        <input type="date" class="form-control" id="tanggal">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="perumahan">Perumahan :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Semua Perumahan</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="rumah">Semua Unit Rumah :</label>
                        <select class="form-control" id="rumah">
                            <option selected>Semua Unit Rumah</option>
                            <!-- Opsi Unit Rumah di sini -->
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-warning float-left" style="margin-right: 5px;"><i class="fa fa-file-pdf"></i> Export
                PDF</button>
            <button class="btn btn-success float-left" style="margin-right: 5px;"> <i class="fa fa-file-excel"></i>
                Export Excel</button>
            <button class="btn btn-primary float-right"><i class="fa fa-magnifying-glass"></i> Filter</button>
        </div>
    </div>
    <x-DataTables :tabel="$title" jenis="basic-datatables">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kwitansi</th>
                <th>Kelompok</th>
                <th>Unit Rumah</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kwitansi</th>
                <th>Kelompok</th>
                <th>Unit Rumah</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($lap_pengeluaran as $l)
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <x-buttonAction read="lap-pengeluaran/{{ $l->id }}"
                        print="lap-pengeluaran/{{ $l->id }}" />
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
