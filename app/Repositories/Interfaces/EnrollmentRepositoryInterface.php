<?php

namespace App\Repositories\Interfaces;

use App\Models\Enrollment;

interface EnrollmentRepositoryInterface
{
    public function create(array $data): Enrollment;
    public function delete(int $userId, int $courseId): bool;
    public function exists(int $userId, int $courseId): bool;
}
