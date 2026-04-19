<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentCourseRepository implements CourseRepositoryInterface
{
    public function all(): Collection
    {
        return Course::with('teacher', 'interests')->get();
    }

    public function filter(array $filters): Collection
    {
        $query = Course::with('teacher', 'interests');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['interests'])) {
            $query->whereHas('interests', function ($q) use ($filters) {
                $q->whereIn('interests.id', (array) $filters['interests']);
            });
        }

        return $query->get();
    }

    public function find(int $id): ?Course
    {
        return Course::find($id);
    }

    public function findByTeacher(int $teacherId): Collection
    {
        return Course::where('teacher_id', $teacherId)->with('interests')->get();
    }

    public function getRecommended(array $interestIds): Collection
    {
        return Course::whereHas('interests', function ($query) use ($interestIds) {
            $query->whereIn('interests.id', $interestIds);
        })->with('teacher')->get();
    }

    public function findEnrolledByUser(int $userId): Collection
    {
        return Course::whereHas('students', function ($query) use ($userId) {
            $query->where('users.id', $userId);
        })->with('teacher', 'interests')->get();
    }

    public function create(array $data): Course
    {
        $course = Course::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
            'teacher_id' => $data['teacher_id'],
        ]);

        if (isset($data['interests'])) {
            $course->interests()->attach($data['interests']);
        }

        return $course->load('interests');
    }

    public function update(Course $course, array $data): Course
    {
        $course->update(array_intersect_key($data, array_flip(['title', 'description', 'price'])));

        if (isset($data['interests'])) {
            $course->interests()->sync($data['interests']);
        }

        return $course->load('interests');
    }

    public function delete(Course $course): bool
    {
        return $course->delete();
    }
}
