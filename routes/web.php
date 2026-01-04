<?php

use App\Http\Controllers\CalonKonsumenController;
use App\Http\Controllers\DaftarHargaSupplierController;
use App\Http\Controllers\DataKonsumenController;
use App\Http\Controllers\DataPerumahanController;
use App\Http\Controllers\DesignEngineeringController;
use App\Http\Controllers\FolUpKonsumenController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\InputJurnalPenyesuaianController;
use App\Http\Controllers\InputJurnalUmumController;
use App\Http\Controllers\KasHarianController;
use App\Http\Controllers\LapBukuBesarController;
use App\Http\Controllers\LapJurnalPenyesuaianController;
use App\Http\Controllers\LapJurnalUmumController;
use App\Http\Controllers\LapKasHarianController;
use App\Http\Controllers\LapLabaRugiController;
use App\Http\Controllers\LapNeracaController;
use App\Http\Controllers\LapNeracaSaldoController;
use App\Http\Controllers\LapOpFasumController;
use App\Http\Controllers\LapOpTukangController;
use App\Http\Controllers\LaporanAllController;
use App\Http\Controllers\LaporanFolupController;
use App\Http\Controllers\LapPemasukanController;
use App\Http\Controllers\LapPengadaanBarangController;
use App\Http\Controllers\LapPengeluaranBarangController;
use App\Http\Controllers\LapPengeluaranController;
use App\Http\Controllers\LapPenggunaanMaterialController;
use App\Http\Controllers\LapStokGudangController;
use App\Http\Controllers\LogDeadlineController;
use App\Http\Controllers\MasterHPPRekapController;
use App\Http\Controllers\MasterPekerjaanInteriorController;
use App\Http\Controllers\MasterPekerjaanRenovasiController;
use App\Http\Controllers\OpInteriorController;
use App\Http\Controllers\MasterPekerjaanOpController;
use App\Http\Controllers\OpRenovasiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PermintaanSpbController;
use App\Http\Controllers\SerahTerimaController;
use App\Http\Controllers\SetDeadlineController;
use App\Http\Controllers\StandardRabBangunanController;
use App\Http\Controllers\StandardRabFasumController;
use App\Http\Controllers\UbahProfileController;
use App\Http\Controllers\WorkDeadlineController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [IndexController::class, 'login'])->middleware('guest')->name('login');
Route::post('/log-session', [IndexController::class, 'log_session']);
Route::post('/logout', [IndexController::class,'logout'])->name('logout');

