<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['status' => 'success', 'data' => []]);
    }
}