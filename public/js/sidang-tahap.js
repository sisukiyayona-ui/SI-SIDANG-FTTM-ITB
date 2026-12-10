var persyaratanFiles = {};
var isNilaiTerkunci = false, isNilaiTerkunciUi = false, isDataTerkunci = false, isTUPandi = false;
var isLockGateActive = false, KELENGKAPAN_NILAI = {}, PESAN_KELENGKAPAN = '', isKppsGateBlocking = false;
var isFsViewOnlyS2 = false, isS1 = false, isS2 = false, isS2ScoreReadOnly = false, kodeProdi = null;
var isProdi123 = false, isProdi121 = false, isProdi226 = false, isProdi124 = false, isProdi125 = false, isProdi125S1 = false, isS1Ta = false, isUjianKonfirmasi = false, isSidangDoktorPer43 = false;
var isKetuaSidangLogin = false, PESAN_KPPS_GATE = '', _allAjuanData = [];

window.__syncTahapConfig = function () {
    var C = window.TahapConfig || {};
    persyaratanFiles = {};
    isNilaiTerkunci = !!C.isNilaiTerkunci;
    isNilaiTerkunciUi = !!C.isNilaiTerkunciUi;
    isDataTerkunci = !!C.isDataTerkunci;
    isTUPandi = !!C.isTUPandi;
    isLockGateActive = !!C.isLockGateActive;
    KELENGKAPAN_NILAI = C.kelengkapanNilai || {};
    PESAN_KELENGKAPAN = C.pesanKelengkapan || '';
    isKppsGateBlocking = !!C.isKppsGateBlocking;
    isFsViewOnlyS2 = !!C.isFsViewOnlyS2;
    isS1 = !!C.isS1;
    isS2 = !!C.isS2;
    isS2ScoreReadOnly = !!C.isS2ScoreReadOnly;
    kodeProdi = C.kodeProdi || null;
    isProdi123 = !!C.isProdi123;
    isProdi121 = !!C.isProdi121;
    isProdi226 = !!C.isProdi226;
    isProdi124 = !!C.isProdi124;
    isProdi125 = !!C.isProdi125;
    isProdi125S1 = !!C.isProdi125S1;
    isS1Ta = !!C.isS1Ta;
    isUjianKonfirmasi = !!C.isUjianKonfirmasi;
    isSidangDoktorPer43 = !!C.isSidangDoktorPer43;
    isKetuaSidangLogin = !!C.isKetuaSidangLogin;
    PESAN_KPPS_GATE = C.pesanKppsGate || '';
    _allAjuanData = C.allAjuanJson || [];
};
function isPublikasiFormNo(noForm) {
    return isProdi125S1 && /publikasi/i.test(String(noForm || ''));
}

function togglePublikasiColumns(tbodyId, noForm) {
    if (!isProdi125S1) return;
    var tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    var table = tbody.closest('table');
    if (!table) return;
    var isPub = isPublikasiFormNo(noForm);

    table.querySelectorAll('.col-cek-makalah').forEach(function(el) {
        el.style.display = isPub ? '' : 'none';
    });
    table.querySelectorAll('.col-nilai-reguler, .col-bobot-reguler, .col-ket-reguler').forEach(function(el) {
        el.style.display = isPub ? 'none' : '';
    });
}

// Ketua Sidang bisa menginput/mengedit nilai Pembimbing & Penguji (sama seperti TU Prodi).

var isViewOnlyPenilai = false;

var PESAN_BELUM_DISIMPAN = 'Nilai Anda belum disimpan. Simpan terlebih dahulu sebelum mengunci nilai.';
var PESAN_KETUA_SIDANG = 'Anda Ketua Sidang. Lihat rekap nilai seluruh penilai di atas, pilih Status Kelulusan, lalu kunci nilai.';

// TU Prodi/Admin bisa memilih Ketua Sidang di dropdown Penilai, tapi Ketua
// Sidang tidak punya baris nilai, jadi tabelnya harus langsung dikosongkan.
function isPenilaiKetuaSidang(sel) {
    if (!sel || !sel.options || sel.selectedIndex < 0) return false;
    var opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return false;
    var ket = String(opt.getAttribute('data-keterangan') || opt.textContent || '').toLowerCase();
    return ket.indexOf('ketua sidang') !== -1;
}

function isPenilaiPembimbing1(sel) {
    if (!sel || !sel.options || sel.selectedIndex < 0) return false;
    var opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return false;
    var ket = String(opt.getAttribute('data-keterangan') || opt.textContent || '').toLowerCase().trim();
    return /\bpembimbing\s*(i|1)\b/.test(ket) && !/\bpembimbing\s*(ii|2|iii|3)\b/.test(ket);
}

function isNilaiSkripsiRow(row) {
    if (!row || !row.cells || row.cells.length < 2) return false;
    var paramText = String(row.cells[1].textContent || '').toLowerCase();
    return paramText.indexOf('nilai skripsi') !== -1;
}

function applyProdi121NilaiSkripsiLock(row, selPenilai) {
    if (!isProdi121 || !selPenilai || !selPenilai.value) return;
    if (!isPenilaiPembimbing1(selPenilai) && isNilaiSkripsiRow(row)) {
        row.querySelectorAll('input, textarea, select').forEach(function(inp) {
            inp.disabled = true;
        });
    }
}

function initLockNilaiTooltips() {
    if (typeof $ === 'undefined' || !$.fn || !$.fn.tooltip) return;
    $('[data-toggle="tooltip"]').each(function() {
        if ($(this).data('bs.tooltip')) return;
        $(this).tooltip({ trigger: 'hover focus', container: 'body' });
    });
}

function setLockNilaiTooltip(btnId, message) {
    var btn = document.getElementById(btnId);
    if (!btn) return;
    var wrap = btn.closest('.lock-nilai-wrap') || btn;
    var text = message || 'Kunci Nilai';
    if (typeof $ !== 'undefined' && $.fn && $.fn.tooltip) {
        $(wrap).attr('data-original-title', text).tooltip('dispose').tooltip({
            trigger: 'hover focus',
            container: 'body',
            html: true,
            template: '<div class="tooltip lock-nilai-tooltip" role="tooltip"><div class="tooltip-inner text-left">' + text + '</div></div>'
        });
    } else {
        wrap.setAttribute('title', text);
    }
    wrap.classList.toggle('is-ready', !btn.disabled);
    wrap.classList.toggle('is-blocked', !!btn.disabled);
}
document.addEventListener('DOMContentLoaded', function() {
    if (isNilaiTerkunciUi) {
        disablePenilaianInputs('penilaianReportBody');
        disablePenilaianInputs('penilaianTahap2Body');
        disablePenilaianInputs('penilaianTableBody');
        var sel2 = document.getElementById('statusLulusTahap2');
        if (sel2 && !isViewOnlyPenilai) sel2.disabled = true;
        var selP = document.getElementById('statusLulusPembimbing');
        if (selP && !isViewOnlyPenilai) selP.disabled = true;
    }
    if (isKppsGateBlocking) {
        disablePenilaianInputs('penilaianTahap2Body');
        disablePenilaianInputs('penilaianTableBody');
    }
});

function disablePenilaianInputs(tbodyId) {
    var tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    tbody.querySelectorAll('input.nilai-input, select.nilai-input, .catatan-input, .status-lulus-input').forEach(function(inp) {
        inp.disabled = true;
    });
}

var __nilaiToastAt = 0;
function notifyNilaiRange(msg) {
    var now = Date.now();
    if (now - __nilaiToastAt < 2500) return;
    __nilaiToastAt = now;
    showToast(msg, 'error');
}

function getNilaiAttrNum(inp, attr, fallback) {
    var raw = inp.getAttribute(attr);
    var n = raw === null || raw === '' ? NaN : parseFloat(raw);
    return isNaN(n) ? fallback : n;
}

function normalizeNilaiValue(value) {
    return value.trim().replace(',', '.');
}

function checkNilaiRange(inp, silent) {
    if (!inp || inp.value === '') return true;
    var value = normalizeNilaiValue(inp.value);

    // Prodi 123 (Teknik Geofisika): nilai huruf A, AB, B, BC, C, D — tidak ada batas angka
    if (isProdi123) {
        var validHuruf = ['', 'A', 'AB', 'B', 'BC', 'C', 'D'];
        if (!validHuruf.includes(value)) {
            if (!silent) notifyNilaiRange('Nilai huruf harus salah satu: A, AB, B, BC, C, D.');
            return false;
        }
        return true;
    }

    // Prodi 124 (Metalurgi): angka 1 - 100
    if (isProdi124) {
        if (!/^\d+(?:\.\d*)?$/.test(value)) {
            if (!silent) notifyNilaiRange('Nilai harus berupa angka antara 1 dan 100.');
            return false;
        }
        var v = Number(value);
        var min = getNilaiAttrNum(inp, 'min', 1);
        var max = getNilaiAttrNum(inp, 'max', 100);
        if (v > max) {
            if (!silent) notifyNilaiRange('Nilai tidak boleh lebih dari ' + max);
            return false;
        }
        if (v < min) {
            if (!silent) notifyNilaiRange('Nilai tidak boleh kurang dari ' + min);
            return false;
        }
        return true;
    }

    // Default: angka 1 - 5
    if (!/^\d+(?:\.\d*)?$/.test(value)) {
        if (!silent) notifyNilaiRange('Nilai harus berupa angka antara 1 dan 5.');
        return false;
    }
    var v = Number(value);
    var min = getNilaiAttrNum(inp, 'min', 1);
    var max = getNilaiAttrNum(inp, 'max', 5);
    if (v > max) {
        if (!silent) notifyNilaiRange('Nilai tidak boleh lebih dari ' + max);
        return false;
    }
    if (v < min) {
        if (!silent) notifyNilaiRange('Nilai tidak boleh kurang dari ' + min);
        return false;
    }
    return true;
}

function validateNilaiRangeInTbody(tbodyId) {
    var tbody = document.getElementById(tbodyId);
    if (!tbody) return true;
    var rows = tbody.querySelectorAll('tr');
    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        if (row.style.display === 'none') continue;
        if (row.id && row.id.indexOf('Empty') !== -1) continue;
        var inp = row.querySelector('.nilai-input');
        if (!inp || inp.disabled || inp.value === '') continue;
        if (!checkNilaiRange(inp, false)) {
            inp.focus();
            __nilaiToastAt = 0;
            var pesan = isProdi123
                ? 'Nilai huruf harus salah satu: A, AB, B, BC, C, D.'
                : ('Nilai tidak boleh lebih dari ' + getNilaiAttrNum(inp, 'max', isProdi124 ? 100 : 5) + ' atau kurang dari ' + getNilaiAttrNum(inp, 'min', 1) + '. Data tidak disimpan.');
            notifyNilaiRange(pesan);
            return false;
        }
    }
    return true;
}

function formatNilaiServerError(data) {
    if (data && data.errors) {
        var keys = Object.keys(data.errors);
        for (var i = 0; i < keys.length; i++) {
            var vals = data.errors[keys[i]];
            if (vals && vals.length) {
                return 'Gagal menyimpan. ' + vals[0];
            }
        }
    }
    if (data && (data.error || data.message)) {
        return 'Gagal menyimpan. ' + (data.error || data.message);
    }
    return 'Gagal menyimpan penilaian.';
}

if (!window.nilaiInputListenersBound) {
    window.nilaiInputListenersBound = true;
    document.addEventListener('focusin', function (e) {
        if (e.target && e.target.classList && e.target.classList.contains('nilai-input')) {
            e.target.dataset.nilaiValue = e.target.value;
        }
    });
    document.addEventListener('input', function (e) {
        if (e.target && e.target.tagName === 'SELECT') return;
        if (e.target && e.target.classList && e.target.classList.contains('nilai-input')) {
            var inp = e.target;
            if (!/^\d*(?:[.,]\d*)?$/.test(inp.value)) {
                inp.value = inp.dataset.nilaiValue ?? inp.defaultValue;
            }
            inp.dataset.nilaiValue = inp.value;
            checkNilaiRange(inp, false);
        }
    });
    document.addEventListener('change', function (e) {
        if (e.target && e.target.classList && e.target.classList.contains('nilai-input')) {
            checkNilaiRange(e.target, false);
        }
    });
    document.addEventListener('click', function (e) {
        var btn = e.target.closest ? e.target.closest('.nilai-spin-btns button') : null;
        if (!btn) return;
        e.preventDefault();
        var inp = btn.closest('.nilai-spin').querySelector('.nilai-input');
        if (!inp || inp.disabled || inp.readOnly) return;
        var up = btn.getAttribute('data-step') === 'up';
        var min = getNilaiAttrNum(inp, 'min', 1);
        var max = getNilaiAttrNum(inp, 'max', 5);
        var cur = parseFloat(normalizeNilaiValue(inp.value));
        var next = isNaN(cur) ? (up ? min : max) : (up ? Math.floor(cur) + 1 : Math.ceil(cur) - 1);
        next = Math.min(max, Math.max(min, next));
        inp.value = String(next);
        inp.dispatchEvent(new Event('input', { bubbles: true }));
        inp.dispatchEvent(new Event('change', { bubbles: true }));
    });
}

function initNilaiSpinners() {
document.querySelectorAll('.tahap-container input.nilai-input').forEach(function (inp) {
    if (inp.parentNode.classList.contains('nilai-spin')) return;
    var wrap = document.createElement('div');
    wrap.className = 'nilai-spin';
    wrap.style.width = inp.style.width || '80px';
    inp.style.width = '';
    inp.style.margin = '';
    inp.parentNode.insertBefore(wrap, inp);
    wrap.appendChild(inp);
    wrap.insertAdjacentHTML('beforeend', '<div class="nilai-spin-btns"><button type="button" tabindex="-1" data-step="up" aria-label="Naikkan nilai"><i class="fas fa-caret-up"></i></button><button type="button" tabindex="-1" data-step="down" aria-label="Turunkan nilai"><i class="fas fa-caret-down"></i></button></div>');
});
}


if (!window.__tahapFileInputBound) { window.__tahapFileInputBound = true;
document.addEventListener('change', function(e) {
    if (e.target.matches('input[type="file"][data-syarat-id]')) {
        var input = e.target;
        var id = input.getAttribute('data-syarat-id');
        var file = input.files[0];
        if (file) {
            persyaratanFiles[id] = file;
            var nameEl = document.getElementById('file-name-' + id);
            if (nameEl) nameEl.textContent = file.name;
        } else {
            delete persyaratanFiles[id];
            var nameEl = document.getElementById('file-name-' + id);
            if (nameEl) nameEl.textContent = '';
        }
    }
});
}

function savePersyaratanTahap() {
    var tbody = document.getElementById('persyaratanTahapBody');
    if (!tbody) return;
    if (!validatePersyaratanFiles()) return;
    var formData = new FormData();
    formData.append('_token', (window.TahapConfig.csrfToken || ''));
    formData.append('id_judul', (window.TahapConfig.idJudul || ''));
    formData.append('tahapan_sidang', (window.TahapConfig.tahapan || ''));

    var checkboxes = tbody.querySelectorAll('input[type="checkbox"][data-syarat-id]');
    checkboxes.forEach(function(cb) {
        formData.append('kelengkapan[' + cb.getAttribute('data-syarat-id') + ']', cb.checked ? 'y' : 't');
    });

    if (typeof persyaratanFiles !== 'undefined') {
        Object.keys(persyaratanFiles).forEach(function(id) {
            formData.append('files[' + id + ']', persyaratanFiles[id]);
        });
    }

    var btn = document.querySelector('.btn-primary[onclick*="savePersyaratanTahap"]');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...'; }

    fetch(window.TahapConfig.routes.saveAllPersyaratan, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Accept': 'application/json'
        },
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
            showToast('Persyaratan berhasil disimpan', 'success');
            persyaratanFiles = {};
            if (isS2) showTahapForm((window.TahapConfig.tahapan || ''), (window.TahapConfig.idJudul || ''), 'persyaratan');
        } else {
            console.error('saveAllPersyaratan failed', data);
            if (data.expired || data.error === 'Session expired') {
                showToast('Sesi habis, silakan login ulang', 'error');
            } else {
                showToast(data.message || data.error || ('Gagal menyimpan persyaratan (HTTP ' + (data._httpStatus || '?') + ')') + (data.debug ? ' — ' + data.debug : ''), 'error');
            }
        }
    })
    .catch(function(error) {
        console.error('saveAllPersyaratan exception', error);
        showToast('Terjadi kesalahan: ' + error, 'error');
    })
    .finally(function() {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan'; }
    });
}

