<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of all courses.
     */
    public function index()
    {
        return response()->json(Course::with('teacher', 'interests')->get());
    }

    /**
     * Display a listing of courses for the authenticated teacher.
     */
    public function coursForTeacher()
    {
        $user = Auth::user();
        $courses = Course::where('teacher_id', $user->id)->with('interests')->get();
        return response()->json($courses);
    }

    /**
     * Display a listing of courses for the authenticated student based on interests.
     */
    public function coursForStudent()
    {
        $user = Auth::user();
        $interestIds = $user->interests->pluck('id');
        $courses = Course::whereHas('interests', function ($query) use ($interestIds) {
            $query->whereIn('interests.id', $interestIds);
        })->with('teacher')->get();

        return response()->json($courses);
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'interests' => 'required|array',
            'interests.*' => 'exists:interests,id',
        ]);

        $course = Course::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
            'teacher_id' => Auth::id(),
        ]);

        $course->interests()->attach($data['interests']);

        return response()->json($course->load('interests'), 201);
    }

    /**
     * Display the specified course detail for teacher including students.
     */
    public function courDetailForTeacher(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        return response()->json($course->load(['interests', 'students']));
    }

    /**
     * Display the specified course detail for student.
     */
    public function courDetailForStudent(Course $course)
    {
        return response()->json($course->load(['teacher', 'interests']));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(Request $request, Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized. You can only update your own courses.'], 403);
        }

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric|min:0',
            'interests' => 'sometimes|required|array',
            'interests.*' => 'exists:interests,id',
        ]);

        $course->update($request->only(['title', 'description', 'price']));

        if (isset($data['interests'])) {
            $course->interests()->sync($data['interests']);
        }

        return response()->json($course->load('interests'));
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized. You can only delete your own courses.'], 403);
        }

        $course->delete();

        return response()->json(['message' => 'Course deleted successfully']);
    }
}
