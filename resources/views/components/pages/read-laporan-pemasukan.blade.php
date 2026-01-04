<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title"><i class="fa fa-toolbox"></i> Detail Pemasukan</h4>
            <button onclick="window.location.href='/dashboard/lap-pemasukan'" type="button" class="btn btn-danger" style="border-radius:5px;">
                <i class="fa-solid fa-chevron-left"></i> Kembali
            </button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="nomor">Nomor</label>
                        <input type="text" class="form-control" name="nomor" placeholder="001/id/id/id/2023">
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal">
                    </div>

                    <div class="form-group">
                        <label for="kel_pemasukan">Kelompok Pemasukan</label>
                        <select class="form-control" id="kel_pemasukan">
                            <option selected>Pilih Kelompok Pemasukan</option>
                            <!-- Opsi Pilih di sini -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="konsumen">Asal Terima Dari</label>
                        <div class="row">
                            <div class="col-md-4">
                                <select class="form-control" id="konsumen">
                                    <option selected>Konsumen</option>
                                    <!-- Opsi Konsumen di sini -->
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label for="perumahan">Client :</label>
                                <select class="form-control" id="nama_client">
                                    <option selected>Semua Client</option>
                                    <!-- Opsi Client di sini -->
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="perumahan">Perumahan :</label>
                        <select class="form-control" id="perumahan">
                            <option selected>Semua Perumahan</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="unit_rumah">Unit Rumah :</label>
                        <select class="form-control" id="unit_rumah">
                            <option selected>C20</option>
                            <!-- Opsi perumahan di sini -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" rows="5">

                        </textarea>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_pemasukan">Jumlah Pemasukan</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">Rp</span>
                            <input type="number" class="form-control" placeholder="10.000.000" aria-label="Username" aria-describedby="basic-addon1">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="jenis_bayar">Jenis Bayar</label>
                        <div class="form-check">
                            <label class="form-radio-label">
                                <input class="form-radio-input" type="radio" name="jenis" value="" checked="">
                                <span class="form-radio-sign">Tunai</span>
                            </label>
                            <label class="form-radio-label ml-3">
                                <input class="form-radio-input" type="radio" name="jenis" value="">
                                <span class="form-radio-sign">Bank Transfer</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-DashboardLayout>