function updateStatusLulus(idAjuan) {
    const statusLulus = document.getElementById('statusLulus').value;
    if (!statusLulus) {
        showToast('Silakan pilih status kelulusan', 'error');
        return;
    }

    fetch(`/sidang/status-lulus/${idAjuan}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ status_lulus: statusLulus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status kelulusan berhasil diperbarui', 'success');
        } else {
            showToast('Error: ' + (data.error || 'Terjadi kesalahan'), 'error');
        }
    })
    .catch(error => {
        showToast('Error: ' + error, 'error');
    });
}

function submitPenilaian(event) {
    event.preventDefault();
    event.stopPropagation();
    if (isKppsGateBlocking) {
        showToast(PESAN_KPPS_GATE || 'Menunggu approve KPPS prodi.', 'error');
        return;
    }
    const form = event.target;
    const btn = event.submitter || form.querySelector('button[type="submit"]');
    if (btn && btn.disabled) return;
    if (!validateNilaiRangeInTbody('penilaianTableBody')) return;
    const formData = new FormData(form);

    // Convert to JSON
    const data = {};
    const penilaianArr = {};
    formData.forEach((value, key) => {
        if (key.startsWith('penilaian[')) {
            const matches = key.match(/penilaian\[(\d+)\]\[(.+)\]/);
            if (matches) {
                const index = matches[1];
                const field = matches[2];
                if (!penilaianArr[index]) penilaianArr[index] = {};
                penilaianArr[index][field] = field === 'nilai' ? normalizeNilaiValue(value) : value;
            }
        } else {
            data[key] = value;
        }
    });

    if (!data.id_tim_sidang) {
        showToast('Pilih penilai terlebih dahulu', 'error');
        return;
    }

    data.penilaian = Object.values(penilaianArr);
    if (!data.no_form) {
        data.no_form = document.getElementById('formSelect')?.value || '';
    }
    var stPemEl = document.getElementById('statusLulusPembimbing');
    if (stPemEl && stPemEl.tagName === 'SELECT' && !stPemEl.disabled && stPemEl.value) {
        data.status_lulus = stPemEl.value;
    }
    var stPenPemEl = document.getElementById('statusPenelaahanPembimbing');
    if (stPenPemEl && stPenPemEl.tagName === 'SELECT' && !stPenPemEl.disabled && stPenPemEl.value) {
        data.status_penelaahan = stPenPemEl.value;
    }
    setSavePenilaianLoading(btn, true);
    fetch('/sidang/penilaian', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(function(response) {
        return response.json().then(function(data) {
            if (!response.ok) {
                var msg = data.error || data.message || JSON.stringify(data.errors || data);
                throw new Error(msg);
            }
            return data;
        });
    })
    .then(function(data) {
        if (data.success) {
            showToast('Penilaian berhasil disimpan', 'success');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-check"></i> Tersimpan';
            }
        } else {
            setSavePenilaianLoading(btn, false);
            showToast('Error: ' + (data.error || 'Terjadi kesalahan'), 'error');
        }
    })
    .catch(function(error) {
        setSavePenilaianLoading(btn, false);
        showToast('Error: ' + error.message, 'error');
    });
}

/**
 * Kosongkan isian pada baris referensi (baris tanpa data-id-penilai).
 * Dipanggil saat GANTI penilai supaya tidak ada sisa isian penilai sebelumnya.
 * Baris existing (milik penilai tertentu dari database) tidak disentuh.
 */
function clearReferenceRows(tbodyId) {
    var tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    
    // 1. Kosongkan baris referensi
    tbody.querySelectorAll('tr[data-id-penilai=""]').forEach(function (row) {
        row.querySelectorAll('.nilai-input, .catatan-input').forEach(function (inp) {
            inp.value = '';
        });
    });
    
    // 2. Kembalikan baris existing ke nilai awal dari database.
    // CATATAN: <select> tidak punya properti defaultValue — mengisi inp.value dengan
    // defaultValue akan menghasilkan "undefined" dan membuat pilihan Nilai Huruf hilang.
    // Untuk select, ambil nilai tersimpan dari data attribute baris (lihat restoreSavedPenilaianValues).
    tbody.querySelectorAll('tr[data-id-penilai]:not([data-id-penilai=""])').forEach(function (row) {
        row.querySelectorAll('.nilai-input, .catatan-input').forEach(function (inp) {
            if (inp.tagName === 'SELECT') return; // ditangani restoreSavedPenilaianValues()
            inp.value = inp.defaultValue;
        });
    });

    // Pulihkan kembali nilai select (nilai huruf & status lulus) dari database
    if (typeof restoreSavedPenilaianValues === 'function') {
        restoreSavedPenilaianValues();
    }
}

function filterPenilaianTahap2() {
    var selPenilai = document.getElementById('penilaiTahap2');
    var selForm = document.getElementById('formTahap2');
    var tbody = document.getElementById('penilaianTahap2Body');
    if (!tbody) return;

    // Ketua Sidang: Penilai/Form tidak ditampilkan dan tabelnya dikosongkan,
    // jadi tidak ada yang perlu difilter — cukup sinkronkan tombol Kunci Nilai.
    if (!selPenilai || !selForm) {
        if (isUjianKonfirmasi && /301\.2/i.test(String(noForm || ''))) {
        var stTahap2El = document.getElementById('statusLulusTahap2');
        if (stTahap2El && stTahap2El.tagName === 'SELECT') {
            var savedSt3012 = '';
            dataRows.forEach(function(r) {
                if (savedSt3012) return;
                if (r.style.display === 'none') return;
                var rowSt = String(r.getAttribute('data-status-lulus-row') || '').trim();
                if (rowSt) {
                    savedSt3012 = rowSt;
                }
            });
            stTahap2El.dataset.konf3012Saved = savedSt3012;
        }
    }
    if (isSidangDoktorPer43 && /306\.1/i.test(String(noForm || ''))) {
        var stPen2El = document.getElementById('statusPenelaahanTahap2');
        if (stPen2El && stPen2El.tagName === 'SELECT') {
            var savedSt3061 = '';
            dataRows.forEach(function(r) {
                if (savedSt3061) return;
                if (r.style.display === 'none') return;
                var rowSt = String(r.getAttribute('data-status-lulus-row') || '').trim();
                if (rowSt) {
                    savedSt3061 = rowSt;
                }
            });
            stPen2El.dataset.sd3061Saved = savedSt3061;
        }
    }
    toggleLockButton('penilaianTahap2Body', 'lockNilaiTahap2Btn');
        return;
    }

    var isLocked = !!isNilaiTerkunciUi || isKppsGateBlocking || isFsViewOnlyS2 || isS2ScoreReadOnly || !!isViewOnlyPenilai;
    var isKetuaSidangDipilih = isPenilaiKetuaSidang(selPenilai);
    var penilaiId = selPenilai.value;
    var noForm = selForm.value;
    document.getElementById('selectedTimSidangTahap2').value = penilaiId;
    document.getElementById('selectedNoFormTahap2').value = noForm;
    var dataRows = tbody.querySelectorAll('tr.penilaian-tahap2-row');
    var emptyRow = document.getElementById('penilaianTahap2EmptyRow');
    var hasVisible = false;

    dataRows.forEach(function(row) {
        var show = true;
        var rowPenilai = row.getAttribute('data-id-penilai');
        var rowNoForm = row.getAttribute('data-no-form');
        var isReference = !rowPenilai;

        if (isKetuaSidangDipilih || !noForm) {
            show = false;
        } else if (rowNoForm !== noForm) {
            show = false;
        } else if (isReference) {
            if (penilaiId) {
                var rowPointId = row.getAttribute('data-point-id');
                var existingRow = tbody.querySelector('tr.penilaian-tahap2-row[data-id-penilai="' + penilaiId + '"][data-point-id="' + rowPointId + '"]');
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
        if (!show) {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = true;
            });
        } else if (isLocked) {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = true;
            });
        } else {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = false;
            });
            applyStatusCatatan(row, isPublikasiFormNo(noForm));
            applyProdi121NilaiSkripsiLock(row, selPenilai);
        }
        if (show) hasVisible = true;
    });

    togglePublikasiColumns('penilaianTahap2Body', noForm);

    if (emptyRow) {
        emptyRow.style.display = hasVisible ? 'none' : '';
        var emptyCell = emptyRow.querySelector('td');
        if (emptyCell) {
            if (isKetuaSidangDipilih) {
                emptyCell.textContent = PESAN_KETUA_SIDANG;
            } else if (!noForm) {
                emptyCell.textContent = 'Pilih Form untuk melihat parameter penilaian';
            } else if (isNilaiTerkunciUi) {
                emptyCell.textContent = 'Nilai sudah dikunci untuk penilaian ini.';
            } else {
                emptyCell.textContent = 'Tidak ada data penilaian untuk penilai/form yang dipilih.';
            }
        }
    }
    renumberColumn('penilaianTahap2Body');
    if (isUjianKonfirmasi && /301\.2/i.test(String(noForm || ''))) {
        var stTahap2El = document.getElementById('statusLulusTahap2');
        if (stTahap2El && stTahap2El.tagName === 'SELECT') {
            var savedSt3012 = '';
            dataRows.forEach(function(r) {
                if (savedSt3012) return;
                if (r.style.display === 'none') return;
                var rowSt = String(r.getAttribute('data-status-lulus-row') || '').trim();
                if (rowSt) {
                    savedSt3012 = rowSt;
                }
            });
            stTahap2El.dataset.konf3012Saved = savedSt3012;
        }
    }
    if (isSidangDoktorPer43 && /306\.1/i.test(String(noForm || ''))) {
        var stPen2El = document.getElementById('statusPenelaahanTahap2');
        if (stPen2El && stPen2El.tagName === 'SELECT') {
            var savedSt3061 = '';
            dataRows.forEach(function(r) {
                if (savedSt3061) return;
                if (r.style.display === 'none') return;
                var rowSt = String(r.getAttribute('data-status-lulus-row') || '').trim();
                if (rowSt) {
                    savedSt3061 = rowSt;
                }
            });
            stPen2El.dataset.sd3061Saved = savedSt3061;
        }
    }
    toggleLockButton('penilaianTahap2Body', 'lockNilaiTahap2Btn');
    syncLockNilaiGate('penilaiTahap2', 'lockNilaiTahap2Btn');

    // Pastikan nilai huruf/status lulus tersimpan tetap tampil setelah filter
    if (typeof restoreSavedPenilaianValues === 'function') {
        restoreSavedPenilaianValues();
    }
    updateNilaiRataRataForTbody('penilaianTahap2Body');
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

function applyStatusCatatan(row, isPub) {
    if (typeof isFsViewOnlyS2 !== 'undefined' && isFsViewOnlyS2) return;
    var sc = row.getAttribute('data-status-catatan');
    var catatanInput = row.querySelector('.catatan-input');
    var nilaiInput = row.querySelector('.nilai-input');
    if (isPub) {
        var cekInput = row.querySelector('.cek-makalah-input');
        if (catatanInput) catatanInput.disabled = (sc !== 'y');
        if (cekInput) {
            cekInput.disabled = (sc === 'y');
            if (sc === 'y') cekInput.checked = false;
        }
        return;
    }
    // Prodi 123 (S1 nilai huruf): status catatan = y tetap mengaktifkan catatan,
    // tetapi nilai huruf TIDAK boleh di-disable (harus tetap bisa diisi).
    var hurufMode = (typeof isProdi123 !== 'undefined' && isProdi123);
    if (sc === 'y') {
        if (catatanInput) catatanInput.disabled = false;
        if (nilaiInput) nilaiInput.disabled = hurufMode ? false : true;
    } else {
        // S1: catatan selalu aktif (bisa diisi walau status catatan = t)
        // S2 & S3: jika status catatan = Tidak ('t'), kolom catatan di-disable
        if (catatanInput) catatanInput.disabled = !isS1;
        if (nilaiInput) nilaiInput.disabled = false;
    }
}

function filterPenilaian() {
    var isLocked = !!isNilaiTerkunciUi || isKppsGateBlocking || isFsViewOnlyS2 || isS2ScoreReadOnly || !!isViewOnlyPenilai;
    var selPenilaiLaporan = document.getElementById('penilaianSelect');
    var isKetuaSidangDipilih = isPenilaiKetuaSidang(selPenilaiLaporan);
    var penilaiId = selPenilaiLaporan.value;
    var noForm = document.getElementById('formFilterSelect').value;
    var tbody = document.getElementById('penilaianReportBody');
    var dataRows = tbody.querySelectorAll('tr.penilaian-data-row');
    var emptyRow = document.getElementById('penilaianEmptyRow');
    var hasVisible = false;

    dataRows.forEach(function(row) {
        var show = true;
        var rowPenilai = row.getAttribute('data-id-penilai');
        var rowNoForm = row.getAttribute('data-no-form');
        var isReference = !rowPenilai;

        if (isKetuaSidangDipilih || !noForm) {
            show = false;
        } else if (rowNoForm !== noForm) {
            show = false;
        } else if (isReference) {
            if (penilaiId) {
                var rowPointId = row.getAttribute('data-point-id');
                var existingRow = tbody.querySelector('tr.penilaian-data-row[data-id-penilai="' + penilaiId + '"][data-point-id="' + rowPointId + '"]');
                if (existingRow) {
                    show = false;
                }
            }
        } else {
            if (!penilaiId || rowPenilai !== penilaiId) {
                show = false;
            }
        }

        row.style.display = show ? 'table-row' : 'none';
        if (!show) {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = true;
            });
        } else if (isLocked) {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = true;
            });
        } else {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = false;
            });
            applyStatusCatatan(row, isPublikasiFormNo(noForm));
            applyProdi121NilaiSkripsiLock(row, selPenilaiLaporan);
        }
        if (show) hasVisible = true;
    });

    togglePublikasiColumns('penilaianTableBody', noForm);

    if (emptyRow) {
        emptyRow.style.display = hasVisible ? 'none' : '';
        var emptyCell = emptyRow.querySelector('td');
        if (emptyCell) {
            if (isKetuaSidangDipilih) {
                emptyCell.textContent = PESAN_KETUA_SIDANG;
            } else if (!noForm) {
                emptyCell.textContent = 'Pilih No Form untuk melihat parameter penilaian';
            } else if (isNilaiTerkunciUi) {
                emptyCell.textContent = 'Nilai sudah dikunci untuk penilaian ini.';
            } else {
                emptyCell.textContent = 'Tidak ada data penilaian untuk penilai/form yang dipilih.';
            }
        }
    }
    renumberColumn('penilaianReportBody');
    toggleLockButton('penilaianReportBody', 'lockNilaiBtn');
    syncLockNilaiGate('penilaianSelect', 'lockNilaiBtn');
    updateNilaiRataRataForTbody('penilaianReportBody');
}

function loadPenilaianForm() {
    const selPenilai = document.getElementById('penilaiSelect');
    const selForm = document.getElementById('formSelect');
    const tableBody = document.getElementById('penilaianTableBody');
    if (!tableBody) return;

    // Ketua Sidang: Penilai/Form disembunyikan dan tabelnya dikosongkan.
    if (!selPenilai || !selForm) {
        toggleLockButton('penilaianTableBody', 'lockNilaiPembimbingBtn');
        return;
    }

    const timSidangId = selPenilai.value;
    const noForm = selForm.value;
    var isLocked = !!isNilaiTerkunciUi || isKppsGateBlocking || isViewOnlyPenilai || isFsViewOnlyS2 || isS2ScoreReadOnly;
    var isKetuaSidangDipilih = isPenilaiKetuaSidang(selPenilai);
    
    document.getElementById('selectedTimSidang').value = timSidangId;
    document.getElementById('selectedNoForm').value = noForm;
    
    const dataRows = tableBody.querySelectorAll('tr:not(#penilaianFormEmptyRow)');
    var emptyRow = document.getElementById('penilaianFormEmptyRow');
    var hasVisible = false;
    
    dataRows.forEach(row => {
        var show = true;
        if (isKetuaSidangDipilih || !timSidangId || !noForm) {
            show = false;
        } else {
            var rowNoForm = row.getAttribute('data-no-form');
            if (!rowNoForm || rowNoForm !== noForm) {
                show = false;
            }
            var rowTim = row.getAttribute('data-tim');
            if (rowTim && String(rowTim) !== String(timSidangId)) {
                show = false;
            }
        }
        row.style.display = show ? 'table-row' : 'none';
        if (!show) {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = true;
            });
        } else if (isLocked) {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                inp.disabled = true;
            });
        } else {
            row.querySelectorAll('input, textarea, select').forEach(function(inp) {
                // Only enable if not already disabled by server-side logic
                if (!inp.hasAttribute('disabled')) {
                    inp.disabled = false;
                }
            });
            applyStatusCatatan(row);
        }
        if (show) hasVisible = true;
    });
    
    if (emptyRow) {
        var emptyCellPemb = emptyRow.querySelector('td');
        if (emptyCellPemb) {
            if (emptyCellPemb.dataset.teksAwal === undefined) {
                emptyCellPemb.dataset.teksAwal = emptyCellPemb.textContent.trim();
            }
            emptyCellPemb.textContent = isKetuaSidangDipilih ? PESAN_KETUA_SIDANG : emptyCellPemb.dataset.teksAwal;
        }
        emptyRow.style.display = hasVisible ? 'none' : '';
    }
    renumberColumn('penilaianTableBody');
    toggleLockButton('penilaianTableBody', 'lockNilaiPembimbingBtn');
    updateNilaiRataRataForTbody('penilaianTableBody');
}

/**
 * Hitung dan tampilkan Nilai Rata-rata penilai aktif pada suatu tbody penilaian:
 * - Bila parameter pada form memiliki BOBOT (> 0): sum((BOBOT / 100) * NILAI)
 * - Bila parameter tidak memiliki BOBOT: sum(NILAI) / jml_parameter
 */
function updateNilaiRataRataForTbody(tbodyId) {
    var mapCfg = {
        penilaianTahap2Body: { wrap: 'nilaiRataRataTahap2Wrap', input: 'nilaiRataRataTahap2', formSel: 'formTahap2', penSel: 'penilaiTahap2' },
        penilaianReportBody: { wrap: 'nilaiRataRataReportWrap', input: 'nilaiRataRataReport', formSel: 'formFilterSelect', penSel: 'penilaianSelect' },
        penilaianTableBody:  { wrap: 'nilaiRataRataTableWrap',  input: 'nilaiRataRataTable',  formSel: 'formSelect',       penSel: 'penilaiSelect' }
    };
    var cfg = mapCfg[tbodyId];
    if (!cfg) return;
    var wrapEl = document.getElementById(cfg.wrap);
    var outEl = document.getElementById(cfg.input);
    if (!outEl) return;

    var formEl = document.getElementById(cfg.formSel);
    var penEl = document.getElementById(cfg.penSel);
    var noFormVal = formEl ? formEl.value : '';
    var isKetuaDipilih = penEl ? isPenilaiKetuaSidang(penEl) : false;

    if (wrapEl) {
        var hideBox = (typeof isProdi123 !== 'undefined' && isProdi123)
            || isPublikasiFormNo(noFormVal)
            || isKetuaDipilih;
        wrapEl.style.display = hideBox ? 'none' : '';
        if (hideBox) {
            outEl.value = '-';
            return;
        }
    }

    var tbody = document.getElementById(tbodyId);
    if (!tbody) {
        outEl.value = '-';
        return;
    }

    var jmlParam = 0;
    var filledCount = 0;
    var hasBobot = false;
    var sumPlain = 0;
    var sumBobot = 0;
    var sumNilaiBobot = 0;
    var sumWeighted = 0;

    tbody.querySelectorAll('tr').forEach(function(row) {
        if (/EmptyRow/.test(row.id || '')) return;
        if (row.style.display === 'none') return;
        var sc = String(row.getAttribute('data-status-catatan') || '').trim().toLowerCase();
        if (sc === 'y') return;

        var inp = row.querySelector('.nilai-input');
        if (!inp || (inp.tagName === 'SELECT' && !isProdi121 && !isProdi226)) return;
        if (isProdi121 && inp.disabled && isNilaiSkripsiRow(row)) return;

        jmlParam++;
        var bobotRaw = String(row.getAttribute('data-bobot') || '').trim().replace(',', '.');
        var bobotNum = bobotRaw !== '' && !isNaN(parseFloat(bobotRaw)) ? parseFloat(bobotRaw) : 0;
        if (bobotNum > 0) {
            hasBobot = true;
            sumBobot += bobotNum;
        }

        var valRaw = String(inp.value || '').trim().replace(',', '.');
        if (valRaw !== '' && !isNaN(parseFloat(valRaw))) {
            var v = parseFloat(valRaw);
            filledCount++;
            sumPlain += v;
            if (bobotNum > 0) {
                sumNilaiBobot += v * bobotNum;
                sumWeighted += (bobotNum / 100.0) * v;
            }
        }
    });

    if (jmlParam === 0 || filledCount === 0) {
        outEl.value = '-';
        return;
    }

    
    var result = hasBobot
        ? (isS1Ta ? (sumBobot > 0 ? (sumNilaiBobot / sumBobot) : (sumPlain / jmlParam)) : sumWeighted)
        : (sumPlain / jmlParam);
    outEl.value = result.toFixed(2).replace('.', ',');

    if (isProdi125S1 && !isNaN(result)) {
        var autoHuruf125 = result >= 79.9 ? 'A' : 'AB';
        var p125Map = {
            penilaianTahap2Body: ['nilaiTa125Tahap2', 'nilaiUs125Tahap2'],
            penilaianReportBody: ['nilaiTa125Display', 'nilaiUs125Display'],
            penilaianTableBody:  ['nilaiTa125Pembimbing', 'nilaiUs125Pembimbing']
        };
        (p125Map[tbodyId] || []).forEach(function(id) {
            var selEl = document.getElementById(id);
            if (selEl) selEl.value = autoHuruf125;
        });
    }
}

function updateKelengkapan(idSyarat, isChecked) {
    let formData = new FormData();
    formData.append('id_syarat_sidang', idSyarat);
    formData.append('status_lengkap', isChecked ? 'y' : 't');
    formData.append('id_judul', (window.TahapConfig.idJudul || ''));
    formData.append('_token', (window.TahapConfig.csrfToken || ''));

    fetch(window.TahapConfig.routes.updateKelengkapan, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || '') },
        body: formData
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status kelengkapan diperbarui', 'success');
        } else {
            showToast('Gagal update status kelengkapan', 'error');
        }
    }).catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan', 'error');
    });
}

function savePersyaratan(tahapan) {
    if (!validatePersyaratanFiles()) return;
    var formData = new FormData();
    formData.append('_token', (window.TahapConfig.csrfToken || ''));
    formData.append('id_judul', (window.TahapConfig.idJudul || ''));
    formData.append('tahapan_sidang', tahapan);

    var checkboxes = document.querySelectorAll('#persyaratan input[type="checkbox"][data-syarat-id]');
    checkboxes.forEach(function(cb) {
        formData.append('kelengkapan[' + cb.getAttribute('data-syarat-id') + ']', cb.checked ? 'y' : 't');
    });

    if (typeof persyaratanFiles !== 'undefined') {
        Object.keys(persyaratanFiles).forEach(function(id) {
            formData.append('files[' + id + ']', persyaratanFiles[id]);
        });
    }

    var btn = document.querySelector('.btn-primary[onclick*="savePersyaratan"]');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...'; }

    fetch(window.TahapConfig.routes.saveAllPersyaratan, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Accept': 'application/json'
        },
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
            showToast('Persyaratan berhasil disimpan', 'success');
            persyaratanFiles = {};
            if (isS2) showTahapForm((window.TahapConfig.tahapan || ''), (window.TahapConfig.idJudul || ''), 'persyaratan');
        } else {
            console.error('saveAllPersyaratan failed', data);
            if (data.expired || data.error === 'Session expired') {
                showToast('Sesi habis, silakan login ulang', 'error');
            } else {
                showToast(data.message || data.error || ('Gagal menyimpan persyaratan (HTTP ' + (data._httpStatus || '?') + ')') + (data.debug ? ' — ' + data.debug : ''), 'error');
            }
        }
    })
    .catch(function(error) {
        console.error('saveAllPersyaratan exception', error);
        showToast('Terjadi kesalahan: ' + error, 'error');
    })
    .finally(function() {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan'; }
    });
}

// Validasi ukuran file persyaratan sebelum dikirim (mencegah HTTP 413).
// Batas per file: 10 MB untuk S2, 2 MB untuk strata lain. Total dibatasi
// agar request multipart tidak melebihi batas server.
function validatePersyaratanFiles() {
    var maxMb = (window.TahapConfig.maxMb || 2);
    var total = 0;
    var ids = (typeof persyaratanFiles !== 'undefined') ? Object.keys(persyaratanFiles) : [];
    for (var i = 0; i < ids.length; i++) {
        var f = persyaratanFiles[ids[i]];
        if (!f) continue;
        if (f.size > maxMb * 1024 * 1024) {
            showToast('Maksimal ukuran file ' + maxMb + ' MB', 'error');
            return false;
        }
        total += f.size;
    }
    if (total > 35 * 1024 * 1024) {
        showToast('Total ukuran file terlalu besar (' + (total / 1024 / 1024).toFixed(1) + ' MB). Simpan file secara bertahap.', 'error');
        return false;
    }
    return true;
}

function uploadFile(input, idSyarat, tahapan, idJudul) {
    if (!input.files || input.files.length === 0) return;

    let file = input.files[0];

    let ext = file.name.split('.').pop().toLowerCase();
    if (ext !== 'pdf') {
        showToast('Hanya file PDF yang diizinkan', 'error');
        input.value = '';
        return;
    }
    var maxUploadMb = (window.TahapConfig.maxMb || 2);
    if (file.size > maxUploadMb * 1024 * 1024) {
        showToast('Maksimal ukuran file ' + maxUploadMb + ' MB', 'error');
        input.value = '';
        return;
    }

    if (typeof persyaratanFiles === 'undefined') {
        window.persyaratanFiles = {};
    }
    persyaratanFiles[idSyarat] = file;

    let progressEl = document.getElementById('progress-' + idSyarat);
    if (progressEl) {
        progressEl.classList.remove('d-none');
        let bar = progressEl.querySelector('.progress-bar');
        if (bar) {
            bar.style.width = '0%';
            setTimeout(function() { bar.style.width = '60%'; }, 100);
            setTimeout(function() { bar.style.width = '100%'; }, 400);
            setTimeout(function() { progressEl.classList.add('d-none'); }, 900);
        }
    }

    let linkEl = document.getElementById('link-' + idSyarat);
    if (linkEl) {
        linkEl.href = URL.createObjectURL(file);
        linkEl.classList.remove('d-none');
    }

    let checkIcon = document.getElementById('check-' + idSyarat);
    if (checkIcon) checkIcon.classList.remove('d-none');

    input.value = '';
}

function showAddTimForm(formId, btnId) {
    var form = document.getElementById(formId);
    var btn = document.getElementById(btnId);
    if (!form) return;
    form.style.display = 'block';
    if (btn) btn.style.display = 'none';
    form.querySelector('[name="id"]').value = '';
    form.querySelector('[name="id_sk"]').value = '';
    var penilaiSel = form.querySelector('[name="id_user_penilai"]');
    if (penilaiSel) { penilaiSel.value = ''; if (window.jQuery && jQuery.fn.select2) jQuery(penilaiSel).val('').trigger('change'); }
    var manualNama = form.querySelector('[name="manual_nama"]');
    if (manualNama) manualNama.value = '';
    form.querySelector('[name="nip"]').value = '';
    form.querySelector('[name="status_tim_sidang"]').value = '';
    var cb = form.querySelector('.penguji-luar-cb');
    if (cb) { cb.checked = false; togglePengujiLuar(cb); }

    var timTable = form.closest('.tab-pane').querySelector('table tbody');
    if (timTable) {
        var rows = timTable.querySelectorAll('tr[data-id]');
        var nextUrutan = rows.length + 1;
        var urutanSelect = form.querySelector('[name="urutan"]');
        if (urutanSelect) {
            urutanSelect.value = nextUrutan <= 7 ? nextUrutan : '';
        }
    }
    refreshStatusTimOptions(form, '');
}

function refreshStatusTimOptions(form, currentId) {
    var statusSel = form.querySelector('[name="status_tim_sidang"]');
    if (!statusSel) return;
    var pane = form.closest('.tab-pane');
    var used = [];
    if (pane) {
        pane.querySelectorAll('tr[data-status-tim-sidang]').forEach(function(row) {
            var rid = row.getAttribute('data-id');
            if (currentId !== '' && String(rid) === String(currentId)) return;
            var s = row.getAttribute('data-status-tim-sidang');
            if (s) used.push(s.trim());
        });
    }
    Array.prototype.forEach.call(statusSel.options, function(opt) {
        var v = opt.value.trim();
        if (v === '') { return; }
        var isUsed = used.indexOf(v) !== -1;
        if (isUsed) {
            opt.style.display = 'none';
        } else {
            opt.style.display = '';
        }
    });
}

function togglePengujiLuar(cb) {
    var form = cb.closest('form');
    var selectWrapper = form.querySelector('.nama-select-wrapper');
    var manualWrapper = form.querySelector('.nama-manual-wrapper');
    var nipField = form.querySelector('[name="nip"]');
    if (cb.checked) {
        if (selectWrapper) selectWrapper.style.display = 'none';
        if (manualWrapper) manualWrapper.style.display = 'block';
        if (nipField) { nipField.removeAttribute('readonly'); nipField.value = ''; }
        var sel = form.querySelector('[name="id_user_penilai"]');
        if (sel) { sel.value = ''; if (window.jQuery && jQuery.fn.select2) jQuery(sel).val('').trigger('change'); }
    } else {
        if (selectWrapper) selectWrapper.style.display = 'block';
        if (manualWrapper) manualWrapper.style.display = 'none';
        if (nipField) nipField.setAttribute('readonly', true);
        var manualNama = form.querySelector('[name="manual_nama"]');
        if (manualNama) manualNama.value = '';
        if (nipField) nipField.value = '';
    }
}

function resetTimForm(formId, btnId) {
    var form = document.getElementById(formId);
    if (!form) return;

    form.querySelector('[name="id"]').value = '';

    var skSel = form.querySelector('[name="id_sk"]');
    if (skSel) skSel.value = '';

    var sel = form.querySelector('[name="id_user_penilai"]');
    if (sel) { sel.selectedIndex = 0; if (window.jQuery && jQuery.fn.select2) jQuery(sel).val('').trigger('change'); }

    var manualNama = form.querySelector('[name="manual_nama"]');
    if (manualNama) manualNama.value = '';

    var nipField = form.querySelector('[name="nip"]');
    if (nipField) { nipField.value = ''; nipField.setAttribute('readonly', true); }

    var statusSel = form.querySelector('[name="status_tim_sidang"]');
    if (statusSel) statusSel.selectedIndex = 0;

    var urutan = form.querySelector('[name="urutan"]');
    if (urutan) urutan.value = '';
    refreshStatusTimOptions(form, '');

    var cb = form.querySelector('.penguji-luar-cb');
    if (cb) { cb.checked = false; togglePengujiLuar(cb); }

    var fileInput = form.querySelector('[name="file_penelaah"]');
    if (fileInput) fileInput.value = '';
}

function editTimSidang(btn) {
    var row = btn.closest('tr');
    var form = row.closest('.tab-pane').querySelector('form[id^="timSidangForm"]');
    if (!form) return;

    var id = row.getAttribute('data-id');
    var idSk = row.getAttribute('data-id-sk');
    var idUserPenilai = row.getAttribute('data-id-user-penilai');
    var nip = row.getAttribute('data-nip');
    var statusTimSidang = row.getAttribute('data-status-tim-sidang');
    var urutan = row.getAttribute('data-urutan');

    form.querySelector('[name="id"]').value = id;
    form.querySelector('[name="id_sk"]').value = idSk || '';
    var penilaiSel = form.querySelector('[name="id_user_penilai"]');
    penilaiSel.value = idUserPenilai || '';
    if (window.jQuery && jQuery.fn.select2) jQuery(penilaiSel).val(idUserPenilai || '').trigger('change');
    form.querySelector('[name="nip"]').value = nip || '';
    form.querySelector('[name="status_tim_sidang"]').value = statusTimSidang || '';
    form.querySelector('[name="urutan"]').value = urutan || '';

    refreshStatusTimOptions(form, id);

    var formEl = form.closest('[id^="timForm"]');
    if (formEl) formEl.style.display = 'block';
    var isTahap2 = form.id === 'timSidangFormTahap2';
    var btnEl = document.getElementById(isTahap2 ? 'timAddBtnTahap2' : 'timAddBtn');
    if (btnEl) btnEl.style.display = 'none';
}

async function deleteTimSidang(id) {
    var ok = await showConfirmDialog({
        title: 'Hapus Data',
        message: 'Apakah Anda yakin ingin menghapus data ini?',
        confirmText: 'Ya, Hapus',
        type: 'danger'
    });
    if (!ok) return;

    fetch('/sidang/tim-sidang/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Data berhasil dihapus', 'success');
            // Hapus baris secara lokal — tanpa reload konten modal
            var row = document.querySelector('tr[data-id="' + id + '"]');
            var pane = row ? row.closest('.tab-pane') : null;
            if (row) row.remove();
            if (pane) renumberTimRows(pane);
            // Hapus juga option penilai di dropdown tab penilaian
            removePenilaiOption(id);
            // Kembalikan opsi Status Tim yang tadi dipakai anggota yang dihapus
            if (pane) {
                var timForm = pane.querySelector('form[id^="timSidangForm"]');
                if (timForm) refreshStatusTimOptions(timForm, '');
            }
        } else {
            showToast(data.message || 'Gagal menghapus data', 'error');
        }
    })
    .catch(error => {
        showToast('Terjadi kesalahan: ' + error, 'error');
    });
}

function submitTimSidang(event) {
    event.preventDefault();
    event.stopPropagation();
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const penelaahFile = form.querySelector('[name="file_penelaah"]');
    if (penelaahFile && penelaahFile.files.length && penelaahFile.files[0].size > 2 * 1024 * 1024) {
        showToast('Maksimal ukuran file 2MB', 'error');
        return;
    }
    const formData = new FormData(form);
    const timId = form.querySelector('[name="id"]').value;

    var cb = form.querySelector('.penguji-luar-cb');
    if (cb && cb.checked) {
        var manualNama = form.querySelector('[name="manual_nama"]');
        var nip = form.querySelector('[name="nip"]');
        if (!manualNama || !manualNama.value.trim()) {
            showToast('Nama harus diisi', 'error');
            return;
        }
        formData.delete('id_user_penilai');
        formData.append('manual_nama', manualNama.value.trim());
        if (nip) formData.append('manual_nip', nip.value.trim());
    }

    if (timId) {
        formData.append('_method', 'PUT');
    }

    // Loading state
    var originalLabel = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) { submitBtn.disabled = true; submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...'; }

    fetch('/sidang/tim-sidang' + (timId ? '/' + timId : ''), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalLabel; }
        if (data.success) {
            showToast('Tim Pembimbing berhasil disimpan', 'success');
            // Update baris tabel secara lokal — tanpa reload konten modal
            upsertTimSidangRow(form, formData, data.tim || null);
            refreshStatusTimOptions(form, '');
            // Sinkronkan dropdown Penilai di tab penilaian
            if (data.tim) {
                syncPenilaiDropdowns(data.tim);
            }
            // Form tetap terlihat — hanya bersihkan isian agar siap input berikutnya
            form.reset();
            form.querySelector('[name="id"]').value = '';
            var urutanInput = form.querySelector('[name="urutan"]');
            if (urutanInput) urutanInput.value = '';
            var nipInput = form.querySelector('[name="nip"]');
            if (nipInput) nipInput.value = '';
            if (window.jQuery && jQuery.fn.select2) {
                jQuery(form).find('select[name="id_user_penilai"]').val('').trigger('change');
            }
        } else {
            showToast(data.message || 'Gagal menyimpan tim pembimbing', 'error');
        }
    })
    .catch(error => {
        if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalLabel; }
        showToast('Terjadi kesalahan: ' + error, 'error');
    });
}

/**
 * Tambah/update baris tabel Tim Pembimbing & Penguji secara lokal
 * (tanpa fetch ulang konten modal).
 */
function upsertTimSidangRow(form, formData, tim) {
    var pane = form.closest('.tab-pane');
    if (!pane) return;
    var tbody = pane.querySelector('table tbody');
    if (!tbody) return;

    var id            = (tim && tim.id) || formData.get('id') || '';
    var nip           = (tim && tim.nip) || formData.get('nip') || '';
    var statusTim     = (tim && tim.status_tim_sidang) || formData.get('status_tim_sidang') || '';
    var urutan        = (tim && tim.urutan) || formData.get('urutan') || '';
    var idSk          = (tim && tim.id_sk) || formData.get('id_sk') || '';
    var idPenilai     = formData.get('id_user_penilai') || '';
    var filePenelaah  = (tim && tim.file_penelaah) || '';

    // Nama penilai dari option select yang terpilih
    var nama = (tim && tim.nama) || '';
    if (!nama) {
        var selPenilai = form.querySelector('[name="id_user_penilai"]');
        if (selPenilai && selPenilai.selectedOptions[0]) nama = selPenilai.selectedOptions[0].textContent.trim();
    }

    // No SK dari option select yang terpilih
    var noSk = '-';
    var selSk = form.querySelector('[name="id_sk"]');
    if (selSk && selSk.value && selSk.selectedOptions[0]) noSk = selSk.selectedOptions[0].textContent.trim();

    var canAksi  = !!window.TahapConfig.canAksi;
    var isTuProdi = !!window.TahapConfig.isTuProdi;

    var row = id ? tbody.querySelector('tr[data-id="' + id + '"]') : null;

    if (!row) {
        // Hapus baris "Belum ada tim penguji" bila ada
        var emptyTd = tbody.querySelector('td.text-center.text-muted');
        if (emptyTd) emptyTd.closest('tr').remove();

        row = document.createElement('tr');
        row.style.backgroundColor = '#dbe5f1';
        var html =
            '<td></td>' +
            '<td></td>' +
            '<td class="text-left text-primary" style="text-decoration:underline;"></td>' +
            '<td class="text-danger" style="text-decoration:underline;"></td>' +
            '<td></td>' +
            '<td>-</td>';
        if (canAksi) {
            html += '<td style="white-space: nowrap;">' +
                '<button type="button" class="btn btn-sm btn-warning py-0 px-1" onclick="editTimSidang(this)" title="Edit"><i class="fas fa-edit"></i></button> ' +
                (isTuProdi ? '<button type="button" class="btn btn-sm btn-danger py-0 px-1" onclick="deleteTimSidang(this.closest(\'tr\').dataset.id)" title="Hapus"><i class="fas fa-trash"></i></button>' : '') +
                '</td>';
        }
        row.innerHTML = html;
        tbody.appendChild(row);
    }

    row.setAttribute('data-id', id);
    row.setAttribute('data-id-sk', idSk);
    row.setAttribute('data-id-user-penilai', idPenilai);
    row.setAttribute('data-nip', nip);
    row.setAttribute('data-nama', nama);
    row.setAttribute('data-status-tim-sidang', statusTim);
    row.setAttribute('data-urutan', urutan);
    row.setAttribute('data-file-penelaah', filePenelaah);

    var tds = row.querySelectorAll('td');
    if (tds.length >= 5) {
        tds[1].textContent = nip;
        tds[2].textContent = nama;
        tds[3].textContent = statusTim;
        tds[4].textContent = noSk;
    }
    if (tds.length >= 6) {
        if (filePenelaah) {
            tds[5].innerHTML = '<a href="' + filePenelaah + '" target="_blank" class="text-primary" style="font-size:12px; text-decoration:underline;">Lihat file</a>';
        } else {
            tds[5].textContent = '-';
        }
    }

    renumberTimRows(pane);
}

/**
 * Rapikan ulang nomor urut baris tabel tim pada satu tab.
 */
function renumberTimRows(pane) {
    if (!pane) return;
    pane.querySelectorAll('table tbody tr[data-id]').forEach(function (tr, i) {
        var td = tr.querySelector('td');
        if (td) td.textContent = i + 1;
    });
}

/**
 * Sinkronkan dropdown Penilai (tab penilaian semua tahapan) dengan data tim
 * — dipanggil setelah simpan/edit tim tanpa reload konten modal.
 */
function syncPenilaiDropdowns(tim) {
    if (!tim || !tim.id) return;
    var container = document.querySelector('.tahap-container');
    if (!container) return;

    // Dropdown Penilai hanya menampilkan Ketua Sidang untuk TU Prodi/Admin
    // (memantau & update status lulus). Role lain: opsinya tidak boleh masuk,
    // sama seperti filter penolakan opsi di Blade.
    var isKetuaSidang = !isTUPandi && !isKetuaSidangLogin && String(tim.status_tim_sidang || tim.keterangan || '')
        .trim().toLowerCase() === 'ketua sidang';

    ['penilaianSelect', 'penilaiSelect', 'penilaiTahap2'].forEach(function (sid) {
        var sel = container.querySelector('select#' + sid);
        if (!sel) return;

        var opt = sel.querySelector('option[value="' + tim.id + '"]');
        if (isKetuaSidang) {
            if (!opt) return;
            var wasSelected = String(sel.value) === String(tim.id);
            opt.remove();
            if (wasSelected) {
                sel.value = '';
                if (window.jQuery && jQuery.fn.select2 && jQuery(sel).data('select2')) {
                    jQuery(sel).val('').trigger('change');
                }
            }
            return;
        }
        if (!opt) {
            opt = document.createElement('option');
            opt.value = tim.id;
            sel.appendChild(opt);
        }
        var ket = (tim.status_tim_sidang || tim.keterangan || '');
        var base = (sid === 'penilaianSelect')
            ? ((tim.nama || '') + ((tim.nip || '') ? ' (' + tim.nip + ')' : ''))
            : (tim.nama || '');
        opt.textContent = ket ? (base + ' - ' + ket) : base;
        opt.setAttribute('data-keterangan', ket);
    });
}

/**
 * Hapus option penilai dari semua dropdown saat tim dihapus.
 */
function removePenilaiOption(id) {
    var container = document.querySelector('.tahap-container');
    if (!container) return;

    ['penilaianSelect', 'penilaiSelect', 'penilaiTahap2'].forEach(function (sid) {
        var sel = container.querySelector('select#' + sid);
        if (!sel) return;
        var opt = sel.querySelector('option[value="' + id + '"]');
        if (opt) {
            // Bila option terpilih, reset dulu
            if (String(sel.value) === String(id)) {
                sel.value = '';
                if (window.jQuery && jQuery.fn.select2 && jQuery(sel).data('select2')) {
                    jQuery(sel).val('').trigger('change');
                }
                // Bersihkan filter penilaian terkait bila ada
                ['formFilterSelect', 'formSelect', 'formTahap2'].forEach(function (fid) {
                    var fs = container.querySelector('select#' + fid);
                    if (fs) {
                        fs.value = '';
                        if (window.jQuery && jQuery.fn.select2 && jQuery(fs).data('select2')) {
                            jQuery(fs).val('').trigger('change');
                        }
                    }
                });
            }
            opt.remove();
        }
    });
}

// Kunci tombol simpan selama request berjalan (cegah dobel-klik -> data dobel).
// Setelah sukses tombol sengaja dikunci; konten form akan direload ulang.
function setSavePenilaianLoading(btn, isLoading) {
    if (!btn) return;
    if (isLoading) {
        if (!btn.dataset.labelAwal) btn.dataset.labelAwal = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    } else {
        btn.disabled = false;
        if (btn.dataset.labelAwal) {
            btn.innerHTML = btn.dataset.labelAwal;
            delete btn.dataset.labelAwal;
        }
    }
}

async function savePenilaianTahap1() {
    const btn = document.getElementById('savePenilaianBtn');
    if (btn && btn.disabled) return;
    const idJudul = (window.TahapConfig.idJudul || '');
    const tahapan = (window.TahapConfig.tahapan || '');
    const idTimSidang = document.getElementById('selectedTimSidangTahap1').value;

    if (!idTimSidang) {
        showToast('Pilih penilai terlebih dahulu', 'error');
        return;
    }

    const tbody = document.getElementById('penilaianReportBody');
    const dataRows = tbody.querySelectorAll('tr.penilaian-data-row');
    const penilaian = [];

    dataRows.forEach(function(row) {
        if (row.style.display === 'none') return;
        if (row.id === 'penilaianEmptyRow') return;

        const idPenilaian = row.getAttribute('data-point-id');
        const nilaiEl = row.querySelector('.nilai-input');
        const catatanEl = row.querySelector('.catatan-input');
        const statusEl = row.querySelector('.status-lulus-input');
        const nilai = nilaiEl ? normalizeNilaiValue(nilaiEl.value) : '';
        const catatan = catatanEl ? catatanEl.value : '';

        var item = {
            id_penilaian: idPenilaian,
            nilai: nilai,
            catatan: catatan
        };
        if (statusEl) {
            item.status_lulus = statusEl.value;
        }
        penilaian.push(item);
    });

    if (penilaian.length === 0) {
        showToast('Tidak ada data penilaian untuk disimpan', 'error');
        return;
    }

    if (!validateNilaiRangeInTbody('penilaianReportBody')) {
        return;
    }

    let saved = false;
    try {
        const body = {
            id_judul: idJudul,
            tahapan_sidang: tahapan,
            id_tim_sidang: idTimSidang,
            no_form: document.getElementById('selectedNoFormTahap2')?.value || '',
            penilaian: penilaian
        };
        const statusLulusEl = document.getElementById('statusLulusDisplay');
        const statusLulus = statusLulusEl && statusLulusEl.tagName === 'SELECT' ? statusLulusEl.value : '';
        if (statusLulus) {
            body.status_lulus = statusLulus;
        }

        setSavePenilaianLoading(btn, true);
        const res = await fetch('/sidang/penilaian', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok) {
            showToast(formatNilaiServerError(data), 'error');
            return;
        }
        if (data.success) {
            saved = true;
            let msg = 'Penilaian berhasil disimpan';
            if (data.status_lulus_updated) {
                msg += ' & status lulus tersimpan';
            } else if (statusLulus) {
                msg += ' (status lulus tidak diupdate)';
            }
            showToast(msg, 'success');
            if (typeof reloadTahapForm === 'function') {
                reloadTahapForm(tahapan, idJudul);
            }
            window.__penilaianChanged = true;
        } else {
            showToast(formatNilaiServerError(data), 'error');
        }
    } catch (error) {
        showToast('Gagal menyimpan penilaian: ' + error, 'error');
    } finally {
        if (!saved) setSavePenilaianLoading(btn, false);
    }
}

function saveStatusLulus() {
    const statusLulus = document.getElementById('statusLulusDisplay').value;
    const idJudul = (window.TahapConfig.idJudul || '');
    const tahapan = (window.TahapConfig.tahapan || '');

    fetch('/sidang/status-lulus/' + idJudul, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            status_lulus: statusLulus,
            tahapan_sidang: tahapan
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status Lulus berhasil disimpan', 'success');
        } else {
            showToast('Error: ' + (data.error || 'Terjadi kesalahan'), 'error');
        }
    })
    .catch(error => {
        showToast('Error: ' + error, 'error');
    });
}

function saveStatusLulus2() {
    const statusLulus = document.getElementById('statusLulusDisplay2').value;
    const idJudul = (window.TahapConfig.idJudul || '');
    const tahapan = (window.TahapConfig.tahapan || '');

    fetch('/sidang/status-lulus/' + idJudul, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            status_lulus: statusLulus,
            tahapan_sidang: tahapan
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status Lulus berhasil disimpan', 'success');
        } else {
            showToast('Error: ' + (data.error || 'Terjadi kesalahan'), 'error');
        }
    })
    .catch(error => {
        showToast('Error: ' + error, 'error');
    });
}

// Select penilai yang dimiliki tiap tombol Kunci Nilai.
function selectPenilaiEl(btnId) {
    var map = {
        lockNilaiBtn: 'penilaianSelect',
        lockNilaiTahap2Btn: 'penilaiTahap2',
        lockNilaiPembimbingBtn: 'penilaiSelect'
    };
    return document.getElementById(map[btnId] || '');
}

function selectPenilaiUntuk(btnId) {
    var sel = selectPenilaiEl(btnId);
    return (sel && sel.value) ? sel.value : null;
}

// Gerbang tombol Kunci Nilai TU Prodi: tombol hanya tampil bila penilai
// terpilih adalah Ketua Sidang — dialah pemegang hak kunci nilai, bukan
// Ketua Pembimbing lagi.
function syncLockNilaiGate(selectId, btnId) {
    var btn = document.getElementById(btnId);
    if (!btn || !btn.hasAttribute('data-lock-gate')) return;
    var tampil = isPenilaiKetuaSidang(document.getElementById(selectId));
    btn.style.display = tampil ? '' : 'none';
    var wrap = btn.closest('.lock-nilai-wrap');
    if (wrap) wrap.style.display = tampil ? '' : 'none';

    // TU Prodi/Admin: sembunyikan tombol Simpan saat penilai terpilih = Ketua Sidang
    // (Ketua Sidang tidak mengisi nilai parameter, melainkan status & nilai akhir).
    var simpanBtnIds = ['savePenilaianTahap2Btn', 'savePenilaianBtn'];
    simpanBtnIds.forEach(function(id) {
        var sb = document.getElementById(id);
        if (sb) sb.style.display = tampil ? 'none' : '';
    });
    var simpanKetuaIds = ['saveStatusKetuaTahap2Btn', 'saveStatusKetuaBtn'];
    simpanKetuaIds.forEach(function(id) {
        var sk = document.getElementById(id);
        if (sk) sk.style.display = 'none';
    });

    // S2 (atau Ketua Sidang): aktifkan Status Kelulusan & Nilai Huruf hanya saat Penilai terpilih = Ketua Sidang dan nilai belum terkunci
    var bolehBukaStatus = tampil && !isNilaiTerkunciUi;
    if ((isS2 || isKetuaSidangLogin) && bolehBukaStatus) {
        ['statusLulusTahap2', 'statusLulusDisplay'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.disabled = false;
        });
        var nilaiEl = document.getElementById('nilaiHurufTahap2');
        if (nilaiEl) nilaiEl.disabled = false;
        ['ip125Tahap2', 'nilaiTa125Tahap2', 'nilaiUs125Tahap2'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.disabled = false;
        });
    } else if ((isS2 || isKetuaSidangLogin) && !bolehBukaStatus) {
        // Ketika bukan Ketua Sidang, kembalikan ke disabled
        ['statusLulusTahap2', 'statusLulusDisplay'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.disabled = true;
        });
        var nilaiEl = document.getElementById('nilaiHurufTahap2');
        if (nilaiEl) nilaiEl.disabled = true;
        ['ip125Tahap2', 'nilaiTa125Tahap2', 'nilaiUs125Tahap2'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.disabled = true;
        });
    }
}

function statusLulusIdForTbody(tbodyId) {
    if (tbodyId === 'penilaianReportBody') return 'statusLulusDisplay';
    if (tbodyId === 'penilaianTahap2Body') return 'statusLulusTahap2';
    if (tbodyId === 'penilaianTableBody') return 'statusLulusPembimbing';
    return '';
}

function nilaiHurufIdForStatus(statusLulusId) {
    if (statusLulusId === 'statusLulusDisplay') return 'nilaiHurufDisplay';
    if (statusLulusId === 'statusLulusTahap2') return 'nilaiHurufTahap2';
    if (statusLulusId === 'statusLulusPembimbing') return 'nilaiHurufPembimbing';
    return '';
}

function prodi125FieldsForStatus(statusLulusId) {
    if (statusLulusId === 'statusLulusDisplay') {
        return { ip: 'ip125Display', ta: 'nilaiTa125Display', us: 'nilaiUs125Display' };
    }
    if (statusLulusId === 'statusLulusTahap2') {
        return { ip: 'ip125Tahap2', ta: 'nilaiTa125Tahap2', us: 'nilaiUs125Tahap2' };
    }
    if (statusLulusId === 'statusLulusPembimbing') {
        return { ip: 'ip125Pembimbing', ta: 'nilaiTa125Pembimbing', us: 'nilaiUs125Pembimbing' };
    }
    return null;
}

function formSelectIdForStatus(statusLulusId) {
    if (statusLulusId === 'statusLulusDisplay') return 'formFilterSelect';
    if (statusLulusId === 'statusLulusTahap2') return 'formTahap2';
    if (statusLulusId === 'statusLulusPembimbing') return 'formSelect';
    return '';
}

function syncKonfirmasiStatusOptions(statusEl, isForm3012, isKetuaDipilih) {
    if (!statusEl || statusEl.tagName !== 'SELECT') return;
    if (!statusEl.dataset.konf3012Html) {
        statusEl.dataset.konf3012Html = statusEl.innerHTML;
    }
    if (isForm3012) {
        if (statusEl.dataset.konfMode !== '301.2') {
            statusEl.innerHTML = statusEl.dataset.konf3012Html;
            statusEl.dataset.konfMode = '301.2';
        }
        var saved = String(statusEl.dataset.konf3012Saved || '').trim();
        var matched = '';
        if (saved) {
            Array.from(statusEl.options).forEach(function(opt) {
                if (opt.value && opt.value.toLowerCase() === saved.toLowerCase()) {
                    matched = opt.value;
                }
            });
        }
        statusEl.value = matched;
        if (statusEl.selectedIndex < 0) statusEl.value = '';
        return;
    }

    if (statusEl.dataset.konfMode !== '301.1') {
        statusEl.innerHTML = '<option value="">Pilih Status</option>' +
            '<option value="lulus">LULUS</option>' +
            '<option value="tidak lulus">TIDAK LULUS</option>';
        statusEl.dataset.konfMode = '301.1';
    }
    var ajuanSt = String((window.TahapConfig && window.TahapConfig.ajuanStatusLulus) || '').toLowerCase();
    var defKonf = String((window.TahapConfig && window.TahapConfig.konfirmasiDefaultStatusLulus) || '').toLowerCase();
    var targetVal = '';
    if (ajuanSt === 'lulus' || ajuanSt === 'tidak lulus') {
        targetVal = ajuanSt;
    } else if (isKetuaDipilih && !isNilaiTerkunci && (defKonf === 'lulus' || defKonf === 'tidak lulus')) {
        targetVal = defKonf;
    }
    statusEl.value = targetVal;
    if (statusEl.selectedIndex < 0) statusEl.value = '';
}

// S1: hanya aktif saat penilai = Ketua Sidang (atau user login Ketua Sidang);
//     untuk penilai lain (Pembimbing/Penguji) selalu disabled.
// S3 Ujian Konfirmasi:
//     - Form 301.2: aktif untuk selain Ketua Sidang (Pembimbing/Penguji), disabled untuk Ketua Sidang.
//     - Selain Form 301.2 (mis. 301.1): aktif untuk Ketua Sidang, disabled untuk selain Ketua Sidang.
// S3 lainnya: TU Prodi/Admin selalu boleh edit Status Kelulusan.
// S2: tetap mengikuti atribut disabled dari server (canEditS2Status).
function syncStatusKelulusanForPenilai(statusLulusId, isKetuaDipilih) {
    var statusEl = document.getElementById(statusLulusId);
    var nilaiEl = document.getElementById(nilaiHurufIdForStatus(statusLulusId));
    var p125 = prodi125FieldsForStatus(statusLulusId);
    if (isS2) return;
    var bolehEdit;
    if (isUjianKonfirmasi) {
        var formSelEl = document.getElementById(formSelectIdForStatus(statusLulusId));
        var noFormVal = formSelEl ? String(formSelEl.value || '') : '';
        var isForm3012 = /301\.2/i.test(noFormVal);
        var hasPenilaiSelected = true;
        var mapBtn = {
            statusLulusDisplay: 'lockNilaiBtn',
            statusLulusTahap2: 'lockNilaiTahap2Btn',
            statusLulusPembimbing: 'lockNilaiPembimbingBtn'
        };
        var penEl = selectPenilaiEl(mapBtn[statusLulusId] || '');
        if (penEl && !String(penEl.value || '').trim()) {
            hasPenilaiSelected = false;
        }
        syncKonfirmasiStatusOptions(statusEl, isForm3012, isKetuaDipilih);
        if (!hasPenilaiSelected || isNilaiTerkunciUi || isFsViewOnlyS2) {
            bolehEdit = false;
        } else if (isForm3012) {
            bolehEdit = !isKetuaDipilih;
        } else {
            bolehEdit = isKetuaDipilih;
        }
    } else if (isSidangDoktorPer43) {
        var formSelElSd = document.getElementById(formSelectIdForStatus(statusLulusId));
        var noFormValSd = formSelElSd ? String(formSelElSd.value || '') : '';
        var isForm3061 = /306\.1/i.test(noFormValSd);
        var mapBtnSd = {
            statusLulusDisplay: 'lockNilaiBtn',
            statusLulusTahap2: 'lockNilaiTahap2Btn',
            statusLulusPembimbing: 'lockNilaiPembimbingBtn'
        };
        var penElSd = selectPenilaiEl(mapBtnSd[statusLulusId] || '');
        var hasPenilaiSd = !penElSd || !!String(penElSd.value || '').trim();

        // Status Kelulusan (307.1): hanya Ketua Sidang yang aktif memilih LULUS / TIDAK LULUS
        bolehEdit = hasPenilaiSd && isKetuaDipilih && !isNilaiTerkunciUi && !isFsViewOnlyS2;

        // Status Penelaahan: Ketua Sidang selalu tampil; Pembimbing/Penguji hanya tampil pada Form 306.1
        var penWrapId = statusLulusId === 'statusLulusPembimbing' ? 'statusPenelaahanPembimbingWrap' : 'statusPenelaahanTahap2Wrap';
        var penSelId = statusLulusId === 'statusLulusPembimbing' ? 'statusPenelaahanPembimbing' : 'statusPenelaahanTahap2';
        var penWrap = document.getElementById(penWrapId);
        var penSel = document.getElementById(penSelId);
        var showPenelaahan = hasPenilaiSd && (isKetuaDipilih || isForm3061);
        if (penWrap) {
            penWrap.style.setProperty('display', showPenelaahan ? 'flex' : 'none', 'important');
        }
        if (penSel) {
            penSel.disabled = !showPenelaahan || isNilaiTerkunciUi || isFsViewOnlyS2;
            var targetPenVal = isKetuaDipilih
                ? String((window.TahapConfig && window.TahapConfig.ajuanStatusPenelaahan) || '')
                : String(penSel.dataset.sd3061Saved || '');
            var matchedPen = '';
            if (targetPenVal) {
                Array.from(penSel.options).forEach(function(opt) {
                    if (opt.value && opt.value.toLowerCase() === targetPenVal.toLowerCase()) {
                        matchedPen = opt.value;
                    }
                });
            }
            penSel.value = matchedPen;
            if (penSel.selectedIndex < 0) penSel.value = '';
        }
    } else {
        bolehEdit = isS1
            ? (isKetuaDipilih && !isNilaiTerkunciUi && !isFsViewOnlyS2)
            : (isTUPandi || (isKetuaDipilih && !isNilaiTerkunciUi && !isFsViewOnlyS2));
    }
    if (statusEl) statusEl.disabled = !bolehEdit;
    if (nilaiEl) nilaiEl.disabled = !bolehEdit;
    if (p125) {
        [p125.ip, p125.ta, p125.us].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.disabled = !bolehEdit;
        });
    }
}

function toggleLockButton(tbodyId, btnId) {
    var btn = document.getElementById(btnId);
    if (!btn) return;
    var statusLulusId = statusLulusIdForTbody(tbodyId);
    var isKetuaDipilih = isPenilaiKetuaSidang(selectPenilaiEl(btnId));

    if (isNilaiTerkunciUi) {
        btn.disabled = true;
        setLockNilaiTooltip(btnId, 'Nilai sudah dikunci.');
        syncStatusKelulusanForPenilai(statusLulusId, false);
        return;
    }

    if (isS2 && isNilaiTerkunci && !isTUPandi) {
        btn.disabled = true;
        setLockNilaiTooltip(btnId, 'Nilai sudah dikunci oleh Ketua Sidang.');
        return;
    }

    // Gate approve KPPS prodi (khusus Pembimbing/Penguji): Kunci Nilai diblokir
    // sampai semua anggota KPPS AKTIF prodi approve. Status Lulus tidak disentuh.
    if (isKppsGateBlocking) {
        btn.disabled = true;
        setLockNilaiTooltip(btnId, PESAN_KPPS_GATE || 'Menunggu approve KPPS prodi.');
        syncStatusKelulusanForPenilai(statusLulusId, isKetuaDipilih);
        return;
    }

    var tbody = document.getElementById(tbodyId);
    if (!tbody) { btn.disabled = true; setLockNilaiTooltip(btnId, PESAN_KELENGKAPAN); return; }

    // Ketua Sidang tidak menginput nilai (tabelnya memang dikosongkan), jadi
    // tombol kunci hanya bergantung pada kelengkapan nilai SELURUH penilai
    // yang dihitung server (KELENGKAPAN_NILAI), bukan baris yang terlihat.
    // Sama untuk TU Prodi yang memilih Ketua Sidang di dropdown Penilai.
    var kunciPeranKetua = (isKetuaSidangLogin && !isLockGateActive)
        || (isLockGateActive && isPenilaiKetuaSidang(selectPenilaiEl(btnId)));
    if (kunciPeranKetua) {
        var lengkapKetua = isTUPandi || !!(KELENGKAPAN_NILAI && KELENGKAPAN_NILAI.lengkap);
        btn.disabled = !lengkapKetua;
        // Status Kelulusan HARUS aktif saat penilai = Ketua Sidang
        syncStatusKelulusanForPenilai(statusLulusId, true);
        setLockNilaiTooltip(btnId, lengkapKetua
            ? 'Pilih Status Kelulusan, lalu kunci nilai. Setelah dikunci, nilai tidak dapat diubah.'
            : PESAN_KELENGKAPAN);
        return;
    }

    // Bukan Ketua Sidang: Status Kelulusan disable; tombol kunci mengikuti isi nilai.
    syncStatusKelulusanForPenilai(statusLulusId, false);

    var rows = tbody.querySelectorAll('tr[data-status-catatan]');
    var allFilled = true;
    var hasVisible = false;
    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        if (row.style.display === 'none') continue;
        if (row.id && row.id.indexOf('EmptyRow') !== -1) continue;
        hasVisible = true;
        var sc = row.getAttribute('data-status-catatan');
        if (sc === 'y') {
            if (!isUjianKonfirmasi) {
                var catatanInput = row.querySelector('.catatan-input');
                if (catatanInput && !catatanInput.value.trim()) {
                    allFilled = false;
                    break;
                }
            }
        } else {
            var nilaiInput = row.querySelector('.nilai-input');
            var nilaiTd = nilaiInput ? nilaiInput.closest('td') : null;
            var nilaiHidden = nilaiTd && nilaiTd.style.display === 'none';
            if (nilaiInput && !nilaiInput.disabled && !nilaiHidden && !nilaiInput.value.trim()) {
                allFilled = false;
                break;
            }
        }
    }

    // Level 1 - nilai milik penilai terpilih harus sudah tersimpan di database.
    // Kalau form sudah terisi tapi belum diklik "Simpan", data di DB masih kosong
    // sehingga tombol harus disabled dengan pesan "belum disimpan".
    var perTim = (KELENGKAPAN_NILAI && KELENGKAPAN_NILAI.per_tim) || {};
    var timId = selectPenilaiUntuk(btnId);
    var infoTim = timId ? perTim[timId] : null;
    var belumDisimpan = !infoTim || !infoTim.lengkap;

    var enabled = hasVisible && allFilled && !belumDisimpan;
    btn.disabled = !enabled;

    var pesan = 'Kunci nilai. Setelah dikunci, nilai tidak dapat diubah.';
    if (!enabled) {
        if (belumDisimpan) {
            pesan = PESAN_BELUM_DISIMPAN;
        } else {
            pesan = 'Lengkapi dulu nilai pada baris yang terlihat sebelum mengunci.';
        }
    }
    setLockNilaiTooltip(btnId, pesan);
}

async function lockNilai(tahapan, tbodyId, statusLulusId, btnId) {
    // Jangan buka konfirmasi kalau tombol sedang terkunci oleh gate
    var btnEl = document.getElementById(btnId);
    if (btnEl && btnEl.disabled) {
        if (isKppsGateBlocking) {
            showToast(PESAN_KPPS_GATE || 'Menunggu approve KPPS prodi.', 'error');
            return;
        }
        var wrapEl = btnEl.closest('.lock-nilai-wrap') || btnEl;
        showToast(wrapEl.getAttribute('data-original-title') || 'Nilai belum disimpan.', 'error');
        return;
    }
    var ok = await showConfirmDialog({
        title: 'Kunci Nilai',
        message: 'Apakah Anda yakin ingin mengunci nilai? Setelah dikunci, nilai tidak dapat diubah.',
        confirmText: 'Ya, Kunci',
        type: 'warning'
    });
    if (!ok) return;
    var statusLulus = document.getElementById(statusLulusId);
    var statusLulusVal = statusLulus ? statusLulus.value : '';
    var nilaiHurufEl = document.getElementById(nilaiHurufIdForStatus(statusLulusId));
    var nilaiHurufVal = nilaiHurufEl ? nilaiHurufEl.value : '';
    var p125 = prodi125FieldsForStatus(statusLulusId);
    var ip125El = p125 ? document.getElementById(p125.ip) : null;
    var ta125El = p125 ? document.getElementById(p125.ta) : null;
    var us125El = p125 ? document.getElementById(p125.us) : null;
    var ip125Val = ip125El ? ip125El.value.trim() : '';
    var ta125Val = ta125El ? ta125El.value : '';
    var us125Val = us125El ? us125El.value : '';
    if (isProdi125 && ta125El) {
        nilaiHurufVal = ta125Val;
    }
    var idJudul = (window.TahapConfig.idJudul || '');

    var idTimSidang = '';
    var keterangan = '';
    if (tbodyId === 'penilaianReportBody') {
        idTimSidang = document.getElementById('selectedTimSidangTahap1') ? document.getElementById('selectedTimSidangTahap1').value : '';
        var sel = document.getElementById('penilaianSelect');
        if (sel) {
            var opt = sel.options[sel.selectedIndex];
            if (opt) keterangan = opt.getAttribute('data-keterangan') || '';
        }
    } else if (tbodyId === 'penilaianTahap2Body') {
        idTimSidang = document.getElementById('selectedTimSidangTahap2') ? document.getElementById('selectedTimSidangTahap2').value : '';
        var sel = document.getElementById('penilaiTahap2');
        if (sel) {
            var opt = sel.options[sel.selectedIndex];
            if (opt) keterangan = opt.getAttribute('data-keterangan') || '';
        }
    } else if (tbodyId === 'penilaianTableBody') {
        idTimSidang = document.getElementById('selectedTimSidang') ? document.getElementById('selectedTimSidang').value : '';
        var sel = document.getElementById('penilaiSelect');
        if (sel) {
            var opt = sel.options[sel.selectedIndex];
            if (opt) keterangan = opt.getAttribute('data-keterangan') || '';
        }
    }

    // Ketua Sidang / TU Prodi memilih Ketua Sidang: wajib pilih Status Kelulusan
    // dulu. Ketua Sidang tidak mengisi parameter nilai.
    var kunciSebagaiKetua = isViewOnlyPenilai
        || (String(keterangan || '').toLowerCase().indexOf('ketua sidang') !== -1);
    if (kunciSebagaiKetua && !String(statusLulusVal || '').trim()) {
        showToast('Pilih Status Kelulusan terlebih dahulu sebelum mengunci nilai.', 'error');
        return;
    }
    if (isProdi123 && kunciSebagaiKetua && nilaiHurufEl && !String(nilaiHurufVal || '').trim()) {
        showToast('Pilih Nilai terlebih dahulu sebelum mengunci nilai.', 'error');
        return;
    }
    if (isProdi125 && kunciSebagaiKetua) {
        if (ta125El && !ta125Val) {
            showToast('Pilih Nilai Tugas Akhir terlebih dahulu sebelum mengunci nilai.', 'error');
            return;
        }
        if (us125El && !us125Val) {
            showToast('Pilih Nilai Ujian Sarjana terlebih dahulu sebelum mengunci nilai.', 'error');
            return;
        }
    }

    // Loading state pada tombol Kunci Nilai
    var lockLabel = btnEl ? btnEl.innerHTML : '';
    if (btnEl) { btnEl.disabled = true; btnEl.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Mengunci...'; }

    fetch('/sidang/lock-nilai/' + idJudul, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            nilai_terkunci: 'y',
            tahapan_sidang: tahapan,
            status_lulus: statusLulusVal,
            status_penelaahan: (function() {
                var penSelIdLock = statusLulusId === 'statusLulusPembimbing' ? 'statusPenelaahanPembimbing' : 'statusPenelaahanTahap2';
                var penElLock = document.getElementById(penSelIdLock);
                return (penElLock && !penElLock.disabled && penElLock.value) ? penElLock.value : null;
            })(),
            ip: ip125Val || null,
            nilai_huruf: nilaiHurufVal || null,
            nilai_huruf2: us125Val || null,
            id_tim_sidang: idTimSidang,
            keterangan: keterangan
        })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            isNilaiTerkunci = true;
            if (isS2) {
                showToast('Nilai berhasil dikunci dan status kelulusan diperbarui', 'success');
                showTahapForm((window.TahapConfig.tahapan || ''), (window.TahapConfig.idJudul || ''), 'jadwal');
                return;
            }
            showToast('Nilai berhasil dikunci', 'success');
            // Ketua Sidang dan TU Prodi/Admin tetap boleh mengunci ulang (mis.
            // memperbaiki status lulus). Penilai lain: input & Simpan dimatikan,
            // badge "Nilai Terkunci" sudah dirender server saat halaman dimuat.
            if (!isTUPandi) {
                isNilaiTerkunciUi = true;
                disablePenilaianInputs(tbodyId);
                var simpanBtn = document.getElementById('savePenilaianBtn');
                if (simpanBtn) simpanBtn.disabled = true;
                var formSimpan = document.querySelector('#penilaianForm button[type="submit"]');
                if (formSimpan) formSimpan.disabled = true;
                var statusEl = document.getElementById(statusLulusId);
                if (statusEl && !isViewOnlyPenilai) statusEl.disabled = true;
            }
            // Reset tombol kunci & update state
            if (btnEl) { btnEl.innerHTML = lockLabel; toggleLockButton(tbodyId, btnId); }
            // Reload form supaya badge "Nilai Terkunci" muncul
            if (typeof reloadTahapForm === 'function') {
                reloadTahapForm((window.TahapConfig.tahapan || ''), (window.TahapConfig.idJudul || ''));
            }
        } else {
            showToast('Error: ' + (data.error || data.message || 'Gagal mengunci nilai'), 'error');
            if (btnEl) { btnEl.innerHTML = lockLabel; toggleLockButton(tbodyId, btnId); }
        }
    })
    .catch(function(error) {
        if (btnEl) { btnEl.innerHTML = lockLabel; toggleLockButton(tbodyId, btnId); }
        showToast('Error: ' + error, 'error');
    });
}

async function savePenilaianTahap2() {
    const btn = document.getElementById('savePenilaianTahap2Btn');
    if (btn && btn.disabled) return;
    if (isKppsGateBlocking) {
        showToast(PESAN_KPPS_GATE || 'Menunggu approve KPPS prodi.', 'error');
        return;
    }
    const idJudul = (window.TahapConfig.idJudul || '');
    const tahapan = (window.TahapConfig.tahapan || '');
    const idTimSidang = document.getElementById('selectedTimSidangTahap2').value;

    if (!idTimSidang) {
        showToast('Pilih penilai terlebih dahulu', 'error');
        return;
    }

    const tbody = document.getElementById('penilaianTahap2Body');
    const dataRows = tbody.querySelectorAll('tr.penilaian-tahap2-row');
    const penilaian = [];

    dataRows.forEach(function(row) {
        if (row.style.display === 'none') return;
        if (row.id === 'penilaianTahap2EmptyRow') return;
        if (isProdi121 && isNilaiSkripsiRow(row)) {
            const nilaiEl = row.querySelector('[name$="[nilai]"]');
            if (nilaiEl && nilaiEl.disabled) return;
        }

        const idPenilaianInput = row.querySelector('input[name$="[id_penilaian]"]');
        const nilaiInput = row.querySelector('[name$="[nilai]"]');
        const catatanInput = row.querySelector('textarea[name$="[catatan]"]') || row.querySelector('.catatan-input');
        const statusLulusInput = row.querySelector('[name$="[status_lulus]"]');
        const cekMakalahInput = row.querySelector('.cek-makalah-input');
        if (!idPenilaianInput) return;

        var item = {
            id_penilaian: idPenilaianInput.value,
            nilai: nilaiInput ? normalizeNilaiValue(nilaiInput.value) : '',
            catatan: catatanInput ? catatanInput.value : ''
        };
        if (statusLulusInput) {
            item.status_lulus = statusLulusInput.value;
        }
        if (cekMakalahInput && isPublikasiFormNo(document.getElementById('selectedNoFormTahap2')?.value)) {
            item.cek_makalah = cekMakalahInput.checked ? 'y' : '';
        }
        penilaian.push(item);
    });

    if (penilaian.length === 0) {
        showToast('Tidak ada data penilaian untuk disimpan', 'error');
        return;
    }

    if (!validateNilaiRangeInTbody('penilaianTahap2Body')) {
        return;
    }

    let saved = false;
    try {
        const body = {
            id_judul: idJudul,
            tahapan_sidang: tahapan,
            id_tim_sidang: idTimSidang,
            no_form: document.getElementById('selectedNoFormTahap2')?.value || '',
            penilaian: penilaian
        };
        const statusLulusEl = document.getElementById('statusLulusTahap2');
        const statusLulus = statusLulusEl && statusLulusEl.tagName === 'SELECT' && !statusLulusEl.disabled ? statusLulusEl.value : '';
        if (statusLulus) {
            body.status_lulus = statusLulus;
        }
        const statusPenEl = document.getElementById('statusPenelaahanTahap2');
        const statusPen = statusPenEl && statusPenEl.tagName === 'SELECT' && !statusPenEl.disabled ? statusPenEl.value : '';
        if (statusPen) {
            body.status_penelaahan = statusPen;
        }

        setSavePenilaianLoading(btn, true);
        const res = await fetch('/sidang/penilaian', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok) {
            showToast(formatNilaiServerError(data), 'error');
            return;
        }
        if (data.success) {
            saved = true;
            let msg = 'Penilaian berhasil disimpan';
            if (data.status_lulus_updated) {
                msg += ' & status lulus tersimpan';
            } else if (statusLulus) {
                msg += ' (status lulus tidak diupdate)';
            }
            showToast(msg, 'success');
            if (typeof reloadTahapForm === 'function') {
                reloadTahapForm(tahapan, idJudul);
            }
            window.__penilaianChanged = true;
        } else {
            showToast(formatNilaiServerError(data), 'error');
        }
    } catch (error) {
        showToast('Gagal menyimpan penilaian: ' + error, 'error');
    } finally {
        if (!saved) setSavePenilaianLoading(btn, false);
    }
}

function saveStatusLulusFrom(selectId, silent) {
    const select = document.getElementById(selectId);
    const statusLulus = select ? select.value : '';
    const nilaiHurufEl = document.getElementById(nilaiHurufIdForStatus(selectId));
    let nilaiHuruf = nilaiHurufEl ? nilaiHurufEl.value : '';
    const p125 = prodi125FieldsForStatus(selectId);
    const ip125El = p125 ? document.getElementById(p125.ip) : null;
    const ta125El = p125 ? document.getElementById(p125.ta) : null;
    const us125El = p125 ? document.getElementById(p125.us) : null;
    const ip125Val = ip125El ? ip125El.value.trim() : '';
    const us125Val = us125El ? us125El.value : '';
    if (isProdi125 && ta125El) {
        nilaiHuruf = ta125El.value;
    }
    const hasAnyDecisionField = Boolean(statusLulus || ip125Val || nilaiHuruf || us125Val);
    if (!hasAnyDecisionField) {
        if (!silent) {
            showToast('Pilih nilai atau status kelulusan terlebih dahulu', 'error');
        }
        return;
    }
    if (!isS1 && !statusLulus) {
        if (!silent) {
            showToast('Pilih status kelulusan terlebih dahulu', 'error');
        }
        return;
    }
    const idJudul = (window.TahapConfig.idJudul || '');
    const tahapan = (window.TahapConfig.tahapan || '');

    fetch('/sidang/status-lulus/' + idJudul, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            status_lulus: statusLulus || null,
            ip: ip125Val || null,
            nilai_huruf: nilaiHuruf || null,
            nilai_huruf2: us125Val || null,
            tahapan_sidang: tahapan
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (!silent) {
                showToast('Keputusan Ketua Sidang berhasil disimpan', 'success');
            }
        } else if (!silent) {
            showToast('Error: ' + (data.error || 'Terjadi kesalahan'), 'error');
        }
    })
    .catch(error => {
        if (!silent) {
            showToast('Error: ' + error, 'error');
        }
    });
}

function saveStatusLulusTahap2() {
    saveStatusLulusFrom('statusLulusTahap2');
}

function saveStatusLulusPembimbing() {
    saveStatusLulusFrom('statusLulusPembimbing');
}

function openAkademikForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('akademikForm');
    if (main) main.style.display = 'none';
    if (form) form.style.display = 'block';
}

function closeAkademikForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('akademikForm');
    if (form) form.style.display = 'none';
    if (main) main.style.display = 'block';
}

async function saveTuProdiInput() {
    var form = document.getElementById('akademikFormForm');
    if (!form) return;
    var idJudul = form.querySelector('[name="id_judul"]').value;
    var tahapan = form.querySelector('[name="tahapan_sidang"]').value;

    var body = {
        id_judul: idJudul,
        tahapan_sidang: tahapan,
        ip: document.getElementById('tuIp').value,
        jml_jurnal_q1: document.getElementById('tuQ1').value,
        jml_jurnal_bereputasi1: document.getElementById('tuBr1').value,
        jml_jurnal_bereputasi2: document.getElementById('tuBr2').value
    };
    var rekEl = document.getElementById('tuRek');
    if (rekEl) {
        body.rekomendasi_yudisium = rekEl.value;
    }

    try {
        const res = await fetch('/sidang/penilaian-tu-prodi', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok) {
            var msg = data.error || data.message || JSON.stringify(data.errors || data);
            showToast('Error: ' + msg, 'error');
            return;
        }
        if (data.success) {
            closeAkademikForm();
            showToast(data.message || 'Input Capaian Akademik berhasil disimpan', 'success');
            if (typeof reloadTahapForm === 'function') {
                reloadTahapForm(tahapan, idJudul);
            }
        } else {
            showToast('Error: ' + (data.error || 'Gagal simpan'), 'error');
        }
    } catch (error) {
        showToast('Error: ' + error, 'error');
    }
}

function openPublikasiForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('publikasiForm');
    if (main) main.style.display = 'none';
    if (form) form.style.display = 'block';
    loadPublikasiForm();
}

function closePublikasiForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('publikasiForm');
    if (form) form.style.display = 'none';
    if (main) main.style.display = 'block';
}

async function loadPublikasiForm() {
    var form = document.getElementById('publikasiFormForm');
    if (!form) return;
    var idJudul = form.querySelector('[name="id_judul"]').value;
    var tahapan = form.querySelector('[name="tahapan_sidang"]').value;
    try {
        const res = await fetch('/sidang/publikasi?id_judul=' + encodeURIComponent(idJudul) + '&tahapan_sidang=' + encodeURIComponent(tahapan), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        var s = document.getElementById('pub_submitt'); if (s) s.checked = (data['Submitt'] === 'y');
        var u = document.getElementById('pub_under_review'); if (u) u.checked = (data['Under Review'] === 'y');
        var p = document.getElementById('pub_publish'); if (p) p.checked = (data['Publish'] === 'y');
    } catch (e) {
        showToast('Gagal memuat data publikasi', 'error');
    }
}

async function savePublikasiForm() {
    var form = document.getElementById('publikasiFormForm');
    if (!form) return;
    var idJudul = form.querySelector('[name="id_judul"]').value;
    var tahapan = form.querySelector('[name="tahapan_sidang"]').value;
    var body = {
        id_judul: idJudul,
        tahapan_sidang: tahapan,
        submitt: document.getElementById('pub_submitt') && document.getElementById('pub_submitt').checked ? 'y' : 't',
        under_review: document.getElementById('pub_under_review') && document.getElementById('pub_under_review').checked ? 'y' : 't',
        publish: document.getElementById('pub_publish') && document.getElementById('pub_publish').checked ? 'y' : 't'
    };
    try {
        const res = await fetch('/sidang/publikasi', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            showToast(data.message || 'Gagal menyimpan data publikasi', 'error');
            return;
        }
        showToast(data.message || 'Data publikasi berhasil disimpan', 'success');
        closePublikasiForm();
    } catch (e) {
        showToast('Error: ' + e, 'error');
    }
}

function openLuaranPenelitianForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('luaranPenelitianForm');
    if (main) main.style.display = 'none';
    if (form) form.style.display = 'block';
    loadLuaranPenelitianForm();
}

function closeLuaranPenelitianForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('luaranPenelitianForm');
    if (form) form.style.display = 'none';
    if (main) main.style.display = 'block';
}

async function loadLuaranPenelitianForm() {
    var form = document.getElementById('luaranPenelitianFormForm');
    if (!form) return;
    var idJudul = form.querySelector('[name="id_judul"]').value;
    var tahapan = form.querySelector('[name="tahapan_sidang"]').value;
    try {
        const res = await fetch('/sidang/luaran-penelitian?id_judul=' + encodeURIComponent(idJudul) + '&tahapan_sidang=' + encodeURIComponent(tahapan), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        (data.items || []).forEach(function(item) {
            var cb = form.querySelector('.luaran-status-cb[data-key="' + item.key + '"]');
            if (cb) cb.checked = (item.status === 'y');
            var inp = form.querySelector('.luaran-kemajuan-input[data-key="' + item.key + '"]');
            if (inp) inp.value = (item.kemajuan !== null && item.kemajuan !== undefined) ? item.kemajuan : '';
        });
    } catch (e) {
        showToast('Gagal memuat data luaran penelitian', 'error');
    }
}

async function saveLuaranPenelitianForm() {
    var form = document.getElementById('luaranPenelitianFormForm');
    if (!form) return;
    var idJudul = form.querySelector('[name="id_judul"]').value;
    var tahapan = form.querySelector('[name="tahapan_sidang"]').value;
    var items = [];
    form.querySelectorAll('.luaran-status-cb').forEach(function(cb) {
        var key = cb.getAttribute('data-key');
        var inp = form.querySelector('.luaran-kemajuan-input[data-key="' + key + '"]');
        items.push({
            key: key,
            status: cb.checked ? 'y' : 't',
            kemajuan: inp && inp.value !== '' ? inp.value : null
        });
    });

    try {
        const res = await fetch('/sidang/luaran-penelitian', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                id_judul: idJudul,
                tahapan_sidang: tahapan,
                items: items
            })
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            showToast(data.message || 'Gagal menyimpan data luaran penelitian', 'error');
            return;
        }
        showToast(data.message || 'Data luaran penelitian berhasil disimpan', 'success');
        closeLuaranPenelitianForm();
    } catch (e) {
        showToast('Error: ' + e, 'error');
    }
}

function openPublikasiCapaianDoktorForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('publikasiCapaianDoktorForm');
    if (main) main.style.display = 'none';
    if (form) form.style.display = 'block';
    loadPublikasiCapaianDoktorForm();
}

function closePublikasiCapaianDoktorForm() {
    var main = document.getElementById('penilaianMainTahap2');
    var form = document.getElementById('publikasiCapaianDoktorForm');
    if (form) form.style.display = 'none';
    if (main) main.style.display = 'block';
}

async function loadPublikasiCapaianDoktorForm() {
    var form = document.getElementById('publikasiCapaianDoktorFormForm');
    if (!form) return;
    var idJudul = form.querySelector('[name="id_judul"]').value;
    var tahapan = form.querySelector('[name="tahapan_sidang"]').value;
    try {
        const res = await fetch('/sidang/publikasi-capaian-doktor?id_judul=' + encodeURIComponent(idJudul) + '&tahapan_sidang=' + encodeURIComponent(tahapan), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        (data.items || []).forEach(function(item) {
            var cb = form.querySelector('.pub-doktor-cb[data-key="' + item.key + '"]');
            if (cb) cb.checked = (item.status === 'y');
        });
        var ipEl = document.getElementById('sd_ip');
        var br1El = document.getElementById('sd_jurnal_bereputasi');
        var br2El = document.getElementById('sd_selain_jurnal');
        if (ipEl) ipEl.value = (data.ip !== null && data.ip !== undefined) ? data.ip : '';
        if (br1El) br1El.value = (data.jml_jurnal_bereputasi1 !== null && data.jml_jurnal_bereputasi1 !== undefined) ? data.jml_jurnal_bereputasi1 : '';
        if (br2El) br2El.value = (data.jml_jurnal_bereputasi2 !== null && data.jml_jurnal_bereputasi2 !== undefined) ? data.jml_jurnal_bereputasi2 : '';
    } catch (e) {
        showToast('Gagal memuat data publikasi dan capaian akademik', 'error');
    }
}

function validateSdIpField() {
    var ipEl = document.getElementById('sd_ip');
    var warnEl = document.getElementById('sd_ip_warning');
    if (!ipEl) return true;
    var raw = String(ipEl.value || '').trim().replace(',', '.');
    if (raw === '') {
        if (warnEl) warnEl.style.display = 'none';
        ipEl.classList.remove('is-invalid');
        return true;
    }
    var num = parseFloat(raw);
    if (isNaN(num) || num < 0 || num > 4) {
        if (warnEl) warnEl.style.display = 'block';
        ipEl.classList.add('is-invalid');
        return false;
    }
    if (warnEl) warnEl.style.display = 'none';
    ipEl.classList.remove('is-invalid');
    return true;
}

async function savePublikasiCapaianDoktorForm() {
    var form = document.getElementById('publikasiCapaianDoktorFormForm');
    if (!form) return;
    if (!validateSdIpField()) {
        showToast('Indeks prestasi kumulatif (IP) tidak boleh lebih dari 4.00 (rentang 0.00 - 4.00).', 'error');
        var ipFocus = document.getElementById('sd_ip');
        if (ipFocus) ipFocus.focus();
        return;
    }
    var idJudul = form.querySelector('[name="id_judul"]').value;
    var tahapan = form.querySelector('[name="tahapan_sidang"]').value;
    var items = [];
    form.querySelectorAll('.pub-doktor-cb').forEach(function(cb) {
        items.push({
            key: cb.getAttribute('data-key'),
            status: cb.checked ? 'y' : 't'
        });
    });

    var ipVal = document.getElementById('sd_ip') ? document.getElementById('sd_ip').value : '';
    var br1Val = document.getElementById('sd_jurnal_bereputasi') ? document.getElementById('sd_jurnal_bereputasi').value : '';
    var br2Val = document.getElementById('sd_selain_jurnal') ? document.getElementById('sd_selain_jurnal').value : '';

    try {
        const res = await fetch('/sidang/publikasi-capaian-doktor', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                id_judul: idJudul,
                tahapan_sidang: tahapan,
                items: items,
                ip: ipVal !== '' ? ipVal : null,
                jml_jurnal_bereputasi1: br1Val !== '' ? br1Val : null,
                jml_jurnal_bereputasi2: br2Val !== '' ? br2Val : null
            })
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            showToast(data.message || 'Gagal menyimpan publikasi dan capaian akademik', 'error');
            return;
        }
        showToast(data.message || 'Publikasi dan capaian akademik berhasil disimpan', 'success');
        closePublikasiCapaianDoktorForm();
    } catch (e) {
        showToast('Error: ' + e, 'error');
    }
}

    function submitJadwalTahap2(event) {
    event.preventDefault();
    event.stopPropagation();
    var form = document.getElementById('jadwalFormTahap2Form');
    if (!form || form.dataset.submitting === '1') {
        return;
    }

    var formData = new FormData(form);

    // Validate required fields
    var tglSidang = formData.get('tgl_sidang');
    var waktuSidang = formData.get('waktu_sidang');
    if (!tglSidang || !waktuSidang) {
        showToast('Tgl Seminar/Sidang dan Waktu harus diisi', 'error');
        return;
    }

    // Check if this is "Ajukan" action (is_ajukan_fs or is_ajukan_kpps)
    var isAjukan = formData.get('is_ajukan_fs') === '1' || formData.get('is_ajukan_kpps') === '1';

    // Lock all submit/action buttons to prevent concurrent duplicate requests
    form.dataset.submitting = '1';
    var actionBtns = form.querySelectorAll('button[type="submit"], button[onclick*="submitJadwalTahap2"]');
    var submitBtn = event.submitter || (event.target && event.target.closest ? event.target.closest('button') : null);
    var originalText = submitBtn ? submitBtn.innerHTML : '';
    actionBtns.forEach(function(b) { b.disabled = true; });
    if (submitBtn) {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...';
    }

    function resetButtons() {
        delete form.dataset.submitting;
        actionBtns.forEach(function(b) { b.disabled = false; });
        if (submitBtn && originalText) {
            submitBtn.innerHTML = originalText;
        }
    }

    var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
    var timeoutId = controller ? setTimeout(function() { controller.abort(); }, 30000) : null;

    fetch('/sidang/jadwal-sidang', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Accept': 'application/json'
        },
        body: formData,
        signal: controller ? controller.signal : undefined
    })
    .then(function(response) {
        if (!response.ok) {
            return response.json().catch(function() {
                return {};
            }).then(function(err) {
                throw new Error(err.message || err.error || 'HTTP ' + response.status);
            });
        }
        return response.json();
    })
    .then(function(data) {
        if (timeoutId) clearTimeout(timeoutId);
        if (data.success) {
            showToast(data.message || 'Jadwal sidang berhasil disimpan', 'success');

            // Reset flag ajukan setelah berhasil agar klik Simpan berikutnya tidak ikut mengajukan
            var isAjukanFsEl = form.querySelector('[name="is_ajukan_fs"]');
            if (isAjukanFsEl) { isAjukanFsEl.value = ''; }
            var isAjukanKppsEl = form.querySelector('[name="is_ajukan_kpps"]');
            if (isAjukanKppsEl) { isAjukanKppsEl.value = ''; }

            if (isS2 && isAjukan) {
                resetButtons();
                showTahapForm((window.TahapConfig.tahapan || ''), (window.TahapConfig.idJudul || ''), 'jadwal');
                return;
            }
            // Jika "Ajukan", kembali ke list. Jika hanya "Simpan", tetap di form
            if (isAjukan) {
                // Switch back to jadwal list view — instan, refresh senyap di belakang
                setTimeout(function() {
                    resetButtons();
                    var fEl = document.getElementById('jadwalFormTahap2');
                    var lEl = document.getElementById('jadwalListTahap2');
                    if (fEl) fEl.style.display = 'none';
                    if (lEl) lEl.style.display = 'block';
                    refreshJadwalListQuiet();
                }, 500);
            } else {
                // Tetap di form, hanya re-enable tombol
                resetButtons();
            }
        } else {
            showToast(data.message || 'Gagal menyimpan jadwal sidang', 'error');
            resetButtons();
        }
    })
    .catch(function(error) {
        if (timeoutId) clearTimeout(timeoutId);
        var msg = (error && error.name === 'AbortError')
            ? 'Koneksi ke server terlalu lama (timeout). Silakan coba lagi.'
            : (error && error.message ? error.message : 'Terjadi kesalahan');
        showToast('Error: ' + msg, 'error');
        resetButtons();
    });
}

/**
 * Refresh isi list jadwal secara senyap di belakang layar — tanpa spinner.
 * Konten lama tetap tampil sampai data baru siap, lalu ditukar instan.
 */
function refreshJadwalListQuiet() {
    var tahapanEl = document.querySelector('[name="tahapan_sidang"]');
    var tahapan = (tahapanEl && tahapanEl.value) || (window.TahapConfig.tahapan || '');
    var idJudulEl = document.querySelector('[name="id_judul"]');
    var idJudul = (idJudulEl && idJudulEl.value) || (window.TahapConfig.idJudul || '');

    fetch('/sidang/tahap/' + encodeURIComponent(tahapan) + '?id_judul=' + encodeURIComponent(idJudul) + '&_=' + new Date().getTime(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (r) { return r.text(); })
    .then(function (html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var src = doc.getElementById('jadwalListTahap2');
        var dst = document.getElementById('jadwalListTahap2');
        if (src && dst && !dst.contains(src)) {
            src.style.display = 'block';
            dst.replaceWith(src);
        }
    })
    .catch(function () {});
}

function kembaliKeJadwalListTahap2() {
    // Tampilkan list langsung — transisi instan tanpa loading
    var formEl = document.getElementById('jadwalFormTahap2');
    var listEl = document.getElementById('jadwalListTahap2');
    if (formEl) formEl.style.display = 'none';
    if (listEl) listEl.style.display = 'block';

    // Data terbaru diambil senyap di belakang layar
    refreshJadwalListQuiet();
}

async function hapusJadwal(id, tahapan, idJudul) {
    var ok = await showConfirmDialog({
        title: 'Hapus Jadwal Sidang',
        message: 'Yakin ingin menghapus jadwal sidang ini beserta semua penilaiannya?',
        confirmText: 'Ya, Hapus',
        type: 'danger'
    });
    if (!ok) return;

    fetch('/sidang/jadwal/' + id, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: new URLSearchParams({ _method: 'DELETE' })
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            showToast(data.message || 'Jadwal sidang berhasil dihapus', 'success');
            // Hapus baris jadwal secara lokal — tanpa reload konten modal
            var btnEl = document.querySelector('button[onclick*="hapusJadwal(' + id + ',"]');
            if (btnEl) {
                var tr = btnEl.closest('tr');
                if (tr) tr.remove();
            }
        } else {
            showToast(data.message || 'Gagal menghapus jadwal sidang', 'error');
        }
    })
    .catch(function(error) {
        showToast('Error: ' + error.message, 'error');
    });
}

function reloadTahapForm(tahapan, idJudul) {
    var content = document.getElementById('tahapFormContent');
    var title = document.getElementById('tahapTitle');
    if (!content) { window.location.reload(); return; }

    // Simpan pilihan penilai & form sebelum konten direload
    var selPenilai2 = document.getElementById('penilaiTahap2') ? document.getElementById('penilaiTahap2').value : '';
    var selForm2 = document.getElementById('formTahap2') ? document.getElementById('formTahap2').value : '';
    var selPenilai1 = document.getElementById('penilaianSelect') ? document.getElementById('penilaianSelect').value : '';
    var selForm1 = document.getElementById('formFilterSelect') ? document.getElementById('formFilterSelect').value : '';

    var activeTab = 'jadwal';
    var activeLink = content.querySelector('#myTab a.active, .nav-tabs a.active, ul.nav a.active');
    if (activeLink && activeLink.getAttribute('href')) {
        var href = activeLink.getAttribute('href').replace('#', '');
        if (href) activeTab = href;
    }

    // Jangan kosongkan konten (hindari flash spinner) — biarkan tampilan lama
    // tetap terlihat, konten diganti setelah hasil fetch siap.
    fetch('/sidang/tahap/' + encodeURIComponent(tahapan) + '?id_judul=' + encodeURIComponent(idJudul) + '&_=' + new Date().getTime(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(response) { return response.text(); })
    .then(function(html) {
        content.innerHTML = html;
        content.querySelectorAll('script').forEach(function(oldScript) {
            var newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(function(attr) {
                newScript.setAttribute(attr.name, attr.value);
            });
            newScript.textContent = oldScript.textContent;
            oldScript.parentNode.replaceChild(newScript, oldScript);
        });
        if (title) {
            var labels = {
                'tahap I': 'Ujian Kualifikasi',
                'tahap II': 'Ujian Proposal',
                'tahap IV': 'Sidang Terbuka / Tertutup',
                'Ujian Konfirmasi': 'Ujian Konfirmasi',
                'Penelitian I': 'Penelitian I',
                'Penelitian II': 'Penelitian II',
                'Penelitian III': 'Penelitian III',
                'Penelitian IV': 'Penelitian IV',
                'Sidang Doktor': 'Sidang Doktor',
                'Tesis I': 'Tesis I',
                'Tesis II': 'Tesis II'
            };
            title.textContent = labels[tahapan] || tahapan;
        }
        if (activeTab) {
            var tl = content.querySelector('a[href="#' + activeTab + '"]');
            if (tl) { $(tl).tab('show'); }
        }
        // Pulihkan pilihan penilai & form, lalu filter ulang
        var p2 = document.getElementById('penilaiTahap2');
        var f2 = document.getElementById('formTahap2');
        if (p2) {
            p2.value = selPenilai2;
            if (window.jQuery && jQuery.fn.select2 && jQuery(p2).data('select2')) jQuery(p2).trigger('change');
        }
        if (f2) {
            f2.value = selForm2;
            if (window.jQuery && jQuery.fn.select2 && jQuery(f2).data('select2')) jQuery(f2).trigger('change');
        }
        // Pulihkan hidden input id_tim_sidang & no_form untuk tahap2
        var h2 = document.getElementById('selectedTimSidangTahap2');
        if (h2) h2.value = selPenilai2;
        var nf2 = document.getElementById('selectedNoFormTahap2');
        if (nf2) nf2.value = selForm2;
        if (p2 && typeof filterPenilaianTahap2 === 'function') filterPenilaianTahap2();
        var p1 = document.getElementById('penilaianSelect');
        var f1 = document.getElementById('formFilterSelect');
        if (p1) {
            p1.value = selPenilai1;
            if (window.jQuery && jQuery.fn.select2 && jQuery(p1).data('select2')) jQuery(p1).trigger('change');
        }
        if (f1) {
            f1.value = selForm1;
            if (window.jQuery && jQuery.fn.select2 && jQuery(f1).data('select2')) jQuery(f1).trigger('change');
        }
        // Pulihkan hidden input id_tim_sidang agar save tidak gagal
        var h1 = document.getElementById('selectedTimSidangTahap1');
        if (h1) h1.value = selPenilai1;
        if (p1 && typeof filterPenilaian === 'function') filterPenilaian();
        // Tampilkan Form Penilaian (bukan daftar jadwal)
        var form = document.getElementById('penilaianFormTahap2');
        var list = document.getElementById('jadwalListTahap2');
        if (form) {
            form.style.display = 'block';
            if (list) list.style.display = 'none';
        }
    })
    .catch(function(error) {
        content.innerHTML = '<p class="text-danger text-center py-4">Error loading form: ' + error + '</p>';
    });
}

function showToast(message, type) {
    // Global layout memakai showToast(type, message); dukung kedua urutan argumen.
    if ((message === 'success' || message === 'error' || message === 'warning' || message === 'info') && type !== undefined) {
        var tmp = message; message = type; type = tmp;
    }
    var isSuccess = type === 'success';
    var toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;top:24px;right:24px;z-index:9999;max-width:350px;width:100%;animation:slideInRight 0.3s ease forwards;';
    toast.innerHTML =
        '<div style="background:#fff;border-radius:12px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.08),0 8px 10px -6px rgba(0,0,0,0.05);border-left:4px solid ' + (isSuccess ? '#10b981' : '#ef4444') + ';padding:16px;margin-bottom:12px;">' +
            '<div style="display:flex;align-items:flex-start;">' +
                '<div style="font-size:1.2rem;margin-top:2px;margin-right:12px;color:' + (isSuccess ? '#10b981' : '#ef4444') + '">' +
                    '<i class="fas ' + (isSuccess ? 'fa-check-circle' : 'fa-exclamation-circle') + ' fa-lg"></i>' +
                '</div>' +
                '<div style="flex-grow:1;">' +
                    '<h6 style="margin:0;font-weight:700;color:#1e293b;font-size:0.95rem;">' + (isSuccess ? 'Berhasil' : 'Gagal') + '</h6>' +
                    '<p style="margin:4px 0 0;font-size:0.85rem;line-height:1.4;color:#64748b;">' + message + '</p>' +
                '</div>' +
                '<button type="button" style="background:none;border:none;font-size:1.25rem;color:#94a3b8;cursor:pointer;margin-left:12px;padding:0;line-height:1;" onclick="this.parentElement.parentElement.parentElement.remove()">&times;</button>' +
            '</div>' +
        '</div>';
    document.body.appendChild(toast);
    setTimeout(function() { toast.remove(); }, 3000);
}

window.__initTahapModal = function() {
    window.__syncTahapConfig();
    initNilaiSpinners();
    // Tooltip Kunci Nilai (di-init ulang karena sebagian konten masuk via AJAX)
    initLockNilaiTooltips();
    if (isTUPandi) {
        var _blocked = PESAN_KELENGKAPAN || 'Pembimbing/Penguji belum mengisi nilai.';
        setLockNilaiTooltip('lockNilaiBtn', _blocked);
        setLockNilaiTooltip('lockNilaiTahap2Btn', _blocked);
    }

    $('#myTab a').off('click.tahap').on('click.tahap', function(e) {
        e.preventDefault();
        $(this).tab('show');
    });

    // Cegah interaksi select2 dianggap klik-luar oleh Bootstrap modal
    // (mencegah modal tertutup sendiri saat memilih penilai/form)
    if (!window.__select2ModalGuard) {
        window.__select2ModalGuard = true;
        jQuery(document).on('mousedown mouseup click touchend',
            '.select2-dropdown, .select2-selection, .select2-search__field, li.select2-results__option',
            function (e) { e.stopPropagation(); }
        );
    }

    if (window.jQuery && jQuery.fn.select2) {
        jQuery('.select2-search').each(function() {
            var $el = jQuery(this);
            if ($el.data('select2')) return;
            var hasInlineWidth = $el.attr('style') && /\bwidth\s*:/.test($el.attr('style'));
            var opts = {
                theme: 'bootstrap',
                allowClear: true,
                width: hasInlineWidth ? 'resolve' : '100%'
            };
            var $modal = $el.closest('.modal');
            if ($modal.length) opts.dropdownParent = $modal;
            $el.select2(opts);
        });
    }

    // Auto-isi Penilai setelah Select2 siap (Pembimbing/Penguji + siapa pun yang punya opsi selected)
    // Auto-isi Penilai setelah Select2 siap
    (function autoFillPenilai() {
        var userId = String((window.TahapConfig.userId || '') ?? '');
        var configs = [
            { sel: '#penilaiTahap2', hidden: 'selectedTimSidangTahap2', filterFn: 'filterPenilaianTahap2' },
            { sel: '#penilaianSelect', hidden: 'selectedTimSidangTahap1', filterFn: 'filterPenilaian' },
            { sel: '#penilaiSelect', hidden: 'selectedTimSidang', filterFn: 'loadPenilaianForm' }
        ];
        configs.forEach(function (cfg) {
            var el = document.querySelector(cfg.sel);
            if (!el) return;
            var chosen = el.value;
            if (!chosen) {
                var opt = Array.from(el.options).find(function (o) {
                    return o.value && (
                        String(o.getAttribute('data-user-id') || '') === userId
                        || o.selected
                    );
                });
                if (!opt) opt = el.querySelector('option[selected]');
                if (opt && opt.value) chosen = opt.value;
            }
            if (!chosen) return;
            el.value = chosen;
            if (window.jQuery && jQuery(el).data('select2')) {
                jQuery(el).val(chosen).trigger('change');
            } else {
                el.dispatchEvent(new Event('change', { bubbles: true }));
            }
            var h = document.getElementById(cfg.hidden);
            if (h) h.value = chosen;
            if (typeof window[cfg.filterFn] === 'function') {
                try { window[cfg.filterFn](); } catch (e) {}
            }
        });
    })();

    // Nonaktifkan Status Tim yang sudah dipakai anggota tim lain
    var timForms = document.querySelectorAll('form[id^="timSidangForm"]');
    timForms.forEach(function(formEl) {
        refreshStatusTimOptions(formEl, '');
    });

$('#skModal').off('show.bs.modal.tahap').on('show.bs.modal.tahap', function () {
    var tahapan = $('#skTahapan').val();
    var idJudul = $('#skIdJudul').val();
    var noSkInput = $('#skForm input[name="no_sk"]');
    if (noSkInput.val() === '') {
        fetch('/sidang/sk/next/' + encodeURIComponent(tahapan) + '?id_judul=' + encodeURIComponent(idJudul))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    noSkInput.val(data.no_sk);
                }
            })
            .catch(function() {});
    }
});

// Initialize penilaian form filters to empty state
var penilaianForm = document.getElementById('penilaianForm');
if (penilaianForm) {
    var tb = document.getElementById('penilaianTableBody');
    if (tb) {
        Array.from(tb.children).forEach(function(row) {
            if (row.id !== 'penilaianFormEmptyRow') {
                row.style.display = 'none';
            }
        });
        var er = document.getElementById('penilaianFormEmptyRow');
        if (er) er.style.display = '';
    }
    loadPenilaianForm();
}
var reportBody = document.getElementById('penilaianReportBody');
if (reportBody) {
    Array.from(reportBody.children).forEach(function(row) {
        if (row.id !== 'penilaianEmptyRow') {
            row.style.display = 'none';
        }
    });
    var er2 = document.getElementById('penilaianEmptyRow');
    if (er2) er2.style.display = '';
    filterPenilaian();
}
var tahap2Body = document.getElementById('penilaianTahap2Body');
if (tahap2Body) {
    Array.from(tahap2Body.children).forEach(function(row) {
        if (row.id !== 'penilaianTahap2EmptyRow') {
            row.style.display = 'none';
        }
    });
    var er3 = document.getElementById('penilaianTahap2EmptyRow');
    if (er3) er3.style.display = '';
    filterPenilaianTahap2();
}
setTimeout(restoreSavedPenilaianValues, 100);
};

// Pulihkan nilai tersimpan (nilai huruf & status lulus per baris) dari data attribute
// untuk tabel Tahap II. Mengatasi kasus value select tidak tampil setelah render/filter.
function restoreSavedPenilaianValues() {
    ['penilaianTahap2Body', 'penilaianReportBody'].forEach(function(tbodyId) {
        var tbody = document.getElementById(tbodyId);
        if (!tbody) return;
        tbody.querySelectorAll('tr[data-nilai-huruf]').forEach(function(row) {
            var nilaiEl = row.querySelector('.nilai-input');
            var huruf = row.getAttribute('data-nilai-huruf') || '';
            if (nilaiEl && huruf && nilaiEl.tagName === 'SELECT') {
                nilaiEl.value = huruf;
            }
            var stEl = row.querySelector('.status-lulus-input');
            var statusRow = (row.getAttribute('data-status-lulus-row') || '').toUpperCase();
            if (stEl && statusRow && statusRow !== 'LULUS' && statusRow !== 'TIDAK LULUS') {
                // tempo map lama
                statusRow = '';
            }
            if (stEl && statusRow) {
                stEl.value = statusRow;
            }
        });
    });
}
if (typeof window !== 'undefined') {
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(restoreSavedPenilaianValues, 400);
    });
    window.restoreSavedPenilaianValues = restoreSavedPenilaianValues;
}

// Input & change listeners for dynamic lock button validation + live Nilai Rata-rata
function handlePenilaianBodyValueChange(e) {
    if (e.target.closest('#penilaianReportBody')) {
        toggleLockButton('penilaianReportBody', 'lockNilaiBtn');
        updateNilaiRataRataForTbody('penilaianReportBody');
    } else if (e.target.closest('#penilaianTahap2Body')) {
        toggleLockButton('penilaianTahap2Body', 'lockNilaiTahap2Btn');
        updateNilaiRataRataForTbody('penilaianTahap2Body');
    } else if (e.target.closest('#penilaianTableBody')) {
        toggleLockButton('penilaianTableBody', 'lockNilaiPembimbingBtn');
        updateNilaiRataRataForTbody('penilaianTableBody');
    }
}
if (!window.__tahapPenilaianBodyBound) {
    window.__tahapPenilaianBodyBound = true;
    document.addEventListener('input', handlePenilaianBodyValueChange);
    document.addEventListener('change', handlePenilaianBodyValueChange);
}

// All ajuan data for jadwal edit


function openJadwalForm(el) {
    var form = document.getElementById('jadwalFormTahap2Form');
    if (!form) return;
    var fields = ['tgl_sidang','waktu_sidang','waktu_selesai','ruang_sidang','tgl_surat_undangan','no_surat_undangan','tgl_surat_penelaah','no_surat_penelaah','tgl_hasil_penelahan','email_surat','no_sk_kelulusan','semester','thn_akademik'];
    var idInput = document.getElementById('id_ajuan_tahap2');

    // Find record by id
    var data = null;
    if (typeof el === 'object' && el !== null && el.dataset) {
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
            'no_sk_kelulusan': el.dataset.noSkKelulusan || null,
            'semester': el.dataset.semester || null,
            'thn_akademik': el.dataset.thnAkademik || null
        };
    } else if (el) {
        if (typeof _allAjuanData !== 'undefined' && _allAjuanData) {
            for (var i = 0; i < _allAjuanData.length; i++) {
                if (_allAjuanData[i].id == el) { data = _allAjuanData[i]; break; }
            }
        }
    }

    if (data) {
        fields.forEach(function(name) {
            var fieldEl = form.querySelector('[name="' + name + '"]');
            if (fieldEl && data[name] !== undefined && data[name] !== null && data[name] !== '') fieldEl.value = data[name];
        });
        if (idInput && data.id) idInput.value = data.id;
    } else {
        // New entry (no record clicked): reset form to blank
        fields.forEach(function(name) {
            var fieldEl = form.querySelector('[name="' + name + '"]');
            if (fieldEl) fieldEl.value = '';
        });
        if (idInput) idInput.value = '';
    }

    document.getElementById('jadwalListTahap2').style.display = 'none';
    document.getElementById('jadwalFormTahap2').style.display = 'block';
}

function cetakSuratKesediaan() {
    var idJudul = document.querySelector('#jadwalFormTahap2Form [name="id_judul"]').value;
    var tahapan = document.querySelector('#jadwalFormTahap2Form [name="tahapan_sidang"]').value;
    if (!idJudul) { alert('Data jadwal belum tersedia.'); return; }
    var url = window.TahapConfig.routes.suratKesediaan;
    url = url.replace(':idJudul', encodeURIComponent(idJudul)).replace(':tahapan', encodeURIComponent(tahapan));
    window.open(url, '_blank');
}

function cetakUndangan() {
    var idJudul = document.querySelector('#jadwalFormTahap2Form [name="id_judul"]').value;
    var tahapan = document.querySelector('#jadwalFormTahap2Form [name="tahapan_sidang"]').value;
    if (!idJudul) { alert('Data jadwal belum tersedia.'); return; }
    var url = window.TahapConfig.routes.cetakUndangan;
    url = url.replace(':idJudul', encodeURIComponent(idJudul)).replace(':tahapan', encodeURIComponent(tahapan));
    window.open(url, '_blank');
}

function cetakPedomanKetuaSidang(idJudul, tahapan) {
    var url = window.TahapConfig.routes.cetakPedKetuaSidang;
    url = url.replace(':idJudul', idJudul).replace(':tahapan', encodeURIComponent(tahapan));
    window.open(url, '_blank');
}

function cetakDaftarHadir(idJudul, tahapan) {
    var url = window.TahapConfig.routes.cetakDaftarHadir;
    url = url.replace(':idJudul', idJudul).replace(':tahapan', encodeURIComponent(tahapan));
    window.open(url, '_blank');
}

function cetakForm() {
    var idTimSidang = document.getElementById('selectedTimSidangTahap2').value;
    if (!idTimSidang) { alert('Pilih penilai terlebih dahulu.'); return; }
    // Deklarasi awal (dipakai pengecekan 221 Tesis II & 125 S1 di bawah) — hindari undefined akibat hoisting.
    var tahapan = document.querySelector('#penilaianFormTahap2Form [name="tahapan_sidang"]').value;

    // S1 Prodi 125: buka modal pilihan jenis cetak (TA I: SKRIPSI/SIDANG, TA II: SKRIPSI/SIDANG/publikasi)
    if (isS1 && String(kodeProdi).trim() === '125' && typeof window.openJenisCetak125Modal === 'function') {
        window.openJenisCetak125Modal(tahapan);
        return;
    }

    var noForm = document.getElementById('selectedNoFormTahap2').value;
    if (!noForm) { alert('Pilih Form terlebih dahulu.'); return; }

    // S3 PER 43 Ujian Konfirmasi: buka modal pilihan (301.1 PENILAIAN UJIAN / 301.2 PENELAAHAN)
    if (isUjianKonfirmasi && typeof window.openJenisCetakKonfirmasiModal === 'function') {
        window.openJenisCetakKonfirmasiModal(noForm);
        return;
    }

    // S3 PER 43 Sidang Doktor: buka modal pilihan (306.1 PENELAAHAN / 307.1 SIDANG)
    if (isSidangDoktorPer43 && typeof window.openJenisCetakSidangDoktorModal === 'function') {
        window.openJenisCetakSidangDoktorModal(noForm);
        return;
    }

    // Prodi 221 Tesis II: pilih Sidang / Mata Kuliah sebelum cetak penilaian.
    if (String(kodeProdi).trim() === '221'
        && String(tahapan).trim().toLowerCase() === 'tesis ii'
        && typeof window.openJenisCetakModal === 'function') {
        window.openJenisCetakModal('form');
        return;
    }

    // Prodi 225: Tesis I dan Tesis II pilih Mata Kuliah lewat modal.
    if (String(kodeProdi).trim() === '225' && typeof window.openBaSidangModal === 'function') {
        window.openBaSidangModal('form');
        return;
    }

    var idJudul = document.querySelector('#penilaianFormTahap2Form [name="id_judul"]').value;
    var url = window.TahapConfig.routes.cetakForm;
    url = url.replace(':idJudul', idJudul).replace(':tahapan', encodeURIComponent(tahapan));
    url += '?id_tim_sidang=' + encodeURIComponent(idTimSidang);
    url += '&no_form=' + encodeURIComponent(noForm);
    window.open(url, '_blank');
}

function cetakBeritaAcara() {
    var idJudul = document.querySelector('#penilaianFormTahap2Form [name="id_judul"]').value;
    var tahapan = document.querySelector('#penilaianFormTahap2Form [name="tahapan_sidang"]').value;
    var noForm = document.getElementById('selectedNoFormTahap2').value;
    var isTesisII = String(tahapan).trim().toLowerCase() === 'tesis ii';
    if (!idJudul) { alert('ID Judul tidak ditemukan.'); return; }
    if (isSidangDoktorPer43 && typeof window.openJenisCetakBaSidangDoktorModal === 'function') {
        window.openJenisCetakBaSidangDoktorModal();
        return;
    }
    if (isS2 && !noForm) { alert('Pilih Form terlebih dahulu.'); return; }

    // Prodi 221 Tesis II: pilih Sidang / Mata Kuliah sebelum cetak BA.
    if (String(kodeProdi).trim() === '221' && isTesisII
        && typeof window.openJenisCetakModal === 'function') {
        window.openJenisCetakModal('ba');
        return;
    }

    // Prodi 225: Tesis I dan Tesis II pilih Mata Kuliah lewat modal.
    if (String(kodeProdi).trim() === '225' && typeof window.openBaSidangModal === 'function') {
        window.openBaSidangModal();
        return;
    }

    var url = window.TahapConfig.routes.cetakBeritaAcara;
    url = url.replace(':idJudul', idJudul).replace(':tahapan', encodeURIComponent(tahapan));
    if (isS2) {
        url += '?no_form=' + encodeURIComponent(noForm);
    }
    window.open(url, '_blank');
}

function showUsulanPerbaikan(btn) {
    var isi = btn.getAttribute('data-isi') || '';

    document.getElementById('usulanPerbaikanIsi').textContent = isi;

    jQuery('#usulanPerbaikanModal').modal('show');
}

function kirimNotifikasiApprove(idAjuan, idJudul) {
    var btn = document.getElementById('btnKirimNotifikasi');
    window.__kirimNotifIdAjuan = idAjuan;
    window.__kirimNotifIdJudul = idJudul;
    window.__kirimNotifBtn = btn;
    jQuery('#modalKonfirmasiKirimNotif').modal('show');
}

function doKirimNotifikasiApprove() {
    jQuery('#modalKonfirmasiKirimNotif').modal('hide');
    var idAjuan = window.__kirimNotifIdAjuan;
    var idJudul = window.__kirimNotifIdJudul;
    var btn = window.__kirimNotifBtn;

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...';
    }

    fetch(window.TahapConfig.routes.notifikasiApproveKirim, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': (window.TahapConfig.csrfToken || ''),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            id_ajuan_sidang: idAjuan,
            id_judul: idJudul
        })
    })
    .then(function(response) {
        if (!response.ok) {
            return response.text().then(function(txt) {
                var msg = 'Terjadi kesalahan (HTTP ' + response.status + ')';
                try { var j = JSON.parse(txt); msg = j.message || j.error || msg; } catch(e) {}
                throw new Error(msg);
            });
        }
        return response.json();
    })
    .then(function(data) {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-envelope mr-1"></i> Kirim Notifikasi Approve';
        }

        if (data.success) {
            var lines = [data.message];
            var queued = data.queued_names || data.sent_names || [];
            if (queued.length > 0) {
                lines.push('Antrean: ' + queued.join(', '));
            }
            if (data.skipped_names && data.skipped_names.length > 0) {
                lines.push('Dilewati: ' + data.skipped_names.join(', '));
            }
            showToast(lines.join(' | '), 'success');
        } else {
            showToast(data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(function(err) {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-envelope mr-1"></i> Kirim Notifikasi Approve';
        }
        showToast(err.message || 'Gagal mengirim notifikasi', 'error');
    });
}

if (window.TahapConfig && typeof window.__initTahapModal === 'function') {
    window.__initTahapModal();
}
