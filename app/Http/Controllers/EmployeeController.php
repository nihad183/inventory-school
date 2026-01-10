<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('created_at', 'desc')->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'last_name'  => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'email'      => 'required|email|unique:employees,email',
            'phone'      => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'birth_place'=> 'nullable|string|max:255',
            'address'    => 'nullable|string|max:255', 
            'position'   => 'required|string',
            'specialty'  => 'nullable|string|max:255',
            'photo'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cv'         => 'nullable|mimes:pdf,doc,docx|max:5120',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $employee = new Employee($request->all());

        // Upload photo
        if ($request->hasFile('photo')) {
            $photoName = time().'_'.$request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads/photos'), $photoName);
            $employee->photo = $photoName;
        }

        // Upload CV
        if ($request->hasFile('cv')) {
            $cvName = time().'_'.$request->cv->getClientOriginalName();
            $request->cv->move(public_path('uploads/cv'), $cvName);
            $employee->cv = $cvName;
        }

        $employee->save();

        return redirect()->route('employees.index')->with('success', 'Employé ajouté avec succès !');
    }

   public function generateAttestation($id)
{
    $employee = Employee::findOrFail($id);

    $startDate = $employee->start_date ? $employee->start_date->format('d/m/Y') : 'N/A';
    $endDate   = $employee->end_date ? $employee->end_date->format('d/m/Y') : 'En cours';

    $data = [
        'school_name' => 'Institut de gestion et de management',
        'employee'    => $employee,
        'date'        => now()->format('d/m/Y'),
        'start_date'  => $startDate,
        'end_date'    => $endDate,
    ];

    $pdf = Pdf::loadView('admin.employees.attestation_pdf', $data);

    return $pdf->stream('attestation_'.$employee->last_name.'.pdf');
}


    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'last_name'  => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'email'      => 'required|email|unique:employees,email,' . $employee->id,
            'phone'      => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'birth_place'=> 'nullable|string|max:255',
            'position'   => 'required|string',
            'specialty'  => 'nullable|string|max:255',
            'photo'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cv'         => 'nullable|mimes:pdf,doc,docx|max:5120',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $employee->fill($request->all());

        if ($request->hasFile('photo')) {
            if ($employee->photo) Storage::disk('public')->delete($employee->photo);
            $photoName = time().'_'.$request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads/photos'), $photoName);
            $employee->photo = $photoName;
        }

        if ($request->hasFile('cv')) {
            if ($employee->cv) Storage::disk('public')->delete($employee->cv);
            $cvName = time().'_'.$request->cv->getClientOriginalName();
            $request->cv->move(public_path('uploads/cv'), $cvName);
            $employee->cv = $cvName;
        }

        $employee->save();

        return redirect()->route('employees.index')->with('success', 'Employé mis à jour avec succès !');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) Storage::disk('public')->delete($employee->photo);
        if ($employee->cv) Storage::disk('public')->delete($employee->cv);

        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employé supprimé.');
    }
}
