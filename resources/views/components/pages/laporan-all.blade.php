<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <x-DataTables :tabel="$title" jenis="basic-datatables">
        <thead>
            <tr>
                <th>No</th>
                <th>Perumahan</th>
                <th>Unit</th>
                <th>Jenis</th>
                <th>Konsumen</th>
                <th>Progress Bangunan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Perumahan</th>
                <th>Unit</th>
                <th>Jenis</th>
                <th>Konsumen</th>
                <th>Progress Bangunan</th>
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
                    <td>{{ $r->status_subsidi == 1 ? 'Subsidi' : 'Non Subsidi' }}</td>
                    <td>{{ $r->konsumen->nama ?? 'Tidak Ada Pemesan' }}</td>
                    <td>
                        <div class="progress" role="progressbar" aria-label="Default striped example"
                            aria-valuenow="{{ $r->progress }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar progress-bar-striped" style="width: {{ $r->progress }}%;">{{ $r->progress == 100 ? 'completed' : '' }}</div>
                        </div>
                        @if ($r->progress != 100)
                            <div class="align-right">
                                <p>{{ $r->progress }}%</p>
                            </div>
                        @endif
                    </td>
                    <td>{{ $r->status_pesan == 1 ? 'Terpesan' : 'Belum Dipesan' }}</td>
                    <x-buttonAction read="laporan-owner/{{ $r->id }}"/>
                </tr>
            @endforeach
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
