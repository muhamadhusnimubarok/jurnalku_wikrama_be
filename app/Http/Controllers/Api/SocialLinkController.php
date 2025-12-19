<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use App\Models\Student;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function index(Student $student)
    {
        return response()->json([
            'success' => true,
            'data' => $student->socialLinks
        ]);
    }

    public function store(Request $request, Student $student)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:50',
            'url' => 'required|url|max:255',
        ]);

        $socialLink = $student->socialLinks()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Social link berhasil dibuat',
            'data' => $socialLink
        ], 201);
    }

    public function show(Student $student, SocialLink $socialLink)
    {
        if ($socialLink->student_id !== $student->id) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $socialLink
        ]);
    }

    public function update(Request $request, Student $student, SocialLink $socialLink)
    {
        if ($socialLink->student_id !== $student->id) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'platform' => 'sometimes|string|max:50',
            'url' => 'sometimes|url|max:255',
        ]);

        $socialLink->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Social link berhasil diperbarui',
            'data' => $socialLink
        ]);
    }

    public function destroy(Student $student, SocialLink $socialLink)
    {
        if ($socialLink->student_id !== $student->id) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $socialLink->delete();

        return response()->json([
            'success' => true,
            'message' => 'Social link berhasil dihapus'
        ]);
    }
}
