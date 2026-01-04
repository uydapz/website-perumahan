<div class="sidebar">
    <div class="sidebar-background"></div>
    <div class="sidebar-wrapper scrollbar-inner">
        <div class="sidebar-content">
            <div class="user">
                <div class="avatar-sm float-left mr-2">
                    <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="..." class="avatar-img rounded-circle">
                </div>
                <div class="info">
                    <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                        <span>
                            {{ auth()->user()->username }}
                            <span class="user-level">{{ auth()->user()->jabatan->jabatan }}</span>
                            <span class="caret"></span>
                        </span>
                    </a>
                    <div class="clearfix"></div>

                    <div class="collapse in" id="collapseExample">
                        <ul class="nav">
                            <li>
                                <a href="/dashboard/change-profile">
                                    <span class="link-collapse">My Profile</span>
                                </a>
                            </li>
                            {{-- <li>
                                <a href="#settings">
                                    <span class="link-collapse">Settings</span>
                                </a>
                            </li> --}}
                        </ul>
                    </div>
                </div>
            </div>
            <ul class="nav">
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">MENU</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.home') ? 'active' : '' }}">
                    <a href="/dashboard/home">
                        <i class="fa-solid fa-rocket"></i>
                        <p>Dashboard</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li
                    class="nav-item {{ request()->routeIs('dashboard.hakAkses') || request()->routeIs('dashboard.pegawai') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#masterData">
                        <i class="fa-solid fa-toolbox"></i>
                        <p>Master Data</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="masterData">
                        <ul class="nav nav-collapse">
                            <li class=" {{ request()->routeIs('dashboard.pegawai') ? 'text-primary' : '' }}">
                                <a href="/dashboard/pegawai">
                                    <span class="sub-item">Pegawai</span>
                                </a>
                            </li>
                            <li class=" {{ request()->routeIs('dashboard.hakAkses') ? 'text-primary' : '' }}">
                                <a href="/dashboard/hak-akses">
                                    <span class="sub-item">Hak Akses</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.setDeadline') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#Setting">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <p>Setting</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="Setting">
                        <ul class="nav nav-collapse">
                            <li class=" {{ request()->routeIs('dashboard.setDeadline') ? 'text-primary' : '' }}">
                                <a href="/dashboard/set-deadline">
                                    <span class="sub-item">Setting Deadline</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.workDeadline') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#LogWork">
                        <i class="fa-solid fa-newspaper"></i>
                        <p>Log Pekerjaan</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="LogWork">
                        <ul class="nav nav-collapse">
                            <li class=" {{ request()->routeIs('dashboard.workDeadline') ? 'text-primary' : '' }}">
                                <a href="/dashboard/work-deadline">
                                    <span class="sub-item">Pekerjaan Deadline</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item  {{ request()->routeIs('dashboard.laporanOwner') || request()->routeIs('dashboard.readLaporanOwner') ? 'active' : '' }}">
                    <a href="/dashboard/laporan">
                        <i class="fa-solid fa-newspaper"></i>
                        <p>Laporan All</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-item  {{ request()->routeIs('dashboard.serahTerima') ? 'active' : '' }}">
                    <a href="/dashboard/serah-terima">
                        <i class="fa-solid fa-key"></i>
                        <p>Serah Terima</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">MARKETING</h4>
                </li>
                <li class="nav-item  {{ request()->routeIs('dashboard.dataPerum') ? 'active' : '' }}">
                    <a href="/dashboard/data-perumahan">
                        <i class="fas fa-house"></i>
                        <p>Data Perumahan</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-item   {{ request()->routeIs('dashboard.calonKonsumen') || request()->routeIs('dashboard.folupKonsumen') || request()->routeIs('dashboard.dataKonsumen') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#Konsumen">
                        <i class="fa-solid fa-people-group"></i>
                        <p>Konsumen</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="Konsumen">
                        <ul class="nav nav-collapse">
                            <li class=" {{ request()->routeIs('dashboard.calonKonsumen') ? 'text-primary' : '' }}">
                                <a href="/dashboard/calon-konsumen">
                                    <span class="sub-item">Calon Konsumen</span>
                                </a>
                            </li>
                            <li class=" {{ request()->routeIs('dashboard.folupKonsumen') ? 'text-primary' : '' }}">
                                <a href="/dashboard/folup-konsumen">
                                    <span class="sub-item">Folllow Up Konsumen</span>
                                </a>
                            </li>
                            <li class=" {{ request()->routeIs('dashboard.dataKonsumen') ? 'text-primary' : '' }}">
                                <a href="/dashboard/data-konsumen">
                                    <span class="sub-item">Data Konsumen</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.laporanFolup') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#LapFol">
                        <i class="fa-solid fa-newspaper"></i>
                        <p>Laporan</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="LapFol">
                        <ul class="nav nav-collapse">
                            <li class=" {{ request()->routeIs('dashboard.laporanFolup') ? 'text-primary' : '' }}">
                                <a href="/dashboard/laporan-folup">
                                    <span class="sub-item">Laporan Follow Up</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">KEUANGAN</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.kasHarian') ? 'active' : '' }}">
                    <a href="/dashboard/kas-harian">
                        <i class="fa-solid fa-clipboard"></i>
                        <p>Kas Harian</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-item  {{ request()->routeIs('dashboard.inputJurnalUmum') || request()->routeIs('dashboard.inputJurnalPenyesuaian') || request()->routeIs('dashboard.lapJurnalUmum') || request()->routeIs('dashboard.lapJurnalPenyesuaian') || request()->routeIs('dashboard.lapNeracaSaldo') || request()->routeIs('dashboard.lapNeraca') || request()->routeIs('dashboard.lapLabaRugi') || request()->routeIs('dashboard.lapBukuBesar') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#Accounting">
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <p>Akuntansi</p>
                        <span class="caret"></span>
                    </a>
                <div class="collapse" id="Accounting">
                    <ul class="nav nav-collapse">
                        <li class=" {{ request()->routeIs('dashboard.inputJurnalUmum') ? 'text-primary' : '' }}">
                            <a href="/dashboard/input-jurnal-umum">
                                <span class="sub-item">Input Jurnal Umum</span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('dashboard.inputJurnalPenyesuaian') ? 'text-primary' : '' }}">
                            <a href="/dashboard/input-jurnal-penyesuaian">
                                <span class="sub-item">Input Jurnal Penyesuaian</span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('dashboard.lapJurnalUmum') ? 'text-primary' : '' }}">
                            <a href="/dashboard/lap-jurnal-umum">
                                <span class="sub-item">Lap Jurnal Umum</span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('dashboard.lapJurnalPenyesuaian') ? 'text-primary' : '' }}">
                            <a href="/dashboard/lap-jurnal-penyesuaian">
                                <span class="sub-item">Lap Jurnal Penyesuaian</span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('dashboard.lapNeracaSaldo') ? 'text-primary' : '' }}">
                            <a href="/dashboard/lap-neraca-saldo">
                                <span class="sub-item">Lap Neraca Saldo</span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('dashboard.lapNeraca') ? 'text-primary' : '' }}">
                            <a href="/dashboard/lap-neraca">
                                <span class="sub-item">Lap Neraca</span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('dashboard.lapLabaRugi') ? 'text-primary' : '' }}">
                            <a href="/dashboard/lap-laba-rugi">
                                <span class="sub-item">Lap Laba Rugi</span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('dashboard.lapBukuBesar') ? 'text-primary' : '' }}">
                            <a href="/dashboard/lap-buku-besar">
                                <span class="sub-item">Lap Buku Besar</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <li class="nav-item  {{ request()->routeIs('dashboard.lapPemasukan') || request()->routeIs('dashboard.lapPengeluaran') || request()->routeIs('dashboard.lapKasHarian') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#LapKeuangan">
                        <i class="fa-solid fa-newspaper"></i>
                        <p>Laporan</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="LapKeuangan">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->routeIs('dashboard.lapPemasukan') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-pemasukan">
                                    <span class="sub-item">Laporan Pemasukan</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.lapPengeluaran') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-pengeluaran">
                                    <span class="sub-item">Laporan Pengeluaran</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.lapKasHarian') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-kas-harian">
                                    <span class="sub-item">Laporan Kas Harian</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">LOGISTIK</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.permintaanSpb') ? 'active' : '' }}">
                    <a href="/dashboard/permintaan-spb">
                        <i class="fa-solid fa-clipboard"></i>
                        <p>Permintaan SPB</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.gudang') ? 'active' : '' }}">
                    <a href="/dashboard/gudang">
                        <i class="fa-solid fa-warehouse"></i>
                        <p>Gudang</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.daftarHargaSupplier') ? 'active' : '' }}">
                    <a href="/dashboard/daftar-harga-supplier">
                        <i class="fa-solid fa-people-group"></i>
                        <p>Daftar Harga Supplier</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-item  {{ request()->routeIs('dashboard.lapPenggunaanMaterial') || request()->routeIs('dashboard.lapPengadaanBarang') || request()->routeIs('dashboard.lapPengeluaranBarang') ||  request()->routeIs('dashboard.lapStokGudang') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#LapLogistik">
                        <i class="fa-solid fa-newspaper"></i>
                        <p>Laporan</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="LapLogistik">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->routeIs('dashboard.lapPenggunaanMaterial') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-penggunaan-material">
                                    <span class="sub-item">Lap Penggunaan Material</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.lapPengadaanBarang') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-pengadaan-barang">
                                    <span class="sub-item">Lap Pengadaan Barang</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.lapPengeluaranBarang') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-pengeluaran-barang">
                                    <span class="sub-item">Lap Pengeluaran Barang</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.lapStokGudang') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-stok-gudang">
                                    <span class="sub-item">Lap Stok Gudang</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">DESIGN ENGINEERING</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.stdRabBangunan') || request()->routeIs('dashboard.stdRabFasum') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#standRAB">
                        <i class="fa-solid fa-calculator"></i>
                        <p>Standard RAB</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="standRAB">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->routeIs('dashboard.stdRabBangunan') ? 'text-primary' : '' }}">
                                <a href="/dashboard/std-rab-bangunan">
                                    <span class="sub-item">Standard RAB Bangunan</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.stdRabFasum') ? 'text-primary' : '' }}">
                                <a href="/dashboard/std-rab-fasum">
                                    <span class="sub-item">Standard RAB Fasum</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.designEngineer') ? 'active' : '' }}">
                    <a href="/dashboard/design-engineer">
                        <i class="fa-solid fa-pen-fancy"></i>
                        <p>Design Engineering</p>
                        <span class="badge badge-count">5</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.masterPekerjaanOp') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#opBuilder">
                        <i class="fa-solid fa-warehouse"></i>
                        <p>Opname Tukang</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="opBuilder">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->routeIs('dashboard.masterPekerjaanOp') ? 'text-primary' : '' }}">
                                <a href="/dashboard/master-pekerjaan-op">
                                    <span class="sub-item">Master Pekerjaan Opname</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.masterPekerjaanInterior') || request()->routeIs('dashboard.opInterior') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#opInterior">
                        <i class="fa-solid fa-warehouse"></i>
                        <p>Opname Interior</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="opInterior">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->routeIs('dashboard.masterPekerjaanInterior') ? 'text-primary' : '' }}">
                                <a href="/dashboard/master-pekerjaan-interior">
                                    <span class="sub-item">Master Pekerjaan Interior</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.opInterior') ? 'text-primary' : '' }}">
                                <a href="/dashboard/op-interior">
                                    <span class="sub-item">Opname Interior</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.masterPekerjaanRenovasi') || request()->routeIs('dashboard.opRenovasi') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#masterRenovasi">
                        <i class="fa-solid fa-warehouse"></i>
                        <p>Opname Renovasi</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="masterRenovasi">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->routeIs('dashboard.masterPekerjaanRenovasi') ? 'text-primary' : '' }}">
                                <a href="/dashboard/master-pekerjaan-renovasi">
                                    <span class="sub-item">Master Pekerjaan Renovasi</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.opRenovasi') ? 'text-primary' : '' }}">
                                <a href="/dashboard/op-renovasi">
                                    <span class="sub-item">Opname Renovasi</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('dashboard.lapOpTukang') || request()->routeIs('dashboard.lapOpFasum') || request()->routeIs('dashboard.masterHppRekap') ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#LapEngineer">
                        <i class="fa-solid fa-newspaper"></i>
                        <p>Laporan</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="LapEngineer">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->routeIs('dashboard.lapOpTukang') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-op-tukang">
                                    <span class="sub-item">Lap Opname Tukang</span>
                               </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.lapOpFasum') ? 'text-primary' : '' }}">
                                <a href="/dashboard/lap-op-fasum">
                                    <span class="sub-item">Lap Opname Fasum</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('dashboard.masterHppRekap') ? 'text-primary' : '' }}">    
                                <a href="/dashboard/master-hpp-rekap">
                                    <span class="sub-item">Master HPP Rekap</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        </li>
        </ul>
    </div>
</div>
</div>
