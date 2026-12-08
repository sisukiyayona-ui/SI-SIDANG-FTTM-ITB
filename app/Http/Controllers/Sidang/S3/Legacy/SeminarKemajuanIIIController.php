<?php

namespace App\Http\Controllers\Sidang\S3\Legacy;

use App\Http\Controllers\Controller;

use App\Data\DummySidang;

class SeminarKemajuanIIIController extends Controller
{
    public function index()
    {
        $data = DummySidang::seminarKemajuanIII();
        return view('sidang.s3.legacy.seminar-kemajuan-iii', compact('data'));
    }
}
