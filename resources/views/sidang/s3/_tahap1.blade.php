            {{-- VIEW TAHAP I - WITH TABS FOR TU PRODI/ADMIN/FS --}}
            @if((in_array(session('auth_user.role'), ['TU Prodi', 'Admin', 'FS']) && ! $isFsViewOnlyS2))
            <ul class="nav text-center w-100 d-flex justify-content-center flex-wrap border-bottom-0 mb-3" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold p-0 text-primary" id="persyaratan-tab" data-toggle="tab" href="#persyaratan" role="tab" style="text-decoration: underline;">Persyaratan</a>
                </li>
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="tim-tab" data-toggle="tab" href="#tim" role="tab" style="text-decoration: underline;">Tim Pembimbing dan Penguji</a>
                </li>
                <li class="nav-item mx-2 text-primary font-weight-bold p-0">|</li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold p-0 text-primary" id="jadwal-tab" data-toggle="tab" href="#jadwal" role="tab" style="text-decoration: underline;">Jadwal Sidang & Penilaian</a>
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
                        <span class="warning-file-upload-text">File laporan penelitian disertasi tidak diupload di sistem, tipe file upload pdf max <strong>{{ $strataView === 'S2' ? '10MB' : '2MB' }}</strong></span>
                    </div>
                    <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm text-center mb-0">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th style="width: 50%;">Persyaratan</th>
                                <th style="width: 20%;">Cek Kelengkapan</th>
                                <th style="width: 20%;">Upload File</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($persyaratan && $persyaratan->count() > 0)
                                @foreach($persyaratan as $idx => $item)
                                    @php $syaratId = $item->ID_SYARAT_SIDANG ?? $item->id; @endphp
                                    <tr style="background-color: {{ $idx % 2 == 0 ? '#dbe5f1' : '#e9eef6' }};">
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="text-left"><span>{{ $item->PERSYARATAN ?? $item->NAMA_PERSYARATAN }}</span></td>
                                        <td>
                                            <input type="checkbox" {{ isset($item->STATUS_LENGKAP) && $item->STATUS_LENGKAP === 'y' ? 'checked' : '' }} data-syarat-id="{{ $syaratId }}" {{ $isFsViewOnlyS2 ? 'disabled' : '' }}>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center">
                                                <a href="{{ isset($item->LINK_FILE) && $item->LINK_FILE ? $item->LINK_FILE : '#' }}" target="_blank" class="mr-2 text-primary {{ isset($item->LINK_FILE) && $item->LINK_FILE ? '' : 'd-none' }}" style="font-size: 13px;" id="link-{{ $syaratId }}">Lihat file</a>
                                                <span id="check-{{ $syaratId }}" class="mr-2 text-success {{ isset($item->LINK_FILE) && $item->LINK_FILE && !in_array(session('auth_user.role'), ['FS']) ? '' : 'd-none' }}"><i class="fas fa-check-circle"></i></span>
                                                @if(!in_array(session('auth_user.role'), ['FS']))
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
                        @if(!in_array(session('auth_user.role'), ['FS']))
                        <button type="button" class="btn btn-primary" onclick="window.savePersyaratan('{{ $tahapan }}')">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                        @endif
                    </div>
                </div>

                {{-- TAB: TIM PEMBIMBING & PENGUJI --}}
                <div class="tab-pane fade" id="tim" role="tabpanel">
                    <div class="row">
                        {{-- KIRI: FORM --}}
                        <div class="col-md-6">
                            <div id="timForm" style="display: block;">
                                <div class="text-muted mb-3" style="font-size: 13px;">
                                    Form <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tambah</span>/ Edit <span class="text-danger" style="text-decoration: underline; text-decoration-color: red;">Tim Pembimbing dan Penguji</span>
                                </div>
                                <form id="timSidangForm" method="POST" onsubmit="event.preventDefault(); window.submitTimSidang(event)">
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
                                                            <option value="{{ $user->ID }}" data-nip="{{ $user->NIP_NIM }}">{{ $user->NAMA_LENGKAP }} ({{ $user->NIP_NIM }})</option>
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
                                    <input type="hidden" name="urutan" value="">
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
                                        <button type="button" class="btn btn-secondary" style="font-size: 13px; border-radius: 0;" onclick="resetTimForm('timForm', 'timAddBtn')">Batal</button>
                                        <button type="submit" class="btn btn-primary" style="font-size: 13px; border-radius: 0;">Simpan</button>
                                    </div>
                                </form>
                            </div>
                            <div id="timAddBtn" style="display: none;">
                                <button type="button" class="btn btn-primary btn-sm" {{ isset($ajuan) && $ajuan->status_lulus === 'lulus' ? 'disabled' : '' }} onclick="showAddTimForm('timForm', 'timAddBtn')"><i class="fas fa-plus mr-1"></i> Tambah</button>
                            </div>
                        </div>
                        {{-- KANAN: REPORT --}}
                        <div class="col-md-6">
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

                {{-- TAB: JADWAL SIDANG & PENILAIAN --}}
                <div class="tab-pane fade" id="jadwal" role="tabpanel">
                    <div class="penilaian-toolbar mb-2">
                        <div class="penilaian-filters">
                            <div class="penilaian-filter-field">
                                <label class="text-danger mb-0" for="penilaianSelect" style="text-decoration: underline;">Penilai</label>
                                <div class="penilaian-filter-control">
                                    <select class="form-control select2-search penilaian-select" id="penilaianSelect" onchange="document.getElementById('selectedTimSidangTahap1').value=this.value;clearReferenceRows('penilaianReportBody');filterPenilaian();">
                                        <option value="">-- Pilih Penilai --</option>
                                        @if(isset($timSidang) && $timSidang->count() > 0)
                                            {{-- Penilai biasa dulu; Ketua Sidang diletakkan paling bawah --}}
                                            @foreach($timSidang as $tim)
                                                @if(strtolower(trim($tim->status_tim_sidang ?? '')) === 'ketua sidang') @continue @endif
                                                <option value="{{ $tim->id }}" {{ $tim->id_user_penilai == session('auth_user.id') ? 'selected' : '' }} data-keterangan="{{ $tim->keterangan ?? $tim->status_tim_sidang }}">{{ trim(($tim->Nama . ($tim->nip ? ' ('.$tim->nip.')' : '') . ((($ket = trim((string)($tim->keterangan ?? $tim->status_tim_sidang ?? ''))) !== '') ? ' - '.$ket : ''))) }}</option>
                                            @endforeach
                                            @if($isTuProdiAtauAdmin || $isKetuaSidangTim)
                                                @foreach($timSidang as $tim)
                                                    @if(strtolower(trim($tim->status_tim_sidang ?? '')) !== 'ketua sidang') @continue @endif
                                                    <option value="{{ $tim->id }}" {{ $tim->id_user_penilai == session('auth_user.id') ? 'selected' : '' }} data-keterangan="{{ $tim->keterangan ?? $tim->status_tim_sidang }}">{{ trim(($tim->Nama . ($tim->nip ? ' ('.$tim->nip.')' : '') . ((($ket = trim((string)($tim->keterangan ?? $tim->status_tim_sidang ?? ''))) !== '') ? ' - '.$ket : ''))) }}</option>
                                                @endforeach
                                            @endif
                                        @endif
                                    </select>
                                    <input type="hidden" id="selectedTimSidangTahap1" value="">
                                </div>
                            </div>
                            <div class="penilaian-filter-field penilaian-filter-field--sm">
                                <label class="text-danger mb-0 text-nowrap" for="formFilterSelect" style="text-decoration: underline; text-decoration-color: red;">No Form</label>
                                <div class="penilaian-filter-control">
                                    <select class="form-control select2-search penilaian-select" id="formFilterSelect" onchange="filterPenilaian()">
                                        <option value="">-- Pilih No Form --</option>
                                        @if(isset($pointPenilaian) && $pointPenilaian->count() > 0)
                                            @foreach($pointPenilaian as $form)
                                                <option value="{{ $form->no_form }}">{{ $form->no_form }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- REPORT PENILAIAN --}}
                    <div class="mt-4 table-responsive">
                        <table class="table table-bordered table-sm text-center">
                            <thead style="background-color: #6998d3; color: white;">
                                <tr>
                                    <th style="width: 6%;">No</th>
                                    <th style="width: {{ $showKeterangan ? '30%' : '24%' }};"><span class="text-danger text-decoration-underline">Parameter Nilai</span></th>
                                    @if($showKeterangan)
                                    <th style="width: 22%;"><span class="text-danger text-decoration-underline">Keterangan</span></th>
                                    @endif
                                    @if($showBobot)
                                    <th style="width: 10%;"><span class="text-danger text-decoration-underline">Bobot (dalam %)</span></th>
                                    @endif
                                    <th style="width: 12%;"><span class="text-danger text-decoration-underline">{{ $isProdi123 ? 'Nilai Huruf' : ($isProdi124 ? 'Nilai (Range 1 - 100)' : 'Nilai (Range 1 - 5)') }}</span></th>
                                    @if($isProdi123)
                                    <th style="width: 10%;"><span class="text-danger text-decoration-underline">Status Lulus</span></th>
                                    @endif
                                    <th style="width: {{ $isProdi123 ? '40%' : '35%' }};"><span class="text-danger text-decoration-underline">Catatan</span></th>
                                </tr>
                            </thead>
                                 <tbody id="penilaianReportBody">
                                    <tr id="penilaianEmptyRow" style="background-color: #dbe5f1;">
                                        <td colspan="{{ 4 + ($showKeterangan ? 1 : 0) + ($showBobot ? 1 : 0) + ($isProdi123 ? 1 : 0) }}" class="text-center text-muted">Pilih No Form untuk melihat parameter penilaian</td>
                                    </tr>
                                    @if(isset($allPointPenilaian) && $allPointPenilaian->count() > 0)
                                        @php $rowNum = 0; @endphp
                                        @foreach($allPointPenilaian as $point)
                                            @php
                                                $existingRecords = (isset($penilaian) && $penilaian->count() > 0) ? $penilaian->where('id_penilaian', $point->id) : collect();
                                            @endphp
                                            @unless($penilaianSelesai && ! $isNilaiTerkunci)
                                            @php $rowNum++; @endphp
                                             <tr style="background-color: {{ $rowNum % 2 == 0 ? '#e9eef6' : '#dbe5f1' }}; display: none;" class="penilaian-data-row" data-id-penilai="" data-no-form="{{ $point->no_form }}" data-point-id="{{ $point->id }}" data-status-catatan="{{ $point->status_catatan }}" data-bobot="{{ $point->bobot ?? '' }}">
                                                <td>{{ $rowNum }}</td>
                                                <td><span class="text-danger text-decoration-underline">{{ $point->penilaian }}</span></td>
                                                @if($showKeterangan)
                                                <td class="text-left col-ket-reguler"><span class="text-muted" style="font-size: 13px;">{{ $point->keterangan ?? '-' }}</span></td>
                                                @endif
                                                @if($showBobot)
                                                <td class="text-center col-bobot-reguler">{{ $point->bobot ?? '-' }}</td>
                                                @endif
                                                <td class="col-nilai-reguler">
                                                    @if($isProdi123)
                                                    <select class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;">
                                                        <option value="">Pilih</option>
                                                        @foreach(\App\Services\NilaiSidang::HURUF as $huruf)
                                                        <option value="{{ $huruf }}">{{ $huruf }}</option>
                                                        @endforeach
                                                    </select>
                                                    @elseif($isProdi121)
                                                    <select class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;">
                                                        <option value="">Pilih</option>
                                                        @foreach(\App\Services\NilaiSidang::SKALA_121 as $optVal => $optLabel)
                                                        <option value="{{ $optVal }}">{{ $optLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @else
                                                    <input type="text" inputmode="decimal" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" value="" min="1" max="{{ $isProdi124 ? 100 : 5 }}">
                                                    @endif
                                                </td>
                                                @if($isProdi123)
                                                <td>
                                                    <select class="form-control form-control-sm status-lulus-input" style="width: 100px; margin: auto;">
                                                        <option value="">Pilih</option>
                                                        <option value="LULUS">LULUS</option>
                                                        <option value="TIDAK LULUS">TIDAK LULUS</option>
                                                    </select>
                                                </td>
                                                @endif
                                                <td>
                                                    <textarea class="form-control form-control-sm catatan-input" rows="2"></textarea>
                                                </td>
                                            </tr>
                                            @endunless
                                            @foreach($existingRecords as $existing)
                                                @php $rowNum++; @endphp
                                                <tr style="background-color: {{ $rowNum % 2 == 0 ? '#e9eef6' : '#dbe5f1' }}; display: none;" class="penilaian-data-row" data-id-penilai="{{ $existing->id_tim_sidang }}" data-no-form="{{ $point->no_form }}" data-point-id="{{ $point->id }}" data-status-catatan="{{ $point->status_catatan }}" data-bobot="{{ $point->bobot ?? '' }}">
                                                    <td>{{ $rowNum }}</td>
                                                    <td><span class="text-danger text-decoration-underline">{{ $point->penilaian }}</span></td>
                                                    @if($showKeterangan)
                                                    <td class="text-left col-ket-reguler"><span class="text-muted" style="font-size: 13px;">{{ $point->keterangan ?? '-' }}</span></td>
                                                    @endif
                                                    @if($showBobot)
                                                    <td class="text-center col-bobot-reguler">{{ $point->bobot ?? '-' }}</td>
                                                    @endif
                                                    <td class="col-nilai-reguler">
                                                        @if($isProdi123)
                                                        @php $existingHuruf = strtoupper(trim((string) $existing->getAttribute('NILAI_HURUF'))); @endphp
                                                        <select class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;">
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::HURUF as $huruf)
                                                            <option value="{{ $huruf }}" {{ $existingHuruf === $huruf ? 'selected' : '' }}>{{ $huruf }}</option>
                                                            @endforeach
                                                        </select>
                                                        @elseif($isProdi121)
                                                        @php $existing121 = $existing->Nilai === null ? '' : (string) (float) str_replace(',', '.', (string) $existing->Nilai); @endphp
                                                        <select class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;">
                                                            <option value="">Pilih</option>
                                                            @foreach(\App\Services\NilaiSidang::SKALA_121 as $optVal => $optLabel)
                                                            <option value="{{ $optVal }}" {{ (string) $existing121 === (string) $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <input type="text" inputmode="decimal" class="form-control form-control-sm nilai-input" style="width: 80px; margin: auto;" value="{{ $existing->Nilai === null ? '' : str_replace('.', ',', (string) $existing->Nilai) }}" min="1" max="{{ $isProdi124 ? 100 : 5 }}">
                                                        @endif
                                                    </td>
                                                    @if($isProdi123)
                                                    @php $existingStatus = strtoupper(trim((string) $existing->getAttribute('STATUS_LULUS'))); @endphp
                                                    <td>
                                                        <select class="form-control form-control-sm status-lulus-input" style="width: 100px; margin: auto;">
                                                            <option value="">Pilih</option>
                                                            <option value="LULUS" {{ $existingStatus === 'LULUS' ? 'selected' : '' }}>LULUS</option>
                                                            <option value="TIDAK LULUS" {{ $existingStatus === 'TIDAK LULUS' ? 'selected' : '' }}>TIDAK LULUS</option>
                                                        </select>
                                                    </td>
                                                    @endif
                                                    <td>
                                                        <textarea class="form-control form-control-sm catatan-input" rows="2">{{ $existing->catatan }}</textarea>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    @endif
                            </tbody>
                        </table>
                    </div>
                    {{-- STATUS LULUS --}}
                    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                        <div class="d-flex flex-column" style="gap: 8px;">
                            @if($isProdi123 && !in_array(session('auth_user.role'), ['FS']))
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <span class="font-weight-bold" style="min-width: 90px;">Nilai</span>
                                <select class="form-control form-control-sm border-dark rounded-0" id="nilaiHurufDisplay" style="width: 150px; max-width: 100%;" {{ $isNilaiTerkunciUi ?? false ? 'disabled' : '' }}>
                                    <option value="">Pilih Nilai</option>
                                    @foreach($nilaiHurufOptions as $nh)
                                        <option value="{{ $nh }}" {{ $ajuanNilaiHuruf === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @elseif($isProdi125 && !in_array(session('auth_user.role'), ['FS']))
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <span class="font-weight-bold" style="min-width: 135px;">IP</span>
                                <input type="number" step="0.01" min="0" max="4" class="form-control form-control-sm border-dark rounded-0" id="ip125Display" value="{{ $ajuanIp }}" placeholder="0.00" style="width: 150px; max-width: 100%;" {{ $isNilaiTerkunciUi ?? false ? 'disabled' : '' }}>
                                <small class="text-muted">*IP sebelum ujian sidang</small>
                            </div>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <span class="font-weight-bold" style="min-width: 135px;">Nilai Tugas Akhir</span>
                                <select class="form-control form-control-sm border-dark rounded-0" id="nilaiTa125Display" style="width: 150px; max-width: 100%;" {{ $isNilaiTerkunciUi ?? false ? 'disabled' : '' }}>
                                    <option value="">Pilih Nilai</option>
                                    @foreach($nilaiHurufOptions as $nh)
                                        <option value="{{ $nh }}" {{ $ajuanNilaiHuruf === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <span class="font-weight-bold" style="min-width: 135px;">Nilai Ujian Sarjana</span>
                                <select class="form-control form-control-sm border-dark rounded-0" id="nilaiUs125Display" style="width: 150px; max-width: 100%;" {{ $isNilaiTerkunciUi ?? false ? 'disabled' : '' }}>
                                    <option value="">Pilih Nilai</option>
                                    @foreach($nilaiHurufOptions as $nh)
                                        <option value="{{ $nh }}" {{ $ajuanNilaiHuruf2 === $nh ? 'selected' : '' }}>{{ $nh }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <span class="font-weight-bold" style="min-width: 90px;">Status Lulus</span>
                                @if(!in_array(session('auth_user.role'), ['FS']))
                                <select class="form-control form-control-sm border-dark rounded-0" id="statusLulusDisplay" style="width: 150px; max-width: 100%;" {{ ($isNilaiTerkunciUi ?? false) || !$isTuProdiAtauAdmin ? 'disabled' : '' }}>
                                <option value="" {{ (!isset($ajuan) || !$ajuan->status_lulus) ? 'selected' : '' }}>Pilih status</option>
                                @if($isProdi123)
                                <option value="LULUS" {{ (isset($ajuan) && strtolower(trim((string) $ajuan->status_lulus)) === 'lulus') ? 'selected' : '' }}>LULUS</option>
                                <option value="TIDAK LULUS" {{ (isset($ajuan) && strtolower(trim((string) $ajuan->status_lulus)) === 'tidak lulus') ? 'selected' : '' }}>TIDAK LULUS</option>
                                @else
                                <option value="lulus" {{ (isset($ajuan) && $ajuan->status_lulus === 'lulus') ? 'selected' : '' }}>Lulus</option>
                                <option value="tidak lulus" {{ (isset($ajuan) && $ajuan->status_lulus === 'tidak lulus') ? 'selected' : '' }}>Tidak Lulus</option>
                                @endif
                            </select>
                            @else
                            <span class="font-weight-bold ml-2 text-uppercase" style="color: {{ (isset($ajuan) && $ajuan->status_lulus === 'lulus') ? '#28a745' : ((isset($ajuan) && $ajuan->status_lulus === 'tidak lulus') ? '#dc3545' : '#6c757d') }};">{{ isset($ajuan) && $ajuan->status_lulus ? getAjuanDisplayStatus($ajuan) : 'Belum ditentukan' }}</span>
                            @endif
                            </div>
                        </div>
                        @unless($isProdi123)
                        <div class="d-flex align-items-center flex-wrap" id="nilaiRataRataReportWrap" style="gap: 10px;">
                            <span class="font-weight-bold" style="font-size: 13px;">Nilai Rata-rata</span>
                            <input type="text" id="nilaiRataRataReport" class="form-control form-control-sm border-dark rounded-0 text-center font-weight-bold bg-light" style="width: 90px;" value="-" readonly {{ (!$isTuProdiAtauAdmin && !$isKetuaSidangTim) ? 'disabled' : '' }}>
                        </div>
                        @endunless
                        {{-- TU Prodi: tombol Kunci Nilai tersembunyi sampai penilai
                             terpilih ber-keterangan "Ketua Sidang" (data-lock-gate +
                             syncLockNilaiGate), lalu disabled sampai nilai seluruh
                             penilai lengkap.
                             Admin: tombol SELALU tampil (bisa kunci berulang).
                             Pembimbing/Penguji biasa: tombol saat belum terkunci,
                             badge setelah terkunci.
                             FS: tidak ada tombol. --}}
                        @if(!in_array(session('auth_user.role'), ['FS']))
                        <div class="d-flex align-items-center">
                            @if($isNilaiTerkunci)
                            <span class="badge bg-success mr-2 px-2 py-1" style="font-size: 12px;"><i class="fas fa-lock mr-1"></i> Nilai Terkunci</span>
                            @endif
                            <span class="lock-nilai-wrap" id="lockNilaiBtnWrap" @if($isGateLockNilai) style="display:none;" @endif data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" data-template='<div class="tooltip lock-nilai-tooltip" role="tooltip"><div class="tooltip-inner text-left">{0}</div></div>' tabindex="0" title="Kunci Nilai"><button type="button" id="lockNilaiBtn" class="btn btn-sm btn-success mr-2 px-2 py-0" onclick="lockNilai('{{ $tahapan }}', 'penilaianReportBody', 'statusLulusDisplay', 'lockNilaiBtn')" title="Kunci Nilai" {{ $isNilaiTerkunciUi ? 'disabled' : '' }} @if($isGateLockNilai) data-lock-gate="1" style="display:none;" @endif><i class="fas fa-lock"></i> Kunci Nilai</button></span>
                            <button type="button" id="saveStatusKetuaBtn" class="btn btn-sm btn-outline-secondary px-3" style="display:none;" onclick="saveStatusLulusFrom('statusLulusDisplay')"><i class="fas fa-save mr-1"></i> Simpan Status</button>
                            <button type="button" id="savePenilaianBtn" class="btn btn-primary" style="font-size: 14px;" onclick="savePenilaianTahap1()" {{ $isNilaiTerkunciUi ? 'disabled' : '' }}>Simpan</button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @else
            {{-- VIEW TAHAP I - MAHASISWA/PEMBIMBING/PENGUJI (ORIGINAL) --}}
            <div class="font-weight-bold mb-2 p-0 text-muted" style="margin-left: 10px;">Pembimbing</div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-4">
                    <thead style="background-color: #6998d3; color: white;">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 25%;">NIP</th>
                            <th style="width: 45%;">Nama</th>
                            <th style="width: 25%;"><span class="text-danger text-decoration-underline">Keterangan</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $pembimbingList = $timSidang ? $timSidang->filter(fn($t) => str_contains($t->status_tim_sidang ?? '', 'Pembimbing')) : collect(); @endphp
                        @if($pembimbingList->count() > 0)
                            @foreach($pembimbingList as $idx => $pembimbing)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $pembimbing->nip }}</td>
                                    <td><span class="text-danger text-decoration-underline">{{ $pembimbing->Nama }}</span></td>
                                    <td><span class="text-danger text-decoration-underline">{{ $pembimbing->keterangan ?? 'Ketua Pembimbing' }}</span></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-muted">Belum ada data pembimbing</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="font-weight-bold mb-2 p-0 text-muted" style="margin-left: 10px;">Nilai</div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-4">
                    <thead style="background-color: #6998d3; color: white;">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 45%;"><span class="text-danger text-decoration-underline">Parameter Penilaian</span></th>
                            <th style="width: 15%;"><span class="text-danger text-decoration-underline">Nilai</span></th>
                            <th style="width: 35%;"><span class="text-danger text-decoration-underline">Catatan</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($penilaian && $penilaian->count() > 0)
                            @foreach($penilaian as $idx => $nilai)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><span class="text-danger text-decoration-underline">{{ $nilai->nama_penilaian }}</span></td>
                                <td>{{ $nilai->Nilai }}</td>
                                <td>{{ $nilai->catatan }}</td>
                            </tr>
                            @endforeach
                        @else
                        <tr>
                            <td colspan="4" class="text-muted">Belum ada data penilaian</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex align-items-center mb-2" style="margin-left: 10px;">
                <span class="mr-4">Status Lulus</span>
                @if(isset($ajuan) && $ajuan->status_lulus)
                    <span class="badge bg-{{ getStatusColor(getAjuanDisplayStatus($ajuan)) }}">{{ getAjuanDisplayStatus($ajuan) }}</span>
                @else
                    <select class="form-control form-control-sm border-dark rounded-0" id="statusLulusDisplay2" style="width: 150px;">
                        <option value="">Pilih status</option>
                        <option value="lulus">Lulus</option>
                        <option value="tidak lulus">Tidak Lulus</option>
                    </select>
                    <button type="button" class="btn btn-primary ml-2" style="font-size: 13px; border-radius: 0;" onclick="saveStatusLulus2()">Simpan</button>
                @endif
            </div>
            @endif
