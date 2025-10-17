<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\PertanyaanImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportPertanyaanController extends Controller
{


    public function __invoke(Request $request)
    {

        $request->validate([
            "data" => "required|mimes:xlsx,xls,csv"
        ]);

        Excel::import(new PertanyaanImport, $request->file('data'));

        return redirect()->back()->with("success", "Sukses Mengimport Data Pertanyaan");
    }
}
