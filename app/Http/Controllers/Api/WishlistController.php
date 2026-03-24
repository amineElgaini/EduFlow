<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display a listing of the student's wishlist.
     */
    public function index()
    {
        $user = Auth::user();
        $wishlist = $user->wishlist()->with('teacher', 'interests')->get();
        
        return response()->json($wishlist);
    }

    /**
     * Add a course to the student's wishlist.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $user = Auth::user();
        $courseId = $request->course_id;

        // Check if already in wishlist
        if ($user->wishlist()->where('course_id', $courseId)->exists()) {
            return response()->json(['message' => 'Course is already in your wishlist.'], 422);
        }

        $user->wishlist()->attach($courseId);

        return response()->json(['message' => 'Course added to wishlist successfully.']);
    }

    /**
     * Remove a course from the student's wishlist.
     */
    public function destroy(Course $course)
    {
        $user = Auth::user();

        if (!$user->wishlist()->where('course_id', $course->id)->exists()) {
            return response()->json(['message' => 'Course is not in your wishlist.'], 404);
        }

        $user->wishlist()->detach($course->id);

        return response()->json(['message' => 'Course removed from wishlist successfully.']);
    }
}
