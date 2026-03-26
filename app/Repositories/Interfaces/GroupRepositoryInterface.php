<?php

namespace App\Repositories\Interfaces;

use App\Models\Group;

interface GroupRepositoryInterface
{
    public function create(array $data): Group;
    public function findLatestByCourse(int $courseId): ?Group;
    public function countByCourse(int $courseId): int;
    public function attachUser(Group $group, int $userId): void;
    public function detachUser(int $userId, int $courseId): void;
}
