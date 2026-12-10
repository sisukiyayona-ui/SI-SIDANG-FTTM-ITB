<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PrepareTemplate extends Command
{
    protected $signature = 'template:prepare {template? : Hanya proses template yang path-nya mengandung teks ini}';
    protected $description = 'Create placeholder template for cetak form';

    public function handle()
    {
        $filter = $this->argument('template');
        $templates = [
            [
                'src' => base_path('template/original/S3/Proposal/Penilaian/Form. 302.3 Penilaian Proposal Penelitian Disertasi rev Aditya.docx'),
                'dst' => base_path('template/web/S3/Proposal/Penilaian/Form. 302.3 Penilaian Proposal Penelitian Disertasi rev Aditya TEMPLATE.docx'),
                'replacements' => [
                    'Pengaruh Alterasi Hidrotermal terhadap Sifat Magnetik dari Sedimen Permukaan Danau: Studi Kasus Danau Batur Bali.' => '${judul}',
                    'Ulvienin Harlianti' => '${nama_mhs}',
                    '32322004' => '${nim}',
                    'Prof. Dr. Satria Bijaksana.' => '${pembimbing_utama}',
                    'Dr. Irwan Iskandar' => '${pembimbing_1}',
                    '----' => '${pembimbing_2}',
                    '_______________ (jumlah total dibagi 5)' => '${rata_nilai} (jumlah total dibagi 5)',
                    'Diagram alur yang digunakan masih tidak sesuai dengan deskripsi dan ada kesalahan. Selain itu juga ada diagram alur yang membingungkan. Masih banyak ketidak konsitenan dalam penulisan. Komentar untuk perbaikan lebih detail dituliskan di formulir di bawah.' => '${catatan}',

                    // Placeholder tanda tangan dari database (t_user.SIGNATURE)
                    // diganti saat cetak menjadi gambar ttd penilai/pejabat terkait
                    'Tanda Tangan' => '${signature}',
                ]
            ],
            [
                'src' => base_path('template/original/S3/Proposal/BA/BA proposal.docx'),
                'dst' => base_path('template/web/S3/Proposal/BA/BA proposal TEMPLATE.docx'),
                'replacements' => [
                    '$(judul)' => '${judul}',
                    '$(nama mhs)' => '${nama_mhs}',
                    '$(nim)' => '${nim}',
                    '$(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '$(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '$(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '$(nilai rata2 dari form penilaian)' => '${nilai_rata2_dari_form_penilaian}',
                    '$(nilai akhir rata rata)' => '${nilai_akhir_rata_rata}',
                    '$(nilai akhir indeks)' => '${nilai_akhir_indeks}',
                    '$(tgl create penilaian)' => '${tgl_create_penilaian}',
                    '$(Nama ketua sidang)' => '${nama_ketua_sidang}',
                    '$(nip ketua sidang)' => '${nip_ketua_sidang}',

                    // Placeholder tanda tangan â€” ganti "Tanda Tangan" dengan ${signature}
                    'Tanda Tangan' => '${signature}',
                ]
            ],
            [
                'src' => base_path('template/original/S3/Proposal/Penilaian/cetak form penilaian proposal tipe nilai.docx'),
                'dst' => base_path('template/web/S3/Proposal/Penilaian/cetak form penilaian proposal tipe nilai TEMPLATE.docx'),
                'replacements' => [
                    '$(nama judul)' => '${nama_judul}',
                    '$(nama mhs)' => '${nama_mhs}',
                    '$(nim)' => '${nim}',
                    '$(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '$(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '$(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '$(Nama penilaian)' => '${nama_penilaian}',
                    '$(Keterangan)' => '${keterangan}',
                    '$(Catatan)' => '${catatan}',
                    '$(Nilai)' => '${nilai}',
                    '$(Nama penilaian$(Keterangan)' => '${nama_penilaian_keterangan}',
                    '$(Catatan($(nilai)' => '${catatan_nilai}',
                    '$((Keterangan)' => '${keterangan}',
                    '$(Nama Penilai)' => '${nama_penilai}',
                    '$(nip)' => '${nip}',
                    '_______________ (jumlah total dibagi 5)' => '${rata_nilai} (jumlah total dibagi 5)',

                    // Placeholder tanda tangan dari database (t_user.SIGNATURE)
                    // diganti saat cetak menjadi gambar ttd penilai/pejabat terkait
                    'Tanda Tangan' => '${signature}',
                ]
            ],
            [
                'src' => base_path('template/original/Umum/Penilaian/cetak form penilain tipe text.docx'),
                'dst' => base_path('template/web/Umum/Penilaian/cetak form penilain tipe text TEMPLATE.docx'),
                'replacements' => [
                    '(No form)' => '${no_form}',
                    '(judul)' => '${judul}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '_______________ (jumlah total dibagi 5)' => '${rata_nilai} (jumlah total dibagi 5)',
                    '(Nama penilaian)' => '${nama_penilaian}',
                    '(catatan)' => '${catatan}',
                    '(tgl create penilaian)' => '${tgl_create_penilaian}',
                    '(Nama penilai)' => '${nama_penilai}',
                    '(nip penilai)' => '${nip_penilai}',

                    // Placeholder tanda tangan dari database (t_user.SIGNATURE)
                    // diganti saat cetak menjadi gambar ttd penilai/pejabat terkait
                    'Tanda Tangan' => '${signature}',
                ]
            ],
            [
                'src' => base_path('template/original/S3/Sidang-Akhir/BA/BA sidang akhir.docx'),
                'dst' => base_path('template/web/S3/Sidang-Akhir/BA/BA sidang akhir TEMPLATE.docx'),
                'replacements' => [
                    '$(nama mhs)' => '${nama_mhs}',
                    '$(nim)' => '${nim}',
                    '$(judul)' => '${judul}',
                    '$(tgl sidang)' => '${tgl_sidang}',
                    '$(waktu)' => '${waktu}',
                    '$(waktu selesai)' => '${waktu_selesai}',
                    '$(nama kaprodi)' => '${nama_kaprodi}',
                    '$(nama ketua sidang)' => '${nama_ketua_sidang}',
                    'Nilai rata2' => '${nilai_rata2}',
                    'usulan Nilai Akhir:' => 'usulan Nilai Akhir: ${nilai_akhir}',

                    // Nama tim penguji/penilai di tabel "Tim Penguji" â€” pola peran spesifik
                    // (baris 1-3 = pembimbing, baris 4-6 = penguji) seperti pada BA SK.
                    '$(Nama Ketua Pembimbing)'  => '${nama_ketua_pembimbing}',
                    '$(Nama Ko-Pembimbing 1)'   => '${nama_pembimbing_i}',
                    '$(Nama Ko-Pembimbing 2)'   => '${nama_pembimbing_ii}',
                    // Penguji baris 4-6 menggunakan placeholder ${nama_penguji_i} berulang;
                    // diisi per-kemunculan saat cetak (fillSidangAkhirXml).
                    '$(Nama Penguji)'           => '${nama_penguji_i}',

                    // Placeholder tanda tangan di baris pertama ("$ Tanda Tangan") â€” ambil ttd dari DB.
                    // Baris "Tanda Tangan dan Nama Jelas" TETAP sebagai teks (tidak diganti).
                    '$ Tanda Tangan' => '${signature}',
                ],
                'distinctBaSidangSignatures' => true,
                'baSidangRowSignatures'      => true,
                'baSidangCapaian'            => true,
                'baSidangLulusBox'           => true,
            ],
            [
                'src' => base_path('template/original/S3/Sidang-Akhir/Penilaian/form penilaian sidang akhir.docx'),
                'dst' => base_path('template/web/S3/Sidang-Akhir/Penilaian/form penilaian sidang akhir TEMPLATE.docx'),
                'replacements' => [
                    '(no form)' => '${no_form}',
                    '(judul)' => '${judul}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(ruang)' => '${ruang_sidang}',
                    '(nama penilaian)' => '${nama_penilaian}',
                    '(keterangan)' => '${keterangan}',
                    '(nilai)' => '${nilai}',
                    '(nama penguji/pembimbing)' => '${nama_penilai}',
                    '(nama penguji 1)' => '${nama_penilai}',
                    '(catatan)' => '${catatan}',
                    '(rata nilai)' => '${rata_nilai}',

                    // Placeholder tanda tangan di baris "Penguji" ("$ Tanda Tangan") â€” ambil ttd dari DB.
                    // Baris "Tanda Tangan dan Nama Jelas" TETAP sebagai teks (tidak diganti).
                    '$ Tanda Tangan' => '${signature}',
                ]
            ],
            [
                // PEDOMAN MEMIMPIN SIDANG (PED Ketua Sidang) â€” Sidang Terbuka/Tertutup.
                // Source .docx adalah konversi 1:1 dari "PED KETUA SIDANG.doc" memakai
                // Save As Word (bukan rebuild), jadi layout/font/tabel asli tidak berubah.
                // Yang diganti hanya token data "(...)" milik template aslinya.
                'src' => base_path('template/original/S3/Sidang-Akhir/Pedoman/PED KETUA SIDANG.docx'),
                'dst' => base_path('template/web/S3/Sidang-Akhir/Pedoman/PED KETUA SIDANG TEMPLATE.docx'),
                'replacements' => [
                    '(nama mhs)' => '${nama_mhs}',
                    '(judul)' => '${judul}',
                    '(nim)' => '${nim}',
                    '(tanggal sidang)' => '${tanggal_sidang}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama penguji I)' => '${nama_penguji_i}',
                    '(nama penguji II)' => '${nama_penguji_ii}',
                    '(nama penguji III)' => '${nama_penguji_iii}',
                    // Di dokumen asli tidak ada token "(nilai akhir)"/"(predikat)",
                    // melainkan titik-titik & garis bawah pada kalimat keputusan sidang.
                    // Ganti hanya karakter titik/garis bawahnya agar tab & spasi asli tetap.
                    'Nilai Akhir â€¦â€¦â€¦â€¦â€¦' => 'Nilai Akhir ${nilai_akhir}',
                    '________' => '${predikat}',
                ],
                'asalInstansiSlots' => true,
            ],
            [
                'src' => base_path('template/original/S3/SK-1/BA/BA Penilaian SK I sd SK III.docx'),
                'dst' => base_path('template/web/S3/SK-1/BA/BA Penilaian SK I sd SK III TEMPLATE.docx'),
                'replacements' => [
                    '$(tgl sidang)' => '${tgl_sidang}',
                    '$(waktu)' => '${waktu}',
                    '$(Nilai rata2)' => '${nilai_rata2}',
                    // Updated roleâ€‘specific placeholders
                    '$(Nama Ketua Pembimbing)'   => '${nama_ketua_pembimbing}',
                    '$(Nama Ko-Pembimbing 1)'    => '${nama_pembimbing_i}',
                    '$(Nama Ko-Pembimbing 2)'    => '${nama_pembimbing_ii}',
                    // Examiner placeholders (two examiners)
                    '$(Nama Penguji)'           => '${nama_penguji_i}',
                    '$(Nama Penguji 2)'         => '${nama_penguji_ii}',
                    '$(Nama kaprodi)' => '${nama_kaprodi}',
                    '$(nip kaprodi)' => '${nip_kaprodi}',
                    '$(nip kaprodi)' => '${nip_kaprodi}',
                ],
                'replaceSignatureDots' => true,
            ],
            [
                'src' => base_path('template/original/S3/SK-1/Penilaian/form penilaian sk I sd sk III.docx'),
                'dst' => base_path('template/web/S3/SK-1/Penilaian/form penilaian sk I sd sk III TEMPLATE.docx'),
                'replacements' => [
                    '$(judul)' => '${judul}',
                    '$(nama mhs)' => '${nama_mhs}',
                    '$(nim)' => '${nim}',
                    '$(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '$(Bidang keahlian ketua pembimbing)' => '${bidang_keahlian_ketua_pembimbing}',
                    '$(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '$(bidang keahlian pembimbing I)' => '${bidang_keahlian_pembimbing_i}',
                    '$(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '$(bidang keahlian pembimbing II)' => '${bidang_keahlian_pembimbing_ii}',
                    '$(Tgl sidang)' => '${tgl_sidang}',
                    '$(ruang sidang)' => '${ruang_sidang}',
                    '$(Nama penilaian)' => '${nama_penilaian}',
                    '$(keterangan)' => '${keterangan}',
                    '$(nilai)' => '${nilai}',
                    '$(tgl create penilaian)' => '${tgl_create_penilaian}',
                    '$(Nama_penilai)' => '${nama_penilai}',
                    '$(nip penilai)' => '${nip_penilai}',
                    'Nilai Rata-Rata : /skala 5 (jumlah skor detail dibagi 5)' => 'Nilai Rata-Rata : ${rata_nilai} /skala 5 (jumlah skor detail dibagi 5)',

                    // Placeholder tanda tangan
                    '$Tanda Tangan' => '${signature}',
                    'Tanda Tangan' => '${signature}',
                ]
            ],
            [
                'src' => base_path('template/original/S3/SK-4/BA/ba SK IV.docx'),
                'dst' => base_path('template/web/S3/SK-4/BA/ba SK IV TEMPLATE.docx'),
                'replacements' => [
                    '$(judul)' => '${judul}',
                    '$(nama mhs)' => '${nama_mhs}',
                    '$(nim)' => '${nim}',
                    // Roleâ€‘specific placeholders for Ketua Pembimbing and Koâ€‘Pembimbing (including leading spaces as in the source docx)
                    // Roleâ€‘specific placeholders for Ketua Pembimbing and Koâ€‘Pembimbing (including leading spaces as in the source docx)
                    '$(nama ketua pembimbing)'   => '${nama_ketua_pembimbing}',
                    '$( Ketua Pembimbing)'       => '${nama_ketua_pembimbing}',
                    '$(nama pembimbing I)'       => '${nama_pembimbing_i}',
                    '$( Nama Ko-Pembimbing 1)'   => '${nama_pembimbing_i}',
                    '$(nama pembimbing II)'      => '${nama_pembimbing_ii}',
                    '$( Nama Ko-Pembimbing 2)'   => '${nama_pembimbing_ii}',
                    // Examiner placeholders
                    '$(Nama Penguji)'            => '${nama_penguji_i}',
                    '$(Nama Penguji 2)'          => '${nama_penguji_ii}',
                    '$(Nama kaprodi)'            => '${nama_kaprodi}',
                    '$(nip kaprodi)'             => '${nip_kaprodi}',
                    '$(tgl sidang)'              => '${tgl_sidang}',
                    '$(nama ketua sidang)'       => '${nama_ketua_sidang}',
                    '$(nip ketua sidang)'        => '${nip_ketua_sidang}',
                ],
                'replaceSignatureDots' => true,
                'fixSk4PengujiRows'     => true,
                'expandNilaiRata2Slots'  => true,
            ],
            // === S3 PER 43 2026: Ujian Konfirmasi ===
            [
                'src' => base_path('template/original/S3/PER-43/Ujian-Konfirmasi/BA/BA konfirmasi.docx'),
                'dst' => base_path('template/web/S3/PER-43/Ujian-Konfirmasi/BA/BA konfirmasi TEMPLATE.docx'),
                'replacements' => [
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(NIM)'                   => '${nim}',
                    '(nama fakultas)'         => '${nama_fakultas}',
                    '(nama prodi)'            => '${nama_prodi}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(LULUS/TIDAK LULUS)'     => '${status_lulus_row}',
                    '(tgl sidang)'            => '${tgl_sidang}',
                    '(ttd)'                   => '${signature}',
                    '(NIP)'                   => '${nip_ketua_pembimbing}',
                ],
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Ujian-Konfirmasi/Penilaian/FORM penelaahan ujian konfirmasi.docx'),
                'dst' => base_path('template/web/S3/PER-43/Ujian-Konfirmasi/Penilaian/FORM penelaahan ujian konfirmasi TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'                        => '${no_form}',
                    '(judul)'                          => '${judul}',
                    '(nama mhs)'                       => '${nama_mhs}',
                    '(nim)'                            => '${nim}',
                    '(nama fakultas)'                  => '${nama_fakultas}',
                    '(nama prodi)'                     => '${nama_prodi}',
                    '(nama ketua pembimbing)'          => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'              => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'             => '${nama_pembimbing_ii}',
                    '(parameter penilaian)'            => '${nama_penilaian}',
                    '(catatan)'                        => '${catatan}',
                    '(status lulus dari t penilaian)'  => '${status_lulus}',
                    '(tgl sidang)'                     => '${tgl_sidang}',
                    '(ttd)'                            => '${signature}',
                    '(nama penilai)'                   => '${nama_penilai}',
                    '(nip)'                            => '${nip_penilai}',
                ],
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Ujian-Konfirmasi/Penilaian/FORM penilaian ujian konfirmasi.docx'),
                'dst' => base_path('template/web/S3/PER-43/Ujian-Konfirmasi/Penilaian/FORM penilaian ujian konfirmasi TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'                                                        => '${no_form}',
                    '(nama judul)'                                                     => '${judul}',
                    '(nama mhs)'                                                       => '${nama_mhs}',
                    '(nim)'                                                            => '${nim}',
                    '(nama fakultas)'                                                  => '${nama_fakultas}',
                    '(nama prodi)'                                                     => '${nama_prodi}',
                    '(nama ketua pembimbing)'                                          => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'                                              => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'                                             => '${nama_pembimbing_ii}',
                    '(disi LULUS jika nilai per parameter min3,selain itu TIDAK LULUS)' => '${status_lulus_konfirmasi}',
                    '(Nama penilaian)'                                                 => '${nama_penilaian}',
                    '(Keterangan)'                                                     => '${keterangan}',
                    '(catatan)'                                                        => '${catatan}',
                    '(nilai)'                                                          => '${nilai}',
                    'Tanggal penilaian:'                                               => 'Tanggal penilaian: ${tgl_sidang}',
                    'Nama Penilai'                                                     => '${nama_penilai}',
                    'Tanda Tangan'                                                     => '${signature}',
                    'NIP nip'                                                          => 'NIP ${nip_penilai}',
                ],
            ],
            // === S3 PER 43 2026: Penelitian I - IV ===
            [
                'src' => base_path('template/original/S3/PER-43/Penelitian/Penilaian/Form penelitian 1.docx'),
                'dst' => base_path('template/web/S3/PER-43/Penelitian/Penilaian/Form penelitian 1 TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'               => '${no_form}',
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(nim)'                   => '${nim}',
                    '(nama fakultas)'         => '${nama_fakultas}',
                    '(nama prodi)'            => '${nama_prodi}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(parameter penilaian)'   => '${nama_penilaian}',
                    '(catatan)'               => '${catatan}',
                    '(status lulus)'          => '${status_lulus}',
                    '(tgl sidang)'            => '${tgl_sidang}',
                    '(nama kaprodi)'          => '${nama_kaprodi}',
                ],
                'preparePenelitianSignatures' => true,
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Penelitian/Penilaian/Form penelitian 2.docx'),
                'dst' => base_path('template/web/S3/PER-43/Penelitian/Penilaian/Form penelitian 2 TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'               => '${no_form}',
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(nim)'                   => '${nim}',
                    '(nama fakultas)'         => '${nama_fakultas}',
                    '(nama prodi)'            => '${nama_prodi}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(catatan dari tahap penelitian I nama parameter like ‘%capaian penelitian I%’)' => '${capaian_sebelumnya}',
                    "(catatan dari tahap penelitian I nama parameter like '%capaian penelitian I%')" => '${capaian_sebelumnya}',
                    '(parameter penilaian)'   => '${nama_penilaian}',
                    '(catatan)'               => '${catatan}',
                    '(status lulus)'          => '${status_lulus}',
                    '(tgl sidang)'            => '${tgl_sidang}',
                    '(nama kaprodi)'          => '${nama_kaprodi}',
                ],
                'preparePenelitianSignatures' => true,
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Penelitian/Penilaian/Form penelitian 3.docx'),
                'dst' => base_path('template/web/S3/PER-43/Penelitian/Penilaian/Form penelitian 3 TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'               => '${no_form}',
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(nim)'                   => '${nim}',
                    '(nama fakultas)'         => '${nama_fakultas}',
                    '(nama prodi)'            => '${nama_prodi}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(catatan dari tahap penelitian II nama parameter like ‘%capaian penelitian II%’)' => '${capaian_sebelumnya}',
                    "(catatan dari tahap penelitian II nama parameter like '%capaian penelitian II%')" => '${capaian_sebelumnya}',
                    '(parameter penilaian)'   => '${nama_penilaian}',
                    '(catatan)'               => '${catatan}',
                    '(status lulus)'          => '${status_lulus}',
                    '(tgl sidang)'            => '${tgl_sidang}',
                    '(nama kaprodi)'          => '${nama_kaprodi}',
                ],
                'preparePenelitianSignatures' => true,
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Penelitian/Penilaian/Form penelitian 4.docx'),
                'dst' => base_path('template/web/S3/PER-43/Penelitian/Penilaian/Form penelitian 4 TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'               => '${no_form}',
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(nim)'                   => '${nim}',
                    '(nama fakultas)'         => '${nama_fakultas}',
                    '(nama prodi)'            => '${nama_prodi}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(catatan dari tahap penelitian III nama parameter like ‘%capaian penelitian III%’)' => '${capaian_sebelumnya}',
                    "(catatan dari tahap penelitian III nama parameter like '%capaian penelitian III%')" => '${capaian_sebelumnya}',
                    '(parameter penilaian)'   => '${nama_penilaian}',
                    '(catatan)'               => '${catatan}',
                    '(status lulus)'          => '${status_lulus}',
                    '(tgl sidang)'            => '${tgl_sidang}',
                    '(nama kaprodi)'          => '${nama_kaprodi}',
                ],
                'preparePenelitianSignatures' => true,
            ],
            // === S3 PER 43 2026: Sidang Doktor (Penilaian & Berita Acara) ===
            [
                'src' => base_path('template/original/S3/PER-43/Sidang-Doktor/Penilaian/FORM penilaian sidang doktor.docx'),
                'dst' => base_path('template/web/S3/PER-43/Sidang-Doktor/Penilaian/FORM penilaian sidang doktor TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'               => '${no_form}',
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(nim)'                   => '${nim}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(parameter penilaian)'   => '${nama_penilaian}',
                    '(keterangan)'            => '${keterangan}',
                    '(nilai)'                 => '${nilai}',
                    '(nilai rata2)'           => '${nilai_rata2}',
                    '(catatan)'               => '${catatan}',
                    '(tgl sidang)'            => '${tgl_sidang}',
                    '(nama penilai)'          => '${nama_penilai}',
                ],
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Sidang-Doktor/Penilaian/FORM penilaian penelaahan sidang doktor.docx'),
                'dst' => base_path('template/web/S3/PER-43/Sidang-Doktor/Penilaian/FORM penilaian penelaahan sidang doktor TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'               => '${no_form}',
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(nim)'                   => '${nim}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(keterangan)'            => '${keterangan}',
                    '(nilai)'                 => '${nilai}',
                    '(nilai rata2)'           => '${nilai_rata2}',
                    '(catatan)'               => '${catatan}',
                    '(status penelaahan, status lulus dati table t penilaian)' => '${status_penelaahan}',
                    '(tgl sidang)'            => '${tgl_sidang}',
                    '(ttd)'                   => '${signature}',
                    '(nama penilai)'          => '${nama_penilai}',
                ],
                'prepareSidangDoktorMode' => 'penelaahan_form',
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Sidang-Doktor/BA/FORM BA sidang doktor.docx'),
                'dst' => base_path('template/web/S3/PER-43/Sidang-Doktor/BA/FORM BA sidang doktor TEMPLATE.docx'),
                'replacements' => [
                    '(NO FORM)'          => '${no_form}',
                    '(nama mhs)'         => '${nama_mhs}',
                    '(nim)'              => '${nim}',
                    '(judul)'            => '${judul}',
                    '(tgl sidang)'       => '${tgl_sidang}',
                    '(waktu)'            => '${waktu}',
                    '(nilai rata2)'      => '${nilai_rata2}',
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',
                    '(nip)'              => '${nip_ketua_sidang}',
                ],
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Sidang-Doktor/BA/BA penelaahan sidang doktor.docx'),
                'dst' => base_path('template/web/S3/PER-43/Sidang-Doktor/BA/BA penelaahan sidang doktor TEMPLATE.docx'),
                'replacements' => [
                    '(judul)'                 => '${judul}',
                    '(nama mhs)'              => '${nama_mhs}',
                    '(nim)'                   => '${nim}',
                    '(nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(nilai rata2 dari semua penilai)' => '${nilai_rata2_semua}',
                    '(nilai rata2)'           => '${nilai_rata2}',
                    '(status penelaahan dari t ajuan sidang)' => '${status_penelaahan}',
                    '(ttd)'                   => '${ttd_ketua_pembimbing}',
                    '(nip)'                   => '${nip_ketua_pembimbing}',
                ],
            ],
            [
                'src' => base_path('template/original/S3/PER-43/Sidang-Doktor/BA/BA rekapitulasi sidang.docx'),
                'dst' => base_path('template/web/S3/PER-43/Sidang-Doktor/BA/BA rekapitulasi sidang TEMPLATE.docx'),
                'replacements' => [
                    '(nilai rata2 306.1)'          => '${nilai_rata2_306_1}',
                    '(nilai rata2 306.2)'          => '${nilai_rata2_307_1}',
                    '(nilai rata2 total)'          => '${nilai_rata2_total}',
                    '(jml nilai publikasi)'        => '${jml_nilai_publikasi}',
                    '(nilai akhir)'                => '${nilai_akhir}',
                    '(nilai huruf dari nilai akhir)' => '${nilai_huruf}',
                    '(IP)'                         => '${ip}',
                    '(jurnal bereputasi)'          => '${jurnal_bereputasi}',
                    '(selain jurnal) bereputasi)'  => '${selain_jurnal}',
                    '(selain jurnal)'              => '${selain_jurnal}',
                    '(nama ketua pembimbing)'      => '${nama_ketua_pembimbing}',
                    '(nama pembimbing I)'          => '${nama_pembimbing_i}',
                    '(nama pembimbing II)'         => '${nama_pembimbing_ii}',
                    '(nama penguji III)'           => '${nama_penguji_iii}',
                    '(nama kaprodi)'               => '${nama_kaprodi}',
                    '(tgl sidang)'                 => '${tgl_sidang}',
                    '(nama ketua sidang)'          => '${nama_ketua_sidang}',
                ],
                'prepareSidangDoktorMode' => 'rekapitulasi_ba',
            ],
            [
                'src' => base_path('template/original/Umum/Surat/surat Kesediaan Tim Penelaah Proposal.docx'),
                'dst' => base_path('template/web/Umum/Surat/surat Kesediaan Tim Penelaah Proposal TEMPLATE.docx'),
                'replacements' => [
                    // Nomor surat penelaah dari database (T_AJUAN_SIDANG.NO_SURAT_PENELAAH)
                    '2397/IT1.C05.1/DA.05/2023 ini ambil dari no surat penelaah' => '${no_surat_penelaah}',
                    '2397/IT1.C05.1/DA.05/2023' => '${no_surat_penelaah}',
                    '$(no surat penelaah)' => '${no_surat_penelaah}',
                    '$(tgl penelaah)' => '${tgl_penelaah}',
                    '$( nama penguji)' => '${nama_penguji}',
                    '$(institusi)' => '${institusi}',
                    '$(Nama Mahaiswa)' => '${nama_mahaiswa}',
                    '$(nim)' => '${nim}',
                    '$(Judul)' => '${judul}',
                    '$(pembimbing)' => '${pembimbing}',
                    '$(tgl hasil penelaahan)' => '${tgl_hasil_penelaahan}',
                    '$(dari tabel t user, status dekan \'y\')' => '${nama_wda}',
                    '$(nip)' => '${nip_wda}',
                    '$(email)' => '${email}',

                    // Placeholder tanda tangan dari database (t_user.SIGNATURE)
                    // diganti saat cetak menjadi gambar ttd penilai/pejabat terkait
                    'Tanda Tangan' => '${signature}',
                ]
            ],
            [
                'src' => base_path('template/original/Umum/Undangan/UNDANGAN SIDANG.docx'),
                'dst' => base_path('template/web/Umum/Undangan/UNDANGAN SIDANG TEMPLATE.docx'),
                'replacements' => [
                    '$(no undnagan)' => '${no_undnagan}',
                    '$(Tgl Undangan)' => '${tgl_undangan}',
                    '$(Nama)' => '${nama}',
                    '$(NIM)' => '${nim}',
                    '$(nama mahasiwa)' => '${nama_mahasiwa}',
                    '$(nim)' => '${nim}',
                    '$(judul)' => '${judul}',
                    '$(Tanggal Sidang)' => '${tanggal_sidang}',
                    '$(waktu â€“ waktu selesai)' => '${waktu_waktu_selesai}',
                    '$(ruangan)' => '${ruangan}',
                    '$(NAMA WDA)' => '${nama_wda}',
                    '$(NIP WDA)' => '${nip_wda}',

                    // Placeholder tanda tangan dari database (t_user.SIGNATURE)
                    // diganti saat cetak menjadi gambar ttd penilai/pejabat terkait
                    'Tanda Tangan' => '${signature}',
                ]
            ],
            [
                // Undangan Sidang Tesis S2 (undangan.docx)
                // Template surat undangan untuk Sidang Tesis I & Tesis II program Magister (S2).
                // Placeholder mengikuti marker yang ada di template asli: (no surat undangan), dsb.
                'src' => base_path('template/original/Umum/Undangan/undangan.docx'),
                'dst' => base_path('template/web/Umum/Undangan/undangan TEMPLATE.docx'),
                'replacements' => [
                    // Nomor & tanggal surat undangan
                    '(no surat undangan)'  => '${no_surat_undangan}',
                    '(tgl surat undangan)' => '${tgl_surat_undangan}',

                    // Identitas prodi (dari t_prodi / kaprodi)
                    '(nama prodi)'    => '${nama_prodi}',
                    '(NAMA PRODI)'    => '${nama_prodi}',
                    '(Alamat prodi)'  => '${alamat_prodi}',
                    '(email prodi)'   => '${email_prodi}',

                    // Kepada Yth. â€” tim sidang
                    '(Nama ketua pembimbing)' => '${nama_ketua_pembimbing}',
                    '(Nama pembimbing I)'     => '${nama_pembimbing_i}',
                    '(Nama pembimbing II)'    => '${nama_pembimbing_ii}',
                    '(Nama ketua sidang)'     => '${nama_ketua_sidang}',
                    '(penguji I)'             => '${nama_penguji_i}',
                    '(penguji II)'            => '${nama_penguji_ii}',

                    // Identitas mahasiswa
                    '(nama mhs)'  => '${nama_mhs}',
                    '(nama mhs) *)' => '${nama_mhs}',
                    '(nim)'       => '${nim}',

                    // Jadwal sidang
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)'      => '${waktu}',
                    '(R. Sidang)'  => '${ruang_sidang}',
                    '(judul)'      => '${judul}',

                    // Tim (sub-items di body surat)
                    '1. (Nama ketua pembimbing)' => '1. ${nama_ketua_pembimbing}',
                    '2. (nama pembimbing I)'     => '2. ${nama_pembimbing_i}',
                    '3. (nama pembimbing II)'    => '3. ${nama_pembimbing_ii}',
                    '(nama ketua sidang)'        => '${nama_ketua_sidang}',
                    '1. (Nama penguji I)'        => '1. ${nama_penguji_i}',
                    '2. (Nama penguji II)'       => '2. ${nama_penguji_ii}',
                    '(Nama penguji I)'           => '${nama_penguji_i}',
                    '(Nama penguji II)'          => '${nama_penguji_ii}',

                    // Kaprodi (tanda tangan & NIP)
                    '(Nama Kaprodi)' => '${nama_kaprodi}',
                    '(nip kaprodi)'  => '${nip_kaprodi}',

                    // Placeholder tanda tangan kaprodi
                    'Tanda Tangan' => '${signature}',
                ],
            ],
            [
                // BERITA ACARA PENILAIAN SIDANG MAGISTER (Form. 208.2) — S2 Tesis I prodi 223 (Teknik Geofisika)
                // Diselaraskan dengan BA Penilaian SK I sd SK III: baris tim penilai berisi nama per peran dan kolom tanda tangan.
                'src' => base_path('template/original/S2/BA/BA Tesis I 223 TG.docx'),
                'dst' => base_path('template/web/S2/BA/BA Tesis I 223 TG TEMPLATE.docx'),
                'replacements' => [
                    // Kop prodi / identitas
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(email)' => '${email_prodi}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(judul)' => '${judul}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(hari dari tgl sidang)' => '${hari_sidang}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(kode mk)' => '${kode_mk}',

                    // Nama tim per peran (jika template menggunakan placeholder spesifik)
                    '(Nama Ketua Pembimbing)' => '${nama_ketua_pembimbing}',
                    '(Nama Pembimbing)' => '${nama_pembimbing_i}',
                    '(Nama Ko-Pembimbing 1)' => '${nama_pembimbing_ii}',
                    '(Nama Ko-Pembimbing 2)' => '${nama_pembimbing_iii}',
                    '(Nama Ketua Sidang)' => '${nama_ketua_sidang}',
                    '(Nama Penguji)' => '${nama_penguji_i}',
                    '(Nama Penguji 1)' => '${nama_penguji_i}',
                    '(Nama Penguji 2)' => '${nama_penguji_ii}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama pembimbing III)' => '${nama_pembimbing_iii}',
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',
                    '(nip ketua sidang)' => '${nip_ketua_sidang}',
                    '(nama kaprodi)' => '${nama_kaprodi}',
                    '(nip kaprodi)' => '${nip_kaprodi}',

                    // Nilai / tanda tangan umum
                    '(ttd)' => '${signature}',
                    '(nilai akhir dari nilai rata2)' => '${nilai_akhir_rata2}',
                    '(nilai huruf A / AB / B / BC / C / D / E dari nilai akhir)' => '${nilai_huruf}',
                ],
                // Jika template memakai "( Nama tim sidang )" / "(nama tim sidang)" berulang per baris, isi berurutan sesuai peran.
                'sequenceReplacements' => [
                    ['search' => '( Nama tim sidang )', 'tokens' => ['${nama_pembimbing_i}', '${nama_pembimbing_ii}', '${nama_pembimbing_iii}', '${nama_ketua_sidang}', '${nama_penguji_i}', '${nama_penguji_ii}']],
                    ['search' => '(nama tim sidang)', 'tokens' => ['${nama_pembimbing_i}', '${nama_pembimbing_ii}', '${nama_pembimbing_iii}', '${nama_ketua_sidang}', '${nama_penguji_i}', '${nama_penguji_ii}']],
                ],
                // "(catatan)" pada baris Catatan pembimbing I/II/III dibedakan per baris.
                'catatanPembimbingSlots' => true,
                // "(nip)" berurutan: NIP/Nopeg pembimbing lalu NIP kaprodi.
                'nipSequence' => ['${nip_penilai}', '${nip_kaprodi}'],
                // Tabel penilaian: 6 sel "(Nilai)" -> ${nilai_1}..${nilai_6}.
                'nilaiSequence' => 6,
                // Ganti titik-titik di kolom Tanda Tangan menjadi placeholder signature per baris.
                'replaceSignatureDots' => true,
                // BA Tesis I 223: pastikan token nama di tabel Tim Penilai sesuai peran baris.
                'fixBa223TimPenilaiTokens' => true,
                // BA Tesis I 223: perbaiki field literal (nama mhs, nim, predikat, penilai) + sel kosong NA/Indeks.
                'fixBa223LiteralFields' => true,
            ],
            [
                // Form Penilaian Sidang Magister S2 â€” form penilaian tabel komponen
                'src' => base_path('template/original/S2/Penilaian/form penilaian Tesis I 223 TG.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian Tesis I 223 TG TEMPLATE.docx'),
                'replacements' => [
                    '(no form)' => '${no_form}',
                    '(judul)' => '${judul}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(ruang)' => '${ruang_sidang}',
                    '(nilai rata2)' => '${nilai_rata2}',
                    '(parameter penilaian)' => '${nama_penilaian}',
                    '(keterangan)' => '${keterangan}',
                    '(nilai)' => '${nilai}',
                    '(ttd)' => '${signature}',
                    '(nama penilai)' => '${nama_penilai}',
                ]
            ],
            [
                // BA Tesis I prodi 225 â€” Berita Acara S2 prodi 225
                'src' => base_path('template/original/S2/BA/BA Tesis I prodi 225.docx'),
                'dst' => base_path('template/web/S2/BA/BA Tesis I prodi 225 TEMPLATE.docx'),
                'replacements' => [
                    // Header dinamis: nomor form & judul MK diambil dari pilihan di modal BA Sidang.
                    // Harus diproses SEBELUM '(kode mk)' agar tidak terpotong.
                    'BERITA ACARA (KODE MK) PROPOSAL TESIS' => 'BERITA ACARA ${kode_mk}',
                    'FORM #205.2' => 'FORM #${no_form}',
                    'Dari Form #205.1' => 'Dari Form #${no_form}',
                    'Dari Form #206.1' => 'Dari Form #${no_form}',

                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(fax)' => '${fax_prodi}',
                    '(email)' => '${email_prodi}',
                    '(web)' => '${website_prodi}',
                    '(kode mk)' => '${kode_mk}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(judul)' => '${judul}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(nama kaprodi)' => '${nama_kaprodi}',
                    '(nip)' => '${nip_kaprodi}',
                    '(ttd)' => '${signature}',
                ],
                // Kolom nilai Pembimbing 1 & 2: 2 sel "(Nilai)" -> ${nilai_1}, ${nilai_2}.
                'nilaiSequence' => 2,
                'widenBa225DateCell' => true,
            ],
            [
                // Daftar Hadir Sidang Magister S2
                'src' => base_path('template/original/S2/Daftar-Hadir/daftar hadir.docx'),
                'dst' => base_path('template/web/S2/Daftar-Hadir/daftar hadir TEMPLATE.docx'),
                'replacements' => [
                    '(nama prodi)' => '${nama_prodi}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(email)' => '${email_prodi}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(waktu)' => '${waktu}',
                    '(judul)' => '${judul}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(nip)' => '${nip_pembimbing_i}',
                ]
            ],
            [
                // Form Penilaian Text S2 223 (Lembar Saran Perbaikan Tesis)
                'src' => base_path('template/original/S2/Penilaian/form penilaian  text 223.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian  text 223 TEMPLATE.docx'),
                'replacements' => [
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(judul)' => '${judul}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(catatan)' => '${catatan}',
                    '(nama penilai)' => '${nama_penilai}',
                ]
            ],
            [
                // Form Penilaian Tesis I prodi 225 â€” S2 (form penilaian per penilai)
                'src' => base_path('template/original/S2/Penilaian/form penilaian Tesis I prodi 225.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian Tesis I prodi 225 TEMPLATE.docx'),
                'replacements' => [
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(fax)' => '${fax_prodi}',
                    '(email)' => '${email_prodi}',
                    '(web)' => '${website_prodi}',
                    '(status tim sidang)' => '${status_tim_sidang}',
                    // Form Penilaian 225: judul MK saja (tanpa "PROPOSAL TESIS").
                    // Diproses lebih dulu agar '(kode mk)' tidak terpotong.
                    '(Kode mk) PROPOSAL TESIS' => '${kode_mk}',
                    '(kode mk)' => '${kode_mk}',
                    '(no form)' => '${no_form}',
                    '(judul)' => '${judul}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(ruang)' => '${ruang_sidang}',
                    '(nilai rata2)' => '${nilai_rata2}',
                    '(parameter penilaian)' => '${nama_penilaian}',
                    '(keterangan)' => '${keterangan}',
                    '(nilai)' => '${nilai}',
                    '(nama penilai)' => '${nama_penilai}',
                    '(nip)' => '${nip_penilai}',
                    '(ttd)' => '${signature}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(fax)' => '${fax_prodi}',
                    '(email)' => '${email_prodi}',
                    '(web)' => '${website_prodi}',
                ],
                'trimTrailingEmptyParagraphs' => true,
            ],
            [
                // Penilaian Sidang Tesis I & II prodi 222 (Teknik Perminyakan) â€” S2.
                // Lembar Penguji gabungan: 3 kriteria teks (saran perbaikan) + 7 kriteria nilai.
                // Baris teks (t_point_penilaian.STATUS_CATATAN='y') diisi ke ${nama_penilaian_text}
                // dan ${catatan}; baris nilai ke ${nama_penilaian} dan ${nilai}.
                'src' => base_path('template/original/S2/Penilaian/Penilaian Sidang Tesis I dan II prodi 222.docx'),
                'dst' => base_path('template/web/S2/Penilaian/Penilaian Sidang Tesis I dan II prodi 222 TEMPLATE.docx'),
                'replacements' => [
                    // Identitas mahasiswa & penilai
                    '(nama mhs)'    => '${nama_mhs}',
                    '(nim)'         => '${nim}',
                    '(nama penilai)' => '${nama_penilai}',

                    // PENTING: '(parameter penilaian tipe text)' harus diproses LEBIH DULU
                    // sebelum '(parameter penilaian)' agar tidak terpotong.
                    '(parameter penilaian tipe text)' => '${nama_penilaian_text}',
                    '(catatan)'     => '${catatan}',

                    // Tabel kriteria nilai. '(nilai rata2)' sebelum '(nilai)'.
                    '(parameter penilaian)' => '${nama_penilaian}',
                    '(nilai rata2)' => '${nilai_rata2}',
                    '(nilai)'       => '${nilai}',

                    // Baris ringkasan
                    '(index A, B dst)' => '${indeks_nilai}',
                    'Diisi total nilai angka' => '${total_nilai}',
                    'Bandung, tgl sidang' => 'Bandung, ${tgl_sidang}',
                    '(nip)'         => '${nip_penilai}',

                    // Tanda tangan penguji: teks "(ttd)" di dokumen sumber diganti
                    // placeholder gambar ${signature} (diisi dari t_user.SIGNATURE saat cetak).
                    '(ttd)'         => '${signature}',
                ],
                // Sel "Nilai Huruf" pada 7 baris kriteria kosong di dokumen sumber.
                // Sisipkan placeholder berulang ${indeks_penilaian} agar saat cetak
                // diisi indeks huruf yang dihitung dari nilai angka tiap kriteria.
                'fillS2Form222NilaiHuruf' => true,
            ],
            [
                // Berita Acara Sidang Magister prodi 222 (Teknik Perminyakan) â€” S2.
                // Memuat BA (tabel 4 penilai: Pembimbing 1/2, Ketua Penguji, Penguji â€”
                // tiap baris punya NIP & tanda tangan sendiri) + Form Pengeluaran Nilai.
                'src' => base_path('template/original/S2/BA/Berita Acara Sidang prodi 222.docx'),
                'dst' => base_path('template/web/S2/BA/Berita Acara Sidang prodi 222 TEMPLATE.docx'),
                'replacements' => [
                    // Kop & periode
                    '(semester)'            => '${semester}',
                    '(tahun akademik)'      => '${tahun_akademik}',
                    '(thn akademik)'        => '${tahun_akademik}',

                    // Identitas mahasiswa
                    '(nama mhs)'            => '${nama_mhs}',
                    '(nim)'                 => '${nim}',
                    '(judul)'               => '${judul}',
                    '(tgl sidang)'          => '${tgl_sidang}',

                    // Nama penilai. '(nama pembimbing II)' sebelum '(nama pembimbing I)'.
                    '(nama pembimbing II)'  => '${nama_pembimbing_ii}',
                    '(nama pembimbing I)'   => '${nama_pembimbing_i}',
                    '(nip pembimbing I)'    => '${nip_pembimbing_i}',

                    // Prodi & kaprodi
                    '(nama prodi)'          => '${nama_prodi}',
                    '(nama kaprodi)'        => '${nama_kaprodi}',
                    '(nip kaprodi)'         => '${nip_kaprodi}',
                    '(kode MK)'             => '${kode_mk}',

                    // Nilai. '(nilai huruf akhir BA)' sebelum '(nilai huruf)'.
                    '(nilai huruf akhir BA)' => '${nilai_huruf_akhir_ba}',
                    '(nilai huruf)'         => '${nilai_huruf}',
                    // Di sumber teksnya "( nilai rata2 )" (ada spasi di dalam kurung).
                    '( nilai rata2 )'       => '${nilai_rata2}',
                    '(nilai rata2)'         => '${nilai_rata2}',
                    'status lulus'          => '${status_lulus}',

                    // Tanda tangan (5 slot: 4 baris tabel + 1 form pengeluaran nilai).
                    '(ttd)'                 => '${signature}',
                ],
                // "(nama penguji)" x2 -> baris 3 (Ketua Penguji) & baris 4 (Penguji).
                'sequenceReplacements' => [
                    ['search' => '(nama penguji)', 'tokens' => ['${nama_ketua_penguji}', '${nama_penguji_i}']],
                ],
                // "(nip)" x4 di tabel BA -> Pembimbing 1, Pembimbing 2, Ketua Penguji, Penguji.
                'nipSequence' => ['${nip_pembimbing_i}', '${nip_pembimbing_ii}', '${nip_ketua_penguji}', '${nip_penguji_i}'],
            ],
            [
                // BA Tesis I prodi 221 â€” sumber asli .doc (Word 97-2003).
                // Konversi dulu "BA Tesis I prodi 221.doc" -> .docx (Word: Save As .docx),
                // karena ZipArchive hanya bisa membaca .docx.
                'src' => base_path('template/original/S2/BA/BA Tesis I prodi 221.docx'),
                'dst' => base_path('template/web/S2/BA/BA Tesis I prodi 221 TEMPLATE.docx'),
                'optionalSource' => true,
                'replacements' => [
                    '(kode mk)' => '${kode_mk}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(judul)' => '${judul}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu sls)' => '${waktu_selesai}',
                    '(waktu)' => '${waktu}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama pembimbing I )' => '${nama_pembimbing_i}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(nama penguji i)' => '${nama_penguji_i}',
                    '(nama kaprodi)' => '${nama_kaprodi}',
                    '(nip)' => '${nip_kaprodi}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(fax)' => '${fax_prodi}',
                    '(email)' => '${email_prodi}',
                    '(web)' => '${website_prodi}',
                ],
                // Tiga baris "Penilai 1..3": "(Nilai rata2)" -> ${nilai_1}..${nilai_3}.
                'nilaiSearch' => '(Nilai rata2)',
                'nilaiSequence' => 3,
            ],
            [
                // BA Penilaian Tesis 2 — MK kode prodi 221 (Magister Rekayasa Pertambangan).
                // Berita Acara Ujian Sidang Magister dengan tabel 4 penilai, NA & Indeks,
                // serta blok tanda tangan Ketua Sidang dan Ketua Program Studi.
                'src' => base_path('template/original/S2/BA/BA penilaian tesis 2 MK kode prodi 221.docx'),
                'dst' => base_path('template/web/S2/BA/BA penilaian tesis 2 MK kode prodi 221 TEMPLATE.docx'),
                'replacements' => [
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)'    => '${tlp_prodi}',
                    '(fax)'    => '${fax_prodi}',
                    '(email)'  => '${email_prodi}',
                    '(web)'    => '${website_prodi}',
                    // '(waktu slsai)' sebelum '(waktu)'.
                    '(waktu slsai)' => '${waktu_selesai}',
                    '(waktu)'       => '${waktu}',
                    '(nama mhs)'    => '${nama_mhs}',
                    '(nim)'         => '${nim}',
                    '(judul)'       => '${judul}',
                    '(tgl sidang)'  => '${tgl_sidang}',
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',
                    '(nip ketua sidang)'  => '${nip_ketua_sidang}',
                    '(nama kaprodi)'      => '${nama_kaprodi}',
                    '(nip kaprodi)'       => '${nip_kaprodi}',
                ],
                // Nama penilai & tanda tangan berurutan sesuai peran.
                'sequenceReplacements' => [
                    ['search' => '(nama penilai)', 'tokens' => [
                        '${nama_pembimbing_i}', '${nama_pembimbing_ii}',
                        '${nama_penguji_i}', '${nama_penguji_ii}',
                    ]],
                    ['search' => '(ttd)', 'tokens' => [
                        '${signature_1}', '${signature_2}',
                        '${signature_3}', '${signature_4}',
                        '${signature_ketua_sidang}', '${signature_kaprodi}',
                    ]],
                ],
                // 6 sel kosong kolom "Nilai TA6097 Tesis": nilai_1..4, NA, Indeks.
                'fillEmptyNilaiCells' => [
                    '${nilai_1}', '${nilai_2}', '${nilai_3}', '${nilai_4}',
                    '${nilai_akhir_rata2}', '${nilai_akhir_indeks}',
                ],
            ],
            [
                // Form Penilaian Tesis 2 — MK kode prodi 221 (Magister Rekayasa Pertambangan).
                // 10 detail penilaian per penilai + skor rata-rata & tanda tangan penilai.
                'src' => base_path('template/original/S2/Penilaian/form penilaian tesis 2 MK kode prodi 221.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian tesis 2 MK kode prodi 221 TEMPLATE.docx'),
                'replacements' => [
                    '(no form)'            => '${no_form}',
                    '(judul)'              => '${judul}',
                    '(nama mhs)'           => '${nama_mhs}',
                    '(nim)'                => '${nim}',
                    // '(nama pembimbing II)' sebelum '(nama pembimbing I)'.
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama pembimbing I)'  => '${nama_pembimbing_i}',
                    '(tgl sidang)'         => '${tgl_sidang}',
                    '(ruang)'              => '${ruang_sidang}',
                    '(nilai rata2)'        => '${nilai_rata2}',
                    '(nama penilai)'       => '${nama_penilai}',
                    '(status tim sidang)'  => '${status_tim_sidang}',
                    '(ttd)'                => '${signature}',
                ],
                // 10 baris detail: marker berulang -> token per baris.
                'sequenceReplacements' => [
                    ['search' => '(parameter)', 'tokens' => array_map(
                        fn($i) => '${nama_penilaian_' . $i . '}', range(1, 10)
                    )],
                    ['search' => '(keterangan)', 'tokens' => array_map(
                        fn($i) => '${keterangan_' . $i . '}', range(1, 10)
                    )],
                    ['search' => '(nilai)', 'tokens' => array_map(
                        fn($i) => '${nilai_' . $i . '}', range(1, 10)
                    )],
                ],
            ],
            [
                // Lembar Saran Perbaikan (form penilaian catatan) â€” sumber asli .doc.
                // Konversi dulu ke .docx sebelum menjalankan command.
                'src' => base_path('template/original/S2/Penilaian/form penilaian catatan.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian catatan TEMPLATE.docx'),
                'optionalSource' => true,
                'replacements' => [
                    '(no form)' => '${no_form}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(judul)' => '${judul}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(catatan)' => '${catatan}',
                    '(nama penilai)' => '${nama_penilai}',
                    '(nip)' => '${nip_penilai}',
                    '(ttd)' => '${signature}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(fax)' => '${fax_prodi}',
                    '(email)' => '${email_prodi}',
                    '(web)' => '${website_prodi}',
                ]
            ],
            [
                // Form Penilaian Prodi 221 â€” S2
                'src' => base_path('template/original/S2/Penilaian/form penilaian prodi 221.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian prodi 221 TEMPLATE.docx'),
                'replacements' => [
                    '(STATUS TIM SIDANG)'   => '${status_tim_sidang}',
                    'STATUS TIM SIDANG'     => '${status_tim_sidang}',
                    'KODE MK'               => '${kode_mk}',
                    '(no form)'             => '${no_form}',
                    'no form'               => '${no_form}',
                    '(judul)'               => '${judul}',
                    '(Nama mhs)'            => '${nama_mhs}',
                    '(nim)'                 => '${nim}',
                    '(Nama pembimbing I)'   => '${nama_pembimbing_i}',
                    '(Nama pembimbing II)'  => '${nama_pembimbing_ii}',
                    '(Tgl sidang)'          => '${tgl_sidang}',
                    '(ruang)'               => '${ruang_sidang}',
                    '(Nilai rata2)'         => '${nilai_rata2}',
                    '(Parameter penilaian)' => '${nama_penilaian}',
                    '(Keterangan)'          => '${keterangan}',
                    '(Nilai)'               => '${nilai}',
                    '(tgl sidang)'          => '${tgl_sidang}',
                    '(ttd)'                 => '${signature}',
                    'ttd'                   => '${signature}',
                    '(Nama penilai)'        => '${nama_penilai}',
                    '(Status tim sidang)'   => '${status_tim_sidang}',
                    '(alamat)'              => '${alamat_prodi}',
                    '(tlp)'                 => '${tlp_prodi}',
                    '(email)'               => '${email_prodi}',
                    'Tanda Tangan'          => '${signature}',
                ]
            ],
            [
                // BA Tesis 2 223 TG â€” Berita Acara Penilaian Tesis II Magister prodi 223 (Teknik Geofisika)
                // Diselaraskan dengan BA Penilaian SK I sd SK III: baris tim penilai berisi nama per peran dan kolom tanda tangan.
                'src' => base_path('template/original/S2/BA/BA Tesis 2 223 TG.docx'),
                'dst' => base_path('template/web/S2/BA/BA Tesis 2 223 TG TEMPLATE.docx'),
                'replacements' => [
                    // Identitas mahasiswa
                    '( nama mhs )' => '${nama_mhs}',
                    '( nim )' => '${nim}',
                    '( judul )' => '${judul}',

                    // Jadwal sidang
                    '( tgl sidang )' => '${tgl_sidang}',
                    '( waktu )' => '${waktu}',

                    // Nama tim per peran (jika template menggunakan placeholder spesifik)
                    '(Nama Ketua Pembimbing)' => '${nama_ketua_pembimbing}',
                    '(Nama Pembimbing)' => '${nama_pembimbing_i}',
                    '(Nama Ko-Pembimbing 1)' => '${nama_pembimbing_ii}',
                    '(Nama Ko-Pembimbing 2)' => '${nama_pembimbing_iii}',
                    '(Nama Ketua Sidang)' => '${nama_ketua_sidang}',
                    '(Nama Penguji)' => '${nama_penguji_i}',
                    '(Nama Penguji 1)' => '${nama_penguji_i}',
                    '(Nama Penguji 2)' => '${nama_penguji_ii}',

                    // Catatan
                    '( catatan )' => '${catatan}',

                    // Kaprodi
                    '( Nama kaprodi )' => '${nama_kaprodi}',
                    '(Nama kaprodi)' => '${nama_kaprodi}',
                    '( nip )' => '${nip_kaprodi}',

                    // Ketua Sidang
                    '( Nama ketua sidang )' => '${nama_ketua_sidang}',
                    '(Nama ketua sidang)' => '${nama_ketua_sidang}',
                    '( nip ketua sidan g )' => '${nip_ketua_sidang}', // typo di template: "sidan g"
                    '(nip ketua sidang)' => '${nip_ketua_sidang}',
                    '(nip)' => '${nip_kaprodi}',

                    // Tanda tangan kaprodi dan ketua sidang pada blok paling bawah.
                    // Keduanya memakai ${signature} agar diisi berurutan oleh controller.
                    '(ttd)' => '${signature}',
                ],
                // Jika template memakai "( Nama tim sidang )" berulang per baris, isi berurutan sesuai peran.
                'sequenceReplacements' => [
                    ['search' => '( Nama tim sidang )', 'tokens' => ['${nama_pembimbing_i}', '${nama_pembimbing_ii}', '${nama_pembimbing_iii}', '${nama_ketua_sidang}', '${nama_penguji_i}', '${nama_penguji_ii}']],
                    ['search' => '(nama tim sidang)', 'tokens' => ['${nama_pembimbing_i}', '${nama_pembimbing_ii}', '${nama_pembimbing_iii}', '${nama_ketua_sidang}', '${nama_penguji_i}', '${nama_penguji_ii}']],
                ],
                // 6 baris penilaian: kolom "( Nilai )" -> ${nilai_1}..${nilai_6}
                'nilaiSequence' => 6,
                'nilaiSearch' => '( Nilai )',
                // Tanda tangan: ganti titik-titik di kolom Tanda Tangan (6 baris)
                'replaceSignatureDots' => true,
            ],
            [
                // BA Tesis 2 prodi 221,225,226 â€” Berita Acara Penilaian Tesis II Magister prodi 221,225,226
                // Placeholder TANPA spasi di dalam kurung
                'src' => base_path('template/original/S2/BA/BA tesis 2 prodi 221,225,226.docx'),
                'dst' => base_path('template/web/S2/BA/BA tesis 2 prodi 221,225,226 TEMPLATE.docx'),
                'replacements' => [
                    'FORM#208.2' => 'FORM #${no_form}',
                    'Dari Form#208.1' => 'Dari Form #${no_form}',

                    // Identitas mahasiswa
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(judul)' => '${judul}',
                    '(opsi)' => '${opsi}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(waktu slsai)' => '${waktu_selesai}', // typo di template: "slsai"

                    // Nilai rata-rata per penilai (4 baris: "(niai rata)" - typo "niai")
                    '(niai rata)' => '${nilai_rata2}',

                    // NIP per peran (explisit, bukan pakai nipSequence karena label beda)
                    '(nip ketua sidang)' => '${nip_ketua_sidang}',
                    '(nip kaprodi)' => '${nip_kaprodi}',

                    // Ketua Sidang
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',

                    // Kaprodi & Header Prodi
                    '(nama kaprodi)' => '${nama_kaprodi}',
                    '(ttd)'          => '${signature}',
                    '(nama prodi)'   => '${nama_prodi}',
                    '(alamat)'       => '${alamat_prodi}',
                    '(tlp)'          => '${tlp_prodi}',
                    '(fax)'          => '${fax_prodi}',
                    '(email)'        => '${email_prodi}',
                    '(web)'          => '${website_prodi}',
                ],
                // Sequence replacements untuk placeholder yang berulang
                'sequenceReplacements' => [
                    // 4x "(Nama pembimbing/penguji)" -> pembimbing 1, pembimbing 2, penguji 1, penguji 2
                    ['search' => '(Nama pembimbing/penguji)', 'tokens' => ['${nama_pembimbing_i}', '${nama_pembimbing_ii}', '${nama_penguji_i}', '${nama_penguji_ii}']],
                    // 4x "(Penilai X)" -> label peran (teks statis, bukan placeholder)
                    ['search' => '(Penilai 1)', 'tokens' => ['Pembimbing 1']],
                    ['search' => '(Penilai 2)', 'tokens' => ['Pembimbing 2']],
                    ['search' => '(Penilai 3)', 'tokens' => ['Penguji 1']],
                    ['search' => '(Penilai 4 )', 'tokens' => ['Penguji 2']],
                    // "(catatan)" -> catatan per peran (hanya 1x di template, tapi sediakan 5 token)
                    ['search' => '(catatan)', 'tokens' => ['${catatan_pembimbing_i}', '${catatan_pembimbing_ii}', '${catatan_ketua_sidang}', '${catatan_penguji_i}', '${catatan_penguji_ii}']],
                ],
                // Tanda tangan: ganti titik-titik di kolom Tanda Tangan (4 baris)
                'replaceSignatureDots' => true,
            ],
            [
                // Form Penilaian Tesis 2 prodi 223 TG â€” Lembar Penilaian Tesis II Magister prodi 223
                // Placeholder DENGAN spasi di dalam kurung
                // JANGAN taruh "( nilai )" dan "(nilai)" di replacements utama, biarkan sequenceReplacements yg handle
                'src' => base_path('template/original/S2/Penilaian/form penilaian Tesis 2 prodi 223 TG.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian Tesis 2 prodi 223 TG TEMPLATE.docx'),
                'replacements' => [
                    '( no form )' => '${no_form}',
                    '( kode mk )' => '${kode_mk}',
                    '( judul )' => '${judul}',
                    '( nama mhs )' => '${nama_mhs}',
                    '( nim )' => '${nim}',
                    '( tgl sidang )' => '${tgl_sidang}',
                    '( waktu )' => '${waktu}',
                    '( waktu sls )' => '${waktu_selesai}',
                    '( ruang )' => '${ruang_sidang}',
                    '( Parameter penilaian )' => '${nama_penilaian}',
                    '( keterangan )' => '${keterangan}',
                    // '( nilai )' => '${nilai}',  // DIHAPUS - dihandle sequenceReplacements
                    // '(nilai)' => '${nilai}',    // DIHAPUS - dihandle sequenceReplacements
                    '(Parameter penilaian )' => '${nama_penilaian}',
                    '( Nilai rata2 )' => '${nilai_rata2}',
                    '( ttd )' => '${signature}',
                    '( Nama Penilai )' => '${nama_penilai}',
                    '( nip )' => '${nip_penilai}',
                ],
                // 5 baris penilaian: 4x "( nilai )" + 1x "(nilai)" -> ${nilai_1}..${nilai_5}
                'sequenceReplacements' => [
                    ['search' => '( nilai )', 'tokens' => ['${nilai_1}', '${nilai_2}', '${nilai_3}', '${nilai_4}']],
                    ['search' => '(nilai)', 'tokens' => ['${nilai_5}']],
                ],
            ],
            [
                // Form Penilaian Tesis 2 prodi 221,225,226 â€” Lembar Penilaian Tesis II Magister prodi 221,225,226
                // Placeholder CAMPURAN (beberapa dengan spasi, beberapa tanpa)
                // JANGAN taruh "( nilai )" dan "(nilai)" di replacements utama
                'src' => base_path('template/original/S2/Penilaian/penilaian tesis 2 prodi 221,225,226.docx'),
                'dst' => base_path('template/web/S2/Penilaian/penilaian tesis 2 prodi 221,225,226 TEMPLATE.docx'),
                'replacements' => [
                    '(no form)' => '${no_form}',
                    '(kode mk)' => '${kode_mk}',
                    '( judul)' => '${judul}',
                    '(judul)' => '${judul}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(ruang)' => '${ruang_sidang}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '( waktu )' => '${waktu}',
                    '(waktu)' => '${waktu}',
                    '(waktu sls)' => '${waktu_selesai}',
                    '(parameter penilaian)' => '${nama_penilaian}',
                    '(keterangan)' => '${keterangan}',
                    '( nilai )' => '(nilai)',
                    '(nilai rata2)' => '${nilai_rata2}',
                    '(nama penilai)' => '${nama_penilai}',
                    '(nip)' => '${nip_penilai}',
                    '(ttd)' => '${signature}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(fax)' => '${fax_prodi}',
                    '(email)' => '${email_prodi}',
                    '(web)' => '${website_prodi}',
                ],
                // 5 baris penilaian -> ${nilai_1}..${nilai_5}
                'sequenceReplacements' => [
                    ['search' => '(nilai)', 'tokens' => ['${nilai_1}', '${nilai_2}', '${nilai_3}', '${nilai_4}', '${nilai_5}']],
                ],
            ],
            [
                // Form Penilaian Tesis I & II prodi 226 (Magister Teknik Geotermal)
                'src' => base_path('template/original/S2/Penilaian/form penilaian Tesis 1 dan Tesis 2 prodi 226.docx'),
                'dst' => base_path('template/web/S2/Penilaian/form penilaian Tesis 1 dan Tesis 2 prodi 226 TEMPLATE.docx'),
                'replacements' => [
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(judul)' => '${judul}',
                    '(parameter penilaian)' => '${nama_penilaian}',
                    '(keterangan)' => '${keterangan}',
                    '(nilai)' => '${nilai}',
                    '(catatan)' => '${catatan_perbaikan}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(status tim sidang)' => '${status_tim_sidang}',
                    '(ttd)' => '${signature}',
                    '(nama penilai)' => '${nama_penilai}',
                    '(nip)' => '${nip}',
                ],
            ],
            [
                // Berita Acara Sidang Tesis I & II prodi 226 (3 halaman: BA + 2 Form Pengeluaran Nilai)
                'src' => base_path('template/original/S2/BA/BERITA ACARA SIDANG tesis 1 dan 2 kode prodi 226.docx'),
                'dst' => base_path('template/web/S2/BA/BERITA ACARA SIDANG tesis 1 dan 2 kode prodi 226 TEMPLATE.docx'),
                'replacements' => [
                    '(NAMA PRODI)' => '${NAMA_PRODI}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(semester)' => '${semester}',
                    '(SEMESTER)' => '${semester}',
                    '(tahun akademik)' => '${tahun_akademik}',
                    '(TAHUN AKADEMIK)' => '${tahun_akademik}',
                    '(TAHUNAKADEMIK)' => '${tahun_akademik}',
                    '(TAHUN)' => '${tahun}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(NAMA MHS)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(NIM)' => '${nim}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(judul)' => '${judul}',
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(NAMA PEMBIMBING I)' => '${nama_pembimbing_i}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama penguji I)' => '${nama_penguji_i}',
                    '(nama penguji II)' => '${nama_penguji_ii}',
                    '(nilai rata2)' => '${nilai_rata2}',
                    '(STATUS LULUS)' => '${status_lulus}',
                    '(catatan ketua sidang)' => '${catatan_ketua_sidang}',
                    '(nama kaprodi)' => '${nama_kaprodi}',
                    '(nip)' => '${nip_kaprodi}',
                    '(alamat)' => '${alamat}',
                    '(tlp)' => '${tlp}',
                    '(fax)' => '${fax}',
                    '(email)' => '${email}',
                    'NILAI HURUF DARI NILAI RATA2' => '${nilai_huruf}',
                    '(ttd pembimbing 1)' => '${ttd_pembimbing_1}',
                    '(ttd pembimbing 2)' => '${ttd_pembimbing_2}',
                ],
                'prepareBa226Signatures' => true,
            ],

            // ================================================================
            // TEMPLATE S1 (Sarjana: Prodi 122, 123, 125, dan Daftar Hadir)
            // ================================================================
            [
                // Daftar Hadir Sidang S1 (umum)
                'src' => base_path('template/original/S1/Daftar-Hadir/daftar hadir.docx'),
                'dst' => base_path('template/web/S1/Daftar-Hadir/daftar hadir TEMPLATE.docx'),
                'replacements' => [
                    '(NAMA TAHAPAN)' => '${nama_tahapan}',
                    '(NAMA PRODI)' => '${nama_prodi}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(fax)' => '${fax_prodi}',
                    '(email)' => '${email_prodi}',
                    '(web)' => '${web_prodi}',
                    '(nama)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(ruang)' => '${ruang_sidang}',
                    '(judul)' => '${judul}',
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',
                    '(nip ketua sidang)' => '${nip_ketua_sidang}',
                    '(ttd)' => '${ttd_ketua_sidang}',
                ],
                'sequenceReplacements' => [
                    ['search' => '(nama tim sidang)', 'tokens' => ['${nama_tim_1}', '${nama_tim_2}', '${nama_tim_3}', '${nama_tim_4}', '${nama_tim_5}', '${nama_tim_6}']],
                    ['search' => '(status tim)', 'tokens' => ['${status_tim_1}', '${status_tim_2}', '${status_tim_3}', '${status_tim_4}', '${status_tim_5}', '${status_tim_6}']],
                ],
                'fillDaftarHadirS1RowSignatures' => true,
            ],
            [
                // Form Penilaian TA I & TA II Prodi 122 (Teknik Perminyakan) — S1
                'src' => base_path('template/original/S1/Penilaian/Lembar Penilai an TA1 TA 2 prodi 122.docx'),
                'dst' => base_path('template/web/S1/Penilaian/Lembar Penilai an TA1 TA 2 prodi 122 TEMPLATE.docx'),
                'replacements' => [
                    '(NAMA PRODI)' => '${nama_prodi}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(nama penilai)' => '${nama_penilai}',
                    '(jml nilai)' => '${jml_nilai}',
                    '(nilai huruf dr nilai rata2)' => '${nilai_huruf_rata2}',
                    '(nilai rata2)' => '${nilai_rata2}',
                    '(tgl) sidang' => '${tgl_sidang}',
                    '(nip penilai)' => '${nip_penilai}',
                    '(ttd)' => '${signature}',
                ],
                'sequenceReplacements' => [
                    [
                        'search' => '(parameter penilaian)',
                        'tokens' => [
                            '${param_text_1}', '${param_text_2}', '${param_text_3}',
                            '${param_nilai_1}', '${param_nilai_2}', '${param_nilai_3}',
                            '${param_nilai_4}', '${param_nilai_5}', '${param_nilai_6}', '${param_nilai_7}',
                        ],
                    ],
                    [
                        'search' => '(catatan)(catatan)',
                        'tokens' => ['${catatan_text_1}', '${catatan_text_2}', '${catatan_text_3}'],
                    ],
                    [
                        'search' => '(nilai huruf dari nilai)',
                        'tokens' => [
                            '${nilai_huruf_1}', '${nilai_huruf_2}', '${nilai_huruf_3}',
                            '${nilai_huruf_4}', '${nilai_huruf_5}', '${nilai_huruf_6}', '${nilai_huruf_7}',
                        ],
                    ],
                    [
                        'search' => '(nilai)',
                        'tokens' => [
                            '${nilai_1}', '${nilai_2}', '${nilai_3}',
                            '${nilai_4}', '${nilai_5}', '${nilai_6}', '${nilai_7}',
                        ],
                    ],
                ],
            ],
            [
                // Form Penilaian Skripsi/Sidang Prodi 125 (Teknik Metalurgi) — S1
                'src' => base_path('template/original/S1/Penilaian/Lembar Penilaian Skripsi prodi 125 Metalurgi.docx'),
                'dst' => base_path('template/web/S1/Penilaian/Lembar Penilaian Skripsi prodi 125 Metalurgi TEMPLATE.docx'),
                'replacements' => [
                    '(NAMA PRODI)' => '${nama_prodi}',
                    '(SKRIPSI/SIDANG sesuai pilihan report)' => '${jenis_penilaian}',
                    '(STATUS TIM SIDANG)' => '${status_tim_sidang}',
                    '(nama penilai)' => '${nama_penilai}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(tgl sidang)' => '${tgl_sidang}',
                ],
                'sequenceReplacements' => [
                    [
                        'search' => '(parameter penilaian)',
                        'tokens' => [
                            '${param_1}', '${param_2}', '${param_3}', '${param_4}',
                            '${param_5}', '${param_6}', '${param_7}', '${param_8}',
                        ],
                    ],
                    [
                        'search' => '(nilai)',
                        'tokens' => [
                            '${nilai_1}', '${nilai_2}', '${nilai_3}', '${nilai_4}',
                            '${nilai_5}', '${nilai_6}', '${nilai_7}', '${nilai_8}',
                        ],
                    ],
                ],
            ],
            [
                // Form Penilaian Publikasi TA 2 Prodi 125 (Teknik Metalurgi) — S1.
                // 6 kriteria makalah dengan kolom "Cek Makalah", plus catatan dan
                // dua blok tanda tangan (Ketua Program Studi & Penilai).
                'src' => base_path('template/original/S1/Penilaian/Form Penilaian Publikasi TA 2 prodi 125.docx'),
                'dst' => base_path('template/web/S1/Penilaian/Form Penilaian Publikasi TA 2 prodi 125 TEMPLATE.docx'),
                'replacements' => [
                    '(nama mhs)'     => '${nama_mhs}',
                    '(nim)'          => '${nim}',
                    '(catatan)'      => '${catatan}',
                    '(nama prodi)'   => '${nama_prodi}',
                    '(nama kaprodi)' => '${nama_kaprodi}',
                    '(nip)'          => '${nip_kaprodi}',
                    '(tgl sidang)'   => '${tgl_sidang}',
                    '(nama penilai)' => '${nama_penilai}',
                ],
                'sequenceReplacements' => [
                    // 6 baris parameter penilaian.
                    ['search' => '(parameter penilaian)', 'tokens' => array_map(
                        fn($i) => '${nama_penilaian_' . $i . '}', range(1, 6)
                    )],
                    // 6 kolom "Cek Makalah" (centang makalah).
                    ['search' => '(cek mklh)', 'tokens' => array_map(
                        fn($i) => '${cek_makalah_' . $i . '}', range(1, 6)
                    )],
                    // Dua slot ttd: Ketua Program Studi lalu Penilai.
                    ['search' => '(ttd)', 'tokens' => [
                        '${signature_kaprodi}', '${signature_penilai}',
                    ]],
                ],
                'centerPublikasi125CekCells' => true,
            ],
            [
                // Form Penilaian TA I & II Prodi 123 (Teknik Geofisika) — S1
                'src' => base_path('template/original/S1/Penilaian/penilaian TA I dan II prodi 123 TG.docx'),
                'dst' => base_path('template/web/S1/Penilaian/penilaian TA I dan II prodi 123 TG TEMPLATE.docx'),
                'replacements' => [
                    '(jika TA I diisi 1,TA II diisi 2)' => '${tahap_angka}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(hari sidang)' => '${hari_sidang}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(judul)' => '${judul}',
                    '(STATUS LULUS dari tabel t peniaian)' => '${status_lulus_skripsi}',
                    '(NILAI HURUF dari nama parameter penilaian ‘Skripsi‘)' => '${nilai_huruf_skripsi}',
                    '(STATUS LULUS dari tabel t penilaian)' => '${status_lulus_umum}',
                    '(NILAI HURUF dari nama parameter penilaian ‘%Umum%‘)' => '${nilai_huruf_umum}',
                    '(status tim sidang)' => '${status_tim_sidang}',
                    '(nama penilai)' => '${nama_penilai}',
                    '(ttd)' => '${signature}',
                ],
                'sequenceReplacements' => [
                    ['search' => '(catatan)', 'tokens' => ['${catatan_1}', '${catatan_2}']],
                ],
            ],
            [
                // BA TA 1 Prodi 122 (Teknik Perminyakan) — S1
                'src' => base_path('template/original/S1/BA/BA TA 1  prodi 122.docx'),
                'dst' => base_path('template/web/S1/BA/BA TA 1  prodi 122 TEMPLATE.docx'),
                'replacements' => [
                    '(NAMA PRODI)' => '${nama_prodi}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(semester)' => '${semester}',
                    '(tahun akademik)' => '${tahun_akademik}',
                    '(thn akademik)' => '${tahun_akademik}',
                    '(nama)' => '${nama_mhs}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim mhs)' => '${nim}',
                    '(nim)' => '${nim}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(judul)' => '${judul}',
                    '(nilai huruf dari rata2 semua penilai)' => '${nilai_huruf}',
                    '(nilai huruf dari rata2)' => '${nilai_huruf}',
                    '(nilai rata2 dari semua penilai)' => '${nilai_rata2}',
                    '(STATUS LULUS)' => '${status_lulus}',
                    '(nama kaprodi)' => '${nama_kaprodi}',
                    '(nip kaprodi)' => '${nip_kaprodi}',
                    '(KODE MK)' => '${kode_mk}',
                    '(nip pembimbing I)' => '${nip_pembimbing_i}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                ],
                'sequenceReplacements' => [
                    ['search' => '(nama penilai)', 'tokens' => ['${nama_penilai_1}', '${nama_penilai_2}', '${nama_penilai_3}']],
                    ['search' => '(nip)', 'tokens' => ['${nip_penilai_1}', '${nip_penilai_2}', '${nip_penilai_3}']],
                    ['search' => '(status tim sidang)', 'tokens' => ['${status_tim_1}', '${status_tim_2}', '${status_tim_3}']],
                    ['search' => '(ttd)', 'tokens' => ['${ttd_kaprodi_1}', '${ttd_pembimbing_i}', '${ttd_kaprodi_2}']],
                ],
                'fillBa122Ta1TableSignatures' => true,
            ],
            [
                // BA Sidang TA 2 Prodi 122 (Teknik Perminyakan) — S1
                'src' => base_path('template/original/S1/BA/BA Sidang TA 2 prodi 122.docx'),
                'dst' => base_path('template/web/S1/BA/BA Sidang TA 2 prodi 122 TEMPLATE.docx'),
                'replacements' => [
                    '…………………….' => '${hari_sidang}',
                    '……………….' => '${nama_mhs}',
                    '……………' => '${nim}',
                    'Bandung, ..............................' => 'Bandung, ${tgl_sidang}',
                    '………………………………………..' => '${nama_ketua_sidang}',
                    'NIP. ....................................' => 'NIP. ${nip_ketua_sidang}',
                    'Nama/NIM:' => 'Nama/NIM: ${nama_mhs}/${nim}',
                    'Tanggal:' => 'Tanggal: ${tgl_sidang}',
                    'Waktu: Pkl. 15.00 - selesai' => 'Waktu: Pkl. ${waktu} - selesai',
                    'Judul:' => 'Judul: ${judul}',
                    '____________________________ NIP. ........................' => '${nama_ketua_sidang} NIP. ${nip_ketua_sidang}',
                ],
                'fillBa122Ta2Signatures' => true,
            ],
            [
                // BA TA-1 Prodi 123 (Teknik Geofisika) — S1
                'src' => base_path('template/original/S1/BA/BA TA-1 prodi 123.docx'),
                'dst' => base_path('template/web/S1/BA/BA TA-1 prodi 123 TEMPLATE.docx'),
                'replacements' => [
                    '(NAMA PRODI)' => '${nama_prodi}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(email)' => '${email_prodi}',
                    '(KODE MK)' => '${kode_mk}',
                    '(hari sidang)' => '${hari_sidang}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(STATUS LULUS dari t ajuan sidang)' => '${status_lulus}',
                    '(NILAI HURUF)' => '${nilai_huruf}',
                    'Predikat: ______________' => 'Predikat: ${predikat}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(judul)' => '${judul}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                ],
                'sequenceReplacements' => [
                    [
                        'search' => '(nama penilai)',
                        'tokens' => [
                            '${nama_penilai_1}', '${nama_penilai_2}', '${nama_penilai_3}',
                            '${cat_nama_1}', '${cat_nama_2}', '${cat_nama_3}',
                            '${nama_pembimbing_ttd}',
                            '${dh_nama_1}', '${dh_nama_2}', '${dh_nama_3}',
                        ],
                    ],
                    [
                        'search' => '(status tim)',
                        'tokens' => [
                            '${status_tim_1}', '${status_tim_2}', '${status_tim_3}',
                            '${dh_status_1}', '${dh_status_2}', '${dh_status_3}',
                        ],
                    ],
                    [
                        'search' => '(catatan)',
                        'tokens' => ['${catatan_1}', '${catatan_2}', '${catatan_3}'],
                    ],
                    [
                        'search' => '(nip)',
                        'tokens' => ['${nip_pembimbing_i}', '${dh_nip_pembimbing_i}'],
                    ],
                    [
                        'search' => '(ttd)',
                        'tokens' => [
                            '${ttd_1}', '${ttd_2}', '${ttd_3}',
                            '${ttd_pembimbing}',
                            '${dh_ttd_1}', '${dh_ttd_2}', '${dh_ttd_3}',
                            '${dh_ttd_pembimbing}',
                        ],
                    ],
                ],
            ],
            [
                // BA Sidang TA 2 Prodi 123 (Teknik Geofisika) — S1
                'src' => base_path('template/original/S1/BA/BA Sidang TA 2 prodi 123.docx'),
                'dst' => base_path('template/web/S1/BA/BA Sidang TA 2 prodi 123 TEMPLATE.docx'),
                'replacements' => [
                    '(NAMA PRODI)' => '${nama_prodi}',
                    '(nama prodi)' => '${nama_prodi}',
                    '(alamat)' => '${alamat_prodi}',
                    '(tlp)' => '${tlp_prodi}',
                    '(email)' => '${email_prodi}',
                    '(hari sidang)' => '${hari_sidang}',
                    '(nama pembimbing I)' => '${nama_pembimbing_i}',
                    '(nama pembimbing II)' => '${nama_pembimbing_ii}',
                    '(nama pembimbing III)' => '${nama_pembimbing_iii}',
                    '(nama pembimbing 1)' => '${nama_pembimbing_i}',
                    '(nama pembimbing 2)' => '${nama_pembimbing_ii}',
                    '(nama pembimbing 3)' => '${nama_pembimbing_iii}',
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',
                    '(nip ketua sidang)' => '${nip_ketua_sidang}',
                    '(nama penguji I)' => '${nama_penguji_i}',
                    '(nama penguji II)' => '${nama_penguji_ii}',
                    '(nama penguji 1)' => '${nama_penguji_i}',
                    '(nama penguji 2)' => '${nama_penguji_ii}',
                    '(nama mhs)' => '${nama_mhs}',
                    '(nama)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(STATUS LULUS dari t ajuan sidang)' => '${status_lulus}',
                    '(NILAI HURUF dari t ajuan sidang)' => '${nilai_huruf}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(judul)' => '${judul}',
                ],
                'sequenceReplacements' => [
                    [
                        'search' => '(N)',
                        'tokens' => [
                            '${skripsi_n_1}', '${umum_n_1}',
                            '${skripsi_n_2}', '${umum_n_2}',
                            '${skripsi_n_3}', '${umum_n_3}',
                            '${skripsi_n_4}', '${umum_n_4}',
                            '${skripsi_n_5}', '${umum_n_5}',
                        ],
                    ],
                    [
                        'search' => '(L)',
                        'tokens' => [
                            '${skripsi_l_1}', '${umum_l_1}',
                            '${skripsi_l_2}', '${umum_l_2}',
                            '${skripsi_l_3}', '${umum_l_3}',
                            '${skripsi_l_4}', '${umum_l_4}',
                            '${skripsi_l_5}', '${umum_l_5}',
                        ],
                    ],
                    [
                        'search' => '(nama penilai)',
                        'tokens' => ['${cat_nama_1}', '${cat_nama_2}', '${cat_nama_3}', '${cat_nama_4}', '${cat_nama_5}'],
                    ],
                    [
                        'search' => '(catatan)',
                        'tokens' => ['${catatan_1}', '${catatan_2}', '${catatan_3}', '${catatan_4}', '${catatan_5}'],
                    ],
                    [
                        'search' => '(ttd)',
                        'tokens' => [
                            '${ttd_1}', '${ttd_2}', '${ttd_3}', '${ttd_4}', '${ttd_5}', '${ttd_6}',
                            '${ttd_ketua_ba}',
                            '${dh_ttd_1}', '${dh_ttd_2}', '${dh_ttd_3}', '${dh_ttd_4}', '${dh_ttd_5}', '${dh_ttd_6}',
                            '${dh_ttd_ketua}',
                        ],
                    ],
                ],
            ],
            [
                // BA TA 1 & TA 2 Prodi 125 (Teknik Metalurgi) — S1
                'src' => base_path('template/original/S1/BA/BA TA 1 TA 2 prodi 125 MG.docx'),
                'dst' => base_path('template/web/S1/BA/BA TA 1 TA 2 prodi 125 MG TEMPLATE.docx'),
                'replacements' => [
                    '(nama mhs)' => '${nama_mhs}',
                    '(nim)' => '${nim}',
                    '(tempat lahir)' => '${tempat_lahir}',
                    '(tgl lahir)' => '${tgl_lahir}',
                    '(tgl sidang)' => '${tgl_sidang}',
                    '(waktu)' => '${waktu}',
                    '(judul)' => '${judul}',
                    '(ip)' => '${ip}',
                    '(sebelum nilai ujian sidang)' => '',
                    '(nilai rata2 form skripsi)' => '${nilai_skripsi}',
                    '(nilai rata2 form sidang)' => '${nilai_sidang}',
                    '(nama penilai)' => '${cat_nama_1}',
                    '(catatan)' => '${catatan}',
                    '(ttd)' => '${ttd_ketua_125}',
                    '(nama ketua sidang:' => '${nama_ketua_sidang}',
                    '(nama ketua sidang)' => '${nama_ketua_sidang}',
                ],
                'sequenceReplacements' => [
                    ['search' => '(nama pembimbing)', 'tokens' => ['${nama_pembimbing_i}', '${nama_pembimbing_ii}']],
                    ['search' => '(nama penguji)', 'tokens' => ['${nama_penguji_i}', '${nama_penguji_ii}', '${nama_penguji_iii}']],
                ],
            ],
        ];

        foreach ($templates as $template) {
            $src = $template['src'];
            $dst = $template['dst'];
            $replacements = $template['replacements'];

            // Filter opsional: hanya proses template tertentu
            if ($filter !== null && $filter !== ''
                && stripos($src . ' ' . $dst, $filter) === false) {
                continue;
            }

            if (!file_exists($src)) {
                if (!empty($template['optionalSource'])) {
                    $this->warn('Skip (sumber belum dikonversi ke .docx): ' . $src);
                    continue;
                }
                $this->error('Source template not found: ' . $src);
                continue;
            }

            copy($src, $dst);

            $zip = new \ZipArchive();
            if ($zip->open($dst) !== true) {
                $this->error('Cannot open zip for: ' . $dst);
                continue;
            }

            $xml = $zip->getFromName('word/document.xml');

            $xml = $this->fuzzyReplaceAll($xml, $replacements);

            // Penilaian Sidang Tesis I & II prodi 222: isi sel "Nilai Huruf" yang kosong
            // dengan placeholder ${indeks_penilaian} (satu per baris kriteria).
            if (!empty($template['fillS2Form222NilaiHuruf'])) {
                $xml = $this->fillS2Form222NilaiHurufSlots($xml);
            }

            // "(catatan)" pada baris Catatan pembimbing I/II/III -> token per pembimbing,
            // lalu sisa "(catatan)" lain (mis. baris "dengan catatan") menjadi ${catatan}.
            if (!empty($template['catatanPembimbingSlots'])) {
                foreach (['I' => 'i', 'II' => 'ii', 'III' => 'iii'] as $roman => $suffix) {
                    $xml = $this->fuzzyReplaceInParagraph(
                        $xml,
                        '/Catatan pembimbing ' . $roman . '\b/i',
                        '(catatan)',
                        '${catatan_pembimbing_' . $suffix . '}'
                    );
                }
                $xml = $this->fuzzyReplaceAll($xml, ['(catatan)' => '${catatan}']);
            }

            // Marker berulang "(nip)" -> token per posisi (pembimbing, kaprodi, dst.).
            if (!empty($template['nipSequence'])) {
                $xml = $this->fuzzyReplaceSequential($xml, '(nip)', $template['nipSequence']);
            }

            // Marker nilai berulang -> ${nilai_1}..${nilai_N} sesuai urutan di dokumen.
            if (!empty($template['nilaiSequence'])) {
                $tokens = [];
                for ($i = 1; $i <= (int) $template['nilaiSequence']; $i++) {
                    $tokens[] = '${nilai_' . $i . '}';
                }
                $xml = $this->fuzzyReplaceSequential($xml, $template['nilaiSearch'] ?? '(nilai)', $tokens);
            }

            // Sel nilai kosong pada tabel penilaian (mis. BA Tesis 2 MK prodi 221):
            // isi berurutan dengan token yang sudah ditentukan.
            if (!empty($template['fillEmptyNilaiCells'])) {
                $xml = $this->fillEmptyNilaiCells($xml, $template['fillEmptyNilaiCells']);
            }

            // Penggantian berurutan generik (mis. "(nama penguji)" x2 -> ketua penguji & penguji).
            if (!empty($template['sequenceReplacements'])) {
                foreach ($template['sequenceReplacements'] as $seq) {
                    if (!empty($seq['search']) && !empty($seq['tokens'])) {
                        $xml = $this->fuzzyReplaceSequential($xml, $seq['search'], $seq['tokens']);
                    }
                }
            }

            // Khusus PED Ketua Sidang: 6 slot "(asal instansi)" berurutan
            // (3 pembimbing lalu 3 penguji) menjadi placeholder per peran.
            if (!empty($template['asalInstansiSlots'])) {
                $xml = $this->replaceAsalInstansiSlots($xml);
            }

            // BA Tesis I 223: normalisasi token nama di tabel Tim Penilai
            // (baris Pembimbing wajib ${nama_pembimbing_i}, Penguji 2 wajib ${nama_penguji_ii})
            if (!empty($template['fixBa223TimPenilaiTokens'])) {
                $xml = $this->fixBa223TimPenilaiTokens($xml);
            }

            // BA Tesis I 223: perbaiki field literal & sel kosong NA/Indeks
            if (!empty($template['fixBa223LiteralFields'])) {
                $xml = $this->fixBa223LiteralFields($xml);
            }

            // Jika ada flag replaceSignatureDots, ganti pola titik-titik
            // yang menjadi placeholder tanda tangan di tabel
            if (!empty($template['replaceSignatureDots'])) {
                $xml = $this->replaceSignatureDots($xml);
            }

            // Khusus BA Sidang Akhir: dua slot tanda tangan yang BEDA
            // (kiri = kaprodi, kanan = ketua sidang)
            if (!empty($template['distinctBaSidangSignatures'])) {
                $xml = $this->distinguishBaSidangSignatures($xml);
            }

            // Khusus BA Sidang Akhir: konversi titik-titik pada kolom "Tanda Tangan"
            // di tabel Tim Penguji (6 baris) menjadi placeholder ${signature} per baris,
            // agar tiap penguji punya tanda tangan sendiri saat cetak.
            // DIJALANKAN SETELAH distinguish, agar ${signature} footer (kaprodi/ketua sidang)
            // tidak ikut kehitung sebagai baris tabel.
            if (!empty($template['baSidangRowSignatures'])) {
                $xml = $this->replaceBaSidangRowSignatures($xml);
            }

            // Khusus BA Sidang Akhir: konversi strip (--- / - --) pada 4 baris Capaian
            // Akademik (IP, Q1, bereputasi-1, bereputasi-2) menjadi placeholder
            // ${ip}/${jml_jurnal_q1}/${jml_jurnal_bereputasi1}/${jml_jurnal_bereputasi2},
            // agar diisi dari t_ajuan_sidang saat cetak.
            if (!empty($template['baSidangCapaian'])) {
                $xml = $this->replaceBaSidangCapaian($xml);
            }

            // Khusus BA Sidang Akhir: SOURCE memakai ${kotak_lulus} di ketiga baris
            // keputusan (LULUS / dan Rekomendasi Yudisium / Tidak Lulus). Agar saat
            // cetak hanya kotak yang sesuai dicentang, placeholder tiap baris dibuat
            // berbeda: baris Rekomendasi -> ${kotak_yudisium}, baris Tidak Lulus ->
            // ${kotak_tidak_lulus}; baris LULUS tetap ${kotak_lulus}. Placeholder
            // yang terpecah antar-run (${ ... kotak_lulus ... }) juga dirapikan.
            if (!empty($template['baSidangLulusBox'])) {
                $xml = $this->replaceBaSidangLulusBox($xml);
            }

            // Khusus SK-4: baris 4-5 tabel "Tim Penguji/Penilai" diberi label
            // (Penguji-1)/(Penguji-2) dan sel tanda tangan baris 5 dikosongkan.
            if (!empty($template['fixSk4PengujiRows'])) {
                $xml = $this->fixSk4PengujiRows($xml);
            }

            // Khusus BA SK IV: $(Nilai rata2) x6 -> ${nilai_1}..${nilai_6}
            if (!empty($template['expandNilaiRata2Slots'])) {
                for ($i = 1; $i <= 6; $i++) {
                    $xml = $this->fuzzyReplaceOnce($xml, '$(Nilai rata2)', '${nilai_' . $i . '}');
                    // jika sudah jadi ${nilai_SLOT} dari replace bulk (tidak dipakai), biarkan
                }
            }

            if (!empty($template['widenBa225DateCell'])) {
                $xml = $this->widenBa225DateCell($xml);
            }

            if (!empty($template['trimTrailingEmptyParagraphs'])) {
                $xml = $this->trimTrailingEmptyParagraphs($xml);
            }

            if (!empty($template['fillDaftarHadirS1RowSignatures'])) {
                $xml = $this->fillDaftarHadirS1RowSignatures($xml);
            }

            if (!empty($template['fillBa122Ta1TableSignatures'])) {
                $xml = $this->fillBa122Ta1TableSignatures($xml);
            }

            if (!empty($template['fillBa122Ta2Signatures'])) {
                $xml = $this->fillBa122Ta2Signatures($xml);
            }

            if (!empty($template['centerPublikasi125CekCells'])) {
                $xml = $this->centerPublikasi125CekCells($xml);
            }

            if (!empty($template['prepareBa226Signatures'])) {
                $xml = $this->prepareBa226Signatures($xml);
            }
            if (!empty($template['preparePenelitianSignatures'])) {
                $xml = $this->preparePenelitianSignatures($xml);
            }
            if (!empty($template['prepareSidangDoktorMode'])) {
                $xml = $this->prepareSidangDoktorPer43($xml, (string) $template['prepareSidangDoktorMode']);
            }

            // Proses juga file header dan footer jika memuat placeholder (alamat, tlp, email, dsb)
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if (preg_match('~word/(header\d+|footer\d+)\.xml$~', $entryName)) {
                    $partXml = $zip->getFromName($entryName);
                    $partXml = $this->fuzzyReplaceAll($partXml, $replacements);
                    $zip->addFromString($entryName, $partXml);
                }
            }

            $zip->addFromString('word/document.xml', $xml);
            $zip->close();

            $this->info('Placeholder template created: ' . $dst);
        }

        // Handle undangan seminar kemajuan secara khusus
        // karena perlu mengganti blok daftar tim sidang (ListParagraph numId=2)
        // dengan placeholder {kepada}
        if ($filter === null || $filter === '') {
            $this->prepareUndanganKemajuan();
        }

        return 0;
    }

    private function widenBa225DateCell(string $xml): string
    {
        $tokenPos = strpos($xml, '${tgl_sidang}');
        if ($tokenPos === false) {
            return $xml;
        }

        $cellStart = strrpos(substr($xml, 0, $tokenPos), '<w:tc>');
        $cellEnd = strpos($xml, '</w:tc>', $tokenPos);
        if ($cellStart === false || $cellEnd === false) {
            return $xml;
        }
        $cellEnd += strlen('</w:tc>');

        $cell = substr($xml, $cellStart, $cellEnd - $cellStart);
        $updatedCell = str_replace(
            '<w:tcW w:w="2573" w:type="dxa"/>',
            '<w:tcW w:w="3173" w:type="dxa"/>',
            $cell
        );
        if ($updatedCell === $cell) {
            return $xml;
        }

        $tableStart = strrpos(substr($xml, 0, $cellStart), '<w:tbl>');
        $tableEnd = strpos($xml, '</w:tbl>', $cellEnd);
        if ($tableStart === false || $tableEnd === false) {
            return $xml;
        }
        $tableEnd += strlen('</w:tbl>');

        $table = substr($xml, $tableStart, $tableEnd - $tableStart);
        $updatedTable = str_replace(
            '<w:gridCol w:w="2573"/>',
            '<w:gridCol w:w="3173"/>',
            $table
        );
        $updatedTable = str_replace(
            '<w:tcW w:w="2573" w:type="dxa"/>',
            '<w:tcW w:w="3173" w:type="dxa"/>',
            $updatedTable
        );
        if ($updatedTable === $table) {
            return $xml;
        }

        return substr($xml, 0, $tableStart) . $updatedTable . substr($xml, $tableEnd);
    }

    private function trimTrailingEmptyParagraphs(string $xml): string
    {
        while (($sectPrPos = strpos($xml, '<w:sectPr')) !== false) {
            $beforeSectPr = substr($xml, 0, $sectPrPos);
            $paragraphEnd = strrpos($beforeSectPr, '</w:p>');
            if ($paragraphEnd === false) {
                return $xml;
            }
            $paragraphEnd += strlen('</w:p>');

            preg_match_all(
                '/<w:p(?:\s[^>]*)?>/',
                substr($beforeSectPr, 0, $paragraphEnd - strlen('</w:p>')),
                $paragraphStarts,
                PREG_OFFSET_CAPTURE
            );
            if ($paragraphStarts[0] === []) {
                return $xml;
            }

            $start = $paragraphStarts[0][count($paragraphStarts[0]) - 1][1];
            $paragraph = substr($xml, $start, $paragraphEnd - $start);
            if (!preg_match('/^<w:p\b[^>]*>\s*(?:<w:pPr\b[^>]*>.*?<\/w:pPr>\s*)?<\/w:p>$/s', $paragraph)) {
                return $xml;
            }

            $xml = substr($xml, 0, $start) . substr($xml, $paragraphEnd);
        }

        return $xml;
    }

    /**
     * Buat template undangan seminar kemajuan dengan benar.
     * 
     * Pendekatan:
     * 1. Copy file asli â†’ TEMPLATE
     * 2. Ganti $(xxx) â†’ ${xxx} dengan fuzzy XML match
     * 3. Ganti semua paragraf daftar tim sidang (ListParagraph + numId=2)
     *    setelah "Kepada Yth." dengan satu paragraf {kepada}
     */
    private function prepareUndanganKemajuan(): void
    {
        $src = base_path('template/original/Umum/Undangan/undangan seminar kemajuan.docx');
        $dst = base_path('template/web/Umum/Undangan/undangan seminar kemajuan TEMPLATE.docx');

        if (!file_exists($src)) {
            $this->error('Source template not found: ' . $src);
            return;
        }

        copy($src, $dst);

        $zip = new \ZipArchive();
        if ($zip->open($dst) !== true) {
            $this->error('Cannot open zip for: ' . $dst);
            return;
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        // LANGKAH 1: Ganti $(xxx) â†’ ${xxx}
        $textReplacements = [
            '$(no undnagan)'                  => '${no_undnagan}',
            '$(Tgl Undangan)'                 => '${tgl_undangan}',
            '$(Nama)'                         => '${nama}',
            '$(NIM)'                          => '${nim}',
            '$(nama mahasiwa)'                => '${nama_mahasiwa}',
            '$(nim)'                          => '${nim}',
            '$(judul)'                        => '${judul}',
            '$(Tanggal Sidang)'               => '${tanggal_sidang}',
            '$(waktu â€“ waktu selesai)'        => '${waktu_waktu_selesai}',
            '$(ruangan)'                      => '${ruangan}',
            '$(NAMA WDA)'                     => '${nama_wda}',
            '$(NIP WDA)'                      => '${nip_wda}',
            '$(nama tim sidang ketua sidang)' => '${nama_tim_sidang_ketua_sidang}',
            '$(ketua_sidang)'                 => '${ketua_sidang}',

            // Placeholder tanda tangan dari database (t_user.SIGNATURE)
            'Tanda tangan'                    => '${signature}',
        ];

        $xml = $this->fuzzyReplaceAll($xml, $textReplacements);

        // LANGKAH 2: Ganti blok daftar tim sidang dengan {kepada}
        // Strategi: split XML per </w:p>, identifikasi paragraf-paragraf yang
        // masuk ke blok "Kepada Yth." (pStyle=ListParagraph dengan numId="2"
        // atau paragraf perantara seperti sectPr/column-break/BodyText di antara mereka),
        // lalu ganti semua itu dengan satu paragraf {kepada}.
        $xml = $this->replaceKepadaBlock($xml);

        // Simpan kembali
        $zip2 = new \ZipArchive();
        if ($zip2->open($dst) === true) {
            $zip2->addFromString('word/document.xml', $xml);
            $zip2->close();
            $this->info('Placeholder template created: ' . $dst);
        } else {
            $this->error('Cannot save: ' . $dst);
        }
    }

    /**
     * Ganti blok daftar tim sidang di bagian "Kepada Yth." dengan {kepada}.
     *
     * PENTING: Paragraf yang mengandung <w:sectPr> (section properties) menyimpan
     * referensi ke header/footer dokumen. Kita harus mengekstrak dan mempertahankan
     * sectPr tersebut agar header/footer tidak hilang.
     */
    private function replaceKepadaBlock(string $xml): string
    {
        // Pecah XML menjadi array paragraf berdasarkan </w:p>
        $parts = preg_split('/(<\/w:p>)/', $xml, -1, PREG_SPLIT_DELIM_CAPTURE);

        $paragraphs = [];
        for ($i = 0; $i < count($parts); $i += 2) {
            $p = $parts[$i] . (isset($parts[$i + 1]) ? $parts[$i + 1] : '');
            if (trim($p) !== '') {
                $paragraphs[] = $p;
            }
        }

        // Temukan paragraf "Kepada" sebagai penanda awal pencarian
        $kepadaFound   = false;
        $startIdx      = -1;
        $endIdx        = -1;

        for ($i = 0; $i < count($paragraphs); $i++) {
            $p = $paragraphs[$i];

            if (!$kepadaFound && strpos($p, 'Kepada') !== false) {
                $kepadaFound = true;
                continue;
            }

            if (!$kepadaFound) {
                continue;
            }

            $isListNumId2  = strpos($p, 'ListParagraph') !== false
                          && preg_match('/<w:numId\s+w:val="2"/', $p);
            $hasSectPr     = strpos($p, '<w:sectPr') !== false;
            $hasColBreak   = strpos($p, 'w:type="column"') !== false;
            $isKppsText    = strpos($p, 'Anggota') !== false && strpos($p, 'KPPs') !== false;

            if ($isListNumId2) {
                if ($startIdx === -1) {
                    $startIdx = $i;
                }
                $endIdx = $i;
            } elseif ($startIdx !== -1 && ($hasSectPr || $hasColBreak || $isKppsText)) {
                // Paragraf perantara di dalam blok â€” masukkan ke range
                $endIdx = $i;
            } elseif ($startIdx !== -1) {
                // Sudah keluar dari blok list
                break;
            }
        }

        if ($startIdx === -1) {
            $this->warn('  [undangan kemajuan] Blok daftar kepada tidak ditemukan, template tidak diubah.');
            return $xml;
        }

        // -------------------------------------------------------
        // SELAMATKAN sectPr dari paragraf yang akan dihapus
        // sectPr berisi headerReference & footerReference yang
        // WAJIB ada agar header/footer dokumen tidak hilang
        // -------------------------------------------------------
        $savedSectPr = '';
        for ($i = $startIdx; $i <= $endIdx; $i++) {
            if (preg_match('/<w:sectPr\b.*?<\/w:sectPr>/s', $paragraphs[$i], $m)) {
                $savedSectPr = $m[0];
                break; // ambil sectPr pertama yang ditemukan
            }
        }

        // Paragraf pengganti {kepada}
        $kepadaP = '<w:p><w:r><w:t>{kepada}</w:t></w:r></w:p>';

        // Jika ada sectPr yang diselamatkan, bungkus dalam paragraf kosong
        // agar referensi header/footer tetap valid
        $sectPrP = '';
        if ($savedSectPr !== '') {
            $sectPrP = '<w:p><w:pPr>' . $savedSectPr . '</w:pPr></w:p>';
        }

        // Rekonstruksi XML: ganti paragraf startIdx..endIdx
        $before = implode('', array_slice($paragraphs, 0, $startIdx));
        $after  = implode('', array_slice($paragraphs, $endIdx + 1));

        return $before . $kepadaP . $sectPrP . $after;
    }


    /**
     * Ganti semua placeholder $(xxx) â†’ ${xxx} di XML Word dengan fuzzy matching
     * yang toleran terhadap XML tags yang menyela di antara karakter teks.
     */
    private function fuzzyReplaceAll(string $xml, array $replacements): string
    {
        foreach ($replacements as $search => $replace) {
            $chars = preg_split('//u', $search, -1, PREG_SPLIT_NO_EMPTY);
            $regex = '';
            foreach ($chars as $char) {
                if ($char === ' ') {
                    $regex .= '(?:\s|<[^>]+>)*';
                } else {
                    $regex .= preg_quote($char, '/') . '(?:<[^>]+>)*';
                }
            }
            $regex = '/' . $regex . '/ui';

            $xml = preg_replace_callback($regex, function ($matches) use ($replace) {
                $match = $matches[0];
                $first = true;
                $replaced = preg_replace_callback('/>([^<]+)</', function ($m) use (&$first, $replace) {
                    if ($first) {
                        $first = false;
                        return '>' . $replace . '<';
                    }
                    return '><';
                }, '>' . $match . '<');
                return substr($replaced, 1, -1);
            }, $xml);
        }

        return $xml;
    }

    /**
     * Khusus Penilaian Sidang Tesis I & II prodi 222 (Lembar Penguji):
     * tabel kriteria memiliki kolom "Nilai Huruf" yang sel-selnya masih kosong
     * pada dokumen sumber. Sisipkan placeholder berulang ${indeks_penilaian}
     * tepat di sel kosong tersebut (satu per baris kriteria), sehingga saat
     * cetak tiap placeholder diganti indeks huruf hasil konversi nilai angka
     * kriteria yang bersangkutan.
     */
    private function fillS2Form222NilaiHurufSlots(string $xml): string
    {
        $result = preg_replace_callback('/<w:tbl\b[^>]*>.*?<\/w:tbl>/us', function ($m) {
            $tbl = $m[0];

            // Hanya proses tabel kriteria yang dimaksud.
            $plain = html_entity_decode(strip_tags($tbl), ENT_QUOTES, 'UTF-8');
            $plain = preg_replace('/\s+/', ' ', $plain);
            if (stripos($plain, 'Nilai Huruf') === false || stripos($plain, 'Nilai Angka') === false) {
                return $tbl;
            }

            if (!preg_match_all('/<w:tr\b[^>]*>.*?<\/w:tr>/us', $tbl, $rm)) {
                return $tbl;
            }

            $newTbl = $tbl;
            foreach ($rm[0] as $row) {
                // Baris kriteria dikenali dari placeholder ${nama_penilaian} di sel pertama.
                if (strpos($row, '${nama_penilaian}') === false) {
                    continue;
                }

                $cellIdx = 0;
                $newRow = preg_replace_callback('/<w:tc\b[^>]*>.*?<\/w:tc>/us', function ($cm) use (&$cellIdx) {
                    $cellIdx++;
                    if ($cellIdx !== 2) {
                        return $cm[0];
                    }
                    // Jangan timpa apabila sel ternyata sudah berisi text node.
                    if (preg_match('/<w:t(?:\s|>)/', $cm[0])) {
                        return $cm[0];
                    }
                    // Sisipkan run placeholder sebelum penutup paragraf terakhir di sel.
                    $pos = strrpos($cm[0], '</w:p>');
                    if ($pos === false) {
                        return $cm[0];
                    }
                    $run = '<w:r><w:rPr><w:color w:val="202429"/><w:sz w:val="20"/></w:rPr>'
                         . '<w:t>${indeks_penilaian}</w:t></w:r>';
                    return substr($cm[0], 0, $pos) . $run . substr($cm[0], $pos);
                }, $row);

                if ($newRow !== null && $newRow !== $row) {
                    $newTbl = str_replace($row, $newRow, $newTbl);
                }
            }

            return $newTbl;
        }, $xml);

        return $result === null ? $xml : $result;
    }

    /**
     * Khusus BA Sidang Akhir: ubah 2 placeholder ${signature} yang identik
     * menjadi placeholder BEDA agar saat cetak bisa diisi tanda tangan
     * orang yang berbeda (kiri = kaprodi, kanan = ketua sidang).
     *
     * Urutan kemunculan di dokumen: slot kiri (Kaprodi) dulu, slot kanan (Ketua Sidang) kedua.
     */
    private function distinguishBaSidangSignatures(string $xml): string
    {
        $count = 0;
        $xml = preg_replace_callback('/\$\{signature\}/', function ($m) use (&$count) {
            $count++;
            return $count === 1 ? '${signature_kaprodi}' : '${signature_ketua_sidang}';
        }, $xml, 2);

        return $xml;
    }

    /**
     * Ganti pola titik-ttitik (........, ................., dll)
     * yang menjadi placeholder tanda tangan di tabel
     * dengan ${signature}.
     *
     * Pola yang diganti:
     * - ........ (8 titik) - signature penguji biasa
     * - ................. (15 titik) - signature penguji tambahan
     * - .......... (10 titik) - signature penguji
     * - ........... (11 titik) - signature penguji
     */
    /**
     * BA Tesis I 223 (Teknik Geofisika): normalisasi token ${nama_*} pada tabel
     * "Tim Penilai" agar tiap baris memakai token sesuai perannya:
     *   (Pembimbing) → nama_pembimbing_i, (Ko-Pembimbing 1) → nama_pembimbing_ii,
     *   (Ko-Pembimbing 2) → nama_pembimbing_iii, (Ketua Sidang) → nama_ketua_sidang,
     *   (Penguji 1) → nama_penguji_i, (Penguji 2) → nama_penguji_ii.
     *
     *sequenceReplacements generik bersifat case/space-insensitive sehingga bisa
     * menimpa dua marker "( Nama tim sidang )" sekaligus. Method ini memperbaiki
     * hasil akhir dengan mencocokkan label peran di tiap baris tabel.
     */
    private function fixBa223TimPenilaiTokens(string $xml): string
    {
        $roleToken = [
            'Pembimbing'      => 'nama_pembimbing_i',
            'Ko-Pembimbing 1' => 'nama_pembimbing_ii',
            'Ko-Pembimbing 2' => 'nama_pembimbing_iii',
            'Ketua Sidang'    => 'nama_ketua_sidang',
            'Penguji 1'       => 'nama_penguji_i',
            'Penguji 2'       => 'nama_penguji_ii',
        ];

        // Split per baris tabel (<w:tr> ... </w:tr>)
        return preg_replace_callback('/<w:tr\b[^>]*>.*?<\/w:tr>/us', function ($m) use ($roleToken) {
            $row = $m[0];
            // Teks polos baris (tanpa tag), untuk mendeteksi label peran
            $plain = html_entity_decode(strip_tags($row), ENT_QUOTES, 'UTF-8');
            $plain = preg_replace('/\s+/', ' ', $plain);

            foreach ($roleToken as $label => $token) {
                if (strpos($plain, '(' . $label . ')') !== false) {
                    // Ganti token nama apa pun di baris ini dengan token sesuai peran
                    $row = preg_replace(
                        '/\$\{nama_(?:pembimbing_(?:i|ii|iii)|ketua_sidang|penguji_(?:i|ii))\}/',
                        '${' . $token . '}',
                        $row
                    );
                    break;
                }
            }
            return $row;
        }, $xml);
    }

    /**
     * BA Tesis I 223: beberapa field di source .docx berupa teks literal / sel kosong
     * yang tidak terkonversi oleh replacements biasa. Perbaiki di sini:
     *  - "nama mhs)"  -> ${nama_mhs}   (teks pada baris "Nama :")
     *  - "(nim)"      -> ${nim}        (baris "NIM :")
     *  - "(Nama penilai)" -> ${nama_penilai}
     *  - ": ______________" (Predikat) -> ": ${predikat}"
     *  - sel kosong Nilai Akhir Rata-Rata (NA) -> ${nilai_akhir_rata_rata}
     *  - sel kosong Indeks Nilai -> ${nilai_akhir_indeks}
     */
    private function fixBa223LiteralFields(string $xml): string
    {
        // 1. "nama mhs)" (+= sisa kurung) -> placeholder. Source memecah "(" dan "nama mhs)".
        $xml = str_replace('>nama mhs)<', '>${nama_mhs}<', $xml);
        $xml = str_replace('>nama mhs<', '>${nama_mhs}<', $xml);

        // 2. "(nim)" pada baris NIM: run "(" + "nim" + ")"
        $xml = str_replace('>nim<', '>${nim}<', $xml);

        // 3. "(Nama penilai)" pada blok tanda tangan Pembimbing (hapus kurung sisa)
        $xml = str_replace('>Nama penilai<', '>${nama_penilai}<', $xml);
        $xml = str_replace('(${nama_penilai})', '${nama_penilai}', $xml);
        // Kurung "(" / ")" berada di run terpisah: <w:t>(</w:t>...<w:t>${nama_penilai}</w:t>...<w:t>)</w:t>
        $xml = preg_replace(
            '/<w:t[^>]*>\(<\/w:t>((?:(?!<w:t[^>]*>\)\s*<\/w:t>).)*?<w:t[^>]*>\$\{nama_penilai\}<\/w:t>)((?:(?!<w:t[^>]*>\)\s*<\/w:t>).)*?)<w:t[^>]*>\)\s*<\/w:t>/us',
            '$1$2',
            $xml,
            1
        );

        // 4. Predikat: ": ______________" -> ": ${predikat}"
        $xml = str_replace(': ______________', ': ${predikat}', $xml);

        // 5 & 6. Sel kosong NA / Indeks pada template yang memilikinya.
        // Dipetakan per label baris (bukan paraId, yang bisa berubah saat source disimpan ulang).
        $xml = $this->fillBa223EmptyNaIndeksCells($xml);

        return $xml;
    }

    /**
     * Isi sel nilai kosong pada baris "Nilai Akhir Rata-Rata (NA)" / "Indeks Nilai".
     * Aman dipanggil pada template yang tidak punya baris tersebut (mis. BA Tesis I 223
     * versi terbaru yang hanya memuat blok "Berdasarkan nilai yang diperoleh").
     */
    private function fillBa223EmptyNaIndeksCells(string $xml): string
    {
        $labels = [
            'Nilai Akhir Rata-Rata' => '${nilai_akhir_rata_rata}',
            'Indeks Nilai'          => '${nilai_akhir_indeks}',
        ];

        return preg_replace_callback('/<w:tr\b[^>]*>.*?<\/w:tr>/us', function ($m) use ($labels) {
            $row = $m[0];
            $plain = html_entity_decode(strip_tags($row), ENT_QUOTES, 'UTF-8');
            $plain = preg_replace('/\s+/', ' ', $plain);
            $placeholder = null;
            foreach ($labels as $label => $token) {
                if (stripos($plain, $label) !== false) {
                    $placeholder = $token;
                    break;
                }
            }
            if ($placeholder === null || !preg_match_all('/<w:tc\b[^>]*>.*?<\/w:tc>/us', $row, $cm)) {
                return $row;
            }
            // Kolom nilai = cell ketiga (indeks 2).
            if (!isset($cm[0][2]) || preg_match('/<w:t(?:\s|>)/', $cm[0][2])) {
                return $row;
            }
            $cell = $cm[0][2];
            $pos = strrpos($cell, '</w:p>');
            if ($pos === false) {
                return $row;
            }
            $run = '<w:r><w:t>' . $placeholder . '</w:t></w:r>';
            $newCell = substr($cell, 0, $pos) . $run . substr($cell, $pos);

            return str_replace($cell, $newCell, $row);
        }, $xml) ?? $xml;
    }

    private function replaceSignatureDots(string $xml): string
    {
        // Ganti rangkaian titik-titik/ellipsis (pendek atau panjang) di kolom tanda tangan
        // dengan ${signature}. Template BA/SK umumnya memakai titik-titik sebagai slot ttd.
        $xml = preg_replace_callback('/(<w:t[^>]*>)[\x{002E}\x{2026}]{3,}(<\/w:t>)/u', function ($matches) {
            return $matches[1] . '${signature}' . $matches[2];
        }, $xml);

        return $xml;
    }

    /**
     * Khusus BA Sidang Akhir: konversi titik-titik pada kolom "Tanda Tangan"
     * di tabel Tim Penguji (kolom sel berlebar 2070) menjadi ${signature} per baris.
     * Hanya sel berlebar 2070 yang diubah, sehingga:
     *  - sel kurung NAMA penguji baris 5-6 (lebar 4084) tetap titik-titik,
     *    dipakai nanti oleh fillSidangListNameCell();
     *  - kolom keterangan (lebar 4457) tidak ikut terubah.
     */
    private function replaceBaSidangRowSignatures(string $xml): string
    {
        return preg_replace_callback('/<w:tc>(.*?)<\/w:tc>/s', function ($matches) {
            $cell = $matches[0];

            // Identifikasi sel kolom signature pada tabel Tim Penguji:
            // tcPr memuat <w:tcW w:w="2070"
            if (strpos($cell, '<w:tcW w:w="2070"') === false) {
                return $cell;
            }

            // Ganti konten titik-titik (3+ karakter, U+002E/U+2026) dalam <w:t>.
            return preg_replace_callback('/(<w:t[^>]*>)[\x{002E}\x{2026}]{3,}(<\/w:t>)/u', function ($m) {
                return $m[1] . '${signature}' . $m[2];
            }, $cell);
        }, $xml);
    }

    /**
     * Khusus BA Sidang Akhir: konversi strip pada 4 baris "Capaian akademik"
     * (IP, jurnal Q1, bereputasi-1, bereputasi-2) menjadi placeholder per baris.
     * Strip bisa terpecah antar-run (mis. "-" + "--"), sehingga digabung:
     * run strip pertama dalam satu grup diisi placeholder, run lanjutan dikosongkan.
     */
    private function replaceBaSidangCapaian(string $xml): string
    {
        $capStart = strpos($xml, 'Capaian');
        if ($capStart === false) {
            return $xml;
        }
        $capEnd = strpos($xml, 'Penguji/', $capStart);
        if ($capEnd === false) {
            $capEnd = strlen($xml);
        }

        $section = substr($xml, $capStart, $capEnd - $capStart);

        $placeholders = [
            '${ip}',
            '${jml_jurnal_q1}',
            '${jml_jurnal_bereputasi1}',
            '${jml_jurnal_bereputasi2}',
        ];
        $idx = 0;
        $inGroup = false;

        $section = preg_replace_callback(
            '/(<w:t[^>]*>)([^<]*)(<\/w:t>)/u',
            function ($m) use ($placeholders, &$idx, &$inGroup) {
                $content = $m[2];
                $isDash = preg_match('/^\s*[\x{002D}]+\s*$/u', $content);
                if (!$isDash) {
                    $inGroup = false;
                    return $m[0];
                }
                if ($inGroup) {
                    return $m[1] . '' . $m[3];
                }
                $inGroup = true;
                if ($idx < count($placeholders)) {
                    return $m[1] . $placeholders[$idx++] . $m[3];
                }
                return $m[0];
            },
            $section
        );

        return substr_replace($xml, $section, $capStart, $capEnd - $capStart);
    }

    /**
     * Khusus BA Sidang Akhir: pembeda baris kotak keputusan kelulusan.
     * SOURCE memakai ${kotak_lulus} di 3 baris (LULUS / dan Rekomendasi
     * Yudisium / Tidak Lulus). Di sini placeholder di-rename per baris agar
     * saat cetak hanya kotak yang sesuai yang dicentang:
     *   - baris "LULUS Sidang Doktor"      -> ${kotak_lulus}
     *   - baris "dan Rekomendasi Yudisium" -> ${kotak_yudisium}
     *   - baris "Tidak Lulus Sidang"       -> ${kotak_tidak_lulus}
     * Placeholder ${kotak_lulus} yang terpecah antar-run (${ ... kotak_lulus
     * ... } karena <w:proofErr> di tengah) dirapikan menjadi satu run.
     * Titik-titik pada baris "dan Rekomendasi Yudisium: â€¦â€¦â€¦â€¦" diganti
     * ${rekomendasi_yudisium} agar diisi dari DB saat cetak.
     */
    private function replaceBaSidangLulusBox(string $xml): string
    {
        // Rapikan placeholder terpecah antar-run pada seluruh dokumen lebih dulu:
        // <w:t>${</w:t> ... <w:t>kotak_lulus</w:t> ... <w:t>}</w:t> -> kabungkan
        // bagian "${" dan "}" agar menjadi satu run berisi ${kotak_lulus}.
        $xml = $this->mergeSplitKotakLulus($xml);

        // Rapikan placeholder ${nilai_rata2} yang terpecah antar-run
        $xml = $this->mergeSplitNilaiRata2($xml);

        // Rename placeholder per baris (hanya paragraf yang memuat kata kunci).
        $variants = [
            '${kotak_yudisium}'    => ['Rekomendasi'],
            '${kotak_tidak_lulus}' => ['Tidak Lulus Sidang'],
        ];
        foreach ($variants as $placeholder => $keywords) {
            $xml = preg_replace_callback(
                '/<w:p\b[^>]*>.*?<\/w:p>/s',
                function ($m) use ($keywords, $placeholder) {
                    $p = $m[0];
                    // Strip XML tags untuk pencarian kata kunci yang mungkin
                    // terpecah antar-run (contoh: "Tidak Lulus" di run 1,
                    // "Sidang" di run 2).
                    $plainText = strip_tags($p);
                    foreach ($keywords as $kw) {
                        if (strpos($plainText, $kw) !== false) {
                            $p = preg_replace(
                                '/(<w:t[^>]*>)\$\{kotak_lulus\}(<\/w:t>)/',
                                '$1' . $placeholder . '$2',
                                $p,
                                1
                            );
                            break;
                        }
                    }
                    return $p;
                },
                $xml
            );
        }

        // Ganti titik-titik pada baris "dan Rekomendasi Yudisium: â€¦â€¦â€¦â€¦"
        // menjadi placeholder ${rekomendasi_yudisium}, agar saat cetak diisi
        // dari kolom REKOMENDASI_YUDISIUM di t_ajuan_sidang. Dots bisa berupa
        // U+002E (.) berulang atau U+2026 (â€¦) berulang di akhir w:t.
        $xml = preg_replace_callback(
            '/<w:p\b[^>]*>.*?<\/w:p>/s',
            function ($m) {
                $p = $m[0];
                if (strpos($p, 'Rekomendasi Yudisium') === false) {
                    return $p;
                }
                return preg_replace(
                    '/(<w:t[^>]*>)([^<]*?)[\x{002E}\x{2026}]{3,}(<\/w:t>)/u',
                    '$1$2${rekomendasi_yudisium}$3',
                    $p,
                    1
                );
            },
            $xml
        );

        // Perbarui komentar fungsi agar mencakup placeholder rekomendasi.
        return $xml;
    }

    /**
     * Gabungkan placeholder kotak_lulus yang terpecah antar-run.
     * Word bisa menyisipkan <w:proofErr> di tengah teks sehingga w:t menjadi
     * berturut-turut: "${" | "kotak_lulus" | "}". Semua bagian digabung ke
     * run pertama menjadi "${kotak_lulus}", sisanya dikosongkan.
     */
    private function mergeSplitKotakLulus(string $xml): string
    {
        return preg_replace_callback(
            '/(<w:t[^>]*>)\$\{(<\/w:t>)(.*?)(<w:r\b[^>]*><w:rPr>.*?<\/w:rPr><w:t[^>]*>)kotak_lulus(<\/w:t>)(.*?)(<w:r\b[^>]*><w:rPr>.*?<\/w:rPr><w:t[^>]*>)\}(<\/w:t>)/s',
            function ($m) {
                return $m[1] . '${kotak_lulus}' . $m[2] . $m[3]
                    . $m[4] . '' . $m[5] . $m[6] . $m[7] . '' . $m[8];
            },
            $xml,
            1
        );
    }

    /**
     * Rapikan placeholder ${nilai_rata2} yang terpecah antar-run karena
     * <w:proofErr> atau pemisahan <w:r> di tengah teks.
     * Pola: "${" | "nilai_rata" | "2}" -> "${nilai_rata2}"
     */
    private function mergeSplitNilaiRata2(string $xml): string
    {
        return preg_replace_callback(
            '/(<w:t[^>]*>)\$\{(<\/w:t>)(.*?)(<w:r\b[^>]*><w:rPr>.*?<\/w:rPr><w:t[^>]*>)nilai_rata(<\/w:t>)(.*?)(<w:r\b[^>]*><w:rPr>.*?<\/w:rPr><w:t[^>]*>)2\}(<\/w:t>)/s',
            function ($m) {
                return $m[1] . '${nilai_rata2}' . $m[2] . $m[3]
                    . $m[4] . '' . $m[5] . $m[6] . $m[7] . '' . $m[8];
            },
            $xml,
            1
        );
    }

    /**
     * Khusus BA SK IV: rapikan baris 4-5 tabel "Tim Penguji/Penilai".
     * Saat ini dikembalikan apa adanya (label & signature dipertahankan).
     */
    private function fixSk4PengujiRows(string $xml): string
    {
        return $xml;
    }

    /**
     * Khusus PED Ketua Sidang: isi slot "(asal instansi)" secara berurutan
     * sesuai urutan di dokumen (3 pembimbing, lalu 3 penguji).
     */
    private function replaceAsalInstansiSlots(string $xml): string
    {
        $slots = [
            '${instansi_ketua_pembimbing}',
            '${instansi_pembimbing_i}',
            '${instansi_pembimbing_ii}',
            '${instansi_penguji_i}',
            '${instansi_penguji_ii}',
            '${instansi_penguji_iii}',
        ];

        foreach ($slots as $slot) {
            $xml = $this->fuzzyReplaceOnce($xml, '(asal instansi)', $slot);
        }

        // Sisa (mis. template ditambah baris) diberi placeholder generik.
        return $this->fuzzyReplaceAll($xml, ['(asal instansi)' => '${instansi}']);
    }

    /**
     * Ganti SATU occurrence teks yang mungkin terpecah antar <w:r> di XML Word.
     */
    private function fuzzyReplaceOnce(string $xml, string $search, string $replace): string
    {
        $chars = preg_split('//u', $search, -1, PREG_SPLIT_NO_EMPTY);
        $regex = '';
        foreach ($chars as $char) {
            $regex .= ($char === ' ')
                ? '(?:\s|<[^>]+>)*?'
                : preg_quote($char, '/') . '(?:\s|<[^>]+>)*?';
        }

        $out = preg_replace_callback('/' . $regex . '/ui', function ($matches) use ($replace) {
            $match = $matches[0];
            $first = true;
            $replaced = preg_replace_callback('/>([^<]+)</', function ($m) use (&$first, $replace) {
                if ($first) {
                    $first = false;
                    return '>' . $replace . '<';
                }
                return '><';
            }, '>' . $match . '<');
            return substr($replaced, 1, -1);
        }, $xml, 1);

        return $out ?? $xml;
    }

    /**
     * Ganti SATU occurrence teks, tetapi hanya di dalam paragraf (<w:p>) yang
     * teksnya cocok dengan $paragraphPattern. Dipakai untuk marker yang sama
     * muncul beberapa kali dengan makna berbeda (mis. "(catatan)" per pembimbing).
     */
    private function fuzzyReplaceInParagraph(string $xml, string $paragraphPattern, string $search, string $replace): string
    {
        $result = preg_replace_callback('/<w:p\b[^>]*>.*?<\/w:p>/s', function ($m) use ($paragraphPattern, $search, $replace) {
            $paragraph = $m[0];
            $plain = preg_replace('/<[^>]+>/', '', $paragraph);
            if (!preg_match($paragraphPattern, $plain)) {
                return $paragraph;
            }
            return $this->fuzzyReplaceOnce($paragraph, $search, $replace);
        }, $xml);

        return $result ?? $xml;
    }

    /**
     * Isi sel kosong pada kolomNilai tabel "Komponen Penilaian" dengan token berurutan.
     * Dipakai template yang tidak memakai marker "(Nilai)" di sel-selnya
     * (mis. BA Penilaian Tesis 2 MK kode prodi 221).
     */
    private function fillEmptyNilaiCells(string $xml, array $tokens): string
    {
        $idx = 0;
        $result = preg_replace_callback('/<w:tbl\b[^>]*>.*?<\/w:tbl>/us', function ($m) use ($tokens, &$idx) {
            $tbl = $m[0];
            $plain = html_entity_decode(strip_tags($tbl), ENT_QUOTES, 'UTF-8');
            $plain = preg_replace('/\s+/', ' ', $plain);
            if (stripos($plain, 'Komponen Penilaian') === false) {
                return $tbl;
            }
            if (!preg_match_all('/<w:tr\b[^>]*>.*?<\/w:tr>/us', $tbl, $rm)) {
                return $tbl;
            }

            $newTbl = $tbl;
            foreach ($rm[0] as $row) {
                if (!preg_match_all('/<w:tc\b[^>]*>.*?<\/w:tc>/us', $row, $cm)) {
                    continue;
                }
                // Kolom nilai adalah cell ketiga (indeks 2).
                if (!isset($cm[0][2]) || !array_key_exists($idx, $tokens)) {
                    continue;
                }
                $cell = $cm[0][2];
                // Jangan timpa sel yang sudah berisi text node.
                if (preg_match('/<w:t(?:\s|>)/', $cell)) {
                    continue;
                }

                $run = '<w:r><w:rPr><w:color w:val="202429"/><w:sz w:val="20"/></w:rPr>'
                     . '<w:t>' . $tokens[$idx] . '</w:t></w:r>';
                $pos = strrpos($cell, '</w:p>');
                if ($pos !== false) {
                    $newCell = substr($cell, 0, $pos) . $run . substr($cell, $pos);
                } else {
                    $newCell = str_replace('</w:tc>', '<w:p>' . $run . '</w:p></w:tc>', $cell);
                }

                $newTbl = str_replace($row, str_replace($cell, $newCell, $row), $newTbl);
                $idx++;
            }
            return $newTbl;
        }, $xml);

        return $result ?? $xml;
    }

    /**
     * Ganti marker berulang dengan token berbeda sesuai urutan kemunculan.
     * Contoh: "(Nilai)" x6 -> ${nilai_1} ... ${nilai_6}.
     */
    private function fuzzyReplaceSequential(string $xml, string $search, array $tokens): string
    {
        foreach ($tokens as $token) {
            $before = $xml;
            $xml = $this->fuzzyReplaceOnce($xml, $search, $token);
            if ($xml === $before) {
                break; // marker sudah habis
            }
        }

        return $xml;
    }

    /**
     * Daftar Hadir S1: sisipkan ${ttd_tim_1}..${ttd_tim_6} pada kolom "Tanda Tangan"
     * (sel ke-4, indeks 3) di baris 1..6 tabel peserta hadir bila sel masih kosong.
     */
    private function fillDaftarHadirS1RowSignatures(string $xml): string
    {
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = true;
        if (!@$dom->loadXML($xml)) {
            return $xml;
        }
        $wNs = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', $wNs);

        $tbl = $xp->query('//w:body/w:tbl[1]')->item(0);
        if (!$tbl) {
            return $xml;
        }
        $rows = $xp->query('./w:tr', $tbl);
        for ($i = 1; $i <= 6; $i++) {
            $tr = $rows->item($i);
            if (!$tr) {
                continue;
            }
            $cells = $xp->query('./w:tc', $tr);
            $tc = $cells->item(3);
            if (!$tc || trim($tc->textContent) !== '') {
                continue;
            }
            $p = $xp->query('./w:p', $tc)->item(0);
            if (!$p) {
                $p = $dom->createElementNS($wNs, 'w:p');
                $tc->appendChild($p);
            }
            $r = $dom->createElementNS($wNs, 'w:r');
            $t = $dom->createElementNS($wNs, 'w:t', '${ttd_tim_' . $i . '}');
            $r->appendChild($t);
            $p->appendChild($r);
        }

        return $dom->saveXML() ?: $xml;
    }

    /**
     * BA TA 1 Prodi 122: sisipkan ${ttd_penilai_1}..${ttd_penilai_3} setelah angka
     * "1.", "2.", "3." pada kolom "Tanda Tangan" (sel ke-3, indeks 2) tabel Tim Penguji.
     */
    private function fillBa122Ta1TableSignatures(string $xml): string
    {
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = true;
        if (!@$dom->loadXML($xml)) {
            return $xml;
        }
        $wNs = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', $wNs);

        $tbl = $xp->query('//w:body/w:tbl[1]')->item(0);
        if (!$tbl) {
            return $xml;
        }
        $rows = $xp->query('./w:tr', $tbl);
        for ($i = 1; $i <= 3; $i++) {
            $tr = $rows->item($i);
            if (!$tr) {
                continue;
            }
            $cells = $xp->query('./w:tc', $tr);
            $tc = $cells->item(2);
            if (!$tc || str_contains($tc->textContent, '${ttd_penilai_')) {
                continue;
            }
            $paras = $xp->query('./w:p', $tc);
            $targetP = $paras->item($paras->length - 1) ?: null;
            if (!$targetP) {
                $targetP = $dom->createElementNS($wNs, 'w:p');
                $tc->appendChild($targetP);
            }
            $r = $dom->createElementNS($wNs, 'w:r');
            $t = $dom->createElementNS($wNs, 'w:t');
            $t->setAttribute('xml:space', 'preserve');
            $t->appendChild($dom->createTextNode(' ${ttd_penilai_' . $i . '}'));
            $r->appendChild($t);
            $targetP->appendChild($r);
        }

        return $dom->saveXML() ?: $xml;
    }

    /**
     * BA Sidang TA 2 Prodi 122: sisipkan placeholder tanda tangan pada
     * tabel Tim Penguji (${ttd_1}..${ttd_6}), Ketua Sidang BA (${ttd_ketua_ba}),
     * tabel Daftar Hadir (${dh_ttd_1}..${dh_ttd_6}), dan Ketua Sidang DH (${dh_ttd_ketua}).
     */
    private function fillBa122Ta2Signatures(string $xml): string
    {
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = true;
        if (!@$dom->loadXML($xml)) {
            return $xml;
        }
        $wNs = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', $wNs);

        $setCellToken = function (\DOMElement $tc, string $token) use ($dom, $xp, $wNs): void {
            $p = $xp->query('./w:p', $tc)->item(0);
            if (!$p) {
                $p = $dom->createElementNS($wNs, 'w:p');
                $tc->appendChild($p);
            }
            foreach (iterator_to_array($xp->query('./w:r', $p)) as $oldR) {
                $p->removeChild($oldR);
            }
            $r = $dom->createElementNS($wNs, 'w:r');
            $t = $dom->createElementNS($wNs, 'w:t', $token);
            $r->appendChild($t);
            $p->appendChild($r);
        };

        $tables = $xp->query('//w:body/w:tbl');
        // Tabel 0: Tim Penguji (baris 2..7, sel terakhir = Tanda Tangan)
        if ($tables->length > 0) {
            $rows0 = $xp->query('./w:tr', $tables->item(0));
            for ($i = 1; $i <= 6; $i++) {
                $tr = $rows0->item($i + 1);
                if (!$tr) {
                    continue;
                }
                $cells = $xp->query('./w:tc', $tr);
                $tc = $cells->item($cells->length - 1);
                if ($tc instanceof \DOMElement) {
                    $setCellToken($tc, '${ttd_' . $i . '}');
                }
            }
        }

        // Paragraf kosong sebelum ${nama_ketua_sidang} di BA halaman 1 -> ${ttd_ketua_ba}
        $bodyParas = $xp->query('//w:body/w:p');
        for ($pi = 1; $pi < $bodyParas->length; $pi++) {
            $p = $bodyParas->item($pi);
            if (str_contains($p->textContent, '${nama_ketua_sidang}')) {
                $prevP = $bodyParas->item($pi - 1);
                if ($prevP instanceof \DOMElement && trim($prevP->textContent) === '') {
                    $r = $dom->createElementNS($wNs, 'w:r');
                    $r->appendChild($dom->createElementNS($wNs, 'w:t', '${ttd_ketua_ba}'));
                    $prevP->appendChild($r);
                }
                break;
            }
        }

        // Tabel 2 (Daftar Hadir): baris 1..6 sel ke-4 (${dh_ttd_1}..${dh_ttd_6}) & baris 8 (${dh_ttd_ketua})
        if ($tables->length > 2) {
            $rows2 = $xp->query('./w:tr', $tables->item(2));
            for ($i = 1; $i <= 6; $i++) {
                $tr = $rows2->item($i);
                if (!$tr) {
                    continue;
                }
                $cells = $xp->query('./w:tc', $tr);
                $tc = $cells->item(3);
                if ($tc instanceof \DOMElement) {
                    $setCellToken($tc, '${dh_ttd_' . $i . '}');
                }
            }
            $trKetua = $rows2->item(8);
            if ($trKetua) {
                $cellsK = $xp->query('./w:tc', $trKetua);
                $tcK = $cellsK->item($cellsK->length - 1);
                if ($tcK instanceof \DOMElement) {
                    $setCellToken($tcK, '${dh_ttd_ketua}');
                }
            }
        }

        return $dom->saveXML() ?: $xml;
    }

    /**
     * Form Penilaian Publikasi TA 2 Prodi 125: pusatkan paragraf di dalam kotak
     * centang ${cek_makalah_1}..${cek_makalah_6} agar tanda centang berada di tengah kotak.
     */
    private function centerPublikasi125CekCells(string $xml): string
    {
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = true;
        if (!@$dom->loadXML($xml)) {
            return $xml;
        }
        $wNs = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', $wNs);

        foreach ($xp->query('//w:tc/w:p') as $p) {
            if (!str_contains($p->textContent, '${cek_makalah_')) {
                continue;
            }
            $pPr = $xp->query('./w:pPr', $p)->item(0);
            if (!$pPr instanceof \DOMElement) {
                $pPr = $dom->createElementNS($wNs, 'w:pPr');
                $p->insertBefore($pPr, $p->firstChild);
            }
            $sp = $xp->query('./w:spacing', $pPr)->item(0);
            if (!$sp instanceof \DOMElement) {
                $sp = $dom->createElementNS($wNs, 'w:spacing');
                $pPr->appendChild($sp);
            }
            $sp->setAttributeNS($wNs, 'w:before', '0');
            $sp->setAttributeNS($wNs, 'w:after', '0');

            $jc = $xp->query('./w:jc', $pPr)->item(0);
            if (!$jc instanceof \DOMElement) {
                $jc = $dom->createElementNS($wNs, 'w:jc');
                $pPr->appendChild($jc);
            }
            $jc->setAttributeNS($wNs, 'w:val', 'center');
        }

        return $dom->saveXML() ?: $xml;
    }

    /**
     * BA Tesis I & II Prodi 226: 5 slot (ttd) di halaman 1 berada di text box
     * (masing-masing punya <mc:Choice> dan <mc:Fallback>). Ganti per blok
     * secara berurutan menjadi ${ttd_ketua_sidang}, ${ttd_pembimbing_i},
     * ${ttd_pembimbing_ii}, ${ttd_penguji_i}, ${ttd_penguji_ii}.
     */
    private function prepareBa226Signatures(string $xml): string
    {
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = true;
        $dom->formatOutput = false;
        if (!@$dom->loadXML($xml)) {
            return $xml;
        }
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xp->registerNamespace('mc', 'http://schemas.openxmlformats.org/markup-compatibility/2006');

        $tokens = [
            '${ttd_ketua_sidang}',
            '${ttd_pembimbing_i}',
            '${ttd_pembimbing_ii}',
            '${ttd_penguji_i}',
            '${ttd_penguji_ii}',
        ];
        $idx = 0;

        foreach ($xp->query('//mc:AlternateContent') as $ac) {
            if ($idx >= count($tokens)) {
                break;
            }
            $hasTtd = false;
            foreach ($xp->query('.//w:t', $ac) as $tNode) {
                if (str_contains($tNode->textContent, '(ttd)')) {
                    $hasTtd = true;
                    break;
                }
            }
            if (!$hasTtd) {
                continue;
            }
            $token = $tokens[$idx++];
            foreach ($xp->query('.//w:t', $ac) as $tNode) {
                if (str_contains($tNode->textContent, '(ttd)')) {
                    $tNode->nodeValue = str_replace('(ttd)', $token, $tNode->textContent);
                }
            }
        }

        // Sisa (ttd) di luar AlternateContent adalah slot TTD Ketua Program Studi (3 halaman)
        foreach ($xp->query('//w:t') as $tNode) {
            if (str_contains($tNode->textContent, '(ttd)')) {
                $tNode->nodeValue = str_replace('(ttd)', '${ttd_kaprodi}', $tNode->textContent);
            }
        }

        return $dom->saveXML() ?: $xml;
    }

    /**
     * Konversi 4 slot (ttd) di Form Penilaian Penelitian I-IV (PER 43 2026)
     * secara berurutan menjadi ${ttd_ketua_pembimbing}, ${ttd_pembimbing_i},
     * ${ttd_pembimbing_ii}, dan ${ttd_kaprodi}.
     */
    private function preparePenelitianSignatures(string $xml): string
    {
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = true;
        $dom->formatOutput = false;
        if (!@$dom->loadXML($xml)) {
            return $xml;
        }
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $tokens = [
            '${ttd_ketua_pembimbing}',
            '${ttd_pembimbing_i}',
            '${ttd_pembimbing_ii}',
            '${ttd_kaprodi}',
        ];
        $idx = 0;

        foreach ($xp->query('//w:p') as $pNode) {
            if ($idx >= count($tokens)) {
                break;
            }
            $tNodes = $xp->query('.//w:t', $pNode);
            $full = '';
            foreach ($tNodes as $tNode) {
                $full .= $tNode->textContent;
            }
            if (!str_contains($full, '(ttd)')) {
                continue;
            }
            $replaced = str_replace('(ttd)', $tokens[$idx++], $full);
            $first = true;
            foreach ($tNodes as $tNode) {
                if ($first) {
                    $tNode->nodeValue = $replaced;
                    $first = false;
                } else {
                    $tNode->nodeValue = '';
                }
            }
        }

        // Pada bagian Luaran Penelitian I-IV, pertahankan <w:numPr> asli agar format &
        // indentasi tidak berubah; hanya ganti titik-titik kemajuan menjadi ${kemajuan}.
        $inLuaran = false;
        $wNs = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
        foreach ($xp->query('//w:p') as $pNode) {
            $tNodes = $xp->query('.//w:t', $pNode);
            $full = '';
            foreach ($tNodes as $tNode) {
                $full .= $tNode->textContent;
            }
            if (stripos($full, 'Luaran Penelitian') !== false) {
                $inLuaran = true;
                continue;
            }
            if (!$inLuaran) {
                continue;
            }
            if (stripos($full, 'Penilaian terhadap Keaktifan') !== false || stripos($full, 'Hasil Penilaian') !== false) {
                break;
            }

            // Ganti <w:tab/> di dalam <w:r> pada "Kemajuan Penelitian <tab/>%" menjadi " ${kemajuan} "
            if (stripos($full, 'Kemajuan Penelitian') !== false) {
                $tabNode = $xp->query('./w:r/w:tab', $pNode)->item(0);
                if ($tabNode && $tabNode->parentNode) {
                    $kemEl = $dom->createElementNS($wNs, 'w:t', ' ${kemajuan} ');
                    $kemEl->setAttribute('xml:space', 'preserve');
                    $tabNode->parentNode->replaceChild($kemEl, $tabNode);
                }
            }

            // Penelitian IV: "Draft Diseliasi (………)%": ganti titik-titik dalam kurung menjadi ${kemajuan}
            if (str_contains($full, '………')) {
                foreach ($tNodes as $tNode) {
                    if (str_contains($tNode->nodeValue, '………')) {
                        $tNode->nodeValue = str_replace('………', '${kemajuan}', $tNode->nodeValue);
                    }
                }
            }
        }

        return $dom->saveXML() ?: $xml;
    }

    /**
     * Penyesuaian placeholder berurutan untuk template S3 PER 43 Sidang Doktor:
     * - penelaahan_form: 2 (parameter penilaian) pertama -> ${nama_penilaian_text}, 5 sisanya -> ${nama_penilaian}
     * - rekapitulasi_ba: 2 (nama penguji I) -> ${nama_penguji_i} & ${nama_penguji_ii},
     *   8 (ttd) -> 6 tim + kaprodi + ketua sidang, 2 (nip) -> ${nip_kaprodi} & ${nip_ketua_sidang}.
     */
    private function prepareSidangDoktorPer43(string $xml, string $mode): string
    {
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = true;
        $dom->formatOutput = false;
        if (!@$dom->loadXML($xml)) {
            return $xml;
        }
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $replaceTokenSeq = function (string $needle, array $tokens) use ($xp): void {
            $idx = 0;
            foreach ($xp->query('//w:p') as $pNode) {
                if ($idx >= count($tokens)) {
                    break;
                }
                $tNodes = $xp->query('.//w:t', $pNode);
                $full = '';
                foreach ($tNodes as $tNode) {
                    $full .= $tNode->textContent;
                }
                if (!str_contains($full, $needle)) {
                    continue;
                }
                $replaced = str_replace($needle, $tokens[$idx++], $full);
                $first = true;
                foreach ($tNodes as $tNode) {
                    if ($first) {
                        $tNode->nodeValue = $replaced;
                        $first = false;
                    } else {
                        $tNode->nodeValue = '';
                    }
                }
            }
        };

        if ($mode === 'penelaahan_form') {
            $replaceTokenSeq('(parameter penilaian)', [
                '${nama_penilaian_text}',
                '${nama_penilaian_text}',
                '${nama_penilaian}',
                '${nama_penilaian}',
                '${nama_penilaian}',
                '${nama_penilaian}',
                '${nama_penilaian}',
            ]);
        } elseif ($mode === 'rekapitulasi_ba') {
            $replaceTokenSeq('(nama penguji I)', [
                '${nama_penguji_i}',
                '${nama_penguji_ii}',
            ]);
            $replaceTokenSeq('(ttd)', [
                '${ttd_ketua_pembimbing}',
                '${ttd_pembimbing_i}',
                '${ttd_pembimbing_ii}',
                '${ttd_penguji_i}',
                '${ttd_penguji_ii}',
                '${ttd_penguji_iii}',
                '${ttd_kaprodi}',
                '${ttd_ketua_sidang}',
            ]);
            $replaceTokenSeq('(nip)', [
                '${nip_kaprodi}',
                '${nip_ketua_sidang}',
            ]);
        }

        return $dom->saveXML() ?: $xml;
    }
}
