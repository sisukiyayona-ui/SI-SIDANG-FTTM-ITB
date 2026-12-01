@extends('layouts.master')

@section('title', 'Progress Sidang - SI SIDANG FTTM ITB')
@section('page_title', 'Progress Sidang')
@section('body_class', 'master-ui')

@section('breadcrumb')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item active">Progress Sidang</li>
    </ol>
@endsection

@section('content')
    <!-- Info Mahasiswa -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <strong>Nama:</strong> {{ session('auth_user.nama_lengkap') }}
                </div>
                <div class="col-md-4">
                    <strong>NIM:</strong> {{ session('auth_user.nip_nim') }}
                </div>
                <div class="col-md-4">
                    <strong>Strata:</strong> {{ $strata }} ({{ $strataMeta['label'] }})
                </div>
            </div>
        </div>
    </div>

    <!-- Tracking Progress Sidang -->
    <div id="trackingCard" class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-tasks mr-2"></i>Tracking Progress Sidang
                    <span class="badge ml-1" style="background-color: {{ $strataMeta['color'] }}; font-size: 12px; vertical-align: middle;">{{ $strata }} &middot; {{ $strataMeta['label'] }}</span>
                </h5>
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-primary mr-2" data-toggle="modal" data-target="#tambahJudulModal" {{ $juduls && $juduls->count() > 0 ? 'disabled' : '' }}>
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                @if($juduls && $juduls->count() > 1)
                    <div class="form-group mb-0">
                        <select class="form-control" onchange="window.location.href='{{ route('mahasiswa.set-judul', '__ID__') }}'.replace('__ID__', this.value)">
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
        <div class="card-body">
            <style>
                #trackingCard .badge {
                    white-space: normal;
                }
                #trackingCard td {
                    word-break: break-word;
                }
            </style>
            <div class="table-responsive">
                <!-- Kolom mengikuti strata mahasiswa yang login (S1/S2/S3) -->
                <table id="trackingTable" class="table table-bordered table-hover text-center" style="table-layout: fixed;">
                    <colgroup>
                        <col style="width: 300px;">
                        <col style="width: 160px;">
                        @foreach($stages as $stage)
                        <col style="width: {{ $strata === 'S2' ? '160px' : '125px' }};">
                        @endforeach
                    </colgroup>
                    <thead style="background-color: #6998d3; color: white;">
                        <tr>
                            <th rowspan="{{ $hasSubHeader ? 2 : 1 }}" class="align-middle">Judul</th>
                            <th rowspan="{{ $hasSubHeader ? 2 : 1 }}" class="align-middle">Prodi</th>
                            @foreach($headerGroups as $group)
                                @if(count($group['stages']) > 1)
                                    <th colspan="{{ count($group['stages']) }}" class="align-middle">{{ $group['label'] }}</th>
                                @else
                                    <th rowspan="{{ $hasSubHeader ? 2 : 1 }}" class="align-middle">{{ $group['label'] }}</th>
                                @endif
                            @endforeach
                        </tr>
                        @if($hasSubHeader)
                        <tr>
                            @foreach($headerGroups as $group)
                                @if(count($group['stages']) > 1)
                                    @foreach($group['stages'] as $stage)
                                        <th class="align-middle" style="background-color: #9fbce4; color: white;">{{ $stage['label'] }}</th>
                                    @endforeach
                                @endif
                            @endforeach
                        </tr>
                        @endif
                        <tr class="tracking-filter-row" style="background-color: #f8f9fa;">
                            <th><input type="text" class="form-control form-control-sm column-search" placeholder="Cari..." data-col="0" style="color: #495057;"></th>
                            <th><input type="text" class="form-control form-control-sm column-search" placeholder="Cari Prodi..." data-col="1" style="color: #495057;"></th>
                            @foreach($stages as $stage)
                            <th>
                                <select class="form-control form-control-sm column-search" data-col="{{ $loop->index + 2 }}" style="color: #495057;">
                                    <option value="">Semua</option>
                                    <option value="belum diajukan">Belum diajukan</option>
                                    <option value="diproses di tu prodi">Diproses di TU Prodi</option>
                                    @if($strata !== 'S2')
                                    <option value="diproses di fakultas">Diproses di Fakultas</option>
                                    @endif
                                    @if($strata === 'S3')
                                    <option value="menunggu approve kpps">Menunggu Approve KPPS</option>
                                    @endif
                                    <option value="terjadwal">Terjadwal</option>
                                    @if($strata !== 'S2')
                                    <option value="lulus">Lulus</option>
                                    <option value="tidak lulus">Tidak lulus</option>
                                    @endif
                                    @if($strata === 'S2')
                                    <option value="lulus sidang magister">LULUS Sidang Magister</option>
                                    <option value="tidak lulus sidang magister">TIDAK LULUS Sidang Magister</option>
                                    <option value="mengulangi sidang magister">Mengulangi Sidang Magister</option>
                                    @endif
                                </select>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tracking as $item)
                            <tr>
                                <td class="text-left text-muted">
                                    <a href="{{ route('mahasiswa.ubah-judul', $item->id_judul) }}" class="text-decoration-none text-primary" title="Lihat riwayat perubahan judul">{{ $item->Judul }}</a>
                                </td>
                                <td class="align-middle">{{ $item->nama_prodi ?? '—' }}</td>
                                @foreach($stages as $stage)
                                    @php $statusValue = $item->{$stage['key']} ?? 'belum diajukan'; @endphp
                                    <td class="align-middle">
                                        <span class="badge bg-{{ getStatusColor($statusValue) }}" role="button" onclick="showTahapForm(@js($stage['tahapan']), @js($item->id_judul))">
                                            {{ mhsStatusLabel($statusValue) }}
                                        </span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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

    <!-- Modal Tambah Judul (Mahasiswa) -->
    <div class="modal fade" id="tambahJudulModal" tabindex="-1" role="dialog" aria-labelledby="tambahJudulModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content tambah-judul-modal">
                <form action="{{ route('mahasiswa.store-judul') }}" method="POST">
                    @csrf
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
                                    <label class="fw-semibold">Nama <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" value="{{ session('auth_user.nama_lengkap') }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="fw-semibold">NIM</label>
                                    <input type="text" class="form-control form-control-lg" value="{{ session('auth_user.nip_nim') }}" readonly>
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

@push('scripts')
<script>
    const stageLabels = @json($stageLabels);

    function getTahapLabelJS(tahapan) {
        return stageLabels[tahapan] || tahapan;
    }

    function showTahapForm(tahapan, idJudul, activeTab) {
        const title = document.getElementById('tahapTitle');
        const content = document.getElementById('tahapFormContent');
        
        title.textContent = getTahapLabelJS(tahapan);
        if (window.AppLoader) window.AppLoader.show('Memuat form tahapan...');
        
        var url = `/mahasiswa/tahap/${encodeURIComponent(tahapan)}?_=${new Date().getTime()}`;
        if (idJudul) {
            url += `&id_judul=${idJudul}`;
        }
        
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const formContent = doc.querySelector('.tahap-container');
                if (formContent) {
                    content.innerHTML = formContent.outerHTML;
                    content.querySelectorAll('script').forEach(function(oldScript) {
                        var newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(function(attr) {
                            newScript.setAttribute(attr.name, attr.value);
                        });
                        newScript.textContent = oldScript.textContent;
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                } else if (html.includes('tahap-container')) {
                    content.innerHTML = html;
                    content.querySelectorAll('script').forEach(function(oldScript) {
                        var newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(function(attr) {
                            newScript.setAttribute(attr.name, attr.value);
                        });
                        newScript.textContent = oldScript.textContent;
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                } else {
                    content.innerHTML = '<p class="text-center text-muted py-4">Form tidak tersedia untuk tahapan ini.</p>';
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

    function filterTrackingTable() {
        const filters = Array.from(document.querySelectorAll('#trackingTable .column-search')).map(input => ({
            colIndex: parseInt(input.dataset.col),
            value: input.value.toLowerCase()
        }));

        document.querySelectorAll('#trackingTable tbody tr').forEach(row => {
            const cells = row.querySelectorAll('td');
            if (!cells || cells.length === 0) return;
            let isMatch = true;
            filters.forEach(filter => {
                if (filter.value && cells[filter.colIndex]) {
                    const cellText = cells[filter.colIndex].textContent.toLowerCase().trim();
                    if (!cellText.includes(filter.value)) {
                        isMatch = false;
                    }
                }
            });
            row.style.display = isMatch ? '' : 'none';
        });
    }

    document.querySelectorAll('#trackingTable .column-search').forEach(input => {
        input.addEventListener('input', filterTrackingTable);
        input.addEventListener('change', filterTrackingTable);
    });

    // Event listener untuk reload dashboard ketika modal tahapan ditutup
    $('#tahapModal').on('hidden.bs.modal', function() {
        // Reload dashboard untuk update status terbaru
        location.reload();
    });
</script>
@endpush

@php
function getStatusColor($status) {
    $s = strtolower($status ?? '');
    switch($s) {
        case 'belum diajukan':
            return 'secondary';
        case 'diproses di tu prodi':
            return 'warning';
        case 'diproses di fakultas':
            return 'orange';
        case 'menunggu pelaksanaan sidang':
        case 'menunggu approve kpps':
            return 'purple';
        case 'terjadwal':
            return 'primary';
        case 'dalam proses':
            return 'warning';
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

function mhsStatusLabel($status) {
    $s = strtolower(trim((string) $status));
    switch ($s) {
        case 'lulus sidang magister':
            return 'LULUS Sidang Magister';
        case 'tidak lulus sidang magister':
            return 'TIDAK LULUS Sidang Magister';
        case 'mengulangi sidang magister':
            return 'Mengulangi Sidang Magister';
        case '':
        case 'belum diajukan':
            return 'Belum Diajukan';
        case 'diproses di tu prodi':
            return 'Diproses di TU Prodi';
        case 'terjadwal':
            return 'Terjadwal';
        default:
            return ucfirst($s);
    }
}
@endphp