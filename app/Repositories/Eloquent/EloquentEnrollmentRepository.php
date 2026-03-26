<?php

namespace App\Repositories\Eloquent;

use App\Models\Enrollment;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;

class EloquentEnrollmentRepository implements EnrollmentRepositoryInterface
{
    public function create(array $data): Enrollment
    {
        return Enrollment::create($data);
    }

    public function delete(int $userId, int $courseId): bool
    {
        $enrollment = Enrollment::where('user_id', $userId)
            ->where('course_id', $courseId)
            ->first();

        if ($enrollment) {
            return $enrollment->delete();
        }

        return false;
    }

    public function exists(int $userId, int $courseId): bool
    {
        return Enrollment::where('user_id', $userId)->where('course_id', $courseId)->exists();
    }
}
