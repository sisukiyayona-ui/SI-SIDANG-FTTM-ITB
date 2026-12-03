<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use App\Models\TUserProdi;
use App\Models\TUserRole;
use App\Models\TUser;
use App\Models\TProdi;
use App\Models\TFs;
use App\Models\TKpps;
use App\Support\EncryptedUuid;
use App\Services\SpsiService;
use App\Services\OneAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Cek apakah NIP/NIM (atau akun INA/username) sudah terpakai akun lain.
     * Dipakai form user untuk notif realtime saat mengetik/memilih dari data pusat ITB.
     */
    public function checkNipNim(Request $request)
    {
        $value = trim((string) $request->query('value', ''));
        if ($value === '') {
            return response()->json(['available' => true]);
        }

        $excludeId = null;
        if ($request->filled('exclude')) {
            $excludeId = EncryptedUuid::decode((string) $request->query('exclude'));
        }

        $value = strtolower($value);
        $users = TUser::select(['id', 'NIP_NIM', 'AKUN_INA', 'USERNAME', 'NAMA_LENGKAP'])
            ->where(function ($q) use ($value) {
                $q->whereRaw('LOWER(NIP_NIM) = ?', [$value])
                    ->orWhereRaw('LOWER(AKUN_INA) = ?', [$value])
                    ->orWhereRaw('LOWER(USERNAME) = ?', [$value]);
            })
            ->when($excludeId !== null, fn ($q) => $q->where('id', '!=', $excludeId))
            ->get();

        if ($users->isEmpty()) {
            return response()->json(['available' => true]);
        }

        $u = $users->first();
        $field = strtolower((string) $u->nip_nim) === $value
            ? 'NIP/NIM'
            : (strtolower((string) $u->akun_ina) === $value ? 'Akun INA' : 'Username');

        return response()->json([
            'available' => false,
            'field'     => $field,
            'nama'      => $u->nama_lengkap,
            'nip_nim'   => $u->nip_nim,
            'akun_ina'  => $u->akun_ina,
        ]);
    }

    public function index(Request $request)
    {
        $authUser = session('auth_user');
        $query = TUser::query();

        if ($authUser['role'] === 'TU Prodi') {
            $kodeProdis = TProdi::whereIn('id', $authUser['id_prodi'] ?? [])->pluck('KODE_PRODI')->all();
            if (!empty($kodeProdis)) {
                $query->whereIn('kode_prodi', $kodeProdis);
            }
        }

        // Server-side search/filter
        if ($searchNip = $request->get('nip_nim')) {
            $query->where('NIP_NIM', 'like', '%' . $searchNip . '%');
        }
        if ($searchNama = $request->get('nama_lengkap')) {
            $query->where('NAMA_LENGKAP', 'like', '%' . $searchNama . '%');
        }
        if ($searchEmail = $request->get('email')) {
            $query->where('EMAIL', 'like', '%' . $searchEmail . '%');
        }
        if ($searchStatusPegawai = $request->get('status_pegawai')) {
            $query->where('STATUS_PEGAWAI', $searchStatusPegawai);
        }
        if ($searchJenisUser = $request->get('jenis_user')) {
            $query->where('JENIS_USER', $searchJenisUser);
        }
        if ($searchProdi = $request->get('nama_prodi')) {
            $query->where(function ($q) use ($searchProdi) {
                $q->where('NAMA_PRODI', 'like', '%' . $searchProdi . '%')
                  ->orWhere('KODE_PRODI', 'like', '%' . $searchProdi . '%');
            });
        }
        if ($searchStatusAktif = $request->get('status_aktif')) {
            $query->where('STATUS_AKTIF', $searchStatusAktif);
        }

        $users = $query->orderBy('id', 'desc')->paginate($this->resolvePerPage($request))->withQueryString()->through(function ($u) {
            return [
                'id'             => EncryptedUuid::encode($u->id),
                'nip_nim'        => $u->nip_nim,
                'nama_lengkap'   => $u->nama_lengkap,
                'email'          => $u->email,
                'akun_ina'       => $u->akun_ina,
                'username'       => $u->username,
                'status_pegawai' => $u->status_pegawai,
                'jenis_user'     => $u->jenis_user,
                'kode_prodi'     => $u->kode_prodi,
                'nama_prodi'     => $u->nama_prodi,
                'kode_fs'        => $u->kode_fs,
                'nama_fs'        => $u->nama_fs,
                'strata'         => $u->strata,
                'thn_angkatan'   => $u->thn_angkatan,
                'status_aktif'   => $u->status_aktif,
                'status_approve' => $u->status_approve,
                'status_kaprodi' => $u->status_kaprodi,
                'status_dekan'   => $u->status_dekan,
                'status_wda'     => $u->status_wda,
                'asal_instansi'  => $u->asal_instansi,
                'instansi'       => $u->instansi,
            ];
        });

        $prodiQuery = TProdi::where('STATUS_AKTIF', 'AKTIF');
        if ($authUser['role'] === 'TU Prodi') {
            $prodiQuery->whereIn('id', $authUser['id_prodi'] ?? []);
        }
        $prodis = $prodiQuery->orderBy('KODE_PRODI')->get();
        $fakultas = TFs::all();

        if ($request->ajax()) {
            $tableHtml = view('master._user_table', compact('users'))->render();
            return response()->json(['html' => $tableHtml]);
        }

        return view('master.user', compact('users', 'prodis', 'fakultas'));
    }

    public function edit($id)
    {
        $id = EncryptedUuid::decode($id);
        $u = $id === null ? null : TUser::find($id);
        if (!$u) {
            return response()->json(null, 404);
        }

        return response()->json([
            'id'             => EncryptedUuid::encode($u->id),
            'nip_nim'        => $u->nip_nim,
            'nama_lengkap'   => $u->nama_lengkap,
            'email'          => $u->email,
            'akun_ina'       => $u->akun_ina,
            'username'       => $u->username,
            'status_pegawai' => $u->status_pegawai,
            'jenis_user'     => $u->jenis_user,
            'kode_prodi'     => $u->kode_prodi,
            'nama_prodi'     => $u->nama_prodi,
            'kode_fs'        => $u->kode_fs,
            'nama_fs'        => $u->nama_fs,
            'strata'         => $u->strata,
            'thn_angkatan'   => $u->thn_angkatan,
            'status_aktif'   => $u->status_aktif,
            'status_approve' => $u->status_approve,
            'status_kaprodi' => $u->status_kaprodi,
            'status_dekan'   => $u->status_dekan,
            'status_wda'     => $u->status_wda,
            'asal_instansi'  => $u->asal_instansi,
            'instansi'       => $u->instansi,
            'kk'             => $u->kk,
            'signature'      => $u->signature,
            'roles'          => $u->roles(),
            'prodi_ids'      => TUserProdi::where('ID_USER', $u->id)->pluck('ID_PRODI')->map(fn($id) => (string) $id)->toArray(),
        ]);
    }

    public function store(Request $request)
    {
    try {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'nip_nim'        => ['required', 'string', 'regex:/^[0-9]+$/'],
                'nama_lengkap'   => 'required',
                'email'          => 'required|email',
                'username'       => 'nullable|unique:t_user,USERNAME',   // ✅ fix escape
                'password'       => 'nullable|min:4',
                'jenis_user'     => 'required|array|min:1',
                'kode_fs'        => 'required|string',
                'id_prodi'       => $this->isProdiRequired($request) ? 'required|array|min:1' : 'nullable|array',
                'status_pegawai' => 'required',
                'strata'         => ['nullable', 'in:S1,S2,S3'],
                'status_aktif'   => 'required',
                'status_approve' => 'nullable|in:t,f',
            ], [
                'kode_fs.required'   => 'Fakultas wajib dipilih.',
                'id_prodi.required'  => 'Program Studi wajib dipilih minimal satu.',
                'id_prodi.array'     => 'Program Studi wajib dipilih minimal satu.',
                'id_prodi.min'       => 'Program Studi wajib dipilih minimal satu.',
                'status_pegawai.required' => 'Status User wajib dipilih.',
                'strata.in'          => 'Strata tidak valid (harus S1, S2, atau S3).',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                    'errors'  => $validator->errors(),
                ], 422);
            }

            if ($strataError = $this->strataMahasiswaError($request)) {
                return response()->json([
                    'success' => false,
                    'message' => $strataError,
                    'errors'  => ['strata' => [$strataError]],
                ], 422);
            }

            // Guard: NIP/NIM (dan padanan akun) harus belum terpakai akun lain
            if ($conflict = $this->validateNipNimAvailable($request)) {
                return response()->json([
                    'success' => false,
                    'message' => $conflict['message'],
                    'errors'  => ['nip_nim' => [$conflict['message']]],
                ], 422);
            }

            [$kodeProdi, $namaProdi] = $this->resolveProdi($request);
            [$kodeFs, $namaFs]       = $this->resolveFs($request);
            $roles       = array_values(array_filter((array) $request->jenis_user));
            $primaryRole = $roles[0] ?? 'Mahasiswa';
            $hashedPassword = $request->filled('password') ? Hash::make($request->password) : null;
            $signature   = $this->handleSignatureUpload($request);
    
            $user = TUser::create([
                'NIP_NIM'        => $request->nip_nim,
                'NAMA_LENGKAP'   => $request->nama_lengkap,
                'EMAIL'          => $request->email,
                'AKUN_INA'       => $request->akun_ina,
                'USERNAME'       => $request->username,
                'PASSWORD'       => $hashedPassword,
                'JENIS_USER'     => $primaryRole,
                'STATUS_PEGAWAI' => $request->status_pegawai,
                'KODE_PRODI'     => $kodeProdi,
                'NAMA_PRODI'     => $namaProdi,
                'KODE_FS'        => $kodeFs,
                'NAMA_FS'        => $namaFs,
                'STRATA'         => $request->strata,
                'THN_ANGKATAN'   => $request->thn_angkatan,
                'STATUS_AKTIF'   => $request->status_aktif,
                'STATUS_APPROVE' => $request->input('status_approve', 't') ?: 't',
                'STATUS_KAPRODI' => $request->status_kaprodi,
                'STATUS_DEKAN'   => $request->status_dekan,
                'STATUS_WDA'     => $request->status_wda,
                'ASAL_INSTANSI'  => $request->asal_instansi,
                'INSTANSI'       => $request->instansi,
                'KK'             => $request->kk,
                'SIGNATURE'      => $signature,
                'TGL_CREATE'     => now(),
                'TGL_UPDATE'     => now(),
            ]);
    
            $this->syncRoles($user->id, $roles);
            $this->syncUserProdi($user->id, $request->input('id_prodi', ''));
            \Illuminate\Support\Facades\Cache::forget('master.pembimbing_penguji_users');
    
            return response()->json([
                'success' => true,
                'user_id' => (string) $user->id,
                'id'      => EncryptedUuid::encode($user->id),
            ]);
        } catch (\Throwable $e) {
            Log::error('UserStore failed', [
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
                'trace'     => $e->getTraceAsString(),
                'nip_nim'   => $request->nip_nim,
                'email'     => $request->email,
                'jenis_user'=> $request->jenis_user,
            ]);
    
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $id = EncryptedUuid::decode($id);
        if ($id === null) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        $request->validate([
            'nip_nim'        => ['required', 'string', 'regex:/^[0-9]+$/'],
            'nama_lengkap'   => 'required',
            'email'          => 'required|email',
            'username'       => 'nullable|unique:t_user,USERNAME,' . $id . ',id',
            'password'       => 'nullable|min:4',
            'jenis_user'     => 'required|array|min:1',
            'kode_fs'        => 'required|string',
            'id_prodi'       => $this->isProdiRequired($request) ? 'required|array|min:1' : 'nullable|array',
            'status_pegawai' => 'required',
            'strata'         => ['nullable', 'in:S1,S2,S3'],
            'status_aktif'   => 'required',
            'status_approve' => 'nullable|in:t,f',
        ], [
            'kode_fs.required'  => 'Fakultas wajib diisi.',
            'id_prodi.required' => 'Program Studi wajib dipilih minimal satu.',
            'id_prodi.array'    => 'Program Studi wajib dipilih minimal satu.',
            'id_prodi.min'      => 'Program Studi wajib dipilih minimal satu.',
            'status_pegawai.required' => 'Status User wajib dipilih.',
            'strata.in'          => 'Strata tidak valid (harus S1, S2, atau S3).',
        ]);

        if ($strataError = $this->strataMahasiswaError($request)) {
            return response()->json([
                'success' => false,
                'message' => $strataError,
                'errors'  => ['strata' => [$strataError]],
            ], 422);
        }

        // Guard: NIP/NIM (dan padanan akun) harus belum dipakai user lain
        $user = TUser::find($id);
        if ($conflict = $this->validateNipNimAvailable($request, $user)) {
            return response()->json([
                'success' => false,
                'message' => $conflict['message'],
                'errors'  => ['nip_nim' => [$conflict['message']]],
            ], 422);
        }

        if ($user) {
            [$kodeProdi, $namaProdi] = $this->resolveProdi($request, $user);
            [$kodeFs, $namaFs] = $this->resolveFs($request, $user);

            $roles = array_values(array_filter((array) $request->jenis_user));
            $primaryRole = $roles[0] ?? $user->JENIS_USER;

            $data = [
                'NIP_NIM'        => $request->nip_nim,
                'NAMA_LENGKAP'   => $request->nama_lengkap,
                'EMAIL'          => $request->email,
                'AKUN_INA'       => $request->akun_ina,
                'USERNAME'       => $request->username,
                'JENIS_USER'     => $primaryRole,
                'STATUS_PEGAWAI' => $request->status_pegawai,
                'KODE_PRODI'     => $kodeProdi,
                'NAMA_PRODI'     => $namaProdi,
                'KODE_FS'        => $kodeFs,
                'NAMA_FS'        => $namaFs,
                'STRATA'         => $request->strata,
                'THN_ANGKATAN'   => $request->thn_angkatan,
                'STATUS_AKTIF'   => $request->status_aktif,
                'STATUS_APPROVE' => $request->filled('status_approve') ? $request->status_approve : ($user->STATUS_APPROVE ?: 't'),
                'STATUS_KAPRODI' => $request->status_kaprodi,
                'STATUS_DEKAN'   => $request->status_dekan,
                'STATUS_WDA'     => $request->status_wda,
                'ASAL_INSTANSI'  => $request->asal_instansi,
                'INSTANSI'       => $request->instansi,
                'KK'             => $request->kk,
                'TGL_UPDATE'     => now(),
            ];

            if ($request->filled('password')) {
                $data['PASSWORD'] = Hash::make($request->password);
            }

            $signature = $this->handleSignatureUpload($request);
            if ($signature) {
                $data['SIGNATURE'] = $signature;
            }

            $user->update($data);
            $this->syncRoles($user->id, $roles);
            $this->syncUserProdi($user->id, $request->input('id_prodi', ''));
            \Illuminate\Support\Facades\Cache::forget('master.pembimbing_penguji_users');
            // Notifikasi akun (Disetujui/Ditolak) tidak disimpan ke DB —
            // hanya notifikasi pengajuan sidang/approve yang tampil.
        }

        return response()->json(['success' => true]);
    }

    /**
     * Guard: pastikan NIP/NIM (dan padanan AKUN_INA/USERNAME) belum dipakai akun lain.
     * Mengembalikan array berisi pesan error siap kirim ke klien, atau null jika aman.
     */
    private function validateNipNimAvailable(Request $request, ?TUser $existing = null): ?array
    {
        $value = strtolower(trim((string) $request->input('nip_nim')));
        if ($value === '') {
            return null; // biarkan validasi required yang menangani
        }

        $conflict = TUser::where(function ($q) use ($value) {
            $q->whereRaw('LOWER(NIP_NIM) = ?', [$value])
                ->orWhereRaw('LOWER(AKUN_INA) = ?', [$value])
                ->orWhereRaw('LOWER(USERNAME) = ?', [$value]);
        })
            ->when($existing !== null, fn ($q) => $q->where('id', '!=', $existing->id))
            ->first();

        if (!$conflict) {
            return null;
        }

        $field = strtolower((string) $conflict->nip_nim) === $value
            ? 'NIP/NIM'
            : (strtolower((string) $conflict->akun_ina) === $value ? 'Akun INA' : 'Username');

        return [
            'message' => $field . ' ' . $value . ' sudah terpakai oleh akun lain: '
                . ($conflict->nama_lengkap ?: '-')
                . ' (' . ($conflict->nip_nim ?: $conflict->akun_ina ?: $conflict->username) . ').',
        ];
    }

    private function isProdiRequired(Request $request): bool
    {
        $roles = array_map(fn($r) => strtolower(trim((string) $r)), (array) $request->input('jenis_user', []));
        $statusPegawai = strtolower(trim((string) $request->input('status_pegawai', '')));
        return $statusPegawai === 'mahasiswa'
            || in_array('mahasiswa', $roles, true)
            || in_array('tu prodi', $roles, true);
    }

    private function resolveProdi(Request $request, ?TUser $existing = null): array
    {
        $authUser = session('auth_user');

        $idProdi = $request->id_prodi;
        if (is_array($idProdi)) {
            $idProdi = reset($idProdi);
        }

        if ($idProdi) {
            $prodi = TProdi::find($idProdi);
            return [$prodi?->kode_prodi, $prodi?->nama_prodi];
        }

        if (!$this->isProdiRequired($request)) {
            return [null, null];
        }

        if ($existing && $existing->kode_prodi) {
            return [$existing->kode_prodi, $existing->nama_prodi];
        }

        if (!empty($authUser['kode_prodi'])) {
            return [$authUser['kode_prodi'], $authUser['nama_prodi'] ?? null];
        }

        return [null, null];
    }

    private function resolveFs(Request $request, ?TUser $existing = null): array
    {
        if ($request->filled('kode_fs')) {
            $fs = TFs::where('KODE_FS', $request->kode_fs)->first();
            $namaFs = $fs ? $fs->NAMA_FS : ($request->nama_fs ?? 'FTTM');
            return [$request->kode_fs, $namaFs];
        }

        if ($existing && $existing->kode_fs) {
            return [$existing->kode_fs, $existing->nama_fs ?: 'FTTM'];
        }

        return ['164', 'FTTM'];
    }

    /**
     * Strata wajib untuk Role Mahasiswa atau Status User Mahasiswa.
     * Aturan closure di dalam validator tidak berjalan karena field "strata"
     * berstatus nullable (Laravel melewati sisa rule saat nilainya kosong),
     * jadi pemeriksaan dilakukan eksplisit setelah validasi.
     */
    private function strataMahasiswaError(\Illuminate\Http\Request $request): ?string
    {
        $status = mb_strtolower((string) $request->input('status_pegawai', ''));
        $roles = array_map(fn ($r) => mb_strtolower((string) $r), (array) $request->input('jenis_user', []));
        $strata = trim((string) $request->input('strata', ''));

        if (($status === 'mahasiswa' || in_array('mahasiswa', $roles, true)) && $strata === '') {
            return 'Strata wajib dipilih untuk Role Mahasiswa atau Status User Mahasiswa.';
        }

        return null;
    }

    private function syncRoles(int $userId, array $roles): void
    {
        TUserRole::where('ID_USER', $userId)->delete();
        $now = now();
        foreach (array_values($roles) as $i => $role) {
            TUserRole::create([
                'ID_USER' => $userId,
                'ROLE' => $role,
                'STATUS_DEFAULT' =>             $i === 0 ? 't' : 'f',
                'TGL_CREATE' => $now,
                'TGL_UPDATE' => $now,
            ]);
        }
    }

    private function syncUserProdi(int $userId, $idProdi): void
    {
        TUserProdi::where('ID_USER', $userId)->delete();

        $prodiIds = is_array($idProdi) ? $idProdi : (isset($idProdi) && $idProdi !== '' ? [$idProdi] : []);
        $prodiIds = array_filter($prodiIds);

        if (empty($prodiIds)) {
            return;
        }

        $now = now();
        foreach ($prodiIds as $pid) {
            TUserProdi::create([
                'ID_USER'   => $userId,
                'ID_PRODI'  => $pid,
                'TGL_BUAT'  => $now,
                'TGL_UPDATE' => $now,
            ]);
        }
    }

    private function handleSignatureUpload(Request $request): ?string
    {
        if ($request->filled('signature_data')) {
            $base64 = $request->input('signature_data');

            // Jika data dimulai dengan "data:image" atau sudah base64
            if (str_starts_with($base64, 'data:image')) {
                $base64 = substr($base64, strpos($base64, ',') + 1);
            }

            return $base64;
        }

        return null;
    }

    public function destroy($id)
    {
        $id = EncryptedUuid::decode($id);
        $user = $id === null ? null : TUser::find($id);
        if ($user) {
            $user->delete();
            \Illuminate\Support\Facades\Cache::forget('master.pembimbing_penguji_users');
        }
        return response()->json(['success' => true]);
    }

    public function getProdiByFs(Request $request)
    {
        $kodeFs = $request->query('kode_fs', '');
        $user = session('auth_user');

        $query = TProdi::where('STATUS_AKTIF', 'AKTIF');

        if ($kodeFs !== '') {
            $query->where('KODE_FS', $kodeFs);
        }

        // TU Prodi: hanya prodi yang di-assign (bisa lebih dari satu)
        if ($user['role'] === 'TU Prodi') {
            $query->whereIn('id', $user['id_prodi'] ?? []);
        }

        $prodis = $query->orderBy('KODE_PRODI')
            ->get(['id', 'KODE_PRODI', 'NAMA_PRODI']);

        return response()->json($prodis);
    }

    public function itbLookup(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([
                'success' => true,
                'data' => null,
            ]);
        }

        try {
            $account = SpsiService::lookupItbAccount($q);
        } catch (\Throwable $e) {
            Log::warning('ITB account lookup failed', ['q' => $q, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghubungi layanan akun ITB.',
            ], 502);
        }

        if (!$account) {
            return response()->json([
                'success' => true,
                'data' => null,
            ]);
        }

        $nip = $account['nip'] ?? '';
        $nim = $account['nim'] ?? '';
        $status = $account['status'] ?? '';
        $statusPegawai = '';
        if (in_array($status, ['Tendik', 'Dosen', 'Mahasiswa'], true)) {
            $statusPegawai = $status;
        } elseif ($status !== '') {
            $statusPegawai = $status;
        }

        $preferredId = $nip !== '' ? $nip : $nim;
        if ($preferredId === '' && preg_match('/^[0-9]+$/', $q)) {
            $preferredId = $q;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'nip_nim'        => $preferredId,
                'nip'            => $nip,
                'nim'            => $nim,
                'nama_lengkap'   => $account['cn'] ?? '',
                'email'          => $account['mail'] ?? ($account['mailnonitb'] ?? ''),
                'akun_ina'       => $account['mail'] ?? ($account['mailnonitb'] ?? ($account['uid'] ?? '')),
                'username'       => $account['mail'] ?? ($account['mailnonitb'] ?? ($account['uid'] ?? '')),
                'status_pegawai' => $statusPegawai,
                'unit_kerja'     => $account['unit_kerja'] ?? '',
                'status'         => $status,
            ],
        ]);
    }

    public function mhsDetail(Request $request)
    {
        $nim = trim((string) $request->query('nim', ''));
        if ($nim === '' || !preg_match('/^[0-9]+$/', $nim)) {
            return response()->json(['success' => true, 'data' => null]);
        }

        try {
            $mhs = SpsiService::lookupMhsDetail($nim);
        } catch (\Throwable $e) {
            Log::warning('ITB mhs_detail lookup failed', ['nim' => $nim, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Gagal mengambil detail mahasiswa.'], 502);
        }

        return response()->json(['success' => true, 'data' => $mhs]);
    }

    /**
     * Sinkron nama dosen/tendik dari data pusat ITB (oneapp).
     * Memperbarui NAMA_LENGKAP di t_user dan NAMA di t_kpps berdasarkan NIP.
     * Format nama: gelar_depan + nama + gelar_belakang.
     */
    public function syncItb()
    {
        if ((session('auth_user')['role'] ?? null) !== 'Admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya role Admin yang dapat menyinkronkan data ITB.',
            ], 403);
        }

        try {
            $records = OneAppService::fetchDosenTendikFttm();
        } catch (\Throwable $e) {
            Log::error('Sync ITB dosen/tendik failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dari oneapp ITB: ' . $e->getMessage(),
            ], 502);
        }

        $userUpdated = 0;
        $kppsUpdated = 0;
        $userNotFound = 0;

        foreach ($records as $record) {
            $nip = trim((string) ($record['nip'] ?? ''));
            $nama = OneAppService::formatNama($record);
            if ($nip === '' || $nama === '') {
                continue;
            }

            $user = TUser::whereRaw('LOWER(NIP_NIM) = ?', [strtolower($nip)])->first();
            if ($user) {
                if ((string) $user->nama_lengkap !== $nama) {
                    $user->update([
                        'NAMA_LENGKAP' => $nama,
                        'TGL_UPDATE'   => now(),
                    ]);
                    $userUpdated++;
                }
            } else {
                $userNotFound++;
            }

            $kppsRows = TKpps::whereRaw('LOWER(NIP) = ?', [strtolower($nip)])->get();
            foreach ($kppsRows as $kpps) {
                if ((string) $kpps->nama !== $nama) {
                    $kpps->update([
                        'NAMA'       => $nama,
                        'TGL_UPDATE' => now(),
                    ]);
                    $kppsUpdated++;
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Sinkronisasi selesai. '
                . $userUpdated . ' data user dan ' . $kppsUpdated . ' data KPPS diperbarui'
                . ($userNotFound > 0 ? ' (' . $userNotFound . ' NIP tidak ditemukan di t_user)' : '.') . '.',
            'user_updated'   => $userUpdated,
            'kpps_updated'   => $kppsUpdated,
            'user_not_found' => $userNotFound,
            'total_api'      => count($records),
        ]);
    }
}
