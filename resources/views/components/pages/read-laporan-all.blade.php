<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title"><i class="fa fa-toolbox"></i> Informasi Umum</h4>
            <button onclick="window.location.href='/dashboard/laporan'" type="button" class="btn btn-danger"style="border-radius:5px;"> <i
                    class="fa-solid fa-chevron-left"></i>
                Kembali</button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h3>Info Konsumen</h3>
                    <hr>
                    <ul>
                        <li>Nama Konsumen : {{ $rumah->konsumen->nama }}</li>
                        <li>Nik&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                            {{ $rumah->konsumen->nik }}</li>
                        <li>No
                            Hp&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                            {{ $rumah->konsumen->no_hp }}</li>
                        <li>Alamat&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                            {{ $rumah->konsumen->alamat }}</li>
                        <li>Tanggal Input&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                            {{ $rumah->konsumen->created_at }}</li>
                        <li>Diinput Oleh&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: belum...</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h3>Info Rumah</h3>
                    <hr>
                    <ul>
                        {{-- @dd($rumah->perumahan) --}}
                        <li>Perumahan&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            : {{ $rumah->perumahan->nama }}</li>
                        <li>Blok/Unit&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                            {{ $rumah->blok }}</li>
                        <li>Jenis
                            Rumah&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                            {{ $rumah->status_subsidi == 1 ? 'Subsidi' : 'Non Subsidi' }}</li>
                        <li>Progress Pembangunan&nbsp;&nbsp;&nbsp;:
                            <span class="progress" role="progressbar" aria-label="Default striped example"
                                aria-valuenow="{{ $rumah->progress }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar progress-bar-striped" style="width: {{ $rumah->progress }}%;">
                                    {{ $rumah->progress == 100 ? 'completed' : $rumah->progress }}
                                </div>
                            </span>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-DashboardLayout>
