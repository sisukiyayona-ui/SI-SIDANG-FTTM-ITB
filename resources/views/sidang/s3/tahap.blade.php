@include('sidang._shared.styles')
@include('sidang._shared.header_and_modals')
{{-- ===================================================================== --}}
{{-- STRATA S3 (Kualifikasi / Proposal / SK / Penelitian / Sidang Doktor)  --}}
{{-- ===================================================================== --}}
@if($isTahap1)
    @include('sidang.s3._tahap1')
@else
            <ul class="nav text-center w-100 d-flex justify-content-center flex-wrap border-bottom-0 mb-3" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold p-0 text-primary" id="persyaratan-tab" data-toggle="tab" href="#persyaratan" role="tab" style="text-decoration: underline;">Persyaratan</a>
                </li>
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="tim-tab" data-toggle="tab" href="#tim" role="tab" style="text-decoration: underline;">Tim Pembimbing dan Penguji</a>
                </li>
                @if($showKppsTab)
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="kpps-tab" data-toggle="tab" href="#kpps-voting" role="tab" style="text-decoration: underline;">Hasil Voting Tim KPPS</a>
                </li>
                @endif
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="jadwal-tab" data-toggle="tab" href="#jadwal" role="tab" style="text-decoration: underline;">Jadwal Sidang & Penilaian</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent" style="min-height: 250px;">
                <div class="tab-pane fade show active" id="persyaratan" role="tabpanel">
                    <div class="text-muted font-weight-bold mb-2 ml-1">
                        Persyaratan Sidang <span class="text-danger text-decoration-underline">{{ getTahapLabel($tahapan) }}</span>
                    </div>
                    <div class="warning-file-upload mb-3">
                        <span class="warning-file-upload-icon"><i class="fas fa-exclamation-triangle"></i></span>
                        <span class="warning-file-upload-text">File laporan penelitian disertasi tidak diupload di sistem, tipe file upload pdf max <strong>{{ $strataView === 'S2' ? '10MB' : '2MB' }}</strong></span>
                    </div>
                    <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm text-center mb-0">
                        <thead style="background-color: #6998d3; color: white;">
                            <tr>
                                <th style="width: 10%; color: #ffffff;">No</th>
                                <th style="width: 50%; color: #ffffff;"><span class="text-danger text-decoration-underline">Persyaratan</span></th>
                                <th style="width: 20%; color: #ffffff;"><span class="text-danger text-decoration-underline">Cek Kelengkapan</span></th>
                                <th style="width: 20%; color: #ffffff;">Upload Dokumen</th>
                            </tr>
                        </thead>
                        <tbody id="persyaratanTahapBody">
                            @if($persyaratan && $persyaratan->count() > 0)
                                @foreach($persyaratan as $idx => $item)
                                    @php $syaratId = $item->ID_SYARAT_SIDANG ?? $item->id; @endphp
                                    <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};">
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="text-left"><span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">{{ $item->PERSYARATAN ?? $item->NAMA_PERSYARATAN }}</span></td>
                                        <td>
                                            <input type="checkbox" {{ isset($item->STATUS_LENGKAP) && $item->STATUS_LENGKAP === 'y' ? 'checked' : '' }} data-syarat-id="{{ $syaratId }}" {{ $isFsViewOnlyS2 ? 'disabled' : '' }}>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center">
                                                <a href="{{ isset($item->LINK_FILE) && $item->LINK_FILE ? $item->LINK_FILE : '#' }}" target="_blank" class="mr-2 text-primary {{ isset($item->LINK_FILE) && $item->LINK_FILE ? '' : 'd-none' }}" style="font-size: 13px;" id="link-{{ $syaratId }}">Lihat file</a>
                                                <span id="check-{{ $syaratId }}" class="mr-2 text-success {{ isset($item->LINK_FILE) && $item->LINK_FILE && !in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang', 'FS']) ? '' : 'd-none' }}"><i class="fas fa-check-circle"></i></span>
                                @if(!in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang', 'FS']))
                                                <div class="upload-container" style="position: relative; width: 34px;">
                                                    <input type="file" class="d-none" id="file-{{ $syaratId }}" accept=".pdf" onchange="window.uploadFile(this, '{{ $syaratId }}', '{{ $tahapan }}', '{{ $idJudul }}')">
                                                    <label for="file-{{ $syaratId }}" class="btn btn-light bg-white border py-0 px-2 text-dark upload-btn" style="cursor: pointer; margin-bottom: 0;"><i class="fas fa-upload" style="font-size: 14px;"></i></label>
                                                    <div id="progress-{{ $syaratId }}" class="progress mt-1 d-none" style="height: 4px; position: absolute; bottom: -8px; left: 0; right: 0;">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;"></div>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr style="background-color: #dbe5f1;">
                                    <td colspan="4" class="text-center text-muted">Belum ada persyaratan</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    </div>
                    <div class="text-right mt-3">
                        @if(!in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang', 'FS']))
                        <button type="button" class="btn btn-primary" onclick="savePersyaratanTahap()">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                        @endif
                    </div>
                </div>

                <div class="tab-pane fade" id="tim" role="tabpanel">
                    {{-- TIM: FORM LEFT, REPORT RIGHT --}}
                    <div class="row">
                        @if((in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2))
                        {{-- KIRI: FORM --}}
                        <div class="col-md-6">
                            <div id="timFormTahap2" style="display: block;">
                                <div class="text-muted mb-3" style="font-size: 13px;">
                                    Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tambah</span>/ Edit <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tim Pembimbing dan Penguji</span>
                                </div>
                                <form id="timSidangFormTahap2" method="POST" onsubmit="event.preventDefault(); window.submitTimSidang(event)">
                                    @csrf
                                    <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                                    <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                                    <input type="hidden" name="id" id="timId" value="">
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">No SK</label>
                                        <div class="col-sm-8 px-2 sk-container">
                                            <div class="input-group">
                                                <select class="form-control form-control-sm border-dark rounded-0" name="id_sk">
                                                    <option value="">-- Pilih No SK --</option>
                                                    @if($skList && $skList->count() > 0)
                                                        @foreach($skList as $sk)
                                                            <option value="{{ $sk->id }}">{{ $sk->NO_SK }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#skModal">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Nama</label>
                                        <div class="col-sm-8 px-2">
                                            <div class="nama-select-wrapper">
                                                <select class="form-control form-control-sm border-dark rounded-0 select2-search" name="id_user_penilai" onchange="var f=this.closest('form');var n=f.querySelector('[name=nip]');if(n)n.value=this.options[this.selectedIndex]?this.options[this.selectedIndex].getAttribute('data-nip')||'':''">
                                                    <option value="">Pilih Nama</option>
                                                    @if(isset($users) && $users->count() > 0)
                                                        @foreach($users as $user)
                                                            <option value="{{ $user->ID }}" data-nip="{{ $user->NIP_NIM }}">{{ $user->NAMA_LENGKAP }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="nama-manual-wrapper" style="display:none;">
                                                <input type="text" class="form-control form-control-sm border-dark rounded-0" name="manual_nama" placeholder="Nama Lengkap">
                                            </div>
                                            <div class="form-check mt-1">
                                                <input class="form-check-input penguji-luar-cb" type="checkbox" onchange="togglePengujiLuar(this)">
                                                <label class="form-check-label" style="font-size: 12px;">Penguji dari luar / tidak ada di sistem</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">NIP</label>
                                        <div class="col-sm-8 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="nip" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Status Tim</label>
                                        <div class="col-sm-8 px-2">
                                            <select class="form-control form-control-sm border-dark rounded-0" name="status_tim_sidang">
                                                <option value="">Pilih Status</option>
                                                <option value="Ketua Sidang">Ketua Sidang</option>
                                                <option value="Ketua Pembimbing">Ketua Pembimbing</option>
                                                <option value="Pembimbing I">Pembimbing I</option>
                                                <option value="Pembimbing II">Pembimbing II</option>
                                                @if(in_array($strataView, ['S1', 'S2'], true))
                                                <option value="Pembimbing III">Pembimbing III</option>
                                                <option value="Ketua Penguji">Ketua Penguji</option>
                                                @endif
                                                <option value="Penguji I">Penguji I</option>
                                                <option value="Penguji II">Penguji II</option>
                                                <option value="Penguji III">Penguji III</option>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" name="urutan" id="urutanHidden" value="">
                                    @if(session('auth_user.role') !== 'Pembimbing' && session('auth_user.role') !== 'Penguji' && session('auth_user.role') !== 'Ketua Sidang')
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">{{ in_array($strataView, ['S1', 'S2'], true) ? 'File kelengkapan penguji luar ITB' : 'File Penelaah' }}</label>
                                        <div class="col-sm-8 px-2">
                                            <input type="file" name="file_penelaah" class="form-control form-control-sm border-dark rounded-0" accept="application/pdf">
                                            <small class="text-muted d-block mt-1">tipe file upload pdf, maksimal ukuran file 2MB</small>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="d-flex justify-content-end align-items-center mt-2" style="gap: 8px;">
                                        <button type="button" class="btn btn-secondary" style="font-size: 13px; border-radius: 0;" onclick="resetTimForm('timFormTahap2', 'timAddBtnTahap2')">Batal</button>
                                        <button type="submit" class="btn btn-primary" style="font-size: 13px; border-radius: 0;">Simpan</button>
                                    </div>
                                </form>
                            </div>
                            <div id="timAddBtnTahap2" style="display: none;">
                                <button type="button" class="btn btn-primary btn-sm" {{ isset($ajuan) && $ajuan->status_lulus === 'lulus' ? 'disabled' : '' }} onclick="showAddTimForm('timFormTahap2', 'timAddBtnTahap2')"><i class="fas fa-plus mr-1"></i> Tambah</button>
                            </div>
                        </div>
                        @endif
                        {{-- KANAN: REPORT --}}
                        <div class="col-md-{{ (in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2) ? '6' : '12' }}">
                            <div class="text-muted font-weight-bold mb-2 ml-1" style="font-size: 14px;">
                                Tim <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Pembimbing</span> dan <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Penguji</span>
                            </div>
                            <div class="table-responsive" style="max-height: 45vh; overflow-y: auto;">
                            <table class="table table-bordered table-sm text-center mb-0" style="min-width: 900px;">
                                <thead style="background-color: #6998d3; color: white;">
                                    <tr>
                                        <th style="width: 40px;">No</th>
                                        <th style="min-width: 190px; white-space: nowrap;">NIP</th>
                                        <th style="min-width: 280px; white-space: nowrap;">Nama</th>
                                        <th style="min-width: 120px;">Keterangan</th>
                                        <th style="min-width: 180px; white-space: nowrap;">No SK</th>
                                        <th style="min-width: 70px;">File</th>@if((in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2))<th style="min-width: 70px;">Aksi</th>@endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($timSidang) && $timSidang->count() > 0)
                                         @foreach($timSidang as $idx => $tim)
                                             <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};"
                                                 data-id="{{ $tim->id }}"
                                                 data-id-sk="{{ $tim->id_sk }}"
                                                 data-id-user-penilai="{{ $tim->id_user_penilai }}"
                                                 data-nip="{{ $tim->nip }}"
                                                 data-nama="{{ $tim->Nama }}"
                                                 data-status-tim-sidang="{{ $tim->status_tim_sidang }}"
                                                 data-urutan="{{ $tim->urutan }}"
                                                 data-file-penelaah="{{ $tim->FILE_PENELAAH }}">
                                                 <td>{{ $idx + 1 }}</td>
                                                 <td style="white-space: nowrap;">{{ $tim->nip }}</td>
                                                 <td class="text-left text-primary" style="text-decoration:underline; white-space: nowrap;">{{ $tim->Nama }}</td>
                                                 <td class="text-danger" style="text-decoration:underline; white-space: nowrap;">{{ $tim->keterangan ?? $tim->status_tim_sidang }}</td>
                                                 <td class="text-left" style="white-space: nowrap; word-break: break-all;">{{ optional($tim->sk)->no_sk ?? '-' }}</td>
                                                 <td>
                                                     @if($tim->FILE_PENELAAH)
                                                         <a href="{{ $tim->FILE_PENELAAH }}" target="_blank" class="text-primary" style="font-size:12px; text-decoration:underline;">Lihat file</a>
                                                     @else
                                                         -
                                                     @endif
                                                 </td>
                                                 @if((in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2))
                                                  <td style="white-space: nowrap;">
                                                      <button type="button" class="btn btn-sm btn-warning py-0 px-1" onclick="editTimSidang(this)" title="Edit"><i class="fas fa-edit"></i></button>
                                                      @if(session('auth_user.role') === 'TU Prodi')
                                                      <button type="button" class="btn btn-sm btn-danger py-0 px-1" onclick="deleteTimSidang({{ $tim->id }})" title="Hapus"><i class="fas fa-trash"></i></button>
                                                      @endif
                                                  </td>
                                                 @endif
                                             </tr>
                                         @endforeach
                                    @else
                                        <tr style="background-color: #dbe5f1;">
                                            <td colspan="{{ (in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2) ? '7' : '6' }}" class="text-center text-muted">Belum ada tim penguji</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            </div>

                        </div>
                    </div>
                </div>

                @if($showKppsTab)
                <div class="tab-pane fade" id="kpps-voting" role="tabpanel">
                    @php
                        $appAjuan = \App\Models\TAjuanSidang::where('id_judul', $idJudul)
                            ->where('tahapan_sidang', $tahapan)
                            ->latest('id')
                            ->first();
                        $votingStatusLulus = $appAjuan->status_lulus ?? ($ajuan->status_lulus ?? '');
                        $isVotingLulus = stripos((string) $votingStatusLulus, 'Lulus') !== false
                            || stripos((string) $votingStatusLulus, 'Layak') !== false;
                        $kodeProdiVotingMhs = null;
                        if (!empty($idJudul)) {
                            $judulVoting = \App\Models\TJudul::find($idJudul);
                            $kodeProdiVotingMhs = $judulVoting?->user?->KODE_PRODI;
                        }
                        $ajuanKodeProdi = $kodeProdiVotingMhs
                            ?? $appAjuan->KODE_PRODI ?? $appAjuan->kode_prodi
                            ?? ($ajuan->KODE_PRODI ?? $ajuan->kode_prodi ?? null);
                        $ajuanIdProdi = $appAjuan->ID_PRODI ?? $appAjuan->id_prodi
                            ?? ($ajuan->ID_PRODI ?? $ajuan->id_prodi ?? null);
                        if (empty($ajuanKodeProdi) && !empty($ajuanIdProdi)) {
                            $ajuanKodeProdi = \Illuminate\Support\Facades\DB::table('t_prodi')
                                ->where('ID', $ajuanIdProdi)
                                ->value('KODE_PRODI');
                        }
                        $ajuanKodeProdi = \App\Services\MasterExcelService::normalizeKodeProdiByStrata($ajuanKodeProdi, $strataView);
                        if ($isVotingLulus) {
                            $kppsList = \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang as app')
                                ->leftJoin('t_user as u', 'app.ID_USER', '=', 'u.ID')
                                ->leftJoin('t_kpps as k', function ($join) use ($ajuanKodeProdi) {
                                    $join->on('k.ID_USER', '=', 'app.ID_USER');
                                    if (!empty($ajuanKodeProdi)) {
                                        $join->where('k.KODE_PRODI', '=', $ajuanKodeProdi);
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
                                ->where('app.ID_AJUAN_SIDANG', $appAjuan ? $appAjuan->id : 0)
                                ->groupBy('app.ID_USER')
                                ->get();
                        } else {
                            $kppsQuery = \Illuminate\Support\Facades\DB::table('t_kpps as k')
                                ->leftJoin('t_app_ajuan_sidang as app', function($join) use ($appAjuan) {
                                    $join->on('k.ID_USER', '=', 'app.ID_USER')
                                         ->where('app.ID_AJUAN_SIDANG', '=', $appAjuan ? $appAjuan->id : 0);
                                })
                                ->leftJoin('t_user as u', 'k.ID_USER', '=', 'u.ID')
                                ->where('k.STATUS_AKTIF', 'AKTIF');
                            if (!empty($ajuanKodeProdi)) {
                                $kppsQuery->where('k.KODE_PRODI', $ajuanKodeProdi);
                            } else {
                                $kppsQuery->whereRaw('1 = 0');
                            }
                            $kppsList = $kppsQuery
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
                        $statusTimPriority = ['Ketua' => 1, 'Sekretaris' => 2];
                        $kppsList = $kppsList->sortBy(function ($item) use ($statusTimPriority) {
                            $priority = $statusTimPriority[trim($item->STATUS_TIM ?? '')] ?? 3;
                            return str_pad($priority, 2, '0', STR_PAD_LEFT) . '|' . strtolower($item->NAMA ?? '');
                        })->values();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-muted font-weight-bold" style="font-size: 14px;">
                            Hasil Voting Tim <span class="text-danger" style="text-decoration: underline;">KPPS</span>
                        </div>
                        @if(in_array(session('auth_user.role'), ['TU Prodi', 'FS']) && isset($appAjuan))
                        <button type="button" id="btnKirimNotifikasi" class="btn btn-sm btn-warning px-3 py-1" style="font-size: 12px; border-radius: 4px; white-space: nowrap;" onclick="kirimNotifikasiApprove({{ $appAjuan->id ?? 0 }}, {{ $idJudul }})">
                            <i class="fas fa-envelope mr-1"></i> Kirim Notifikasi Approve
                        </button>
                        @endif
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-center mb-0">
                            <thead style="background-color: #6998d3; color: white;">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 14%;">NIP</th>
                                    <th style="width: 22%;">Nama KPPS</th>
                                    <th style="width: 12%;">Status Tim</th>
                                    <th style="width: 14%;">Aksi</th>
                                    <th style="width: 15%;">Status Approve</th>
                                    <th style="width: 18%;">Alasan Reject</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($kppsList->count() > 0)
                                    @foreach($kppsList as $idx => $kpps)
                                        @php
                                            $stApprove = strtolower(trim((string) ($kpps->STATUS_APPROVE ?? '')));
                                            $isApproved = in_array($stApprove, ['t', 'y'], true);
                                            $isRejected = $stApprove === 'f';
                                        @endphp
                                        <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};">
                                            <td>{{ $idx + 1 }}</td>
                                            <td>{{ $kpps->NIP ?? '-' }}</td>
                                            <td class="text-left">{{ $kpps->NAMA ?? '-' }}</td>
                                            <td>{{ $kpps->STATUS_TIM ?? '-' }}</td>
                                            <td>
                                                @if(trim((string) ($kpps->USULAN_PERBAIKAN ?? '')) !== '')
                                                    <button type="button" class="btn btn-sm px-3 py-1" style="font-size: 11px; border-radius: 4px; color: #003366; border-color: #003366; background: transparent; white-space: nowrap;" data-isi="{{ htmlspecialchars($kpps->USULAN_PERBAIKAN, ENT_QUOTES) }}" onmouseover="this.style.background='#003366'; this.style.color='#fff';" onmouseout="this.style.background='transparent'; this.style.color='#003366';" onclick="showUsulanPerbaikan(this)">
                                                        Lihat Usulan Perbaikan
                                                    </button>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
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
                <div class="tab-pane fade" id="jadwal" role="tabpanel">
                    {{-- JADWAL & PENILAIAN --}}
                    <div id="jadwalListTahap2">
                        <div class="d-flex justify-content-between align-items-center mb-2 mx-1">
                            <div class="text-muted font-weight-bold">
                                Jadwal Sidang {{ getTahapLabel($tahapan) }}
                            </div>
                            <button type="button" class="btn btn-primary btn-sm px-3" {{ isset($ajuan) && $ajuan->status_lulus === 'lulus' ? 'disabled' : '' }} {{ in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang', 'FS']) ? 'disabled' : '' }} onclick="openJadwalForm(null)"><i class="fas fa-plus mr-1"></i> Tambah</button>
                        </div>
                        <div class="table-responsive">
                        <table class="table table-bordered table-sm text-center">
                            <thead>
                                <tr>
                                    <th style="width: 6%;">No</th>
                                    <th style="width: 28%;">Jadwal</th>
                                    <th style="width: 14%;">Status Lulus</th>
                                    <th style="width: 37%;">Penilaian Seminar/Sidang</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $visibleAjuan = isset($allAjuan) ? $allAjuan->filter(function($a) { return $a->tgl_sidang && (session('auth_user.role') !== 'FS' || ($a->STATUS_AJUKAN_PRODI ?? 't') === 'y'); }) : collect(); @endphp
                                @if($visibleAjuan->isNotEmpty())
                                    @foreach($visibleAjuan as $idx => $a)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        @php
                                            $role = session('auth_user.role');
                                            $ajuanMhs  = ($a->status_ajukan_mhs  ?? $a->STATUS_AJUKAN_MHS  ?? 't') === 'y';
                                            $ajuanProdi = ($a->status_ajukan_prodi ?? $a->STATUS_AJUKAN_PRODI ?? 't') === 'y';
                                            // TU Prodi: disabled jika mahasiswa belum ajukan
                                            // FS: disabled jika prodi belum ajukan
                                            $disabledLink = in_array($role, ['Pembimbing', 'Penguji', 'Ketua Sidang'])
                                                || ($a->status_lulus ?? '') === 'tidak lulus'
                                                || ($role === 'TU Prodi' && !$ajuanMhs)
                                                || ($role === 'FS' && !$ajuanProdi);
                                        @endphp
                                        <td>
                                            @if($disabledLink)
                                                <span class="text-muted jadwal-date-link" style="cursor: default; white-space: nowrap;" data-id="{{ $a->id }}" data-tgl-sidang="{{ $a->tgl_sidang }}" data-waktu-sidang="{{ $a->waktu_sidang }}" data-waktu-selesai="{{ $a->waktu_selesai }}" data-ruang-sidang="{{ $a->ruang_sidang }}" data-tgl-surat-undangan="{{ $a->tgl_undangan }}" data-no-surat-undangan="{{ $a->NO_UNDANGAN }}" data-tgl-surat-penelaah="{{ $a->tgl_penelaah }}" data-no-surat-penelaah="{{ $a->no_surat_penelaah }}" data-tgl-hasil-penelahan="{{ $a->TGL_HASIL_PENELAHAN }}" data-email-surat="{{ $a->email_surat }}" data-no-sk-kelulusan="{{ $a->SK_LULUS }}" data-semester="{{ $a->SEMESTER ?? '' }}" data-thn-akademik="{{ $a->THN_AKADEMIK ?? '' }}">{{ \Carbon\Carbon::parse($a->tgl_sidang)->translatedFormat('l, d F Y') }}</span>
                                            @else
                                                <span class="text-primary text-decoration-underline jadwal-date-link" style="cursor: pointer; white-space: nowrap;" onclick="openJadwalForm(this)" data-id="{{ $a->id }}" data-tgl-sidang="{{ $a->tgl_sidang }}" data-waktu-sidang="{{ $a->waktu_sidang }}" data-waktu-selesai="{{ $a->waktu_selesai }}" data-ruang-sidang="{{ $a->ruang_sidang }}" data-tgl-surat-undangan="{{ $a->tgl_undangan }}" data-no-surat-undangan="{{ $a->NO_UNDANGAN }}" data-tgl-surat-penelaah="{{ $a->tgl_penelaah }}" data-no-surat-penelaah="{{ $a->no_surat_penelaah }}" data-tgl-hasil-penelahan="{{ $a->TGL_HASIL_PENELAHAN }}" data-email-surat="{{ $a->email_surat }}" data-no-sk-kelulusan="{{ $a->SK_LULUS }}" data-semester="{{ $a->SEMESTER ?? '' }}" data-thn-akademik="{{ $a->THN_AKADEMIK ?? '' }}">{{ \Carbon\Carbon::parse($a->tgl_sidang)->translatedFormat('l, d F Y') }}</span>
                                            @endif
                                        </td>
                                        @php
                                            $displayStatus = getAjuanDisplayStatus($a);
                                        @endphp
                                        <td><span class="badge bg-{{ getStatusColor($displayStatus) }}">{{ $displayStatus }}</span></td>
                                        <td>
                                            <div class="d-flex flex-nowrap align-items-center justify-content-center" style="gap: 6px;">
                                                @php $penilaianBlocked = ($strataView === 'S2' && ($a->STATUS_AJUKAN_PRODI ?? 't') !== 'y') || ($a->status_lulus ?? '') === 'tidak lulus'; @endphp
                                                <button type="button" class="btn btn-sm btn-outline-primary px-3" onclick="document.getElementById('jadwalListTahap2').style.display='none'; document.getElementById('penilaianFormTahap2').style.display='block';" {{ $penilaianBlocked ? 'disabled' : '' }} @if($strataView === 'S2' && ($a->STATUS_AJUKAN_PRODI ?? 't') !== 'y') title="Menunggu TU Prodi Approve" @endif><i class="fas fa-clipboard-check mr-1"></i> Penilaian</button>
                                                @if($strataView === 'S1')
                                                <button type="button" class="btn btn-sm btn-outline-primary px-2" onclick="cetakDaftarHadir({{ $idJudul }}, '{{ $tahapan }}')"><i class="fas fa-print mr-1"></i> Daftar Hadir</button>
                                                @endif
                                                @if(strtolower($tahapan) === 'tahap iv')
                                                <button type="button" class="btn btn-sm btn-outline-primary px-2" onclick="cetakPedomanKetuaSidang({{ $idJudul }}, '{{ $tahapan }}')"><i class="fas fa-book mr-1"></i> PED Ketua Sidang</button>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if(session('auth_user.role') === 'TU Prodi')
                                            @php $canDelete = strtolower(trim((string) $displayStatus)) === 'diproses di tu prodi'; @endphp
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger px-2 py-1"
                                                style="{{ $canDelete ? '' : ' opacity:0.45; cursor:not-allowed;' }}"
                                                @if($canDelete) onclick="hapusJadwal({{ $a->id }}, '{{ $tahapan }}', {{ $idJudul }})" @else disabled title="Hanya bisa dihapus saat Diproses di TU Prodi" @endif>
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>
                                            @else
                                            -
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">Belum ada jadwal</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        </div>
                    </div>

                    {{-- PENILAIAN FORM TAHAP II --}}
                    <div id="penilaianFormTahap2" style="display: none;">
                        @php
                            $tuIp  = isset($ajuan) ? $ajuan->IP : null;
                            $tuQ1  = isset($ajuan) ? $ajuan->JML_JURNAL_Q1 : null;
                            $tuBr1 = isset($ajuan) ? $ajuan->JML_JURNAL_BEREPUTASI1 : null;
                            $tuBr2 = isset($ajuan) ? $ajuan->JML_JURNAL_BEREPUTASI2 : null;
                            $tuRek = isset($ajuan) ? $ajuan->REKOMENDASI_YUDISIUM : null;
                        @endphp
                        <div id="penilaianMainTahap2">
                        <div class="text-muted mb-3" style="font-size: 13px;">
                            Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Penilaian</span> Seminar/Sidang {{ getTahapLabel($tahapan) }}
                        </div>
                        @if($isKppsGateBlocking)
                        <div class="alert alert-warning py-2 px-2 mb-2" style="font-size: 12px;" role="alert">
                            <i class="fas fa-hourglass-half mr-1"></i>{{ $pesanKppsGate }}
                        </div>
                        @endif
                        <form id="penilaianFormTahap2Form" onsubmit="return false">
                            @csrf
                            <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                            <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                            @php
                                $preselectedPenilai2 = '';
                                if (isset($timSidang)) {
                                    if ($isKetuaSidangTim) {
                                        $firstPenilai2 = $timSidang->first(fn($t) => strtolower(trim($t->status_tim_sidang ?? '')) !== 'ketua sidang');
                                        $preselectedPenilai2 = $firstPenilai2->id ?? '';
                                    } else {
                                        $mine2 = $timSidang->first(function ($t) {
                                            return (string)($t->id_user_penilai ?? '') === (string)session('auth_user.id')
                                                && strtolower(trim($t->status_tim_sidang ?? '')) !== 'ketua sidang';
                                        });
                                        $preselectedPenilai2 = $mine2->id ?? '';
                                    }
                                }
                            @endphp
                            <input type="hidden" name="id_tim_sidang" id="selectedTimSidangTahap2" value="{{ $preselectedPenilai2 }}">
                            <input type="hidden" name="no_form" id="selectedNoFormTahap2">
                            <div class="penilaian-toolbar mb-2">
                                <div class="penilaian-filters">
                                    <div class="penilaian-filter-field">
                                        <label class="text-danger mb-0 text-nowrap" for="penilaiTahap2" style="text-decoration: underline; text-decoration-color: red;">Penilai</label>
                                        <div class="penilaian-filter-control">
                                            <select class="form-control border-dark rounded-0 select2-search penilaian-select" id="penilaiTahap2" name="id_user_penilai" onchange="document.getElementById('selectedTimSidangTahap2').value=this.value;document.getElementById('selectedNoFormTahap2').value=document.getElementById('formTahap2').value;clearReferenceRows('penilaianTahap2Body');filterPenilaianTahap2();" {{ !$isKetuaSidangTim && in_array(session('auth_user.role'), ['Pembimbing', 'Penguji']) ? 'disabled' : '' }}>
                                                <option value="">Pilih Penilai</option>
                                                @if(isset($timSidang) && $timSidang->count() > 0)
                                                    {{-- Penilai biasa dulu; Ketua Sidang diletakkan paling bawah --}}
                                                    @foreach($timSidang as $tim)
                                                        @if(strtolower(trim($tim->status_tim_sidang ?? '')) === 'ketua sidang') @continue @endif
                                                        <option value="{{ $tim->id }}" data-user-id="{{ $tim->id_user_penilai }}" {{ (string)$tim->id === (string)$preselectedPenilai2 ? 'selected' : '' }} data-keterangan="{{ $tim->keterangan ?? $tim->status_tim_sidang }}">{{ trim(($tim->Nama . ((($ket = trim((string)($tim->keterangan ?? $tim->status_tim_sidang ?? ''))) !== '') ? ' - '.$ket : ''))) }}</option>
                                                    @endforeach
                                                    @if($isTuProdiAtauAdmin || $isKetuaSidangTim)
                                                        @foreach($timSidang as $tim)
                                                            @if(strtolower(trim($tim->status_tim_sidang ?? '')) !== 'ketua sidang') @continue @endif
                                                            <option value="{{ $tim->id }}" data-user-id="{{ $tim->id_user_penilai }}" {{ (string)$tim->id === (string)$preselectedPenilai2 ? 'selected' : '' }} data-keterangan="{{ $tim->keterangan ?? $tim->status_tim_sidang }}">{{ trim(($tim->Nama . ((($ket = trim((string)($tim->keterangan ?? $tim->status_tim_sidang ?? ''))) !== '') ? ' - '.$ket : ''))) }}</option>
                                                        @endforeach
                                                    @endif
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="penilaian-filter-field penilaian-filter-field--sm">
                                        <label class="text-danger mb-0 text-nowrap" for="formTahap2" style="text-decoration: underline; text-decoration-color: red;">Form</label>
                                        <div class="penilaian-filter-control">
                                            <select class="form-control border-dark rounded-0 select2-search penilaian-select" id="formTahap2" name="no_form_display" onchange="filterPenilaianTahap2(); document.getElementById('selectedNoFormTahap2').value = this.value">
                                                <option value="">Pilih Form</option>
                                                @if(isset($pointPenilaian) && $pointPenilaian->count() > 0)
                                                    @foreach($pointPenilaian as $form)
                                                        <option value="{{ $form->no_form }}">{{ $form->no_form }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap ml-auto">
                                    @if(strtolower($tahapan) === 'tesis ii')
                                    <button type="button" id="publikasiBtn" class="btn btn-sm btn-outline-primary" onclick="openPublikasiForm()" {{ !$isTuProdiAtauAdmin ? 'disabled' : '' }} title="{{ !$isTuProdiAtauAdmin ? 'Hanya TU Prodi/Admin yang dapat mengisi' : 'Input Status Publikasi' }}"><i class="fas fa-file-alt mr-1"></i> Publikasi</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary ml-1" onclick="cetakForm()"><i class="fas fa-print mr-1"></i> Cetak Penilaian</button>
                                    @if(trim((string) ($kodeProdi ?? '')) !== '121' && !in_array(strtolower(trim((string) ($tahapan ?? ''))), ['penelitian i', 'penelitian ii', 'penelitian iii', 'penelitian iv'], true))
                                    <button type="button" class="btn btn-sm btn-outline-primary ml-1" onclick="cetakBeritaAcara()"><i class="fas fa-file-signature mr-1"></i> BA Sidang</button>
                                    @endif
                                    @elseif(in_array(strtolower(trim((string) ($tahapan ?? ''))), ['penelitian i', 'penelitian ii', 'penelitian iii', 'penelitian iv'], true))
                                    @php
                                        $canEditLuaran = $isTuProdiAtauAdmin || in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang'], true);
                                    @endphp
                                    <button type="button" id="luaranPenelitianBtn" class="btn btn-sm btn-outline-primary" onclick="openLuaranPenelitianForm()" {{ !$canEditLuaran ? 'disabled' : '' }} title="{{ !$canEditLuaran ? 'Tidak memiliki akses mengisi Luaran Penelitian' : 'Input Luaran ' . $tahapan }}"><i class="fas fa-tasks mr-1"></i> Luaran Penelitian</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary ml-1" onclick="cetakForm()"><i class="fas fa-print mr-1"></i> Cetak Penilaian</button>
                                    @else
                                    @if(strtolower(trim((string) ($tahapan ?? ''))) === 'sidang doktor')
                                    @php
                                        $canEditPubDoktor = $isTuProdiAtauAdmin || in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang'], true);
                                    @endphp
                                    <button type="button" id="publikasiCapaianDoktorBtn" class="btn btn-sm btn-outline-primary mr-1" onclick="openPublikasiCapaianDoktorForm()" {{ !$canEditPubDoktor ? 'disabled' : '' }} title="{{ !$canEditPubDoktor ? 'Tidak memiliki akses mengisi Publikasi dan Capaian Akademik' : 'Input Publikasi dan Capaian Akademik' }}"><i class="fas fa-book mr-1"></i> Publikasi dan Capaian Akademik</button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="cetakForm()"><i class="fas fa-print mr-1"></i> Cetak Penilaian</button>
                                    @if(trim((string) ($kodeProdi ?? '')) !== '121' && !in_array(strtolower(trim((string) ($tahapan ?? ''))), ['penelitian i', 'penelitian ii', 'penelitian iii', 'penelitian iv'], true))
                                    <button type="button" class="btn btn-sm btn-outline-primary ml-1" onclick="cetakBeritaAcara()"><i class="fas fa-file-signature mr-1"></i> BA Sidang</button>
                                    @endif
                                    @endif
                                    @if(strtolower($tahapan) === 'tahap iv')
                                    <button type="button" id="akademikBtn" class="btn btn-sm btn-outline-primary ml-1" onclick="openAkademikForm()" {{ session('auth_user.role') !== 'TU Prodi' ? 'disabled' : '' }} title="{{ session('auth_user.role') !== 'TU Prodi' ? 'Hanya TU Prodi yang dapat mengisi' : '' }}"><i class="fas fa-graduation-cap mr-1"></i> Capaian Akademik</button>
                                    @endif
                                </div>
                            </div>
                            @if(strtolower($tahapan) === 'tahap iv')
                            <div class="mb-2 p-2 border" style="font-size: 12px; background: #f8fafc;">
                                <span class="text-danger mr-2" style="text-decoration: underline; text-decoration-color: red;">Capaian Akademik:</span>
                                IP: <b id="tuValIp">{{ $tuIp ?? '-' }}</b>
                                <span class="ml-2">Jml Jurnal Q1: <b id="tuValQ1">{{ $tuQ1 ?? '-' }}</b></span>
                                <span class="ml-2">Jml Jurnal Bereputasi 1: <b id="tuValBr1">{{ $tuBr1 ?? '-' }}</b></span>
                                <span class="ml-2">Jml Jurnal Bereputasi 2: <b id="tuValBr2">{{ $tuBr2 ?? '-' }}</b></span>
                                <span class="ml-2">Rekomendasi Yudisium: <b id="tuValRek">{{ $tuRek ?? '-' }}</b></span>
                            </div>
                            @endif
                            {{-- REPORT TABLE --}}
                            <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center">
                                <thead style="background-color: #6998d3; color: white;">
                                    <tr>
                                        <th style="width: 6%;">No</th>
                                        <th style="width: 24%;">Parameter Penilaian</th>
                                        @if($showKeterangan)
                                        <th class="col-ket-reguler" style="width: 22%;">Keterangan</th>
                                        @endif
                                        @if($showBobot)
                                        <th class="col-bobot-reguler" style="width: 10%;">Bobot (dalam %)</th>
                                        @endif
                                        @php
                                            $isUjianKonfirmasiS3 = strtolower(trim((string) ($tahapan ?? ''))) === 'ujian konfirmasi';
                                            $nilaiMaxS3 = $isUjianKonfirmasiS3 ? 4 : 5;
                                            $nilaiHeader = $isUjianKonfirmasiS3 ? 'Nilai (Range 1 - 4)' : 'Nilai (Range 1 - 5)';
                                            if ($isProdi123) {
                                                $nilaiHeader = 'Nilai Huruf';
                                            } elseif ($isProdi124) {
                                                $nilaiHeader = 'Nilai (Range 1 - 100)';
                                            }
                                            $colCount = 4 + ($showKeterangan ? 1 : 0) + ($showBobot ? 1 : 0) + ($isProdi123 ? 1 : 0);
                                        @endphp
                                        <th class="col-nilai-reguler" style="width: 12%;">{{ $nilaiHeader }}</th>
                                        @if($isProdi123)
                                        <th style="width: 10%;">Status Lulus</th>
                                        @endif
                                        @if($isProdi125S1)
                                        <th class="col-cek-makalah" style="width: 14%; display: none;">Cek Makalah</th>
                                        @endif
                                        <th style="width: {{ $isProdi123 ? '40%' : '25%' }};">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody id="penilaianTahap2Body">
                                    <tr id="penilaianTahap2EmptyRow" style="background-color: #dbe5f1;">
                                        <td colspan="{{ $colCount }}" class="text-center text-muted">{{ $isKetuaSidangTim ? 'Pilih Penilai dan Form untuk melihat nilai penilai (hanya lihat), lalu pilih Status Kelulusan & Kunci Nilai.' : 'Pilih Form untuk melihat parameter penilaian' }}</td>
                                    </tr>
                                    @if(isset($allPointPenilaian) && $allPointPenilaian->count() > 0)
                                        @php $rowNum = 0; @endphp
                                        @foreach($allPointPenilaian as $point)
                                            @php
                                                $existingRecords = (isset($penilaian) && $penilaian->count() > 0) ? $penilaian->where('id_penilaian', $point->id) : collect();
                                            @endphp
                                            @unless($penilaianSelesai && ! $isNilaiTerkunci)
                                            @php $rowNum++; @endphp
                                             <tr style="background-color: {{ $rowNum % 2 == 0 ? '#e9eef6' : '#dbe5f1' }}; display: none;" class="penilaian-tahap2-row" data-id-penilai="" data-no-form="{{ $point->no_form }}" data-point-id="{{ $point->id }}" data-status-catatan="{{ $point->status_catatan }}" data-bobot="{{ $point->bobot ?? '' }}">
                                                <td>{{ $rowNum }}</td>
                                                <td><span class="text-danger text-decoration-underline">{{ $point->penilaian }}</span></td>
                                                @if($showKeterangan)
                                                <td class="text-left col-ket-reguler"><span class="text-muted" style="font-size: 13px;">{{ $point->keterangan ?? '-' }}</span></td>
                                                @endif
                                                @if($showBobot)
                                                <td class="text-center col-bobot-reguler">{{ $point->bobot ?? '-' }}</td>
                                                @endif
                                                <td class="col-nilai-reguler">
                                                    <input type="number" name="penilaian[{{ $rowNum }}][id_penilaian]" value="{{ $point->id }}" hidden>
                                                    @if($isProdi123)
                                                        <select name="penilaian[{{ $rowNum }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            <option value="A">A</option>
                                                            <option value="AB">AB</option>
                                                            <option value="B">B</option>
                                                            <option value="BC">BC</option>
                                                            <option value="C">C</option>
                                                            <option value="D">D</option>
                                                        </select>
                                                    @elseif($isProdi124)
                                                        <input type="number" inputmode="decimal" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" name="penilaian[{{ $rowNum }}][nilai]" value="" min="1" max="100" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                    @elseif($isProdi121)
                                                        <select name="penilaian[{{ $rowNum }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::SKALA_121 as $optVal => $optLabel)
                                                                <option value="{{ $optVal }}">{{ $optLabel }}</option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="text" inputmode="decimal" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" name="penilaian[{{ $rowNum }}][nilai]" value="" min="1" max="{{ $nilaiMaxS3 ?? 5 }}" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                    @endif
                                                </td>
                                                @if($isProdi123)
                                                <td>
                                                    <select name="penilaian[{{ $rowNum }}][status_lulus]" class="form-control form-control-sm status-lulus-input" style="width: 100px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                        <option value="">Pilih</option>
                                                        <option value="LULUS">LULUS</option>
                                                        <option value="TIDAK LULUS">TIDAK LULUS</option>
                                                    </select>
                                                </td>
                                                @endif
                                                @if($isProdi125S1)
                                                <td class="col-cek-makalah text-center align-middle" style="display: none;">
                                                    <input type="checkbox" class="cek-makalah-input" name="penilaian[{{ $rowNum }}][cek_makalah]" value="y" style="width: 16px; height: 16px; cursor: pointer;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                </td>
                                                @endif
                                                <td>
                                                    <textarea class="form-control form-control-sm catatan-input" name="penilaian[{{ $rowNum }}][catatan]" rows="2" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}></textarea>
                                                </td>
                                            </tr>
                                            @endunless
                                            @foreach($existingRecords as $existing)
                                                @php $rowNum++; @endphp
                                                <tr style="background-color: {{ $rowNum % 2 == 0 ? '#e9eef6' : '#dbe5f1' }}; display: none;" class="penilaian-tahap2-row" data-id-penilai="{{ $existing->id_tim_sidang }}" data-no-form="{{ $point->no_form }}" data-point-id="{{ $point->id }}" data-status-catatan="{{ $point->status_catatan }}" data-bobot="{{ $point->bobot ?? '' }}" data-nilai-huruf="{{ strtoupper(trim((string) $existing->getAttribute('NILAI_HURUF'))) }}" data-status-lulus-row="{{ strtoupper(trim((string) $existing->getAttribute('STATUS_LULUS'))) }}">
                                                    <td>{{ $rowNum }}</td>
                                                    <td><span class="text-danger text-decoration-underline">{{ $point->penilaian }}</span></td>
                                                    @if($showKeterangan)
                                                    <td class="text-left col-ket-reguler"><span class="text-muted" style="font-size: 13px;">{{ $point->keterangan ?? '-' }}</span></td>
                                                    @endif
                                                    @if($showBobot)
                                                    <td class="text-center col-bobot-reguler">{{ $point->bobot ?? '-' }}</td>
                                                    @endif
                                                    <td class="col-nilai-reguler">
                                                        <input type="number" name="penilaian[{{ $rowNum }}][id_penilaian]" value="{{ $point->id }}" hidden>
                                                        @if($isProdi123)
                                                        @php $existingHuruf = strtoupper(trim((string) $existing->getAttribute('NILAI_HURUF'))); @endphp
                                                        <select name="penilaian[{{ $rowNum }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            <option value="A" {{ $existingHuruf === 'A' ? 'selected' : '' }}>A</option>
                                                            <option value="AB" {{ $existingHuruf === 'AB' ? 'selected' : '' }}>AB</option>
                                                            <option value="B" {{ $existingHuruf === 'B' ? 'selected' : '' }}>B</option>
                                                            <option value="BC" {{ $existingHuruf === 'BC' ? 'selected' : '' }}>BC</option>
                                                            <option value="C" {{ $existingHuruf === 'C' ? 'selected' : '' }}>C</option>
                                                            <option value="D" {{ $existingHuruf === 'D' ? 'selected' : '' }}>D</option>
                                                        </select>
                                                    @elseif($isProdi124)
                                                        <input type="number" inputmode="decimal" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" name="penilaian[{{ $rowNum }}][nilai]" value="{{ $existing->Nilai === null ? '' : (float) $existing->Nilai }}" min="1" max="100" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                    @elseif($isProdi121)
                                                        @php $existing121 = $existing->Nilai === null ? '' : (string) (float) str_replace(',', '.', (string) $existing->Nilai); @endphp
                                                        <select name="penilaian[{{ $rowNum }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::SKALA_121 as $optVal => $optLabel)
                                                                <option value="{{ $optVal }}" {{ (string) $existing121 === (string) $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="text" inputmode="decimal" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" name="penilaian[{{ $rowNum }}][nilai]" value="{{ str_replace('.', ',', (string) $existing->Nilai) }}" min="1" max="{{ $nilaiMaxS3 ?? 5 }}" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                    @endif
                                                    </td>
                                                    @if($isProdi123)
                                                    @php $existingStatus = strtoupper(trim((string) $existing->getAttribute('STATUS_LULUS'))); @endphp
                                                    <td>
                                                        <select name="penilaian[{{ $rowNum }}][status_lulus]" class="form-control form-control-sm status-lulus-input" style="width: 100px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            <option value="LULUS" {{ $existingStatus === 'LULUS' ? 'selected' : '' }}>LULUS</option>
                                                            <option value="TIDAK LULUS" {{ $existingStatus === 'TIDAK LULUS' ? 'selected' : '' }}>TIDAK LULUS</option>
                                                        </select>
                                                    </td>
                                                    @endif
                                                    @if($isProdi125S1)
                                                    @php $cekMakalahExisting = strtoupper(trim((string) ($existing->CEK_MAKALAH ?? $existing->cek_makalah ?? ''))); @endphp
                                                    <td class="col-cek-makalah text-center align-middle" style="display: none;">
                                                        <input type="checkbox" class="cek-makalah-input" name="penilaian[{{ $rowNum }}][cek_makalah]" value="y" style="width: 16px; height: 16px; cursor: pointer;" {{ in_array($cekMakalahExisting, ['Y', '1'], true) ? 'checked' : '' }} {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                    </td>
                                                    @endif
                                                    <td>
                                                        <textarea class="form-control form-control-sm catatan-input" name="penilaian[{{ $rowNum }}][catatan]" rows="2" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>{{ $existing->catatan }}</textarea>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            </div>
                            {{-- STATUS KELULUSAN --}}
                            @php
                                // Status kelulusan di t_ajuan_sidang bisa kosong meskipun status
                                // per baris penilaian sudah tersimpan. Pakai status baris sbg fallback
                                // supaya dropdown tidak tampil "Pilih Status" lagi.
                                $statusAjuanTahap2 = strtolower(trim((string) ($ajuan->status_lulus ?? '')));
                                // STATUS_LULUS di t_ajuan_sidang kadang berisi status pengajuan
                                // (mis. "diajukan"), bukan status kelulusan — jangan dipakai.
                                if (! in_array($statusAjuanTahap2, ['lulus', 'tidak lulus'], true)) {
                                    $statusAjuanTahap2 = '';
                                }
                                $statusBarisFallback = '';
                                if (isset($penilaian)) {
                                    foreach ($penilaian as $pl) {
                                        $sRow = strtoupper(trim((string) $pl->getAttribute('STATUS_LULUS')));
                                        if ($sRow === 'LULUS' || $sRow === 'TIDAK LULUS') {
                                            $statusBarisFallback = strtolower($sRow);
                                            break;
                                        }
                                    }
                                }
                                $statusKelulusanTahap2 = $statusAjuanTahap2 ?: $statusBarisFallback;
                            @endphp
                            <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                                <div class="d-flex align-items-start flex-wrap" style="gap: 14px;">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" onclick="document.getElementById('penilaianFormTahap2').style.display='none'; document.getElementById('jadwalListTahap2').style.display='block';"><i class="fas fa-arrow-left mr-1"></i> Kembali</button>
                                    <div class="d-flex flex-column" style="gap: 8px;">
                                        @if($isProdi123 && !in_array(session('auth_user.role'), ['FS']))
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                            <span class="font-weight-bold" style="font-size: 13px; min-width: 118px;">Nilai</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="nilaiHurufTahap2" style="width: 340px; max-width: 100%;" @if($strataView === 'S2' && !$canEditS2Status) disabled @endif>
                                                <option value="">Pilih Nilai</option>
                                                @foreach($nilaiHurufOptions as $nh)
                                                    <option value="{{ $nh }}" {{ $ajuanNilaiHuruf === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @elseif($isProdi125 && !in_array(session('auth_user.role'), ['FS']))
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                            <span class="font-weight-bold" style="font-size: 13px; min-width: 135px;">IP</span>
                                            <input type="number" step="0.01" min="0" max="4" class="form-control form-control-sm border-dark rounded-0" id="ip125Tahap2" value="{{ $ajuanIp }}" placeholder="0.00" style="width: 160px; max-width: 100%;" @if($strataView === 'S2' && !$canEditS2Status) disabled @endif>
                                            <small class="text-muted">*IP sebelum ujian sidang</small>
                                        </div>
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                            <span class="font-weight-bold" style="font-size: 13px; min-width: 135px;">Nilai Tugas Akhir</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="nilaiTa125Tahap2" style="width: 340px; max-width: 100%;" @if($strataView === 'S2' && !$canEditS2Status) disabled @endif>
                                                <option value="">Pilih Nilai</option>
                                                @foreach($nilaiHurufOptions as $nh)
                                                    <option value="{{ $nh }}" {{ $ajuanNilaiHuruf === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                            <span class="font-weight-bold" style="font-size: 13px; min-width: 135px;">Nilai Ujian Sarjana</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="nilaiUs125Tahap2" style="width: 340px; max-width: 100%;" @if($strataView === 'S2' && !$canEditS2Status) disabled @endif>
                                                <option value="">Pilih Nilai</option>
                                                @foreach($nilaiHurufOptions as $nh)
                                                    <option value="{{ $nh }}" {{ $ajuanNilaiHuruf2 === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endif
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                            <span class="font-weight-bold" style="font-size: 13px; min-width: {{ $isProdi125 ? '135px' : '118px' }};">Status Kelulusan</span>
                                            @if(!in_array(session('auth_user.role'), ['FS']))
                                            <select class="form-control form-control-sm border-dark rounded-0" id="statusLulusTahap2" style="width: 340px; max-width: 100%;" @if(($strataView === 'S2' && !$canEditS2Status) || !$isTuProdiAtauAdmin) disabled @endif>
                                        <option value="">Pilih Status</option>
                                        @if($isProdi123)
                                            <option value="LULUS" {{ strtolower(trim((string) ($strataView === 'S2' ? $statusKelulusanS2 : $statusKelulusanTahap2))) === 'lulus' ? 'selected' : '' }}>LULUS</option>
                                            <option value="TIDAK LULUS" {{ strtolower(trim((string) ($strataView === 'S2' ? $statusKelulusanS2 : $statusKelulusanTahap2))) === 'tidak lulus' ? 'selected' : '' }}>TIDAK LULUS</option>
                                        @elseif($strataView === 'S2' && strtolower(trim($tahapan)) === 'tesis i')
                                            <option value="LULUS" {{ in_array(strtolower(trim((string) $statusKelulusanS2)), ['lulus', 'lulus sidang magister'], true) ? 'selected' : '' }}>LULUS</option>
                                            <option value="TIDAK LULUS" {{ in_array(strtolower(trim((string) $statusKelulusanS2)), ['tidak lulus', 'tidak lulus sidang magister'], true) ? 'selected' : '' }}>TIDAK LULUS</option>
                                        @elseif($strataView === 'S2')
                                            <option value="Lulus Sidang Magister" {{ in_array(strtolower(trim((string) $statusKelulusanS2)), ['lulus sidang magister', 'lulus'], true) ? 'selected' : '' }}>LULUS Sidang Magister</option>
                                            <option value="Tidak Lulus Sidang Magister" {{ in_array(strtolower(trim((string) $statusKelulusanS2)), ['tidak lulus sidang magister', 'tidak lulus'], true) ? 'selected' : '' }}>TIDAK LULUS Sidang Magister</option>
                                        @elseif($strataView === 'S1' || in_array(strtolower($tahapan), ['tahap iii', 'tahap iv', 'sk i', 'sk ii', 'sk iii', 'sk iv', 'ts1', 'ts2', 'tesis i', 'tesis ii']))
                                            <option value="lulus" {{ (isset($ajuan) && strtolower($ajuan->status_lulus ?? '') === 'lulus') ? 'selected' : '' }}>{{ $strataView === 'S1' ? 'LULUS' : 'Lulus' }}</option>
                                            <option value="tidak lulus" {{ (isset($ajuan) && strtolower($ajuan->status_lulus ?? '') === 'tidak lulus') ? 'selected' : '' }}>{{ $strataView === 'S1' ? 'TIDAK LULUS' : 'Tidak Lulus' }}</option>
                                        @elseif(in_array(strtolower(trim((string) $tahapan)), ['penelitian i', 'penelitian ii', 'penelitian iii', 'penelitian iv'], true))
                                            <option value="Lulus/Pass" {{ (isset($ajuan) && in_array(strtolower(trim((string) ($ajuan->status_lulus ?? ''))), ['lulus/pass', 'lulus'], true)) ? 'selected' : '' }}>Lulus/Pass</option>
                                            <option value="Belum Lulus/Fail" {{ (isset($ajuan) && in_array(strtolower(trim((string) ($ajuan->status_lulus ?? ''))), ['belum lulus/fail', 'belum lulus', 'tidak lulus'], true)) ? 'selected' : '' }}>Belum Lulus/Fail</option>
                                        @elseif(strtolower(trim((string) $tahapan)) === 'sidang doktor')
                                            <option value="LULUS" {{ (isset($ajuan) && strtolower(trim((string) ($ajuan->status_lulus ?? ''))) === 'lulus') ? 'selected' : '' }}>LULUS</option>
                                            <option value="TIDAK LULUS" {{ (isset($ajuan) && strtolower(trim((string) ($ajuan->status_lulus ?? ''))) === 'tidak lulus') ? 'selected' : '' }}>TIDAK LULUS</option>
                                        @else
                                            <option value="Layak tanpa perbaikan" {{ (isset($ajuan) && $ajuan->status_lulus === 'Layak tanpa perbaikan') ? 'selected' : '' }}>1. Layak tanpa perbaikan</option>
                                            <option value="Layak dengan perbaikan minor tanpa harus dibaca kembali" {{ (isset($ajuan) && $ajuan->status_lulus === 'Layak dengan perbaikan minor tanpa harus dibaca kembali') ? 'selected' : '' }}>2. Layak dengan perbaikan minor tanpa harus dibaca kembali</option>
                                            <option value="Layak dengan perbaikan minor dan perbaikan harus dibaca kembali" {{ (isset($ajuan) && $ajuan->status_lulus === 'Layak dengan perbaikan minor dan perbaikan harus dibaca kembali') ? 'selected' : '' }}>3. Layak dengan perbaikan minor dan perbaikan harus dibaca kembali</option>
                                            <option value="Layak dengan perbaikan major (substansial)" {{ (isset($ajuan) && $ajuan->status_lulus === 'Layak dengan perbaikan major (substansial)') ? 'selected' : '' }}>4. Layak dengan perbaikan major (substansial)</option>
                                            <option value="Tidak layak" {{ (isset($ajuan) && $ajuan->status_lulus === 'Tidak layak') ? 'selected' : '' }}>5. Tidak layak</option>
                                        @endif
                                    </select>
                                    @else
                            <span class="badge bg-{{ getStatusColor(getAjuanDisplayStatus($ajuan)) }}">{{ getAjuanDisplayStatus($ajuan) }}</span>
                                    @endif
                                        </div>
                                        @if(strtolower(trim((string) ($tahapan ?? ''))) === 'sidang doktor' && !in_array(session('auth_user.role'), ['FS']))
                                        <div class="d-flex align-items-center flex-wrap mt-2" id="statusPenelaahanTahap2Wrap" style="gap: 10px; display: none !important;">
                                            <span class="font-weight-bold" style="font-size: 13px; min-width: {{ $isProdi125 ? '135px' : '118px' }};">Status Penelaahan</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="statusPenelaahanTahap2" style="width: 340px; max-width: 100%;" {{ !$isTuProdiAtauAdmin ? 'disabled' : '' }}>
                                                <option value="">Pilih Status Penelaahan</option>
                                                <option value="Layak tanpa perbaikan" {{ ($ajuan->STATUS_PENELAAHAN ?? $ajuan->status_penelaahan ?? '') === 'Layak tanpa perbaikan' ? 'selected' : '' }}>1. Layak tanpa perbaikan</option>
                                                <option value="Layak dengan perbaikan minor (teknis): tidak perlu ditelaah kembali" {{ ($ajuan->STATUS_PENELAAHAN ?? $ajuan->status_penelaahan ?? '') === 'Layak dengan perbaikan minor (teknis): tidak perlu ditelaah kembali' ? 'selected' : '' }}>2. Layak dengan perbaikan minor (teknis): tidak perlu ditelaah kembali</option>
                                                <option value="Layak dengan perbaikan major (substansial): perbaikan harus ditelaah kembali" {{ ($ajuan->STATUS_PENELAAHAN ?? $ajuan->status_penelaahan ?? '') === 'Layak dengan perbaikan major (substansial): perbaikan harus ditelaah kembali' ? 'selected' : '' }}>3. Layak dengan perbaikan major (substansial): perbaikan harus ditelaah kembali</option>
                                                <option value="Tidak layak: perlu ditulis ulang dan diajukan kembali untuk penelaahan" {{ ($ajuan->STATUS_PENELAAHAN ?? $ajuan->status_penelaahan ?? '') === 'Tidak layak: perlu ditulis ulang dan diajukan kembali untuk penelaahan' ? 'selected' : '' }}>4. Tidak layak: perlu ditulis ulang dan diajukan kembali untuk penelaahan</option>
                                            </select>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @unless($isProdi123)
                                <div class="d-flex align-items-center flex-wrap" id="nilaiRataRataTahap2Wrap" style="gap: 10px;">
                                    <span class="font-weight-bold" style="font-size: 13px;">Nilai Rata-rata</span>
                                    <input type="text" id="nilaiRataRataTahap2" class="form-control form-control-sm border-dark rounded-0 text-center font-weight-bold bg-light" style="width: 90px;" value="-" readonly {{ (!$isTuProdiAtauAdmin && !$isKetuaSidangTim) ? 'disabled' : '' }}>
                                </div>
                                @endunless
                                {{-- Kunci Nilai: Ketua Sidang selalu tampil; Admin
                                     tampil (untuk koreksi); TU Prodi hanya tampil saat
                                     penilai terpilih = Ketua Sidang (data-lock-gate);
                                     Pembimbing/Penguji tanpa tombol, hanya badge saat
                                     terkunci; FS tidak ada tombol. --}}
                                @if(!in_array(session('auth_user.role'), ['FS']))
                                <div class="d-flex align-items-center">
                                    @if($isNilaiTerkunciUi && ! $isTuProdiAtauAdmin)
                                    <span class="badge bg-success mr-2 px-2 py-1" style="font-size: 12px;"><i class="fas fa-lock mr-1"></i> Nilai Terkunci</span>
                                    @endif
                                    @if(($isKetuaSidangTim && $strataView === 'S2') || ($isTuProdiAtauAdmin && $strataView === 'S2'))
                                    {{-- S2 TU Prodi / Ketua Sidang: Kunci Nilai muncul saat Ketua Sidang dipilih (via syncLockNilaiGate), Simpan untuk penilai lain --}}
                                    <span class="lock-nilai-wrap" id="lockNilaiTahap2BtnWrap" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" data-template='<div class="tooltip lock-nilai-tooltip" role="tooltip"><div class="tooltip-inner text-left">{0}</div></div>' tabindex="0" title="Kunci Nilai"><button type="button" id="lockNilaiTahap2Btn" class="btn btn-sm btn-success mr-2 px-3" onclick="lockNilai('{{ $tahapan }}', 'penilaianTahap2Body', 'statusLulusTahap2', 'lockNilaiTahap2Btn')" {{ ($isKppsGateBlocking || $isNilaiTerkunciUi) ? 'disabled' : '' }} title="{{ $isKppsGateBlocking ? e($pesanKppsGate) : 'Kunci Nilai' }}" data-lock-gate="1" style="display:none;"><i class="fas fa-lock mr-1"></i> Kunci Nilai</button></span>
                                    <button type="button" id="savePenilaianTahap2Btn" class="btn btn-sm btn-primary px-3" onclick="savePenilaianTahap2()" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}><i class="fas fa-save mr-1"></i> Simpan</button>
                                    @elseif($isTuProdiAtauAdmin || $isKetuaSidangTim)
                                    <span class="lock-nilai-wrap" id="lockNilaiTahap2BtnWrap" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" data-template='<div class="tooltip lock-nilai-tooltip" role="tooltip"><div class="tooltip-inner text-left">{0}</div></div>' tabindex="0" title="Kunci Nilai"><button type="button" id="lockNilaiTahap2Btn" class="btn btn-sm btn-success mr-2 px-3" onclick="lockNilai('{{ $tahapan }}', 'penilaianTahap2Body', 'statusLulusTahap2', 'lockNilaiTahap2Btn')" {{ ($isKppsGateBlocking || $isNilaiTerkunciUi) ? 'disabled' : '' }} title="{{ $isKppsGateBlocking ? e($pesanKppsGate) : 'Kunci Nilai' }}" @if($isGateLockNilai) data-lock-gate="1" style="display:none;" @endif><i class="fas fa-lock mr-1"></i> Kunci Nilai</button></span>
                                    <button type="button" id="saveStatusKetuaTahap2Btn" class="btn btn-sm btn-outline-secondary px-3" style="display:none;" onclick="saveStatusLulusTahap2()"><i class="fas fa-save mr-1"></i> Simpan Status</button>
                                    <button type="button" id="savePenilaianTahap2Btn" class="btn btn-sm btn-primary px-3" onclick="savePenilaianTahap2()" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}><i class="fas fa-save mr-1"></i> Simpan</button>
                                    @else
                                    <button type="button" id="savePenilaianTahap2Btn" class="btn btn-sm btn-primary px-3" onclick="savePenilaianTahap2()" @if($isNilaiTerkunciUi || $isKppsGateBlocking) disabled @endif @if($isKppsGateBlocking) title="{{ $pesanKppsGate }}" @endif><i class="fas fa-save mr-1"></i> Simpan</button>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </form>
                        </div> {{-- /penilaianMainTahap2 --}}

                        @if(strtolower($tahapan) === 'tahap iv')
                        {{-- FORM CAPAIAN AKADEMIK (INLINE, BUKAN MODAL) --}}
                        <div id="akademikForm" style="display: none;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="text-muted" style="font-size: 13px; font-weight: bold;">
                                    Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Capaian Akademik</span>
                                </div>
                            </div>
                            <form id="akademikFormForm" onsubmit="event.preventDefault(); saveTuProdiInput()">
                                @csrf
                                <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                                <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group row align-items-center mb-3 px-1">
                                            <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Indeks prestasi kumulatif (IP)</label>
                                            <div class="col-sm-8 px-2">
                                                <input type="number" step="0.01" class="form-control form-control-sm border-dark rounded-0" name="ip" id="tuIp" value="{{ $tuIp ?? '' }}" placeholder="Isi IP" {{ session('auth_user.role') !== 'TU Prodi' ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group row align-items-center mb-3 px-1">
                                            <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Jumlah publikasi ilmiah (jurnal bereputasi)</label>
                                            <div class="col-sm-5 px-2">
                                                <input type="number" min="0" class="form-control form-control-sm border-dark rounded-0" name="jml_jurnal_q1" id="tuQ1" value="{{ $tuQ1 ?? '' }}" placeholder="Isi jumlah" {{ session('auth_user.role') !== 'TU Prodi' ? 'disabled' : '' }}>
                                            </div>
                                            <div class="col-sm-3 px-2" style="font-size: 13px;">jurnal Q1 (Published)</div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group row align-items-center mb-3 px-1">
                                            <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Jumlah publikasi ilmiah (selain jurnal bereputasi)</label>
                                            <div class="col-sm-8 px-2">
                                                <input type="number" min="0" class="form-control form-control-sm border-dark rounded-0" name="jml_jurnal_bereputasi1" id="tuBr1" value="{{ $tuBr1 ?? '' }}" placeholder="Isi jumlah" {{ session('auth_user.role') !== 'TU Prodi' ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group row align-items-center mb-3 px-1">
                                            <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Jumlah publikasi ilmiah (selain jurnal bereputasi)</label>
                                            <div class="col-sm-8 px-2">
                                                <input type="number" min="0" class="form-control form-control-sm border-dark rounded-0" name="jml_jurnal_bereputasi2" id="tuBr2" value="{{ $tuBr2 ?? '' }}" placeholder="Isi jumlah" {{ session('auth_user.role') !== 'TU Prodi' ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group row align-items-center mb-3 px-1">
                                            <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Rekomendasi Yudisium</label>
                                            <div class="col-sm-8 px-2">
                                                <textarea class="form-control form-control-sm border-dark rounded-0" name="rekomendasi_yudisium" id="tuRek" rows="3" placeholder="Isi rekomendasi" {{ session('auth_user.role') !== 'TU Prodi' ? 'disabled' : '' }}>{{ $tuRek ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 d-flex justify-content-end align-items-center" style="gap: 10px;">
                                    <button type="button" class="btn btn-danger px-4 py-1" style="font-size: 14px; border-radius: 4px; color: #fff;" onclick="closeAkademikForm()">Batal</button>
                                    <button type="button" class="btn btn-dark px-4 py-1" style="font-size: 14px; border-radius: 4px; color: #fff;" onclick="saveTuProdiInput()" {{ session('auth_user.role') !== 'TU Prodi' ? 'disabled' : '' }}>Simpan</button>
                                </div>
                            </form>
                        </div>
                        @endif

                        @if(strtolower($tahapan) === 'tesis ii')
                        {{-- FORM PUBLIKASI (INLINE) --}}
                        <div id="publikasiForm" style="display: none;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="text-muted" style="font-size: 13px; font-weight: bold;">
                                    Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Publikasi</span>
                                </div>
                            </div>
                            <form id="publikasiFormForm" onsubmit="event.preventDefault(); savePublikasiForm()">
                                @csrf
                                <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                                <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm mb-3 w-100" style="width: 100%; table-layout: fixed;">
                                        <thead style="background-color: #6998d3; color: white;">
                                            <tr>
                                                <th style="width: 60px;" class="text-center">No</th>
                                                <th>Publikasi</th>
                                                <th style="width: 140px;" class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">1</td>
                                                <td>Submitt</td>
                                                <td class="text-center"><input type="checkbox" id="pub_submitt" value="y"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">2</td>
                                                <td>Under Review</td>
                                                <td class="text-center"><input type="checkbox" id="pub_under_review" value="y"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">3</td>
                                                <td>Publish</td>
                                                <td class="text-center"><input type="checkbox" id="pub_publish" value="y"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-2 d-flex justify-content-end align-items-center" style="gap: 10px;">
                                    <button type="button" class="btn btn-secondary px-4 py-1" style="font-size: 14px; border-radius: 4px;" onclick="closePublikasiForm()">Batal</button>
                                    <button type="button" class="btn btn-primary px-4 py-1" style="font-size: 14px; border-radius: 4px;" onclick="savePublikasiForm()"><i class="fas fa-save mr-1"></i> Simpan</button>
                                </div>
                            </form>
                        </div>
                        @endif

                        @if(in_array(strtolower(trim((string) ($tahapan ?? ''))), ['penelitian i', 'penelitian ii', 'penelitian iii', 'penelitian iv'], true))
                        @php
                            $luaranItems = \App\Http\Controllers\Sidang\PenilaianController::getLuaranItemsForTahapan($tahapan);
                        @endphp
                        {{-- FORM LUARAN PENELITIAN (INLINE) --}}
                        <div id="luaranPenelitianForm" style="display: none;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="font-size: 14px; font-weight: bold;">
                                    Luaran {{ $tahapan }}
                                </div>
                            </div>
                            <form id="luaranPenelitianFormForm" onsubmit="event.preventDefault(); saveLuaranPenelitianForm()">
                                @csrf
                                <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                                <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm mb-3 w-100" style="width: 100%;">
                                        <thead style="background-color: #6998d3; color: white;">
                                            <tr>
                                                <th style="width: 60px;" class="text-center">No</th>
                                                <th>Luaran</th>
                                                <th style="width: 110px;" class="text-center">Ceklist</th>
                                                <th style="width: 170px;" class="text-center">Kemajuan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($luaranItems as $idx => $luaranItem)
                                            <tr>
                                                <td class="text-center align-middle">{{ $idx + 1 }}</td>
                                                <td class="align-middle">{{ $luaranItem['label'] }}</td>
                                                <td class="text-center align-middle">
                                                    <input type="checkbox" class="luaran-status-cb" data-key="{{ $luaranItem['key'] }}" value="y" style="transform: scale(1.2);">
                                                </td>
                                                <td class="text-center align-middle">
                                                    @if($luaranItem['has_kemajuan'])
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01" min="0" max="100" class="form-control text-right luaran-kemajuan-input" data-key="{{ $luaranItem['key'] }}" placeholder="0 - 100">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-2 d-flex justify-content-end align-items-center" style="gap: 10px;">
                                    <button type="button" class="btn btn-danger px-4 py-1" style="font-size: 14px; border-radius: 4px;" onclick="closeLuaranPenelitianForm()">Batal</button>
                                    <button type="button" class="btn btn-dark px-4 py-1" style="font-size: 14px; border-radius: 4px;" onclick="saveLuaranPenelitianForm()"><i class="fas fa-save mr-1"></i> Simpan</button>
                                </div>
                            </form>
                        </div>
                        @endif

                        @if(strtolower(trim((string) ($tahapan ?? ''))) === 'sidang doktor')
                        @php
                            $pubDoktorItems = \App\Http\Controllers\Sidang\PenilaianController::getPublikasiDoktorItems();
                        @endphp
                        {{-- FORM PUBLIKASI DAN CAPAIAN AKADEMIK SIDANG DOKTOR (INLINE) --}}
                        <div id="publikasiCapaianDoktorForm" style="display: none;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="font-size: 14px; font-weight: bold;">
                                    Publikasi dan capaian akademik
                                </div>
                            </div>
                            <form id="publikasiCapaianDoktorFormForm" onsubmit="event.preventDefault(); savePublikasiCapaianDoktorForm()">
                                @csrf
                                <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                                <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm mb-3 w-100" style="width: 100%;">
                                        <thead style="background-color: #6998d3; color: white;">
                                            <tr>
                                                <th style="width: 60px;" class="text-center">No</th>
                                                <th>Publikasi</th>
                                                <th style="width: 120px;" class="text-center">Ceklist</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pubDoktorItems as $idx => $pItem)
                                            <tr>
                                                <td class="text-center align-middle">{{ $idx + 1 }}</td>
                                                <td class="align-middle">{{ $pItem['label'] }}</td>
                                                <td class="text-center align-middle">
                                                    <input type="checkbox" class="pub-doktor-cb" data-key="{{ $pItem['key'] }}" value="y" style="transform: scale(1.2);">
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-2 mb-3" style="max-width: 560px;">
                                    <div class="form-group row mb-2 align-items-center">
                                        <label for="sd_ip" class="col-sm-7 col-form-label font-weight-bold" style="font-size: 13px;">Indeks prestasi kumulatif (IP)</label>
                                        <div class="col-sm-5">
                                            <input type="number" step="0.01" min="0" max="4" class="form-control form-control-sm border-dark rounded-0" id="sd_ip" placeholder="0.00 - 4.00" oninput="validateSdIpField()">
                                            <small id="sd_ip_warning" class="text-danger font-weight-bold mt-1" style="display: none; font-size: 11px;">IP tidak boleh lebih dari 4.00 (rentang 0.00 - 4.00).</small>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-2 align-items-center">
                                        <label for="sd_jurnal_bereputasi" class="col-sm-7 col-form-label font-weight-bold" style="font-size: 13px;">Jumlah publikasi ilmiah (jurnal bereputasi)</label>
                                        <div class="col-sm-5">
                                            <input type="number" step="1" min="0" class="form-control form-control-sm border-dark rounded-0" id="sd_jurnal_bereputasi" placeholder="0">
                                        </div>
                                    </div>
                                    <div class="form-group row mb-2 align-items-center">
                                        <label for="sd_selain_jurnal" class="col-sm-7 col-form-label font-weight-bold" style="font-size: 13px;">Jumlah publikasi ilmiah (selain jurnal bereputasi)</label>
                                        <div class="col-sm-5">
                                            <input type="number" step="1" min="0" class="form-control form-control-sm border-dark rounded-0" id="sd_selain_jurnal" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2 d-flex justify-content-end align-items-center" style="gap: 10px;">
                                    <button type="button" class="btn btn-danger px-4 py-1" style="font-size: 14px; border-radius: 4px;" onclick="closePublikasiCapaianDoktorForm()">Batal</button>
                                    <button type="button" class="btn btn-dark px-4 py-1" style="font-size: 14px; border-radius: 4px;" onclick="savePublikasiCapaianDoktorForm()"><i class="fas fa-save mr-1"></i> Simpan</button>
                                </div>
                            </form>
                        </div>
                        @endif
                    </div>

                    @if(in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang']))
                    <script>
                        (function() {
                            var sel = document.getElementById('penilaiTahap2');
                            if (sel && sel.value) {
                                document.getElementById('selectedTimSidangTahap2').value = sel.value;
                                filterPenilaianTahap2();
                            }
                            var sel1 = document.getElementById('penilaianSelect');
                            if (sel1 && sel1.value) {
                                document.getElementById('selectedTimSidangTahap1').value = sel1.value;
                                if (typeof filterPenilaian === 'function') filterPenilaian();
                            }
                            var selPemb = document.getElementById('penilaiSelect');
                            if (selPemb && selPemb.value) {
                                document.getElementById('selectedTimSidang').value = selPemb.value;
                                if (typeof loadPenilaianForm === 'function') loadPenilaianForm();
                            }
                        })();
                    </script>
                    @endif

                    <div id="jadwalFormTahap2" style="display: none;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="text-muted" style="font-size: 13px;">
                                Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tambah</span>/ Edit <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Jadwal Sidang {{ getTahapLabel($tahapan) }}</span>
                            </div>
                            <div>
                                @if(!in_array(strtolower($tahapan), ['ta i', 'ta ii', 'tesis i', 'tesis ii', 'tahap iv']))
                                <button type="button" class="btn btn-sm btn-outline-primary mr-2" onclick="cetakSuratKesediaan()"><i class="fas fa-file-alt mr-1"></i> Surat Kesediaan Penelaah</button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="cetakUndangan()"><i class="fas fa-print mr-1"></i> Cetak Undangan</button>
                            </div>
                        </div>
                        <form id="jadwalFormTahap2Form" onsubmit="event.preventDefault(); submitJadwalTahap2(event)">
                            @csrf
                            <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                            <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                            <input type="hidden" id="id_ajuan_tahap2" name="id_ajuan" value="">
                            <div class="row">
                                <div class="col-md-6">
                                    @if(strtolower($tahapan) === 'tahap iv')
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Jenis Sidang</label>
                                        <div class="col-sm-6 px-2">
                                            <select class="form-control form-control-sm border-dark rounded-0" name="jenis_sidang" {{ in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang']) ? 'disabled' : '' }}>
                                                <option value="">Pilih Jenis</option>
                                                <option value="Terbuka" {{ (isset($ajuan) && strtolower($ajuan->JENIS_SIDANG ?? '') == 'terbuka') ? 'selected' : '' }}>Terbuka</option>
                                                <option value="Tertutup" {{ (isset($ajuan) && strtolower($ajuan->JENIS_SIDANG ?? '') == 'tertutup') ? 'selected' : '' }}>Tertutup</option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Tgl Seminar/Sidang</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="date" class="form-control form-control-sm border-dark rounded-0" name="tgl_sidang" value="{{ isset($ajuan) ? $ajuan->tgl_sidang : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Waktu Mulai</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="time" class="form-control form-control-sm border-dark rounded-0" name="waktu_sidang" value="{{ isset($ajuan) ? $ajuan->waktu_sidang : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Waktu Selesai</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="time" class="form-control form-control-sm border-dark rounded-0" name="waktu_selesai" value="{{ isset($ajuan) ? ($ajuan->waktu_selesai ?? '') : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Ruangan</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="ruang_sidang" value="{{ isset($ajuan) ? $ajuan->ruang_sidang : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                @if($strataView !== 'S2')
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">No Surat Undangan</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="no_surat_undangan" value="{{ isset($ajuan) ? $ajuan->NO_UNDANGAN : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                @endif
                                </div>
                                <div class="col-md-6">
                                    @if($strataView === 'S2')
                                    {{-- S2: No Surat Undangan dulu, baru Tgl Surat Undangan --}}
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">No Surat Undangan</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="no_surat_undangan" value="{{ isset($ajuan) ? $ajuan->NO_UNDANGAN : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Tgl Surat Undangan</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="date" class="form-control form-control-sm border-dark rounded-0" name="tgl_surat_undangan" value="{{ isset($ajuan) ? $ajuan->tgl_undangan : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    @if(in_array($strataView, ['S1', 'S2'], true))
                                    {{-- Semester & Tahun Akademik untuk S1 dan S2 (di bawah Tgl Surat Undangan) --}}
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Semester</label>
                                        <div class="col-sm-6 px-2">
                                            <select class="form-control form-control-sm border-dark rounded-0" name="semester" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'disabled' : '' }}>
                                                <option value="">-- Pilih Semester --</option>
                                                <option value="I" {{ (isset($ajuan) && ($ajuan->SEMESTER ?? '') == 'I') ? 'selected' : '' }}>I (Ganjil)</option>
                                                <option value="II" {{ (isset($ajuan) && ($ajuan->SEMESTER ?? '') == 'II') ? 'selected' : '' }}>II (Genap)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Tahun Akademik</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="thn_akademik" placeholder="cth: 2025/2026" value="{{ isset($ajuan) ? ($ajuan->THN_AKADEMIK ?? '') : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    @endif
                                    @if(!in_array($strataView, ['S1', 'S2'], true) && !in_array(strtolower($tahapan), ['ta i', 'ta ii', 'ts1', 'ts2', 'tesis i', 'tesis ii']))
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">No Surat Penelaah</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="no_surat_penelaah" value="{{ isset($ajuan) ? $ajuan->no_surat_penelaah : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Tgl Surat Penelaah</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="date" class="form-control form-control-sm border-dark rounded-0" name="tgl_surat_penelaah" value="{{ isset($ajuan) ? $ajuan->tgl_penelaah : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Tgl Hasil Penilaian</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="date" class="form-control form-control-sm border-dark rounded-0" name="tgl_hasil_penelahan" value="{{ isset($ajuan) ? $ajuan->TGL_HASIL_PENELAHAN : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">Email Surat Hasil Telaah</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="email" class="form-control form-control-sm border-dark rounded-0" name="email_surat" value="{{ isset($ajuan) ? $ajuan->email_surat : '' }}" {{ in_array(session('auth_user.role'), $jadwalReadonlyRoles) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                    @else
                                    {{-- S2 Tesis I / II tidak menggunakan penelaah --}}
                                    <input type="hidden" name="no_surat_penelaah" value="">
                                    <input type="hidden" name="tgl_surat_penelaah" value="">
                                    <input type="hidden" name="tgl_hasil_penelahan" value="">
                                    <input type="hidden" name="email_surat" value="">
                                    @endif
                                    <!-- <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-6 mb-0" style="font-size: 13px; color: #555;">No SK Kelulusan</label>
                                        <div class="col-sm-6 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="no_sk_kelulusan" value="{{ isset($ajuan) ? $ajuan->SK_LULUS : '' }}" {{ in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang', 'FS']) ? 'readonly' : '' }}>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                             <div class="d-flex justify-content-between align-items-center mt-4">
                                 <div>
                                     <button type="button" class="btn btn-sm btn-outline-secondary px-3" onclick="kembaliKeJadwalListTahap2()"><i class="fas fa-arrow-left mr-1"></i> Kembali</button>
                                 </div>
                                 <div>
<input type="hidden" name="is_ajukan_fs" value="">
                                      @if(!in_array(session('auth_user.role'), ['Pembimbing', 'Penguji', 'Ketua Sidang', 'FS']) && (!isset($ajuan) || $ajuan->STATUS_AJUKAN_PRODI !== 'y'))
                                       @if(in_array($strataView, ['S1', 'S2'], true))
                                       <button type="button" class="btn btn-sm btn-success px-3 mr-2" onclick="this.form.is_ajukan_fs.value='1'; if(this.form.is_ajukan_kpps) this.form.is_ajukan_kpps.value=''; submitJadwalTahap2(event);"><i class="fas fa-check mr-1"></i> Approve</button>
                                       @else
                                       <button type="button" class="btn btn-sm btn-success px-3 mr-2" onclick="this.form.is_ajukan_fs.value='1'; if(this.form.is_ajukan_kpps) this.form.is_ajukan_kpps.value=''; submitJadwalTahap2(event);"><i class="fas fa-paper-plane mr-1"></i> Ajukan ke Fakultas</button>
                                       @endif
                                      @endif
                                      @if($strataView === 'S3' && session('auth_user.role') === 'FS' && (!isset($ajuan) || strtolower(trim((string) ($ajuan->STATUS_AJUKAN_KPPS ?? ''))) !== 'y'))
                                       <input type="hidden" name="is_ajukan_kpps" value="">
                                       <button type="button" class="btn btn-sm btn-success px-3 mr-2" onclick="this.form.is_ajukan_kpps.value='1'; if(this.form.is_ajukan_fs) this.form.is_ajukan_fs.value=''; submitJadwalTahap2(event);"><i class="fas fa-paper-plane mr-1"></i> Ajukan ke KPPS</button>
                                      @endif
                                      @if($strataView === 'S3' && session('auth_user.role') === 'FS' && isset($ajuan) && ($ajuan->STATUS_LULUS ?? '') === 'tidak lulus')
                                       <input type="hidden" name="is_ajukan_kpps" value="">
                                       <button type="button" class="btn btn-sm btn-success px-3 mr-2" onclick="this.form.is_ajukan_kpps.value='1'; if(this.form.is_ajukan_fs) this.form.is_ajukan_fs.value=''; submitJadwalTahap2(event);"><i class="fas fa-redo mr-1"></i> Ajukan Ulang ke KPPS (Reject)</button>
                                      @endif
                                      @if(!in_array(session('auth_user.role'), $jadwalReadonlyRoles))
                                       <button type="submit" class="btn btn-sm btn-primary px-3" onclick="if(this.form.is_ajukan_fs) this.form.is_ajukan_fs.value=''; if(this.form.is_ajukan_kpps) this.form.is_ajukan_kpps.value=''; submitJadwalTahap2(event)"><i class="fas fa-save mr-1"></i> Simpan</button>
                                      @endif
                                 </div>
                             </div>
                        </form>
                    </div>


                    <div id="jadwalForm" style="display: none;">
                        <div class="row">
                            <div class="col-md-5" style="border-right: 1px solid #ddd;">
                                <div class="text-muted mb-3" style="font-size: 13px;">
                                    Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tambah</span>/ Edit <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Jadwal Sidang</span> {{ getTahapLabel($tahapan) }}
                                </div>
                                <div class="form-group row align-items-center mb-2 px-1">
                                    <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Tanggal</label>
                                    <div class="col-sm-8 px-2">
                                        <input type="text" class="form-control form-control-sm border-dark rounded-0" value="{{ isset($ajuan) && $ajuan->tgl_sidang ? \Carbon\Carbon::parse($ajuan->tgl_sidang)->translatedFormat('l, d F Y') : '' }}">
                                    </div>
                                </div>
                                <div class="form-group row align-items-center mb-2 px-1">
                                    <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Waktu</label>
                                    <div class="col-sm-8 px-2">
                                        <input type="text" class="form-control form-control-sm border-dark rounded-0" value="{{ isset($ajuan) ? $ajuan->waktu_sidang : '' }}">
                                    </div>
                                </div>
                                <div class="form-group row align-items-center mb-2 px-1">
                                    <label class="col-sm-4 mb-0" style="font-size: 13px; color: #555;">Ruang</label>
                                    <div class="col-sm-8 px-2">
                                        <input type="text" class="form-control form-control-sm border-dark rounded-0 bg-light" value="{{ isset($ajuan) ? $ajuan->ruang_sidang : '' }}" disabled>
                                    </div>
                                </div>
                                @if($canManageKelulusan)
                                <div class="form-group row align-items-center mb-3 px-1">
                                    <label class="col-sm-4 mb-0" style="font-size: 13px; color: #555;">Status Lulus</label>
                                    <div class="col-sm-8 px-2">
                                        <select class="form-control form-control-sm border-dark rounded-0" id="statusLulus">
                                            <option value="">Pilih Status</option>
                                            <option value="lulus" {{ (isset($ajuan) && $ajuan->status_lulus === 'lulus') ? 'selected' : '' }}>Lulus</option>
                                            <option value="tidak lulus" {{ (isset($ajuan) && $ajuan->status_lulus === 'tidak lulus') ? 'selected' : '' }}>Tidak Lulus</option>
                                        </select>
                                    </div>
                                </div>
                                    @else
                                    <div class="form-group row align-items-center mb-3 px-1">
                                        <label class="col-sm-4 mb-0" style="font-size: 13px; color: #555;">Status Lulus</label>
                                        <div class="col-sm-8 px-2">
                                            @php $displayStatus = getAjuanDisplayStatus($ajuan); $color = getStatusColor($displayStatus); @endphp
                                            <span class="badge bg-{{ $color }}">{{ $displayStatus }}</span>
                                        </div>
                                    </div>
                                    @endif
                                <div class="text-right mt-4">
                                    @if($canManageKelulusan && ! $isKetuaSidangTim)
                                    <button type="button" class="btn btn-sm btn-outline-secondary mr-2" onclick="updateStatusLulus({{ $ajuan->id ?? 0 }})"><i class="fas fa-save mr-1"></i> Simpan Status</button>
                                    @endif
                                    @unless($isKetuaSidangTim)
                                    <button type="button" class="btn btn-sm btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                                    @endunless
                                </div>
                            </div>
                            
                            <div class="col-md-7">
                                <div class="text-muted mb-3" style="font-size: 13px;">
                                    Form <span class="text-danger" style="text-decoration: underline;">Penilaian</span>
                                </div>
                                @php
                                    $user = session('auth_user');
                                    $isPenilaiPanel = in_array($user['role'] ?? '', ['Pembimbing', 'Penguji', 'Ketua Sidang']) || $isKetuaSidangTim;
                                    // Ketua Sidang: seluruh penilai ditampilkan, nilainya hanya dibaca.
                                    $isViewOnlyPenilai = $isKetuaSidangTim;
                                    $penilaiAwal = null;
                                    if ($isViewOnlyPenilai && isset($timSidang)) {
                                        $penilaiPertama = $timSidang->first(function ($t) {
                                            return strtolower(trim((string) ($t->keterangan ?? $t->status_tim_sidang ?? ''))) !== 'ketua sidang';
                                        });
                                        $penilaiAwal = $penilaiPertama ? $penilaiPertama->id : null;
                                    }
                                @endphp
                                @if($isPenilaiPanel)
                                @if($isViewOnlyPenilai)
                                <div class="alert alert-secondary py-2 px-2 mb-2" style="font-size: 12px;">
                                    <i class="fas fa-eye mr-1"></i> Anda Ketua Sidang. Rekap nilai seluruh penilai tampil di atas (hanya dilihat). Pilih Status Kelulusan lalu kunci nilai setelah seluruh penilai mengisi.
                                </div>
                                @endif
                                @if($isKppsGateBlocking)
                                <div class="alert alert-warning py-2 px-2 mb-2" style="font-size: 12px;" role="alert">
                                    <i class="fas fa-hourglass-half mr-1"></i>{{ $pesanKppsGate }}
                                </div>
                                @endif
                                <form id="penilaianForm" onsubmit="submitPenilaian(event)">
                                    @csrf
                                    <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                                    <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                                    <input type="hidden" name="id_tim_sidang" id="selectedTimSidang">
                                    <input type="hidden" name="no_form" id="selectedNoForm">
                                    <div class="penilaian-toolbar mb-2">
                                        <div class="penilaian-filters">
                                            <div class="penilaian-filter-field">
                                                <label class="text-danger mb-0" for="penilaiSelect" style="text-decoration: underline;">Penilai</label>
                                                <div class="penilaian-filter-control">
                                                    <select class="form-control border-dark rounded-0 select2-search penilaian-select" id="penilaiSelect" onchange="document.getElementById('formSelect').value='';loadPenilaianForm();">
                                                        <option value="">Pilih Penilai</option>
                                                        @if(isset($timSidang) && $timSidang->count() > 0)
                                                            @foreach($timSidang as $tim)
                                                                @if(!$isKetuaSidangTim && !$isTuProdiAtauAdmin && strtolower(trim($tim->status_tim_sidang ?? '')) === 'ketua sidang') @continue @endif
                                                                <option value="{{ $tim->id }}" {{ $isViewOnlyPenilai ? ($penilaiAwal == $tim->id ? 'selected' : '') : ($tim->id_user_penilai == $user['id'] ? 'selected' : '') }} data-keterangan="{{ $tim->keterangan ?? $tim->status_tim_sidang }}">{{ trim(($tim->Nama . ((($ket = trim((string)($tim->keterangan ?? $tim->status_tim_sidang ?? ''))) !== '') ? ' - '.$ket : ''))) }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="penilaian-filter-field penilaian-filter-field--sm">
                                                <label class="mb-0" for="formSelect" style="color: #555;">Form</label>
                                                <div class="penilaian-filter-control">
                                                    <select class="form-control border-dark rounded-0 select2-search penilaian-select" id="formSelect" onchange="loadPenilaianForm()">
                                                        <option value="">Pilih Form</option>
                                                        @if(isset($pointPenilaian) && $pointPenilaian->count() > 0)
                                                            @foreach($pointPenilaian as $form)
                                                                <option value="{{ $form->no_form }}">{{ $form->no_form }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            @if($isViewOnlyPenilai)
                                            {{-- Ketua Sidang: tidak ada tombol Simpan, cukup Kunci Nilai --}}
                                            @elseif($isNilaiTerkunciUi)
                                            <button type="submit" class="btn btn-sm btn-primary px-3" disabled title="Nilai sudah dikunci oleh Ketua Sidang"><i class="fas fa-save mr-1"></i> Simpan</button>
                                            @elseif($isKppsGateBlocking)
                                            <button type="button" class="btn btn-sm btn-primary px-3" disabled title="{{ $pesanKppsGate }}"><i class="fas fa-save mr-1"></i> Simpan</button>
                                            @else
                                            <button type="submit" class="btn btn-sm btn-primary px-3"><i class="fas fa-save mr-1"></i> Simpan</button>
                                            @endif
                                        </div>
                                        @if($canManageKelulusan)
                                        <div class="d-flex align-items-center">
                                            <span class="lock-nilai-wrap" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" data-template='<div class="tooltip lock-nilai-tooltip" role="tooltip"><div class="tooltip-inner text-left">{0}</div></div>' tabindex="0" title="Kunci Nilai"><button type="button" id="lockNilaiPembimbingBtn" class="btn btn-sm btn-success px-3" onclick="lockNilai('{{ $tahapan }}', 'penilaianTableBody', 'statusLulusPembimbing', 'lockNilaiPembimbingBtn')" {{ $isKppsGateBlocking ? 'disabled' : '' }} title="{{ $isKppsGateBlocking ? e($pesanKppsGate) : 'Kunci Nilai' }}"><i class="fas fa-lock mr-1"></i> Kunci Nilai</button></span>
                                        </div>
                                        @endif
                                    </div>

                                    @if($canManageKelulusan)
                                    <div class="d-flex flex-column mb-2 mt-3" style="gap: 8px;">
                                        @if($isProdi123)
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 font-weight-bold" style="font-size: 13px; min-width: 112px;">Nilai</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="nilaiHurufPembimbing" style="width: 150px;" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                <option value="">Pilih Nilai</option>
                                                @foreach($nilaiHurufOptions as $nh)
                                                    <option value="{{ $nh }}" {{ $ajuanNilaiHuruf === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @elseif($isProdi125)
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                            <span class="mr-2 font-weight-bold" style="font-size: 13px; min-width: 130px;">IP</span>
                                            <input type="number" step="0.01" min="0" max="4" class="form-control form-control-sm border-dark rounded-0" id="ip125Pembimbing" value="{{ $ajuanIp }}" placeholder="0.00" style="width: 150px;" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                            <small class="text-muted">*IP sebelum ujian sidang</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 font-weight-bold" style="font-size: 13px; min-width: 130px;">Nilai Tugas Akhir</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="nilaiTa125Pembimbing" style="width: 150px;" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                <option value="">Pilih Nilai</option>
                                                @foreach($nilaiHurufOptions as $nh)
                                                    <option value="{{ $nh }}" {{ $ajuanNilaiHuruf === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 font-weight-bold" style="font-size: 13px; min-width: 130px;">Nilai Ujian Sarjana</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="nilaiUs125Pembimbing" style="width: 150px;" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                <option value="">Pilih Nilai</option>
                                                @foreach($nilaiHurufOptions as $nh)
                                                    <option value="{{ $nh }}" {{ $ajuanNilaiHuruf2 === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endif
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 font-weight-bold" style="font-size: 13px; min-width: 112px;">Status Kelulusan</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="statusLulusPembimbing" style="width: 150px;" {{ (!$isTuProdiAtauAdmin && !$isKetuaSidangTim) ? 'disabled' : '' }}>
                                            <option value="">Pilih Status</option>
                                            @if($isProdi123 || strtolower(trim((string) ($tahapan ?? ''))) === 'sidang doktor')
                                            <option value="LULUS" {{ strtolower(trim((string) ($ajuan->status_lulus ?? ''))) === 'lulus' ? 'selected' : '' }}>LULUS</option>
                                            <option value="TIDAK LULUS" {{ strtolower(trim((string) ($ajuan->status_lulus ?? ''))) === 'tidak lulus' ? 'selected' : '' }}>TIDAK LULUS</option>
                                            @else
                                            <option value="lulus" {{ (isset($ajuan) && $ajuan->status_lulus === 'lulus') ? 'selected' : '' }}>Lulus</option>
                                                <option value="tidak lulus" {{ (isset($ajuan) && $ajuan->status_lulus === 'tidak lulus') ? 'selected' : '' }}>Tidak Lulus</option>
                                                @endif
                                            </select>
                                        </div>
                                        @if(strtolower(trim((string) ($tahapan ?? ''))) === 'sidang doktor')
                                        <div class="d-flex align-items-center" id="statusPenelaahanPembimbingWrap" style="display: none !important;">
                                            <span class="mr-2 font-weight-bold" style="font-size: 13px; min-width: 118px;">Status Penelaahan</span>
                                            <select class="form-control form-control-sm border-dark rounded-0" id="statusPenelaahanPembimbing" style="width: 300px; max-width: 100%;" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                <option value="">Pilih Status Penelaahan</option>
                                                <option value="Layak tanpa perbaikan">1. Layak tanpa perbaikan</option>
                                                <option value="Layak dengan perbaikan minor (teknis): tidak perlu ditelaah kembali">2. Layak dengan perbaikan minor (teknis): tidak perlu ditelaah kembali</option>
                                                <option value="Layak dengan perbaikan major (substansial): perbaikan harus ditelaah kembali">3. Layak dengan perbaikan major (substansial): perbaikan harus ditelaah kembali</option>
                                                <option value="Tidak layak: perlu ditulis ulang dan diajukan kembali untuk penelaahan">4. Tidak layak: perlu ditulis ulang dan diajukan kembali untuk penelaahan</option>
                                            </select>
                                        </div>
                                        @endif
                                    </div>
                                    @endif

                                    <div class="table-responsive mt-3">
                                    <table class="table table-bordered table-sm text-center mb-0" style="table-layout: fixed; border-color: #fff;">
                                        <thead style="background-color: #6998d3; color: white;">
                                            <tr>
                                                <th style="width: 8%;">No</th>
                                                <th style="width: 24%;"><span class="text-danger text-decoration-underline" style="text-decoration-color: red;">Parameter Penilaian</span></th>
                                                <th class="col-ket-reguler" style="width: 24%;">Keterangan</th>
                                                @if($isProdi123 || $isProdi124)
                                                <th class="col-bobot-reguler" style="width: 9%;">Bobot (dalam %)</th>
                                                @endif
                                                <th class="col-nilai-reguler" style="width: 14%;">{{ $isProdi123 ? 'Nilai Huruf' : ($isProdi124 ? 'Nilai (1 - 100)' : 'Nilai') }}</th>
                                                @if($isProdi123)
                                                <th style="width: 13%;">Status Lulus</th>
                                                @endif
                                                @if($isProdi125S1)
                                                <th class="col-cek-makalah" style="width: 14%; display: none;">Cek Makalah</th>
                                                @endif
                                                <th style="width: 12%;">Catatan</th>
                                            </tr>
                                        </thead>
                                        <tbody id="penilaianTableBody">
                                            <tr id="penilaianFormEmptyRow" style="background-color: #dbe5f1;">
                                                <td colspan="{{ 5 + (($isProdi123 || $isProdi124) ? 1 : 0) + ($isProdi123 ? 1 : 0) }}" class="text-center text-muted">{{ $isViewOnlyPenilai ? 'Anda Ketua Sidang. Lihat rekap nilai seluruh penilai di atas, pilih Status Kelulusan, lalu kunci nilai.' : 'Pilih Penilai dan Form untuk melihat parameter penilaian' }}</td>
                                            </tr>
                                            @if(isset($penilaian) && $penilaian->count() > 0)
                                                @foreach($penilaian as $idx => $nilai)
                                                 <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }}; display: none;" data-id="{{ $nilai->id_penilaian }}" data-tim="{{ $nilai->id_tim_sidang }}" data-no-form="{{ $nilai->no_form }}" data-status-catatan="{{ $nilai->pointPenilaian->STATUS_CATATAN ?? null }}" data-bobot="{{ $nilai->pointPenilaian->bobot ?? '' }}">
                                                    <td>{{ $idx + 1 }}</td>
                                                    <td><span class="text-danger text-decoration-underline">{{ $nilai->nama_penilaian }}</span></td>
                                                    <td class="text-left col-ket-reguler"><span class="text-muted" style="font-size: 13px;">{{ $nilai->pointPenilaian->keterangan ?? '-' }}</span></td>
                                                    @if($isProdi123 || $isProdi124)
                                                    <td class="text-center col-bobot-reguler">{{ $nilai->pointPenilaian->bobot ?? '-' }}</td>
                                                    @endif
                                                    <td class="col-nilai-reguler">
                                                        <input type="number" name="penilaian[{{ $idx }}][id_penilaian]" value="{{ $nilai->id_penilaian }}" hidden>
                                                        @if($isProdi123)
                                                        @php $existingHuruf = strtoupper(trim((string) $nilai->getAttribute('NILAI_HURUF'))); @endphp
                                                        <select name="penilaian[{{ $idx }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 70px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::HURUF as $huruf)
                                                            <option value="{{ $huruf }}" {{ $existingHuruf === $huruf ? 'selected' : '' }}>{{ $huruf }}</option>
                                                            @endforeach
                                                        </select>
                                                        @elseif($isProdi121)
                                                        @php $existing121 = $nilai->Nilai === null ? '' : (string) (float) str_replace(',', '.', (string) $nilai->Nilai); @endphp
                                                        <select name="penilaian[{{ $idx }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 70px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::SKALA_121 as $optVal => $optLabel)
                                                            <option value="{{ $optVal }}" {{ (string) $existing121 === (string) $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <input type="text" inputmode="decimal" name="penilaian[{{ $idx }}][nilai]" value="{{ $nilai->Nilai === null ? '' : str_replace('.', ',', (string) $nilai->Nilai) }}" class="form-control form-control-sm nilai-input" min="1" max="{{ $isProdi124 ? 100 : ($nilaiMaxS3 ?? 5) }}" style="width: 60px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                        @endif
                                                    </td>
                                                    @if($isProdi123)
                                                    @php $existingStatus = strtoupper(trim((string) $nilai->getAttribute('STATUS_LULUS'))); @endphp
                                                    <td>
                                                        <select name="penilaian[{{ $idx }}][status_lulus]" class="form-control form-control-sm status-lulus-input" style="width: 100px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            <option value="LULUS" {{ $existingStatus === 'LULUS' ? 'selected' : '' }}>LULUS</option>
                                                            <option value="TIDAK LULUS" {{ $existingStatus === 'TIDAK LULUS' ? 'selected' : '' }}>TIDAK LULUS</option>
                                                        </select>
                                                    </td>
                                                    @endif
                                                    @if($isProdi125S1)
                                                    @php $cekMakalahNilai = strtoupper(trim((string) ($nilai->CEK_MAKALAH ?? $nilai->cek_makalah ?? ''))); @endphp
                                                    <td class="col-cek-makalah text-center align-middle" style="display: none;">
                                                        <input type="checkbox" class="cek-makalah-input" name="penilaian[{{ $idx }}][cek_makalah]" value="y" style="width: 16px; height: 16px; cursor: pointer;" {{ in_array($cekMakalahNilai, ['Y', '1'], true) ? 'checked' : '' }} {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                    </td>
                                                    @endif
                                                    <td>
                                                        <textarea name="penilaian[{{ $idx }}][catatan]" class="form-control form-control-sm catatan-input" style="font-size: 12px;" rows="2" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>{{ $nilai->catatan }}</textarea>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @elseif(isset($allPointPenilaian) && $allPointPenilaian->count() > 0 && (!$penilaianSelesai || $isNilaiTerkunci) && !$isViewOnlyPenilai)
                                                @foreach($allPointPenilaian as $idx => $point)
                                                <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }}; display: none;" data-id="{{ $point->id }}" data-no-form="{{ $point->no_form }}" data-status-catatan="{{ $point->status_catatan }}" data-bobot="{{ $point->bobot ?? '' }}">
                                                    <td>{{ $idx + 1 }}</td>
                                                    <td><span class="text-danger text-decoration-underline">{{ $point->penilaian }}</span></td>
                                                    <td class="text-left col-ket-reguler"><span class="text-muted" style="font-size: 13px;">{{ $point->keterangan ?? '-' }}</span></td>
                                                    @if($isProdi123 || $isProdi124)
                                                    <td class="text-center col-bobot-reguler">{{ $point->bobot ?? '-' }}</td>
                                                    @endif
                                                    <td class="col-nilai-reguler">
                                                        <input type="number" name="penilaian[{{ $idx }}][id_penilaian]" value="{{ $point->id }}" hidden>
                                                        @if($isProdi123)
                                                        <select name="penilaian[{{ $idx }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 70px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::HURUF as $huruf)
                                                            <option value="{{ $huruf }}">{{ $huruf }}</option>
                                                            @endforeach
                                                        </select>
                                                        @elseif($isProdi121)
                                                        <select name="penilaian[{{ $idx }}][nilai]" class="form-control form-control-sm nilai-input" style="width: 70px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::SKALA_121 as $optVal => $optLabel)
                                                            <option value="{{ $optVal }}">{{ $optLabel }}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <input type="text" inputmode="decimal" name="penilaian[{{ $idx }}][nilai]" value="" class="form-control form-control-sm nilai-input" min="1" max="{{ $isProdi124 ? 100 : ($nilaiMaxS3 ?? 5) }}" style="width: 60px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                        @endif
                                                    </td>
                                                    @if($isProdi123)
                                                    <td>
                                                        <select name="penilaian[{{ $idx }}][status_lulus]" class="form-control form-control-sm status-lulus-input" style="width: 100px; margin: auto;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                            <option value="">Pilih</option>
                                                            <option value="LULUS">LULUS</option>
                                                            <option value="TIDAK LULUS">TIDAK LULUS</option>
                                                        </select>
                                                    </td>
                                                    @endif
                                                    @if($isProdi125S1)
                                                    <td class="col-cek-makalah text-center align-middle" style="display: none;">
                                                        <input type="checkbox" class="cek-makalah-input" name="penilaian[{{ $idx }}][cek_makalah]" value="y" style="width: 16px; height: 16px; cursor: pointer;" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}>
                                                    </td>
                                                    @endif
                                                    <td>
                                                        <textarea name="penilaian[{{ $idx }}][catatan]" class="form-control form-control-sm catatan-input" style="font-size: 12px;" rows="2" {{ $isS2ScoreReadOnly || $isS2PenilaianBlocked || $isNilaiTerkunciUi ? 'disabled' : '' }}></textarea>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                    </div>
                                    @unless($isProdi123 || $isViewOnlyPenilai)
                                    <div class="d-flex justify-content-end align-items-center mt-2" id="nilaiRataRataTableWrap" style="gap: 10px;">
                                        <span class="font-weight-bold" style="font-size: 13px;">Nilai Rata-rata</span>
                                        <input type="text" id="nilaiRataRataTable" class="form-control form-control-sm border-dark rounded-0 text-center font-weight-bold bg-light" style="width: 90px;" value="-" readonly>
                                    </div>
                                    @endunless
                                </form>
                                @else
                                <div class="penilaian-toolbar mb-2">
                                    <div class="penilaian-filters">
                                        <div class="penilaian-filter-field">
                                            <label class="text-danger mb-0" style="text-decoration: underline;">Penilai</label>
                                            <div class="penilaian-filter-control">
                                                <select class="form-control border-dark rounded-0 penilaian-select">
                                                    @if(isset($timSidang) && $timSidang->count() > 0)
                                                        @foreach($timSidang as $tim)
                                                            <option value="{{ $tim->nip }}">{{ trim(($tim->Nama . ((($ket = trim((string)($tim->keterangan ?? $tim->status_tim_sidang ?? ''))) !== '') ? ' - '.$ket : ''))) }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="penilaian-filter-field penilaian-filter-field--sm">
                                            <label class="mb-0" style="color: #555;">Form</label>
                                            <div class="penilaian-filter-control">
                                                <input type="text" class="form-control border-dark rounded-0 penilaian-select">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="btn btn-sm btn-outline-secondary px-2 mr-2"><i class="fas fa-search mr-1"></i> Cari</button>
                                        @if(trim((string) ($kodeProdi ?? '')) !== '121' && !in_array(strtolower(trim((string) ($tahapan ?? ''))), ['penelitian i', 'penelitian ii', 'penelitian iii', 'penelitian iv'], true))
                                        <button type="button" onclick="cetakBeritaAcara()" class="btn btn-sm btn-outline-primary px-2"><i class="fas fa-file-signature mr-1"></i> BA Sidang</button>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="table-responsive mt-3">
                                <table class="table table-bordered table-sm text-center mb-0" style="table-layout: fixed; border-color: #fff;">
                                    <thead style="background-color: #6998d3; color: white;">
                                        <tr>
                                            <th style="width: 8%;">No</th>
                                            <th style="width: 30%;"><span class="text-danger text-decoration-underline" style="text-decoration-color: red;">Parameter Penilaian</span></th>
                                            <th style="width: 32%;">Keterangan</th>
                                            <th style="width: 15%;">Nilai</th>
                                            <th style="width: 15%;">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($penilaian) && $penilaian->count() > 0)
                                            @foreach($penilaian as $idx => $nilai)
                                            <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};">
                                                <td>{{ $idx + 1 }}</td>
                                                <td><span class="text-danger text-decoration-underline">{{ $nilai->nama_penilaian }}</span></td>
                                                <td class="text-left"><span class="text-muted" style="font-size: 13px;">{{ $nilai->pointPenilaian->keterangan ?? '-' }}</span></td>
                                                <td>{{ $nilai->Nilai }}</td>
                                                <td>{{ $nilai->catatan }}</td>
                                            </tr>
                                            @endforeach
                                        @else
                                        <tr style="background-color: #dbe5f1; height: 30px;">
                                            <td></td><td></td><td></td><td></td><td></td>
                                        </tr>
                                        <tr style="background-color: #e9eef6; height: 30px;">
                                            <td></td><td></td><td></td><td></td><td></td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tim" role="tabpanel">
                    {{-- TIM: FORM LEFT, REPORT RIGHT --}}
                    <div class="row">
                        @if((in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2))
                        {{-- KIRI: FORM --}}
                        <div class="col-md-6">
                            <div id="timFormTahap2" style="display: block;">
                                <div class="text-muted mb-3" style="font-size: 13px;">
                                    Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tambah</span>/ Edit <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tim Pembimbing dan Penguji</span>
                                </div>
                                <form id="timSidangFormTahap2" method="POST" onsubmit="event.preventDefault(); window.submitTimSidang(event)">
                                    @csrf
                                    <input type="hidden" name="id_judul" value="{{ $idJudul }}">
                                    <input type="hidden" name="tahapan_sidang" value="{{ $tahapan }}">
                                    <input type="hidden" name="id" id="timId" value="">
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">No SK</label>
                                        <div class="col-sm-8 px-2 sk-container">
                                            <div class="input-group">
                                                <select class="form-control form-control-sm border-dark rounded-0" name="id_sk">
                                                    <option value="">-- Pilih No SK --</option>
                                                    @if($skList && $skList->count() > 0)
                                                        @foreach($skList as $sk)
                                                            <option value="{{ $sk->id }}">{{ $sk->NO_SK }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#skModal">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Nama</label>
                                        <div class="col-sm-8 px-2">
                                            <div class="nama-select-wrapper">
                                                <select class="form-control form-control-sm border-dark rounded-0 select2-search" name="id_user_penilai" onchange="var f=this.closest('form');var n=f.querySelector('[name=nip]');if(n)n.value=this.options[this.selectedIndex]?this.options[this.selectedIndex].getAttribute('data-nip')||'':''">
                                                    <option value="">Pilih Nama</option>
                                                    @if(isset($users) && $users->count() > 0)
                                                        @foreach($users as $user)
                                                            <option value="{{ $user->ID }}" data-nip="{{ $user->NIP_NIM }}">{{ $user->NAMA_LENGKAP }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="nama-manual-wrapper" style="display:none;">
                                                <input type="text" class="form-control form-control-sm border-dark rounded-0" name="manual_nama" placeholder="Nama Lengkap">
                                            </div>
                                            <div class="form-check mt-1">
                                                <input class="form-check-input penguji-luar-cb" type="checkbox" onchange="togglePengujiLuar(this)">
                                                <label class="form-check-label" style="font-size: 12px;">Penguji dari luar / tidak ada di sistem</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">NIP</label>
                                        <div class="col-sm-8 px-2">
                                            <input type="text" class="form-control form-control-sm border-dark rounded-0" name="nip" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">Status Tim</label>
                                        <div class="col-sm-8 px-2">
                                            <select class="form-control form-control-sm border-dark rounded-0" name="status_tim_sidang">
                                                <option value="">Pilih Status</option>
                                                <option value="Ketua Sidang">Ketua Sidang</option>
                                                <option value="Ketua Pembimbing">Ketua Pembimbing</option>
                                                <option value="Pembimbing I">Pembimbing I</option>
                                                <option value="Pembimbing II">Pembimbing II</option>
                                                @if(in_array($strataView, ['S1', 'S2'], true))
                                                <option value="Pembimbing III">Pembimbing III</option>
                                                <option value="Ketua Penguji">Ketua Penguji</option>
                                                @endif
                                                <option value="Penguji I">Penguji I</option>
                                                <option value="Penguji II">Penguji II</option>
                                                <option value="Penguji III">Penguji III</option>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" name="urutan" id="urutanHidden" value="">
                                    @if(session('auth_user.role') !== 'Pembimbing' && session('auth_user.role') !== 'Penguji' && session('auth_user.role') !== 'Ketua Sidang')
                                    <div class="form-group row align-items-center mb-2 px-1">
                                        <label class="col-sm-4 text-danger mb-0" style="font-size: 13px; text-decoration: underline; text-decoration-color: red;">{{ in_array($strataView, ['S1', 'S2'], true) ? 'File kelengkapan penguji luar ITB' : 'File Penelaah' }}</label>
                                        <div class="col-sm-8 px-2">
                                            <input type="file" name="file_penelaah" class="form-control form-control-sm border-dark rounded-0" accept="application/pdf">
                                            <small class="text-muted d-block mt-1">tipe file upload pdf, maksimal ukuran file 2MB</small>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="d-flex justify-content-end align-items-center mt-2" style="gap: 8px;">
                                        <button type="button" class="btn btn-secondary" style="font-size: 13px; border-radius: 0;" onclick="resetTimForm('timFormTahap2', 'timAddBtnTahap2')">Batal</button>
                                        <button type="submit" class="btn btn-primary" style="font-size: 13px; border-radius: 0;">Simpan</button>
                                    </div>
                                </form>
                            </div>
                            <div id="timAddBtnTahap2" style="display: none;">
                                <button type="button" class="btn btn-primary btn-sm" {{ isset($ajuan) && $ajuan->status_lulus === 'lulus' ? 'disabled' : '' }} onclick="showAddTimForm('timFormTahap2', 'timAddBtnTahap2')"><i class="fas fa-plus mr-1"></i> Tambah</button>
                            </div>
                        </div>
                        @endif
                        {{-- KANAN: REPORT --}}
                        <div class="col-md-{{ (in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2) ? '6' : '12' }}">
                            <div class="text-muted font-weight-bold mb-2 ml-1" style="font-size: 14px;">
                                Tim <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Pembimbing</span> dan <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Penguji</span>
                            </div>
                            <div class="table-responsive" style="max-height: 45vh; overflow-y: auto;">
                            <table class="table table-bordered table-sm text-center mb-0" style="min-width: 900px;">
                                <thead style="background-color: #6998d3; color: white;">
                                    <tr>
                                        <th style="width: 40px;">No</th>
                                        <th style="min-width: 190px; white-space: nowrap;">NIP</th>
                                        <th style="min-width: 280px; white-space: nowrap;">Nama</th>
                                        <th style="min-width: 120px;">Keterangan</th>
                                        <th style="min-width: 180px; white-space: nowrap;">No SK</th>
                                        <th style="min-width: 70px;">File</th>@if((in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2))<th style="min-width: 70px;">Aksi</th>@endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($timSidang) && $timSidang->count() > 0)
                                         @foreach($timSidang as $idx => $tim)
                                             <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};"
                                                 data-id="{{ $tim->id }}"
                                                 data-id-sk="{{ $tim->id_sk }}"
                                                 data-id-user-penilai="{{ $tim->id_user_penilai }}"
                                                 data-nip="{{ $tim->nip }}"
                                                 data-nama="{{ $tim->Nama }}"
                                                 data-status-tim-sidang="{{ $tim->status_tim_sidang }}"
                                                 data-urutan="{{ $tim->urutan }}"
                                                 data-file-penelaah="{{ $tim->FILE_PENELAAH }}">
                                                 <td>{{ $idx + 1 }}</td>
                                                 <td style="white-space: nowrap;">{{ $tim->nip }}</td>
                                                 <td class="text-left text-primary" style="text-decoration:underline; white-space: nowrap;">{{ $tim->Nama }}</td>
                                                 <td class="text-danger" style="text-decoration:underline; white-space: nowrap;">{{ $tim->keterangan ?? $tim->status_tim_sidang }}</td>
                                                 <td class="text-left" style="white-space: nowrap; word-break: break-all;">{{ optional($tim->sk)->no_sk ?? '-' }}</td>
                                                 <td>
                                                     @if($tim->FILE_PENELAAH)
                                                         <a href="{{ $tim->FILE_PENELAAH }}" target="_blank" class="text-primary" style="font-size:12px; text-decoration:underline;">Lihat file</a>
                                                     @else
                                                         -
                                                     @endif
                                                 </td>
                                                 @if((in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2))
                                                  <td style="white-space: nowrap;">
                                                      <button type="button" class="btn btn-sm btn-warning py-0 px-1" onclick="editTimSidang(this)" title="Edit"><i class="fas fa-edit"></i></button>
                                                      @if(session('auth_user.role') === 'TU Prodi')
                                                      <button type="button" class="btn btn-sm btn-danger py-0 px-1" onclick="deleteTimSidang({{ $tim->id }})" title="Hapus"><i class="fas fa-trash"></i></button>
                                                      @endif
                                                  </td>
                                                 @endif
                                             </tr>
                                         @endforeach
                                    @else
                                        <tr style="background-color: #dbe5f1;">
                                            <td colspan="{{ (in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2) ? '7' : '6' }}" class="text-center text-muted">Belum ada tim penguji</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endif
    </div>
</div>
@include('sidang._shared.scripts')