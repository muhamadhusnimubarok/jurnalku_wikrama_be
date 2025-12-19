<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PortfolioController extends Controller
{
    // Get all portfolios by student
    public function index($studentId)
    {
        $portfolios = Portfolio::where('student_id', $studentId)->get();
        
        return response()->json([
            'success' => true,
            'data' => $portfolios
        ]);
    }

    // Get single portfolio
    public function show($id)
    {
        $portfolio = Portfolio::find($id);
        
        if (!$portfolio) {
            return response()->json([
                'success' => false,
                'message' => 'Portfolio tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $portfolio
        ]);
    }

    // Create portfolio
   public function store(Request $request, Student $student)
{
    $validated = $request->validate([
        'headline' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'duration' => 'nullable|string|max:50',
        'link' => 'nullable|url|max:255',
    ]);

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $filename = uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('assets/portfolios'), $filename);
        $validated['image'] = 'assets/portfolios/' . $filename;
    }

    $portfolio = $student->portfolios()->create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Portfolio berhasil dibuat',
        'data' => $portfolio
    ], 201);
}


    // Update portfolio
    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::find($id);
        
        if (!$portfolio) {
            return response()->json([
                'success' => false,
                'message' => 'Portfolio tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'headline' => 'string|max:255',
            'description' => 'string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'duration' => 'nullable|string|max:50',
            'link' => 'nullable|url|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('image');

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($portfolio->image && file_exists(public_path($portfolio->image))) {
                unlink(public_path($portfolio->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/portfolios'), $imageName);
            $data['image'] = 'uploads/portfolios/' . $imageName;
        }

        $portfolio->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Portfolio berhasil diperbarui',
            'data' => $portfolio
        ]);
    }

    // Delete portfolio
    public function destroy($id)
    {
        $portfolio = Portfolio::find($id);
        
        if (!$portfolio) {
            return response()->json([
                'success' => false,
                'message' => 'Portfolio tidak ditemukan'
            ], 404);
        }

        // Delete image if exists
        if ($portfolio->image && file_exists(public_path($portfolio->image))) {
            unlink(public_path($portfolio->image));
        }

        $portfolio->delete();

        return response()->json([
            'success' => true,
            'message' => 'Portfolio berhasil dihapus'
        ]);
    }
}