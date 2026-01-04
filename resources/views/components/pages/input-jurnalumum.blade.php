<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <h4>Tambah Jurnal Umum</h4>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <ul class="list-unstyled">
                        <li>
                            <div class="form-group">
                                <label for="perumahan">Perumahan :</label>
                                <select class="form-control" id="perumahan">
                                    <option selected>Semua Perumahan</option>
                                    <!-- Opsi perumahan di sini -->
                                </select>
                            </div>
                        </li>
                        <li>
                            <div class="form-check">
                                <label>Jenis</label><br />
                                <label class="form-radio-label">
                                    <input class="form-radio-input" type="radio" name="jenis" value="" checked="">
                                    <span class="form-radio-sign">Rill</span>
                                </label>
                                <label class="form-radio-label ml-3">
                                    <input class="form-radio-input" type="radio" name="jenis" value="">
                                    <span class="form-radio-sign">Ajb</span>
                                </label>
                            </div>
                        </li>
                        <li>
                            <div class="form-group">
                                <label for="kwitansi">Kwitansi :</label>
                                <select class="form-control" id="kwitansi">
                                    <option selected>Pilih Kwitansi</option>
                                    <!-- Opsi kwitansi di sini -->
                                </select>
                            </div>
                        </li>
                        <li>
                            <div class="form-group">
                                <label for="tanggal">Tanggal :</label>
                                <input type="date" class="form-control" id="tanggal">
                            </div>
                        </li>
                        <li>
                            <div class="form-group">
                                <label for="keterangan">Keterangan :</label>
                                <textarea class="form-control" id="keterangan" rows="3"></textarea>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <hr>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="kodePerkiraan">Kode Perkiraan :</label>
                        <input type="text" class="form-control" id="kodePerkiraan">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="debit">Debit</label>
                        <input type="text" class="form-control input-square" id="debit" placeholder="Debit">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="kredit">Kredit</label>
                        <input type="text" class="form-control input-square" id="kredit" placeholder="Kredit">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="tambah">&nbsp;</label>
                        <button class="btn btn-success btn-block">Tambah</button>
                    </div>
                </div>
            </div>
        </div>
       <div class="container">
            <div class="row">
                <div class="col-md-12"> <!-- Menggunakan col-md-12 di sini -->
                    <table bordercolor="#000" border="1" cellpadding="10px" cellspacing="0" style="margin: 12px auto; width: 100%;">
                        <tr class="bg-primary">
                            <th>Kode Perkiraan</th>
                            <th>Nama Perkiraan</th>
                            <th>Debit</th>
                            <th>Kredit</th>
                            <th>Aksi</th>
                        </tr>
                        <tr>
                            <td colspan="2">SUBTOTAL</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="2">BALANCE</td>
                            <td colspan="2"></td>
                            <td></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="text-center m-2">
            <button class="btn btn-primary">
                Simpan
            </button>
        </div>
    </div>
</x-DashboardLayout>
