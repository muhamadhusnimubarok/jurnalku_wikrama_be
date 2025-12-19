<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Student;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    // GET all certificates by student
    public function index(Student $student)
    {
        return response()->json([
            'success' => true,
            'data' => $student->certificates
        ]);
    }

    // POST create certificate
    public function store(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_url' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // upload file
        $file = $validated['file_url'];
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/certificates'), $fileName);

        $certificate = $student->certificates()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'file_url' => 'uploads/certificates/' . $fileName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sertifikat berhasil dibuat',
            'data' => $certificate
        ], 201);
    }


    // Update certificate
    public function update(Request $request, $id)
    {
        $certificate = Certificate::find($id);
        
        if (!$certificate) {
            return response()->json([
                'success' => false,
                'message' => 'Sertifikat tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'file_url' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('file_url');

        // Handle file upload
        if ($request->hasFile('file_url')) {
            // Delete old file if exists
            if ($certificate->file_url && file_exists(public_path($certificate->file_url))) {
                unlink(public_path($certificate->file_url));
            }
            
            $file = $request->file('file_url');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/certificates'), $fileName);
            $data['file_url'] = 'uploads/certificates/' . $fileName;
        }

        $certificate->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Sertifikat berhasil diperbarui',
            'data' => $certificate
        ]);
    }

    // Delete certificate
    public function destroy($id)
    {
        $certificate = Certificate::find($id);
        
        if (!$certificate) {
            return response()->json([
                'success' => false,
                'message' => 'Sertifikat tidak ditemukan'
            ], 404);
        }

        // Delete file if exists
        if ($certificate->file_url && file_exists(public_path($certificate->file_url))) {
            unlink(public_path($certificate->file_url));
        }

        $certificate->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sertifikat berhasil dihapus'
        ]);
    }
}