<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    protected $employeeService;

    public function __construct(EmployeeService $service)
    {
        $this->employeeService = $service;
    }

    public function index()
    {
        return response()->json($this->employeeService->getAll(), 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|numeric|digits_between:8,18|unique:employees,nip',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:employees,email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $this->employeeService->create($request->all());
        return response()->json(['message' => 'Pegawai berhasil ditambah', 'data' => $data], 201);
    }

    public function show($id)
    {
        try {
            return response()->json($this->employeeService->getById($id), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|numeric|digits_between:8,18|unique:employees,nip,' . $id,
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:employees,email,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $this->employeeService->update($id, $request->all());
            return response()->json(['message' => 'Pegawai berhasil diperbarui', 'data' => $data], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $this->employeeService->delete($id);
            return response()->json(['message' => 'Pegawai berhasil dihapus'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
    }
}