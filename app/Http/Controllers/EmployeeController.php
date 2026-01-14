<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use App\Models\City;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['position', 'city'])->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $positions = Position::all();
        $cities = City::all();

        return view('employees.create', compact('positions', 'cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'birth_date' => 'required|date',
            'position_id' => 'required',
            'city_id' => 'required',
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employee berhasil ditambahkan');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $positions = Position::all();
        $cities = City::all();

        return view('employees.edit', compact('employee', 'positions', 'cities'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'birth_date' => 'required|date',
            'position_id' => 'required',
            'city_id' => 'required',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employee berhasil diupdate');
    }

    public function destroy($id)
    {
        Employee::destroy($id);

        return redirect()->route('employees.index')
            ->with('success', 'Employee berhasil dihapus');
    }

    public function dateDifference($date1, $date2)
    {
    try {
        // ubah dari dd/mm/yyyy ke Y-m-d
        $start = Carbon::createFromFormat('d/m/Y', $date1);
        $end   = Carbon::createFromFormat('d/m/Y', $date2);

        return $start->diffInDays($end);
    } catch (\Exception $e) {
        return 'Format tanggal tidak valid';
    }
}
}