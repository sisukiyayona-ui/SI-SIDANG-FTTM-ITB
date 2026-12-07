            border-left-color: #ef4444;
            color: #fecaca;
        }
    </style>

    <!-- Modal Tambah No SK -->
    <div class="modal fade" id="skModal" tabindex="-1" role="dialog" aria-labelledby="skModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="skForm" method="POST" action="{{ route('sidang.sk.store') }}" onsubmit="event.preventDefault(); window.submitSkForm(event)">
                    @csrf
                    <input type="hidden" name="id_judul" id="skIdJudul" value="{{ $idJudul }}">
                    <input type="hidden" name="tahapan_sidang" id="skTahapan" value="{{ $tahapan }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="skModalLabel"><i class="fas fa-file-alt mr-2"></i>Tambah No SK</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>No SK</label>
                            <input type="text" name="no_sk" class="form-control" placeholder="Masukkan No SK (kosongkan jika tidak ada)">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Abstrak -->
    <div class="modal fade" id="abstrakModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
                <div class="modal-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; padding: 14px 20px;">
                    <h6 class="modal-title font-weight-bold mb-0" style="color: #333;"><i class="fas fa-file-alt mr-2"></i>Abstrak Penelitian</h6>
                    <button type="button" class="close" aria-label="Close" style="margin-right: -8px;" onclick="$('#abstrakModal').modal('hide');">
                        <span aria-hidden="true" style="font-size: 20px;">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 24px;">
                    <div style="text-align: justify; line-height: 1.8; color: #333; font-size: 14px; background-color: #f8f9fa; padding: 20px; border-radius: 6px; border-left: 4px solid #6998d3;">
                        {{ $abstrakText }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Kirim Notifikasi KPPS -->
    <div class="modal fade" id="modalKonfirmasiKirimNotif" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; border: none;">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a5f, #1a1f6e); color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title"><i class="fas fa-envelope mr-2"></i>Konfirmasi Kirim Notifikasi</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-envelope-open-text" style="font-size: 3rem; color: #f59e0b; opacity: 0.8;"></i>
                    </div>
                    <p style="font-size: 1rem; color: #333; margin-bottom: 8px;">Kirim notifikasi email approve ke anggota KPPS yang belum approve?</p>
                    <p class="text-muted" style="font-size: 0.85rem;">Email hanya akan dikirim ke anggota yang belum melakukan approve.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0" style="gap: 10px;">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="button" class="btn btn-warning px-4" onclick="doKirimNotifikasiApprove()" style="border-radius: 8px;"><i class="fas fa-paper-plane mr-1"></i> Ya, Kirim</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Lihat Usulan Perbaikan -->
    <div class="modal fade" id="usulanPerbaikanModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
                <div class="modal-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; padding: 14px 20px;">
                    <h6 class="modal-title font-weight-bold mb-0" style="color: #333;"><i class="fas fa-tasks mr-2"></i>Detail Usulan Perbaikan</h6>
                    <button type="button" class="close" aria-label="Close" style="margin-right: -8px;" onclick="$('#usulanPerbaikanModal').modal('hide');">
                        <span aria-hidden="true" style="font-size: 20px;">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 24px;">
                    <div style="text-align: justify; line-height: 1.8; color: #333; font-size: 14px; background-color: #f8f9fa; padding: 20px; border-radius: 6px; border-left: 4px solid #6998d3;">
                        <span id="usulanPerbaikanIsi" style="white-space: pre-wrap;"></span>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 py-1" onclick="$('#usulanPerbaikanModal').modal('hide');">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4" style="line-height: 1.2;">
        <div class="d-flex">
            <div style="width: 70px; flex-shrink: 0;" class="font-weight-bold font-sm">Nama</div>
            <div class="mr-1"> :</div>
            <div class="flex-grow-1" style="min-width: 0; overflow-wrap: anywhere;"><span>{{ $nama }}</span></div>
        </div>
        <div class="d-flex mt-1">
            <div style="width: 70px; flex-shrink: 0;" class="font-weight-bold font-sm">NIM</div>
            <div class="mr-1"> :</div>
            <div class="flex-grow-1" style="min-width: 0; overflow-wrap: anywhere;"><span>{{ $nim }}</span></div>
        </div>
        <div class="d-flex mt-1">
            <div style="width: 70px; flex-shrink: 0;" class="font-weight-bold font-sm">Judul</div>
            <div class="mr-1"> :</div>
            <div class="flex-grow-1" style="min-width: 0; overflow-wrap: anywhere;"><span>{{ $judulText }}</span></div>
        </div>
        @if($abstrakText)
        <div class="d-flex mt-1">
            <div style="width: 70px; flex-shrink: 0;" class="font-weight-bold font-sm">Abstrak</div>
            <div class="mr-1"> :</div>
            <div class="flex-grow-1" style="min-width: 0;">
                <a href="#" onclick="$('#abstrakModal').modal('show'); return false;" class="text-primary" style="font-size: 13px; text-decoration: underline;">
                    <i class="fas fa-file-alt mr-1"></i>Lihat Abstrak
                </a>
            </div>
        </div>
        @endif
    </div>

    <div class="tahap-tabs-wrap">
