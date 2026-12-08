<?php

namespace App\Http\Controllers\Sidang\S3\Legacy;

use App\Http\Controllers\Controller;

use App\Data\DummySidang;

class SidangAkhirController extends Controller
{
    public function index()
    {
        $data = DummySidang::sidangAkhir();
        return view('sidang.s3.legacy.sidang-akhir', compact('data'));
    }
}
