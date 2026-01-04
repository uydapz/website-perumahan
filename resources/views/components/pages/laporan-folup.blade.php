<x-DashboardLayout :title="$title ?? '' " :induk="$induk ?? '' " >
    <x-DataTables :tabel="$title" jenis="basic-datatables">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Konsumen</th>
                <th>Progress</th>
                <th>Follow Up</th>
                <th>Input Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Konsumen</th>
                <th>Progress</th>
                <th>Follow Up</th>
                <th>Input Oleh</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($folup as $f)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $f->created_at }}</td>
                    <td>{{ $f->konsumen->nama }}</td>
                    <td>Progress</td>
                    <td>{{ $f->tipe }}</td>
                    <td>{{ $f->keterangan }}</td>
                    <x-buttonAction edit="folup-konsumen/{{ $f->id }}" delete="folup-konsumen/{{ $f->id }}" />
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>