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
            @foreach ($deadline as $d)
            <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->tugas }}</td>
                    <td class="deadline-time" data-deadline="{{ $d->waktu }}"></td>
                    <x-buttonAction edit="deadline/{{ $d->id }}" />
            </tr>
            @endforeach
        </tbody>
    </x-DataTables>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil semua elemen dengan kelas 'deadline-time'
            var deadlineElements = document.querySelectorAll('.deadline-time');
    
            // Loop melalui setiap elemen dan ubah tampilan waktu
            deadlineElements.forEach(function (element) {
                var deadlineTimestamp = new Date(element.dataset.deadline).getTime();
                var nowTimestamp = new Date().getTime();
                var timeDiff = deadlineTimestamp - nowTimestamp;
    
                // Hitung selisih hari
                var daysDiff = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
    
                // Tampilkan dalam format "x hari lagi"
                element.textContent = daysDiff + ' Hari';
            });
        });
    </script>
    
</x-DashboardLayout>
