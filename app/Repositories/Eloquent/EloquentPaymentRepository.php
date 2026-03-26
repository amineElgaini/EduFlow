<?php

namespace App\Repositories\Eloquent;

use App\Models\Payment;
use App\Repositories\Interfaces\PaymentRepositoryInterface;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function getSumByCourse(int $courseId): float
    {
        return (float) Payment::where('course_id', $courseId)
            ->where('status', 'completed')
            ->sum('amount');
    }
}
