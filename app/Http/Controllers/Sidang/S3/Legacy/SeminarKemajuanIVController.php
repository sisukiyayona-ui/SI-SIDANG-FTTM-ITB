<?php

namespace App\Http\Controllers\Sidang\S3\Legacy;

use App\Http\Controllers\Controller;

use App\Data\DummySidang;

class SeminarKemajuanIVController extends Controller
{
    public function index()
    {
        $data = DummySidang::seminarKemajuanIV();
        return view('sidang.s3.legacy.seminar-kemajuan-iv', compact('data'));
    }
}
