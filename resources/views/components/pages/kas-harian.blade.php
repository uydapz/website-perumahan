<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <div class="card">
        <div class="card-header">
            <button class="btn btn-primary">Harian</button>
            <button class="btn">Mingguan</button>
            <button class="btn">Bulanan</button>
        </div>
        <div class="card-body d-flex justify-content-between">
            <p>Total Pemasukan</p>
            <p>Total Pengeluaran</p>
            <p>Saldo</p>
        </div>
    </div>
</x-DashboardLayout>
