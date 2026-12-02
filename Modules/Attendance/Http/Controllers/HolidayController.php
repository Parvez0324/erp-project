<?php

namespace Modules\Attendance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HolidayController extends Controller
{
    public function index() { return view('attendance::index'); }
    public function create() { return view('attendance::create'); }
    public function store(Request $request) { return back(); }
    public function show($id) { return view('attendance::show'); }
    public function edit($id) { return view('attendance::edit'); }
    public function update(Request $request, $id) { return back(); }
    public function destroy($id) { return back(); }
    public function addRow(Request $request) { return response()->json(['success' => true]); }
    public function getLastYearData(Request $request) { return response()->json([]); }
}