Route::group(['prefix' => 'dashboard', 'middleware' => 'auth'], function () {
    Route::get('/home', [IndexController::class, 'index'])->name('dashboard.home');
    Route::get('/change-profile', [UbahProfileController::class, 'index'])->name('dashboard.changeProfile');
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('dashboard.pegawai');
    Route::get('/hak-akses', [HakAksesController::class, 'index'])->name('dashboard.hakAkses');
    Route::get('/set-deadline', [SetDeadlineController::class, 'index'])->name('dashboard.setDeadline');
    Route::get('/work-deadline', [WorkDeadlineController::class, 'index'])->name('dashboard.workDeadline'); 
    Route::get('/laporan', [LaporanAllController::class, 'index'])->name('dashboard.laporanOwner');
    Route::get('/serah-terima', [SerahTerimaController::class, 'index'])->name('dashboard.serahTerima');    
    Route::get('/data-perumahan', [DataPerumahanController::class, 'index'])->name('dashboard.dataPerum');
    Route::get('/calon-konsumen', [CalonKonsumenController::class, 'index'])->name('dashboard.calonKonsumen');
    Route::get('/folup-konsumen', [FolUpKonsumenController::class, 'index'])->name('dashboard.folupKonsumen');  
    Route::get('/data-konsumen', [DataKonsumenController::class, 'index'])->name('dashboard.dataKonsumen');
    Route::get('/laporan-folup', [LaporanFolupController::class, 'index'])->name('dashboard.laporanFolup');
    Route::get('/kas-harian', [KasHarianController::class, 'index'])->name('dashboard.kasHarian');
    Route::get('/input-jurnal-umum', [InputJurnalUmumController::class, 'index'])->name('dashboard.inputJurnalUmum');
    Route::get('/input-jurnal-penyesuaian', [InputJurnalPenyesuaianController::class, 'index'])->name('dashboard.inputJurnalPenyesuaian');
    Route::get('/lap-jurnal-umum', [LapJurnalUmumController::class, 'index'])->name('dashboard.lapJurnalUmum');
    Route::get('/lap-jurnal-penyesuaian', [LapJurnalPenyesuaianController::class, 'index'])->name('dashboard.lapJurnalPenyesuaian');
    Route::get('/lap-neraca-saldo', [LapNeracaSaldoController::class, 'index'])->name('dashboard.lapNeracaSaldo');
    Route::get('/lap-neraca', [LapNeracaController::class, 'index'])->name('dashboard.lapNeraca');
    Route::get('/lap-laba-rugi', [LapLabaRugiController::class, 'index'])->name('dashboard.lapLabaRugi');
    Route::get('/lap-buku-besar', [LapBukuBesarController::class, 'index'])->name('dashboard.lapBukuBesar');
    Route::get('/lap-pemasukan', [LapPemasukanController::class, 'index'])->name('dashboard.lapPemasukan');
    Route::get('/lap-pengeluaran', [LapPengeluaranController::class, 'index'])->name('dashboard.lapPengeluaran');
    Route::get('/lap-kas-harian', [LapKasHarianController::class, 'index'])->name('dashboard.lapKasHarian');
    Route::get('/permintaan-spb', [PermintaanSpbController::class, 'index'])->name('dashboard.permintaanSpb');
    Route::get('/gudang', [GudangController::class, 'index'])->name('dashboard.gudang');
    Route::get('/daftar-harga-supplier', [DaftarHargaSupplierController::class, 'index'])->name('dashboard.daftarHargaSupplier');
    Route::get('/lap-penggunaan-material', [LapPenggunaanMaterialController::class, 'index'])->name('dashboard.lapPenggunaanMaterial');
    Route::get('/lap-pengadaan-barang', [LapPengadaanBarangController::class, 'index'])->name('dashboard.lapPengadaanBarang');
    Route::get('/lap-pengeluaran-barang', [LapPengeluaranBarangController::class, 'index'])->name('dashboard.lapPengeluaranBarang');
    Route::get('/lap-stok-gudang', [LapStokGudangController::class, 'index'])->name('dashboard.lapStokGudang');
    Route::get('/std-rab-bangunan', [StandardRabBangunanController::class, 'index'])->name('dashboard.stdRabBangunan');
    Route::get('/std-rab-fasum', [StandardRabFasumController::class, 'index'])->name('dashboard.stdRabFasum');
    Route::get('/design-engineer', [DesignEngineeringController::class, 'index'])->name('dashboard.designEngineer');
    Route::get('/master-pekerjaan-op', [MasterPekerjaanOpController::class, 'index'])->name('dashboard.masterPekerjaanOp');  
    Route::get('/master-pekerjaan-interior', [MasterPekerjaanInteriorController::class, 'index'])->name('dashboard.masterPekerjaanInterior');
    Route::get('/op-interior', [OpInteriorController::class, 'index'])->name('dashboard.opInterior');
    Route::get('/master-pekerjaan-renovasi', [MasterPekerjaanRenovasiController::class, 'index'])->name('dashboard.masterPekerjaanRenovasi');
    Route::get('/op-renovasi', [OpRenovasiController::class, 'index'])->name('dashboard.opRenovasi');
    Route::get('/lap-op-tukang', [LapOpTukangController::class, 'index'])->name('dashboard.lapOpTukang');
    Route::get('/lap-op-fasum', [LapOpFasumController::class, 'index'])->name('dashboard.lapOpFasum');
    Route::get('/master-hpp-rekap', [MasterHPPRekapController::class, 'index'])->name('dashboard.masterHppRekap');
});

Route::group(['prefix' => 'read', 'middleware' => 'auth'], function () {
    Route::get('/laporan-owner/{id}', [LaporanAllController::class, 'read'])->name('dashboard.readLaporanOwner');
    Route::get('/lap-pemasukan/{id}', [LapPemasukanController::class, 'read'])->name('dashboard.readLaporanPemasukan');
    Route::get('/lap-pengeluaran/{id}', [LapPengeluaranController::class, 'read'])->name('dashboard.readLaporanPengeluaran');
});

Route::group(['prefix' => 'get', 'middleware' => 'auth'], function () {
    Route::get('/akses/{jabatanId}', [HakAksesController::class, 'getAkses']);
});


Route::group(['prefix' => 'update', 'middleware' => 'auth'], function () {
    Route::patch('/profile/{id}',[UbahProfileController::class, 'update']);
    Route::patch('/hak-akses/{id}', [HakAksesController::class, 'update']);
});