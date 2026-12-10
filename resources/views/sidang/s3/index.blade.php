@extends('layouts.master')

@section('title', 'Progress Sidang S3 - SI SIDANG FTTM ITB')
@section('page_title', 'Progress Sidang')
@section('body_class', 'master-ui')

@section('breadcrumb')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item">Sidang</li>
        <li class="breadcrumb-item active">Progress Sidang S3</li>
    </ol>
@endsection

@section('content')
<div class="master-data-container">
    <!-- Tracking Progress Sidang -->
    <div id="trackingCard" class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-heading">
                <h5 class="mb-0"><i class="fas fa-tasks mr-2"></i>Tracking Progress Sidang S3</h5>
                <p class="card-heading-sub">Pemantauan progres dan tahapan sidang disertasi mahasiswa program Doktor (S3).</p>
            </div>
            <div class="card-actions d-flex flex-column align-items-end" style="gap: 8px;">
                <ul class="nav nav-tabs s3-aturan-tabs mb-0" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ ($aturan ?? 'lama') === 'lama' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           data-aturan="lama"
                           role="tab"
                           onclick="switchAturanTab('lama')">
                            <i class="fas fa-history mr-1"></i> Aturan Lama
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ ($aturan ?? 'lama') === 'per43' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           data-aturan="per43"
                           role="tab"
                           onclick="switchAturanTab('per43')">
                            <i class="fas fa-file-alt mr-1"></i> PER 43 2026
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    @if(in_array(session('auth_user.role'), ['TU Prodi', 'FS']))
                        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#tambahJudulModal">
                            <i class="fas fa-plus mr-1"></i> Tambah
                        </button>
                    @endif
                    @if($juduls && $juduls->count() > 1)
                        <div class="form-group mb-0">
                            <select class="form-control form-control-sm select2-judul" onchange="window.location.href='{{ route('mahasiswa.set-judul', '__ID__') }}'.replace('__ID__', this.value)">
                                @foreach($juduls as $judul)
                                    <option value="{{ $judul->id }}" {{ $activeJudulId == $judul->id ? 'selected' : '' }}>
                                        {{ $judul->Judul }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive" id="trackingTableContainer">
                @include('sidang.s3._table')
            </div>
        </div>
    </div>
</div>

    <!-- Modal Tahapan -->
    <div class="modal fade" id="tahapModal" tabindex="-1" role="dialog" aria-labelledby="tahapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-tahapan-wide" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tahapModalLabel"><i class="fas fa-clipboard-list mr-2"></i>Form Tahapan: <span id="tahapTitle"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="tahapFormContent">
                        <div class="text-center py-4 text-muted">Memuat...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal pilih jenis Cetak Penilaian khusus S3 PER 43 Ujian Konfirmasi (301.1 PENILAIAN UJIAN / 301.2 PENELAAHAN) --}}
    <div class="modal fade" id="jenisCetakKonfirmasiModal" tabindex="-1" role="dialog" aria-labelledby="jenisCetakKonfirmasiModalLabel" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jenisCetakKonfirmasiModalLabel"><i class="fas fa-print mr-2"></i>Pilih Jenis Cetak Ujian Konfirmasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label for="jenisCetakKonfirmasiSelect">Jenis Dokumen Penilaian</label>
                        <select id="jenisCetakKonfirmasiSelect" class="form-control">
                            <option value="penilaian_ujian">301.1 PENILAIAN UJIAN</option>
                            <option value="penelaahan">301.2 PENELAAHAN</option>
                        </select>
                        <small class="form-text text-muted mt-2">
                            Pilih template dokumen cetak sesuai jenis penilaian yang ingin dicetak.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="cetakKonfirmasiDenganJenis()"><i class="fas fa-print mr-1"></i> Cetak</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal pilih jenis Cetak Penilaian khusus S3 PER 43 Sidang Doktor (306.1 PENELAAHAN / 307.1 SIDANG) --}}
    <div class="modal fade" id="jenisCetakSidangDoktorModal" tabindex="-1" role="dialog" aria-labelledby="jenisCetakSidangDoktorModalLabel" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jenisCetakSidangDoktorModalLabel"><i class="fas fa-print mr-2"></i>Pilih Jenis Cetak Penilaian Sidang Doktor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label for="jenisCetakSidangDoktorSelect">Jenis Dokumen Penilaian</label>
                        <select id="jenisCetakSidangDoktorSelect" class="form-control">
                            <option value="penelaahan">306.1 PENELAAHAN</option>
                            <option value="sidang">307.1 SIDANG</option>
                        </select>
                        <small class="form-text text-muted mt-2">
                            Pilih template dokumen cetak sesuai jenis penilaian yang ingin dicetak.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="cetakSidangDoktorDenganJenis()"><i class="fas fa-print mr-1"></i> Cetak</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal pilih jenis Cetak Berita Acara khusus S3 PER 43 Sidang Doktor (306.2 / 307.2 / 307.3) --}}
    <div class="modal fade" id="jenisCetakBaSidangDoktorModal" tabindex="-1" role="dialog" aria-labelledby="jenisCetakBaSidangDoktorModalLabel" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jenisCetakBaSidangDoktorModalLabel"><i class="fas fa-file-signature mr-2"></i>Pilih Berita Acara Sidang Doktor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label for="jenisCetakBaSidangDoktorSelect">Jenis Berita Acara</label>
                        <select id="jenisCetakBaSidangDoktorSelect" class="form-control">
                            <option value="ba_penelaahan">306.2 BA PENILAIAN PENELAAHAN DISERTASI</option>
                            <option value="ba_sidang">307.2 BA SIDANG DOKTOR</option>
                            <option value="ba_rekap">307.3 BA REKAPITULASI PENILAIAN</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="cetakBaSidangDoktorDenganJenis()"><i class="fas fa-print mr-1"></i> Cetak</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Judul (TU Prodi / FS) -->
    <div class="modal fade" id="tambahJudulModal" tabindex="-1" role="dialog" aria-labelledby="tambahJudulModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content tambah-judul-modal">
                <form action="{{ route('sidang.s3.store-judul') }}" method="POST">
                    @csrf
                    <input type="hidden" name="aturan" id="tambahJudulAturan" value="{{ $aturan ?? 'lama' }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahJudulModalLabel"><i class="fas fa-plus-circle mr-2"></i>Tambah Judul</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="fw-semibold">Nama Mahasiswa <span class="text-danger">*</span></label>
                                    <select name="id_user_mhs" id="mhsSelect" class="form-control form-control-lg select2-search" required onchange="document.getElementById('nipDisplay').value = this.options[this.selectedIndex].dataset.nip || ''">
                                        <option value="">-- Pilih Mahasiswa --</option>
                                        @foreach($mahasiswaList as $mhs)
                                            <option value="{{ $mhs->id }}" {{ old('id_user_mhs') == $mhs->id ? 'selected' : '' }} data-nip="{{ $mhs->NIP_NIM }}">{{ $mhs->NAMA_LENGKAP }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="fw-semibold">NIP/NIM</label>
                                    <input type="text" id="nipDisplay" class="form-control form-control-lg" readonly placeholder="-">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="fw-semibold">Judul <span class="text-danger">*</span></label>
                            <textarea name="judul" class="form-control" rows="2" required placeholder="Masukkan judul penelitian"></textarea>
                        </div>

                        <div class="form-group">
                            <label class="fw-semibold">Abstrak <span class="text-danger">*</span></label>
                            <textarea name="abstrak" id="abstrakInput" class="form-control" rows="7" required placeholder="Masukkan abstrak penelitian"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-lg px-4" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-lg px-4"><i class="fas fa-save mr-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .s3-aturan-tabs {
            border-bottom: 1px solid #dee2e6;
        }
        .s3-aturan-tabs .nav-link {
            color: #495057;
            background-color: transparent;
            border: 1px solid transparent;
            border-top-left-radius: .35rem;
            border-top-right-radius: .35rem;
            padding: .4rem .85rem;
            font-size: .875rem;
            font-weight: 500;
        }
        .s3-aturan-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
            color: #0d6efd;
        }
        .s3-aturan-tabs .nav-link.active {
            color: #0d6efd;
            background-color: #e7f1ff;
            border-color: #b6d4fe #b6d4fe #e7f1ff;
            font-weight: 600;
        }
        .tambah-judul-modal .modal-header {
            background: #1a1f2e;
            color: #fff;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: .5rem .5rem 0 0;
        }
        .tambah-judul-modal .modal-title { font-weight: 600; font-size: 1.15rem; }
        .tambah-judul-modal .modal-header .close { color: #fff; opacity: .85; text-shadow: none; }
        .tambah-judul-modal .modal-header .close:hover { opacity: 1; }
        .tambah-judul-modal .modal-body { padding: 1.5rem; }
        .tambah-judul-modal .form-group label { font-size: .92rem; margin-bottom: .35rem; color: var(--bs-body-color, #212529); }
        .tambah-judul-modal .form-control { border-radius: .4rem; font-size: .95rem; padding: .55rem .8rem; }
        .tambah-judul-modal textarea.form-control { resize: vertical; min-height: 70px; }
        .tambah-judul-modal #abstrakInput { min-height: 140px; }
        .tambah-judul-modal .form-control[readonly] { background-color: #f1f3f5; border-style: dashed; }
        .tambah-judul-modal .modal-footer { border-top: 1px solid rgba(0,0,0,.08); padding: 1rem 1.5rem; }
        .tambah-judul-modal .modal-footer .btn { border-radius: .4rem; font-weight: 500; }
        html.dark-mode .tambah-judul-modal .form-control {
            background-color: #2b3543;
            border-color: #445066;
            color: #e9ecef;
        }
        html.dark-mode .tambah-judul-modal .form-control[readonly] {
            background-color: #232b36;
            color: #adb5bd;
        }
        html.dark-mode .tambah-judul-modal .form-group label { color: #e9ecef; }
        html.dark-mode .tambah-judul-modal .modal-footer { border-top-color: rgba(255,255,255,.08); }
        html.dark-mode .tambah-judul-modal .btn-light {
            background: #3a4454; color: #e9ecef; border-color: #4a5568;
        }
        html.dark-mode .tambah-judul-modal .text-muted { color: #9aa6b8 !important; }
        @media (max-width: 576px) {
            .tambah-judul-modal .modal-body { padding: 1rem; }
        }
    </style>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/sidang-tahap.css') }}?v={{ @filemtime(public_path('css/sidang-tahap.css')) }}">
@endpush

@push('scripts')
<script src="{{ asset('js/sidang-tahap.js') }}?v={{ @filemtime(public_path('js/sidang-tahap.js')) }}"></script>
<script>
    var currentAturan = '{{ $aturan ?? 'lama' }}';

    function switchAturanTab(aturan) {
        if (currentAturan === aturan) return;
        currentAturan = aturan;
        var inputAturan = document.getElementById('tambahJudulAturan');
        if (inputAturan) inputAturan.value = aturan;

        document.querySelectorAll('.s3-aturan-tabs [data-aturan]').forEach(function(tabLink) {
            var active = tabLink.getAttribute('data-aturan') === aturan;
            tabLink.classList.toggle('active', active);
        });

        try {
            var url = new URL(window.location.href);
            url.searchParams.set('aturan', aturan);
            window.history.replaceState({}, '', url.toString());
        } catch (e) {}

        ajaxFilter('{{ route("sidang.s3") }}', 'trackingTableContainer');
    }

    function openJenisCetakKonfirmasiModal(noForm) {
        var sel = document.getElementById('jenisCetakKonfirmasiSelect');
        if (sel) {
            sel.value = /301\.2/i.test(String(noForm || '')) ? 'penelaahan' : 'penilaian_ujian';
        }
        $('#jenisCetakKonfirmasiModal').modal('show');
    }

    function cetakKonfirmasiDenganJenis() {
        var sel = document.getElementById('jenisCetakKonfirmasiSelect');
        var jenis = sel ? sel.value : 'penilaian_ujian';
        var idTimSidang = document.getElementById('selectedTimSidangTahap2')?.value || '';
        var tahapan = document.querySelector('#penilaianFormTahap2Form [name="tahapan_sidang"]')?.value || '';
        var noForm = document.getElementById('selectedNoFormTahap2')?.value || '';
        var idJudul = document.querySelector('#penilaianFormTahap2Form [name="id_judul"]')?.value || '';
        if (!idJudul || !idTimSidang) return;

        var url = (window.TahapConfig && window.TahapConfig.routes && window.TahapConfig.routes.cetakForm)
            ? window.TahapConfig.routes.cetakForm
            : '/sidang/cetak-form/:idJudul/:tahapan';
        url = url.replace(':idJudul', idJudul).replace(':tahapan', encodeURIComponent(tahapan));
        url += '?id_tim_sidang=' + encodeURIComponent(idTimSidang);
        url += '&no_form=' + encodeURIComponent(noForm);
        url += '&jenis=' + encodeURIComponent(jenis);

        $('#jenisCetakKonfirmasiModal').modal('hide');
        window.open(url, '_blank');
    }

    function openJenisCetakSidangDoktorModal(noForm) {
        var sel = document.getElementById('jenisCetakSidangDoktorSelect');
        if (sel) {
            sel.value = /306\.1/i.test(String(noForm || '')) ? 'penelaahan' : 'sidang';
        }
        $('#jenisCetakSidangDoktorModal').modal('show');
    }

    function cetakSidangDoktorDenganJenis() {
        var sel = document.getElementById('jenisCetakSidangDoktorSelect');
        var jenis = sel ? sel.value : 'sidang';
        var idTimSidang = document.getElementById('selectedTimSidangTahap2')?.value || '';
        var tahapan = document.querySelector('#penilaianFormTahap2Form [name="tahapan_sidang"]')?.value || '';
        var noForm = document.getElementById('selectedNoFormTahap2')?.value || '';
        var idJudul = document.querySelector('#penilaianFormTahap2Form [name="id_judul"]')?.value || '';
        if (!idJudul || !idTimSidang) return;

        var url = (window.TahapConfig && window.TahapConfig.routes && window.TahapConfig.routes.cetakForm)
            ? window.TahapConfig.routes.cetakForm
            : '/sidang/cetak-form/:idJudul/:tahapan';
        url = url.replace(':idJudul', idJudul).replace(':tahapan', encodeURIComponent(tahapan));
        url += '?id_tim_sidang=' + encodeURIComponent(idTimSidang);
        url += '&no_form=' + encodeURIComponent(noForm);
        url += '&jenis=' + encodeURIComponent(jenis);

        $('#jenisCetakSidangDoktorModal').modal('hide');
        window.open(url, '_blank');
    }

    function openJenisCetakBaSidangDoktorModal() {
        $('#jenisCetakBaSidangDoktorModal').modal('show');
    }

    function cetakBaSidangDoktorDenganJenis() {
        var sel = document.getElementById('jenisCetakBaSidangDoktorSelect');
        var jenis = sel ? sel.value : 'ba_sidang';
        var tahapan = document.querySelector('#penilaianFormTahap2Form [name="tahapan_sidang"]')?.value || '';
        var noForm = document.getElementById('selectedNoFormTahap2')?.value || '';
        var idJudul = document.querySelector('#penilaianFormTahap2Form [name="id_judul"]')?.value || '';
        if (!idJudul) return;

        var url = (window.TahapConfig && window.TahapConfig.routes && window.TahapConfig.routes.cetakBeritaAcara)
            ? window.TahapConfig.routes.cetakBeritaAcara
            : '/sidang/cetak-berita-acara/:idJudul/:tahapan';
        url = url.replace(':idJudul', idJudul).replace(':tahapan', encodeURIComponent(tahapan));
        url += '?jenis=' + encodeURIComponent(jenis);
        if (noForm) url += '&no_form=' + encodeURIComponent(noForm);

        $('#jenisCetakBaSidangDoktorModal').modal('hide');
        window.open(url, '_blank');
    }

    function getTahapLabelJS(tahapan) {
        var labels = {
            'tahap I': 'Ujian Kualifikasi',
            'tahap II': 'Ujian Proposal',
            'tahap IV': 'Sidang Terbuka / Tertutup',
            'Ujian Konfirmasi': 'Ujian Konfirmasi',
            'Penelitian I': 'Penelitian I',
            'Penelitian II': 'Penelitian II',
            'Penelitian III': 'Penelitian III',
            'Penelitian IV': 'Penelitian IV',
            'Sidang Doktor': 'Sidang Doktor'
        };
        return labels[tahapan] || tahapan;
    }

    function showTahapForm(tahapan, idJudul, activeTab) {
        const title = document.getElementById('tahapTitle');
        const content = document.getElementById('tahapFormContent');
        
        title.textContent = getTahapLabelJS(tahapan);
        if (window.AppLoader) window.AppLoader.show('Memuat form tahapan...');
        
        fetch(`/sidang/s3/tahap/${encodeURIComponent(tahapan)}?id_judul=${idJudul}&_=${new Date().getTime()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.text())
            .then(html => {
                content.innerHTML = html;
                content.querySelectorAll('script').forEach(function(oldScript) {
                    var newScript = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(function(attr) {
                        newScript.setAttribute(attr.name, attr.value);
                    });
                    newScript.textContent = oldScript.textContent;
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
                // Force empty state for penilaian tables
                var tb = document.getElementById('penilaianTableBody');
                if (tb) {
                    Array.from(tb.children).forEach(function(r) {
                        if (r.id !== 'penilaianFormEmptyRow') r.style.display = 'none';
                    });
                    var er = document.getElementById('penilaianFormEmptyRow');
                    if (er) er.style.display = '';
                }
                var rb = document.getElementById('penilaianReportBody');
                if (rb) {
                    Array.from(rb.children).forEach(function(r) {
                        if (r.id !== 'penilaianEmptyRow') r.style.display = 'none';
                    });
                    var er2 = document.getElementById('penilaianEmptyRow');
                    if (er2) er2.style.display = '';
                }
                if (activeTab) {
                    var tabLink = content.querySelector('a[href="#' + activeTab + '"]');
                    if (tabLink) {
                        $(tabLink).tab('show');
                    }
                }
                if (window.AppLoader) window.AppLoader.hide();
                $('#tahapModal').modal('show');
            })
            .catch(error => {
                if (window.AppLoader) window.AppLoader.hide();
                content.innerHTML = '<p class="text-danger text-center py-4">Error loading form: ' + error + '</p>';
                $('#tahapModal').modal('show');
            });
    }

    function updateKelengkapan(idSyarat, isChecked) {
        let formData = new FormData();
        formData.append('id_syarat_sidang', idSyarat);
        formData.append('status_lengkap', isChecked ? 'y' : 't');
        formData.append('_token', '{{ csrf_token() }}');

        fetch('/mahasiswa/update-kelengkapan', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                showCustomToast('Status kelengkapan diperbarui', 'success');
            } else {
                showCustomToast('Gagal update status kelengkapan', 'error');
            }
        }).catch(error => {
            console.error('Error:', error);
            showCustomToast('Terjadi kesalahan', 'error');
        });
    }

    function uploadFile(input, idSyarat, tahapan, idJudul) {
        if (!input.files || input.files.length === 0) return;

        let file = input.files[0];
        
        // Show filename
        let nameEl = document.getElementById('file-name-' + idSyarat);
        if (nameEl) nameEl.textContent = file.name;

        // Show inline progress bar
        let progressContainer = document.getElementById('progress-container-' + idSyarat);
        let progressBar = document.getElementById('progress-bar-' + idSyarat);
        
        if (progressContainer) progressContainer.classList.remove('d-none');
        if (progressBar) progressBar.style.width = '0%';

        let formData = new FormData();
        formData.append('file', file);
        formData.append('id_syarat_sidang', idSyarat);
        formData.append('tahapan_sidang', tahapan);
        if (idJudul) formData.append('id_judul', idJudul);
        formData.append('_token', '{{ csrf_token() }}');

        let xhr = new XMLHttpRequest();
        xhr.open('POST', '/mahasiswa/upload-persyaratan', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.upload.onprogress = function(e) {
            if (e.lengthComputable && progressBar) {
                let percentComplete = Math.round((e.loaded / e.total) * 100);
                progressBar.style.width = percentComplete + '%';
            }
        };

        xhr.onload = function () {
            setTimeout(() => {
                if (progressContainer) progressContainer.classList.add('d-none');
            }, 1000);

            if (xhr.status === 200) {
                try {
                    let data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        let checkIcon = document.getElementById('check-' + idSyarat);
                        if (checkIcon) checkIcon.classList.remove('d-none');
                        
                        let linkElement = document.getElementById('link-' + idSyarat);
                        if (linkElement && data.file_url) {
                            linkElement.href = data.file_url;
                            linkElement.classList.remove('d-none');
                        }

                        let btnLabel = document.getElementById('label-file-' + idSyarat);
                        let btnText = document.getElementById('btn-text-' + idSyarat);
                        let btnIcon = document.getElementById('icon-file-' + idSyarat);
                        
                        if (btnLabel) {
                            btnLabel.classList.remove('btn-primary');
                            btnLabel.classList.add('btn-outline-primary');
                        }
                        if (btnText) btnText.textContent = 'Ubah';
                        if (btnIcon) {
                            btnIcon.classList.remove('fa-upload');
                            btnIcon.classList.add('fa-edit');
                        }
                        
                        showCustomToast('File berhasil diupload', 'success');
                    } else {
                        showCustomToast(data.message || 'Gagal upload file', 'error');
                    }
                } catch (e) {
                    showCustomToast('Error parsing response: ' + e.message, 'error');
                }
            } else {
                showCustomToast('Upload failed with status: ' + xhr.status, 'error');
            }
            input.value = '';
        };

        xhr.onerror = function () {
            if (progressContainer) progressContainer.classList.add('d-none');
            showCustomToast('Upload error occurred', 'error');
            input.value = '';
        };

        xhr.send(formData);
    }

    function showCustomToast(message, type) {
        showToast(type, message);
    }

    function savePersyaratan(tahapan) {
        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('tahapan_sidang', tahapan);

        var content = document.getElementById('tahapFormContent');
        var idJudulInput = content ? content.querySelector('[name="id_judul"]') : null;
        var idJudul = idJudulInput ? idJudulInput.value : '';

        if (!idJudul) {
            showCustomToast('ID Judul tidak ditemukan', 'error');
            return;
        }
        formData.append('id_judul', idJudul);

        var checkboxes = content ? content.querySelectorAll('input[type="checkbox"][data-syarat-id], input[type="checkbox"][onchange]') : [];
        var seen = {};
        checkboxes.forEach(function(cb) {
            var id = cb.getAttribute('data-syarat-id');
            if (!id) {
                var match = (cb.getAttribute('onchange') || '').match(/updateKelengkapan\((\d+)/);
                if (match) id = match[1];
            }
            if (id && !seen[id]) {
                seen[id] = true;
                formData.append('kelengkapan[' + id + ']', cb.checked ? 'y' : 't');
            }
        });

        if (typeof persyaratanFiles !== 'undefined') {
            Object.keys(persyaratanFiles).forEach(function(id) {
                formData.append('files[' + id + ']', persyaratanFiles[id]);
            });
        }

        fetch('/mahasiswa/save-all-persyaratan', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(function(r) {
            return r.json().catch(function() {
                return { success: false, message: 'Server error (HTTP ' + r.status + ')' };
            }).then(function(data) {
                data._httpStatus = r.status;
                return data;
            });
        })
        .then(function(data) {
            if (data.success) {
                showCustomToast('Persyaratan berhasil disimpan', 'success');
                if (typeof persyaratanFiles !== 'undefined') persyaratanFiles = {};
                if (typeof showTahapForm === 'function') {
                    showTahapForm(tahapan, idJudul, 'persyaratan');
                } else {
                    location.reload();
                }
            } else {
                console.error('saveAllPersyaratan failed', data);
                if (data.expired || data.error === 'Session expired') {
                    showCustomToast('Sesi habis, silakan login ulang', 'error');
                } else {
                    showCustomToast(data.message || data.error || ('Gagal menyimpan persyaratan (HTTP ' + (data._httpStatus || '?') + ')') + (data.debug ? ' — ' + data.debug : ''), 'error');
                }
            }
        })
        .catch(function(error) {
            console.error('saveAllPersyaratan exception', error);
            showCustomToast('Terjadi kesalahan: ' + error, 'error');
        });
    }

    function submitTimSidang(event) {
        event.preventDefault();
        event.stopPropagation();
        const form = event.target;
        const formData = new FormData(form);

        fetch('/sidang/tim-sidang', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showCustomToast('Tim Pembimbing berhasil disimpan', 'success');
                // Update baris lokal bila helper tersedia; fallback refresh konten
                if (typeof upsertTimSidangRow === 'function') {
                    upsertTimSidangRow(form, formData, data.tim || null);
                    form.reset();
                    var idInput = form.querySelector('[name="id"]');
                    if (idInput) idInput.value = '';
                    var nipInput = form.querySelector('[name="nip"]');
                    if (nipInput) nipInput.value = '';
                    if (window.jQuery && jQuery.fn.select2) {
                        jQuery(form).find('select[name="id_user_penilai"]').val('').trigger('change');
                    }
                } else {
                    form.reset();
                    const tahapan = formData.get('tahapan_sidang');
                    const idJudul = formData.get('id_judul');
                    showTahapForm(tahapan, idJudul);
                }
            } else {
                showCustomToast(data.message || 'Gagal menyimpan tim pembimbing', 'error');
            }
        })
        .catch(error => {
            showCustomToast('Terjadi kesalahan: ' + error, 'error');
        });
    }

    function submitSkForm(event) {
        event.preventDefault();
        var form = event.target;
        var formData = new FormData(form);
        var idJudul = formData.get('id_judul');
        var tahapan = formData.get('tahapan_sidang');
        var submitBtn = form.querySelector('button[type="submit"]');
        var originalLabel = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) { submitBtn.disabled = true; submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...'; }

        fetch('/sidang/sk', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalLabel; }
            if (data.success) {
                $('#skModal').modal('hide');
                var skInput = form.querySelector('input[name="no_sk"]');
                var skValue = skInput ? skInput.value : '';
                form.reset();
                showCustomToast('No SK berhasil dibuat', 'success');
                // Refresh SK dropdown: add new option and select it
                var skSelect = document.querySelector('.sk-container select[name="id_sk"]');
                if (skSelect && data.sk) {
                    var opt = document.createElement('option');
                    opt.value = data.sk.id;
                    opt.textContent = data.sk.no_sk;
                    skSelect.appendChild(opt);
                    skSelect.value = data.sk.id;
                } else {
                    location.reload();
                }
            } else {
                showCustomToast(data.message || 'Gagal membuat No SK', 'error');
            }
        })
        .catch(error => {
            if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalLabel; }
            showCustomToast('Error: ' + error, 'error');
        });
    }

    // Global event listener for tim sidang form submission
    document.addEventListener('submit', function(e) {
        if (e.target && (e.target.id === 'timSidangForm' || e.target.id === 'timSidangFormTahap2')) {
            e.preventDefault();
            e.stopPropagation();
            const form = e.target;
            const formData = new FormData(form);
            const timId = form.querySelector('[name="id"]').value;

            if (timId) {
                formData.append('_method', 'PUT');
            }

            fetch('/sidang/tim-sidang' + (timId ? '/' + timId : ''), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showCustomToast('Tim Pembimbing berhasil disimpan', 'success');
                    if (typeof upsertTimSidangRow === 'function') {
                        upsertTimSidangRow(form, formData, data.tim || null);
                        form.reset();
                        var idInput = form.querySelector('[name="id"]');
                        if (idInput) idInput.value = '';
                        var nipInput = form.querySelector('[name="nip"]');
                        if (nipInput) nipInput.value = '';
                        if (window.jQuery && jQuery.fn.select2) {
                            jQuery(form).find('select[name="id_user_penilai"]').val('').trigger('change');
                        }
                    } else {
                        form.reset();
                        const tahapan = formData.get('tahapan_sidang');
                        const idJudul = formData.get('id_judul');
                        showTahapForm(tahapan, idJudul);
                    }
                } else {
                    showCustomToast(data.message || 'Gagal menyimpan tim pembimbing', 'error');
                }
            })
            .catch(error => {
                showCustomToast('Terjadi kesalahan: ' + error, 'error');
            });
        }
    });

    function saveStatusLulus() {
        const statusLulus = document.getElementById('statusLulusDisplay') ? document.getElementById('statusLulusDisplay').value : null;
        const statusLulus2 = document.getElementById('statusLulusDisplay2') ? document.getElementById('statusLulusDisplay2').value : null;
        const finalStatus = statusLulus || statusLulus2;

        if (!finalStatus) {
            showCustomToast('Pilih status lulus terlebih dahulu', 'error');
            return;
        }

        const idJudul = document.querySelector('input[name="id_judul"]') ? document.querySelector('input[name="id_judul"]').value : null;
        const tahapan = document.querySelector('input[name="tahapan_sidang"]') ? document.querySelector('input[name="tahapan_sidang"]').value : null;

        if (!idJudul) {
            showCustomToast('ID Judul tidak ditemukan', 'error');
            return;
        }

        fetch('/sidang/status-lulus/' + idJudul, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status_lulus: finalStatus,
                tahapan_sidang: tahapan
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showCustomToast('Status Lulus berhasil disimpan', 'success');
            } else {
                showCustomToast('Error: ' + (data.error || 'Terjadi kesalahan'), 'error');
            }
        })
        .catch(error => {
            showCustomToast('Error: ' + error, 'error');
        });
    }

    // Fallback openJadwalForm (in case the injected tahap scripts don't run)
    if (typeof window.openJadwalForm !== 'function') {
        window.openJadwalForm = function(el) {
            var form = document.getElementById('jadwalFormTahap2Form');
            if (!form) return;
            var fields = ['tgl_sidang','waktu_sidang','waktu_selesai','ruang_sidang','tgl_surat_undangan','no_surat_undangan','tgl_surat_penelaah','no_surat_penelaah','tgl_hasil_penelahan','email_surat','no_sk_kelulusan'];
            var idInput = document.getElementById('id_ajuan_tahap2');
            var data = null;
            if (el && el.dataset) {
                data = {
                    'id': el.dataset.id || '',
                    'tgl_sidang': el.dataset.tglSidang || null,
                    'waktu_sidang': el.dataset.waktuSidang || null,
                    'waktu_selesai': el.dataset.waktuSelesai || null,
                    'ruang_sidang': el.dataset.ruangSidang || null,
                    'tgl_surat_undangan': el.dataset.tglSuratUndangan || null,
                    'no_surat_undangan': el.dataset.noSuratUndangan || null,
                    'tgl_surat_penelaah': el.dataset.tglSuratPenelaah || null,
                    'no_surat_penelaah': el.dataset.noSuratPenelaah || null,
                    'tgl_hasil_penelahan': el.dataset.tglHasilPenelahan || null,
                    'email_surat': el.dataset.emailSurat || null,
                    'no_sk_kelulusan': el.dataset.noSkKelulusan || null
                };
            }
            if (data && data.id) {
                fields.forEach(function(name) {
                    var f = form.querySelector('[name="' + name + '"]');
                    if (f && data[name] !== undefined && data[name] !== null && data[name] !== '') f.value = data[name];
                });
                if (idInput) idInput.value = data.id;
            } else {
                fields.forEach(function(name) {
                    var f = form.querySelector('[name="' + name + '"]');
                    if (f) f.value = '';
                });
                if (idInput) idInput.value = '';
            }
            var listEl = document.getElementById('jadwalListTahap2');
            var frmEl = document.getElementById('jadwalFormTahap2');
            if (listEl) listEl.style.display = 'none';
            if (frmEl) frmEl.style.display = 'block';
        };
    }

    // Delegated click for jadwal date links inside the tahap modal
    document.addEventListener('click', function(e) {
        var t = e.target;
        var link = t && t.closest ? t.closest('.jadwal-date-link') : null;
        if (!link) return;
        // Jika span disabled (text-muted), jangan proses klik
        if (link.classList.contains('text-muted')) return;
        var content = document.getElementById('tahapFormContent');
        if (content && !content.contains(link)) return;
        e.preventDefault();
        if (typeof window.openJadwalForm === 'function') {
            window.openJadwalForm(link);
        }
    });

    if (document.getElementById('mhsSelect') && document.getElementById('mhsSelect').value) {
        document.getElementById('mhsSelect').dispatchEvent(new Event('change'));
        $('#tambahJudulModal').modal('show');
    }

    var filterTimeout;
    function ajaxFilter(routeName, containerId) {
        var params = { aturan: currentAturan };
        document.querySelectorAll('.column-search').forEach(function(input) {
            if (input.value) params[input.name] = input.value;
        });
        var qs = Object.keys(params).map(function(k) { return encodeURIComponent(k) + '=' + encodeURIComponent(params[k]); }).join('&');
        var url = routeName + (qs ? '?' + qs : '');
        var container = document.getElementById(containerId);

        container.style.opacity = '0.5';
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                container.innerHTML = data.html;
                container.style.opacity = '1';
                bindFilters(routeName, containerId);
            })
            .catch(function(err) {
                console.error('AJAX filter error:', err);
                container.style.opacity = '1';
            });
    }

    function bindFilters(routeName, containerId) {
        document.querySelectorAll('.column-search').forEach(function(input) {
            input.removeEventListener('input', input._ajaxHandler);
            input._ajaxHandler = function() {
                clearTimeout(window._filterTimeout);
                window._filterTimeout = setTimeout(function() { ajaxFilter(routeName, containerId); }, 400);
            };
            input.addEventListener('input', input._ajaxHandler);
            input.removeEventListener('change', input._changeHandler);
            input._changeHandler = function() {
                ajaxFilter(routeName, containerId);
            };
            input.addEventListener('change', input._changeHandler);
        });
        document.querySelectorAll('.pagination a').forEach(function(link) {
            link.removeEventListener('click', link._ajaxHandler);
            link._ajaxHandler = function(e) {
                e.preventDefault();
                var pagContainer = document.getElementById(containerId);
                pagContainer.style.opacity = '0.5';
                fetch(this.href, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        pagContainer.innerHTML = data.html;
                        pagContainer.style.opacity = '1';
                        bindFilters(routeName, containerId);
                    })
                    .catch(function(err) {
                        console.error('AJAX pagination error:', err);
                        pagContainer.style.opacity = '1';
                    });
            };
            link.addEventListener('click', link._ajaxHandler);
        });
    }

    // Saat modal Form Tahapan ditutup, selalu refresh tabel tracking
    $('#tahapModal').on('hidden.bs.modal', function() {
        window.__penilaianChanged = false;
        ajaxFilter('{{ route("sidang.s3") }}', 'trackingTableContainer');
    });

    bindFilters('{{ route("sidang.s3") }}', 'trackingTableContainer');

    // Select2 untuk pencarian mahasiswa di modal Tambah Judul — inisialisasi saat modal dibuka
    $('#tambahJudulModal').on('shown.bs.modal', function () {
        if (window.jQuery && jQuery.fn.select2) {
            if (!jQuery('#mhsSelect').data('select2')) {
                jQuery('#mhsSelect').select2({
                    theme: 'bootstrap',
                    placeholder: '-- Pilih Mahasiswa --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#tambahJudulModal')
                });
            }
            // Fokus otomatis ke kolom search Select2 agar user bisa langsung mengetik
            setTimeout(function () {
                jQuery('#tambahJudulModal .select2-search__field').first().focus();
            }, 100);
        }
    });

    // Saat mengetik di search Select2, buka dropdown otomatis (tanpa perlu klik dulu)
    $(document).on('input', '#tambahJudulModal .select2-search__field', function () {
        var $select = jQuery('#mhsSelect');
        if ($select.data('select2') && !$select.data('select2').dropdown.isOpen()) {
            $select.select2('open');
        }
    });

    // Auto-open Form Tahapan bila halaman dibuka dengan ?id_judul=..&tahapan=..
    // (dipakai tautan "Lihat Tabel Jadwal Sidang" dari halaman Jadwal Sidang)
    (function () {
        var params = new URLSearchParams(window.location.search);
        var autoId = params.get('id_judul');
        var autoTahapan = params.get('tahapan');
        var autoTab = params.get('tab') || 'jadwal';
        if (autoId && autoTahapan && typeof showTahapForm === 'function') {
            setTimeout(function () {
                showTahapForm(autoTahapan, autoId, autoTab);
            }, 300);
        }
    })();
</script>
@endpush
