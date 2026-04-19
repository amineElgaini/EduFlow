<?php

namespace App\Repositories\Interfaces;

use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

interface CourseRepositoryInterface
{
    public function all(): Collection;
    public function filter(array $filters): Collection;
    public function find(int $id): ?Course;
    public function findByTeacher(int $teacherId): Collection;
    public function getRecommended(array $interestIds): Collection;
    public function findEnrolledByUser(int $userId): Collection;
    public function create(array $data): Course;
    public function update(Course $course, array $data): Course;
    public function delete(Course $course): bool;
}
