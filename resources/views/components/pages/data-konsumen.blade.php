<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <x-DataTables :tabel="$title" jenis="basic-datatables">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nik</th>
                <th>Nama Konsumen</th>
                <th>Alamat</th>
                <th>No Hp</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nik</th>
                <th>Nama Konsumen</th>
                <th>Alamat</th>
                <th>No Hp</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($konsumen as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $k->created_at }}</td>
                    <td>{{ $k->nik }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->alamat }}</td>
                    <td>{{ $k->no_hp }}</td>
                    <x-buttonAction read="konsumen/{{ $k->id }}" edit="konsumen/{{ $k->id }}" delete="konsumen/{{ $k->id }}"/>
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
