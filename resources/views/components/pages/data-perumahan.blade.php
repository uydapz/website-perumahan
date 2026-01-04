<x-DashboardLayout :title="$title ?? '' " :induk="$induk ?? '' " >
    <x-DataTables :tabel="$title" jenis="basic-datatables">
        <thead>
            <tr>
                <th>No</th>
                <th>Perumahan</th>
                <th>Unit</th>
                <th>Tipe</th>   
                <th>Jenis</th>
                <th>Konsumen</th>
                <th>Status Bangunan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Perumahan</th>
                <th>Unit</th>
                <th>Tipe</th>   
                <th>Jenis</th>
                <th>Konsumen</th>
                <th>Status Bangunan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            @foreach ($rumah as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $r->perumahan->nama ?? 'Belum Diinput' }}</td>
                    <td>{{ $r->blok }}</td>
                    <td>jenis</td>
                    <td>{{ $r->status_subsidi == 1 ? 'Subsidi' : 'Non Subsidi' }}</td>
                    <td>{{ $r->status_subsidi == 1 ? 'Subsidi' : 'Non Subsidi' }}</td>
                    <td>Surat trima</td>
                    <td>{{ $r->status_pesan == 1 ? 'Terpesan' : 'Belum Dipesan' }}</td>
                    <x-buttonAction edit="data-perum/{{ $r->id }}"/>
                </tr>
            @endforeach
        </tbody>
    </x-DataTables> 
</x-DashboardLayout>