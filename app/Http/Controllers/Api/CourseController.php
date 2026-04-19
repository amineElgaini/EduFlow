<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class CourseController extends Controller
{
    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    #[OA\Get(
        path: "/api/courses",
        summary: "Get all courses",
        tags: ["Courses"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "List of courses")
        ]
    )]
    public function index(Request $request)
    {
        return response()->json($this->courseService->filterCourses($request->all()));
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
        return response()->json($this->courseService->getTeacherCourses(Auth::id()));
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
        return response()->json($this->courseService->getRecommendedCourses(Auth::user()));
    }

    #[OA\Get(
        path: "/api/student/my-courses",
        summary: "Get courses the authenticated student is enrolled in",
        tags: ["Student"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "List of enrolled courses")
        ]
    )]
    public function myCourses()
    {
        return response()->json($this->courseService->getStudentEnrolledCourses(Auth::id()));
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

        $course = $this->courseService->createCourse($data, Auth::id());

        return response()->json($course, 201);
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
        return response()->json($this->courseService->getCourseDetailsForTeacher($course));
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
        return response()->json($this->courseService->getCourseDetailsForStudent($course));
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
        if (!$this->courseService->quitCourse(Auth::user(), $course)) {
            return response()->json(['message' => 'You are not enrolled in this course.'], 404);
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

        return response()->json($this->courseService->getCourseStatistics($course));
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

        $course = $this->courseService->updateCourse($course, $data);

        return response()->json($course);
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

        $this->courseService->deleteCourse($course);

        return response()->json(['message' => 'Course deleted successfully']);
    }
}
