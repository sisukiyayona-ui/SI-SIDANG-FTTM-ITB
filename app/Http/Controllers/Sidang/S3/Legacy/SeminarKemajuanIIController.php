<?php

namespace App\Http\Controllers\Sidang\S3\Legacy;

use App\Http\Controllers\Controller;

use App\Data\DummySidang;

class SeminarKemajuanIIController extends Controller
{
    public function index()
    {
        $data = DummySidang::seminarKemajuanII();
        return view('sidang.s3.legacy.seminar-kemajuan-ii', compact('data'));
    }
}
