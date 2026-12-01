@php
if (!function_exists('getStatusColor')) {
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
                return 'success';
            case 'tidak lulus':
                return 'danger';
            case 'rejected':
            case 'ditolak':
                return 'danger';
            default:
                return 'info';
        }
    }
}

$stagesList = $stages ?? \App\Support\S3Tahapan::stages(($isPer43 ?? false));

// Build grouped headers (rowspan=2 for ungrouped, colspan=N for grouped)
$headerGroups = [];
$hasSubHeader = false;
foreach ($stagesList as $stage) {
    $group = $stage['group'] ?? null;
    if ($group === null) {
        $headerGroups[] = ['label' => $stage['label'], 'stages' => [$stage]];
        continue;
    }
    $last = count($headerGroups) - 1;
    if ($last >= 0 && $headerGroups[$last]['label'] === $group) {
        $headerGroups[$last]['stages'][] = $stage;
    } else {
        $headerGroups[] = ['label' => $group, 'stages' => [$stage]];
    }
}
foreach ($headerGroups as $grp) {
    if (count($grp['stages']) > 1) {
        $hasSubHeader = true;
        break;
    }
}
@endphp
<table id="trackingTable" class="table table-bordered table-hover text-center" style="table-layout: fixed;">
    <colgroup>
        <col style="width: 60px;">
        <col style="width: 140px;">
        <col style="width: 140px;">
        <col style="width: 300px;">
        <col style="width: 160px;">
        @foreach($stagesList as $idx => $stage)
            <col style="width: {{ $loop->last ? '165px' : '125px' }};">
        @endforeach
    </colgroup>
    <thead>
        <tr>
            <th @if($hasSubHeader) rowspan="2" @endif class="align-middle" style="width: 50px;">No</th>
            <th @if($hasSubHeader) rowspan="2" @endif class="align-middle">NIM</th>
            <th @if($hasSubHeader) rowspan="2" @endif class="align-middle">Nama</th>
            <th @if($hasSubHeader) rowspan="2" @endif class="align-middle">Judul</th>
            <th @if($hasSubHeader) rowspan="2" @endif class="align-middle">Prodi</th>
            @foreach($headerGroups as $grp)
                @if(count($grp['stages']) > 1)
                    <th colspan="{{ count($grp['stages']) }}" class="align-middle">{{ $grp['label'] }}</th>
                @else
                    <th @if($hasSubHeader) rowspan="2" @endif class="align-middle">{{ $grp['label'] }}</th>
                @endif
            @endforeach
        </tr>
        @if($hasSubHeader)
            <tr>
                @foreach($headerGroups as $grp)
                    @if(count($grp['stages']) > 1)
                        @foreach($grp['stages'] as $subStage)
                            <th class="align-middle">{{ $subStage['label'] }}</th>
                        @endforeach
                    @endif
                @endforeach
            </tr>
        @endif
        <tr class="tracking-filter-row">
            <th></th>
            <th><input type="text" class="form-control form-control-sm column-search" name="nim" placeholder="Cari..." value="{{ request('nim') }}"></th>
            <th><input type="text" class="form-control form-control-sm column-search" name="nama" placeholder="Cari..." value="{{ request('nama') }}"></th>
            <th><input type="text" class="form-control form-control-sm column-search" name="judul" placeholder="Cari..." value="{{ request('judul') }}"></th>
            <th><input type="text" class="form-control form-control-sm column-search" name="nama_prodi" placeholder="Cari Prodi..." value="{{ request('nama_prodi') }}"></th>
            @foreach($stagesList as $stage)
                @php $colKey = $stage['key']; @endphp
                <th>
                    <select class="form-control form-control-sm column-search" name="{{ $colKey }}">
                        <option value="">Semua</option>
                        <option value="belum diajukan" {{ request($colKey) == 'belum diajukan' ? 'selected' : '' }}>Belum diajukan</option>
                        <option value="diproses di TU Prodi" {{ request($colKey) == 'diproses di TU Prodi' ? 'selected' : '' }}>Diproses di TU Prodi</option>
                        <option value="diproses di fakultas" {{ request($colKey) == 'diproses di fakultas' ? 'selected' : '' }}>Diproses di fakultas</option>
                        <option value="menunggu approve kpps" {{ request($colKey) == 'menunggu approve kpps' ? 'selected' : '' }}>Menunggu Approve KPPS</option>
                        <option value="terjadwal" {{ request($colKey) == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="lulus" {{ request($colKey) == 'lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="tidak lulus" {{ request($colKey) == 'tidak lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                    </select>
                </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse($tracking as $item)
            <tr>
                <td class="align-middle">{{ ($tracking->firstItem() ?? 1) + $loop->index }}</td>
                <td class="align-middle">{{ $item->Nim }}</td>
                <td class="align-middle">{{ $item->nama_mhs }}</td>
                <td class="text-left text-muted">
                    @if(session('auth_user.role') === 'TU Prodi')
                        <a href="{{ route('sidang.s3.ubah-judul', $item->id_judul) }}" class="text-decoration-none">{{ $item->Judul }}</a>
                    @else
                        <a href="#" class="text-decoration-none">{{ $item->Judul }}</a>
                    @endif
                </td>
                <td class="align-middle">{{ $item->nama_prodi ?? '—' }}</td>
                @foreach($stagesList as $stage)
                    @php $val = $item->{$stage['key']} ?? 'belum diajukan'; @endphp
                    <td class="align-middle">
                        <span class="badge bg-{{ getStatusColor($val) }}" role="button" onclick="showTahapForm('{{ $stage['tahapan'] }}', {{ $item->id_judul }})">
                            {{ ucfirst($val) }}
                        </span>
                    </td>
                @endforeach
            </tr>
        @empty
            <tr>
                <td colspan="{{ 5 + count($stagesList) }}" class="text-center text-muted py-4">Tidak ada data progress sidang S3</td>
            </tr>
        @endforelse
    </tbody>
</table>
<div class="mt-3 d-flex justify-content-between align-items-center flex-wrap">
    <div class="d-flex align-items-center mb-2 mb-md-0">
        <label class="mb-0 mr-2 text-muted" style="font-size: 0.875rem; white-space: nowrap;">Tampilkan</label>
        <select class="form-control form-control-sm column-search" name="per_page" style="width: auto; min-width: 70px;">
            @foreach([10, 25, 50, 100] as $n)
                <option value="{{ $n }}" {{ (int) $tracking->perPage() === $n ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
        </select>
        <span class="ml-2 text-muted" style="font-size: 0.875rem; white-space: nowrap;">data per halaman</span>
    </div>
    <div>
        {{ $tracking->links() }}
    </div>
</div>
