<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <x-DataTables :tabel="$title" jenis="basic-datatables" modal="AddPegawai">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama Pegawai</th>
                <th>NIK</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Foto</th>
                <th>Nama Pegawai</th>
                <th>NIK</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($user as $u)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $u->foto) }}" style="width: 50px; height:50px;" alt="">
                    </td>
                    <td>{{ $u->nama }}</td>
                    <td>{{ $u->nik }}</td>
                    <td>{{ $u->jabatan->jabatan ?? 'nothing role' }}</td>
                    <x-buttonAction edit="pegawai/{{ $u->id }}" delete="pegawai/{{ $u->id }}" />
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
