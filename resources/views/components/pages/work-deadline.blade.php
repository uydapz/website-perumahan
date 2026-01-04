<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <x-DataTables :tabel="$title" jenis="multi-filter-select">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Tugas</th>
                <th>Deadline</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>No</th>
                <th>Nama Tugas</th>
                <th>Deadline</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
        <tbody>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </x-DataTables>
</x-DashboardLayout>
