<x-DashboardLayout :title="$title ?? '' " :induk="$induk ?? '' " >
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                Filter Data
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="barang">Barang :</label>
                        <select class="form-control" id="barang">
                            <option selected>Semua Barang</option>
                            <!-- Opsi barang di sini -->
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-DashboardLayout>