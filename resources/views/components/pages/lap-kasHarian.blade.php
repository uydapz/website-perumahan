<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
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
                        <label for="perumahan">Perumahan :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Semua Perumahan</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tanggal">Dari Tanggal :</label>
                        <input type="date" class="form-control" id="tanggal">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tanggal">Sampai Tanggal :</label>
                        <input type="date" class="form-control" id="tanggal">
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
                <th>Saldo Awal</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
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
                <th>Saldo Awal</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($lap_kas as $l)
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <x-buttonAction read="lap-kas-harian/{{ $l->id }}"
                        print="lap-kas-harian/{{ $l->id }}" />
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
