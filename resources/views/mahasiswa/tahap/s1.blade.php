{{-- Mahasiswa Tahap S1 --}}
@if(!request()->ajax() && !request()->has('id_judul'))
@extends('layouts.master')
@section('title', 'Detail Tahap - SI SIDANG FTTM ITB')
@section('breadcrumb')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{ route('mahasiswa.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">{{ $tahapan }}</li>
    </ol>
@endsection
@section('content')
@endif

<div class="card-body tahap-container">
    <style>
        .tahap-container {
            color: #1e293b;
        }
        .tahap-container .text-muted {
            color: #64748b;
        }
        .tahap-container .warning-file-upload {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 13px;
            line-height: 1.5;
            color: #991b1b;
        }
        html:not(.dark-mode) .tahap-container .warning-file-upload,
        html.dark-mode .tahap-container .warning-file-upload {
            color: #991b1b;
        }
        .tahap-container .warning-file-upload .warning-file-upload-icon {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background-color: #dc2626;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        html:not(.dark-mode) .tahap-container .warning-file-upload .warning-file-upload-icon,
        html.dark-mode .tahap-container .warning-file-upload .warning-file-upload-icon {
            color: #ffffff;
        }
        html.dark-mode .tahap-container .warning-file-upload {
            background-color: #450a0a;
            border-color: #7f1d1d;
            border-left-color: #ef4444;
            color: #fecaca;
        }

        #penilaianView .select2-container {
            width: 100% !important;
        }
        #penilaianView .select2-container--bootstrap .select2-selection--single {
            height: 38px !important;
            padding: 0 0.75rem !important;
            font-size: 14px !important;
            display: flex;
            align-items: center;
        }
        #penilaianView .select2-container--bootstrap .select2-selection--single .select2-selection__rendered {
            flex: 1;
            line-height: 36px !important;
        }
        #penilaianView .select2-container--bootstrap .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        /* Light mode overrides */
        html:not(.dark-mode) .tahap-container table thead th,
        html:not(.dark-mode) .tahap-container table thead th span {
            color: #1e293b !important;
        }
        html:not(.dark-mode) .tahap-container table thead {
            background-color: #f8fafc !important;
        }
        html:not(.dark-mode) .tahap-container .text-danger,
        html:not(.dark-mode) .tahap-container .text-primary {
            color: #1e293b !important;
            text-decoration-color: transparent !important;
        }
        html:not(.dark-mode) .tahap-container table tbody td span {
            color: #1e293b !important;
            text-decoration-color: transparent !important;
        }

        /* Tabs styling */
        html:not(.dark-mode) .tahap-container .nav-link.active,
        html:not(.dark-mode) .tahap-container .nav-item.active .nav-link {
            color: #0066cc !important;
            text-decoration: underline !important;
        }
        html.dark-mode .tahap-container .nav-link.active,
        html.dark-mode .tahap-container .nav-item.active .nav-link {
            color: #4da6ff !important;
            text-decoration: underline !important;
        }

        /* Dark mode overrides */
        html.dark-mode .tahap-container,
        html.dark-mode .tahap-container .text-muted,
        html.dark-mode .tahap-container .text-primary,
        html.dark-mode .tahap-container .text-danger,
        html.dark-mode .tahap-container table th,
        html.dark-mode .tahap-container table td {
            color: #ffffff !important;
        }
        html.dark-mode .tahap-container table tbody tr {
            background-color: #1e293b !important;
        }
        html.dark-mode .tahap-container table tbody tr:nth-of-type(even) {
            background-color: #334155 !important;
        }
        html.dark-mode .tahap-container table thead,
        html.dark-mode .tahap-container table thead th {
            background-color: #0f172a !important;
            color: #ffffff !important;
        }
    </style>
    {{-- Item 19: Modal Konfirmasi Ajukan --}}
    <div class="modal fade" id="modalAjukan" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; border: none;">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a5f, #1a1f6e); color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title"><i class="fas fa-paper-plane mr-2"></i>Konfirmasi Pengajuan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center py-4">
                    <input type="hidden" id="ajukanIdJudul" value="">
                    <input type="hidden" id="ajukanTahapan" value="">
                    <div class="mb-3">
                        <i class="fas fa-clipboard-check" style="font-size: 3rem; color: #2563eb; opacity: 0.7;"></i>
                    </div>
                    <p id="ajukanJudulText" style="font-size: 1rem; color: #333; margin-bottom: 8px;"></p>
                    <p class="text-muted" style="font-size: 0.85rem;">Data akan dikirim ke TU Prodi untuk diproses.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0" style="gap: 10px;">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="button" class="btn btn-primary px-4" onclick="confirmAjukanProdi()" style="border-radius: 8px; background: #2563eb; border-color: #2563eb;"><i class="fas fa-paper-plane mr-1"></i> Ya, Ajukan</button>
                </div>
            </div>
        </div>
    </div>

    @php
        $judulHeader = $judul ?? ($idJudul ? \App\Models\TJudul::with('user')->find($idJudul) : null);
        $userHeader = $judulHeader?->user;
        // Jika belum ada rekapan TAjuanSidang untuk judul+tahapan ini (mis. mahasiswa
        // belum mengajukan Ujian Proposal), gunakan objek kosong dengan semua properti
        // yang di-akses view di-set null, sehingga akses properti $ajuan tidak fatal
        // dan form tetap tampil dengan data kosong.
        $ajuan = $ajuan ?? (object) [
            'nama_mhs' => null, 'Nim' => null, 'Judul' => null,
            'status_lulus' => null, 'tgl_sidang' => null, 'waktu_sidang' => null,
            'ruang_sidang' => null, 'STRATA' => null, 'STATUS_LULUS' => null,
            'NILAI_TERKUNCI' => null, 'status_ajukan_mhs' => null,
            'STATUS_AJUKAN_MHS' => null, 'STATUS_AJUKAN_PRODI' => null,
            'STATUS_AJUKAN_KPPS' => null, 'KODE_PRODI' => null, 'ID_PRODI' => null,
            'id' => null,
        ];
        $nama = $ajuan->nama_mhs ?? $userHeader?->NAMA_LENGKAP ?? session('auth_user.nama_lengkap');
        $nim = $ajuan->Nim ?? $userHeader?->NIP_NIM ?? session('auth_user.nip_nim');
        $judulText = $ajuan->Judul ?? $judulHeader?->Judul ?? '';
    @endphp

    {{-- Info Utama --}}
    <div class="mb-4" style="line-height: 1.2;">
        <div class="d-flex">
            <div style="width: 60px;" class="font-weight-bold font-sm">Nama</div>
            <div class="mr-1">:</div>
            <div><span>{{ $nama }}</span></div>
        </div>
        <div class="d-flex mt-1">
            <div style="width: 60px;" class="font-weight-bold font-sm">NIM</div>
            <div class="mr-1">:</div>
            <div><span>{{ $nim }}</span></div>
        </div>
        <div class="d-flex mt-1">
            <div style="width: 60px;" class="font-weight-bold font-sm">Judul</div>
            <div class="mr-1">:</div>
            <div class="flex-grow-1"><span>{{ $judulText }}</span></div>
        </div>
    </div>

    {{-- Container bergaris lengkung --}}
    <div style="padding: 30px;">
            <!-- Nav Tabs -->
            <ul class="nav text-center w-100 d-flex justify-content-center border-bottom-0 mb-4" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold p-0 text-primary" id="persyaratan-tab" data-toggle="tab" href="#persyaratan" role="tab" style="text-decoration: underline;">Persyaratan</a>
                </li>
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="tim-tab" data-toggle="tab" href="#tim" role="tab" style="text-decoration: underline;">Tim Pembimbing dan Penguji</a>
                </li>
                @if($showKppsTab ?? false)
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="kpps-tab" data-toggle="tab" href="#kpps-voting" role="tab" style="text-decoration: underline;">Hasil Voting Tim KPPS</a>
                </li>
                @endif
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="jadwal-tab" data-toggle="tab" href="#jadwal" role="tab" style="text-decoration: underline;">Jadwal dan Penilaian</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent" style="min-height: 250px;">
                {{-- TAB: PERSYARATAN --}}
                <div class="tab-pane fade show active" id="persyaratan" role="tabpanel">
                    <div class="text-muted font-weight-bold mb-2 ml-1">
                        {{ strtolower(trim($tahapan)) === 'tahap i' ? 'Mengambil Mata Kuliah Ujian Kualifikasi' : 'Persyaratan Sidang ' . getTahapLabel($tahapan) }}
                    </div>
                    <div class="warning-file-upload mb-3">
                        <span class="warning-file-upload-icon"><i class="fas fa-exclamation-triangle"></i></span>
                        <span class="warning-file-upload-text">File laporan penelitian disertasi tidak diupload di sistem, tipe file upload pdf max <strong>{{ strtoupper((string) session('auth_user.strata', 'S3')) === 'S2' ? '10MB' : '2MB' }}</strong></span>
                    </div>

                    <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm text-center mb-0">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th style="width: {{ $tahapan === 'tahap II' ? '70%' : '50%' }};">Persyaratan</th>
                                @if($tahapan !== 'tahap II')
                                <th style="width: 20%;">Cek Kelengkapan</th>
                                @endif
                                <th style="width: 20%;">Upload Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($persyaratan && $persyaratan->count() > 0)
                                @foreach($persyaratan as $idx => $item)
                                    @php $syaratId = $item->id_syarat_sidang ?? $item->id; @endphp
                                    <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};">
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="text-left"><span>{{ $item->Persyaratan ?? $item->nama_persyaratan }}</span></td>
                                        @if($tahapan !== 'tahap II')
                                        <td>
                                            <input type="checkbox" {{ (isset($item->status_lengkap) && $item->status_lengkap === 'y') || (isset($item->STATUS_LENGKAP) && $item->STATUS_LENGKAP === 'y') ? 'checked' : '' }} data-syarat-id="{{ $syaratId }}" disabled>
                                        </td>
                                        @endif
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center">
                                                @if(isset($item->link_file) && $item->link_file)
                                                    <a href="{{ $item->link_file }}" target="_blank" class="mr-2 text-primary" style="font-size: 13px;" id="link-{{ $syaratId }}">Lihat file</a>
                                                    <span id="check-{{ $syaratId }}" class="mr-2 text-success"><i class="fas fa-check-circle"></i></span>
                                                @else
                                                    <a href="#" target="_blank" class="mr-2 d-none text-primary" style="font-size: 13px;" id="link-{{ $syaratId }}">Lihat file</a>
                                                    <span id="check-{{ $syaratId }}" class="mr-2 text-success d-none"><i class="fas fa-check-circle"></i></span>
                                                @endif
                                                <div class="upload-container" style="position: relative; width: 34px;">
                                                    <input type="file" class="d-none" id="file-{{ $syaratId }}" accept=".pdf" onchange="uploadFile(this, {{ $syaratId }}, '{{ $tahapan }}')">
                                                    <button type="button" id="btn-{{ $syaratId }}" class="btn btn-light bg-white border py-0 px-2 text-dark upload-btn" data-id="{{ $syaratId }}"><i class="fas fa-upload" style="font-size: 14px;"></i></button>
                                                    <div id="progress-{{ $syaratId }}" class="progress mt-1 d-none" style="height: 4px; position: absolute; bottom: -8px; left: 0; right: 0;">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr style="background-color: #dbe5f1;">
                                    <td colspan="{{ $tahapan !== 'tahap II' ? 4 : 3 }}" class="text-center text-muted">Belum ada data persyaratan untuk tahap ini</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    </div>
                    <div class="text-right mt-3">
                        <button type="button" class="btn btn-primary px-4" onclick="simpanPersyaratan()"><i class="fas fa-save mr-1"></i> Simpan</button>
                    </div>
                </div>

                {{-- TAB: TIM PEMBIMBING DAN PENGUJI --}}
                <div class="tab-pane fade" id="tim" role="tabpanel">
                    <div class="row">
                        {{-- KANAN: TABEL TIM (form kiri disembunyikan untuk mahasiswa) --}}
                        <div class="col-md-12">
                            <div class="text-muted font-weight-bold mb-2">
                                Tim <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Pembimbing</span> dan <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Penguji</span>
                            </div>
                            <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center mb-0" style="min-width: 700px;">
                                <thead style="background-color: #6998d3; color: white;">
                                    <tr>
                                        <th style="width: 40px; color: #ffffff;">No</th>
                                        <th style="min-width: 190px; white-space: nowrap; color: #ffffff;">NIP</th>
                                        <th style="min-width: 280px; white-space: nowrap; color: #ffffff;">Nama</th>
                                        <th style="color: #ffffff;">Keterangan</th>
                                        <th style="color: #ffffff;">No SK</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($timSidang) && $timSidang->count() > 0)
                                        @foreach($timSidang as $idx => $tim)
                                        <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};">
                                            <td>{{ $idx + 1 }}</td>
                                            <td style="white-space: nowrap;">{{ $tim->NIP }}</td>
                                            <td class="text-left" style="white-space: nowrap;">{{ $tim->NAMA }}</td>
                                            <td>{{ $tim->STATUS_TIM_SIDANG }}</td>
                                            <td>{{ $tim->sk->NO_SK ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    @else
                                    <tr style="background-color: #dbe5f1;">
                                        <td colspan="5" class="text-center text-muted">Belum ada tim penguji</td>
                                    </tr>
                                    @endif
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB: HASIL VOTING TIM KPPS (khusus S3) --}}
                @if($showKppsTab ?? false)
                <div class="tab-pane fade" id="kpps-voting" role="tabpanel">
                    <div class="text-muted font-weight-bold mb-3" style="font-size: 14px;">
                        Hasil Voting Tim <span class="text-danger" style="text-decoration: underline;">KPPS</span>
                    </div>
                    @php
                        $appAjuanMhs = \App\Models\TAjuanSidang::where('id_judul', $idJudul)
                            ->where('tahapan_sidang', $tahapan)
                            ->latest('id')
                            ->first();
                        $appAjuanMhs = $appAjuanMhs ?? (object) [
                            'status_lulus' => null, 'KODE_PRODI' => null, 'kode_prodi' => null,
                            'ID_PRODI' => null, 'id_prodi' => null, 'id' => null,
                        ];
                        $votingStatusLulusMhs = $appAjuanMhs->status_lulus ?? ($ajuan->status_lulus ?? '');
                        $isVotingLulusMhs = stripos((string) $votingStatusLulusMhs, 'Lulus') !== false
                            || stripos((string) $votingStatusLulusMhs, 'Layak') !== false;
                        $kodeProdiVotingMhs = null;
                        if (!empty($idJudul)) {
                            $judulVoting = \App\Models\TJudul::find($idJudul);
                            $kodeProdiVotingMhs = $judulVoting?->user?->KODE_PRODI;
                        }
                        $ajuanKodeProdiMhs = $kodeProdiVotingMhs
                            ?? $appAjuanMhs->KODE_PRODI ?? $appAjuanMhs->kode_prodi
                            ?? ($ajuan->KODE_PRODI ?? $ajuan->kode_prodi ?? null);
                        $ajuanIdProdiMhs = $appAjuanMhs->ID_PRODI ?? $appAjuanMhs->id_prodi
                            ?? ($ajuan->ID_PRODI ?? $ajuan->id_prodi ?? null);
                        if (empty($ajuanKodeProdiMhs) && !empty($ajuanIdProdiMhs)) {
                            $ajuanKodeProdiMhs = \Illuminate\Support\Facades\DB::table('t_prodi')
                                ->where('ID', $ajuanIdProdiMhs)
                                ->value('KODE_PRODI');
                        }
                        if ($isVotingLulusMhs) {
                            $kppsListMhs = \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang as app')
                                ->leftJoin('t_user as u', 'app.ID_USER', '=', 'u.ID')
                                ->leftJoin('t_kpps as k', function ($join) use ($ajuanKodeProdiMhs) {
                                    $join->on('k.ID_USER', '=', 'app.ID_USER');
                                    if (!empty($ajuanKodeProdiMhs)) {
                                        $join->where('k.KODE_PRODI', '=', $ajuanKodeProdiMhs);
                                    }
                                })
                                ->select(
                                    \Illuminate\Support\Facades\DB::raw('COALESCE(MAX(k.NIP), MAX(u.NIP_NIM)) as NIP'),
                                    \Illuminate\Support\Facades\DB::raw('COALESCE(MAX(k.NAMA), MAX(u.NAMA_LENGKAP)) as NAMA'),
                                    \Illuminate\Support\Facades\DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(k.STATUS_TIM ORDER BY CASE WHEN k.STATUS_TIM = 'Ketua' THEN 1 WHEN k.STATUS_TIM = 'Sekretaris' THEN 2 ELSE 3 END SEPARATOR ','), ',', 1) as STATUS_TIM"),
                                    \Illuminate\Support\Facades\DB::raw('MAX(app.STATUS_APPROVE) as STATUS_APPROVE'),
                                    \Illuminate\Support\Facades\DB::raw('MAX(app.USULAN_PERBAIKAN) as USULAN_PERBAIKAN'),
                                    \Illuminate\Support\Facades\DB::raw('MAX(app.ALASAN_REJECT) as ALASAN_REJECT'),
                                    \Illuminate\Support\Facades\DB::raw("'Sudah Diajukan' as STATUS_AJUAN")
                                )
                                ->where('app.ID_AJUAN_SIDANG', $appAjuanMhs ? $appAjuanMhs->id : 0)
                                ->groupBy('app.ID_USER')
                                ->get();
                        } else {
                            $kppsQueryMhs = \Illuminate\Support\Facades\DB::table('t_kpps as k')
                                ->leftJoin('t_app_ajuan_sidang as app', function($join) use ($appAjuanMhs) {
                                    $join->on('k.ID_USER', '=', 'app.ID_USER')
                                         ->where('app.ID_AJUAN_SIDANG', '=', $appAjuanMhs ? $appAjuanMhs->id : 0);
                                })
                                ->leftJoin('t_user as u', 'k.ID_USER', '=', 'u.ID')
                                ->where('k.STATUS_AKTIF', 'AKTIF');
                            if (!empty($ajuanKodeProdiMhs)) {
                                $kppsQueryMhs->where('k.KODE_PRODI', $ajuanKodeProdiMhs);
                            } else {
                                $kppsQueryMhs->whereRaw('1 = 0');
                            }
                            $kppsListMhs = $kppsQueryMhs
                                ->select(
                                    \Illuminate\Support\Facades\DB::raw('MAX(k.NIP) as NIP'),
                                    \Illuminate\Support\Facades\DB::raw('MAX(k.NAMA) as NAMA'),
                                    \Illuminate\Support\Facades\DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT k.STATUS_TIM ORDER BY CASE WHEN k.STATUS_TIM = 'Ketua' THEN 1 WHEN k.STATUS_TIM = 'Sekretaris' THEN 2 ELSE 3 END SEPARATOR ','), ',', 1) as STATUS_TIM"),
                                    \Illuminate\Support\Facades\DB::raw('MAX(app.STATUS_APPROVE) as STATUS_APPROVE'),
                                    \Illuminate\Support\Facades\DB::raw('MAX(app.USULAN_PERBAIKAN) as USULAN_PERBAIKAN'),
                                    \Illuminate\Support\Facades\DB::raw('MAX(app.ALASAN_REJECT) as ALASAN_REJECT'),
                                    \Illuminate\Support\Facades\DB::raw('CASE WHEN MAX(app.ID) IS NOT NULL THEN "Sudah Diajukan" ELSE "Belum Diajukan" END as STATUS_AJUAN')
                                )
                                ->groupBy('k.ID_USER')
                                ->get();
                        }
                        $statusTimPriorityMhs = ['Ketua' => 1, 'Sekretaris' => 2];
                        $kppsListMhs = $kppsListMhs->sortBy(function ($item) use ($statusTimPriorityMhs) {
                            $priority = $statusTimPriorityMhs[trim($item->STATUS_TIM ?? '')] ?? 3;
                            return str_pad($priority, 2, '0', STR_PAD_LEFT) . '|' . strtolower($item->NAMA ?? '');
                        })->values();
                    @endphp

                    {{-- Modal Usulan Perbaikan --}}
                    <div class="modal fade" id="mhsUsulanPerbaikanModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
                                <div class="modal-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; padding: 14px 20px;">
                                    <h6 class="modal-title font-weight-bold mb-0" style="color: #333;"><i class="fas fa-tasks mr-2"></i>Detail Usulan Perbaikan</h6>
                                    <button type="button" class="close" aria-label="Close" onclick="$('#mhsUsulanPerbaikanModal').modal('hide');">
                                        <span aria-hidden="true" style="font-size: 20px;">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body" style="padding: 24px;">
                                    <div style="text-align: justify; line-height: 1.8; color: #333; font-size: 14px; background-color: #f8f9fa; padding: 20px; border-radius: 6px; border-left: 4px solid #6998d3;">
                                        <span id="mhsUsulanPerbaikanIsi" style="white-space: pre-wrap;"></span>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 py-1" onclick="$('#mhsUsulanPerbaikanModal').modal('hide');">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        function showMhsUsulanPerbaikan(btn) {
                            var isi = btn.getAttribute('data-isi') || '';
                            document.getElementById('mhsUsulanPerbaikanIsi').textContent = isi;
                            jQuery('#mhsUsulanPerbaikanModal').modal('show');
                        }
                    </script>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-center mb-0">
                            <thead style="background-color: #6998d3; color: white;">
                                <tr>
                                    <th style="width: 6%; color: #ffffff;">No</th>
                                    <th style="width: 16%; color: #ffffff;">NIP</th>
                                    <th style="width: 28%; color: #ffffff;">Nama KPPS</th>
                                    <th style="width: 14%; color: #ffffff;">Status Tim</th>
                                    <th style="width: 16%; color: #ffffff;">Aksi</th>
                                    <th style="width: 15%; color: #ffffff;">Status Approve</th>
                                    <th style="width: 18%; color: #ffffff;">Alasan Reject</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($kppsListMhs->count() > 0)
                                    @foreach($kppsListMhs as $idx => $kpps)
                                        <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};">
                                            <td>{{ $idx + 1 }}</td>
                                            <td>{{ $kpps->NIP ?? '-' }}</td>
                                            <td class="text-left">{{ $kpps->NAMA ?? '-' }}</td>
                                            <td>{{ $kpps->STATUS_TIM ?? '-' }}</td>
                                            <td>
                                                @if(trim((string) ($kpps->USULAN_PERBAIKAN ?? '')) !== '')
                                                    <button type="button" class="btn btn-sm px-3 py-1"
                                                            style="font-size: 11px; border-radius: 4px; color: #003366; border-color: #003366; background: transparent; white-space: nowrap;"
                                                            data-isi="{{ htmlspecialchars($kpps->USULAN_PERBAIKAN, ENT_QUOTES) }}"
                                                            onmouseover="this.style.background='#003366'; this.style.color='#fff';"
                                                            onmouseout="this.style.background='transparent'; this.style.color='#003366';"
                                                            onclick="showMhsUsulanPerbaikan(this)">
                                                        Lihat Usulan Perbaikan
                                                    </button>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            @php
                                                $stApprove = strtolower(trim((string) ($kpps->STATUS_APPROVE ?? '')));
                                                $isApproved = in_array($stApprove, ['t', 'y'], true);
                                                $isRejected = $stApprove === 'f';
                                            @endphp
                                            <td>
                                                @if($isApproved)
                                                    <span class="badge bg-success" style="white-space: nowrap;">Sudah Di Approve</span>
                                                @elseif($isRejected)
                                                    <span class="badge bg-danger" style="white-space: nowrap;">Ditolak</span>
                                                @else
                                                    <span class="badge bg-danger" style="white-space: nowrap;">Belum Di Approve</span>
                                                @endif
                                            </td>
                                            <td class="text-left" style="font-size: 12px;">{{ trim((string) ($kpps->ALASAN_REJECT ?? '')) !== '' ? $kpps->ALASAN_REJECT : '-' }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr style="background-color: #dbe5f1;">
                                        <td colspan="7" class="text-center text-muted">Belum ada data KPPS</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                {{-- TAB: JADWAL & PENILAIAN --}}
                <div class="tab-pane fade" id="jadwal" role="tabpanel">
                    {{-- Jadwal List Table --}}
                    <div id="jadwalList">
                        <div class="d-flex justify-content-between align-items-center mb-2 mx-1">
                            <div class="text-muted font-weight-bold">
                                Jadwal Sidang {{ getTahapLabel($tahapan) }}
                            </div>
                            <button type="button" class="btn btn-sm btn-primary" {{ isset($ajuan) && $ajuan->status_lulus === 'lulus' ? 'disabled' : '' }} onclick="openJadwalForm()"><i class="fas fa-plus"></i> Tambah</button>
                        </div>
                        <table class="table table-bordered table-sm text-center">
                            <thead style="background-color: #6998d3; color: white;">
                                <tr>
                                    <th style="width: 8%;">No</th>
                                    <th style="width: 35%;">Jadwal</th>
                                    <th style="width: 25%;">Status Lulus</th>
                                    <th style="width: 32%;">Penilaian Seminar/Sidang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($ajuan) && $ajuan->tgl_sidang)
                                    <tr style="background-color: #dbe5f1;">
                                        <td>1</td>
                                        <td>
                                            <span class="text-primary text-decoration-underline" style="cursor: pointer;"
                                                  onclick="document.getElementById('jadwalList').style.display='none'; document.getElementById('jadwalForm').style.display='block';">
                                                {{ \Carbon\Carbon::parse($ajuan->tgl_sidang)->translatedFormat('l, d F Y') }}
                                            </span>
                                        </td>
                                        <td><span id="statusLulusBadge" class="badge bg-{{ getStatusColor(getAjuanDisplayStatus($ajuan)) }}">{{ getAjuanDisplayStatus($ajuan) }}</span></td>
                                        <td>
                                            <a href="#" style="text-decoration: none; color: #0066cc;"
                                                onclick="event.preventDefault(); document.getElementById('jadwalList').style.display='none'; document.getElementById('penilaianView').style.display='block'; document.getElementById('penilaiViewSelect').value=''; document.getElementById('formViewSelect').value=''; filterPenilaianView();">Penilaian</a>
                                        </td>
                                    </tr>
                                @else
                                    <tr style="background-color: #dbe5f1;">
                                        <td colspan="4" class="text-center text-muted">Belum ada jadwal</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    {{-- Form Penjadwalan --}}
                    <div id="jadwalForm" style="display: none;">
                        <div class="text-muted mb-3" style="font-size: 13px;">
                            Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tambah</span>/ Edit <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Jadwal Sidang</span> {{ getTahapLabel($tahapan) }}
                        </div>
                        <div class="form-group row align-items-center mb-2 px-1">
                            <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Tanggal</label>
                            <div class="col-sm-8 px-2">
                                <input type="date" id="f_tgl_sidang" class="form-control form-control-sm border-dark rounded-0" value="{{ $ajuan->tgl_sidang ?? '' }}" @disabled($strataView === 'S2' && ($ajuan->STATUS_AJUKAN_PRODI ?? 't') === 'y')>
                            </div>
                        </div>
                        <div class="form-group row align-items-center mb-2 px-1">
                            <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Waktu</label>
                            <div class="col-sm-8 px-2">
                                <input type="time" id="f_waktu_sidang" class="form-control form-control-sm border-dark rounded-0" value="{{ $ajuan->waktu_sidang ?? '' }}" @disabled($strataView === 'S2' && ($ajuan->STATUS_AJUKAN_PRODI ?? 't') === 'y')>
                            </div>
                        </div>
                        <div class="form-group row align-items-center mb-2 px-1">
                            <label class="col-sm-4 mb-0" style="font-size: 13px; color: #555;">Ruang</label>
                            <div class="col-sm-8 px-2">
                                <input type="text" class="form-control form-control-sm border-dark rounded-0 bg-light" value="{{ isset($ajuan) ? $ajuan->ruang_sidang : '' }}" disabled>
                            </div>
                        </div>
                        <div class="form-group row align-items-center mb-3 px-1">
                            <label class="col-sm-4 mb-0" style="font-size: 13px; color: #555;">Status Lulus</label>
                        <div class="col-sm-8 px-2">
                            <span id="statusLulusBadgeForm" class="badge bg-{{ getStatusColor(getAjuanDisplayStatus($ajuan)) }}">{{ getAjuanDisplayStatus($ajuan) }}</span>
                        </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="button" class="btn btn-sm btn-outline-secondary px-3 py-0" style="font-size: 12px; border-radius: 0;" onclick="kembaliKeJadwalList()">&larr; Kembali</button>
                            <div>
                                @if(!(isset($ajuan) && ($ajuan->status_ajukan_mhs ?? $ajuan->STATUS_AJUKAN_MHS ?? 't') === 'y'))
                                <button type="button" id="btnAjukanProdi" class="btn btn-success px-3 py-0 mr-2" style="font-size: 13px; border-radius: 0; text-decoration: underline; text-decoration-color: red;" onclick="ajukanProdi('{{ $idJudul }}', '{{ $tahapan }}')">Ajukan Prodi</button>
                                @else
                                <button type="button" class="btn btn-secondary px-3 py-0 mr-2" style="font-size: 13px; border-radius: 0;" disabled title="Sudah diajukan ke Prodi"><i class="fas fa-check mr-1"></i> Sudah Diajukan</button>
                                @endif
                                <button type="button" class="btn btn-primary px-3 py-0" style="font-size: 13px; border-radius: 0; text-decoration: underline; text-decoration-color: red;" onclick="saveJadwal()" @disabled($strataView === 'S2' && ($ajuan->STATUS_AJUKAN_PRODI ?? 't') === 'y')>Simpan</button>
                            </div>
                        </div>
                    </div>

                    {{-- Penilaian View (read-only, with filter) --}}
                    <div id="penilaianView" style="display: none;">
                        <div class="text-muted font-weight-bold mb-3">
                            Form <span class="text-danger" style="text-decoration: underline;">Penilaian</span> Seminar/Sidang {{ getTahapLabel($tahapan) }}
                        </div>
                        <div class="row align-items-center mb-2">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <div class="form-group row align-items-center mb-0 px-1">
                                    <label class="col-sm-2 text-danger mb-0 pr-0" style="font-size: 14px; text-decoration: underline;">Penilai</label>
                                    <div class="col-sm-10 px-1">
                                        <select class="form-control border-dark rounded-0 select2-search" id="penilaiViewSelect" onchange="filterPenilaianView()">
                                            <option value="">-- Pilih Penilai --</option>
                                            @if(isset($timSidang) && $timSidang->count() > 0)
                                                @foreach($timSidang as $tim)
                                                    @if(strtolower(trim($tim->status_tim_sidang ?? '')) === 'ketua sidang') @continue @endif
                                                    <option value="{{ $tim->id }}">{{ $tim->Nama }} - ({{ $tim->status_tim_sidang }})</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group row align-items-center mb-0 px-1">
                                    <label class="col-sm-2 text-danger mb-0 pr-0" style="font-size: 14px; text-decoration: underline;">Form</label>
                                    <div class="col-sm-10 px-1">
                                        <select class="form-control border-dark rounded-0 select2-search" id="formViewSelect" onchange="filterPenilaianView()">
                                            <option value="">-- Pilih Form --</option>
                                            @if(isset($pointPenilaian) && $pointPenilaian->count() > 0)
                                                @foreach($pointPenilaian as $form)
                                                    <option value="{{ $form->no_form }}">{{ $form->no_form }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1 text-right">
                                {{-- Tombol BA Sidang sengaja dihide untuk user mahasiswa --}}
                            </div>
                        </div>
                        
                        <table class="table table-bordered table-sm text-center mt-3 mb-3" style="table-layout: fixed; border-color: #fff;">
                            <thead style="background-color: #6998d3; color: white;">
                                <tr>
                                    <th style="width: 8%;">No</th>
                                    <th style="width: 25%;">Parameter Penilaian</th>
                                    <th style="width: 20%;">Keterangan</th>
                                    <th style="width: 12%;">Nilai (skor 1-5)</th>
                                    <th style="width: 35%;">Catatan</th>
                                </tr>
                            </thead>
                            <tbody id="penilaianViewBody">
                                <tr id="penilaianViewEmptyRow" style="background-color: #dbe5f1;">
                                    <td colspan="5" class="text-center text-muted">Pilih Form untuk melihat parameter penilaian</td>
                                </tr>
                                @if(isset($allPointPenilaian) && $allPointPenilaian->count() > 0)
                                    @php
                                        // Penilaian selesai (terkunci / status lulus ditentukan):
                                        // tampilkan hanya baris dari t_penilaian, parameter master
                                        // yang belum dinilai tidak muncul.
                                        $penilaianSelesai = \App\Services\PenilaianSelesai::cek(
                                            $ajuan ?? null,
                                            isset($penilaian) ? $penilaian : null
                                        );
                                    @endphp
                                    @php $rowNum = 0; @endphp
                                    @foreach($allPointPenilaian as $point)
                                        @php
                                            $existingRecords = (isset($penilaian) && $penilaian->count() > 0) ? $penilaian->where('id_penilaian', $point->id) : collect();
                                        @endphp
                                        @unless($penilaianSelesai)
                                        @php $rowNum++; @endphp
                                        <tr style="background-color: {{ $rowNum % 2 == 0 ? '#e9eef6' : '#dbe5f1' }}; display: none;" class="penilaian-view-row" data-id-penilai="" data-no-form="{{ $point->no_form }}" data-point-id="{{ $point->id }}">
                                            <td>{{ $rowNum }}</td>
                                            <td><span class="text-danger text-decoration-underline">{{ $point->penilaian }}</span></td>
                                            <td class="text-left"><span class="text-muted" style="font-size: 13px;">{{ $point->keterangan ?? '-' }}</span></td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        @endunless
                                        @foreach($existingRecords as $existing)
                                            @php $rowNum++; @endphp
                                            <tr style="background-color: {{ $rowNum % 2 == 0 ? '#e9eef6' : '#dbe5f1' }}; display: none;" class="penilaian-view-row" data-id-penilai="{{ $existing->id_tim_sidang }}" data-no-form="{{ $point->no_form }}" data-point-id="{{ $point->id }}">
                                                <td>{{ $loop->parent->index + 1 }}</td>
                                                <td><span class="text-danger text-decoration-underline">{{ $point->penilaian }}</span></td>
                                                <td class="text-left"><span class="text-muted" style="font-size: 13px;">{{ $point->keterangan ?? '-' }}</span></td>
                                                <td>{{ $existing->Nilai }}</td>
                                                <td>{{ $existing->catatan }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-primary" onclick="document.getElementById('penilaianView').style.display='none'; document.getElementById('jadwalList').style.display='block';"><i class="fas fa-arrow-left"></i> Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
    </div>

<script>
var persyaratanFiles = {};

function uploadFile(input, idSyarat, tahapan) {
    if (!input.files || input.files.length === 0) return;
    var file = input.files[0];

    var ext = file.name.split('.').pop().toLowerCase();
    if (ext !== 'pdf') {
        showToast('error', 'Hanya file PDF yang diizinkan');
        input.value = '';
        return;
    }
    var maxUploadMb = {{ $strataView === 'S2' ? 10 : 2 }};
    if (file.size > maxUploadMb * 1024 * 1024) {
        showToast('error', 'Maksimal ukuran file ' + maxUploadMb + ' MB');
        input.value = '';
        return;
    }

    persyaratanFiles[idSyarat] = file;

    var nameEl = document.getElementById('file-name-' + idSyarat);
    if (nameEl) nameEl.textContent = file.name;

    var progressEl = document.getElementById('progress-' + idSyarat);
    if (progressEl) {
        progressEl.classList.remove('d-none');
        var bar = progressEl.querySelector('.progress-bar');
        if (bar) {
            bar.style.width = '0%';
            setTimeout(function() { bar.style.width = '60%'; }, 100);
            setTimeout(function() { bar.style.width = '100%'; }, 400);
            setTimeout(function() { progressEl.classList.add('d-none'); }, 900);
        }
    }

    var linkEl = document.getElementById('link-' + idSyarat);
    if (linkEl) {
        linkEl.href = URL.createObjectURL(file);
        linkEl.classList.remove('d-none');
    }
    var checkEl = document.getElementById('check-' + idSyarat);
    if (checkEl) checkEl.classList.remove('d-none');

    input.value = '';
}

function simpanPersyaratan() {
    // Cegah HTTP 413: batasi ukuran tiap file dan total request sebelum dikirim.
    var maxMb = {{ $strataView === 'S2' ? 10 : 2 }};
    var totalSize = 0;
    var fileIds = Object.keys(persyaratanFiles);
    for (var i = 0; i < fileIds.length; i++) {
        var f = persyaratanFiles[fileIds[i]];
        if (!f) continue;
        if (f.size > maxMb * 1024 * 1024) {
            showToast('error', 'Maksimal ukuran file ' + maxMb + ' MB');
            return;
        }
        totalSize += f.size;
    }
    if (totalSize > 35 * 1024 * 1024) {
        showToast('error', 'Total ukuran file terlalu besar (' + (totalSize / 1024 / 1024).toFixed(1) + ' MB). Simpan file secara bertahap.');
        return;
    }
    var formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('id_judul', '{{ $idJudul }}');
    formData.append('tahapan_sidang', '{{ $tahapan }}');

    Object.keys(persyaratanFiles).forEach(function(id) {
        formData.append('files[' + id + ']', persyaratanFiles[id]);
    });

    var btn = document.querySelector('.btn-primary[onclick*="simpanPersyaratan"]');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...'; }

    fetch('{{ route('mahasiswa.save-all-persyaratan') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
    .then(function(r) {
        return r.json().catch(function() {
            return { success: false, message: r.status === 413
                ? 'Ukuran file terlalu besar untuk diproses server. Maksimal 10 MB per file — simpan file secara bertahap.'
                : 'Server error (HTTP ' + r.status + ')' };
        }).then(function(data) {
            data._httpStatus = r.status;
            return data;
        });
    })
    .then(function(data) {
        if (data.success) {
            showToast('success', 'Persyaratan berhasil disimpan');
            persyaratanFiles = {};
            if (typeof showTahapForm === 'function') {
                setTimeout(function() { showTahapForm('{{ $tahapan }}', '{{ $idJudul }}', 'persyaratan'); }, 800);
            } else {
                location.reload();
            }
        } else {
            console.error('saveAllPersyaratan failed', data);
            if (data.expired || data.error === 'Session expired') {
                showToast('error', 'Sesi habis, silakan login ulang');
            } else {
                showToast('error', data.message || data.error || ('Gagal menyimpan persyaratan (HTTP ' + (data._httpStatus || '?') + ')') + (data.debug ? ' — ' + data.debug : ''));
            }
        }
    })
    .catch(function(error) {
        console.error('saveAllPersyaratan exception', error);
        showToast('error', 'Terjadi kesalahan: ' + error);
    })
    .finally(function() {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan'; }
    });
}

function renumberColumn(tbodyId) {
    var tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    var n = 0;
    tbody.querySelectorAll('tr').forEach(function(row) {
        if (/EmptyRow/.test(row.id || '')) return;
        if (row.style.display === 'none') return;
        var firstCell = row.querySelector('td');
        if (firstCell) {
            n++;
            firstCell.textContent = n;
        }
    });
}

function filterPenilaianView() {
    var penilaiId = document.getElementById('penilaiViewSelect').value;
    var noForm = document.getElementById('formViewSelect').value;
    var tbody = document.getElementById('penilaianViewBody');
    var dataRows = tbody.querySelectorAll('tr.penilaian-view-row');
    var emptyRow = document.getElementById('penilaianViewEmptyRow');
    var hasVisible = false;

    dataRows.forEach(function(row) {
        var show = true;
        var rowPenilai = row.getAttribute('data-id-penilai');
        var rowNoForm = row.getAttribute('data-no-form');
        var isReference = !rowPenilai;

        if (!noForm) {
            show = false;
        } else if (rowNoForm !== noForm) {
            show = false;
        } else if (isReference) {
            if (penilaiId) {
                var rowPointId = row.getAttribute('data-point-id');
                var existingRow = tbody.querySelector('tr.penilaian-view-row[data-id-penilai="' + penilaiId + '"][data-point-id="' + rowPointId + '"]');
                if (existingRow) {
                    show = false;
                }
            }
        } else {
            if (!penilaiId || rowPenilai !== penilaiId) {
                show = false;
            }
        }

        row.style.display = show ? '' : 'none';
        if (show) hasVisible = true;
    });

    if (emptyRow) {
        emptyRow.style.display = hasVisible ? 'none' : '';
    }
    renumberColumn('penilaianViewBody');
}

function openJadwalForm() {
    document.getElementById('jadwalList').style.display = 'none';
    document.getElementById('jadwalForm').style.display = 'block';
    document.getElementById('f_tgl_sidang').value = '';
    document.getElementById('f_waktu_sidang').value = '';
}

function saveJadwal() {
    var tgl = document.getElementById('f_tgl_sidang').value;
    var waktu = document.getElementById('f_waktu_sidang').value;
    if (!tgl || !waktu) {
        showToast('error', 'Tanggal dan Waktu harus diisi');
        return;
    }
    
    var btn = document.querySelector('.btn-primary[onclick*="saveJadwal"]');
    if (btn) { 
        btn.disabled = true; 
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...'; 
    }
    
    fetch('{{ route("sidang.jadwal-sidang.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            id_judul: '{{ $idJudul }}',
            tahapan_sidang: '{{ $tahapan }}',
            tgl_sidang: tgl,
            waktu_sidang: waktu
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showToast('success', data.message || 'Jadwal sidang berhasil disimpan');
            // Tetap di form, hanya update button state
            if (btn) { 
                btn.disabled = false; 
                btn.innerHTML = 'Simpan'; 
            }
        } else {
            showToast('error', data.error || data.message || 'Gagal menyimpan jadwal sidang');
            if (btn) { 
                btn.disabled = false; 
                btn.innerHTML = 'Simpan'; 
            }
        }
    })
    .catch(function(err) {
        showToast('error', 'Terjadi kesalahan: ' + err);
        if (btn) { 
            btn.disabled = false; 
            btn.innerHTML = 'Simpan'; 
        }
    });
}

document.addEventListener('click', function(e) {
    if (e.target.closest('.upload-btn')) {
        const btn = e.target.closest('.upload-btn');
        const idSyarat = btn.getAttribute('data-id');
        const fileInput = document.getElementById('file-' + idSyarat);
        if (fileInput) {
            fileInput.click();
        }
    }
});

function ajukanProdi(idJudul, tahapan) {
    // Item 19: Tampilkan modal konfirmasi yang lebih rapi
    var modal = document.getElementById('modalAjukan');
    if (!modal) return;
    document.getElementById('ajukanIdJudul').value = idJudul;
    document.getElementById('ajukanTahapan').value = tahapan;
    var modalJudul = document.getElementById('ajukanJudulText');
    if (modalJudul) modalJudul.textContent = 'Ajukan jadwal sidang ' + (document.querySelector('.badge')?.textContent || tahapan) + ' ke Program Studi?';
    jQuery('#modalAjukan').modal('show');
}

function confirmAjukanProdi() {
    var idJudul = document.getElementById('ajukanIdJudul').value;
    var tahapan = document.getElementById('ajukanTahapan').value;

    var modalAjukanEl = document.getElementById('modalAjukan');
    if (modalAjukanEl) {
        modalAjukanEl.classList.remove('show');
        modalAjukanEl.style.display = 'none';
        var backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) backdrop.remove();
        document.body.classList.remove('modal-open');
        document.body.style.paddingRight = '';
    }
    
    var btn = document.getElementById('btnAjukanProdi');
    if (btn) { 
        btn.disabled = true; 
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Mengajukan...'; 
    }
    
    fetch('/mahasiswa/ajukan-prodi', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ id_judul: idJudul, tahapan_sidang: tahapan })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            showToast('success', data.message || 'Berhasil diajukan ke Prodi');
            var newStatus = 'Diproses di TU Prodi';
            var newClass  = 'warning';
            ['statusLulusBadge', 'statusLulusBadgeForm'].forEach(function(id) {
                var el = document.getElementById(id);
                if (el) {
                    el.className = 'badge bg-' + newClass;
                    el.textContent = newStatus;
                }
            });
            var ajukanBtn = document.getElementById('btnAjukanProdi');
            if (ajukanBtn) {
                ajukanBtn.outerHTML = '<button type="button" class="btn btn-secondary px-3 py-0 mr-2" style="font-size:13px;border-radius:0;" disabled title="Sudah diajukan ke Prodi"><i class="fas fa-check mr-1"></i> Sudah Diajukan</button>';
            }
            document.getElementById('jadwalForm').style.display = 'none';
            document.getElementById('jadwalList').style.display = 'block';

            setTimeout(function() {
                var refreshUrl = '/mahasiswa/tahap/' + tahapan + '?_=' + new Date().getTime() + '&id_judul=' + idJudul;
                fetch(refreshUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function(res) { return res.text(); })
                    .then(function(html) {
                        var container = document.querySelector('.tahap-container');
                        if (container) {
                            var parser = new DOMParser();
                            var doc = parser.parseFromString(html, 'text/html');
                            var newContent = doc.querySelector('.tahap-container');
                            if (newContent) {
                                container.outerHTML = newContent.outerHTML;
                                document.querySelectorAll('#tahapFormContent script').forEach(function(oldScript) {
                                    var s = document.createElement('script');
                                    Array.from(oldScript.attributes).forEach(function(a) { s.setAttribute(a.name, a.value); });
                                    s.textContent = oldScript.textContent;
                                    oldScript.parentNode.replaceChild(s, oldScript);
                                });
                                var jadwalTab = document.querySelector('a[href="#jadwal"]');
                                if (jadwalTab && window.jQuery) jQuery(jadwalTab).tab('show');
                            }
                        }
                    })
                    .catch(function() {});
            }, 300);
        } else {
            showToast('error', data.error || 'Gagal mengajukan');
            if (btn) { 
                btn.disabled = false; 
                btn.innerHTML = 'Ajukan Prodi'; 
            }
        }
    })
    .catch(function(err) {
        showToast('error', 'Error: ' + err);
        if (btn) { 
            btn.disabled = false; 
            btn.innerHTML = 'Ajukan Prodi'; 
        }
    });
}

