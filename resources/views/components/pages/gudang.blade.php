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
            </div>
        </div>
    </div>
    <div class="container m-3">
        <div class="row">
            <div class="col-2">
                <button class="btn btn-primary">Stok Gudang</button>
            </div>
            <div class="col-2">
                <button class="btn btn-primary">Mutasi Gudang</button>
            </div>
            <div class="col-2">
                <button class="btn btn-primary">Rekap Stok</button>
            </div>
            <div class="col-2">
                <button class="btn btn-primary">Input Stok Awal</button>
            </div>
        </div>
    </div>
    
    <x-DataTables :tabel="$title" jenis="basic-datatables">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Merek</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Merek</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($gudang as $g)
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <x-buttonAction read="gudang/{{ $g->id }}" print="gudang/{{ $g->id }}" />
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
