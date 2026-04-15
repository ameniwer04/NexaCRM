<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FileController extends Controller
{
    public function clientIndex(Request $request)
{
    $clientId = auth()->user()->clientid;

    $files = DB::table('files')
        ->where('file_clientid', $clientId)
        ->where('file_visibility_client', 1)
        ->select([
            'file_id',
            'file_filename as file_name',
            'file_size',
            'file_created as file_date',
        ])
        ->orderBy('file_created', 'desc')
        ->get();

    return response()->json($files);
}
}