function kembaliKeJadwalList() {
    document.getElementById('jadwalForm').style.display = 'none';
    document.getElementById('jadwalList').style.display = 'block';
}

if (window.jQuery) {
    jQuery(document).ready(function() {
        jQuery('#tahapModal').on('hidden.bs.modal', function(e) {
            if (e.target && e.target.id === 'tahapModal' && window.location.href.includes('mahasiswa/dashboard')) {
                location.reload();
            }
        });
    });
}

// Select2 untuk dropdown Penilai / Form (bisa dicari)
if (window.jQuery && jQuery.fn.select2) {
    jQuery(document).ready(function() {
        jQuery('.select2-search').each(function() {
            var $el = jQuery(this);
            if ($el.data('select2')) return;
            $el.select2({
                theme: 'bootstrap',
                allowClear: true,
                width: '100%'
            });
        });
        jQuery(document).on('select2:open', function (e) {
            var $select = jQuery(e.target);
            var $dropdown = jQuery('.select2-dropdown--below');
            var containerWidth = $select.outerWidth(true);
            $dropdown.css({'width': containerWidth + 'px', 'min-width': containerWidth + 'px'});
        });
    });
}
 </script>
 </div>
 @if(!request()->ajax() && !request()->has('id_judul'))
 @endsection
 @endif

 @push('scripts')
 <script>
     if (window.jQuery && jQuery.fn.select2) {
         jQuery(document).ready(function() {
             jQuery('.select2-search').each(function() {
                 var $el = jQuery(this);
                 if ($el.data('select2')) return;
                 $el.select2({
                     theme: 'bootstrap',
                     allowClear: true,
                     width: '100%'
                 });
             });
         });
     }
 </script>
 @endpush

  @php
  if (!function_exists('getTahapLabel')) {
  function getTahapLabel($tahapan) {
      return \App\Support\S3Tahapan::label($tahapan);
  }

  }
  if (!function_exists('getStatusColor')) {
  function getStatusColor($status) {
      $s = strtolower($status ?? '');
      switch($s) {
          case 'belum diajukan':
              return 'secondary';
          case 'diproses di tu prodi':
          case 'dalam proses':
          case 'menunggu persetujuan prodi':
              return 'warning';
          case 'diproses di fakultas':
              return 'orange';
          case 'menunggu pelaksanaan sidang':
          case 'menunggu approve kpps':
              return 'purple';
          case 'terjadwal':
              return 'primary';
          case 'lulus':
          case 'lulus sidang magister':
              return 'success';
          case 'tidak lulus':
          case 'tidak lulus sidang magister':
              return 'danger';
          case 'mengulangi sidang magister':
              return 'warning';
          case 'rejected':
          case 'ditolak':
              return 'danger';
          default:
              return 'info';
      }
  }

  // Item 21: Sync status dengan progress sidang
  }
  if (!function_exists('getAjuanDisplayStatus')) {
  function getAjuanDisplayStatus($ajuan) {
      if (!$ajuan) return 'Belum Diajukan';
      if (strtoupper((string) ($ajuan->STRATA ?? '')) === 'S2') {
          $status = strtolower(trim((string) ($ajuan->STATUS_LULUS ?? '')));
          $labels = [
              'lulus sidang magister' => 'LULUS Sidang Magister',
              'tidak lulus sidang magister' => 'TIDAK LULUS Sidang Magister',
              'mengulangi sidang magister' => 'Mengulangi Sidang Magister',
          ];
          if (strtolower((string) ($ajuan->NILAI_TERKUNCI ?? '')) === 'y' && isset($labels[$status])) return $labels[$status];
          if (($ajuan->STATUS_AJUKAN_MHS ?? 't') !== 'y') return 'Belum Diajukan';
          return ($ajuan->STATUS_AJUKAN_PRODI ?? 't') === 'y' ? 'Terjadwal' : 'Diproses di TU Prodi';
      }
      if (!empty($ajuan->status_lulus) && strtolower($ajuan->status_lulus) !== 'diajukan') {
          $slMap = [
              'lulus sidang magister' => 'LULUS Sidang Magister',
              'tidak lulus sidang magister' => 'TIDAK LULUS Sidang Magister',
              'mengulangi sidang magister' => 'Mengulangi Sidang Magister',
          ];
          return $slMap[strtolower($ajuan->status_lulus)] ?? ucfirst($ajuan->status_lulus);
      }
      if (empty($ajuan->status_ajukan_mhs) || $ajuan->status_ajukan_mhs === 't') return 'Belum diajukan';
      if ($ajuan->status_ajukan_mhs === 'y' && (empty($ajuan->status_ajukan_prodi) || $ajuan->status_ajukan_prodi === 't')) return 'Diproses di TU Prodi';

      $ajuanId = $ajuan->id ?? null;
      $strata = strtoupper((string) ($ajuan->STRATA ?? $ajuan->strata ?? session('auth_user.strata') ?? 'S3'));

      if ($strata === 'S2') {
          if ($ajuan->status_ajukan_prodi === 'y') return 'Terjadwal';
          return 'Diproses di TU Prodi';
      }

      if ($strata !== 'S3') {
          if ($ajuanId) {
              $rejected = \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang')
                  ->where('ID_AJUAN_SIDANG', $ajuanId)
                  ->where('STATUS_APPROVE', 'f')
                  ->exists();
              if ($rejected) return 'Rejected';
          }
          if (!empty($ajuan->tgl_sidang ?? $ajuan->TGL_SIDANG ?? null)) return 'Terjadwal';
          return 'Diproses di Fakultas';
      }

      if (($ajuan->status_ajukan_kpps ?? null) === 'y') {
          $approved = $ajuanId ? \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang as app')
              ->where('app.ID_AJUAN_SIDANG', $ajuanId)
              ->whereIn('app.STATUS_APPROVE', ['t', 'y'])
              ->whereExists(function ($q) {
                  $q->selectRaw('1')->from('t_kpps as kk')->whereColumn('kk.ID_USER', 'app.ID_USER')->where('kk.STATUS_AKTIF', 'AKTIF');
              })
              ->distinct()
              ->count('app.ID_USER') : 0;
          $totalKpps = $ajuanId ? \Illuminate\Support\Facades\DB::table('t_kpps as k')
              ->join('t_ajuan_sidang as x3', 'x3.KODE_PRODI', '=', 'k.KODE_PRODI')
              ->where('x3.id', $ajuanId)
              ->where('k.STATUS_AKTIF', 'AKTIF')
              ->distinct()
              ->count('k.ID_USER') : 0;
          if ($totalKpps > 0 && $approved >= $totalKpps) return 'Terjadwal';
          return 'Menunggu Approve KPPS';
      }
      if ($ajuanId) {
          $rejected = \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang')
              ->where('ID_AJUAN_SIDANG', $ajuanId)
              ->where('STATUS_APPROVE', 'f')
              ->exists();
          if ($rejected) return 'Rejected';
      }
      if ($ajuan->status_ajukan_prodi === 'y' && (empty($ajuan->status_ajukan_kpps) || $ajuan->status_ajukan_kpps === 't')) return 'Diproses di Fakultas';
      if (!empty($ajuan->tgl_sidang)) return 'Terjadwal';
      return 'Menunggu Approve KPPS';
  }
  }
  @endphp