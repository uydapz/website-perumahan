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
                        <label for="perumahan">Semua Unit Rumah :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Semua Unit Rumah</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-DataTables :tabel="$title" jenis="basic-datatables">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nomor SPB</th>
                <th>Jenis</th>
                <th>Perumahan</th>
                <th>Blok</th>
                <th>Nominal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nomor SPB</th>
                <th>Jenis</th>
                <th>Perumahan</th>
                <th>Blok</th>
                <th>Nominal</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($p_spb as $p)
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <x-buttonAction read="lap-pengeluaran/{{ $p->id }}"
                        print="lap-pengeluaran/{{ $p->id }}" />
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
