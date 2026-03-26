<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use OpenApi\Attributes as OA;

class WishlistController extends Controller
{
    #[OA\Get(
        path: "/api/student/wishlist",
        summary: "Get student's wishlist",
        tags: ["Student"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Student's wishlist")
        ]
    )]
    public function index()
    {
        $user = Auth::user();
        $wishlist = $user->wishlist()->with('teacher', 'interests')->get();
        
        return response()->json($wishlist);
    }

    #[OA\Post(
        path: "/api/student/wishlist",
        summary: "Add course to wishlist",
        tags: ["Student"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["course_id"],
                properties: [
                    new OA\Property(property: "course_id", type: "integer", example: 1)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Added to wishlist"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/student/wishlist/{course}",
        summary: "Remove course from wishlist",
        tags: ["Student"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "course", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Removed from wishlist"),
            new OA\Response(response: 404, description: "Not in wishlist")
        ]
    )]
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
