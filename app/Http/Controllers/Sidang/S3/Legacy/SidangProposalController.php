<?php

namespace App\Http\Controllers\Sidang\S3\Legacy;

use App\Http\Controllers\Controller;

use App\Data\DummySidang;

class SidangProposalController extends Controller
{
    public function index()
    {
        $data = DummySidang::sidangProposal();
        return view('sidang.s3.legacy.sidang-proposal', compact('data'));
    }
}
