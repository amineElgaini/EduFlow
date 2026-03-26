<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use OpenApi\Attributes as OA;

class CourseController extends Controller
{
    #[OA\Get(
        path: "/api/courses",
        summary: "Get all courses",
        tags: ["Courses"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "List of courses")
        ]
    )]
    public function index()
    {
        return response()->json(Course::with('teacher', 'interests')->get());
    }

    #[OA\Get(
        path: "/api/teacher/my-courses",
        summary: "Get courses created by the authenticated teacher",
        tags: ["Teacher"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "List of teacher's courses")
        ]
    )]
    public function coursForTeacher()
    {
        $user = Auth::user();
        $courses = Course::where('teacher_id', $user->id)->with('interests')->get();
        return response()->json($courses);
    }

    #[OA\Get(
        path: "/api/student/courses/recommandation",
        summary: "Get recommended courses for the authenticated student",
        tags: ["Student"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "List of recommended courses")
        ]
    )]
    public function coursForStudent()
    {
        $user = Auth::user();
        $interestIds = $user->interests->pluck('id');
        $courses = Course::whereHas('interests', function ($query) use ($interestIds) {
            $query->whereIn('interests.id', $interestIds);
        })->with('teacher')->get();

        return response()->json($courses);
    }

    #[OA\Post(
        path: "/api/teacher/courses",
        summary: "Create a new course",
        tags: ["Teacher"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title", "description", "price", "interests"],
                properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "price", type: "number"),
                    new OA\Property(property: "interests", type: "array", items: new OA\Items(type: "integer"))
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Course created")
        ]
    )]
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

    #[OA\Get(
        path: "/api/teacher/courses/{course}",
        summary: "Get course detail for teacher",
        tags: ["Teacher"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "course", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Course details")
        ]
    )]
    public function courDetailForTeacher(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        return response()->json($course->load(['interests', 'students', 'groups.users']));
    }

    #[OA\Get(
        path: "/api/student/courses/{course}",
        summary: "Get course detail for student",
        tags: ["Student"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "course", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Course details")
        ]
    )]
    public function courDetailForStudent(Course $course)
    {
        return response()->json($course->load(['teacher', 'interests']));
    }

    #[OA\Post(
        path: "/api/student/courses/{course}/quit",
        summary: "Quit a course",
        tags: ["Student"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "course", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Successfully quit")
        ]
    )]
    public function quitCourse(Course $course)
    {
        $user = Auth::user();
        
        // Find enrollment
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return response()->json(['message' => 'You are not enrolled in this course.'], 404);
        }

        // Delete enrollment
        $enrollment->delete();

        // Remove from associated group
        $group = $user->groups()->where('course_id', $course->id)->first();
        if ($group) {
            $user->groups()->detach($group->id);
        }

        return response()->json(['message' => 'You have successfully quit the course and its group.']);
    }

    #[OA\Get(
        path: "/api/teacher/courses/{course}/statistics",
        summary: "Get course statistics",
        tags: ["Teacher"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "course", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Course statistics")
        ]
    )]
    public function courseStatistics(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $totalStudents = $course->students()->count();
        $totalGroups = $course->groups()->count();
        $totalRevenue = Payment::where('course_id', $course->id)
            ->where('status', 'completed')
            ->sum('amount');

        return response()->json([
            'course_title' => $course->title,
            'total_students' => $totalStudents,
            'total_groups' => $totalGroups,
            'total_revenue' => $totalRevenue,
        ]);
    }

    #[OA\Put(
        path: "/api/teacher/courses/{course}",
        summary: "Update a course",
        tags: ["Teacher"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "course", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "price", type: "number"),
                    new OA\Property(property: "interests", type: "array", items: new OA\Items(type: "integer"))
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Course updated"),
            new OA\Response(response: 403, description: "Unauthorized")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/teacher/courses/{course}",
        summary: "Delete a course",
        tags: ["Teacher"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "course", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Course deleted"),
            new OA\Response(response: 403, description: "Unauthorized")
        ]
    )]
    public function destroy(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized. You can only delete your own courses.'], 403);
        }

        $course->delete();

        return response()->json(['message' => 'Course deleted successfully']);
    }
}
