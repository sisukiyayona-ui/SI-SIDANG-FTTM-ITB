<?php

namespace App\Http\Controllers\Sidang\S3\Legacy;

use App\Http\Controllers\Controller;

use App\Data\DummySidang;

class UjianKualifikasiController extends Controller
{
    public function index()
    {
        $data = DummySidang::ujianKualifikasi();
        return view('sidang.s3.legacy.ujian-kualifikasi', compact('data'));
    }
}
