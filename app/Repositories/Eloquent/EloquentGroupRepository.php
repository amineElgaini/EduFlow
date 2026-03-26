<?php

namespace App\Repositories\Eloquent;

use App\Models\Group;
use App\Models\User;
use App\Repositories\Interfaces\GroupRepositoryInterface;

class EloquentGroupRepository implements GroupRepositoryInterface
{
    public function create(array $data): Group
    {
        return Group::create($data);
    }

    public function findLatestByCourse(int $courseId): ?Group
    {
        return Group::where('course_id', $courseId)
            ->withCount('users')
            ->orderBy('id', 'desc')
            ->first();
    }

    public function countByCourse(int $courseId): int
    {
        return Group::where('course_id', $courseId)->count();
    }

    public function attachUser(Group $group, int $userId): void
    {
        $group->users()->attach($userId);
    }

    public function detachUser(int $userId, int $courseId): void
    {
        $user = User::find($userId);
        if ($user) {
            $group = $user->groups()->where('course_id', $courseId)->first();
            if ($group) {
                $user->groups()->detach($group->id);
            }
        }
    }
}
