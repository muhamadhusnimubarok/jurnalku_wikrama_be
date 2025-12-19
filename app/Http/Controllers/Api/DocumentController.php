<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    // Get all documents by student
    public function index($studentId)
    {
        $documents = Document::where('student_id', $studentId)->get();
        
        return response()->json([
            'success' => true,
            'data' => $documents
        ]);
    }

    // Get documents by type
    public function getByType($studentId, $type)
    {
        $documents = Document::where('student_id', $studentId)
                            ->where('type', $type)
                            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $documents
        ]);
    }

    // Get single document
    public function show($id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $document
        ]);
    }

    // Create document
    public function store(Request $request, $studentId)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:50',
            'file_url' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Student::find($studentId);
        
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        $data = $request->all();
        $data['student_id'] = $studentId;

        // Handle file upload
        if ($request->hasFile('file_url')) {
            $file = $request->file('file_url');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/documents'), $fileName);
            $data['file_url'] = 'uploads/documents/' . $fileName;
        }

        $document = Document::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dibuat',
            'data' => $document
        ], 201);
    }

    // Update document
    public function update(Request $request, $id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'string|max:50',
            'file_url' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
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
            if ($document->file_url && file_exists(public_path($document->file_url))) {
                unlink(public_path($document->file_url));
            }
            
            $file = $request->file('file_url');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/documents'), $fileName);
            $data['file_url'] = 'uploads/documents/' . $fileName;
        }

        $document->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil diperbarui',
            'data' => $document
        ]);
    }

    // Delete document
    public function destroy($id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan'
            ], 404);
        }

        // Delete file if exists
        if ($document->file_url && file_exists(public_path($document->file_url))) {
            unlink(public_path($document->file_url));
        }

        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dihapus'
        ]);
    }
}