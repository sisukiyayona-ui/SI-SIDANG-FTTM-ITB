<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Sidang\S3\Legacy\UjianKualifikasiController;
use App\Http\Controllers\Sidang\S3\Legacy\SidangProposalController;
use App\Http\Controllers\Sidang\S3\Legacy\SeminarKemajuanIController;
use App\Http\Controllers\Sidang\S3\Legacy\SeminarKemajuanIIController;
use App\Http\Controllers\Sidang\S3\Legacy\SeminarKemajuanIIIController;
use App\Http\Controllers\Sidang\S3\Legacy\SeminarKemajuanIVController;
use App\Http\Controllers\Sidang\S3\Legacy\SidangAkhirController;
use App\Http\Controllers\Sidang\S1\SidangS1Controller;
use App\Http\Controllers\Sidang\S2\SidangS2Controller;
use App\Http\Controllers\Sidang\S3\SidangS3Controller;
use App\Http\Controllers\Sidang\CetakController;
use App\Http\Controllers\Sidang\S3\ApproveAjuanSidangController;
use App\Http\Controllers\Sidang\NotifikasiApproveController;

Route::prefix('sidang')->name('sidang.')->middleware(['auth.dummy'])->group(function () {
    // Existing routes (general access)
    Route::get('ujian-kualifikasi', [UjianKualifikasiController::class, 'index'])->name('ujian-kualifikasi');
    Route::get('sidang-proposal', [SidangProposalController::class, 'index'])->name('sidang-proposal');
    Route::get('seminar-kemajuan-i', [SeminarKemajuanIController::class, 'index'])->name('seminar-kemajuan-i');
    Route::get('seminar-kemajuan-ii', [SeminarKemajuanIIController::class, 'index'])->name('seminar-kemajuan-ii');
    Route::get('seminar-kemajuan-iii', [SeminarKemajuanIIIController::class, 'index'])->name('seminar-kemajuan-iii');
    Route::get('seminar-kemajuan-iv', [SeminarKemajuanIVController::class, 'index'])->name('seminar-kemajuan-iv');
    Route::get('sidang-akhir', [SidangAkhirController::class, 'index'])->name('sidang-akhir');
    
    // Route baru untuk S1, S2, S3 - TU Prodi, Admin, Pembimbing, Penguji, Ketua Sidang, FS (2.3 Menu Sidang)
    Route::middleware(['role:Admin,TU Prodi,Pembimbing,Penguji,Ketua Sidang,FS'])->group(function () {
        Route::get('tahap/{tahapan}', [\App\Http\Controllers\MahasiswaController::class, 'showTahap'])->name('tahap');
        Route::post('penilaian', [\App\Http\Controllers\Sidang\PenilaianController::class, 'store'])->name('penilaian.store');
        Route::post('penilaian-tu-prodi', [\App\Http\Controllers\Sidang\PenilaianController::class, 'storeTuProdi'])->name('penilaian-tu-prodi.store');
        Route::put('penilaian/{id}', [\App\Http\Controllers\Sidang\PenilaianController::class, 'update'])->name('penilaian.update');
        Route::put('status-lulus/{id}', [\App\Http\Controllers\Sidang\PenilaianController::class, 'updateStatusLulus'])->name('penilaian.update-status-lulus');
        Route::post('lock-nilai/{id}', [\App\Http\Controllers\Sidang\PenilaianController::class, 'lockNilai'])->name('penilaian.lock-nilai');
        Route::get('publikasi', [\App\Http\Controllers\Sidang\PenilaianController::class, 'getPublikasi'])->name('publikasi.get');
        Route::post('publikasi', [\App\Http\Controllers\Sidang\PenilaianController::class, 'storePublikasi'])->name('publikasi.store');
        Route::get('luaran-penelitian', [\App\Http\Controllers\Sidang\PenilaianController::class, 'getLuaranPenelitian'])->name('luaran-penelitian.get');
        Route::post('luaran-penelitian', [\App\Http\Controllers\Sidang\PenilaianController::class, 'storeLuaranPenelitian'])->name('luaran-penelitian.store');
        Route::get('publikasi-capaian-doktor', [\App\Http\Controllers\Sidang\PenilaianController::class, 'getPublikasiCapaianDoktor'])->name('publikasi-capaian-doktor.get');
        Route::post('publikasi-capaian-doktor', [\App\Http\Controllers\Sidang\PenilaianController::class, 'storePublikasiCapaianDoktor'])->name('publikasi-capaian-doktor.store');
        Route::post('tim-sidang', [\App\Http\Controllers\MahasiswaController::class, 'storeTimSidang'])->name('tim-sidang.store');
        Route::post('sk', [\App\Http\Controllers\MahasiswaController::class, 'storeSk'])->name('sk.store');
        Route::get('sk/next/{tahapan}', [\App\Http\Controllers\MahasiswaController::class, 'getNextSkNumber'])->name('sk.next');
        Route::put('tim-sidang/{id}', [\App\Http\Controllers\MahasiswaController::class, 'updateTimSidang'])->name('tim-sidang.update');
        Route::delete('tim-sidang/{id}', [\App\Http\Controllers\MahasiswaController::class, 'deleteTimSidang'])->name('tim-sidang.delete');
        Route::delete('jadwal/{id}', [\App\Http\Controllers\MahasiswaController::class, 'deleteJadwal'])->name('jadwal-sidang.delete');
        
        Route::get('s1', [SidangS1Controller::class, 'index'])->name('s1');
        Route::get('s1/tahap/{tahapan}', [SidangS1Controller::class, 'showTahap'])->name('s1.tahap');
        Route::get('s1/{id}', [SidangS1Controller::class, 'show'])->name('s1.show');
        Route::put('s1/{id}', [SidangS1Controller::class, 'update'])->name('s1.update');
        Route::post('s1/judul', [SidangS1Controller::class, 'storeJudul'])->name('s1.store-judul');
        Route::get('s1/{idJudul}/ubah-judul', [SidangS1Controller::class, 'ubahJudul'])->name('s1.ubah-judul');
        Route::post('s1/{idJudul}/ubah-judul', [SidangS1Controller::class, 'storeUbahJudul'])->name('s1.store-ubah-judul');
        
        Route::get('s2', [SidangS2Controller::class, 'index'])->name('s2');
        Route::get('s2/tahap/{tahapan}', [SidangS2Controller::class, 'showTahap'])->name('s2.tahap');
        Route::get('s2/{id}', [SidangS2Controller::class, 'show'])->name('s2.show');
        Route::put('s2/{id}', [SidangS2Controller::class, 'update'])->name('s2.update');
        Route::post('s2/judul', [SidangS2Controller::class, 'storeJudul'])->name('s2.store-judul');
        Route::get('s2/{idJudul}/ubah-judul', [SidangS2Controller::class, 'ubahJudul'])->name('s2.ubah-judul');
        Route::post('s2/{idJudul}/ubah-judul', [SidangS2Controller::class, 'storeUbahJudul'])->name('s2.store-ubah-judul');
        
        Route::get('cetak-form/{idJudul}/{tahapan}', [CetakController::class, 'cetakForm'])->name('cetak-form');
        Route::get('surat-kesediaan/{idJudul}/{tahapan}', [CetakController::class, 'suratKesediaanPenelaah'])->name('surat-kesediaan');
        Route::get('cetak-undangan/{idJudul}/{tahapan}', [CetakController::class, 'cetakUndangan'])->name('cetak-undangan');
        Route::get('cetak-berita-acara/{idJudul}/{tahapan}', [CetakController::class, 'cetakBeritaAcara'])->name('cetak-berita-acara');
        Route::get('cetak-daftar-hadir/{idJudul}/{tahapan}', [CetakController::class, 'cetakDaftarHadir'])->name('cetak-daftar-hadir');
        Route::get('cetak-ped-ketua-sidang/{idJudul}/{tahapan}', [CetakController::class, 'cetakPedomanKetuaSidang'])->name('cetak-ped-ketua-sidang');

        Route::get('s3', [SidangS3Controller::class, 'index'])->name('s3');
        Route::get('s3/tahap/{tahapan}', [SidangS3Controller::class, 'showTahap'])->name('s3.tahap');
        Route::get('s3/{id}', [SidangS3Controller::class, 'show'])->name('s3.show');
        Route::put('s3/{id}', [SidangS3Controller::class, 'update'])->name('s3.update');
        Route::get('s3/{idJudul}/ubah-judul', [SidangS3Controller::class, 'ubahJudul'])->name('s3.ubah-judul');
        Route::post('s3/{idJudul}/ubah-judul', [SidangS3Controller::class, 'storeUbahJudul'])->name('s3.store-ubah-judul');
        Route::post('s3/judul', [SidangS3Controller::class, 'storeJudul'])->name('s3.store-judul');
    });

    // Notifikasi Approve Ajuan Sidang — khusus TU Prodi & FS
    Route::post('notifikasi-approve', [NotifikasiApproveController::class, 'kirim'])->name('notifikasi-approve.kirim');

    // Jadwal Sidang — accessible by all authenticated roles including Mahasiswa
    Route::get('jadwal-sidang', [\App\Http\Controllers\Sidang\JadwalSidangController::class, 'index'])->name('jadwal-sidang');
    Route::post('jadwal-sidang', [\App\Http\Controllers\MahasiswaController::class, 'storeJadwal'])->name('jadwal-sidang.store');

    // Approve Ajuan Sidang — khusus role KPPS
    Route::middleware(['role:KPPS'])->group(function () {
        Route::get('approve-ajuan-sidang/{strata}', [ApproveAjuanSidangController::class, 'index'])->name('approve-ajuan.index');
        Route::post('approve-ajuan-sidang/usulan-perbaikan', [ApproveAjuanSidangController::class, 'simpanUsulanPerbaikan'])->name('approve-ajuan.usulan.simpan');
        Route::get('approve-ajuan-sidang/usulan-perbaikan/{idAjuan}', [ApproveAjuanSidangController::class, 'getUsulanPerbaikan'])->name('approve-ajuan.usulan.get');
        Route::get('approve-ajuan-sidang/{strata}/{id}', [ApproveAjuanSidangController::class, 'show'])->name('approve-ajuan.show');
        Route::post('approve-ajuan-sidang', [ApproveAjuanSidangController::class, 'store'])->name('approve-ajuan.store');
        Route::post('approve-ajuan-sidang/reject', [ApproveAjuanSidangController::class, 'reject'])->name('approve-ajuan.reject');
    });
});
