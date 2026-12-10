<script>
window.TahapConfig = {
    idJudul: @json($idJudul),
    tahapan: @json($tahapan),
    strataView: @json($strataView),
    csrfToken: @json(csrf_token()),
    userId: @json(session('auth_user.id')),
    isNilaiTerkunci: {{ ($isNilaiTerkunci ?? false) ? 'true' : 'false' }},
    isNilaiTerkunciUi: {{ ($isNilaiTerkunciUi ?? false) ? 'true' : 'false' }},
    isDataTerkunci: {{ ($isDataTerkunci ?? false) ? 'true' : 'false' }},
    isTUPandi: {{ in_array(session('auth_user.role'), ['TU Prodi', 'Admin']) ? 'true' : 'false' }},
    isLockGateActive: {{ ($isGateLockNilai ?? false) ? 'true' : 'false' }},
    kelengkapanNilai: @json($kelengkapanNilai),
    pesanKelengkapan: @json($pesanKelengkapanNilai ?? ''),
    isKppsGateBlocking: {{ ($isKppsGateBlocking ?? false) ? 'true' : 'false' }},
    pesanKppsGate: @json($pesanKppsGate ?? ''),
    isFsViewOnlyS2: {{ ($isFsViewOnlyS2 ?? false) ? 'true' : 'false' }},
    isS1: @json($strataView === 'S1'),
    isS2: @json($strataView === 'S2'),
    isS2ScoreReadOnly: @json($isS2ScoreReadOnly ?? false),
    kodeProdi: @json($kodeProdi ?? null),
    isProdi123: {{ ($isProdi123 ?? false) ? 'true' : 'false' }},
    isProdi121: {{ ($isProdi121 ?? false) ? 'true' : 'false' }},
    isProdi226: {{ ($isProdi226 ?? false) ? 'true' : 'false' }},
    isProdi124: {{ ($isProdi124 ?? false) ? 'true' : 'false' }},
    isProdi125: {{ ($isProdi125 ?? false) ? 'true' : 'false' }},
    isProdi125S1: {{ ($isProdi125S1 ?? false) ? 'true' : 'false' }},
    isS1Ta: {{ ($strataView === 'S1' && in_array(strtoupper(trim($tahapan)), ['TA I', 'TA II'], true)) ? 'true' : 'false' }},
    isUjianKonfirmasi: {{ strtolower(trim((string) ($tahapan ?? ''))) === 'ujian konfirmasi' ? 'true' : 'false' }},
    isSidangDoktorPer43: {{ strtolower(trim((string) ($tahapan ?? ''))) === 'sidang doktor' ? 'true' : 'false' }},
    ajuanStatusPenelaahan: @json((string) ($ajuan->STATUS_PENELAAHAN ?? $ajuan->status_penelaahan ?? '')),
    konfirmasiDefaultStatusLulus: @json($konfirmasiDefaultStatusLulus ?? ''),
    ajuanStatusLulus: @json(strtolower(trim((string) ($ajuan->STATUS_LULUS ?? $ajuan->status_lulus ?? '')))),
    isKetuaSidangLogin: {{ ($isKetuaSidangTim ?? false) ? 'true' : 'false' }},
    canAksi: {{ (in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! ($isFsViewOnlyS2 ?? false)) ? 'true' : 'false' }},
    isTuProdi: {{ session('auth_user.role') === 'TU Prodi' ? 'true' : 'false' }},
    maxMb: {{ $strataView === 'S2' ? 10 : 2 }},
    allAjuanJson: @json($allAjuanJson),
    routes: {
        saveAllPersyaratan: @json(route('mahasiswa.save-all-persyaratan')),
        updateKelengkapan: @json(route('mahasiswa.update-kelengkapan')),
        suratKesediaan: @json(route('sidang.surat-kesediaan', ['idJudul' => ':idJudul', 'tahapan' => ':tahapan'])),
        cetakUndangan: @json(route('sidang.cetak-undangan', ['idJudul' => ':idJudul', 'tahapan' => ':tahapan'])),
        cetakPedKetuaSidang: @json(route('sidang.cetak-ped-ketua-sidang', ['idJudul' => ':idJudul', 'tahapan' => ':tahapan'])),
        cetakDaftarHadir: @json(route('sidang.cetak-daftar-hadir', ['idJudul' => ':idJudul', 'tahapan' => ':tahapan'])),
        cetakForm: @json(route('sidang.cetak-form', ['idJudul' => ':idJudul', 'tahapan' => ':tahapan'])),
        cetakBeritaAcara: @json(route('sidang.cetak-berita-acara', ['idJudul' => ':idJudul', 'tahapan' => ':tahapan'])),
        notifikasiApproveKirim: @json(route('sidang.notifikasi-approve.kirim'))
    }
};
if (typeof window.__initTahapModal === 'function') {
    window.__initTahapModal();
}
</script>
@if(!request()->ajax())
<script src="{{ asset('js/sidang-tahap.js') }}?v={{ @filemtime(public_path('js/sidang-tahap.js')) }}"></script>
@endif