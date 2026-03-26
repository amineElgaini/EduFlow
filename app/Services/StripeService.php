<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Payment;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use App\Repositories\Interfaces\GroupRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeService
{
    protected $courseRepository;
    protected $enrollmentRepository;
    protected $paymentRepository;
    protected $groupRepository;

    public function __construct(
        CourseRepositoryInterface $courseRepository,
        EnrollmentRepositoryInterface $enrollmentRepository,
        PaymentRepositoryInterface $paymentRepository,
        GroupRepositoryInterface $groupRepository
    ) {
        $this->courseRepository = $courseRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->paymentRepository = $paymentRepository;
        $this->groupRepository = $groupRepository;
        
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create a Stripe Payment Intent.
     *
     * @param int $courseId
     * @param int $userId
     * @return PaymentIntent
     */
    public function createPaymentIntent(int $courseId, int $userId): PaymentIntent
    {
        $course = $this->courseRepository->find($courseId);
        if (!$course) {
            throw new \Exception("Course not found");
        }
        
        $amount = $course->price * 100; // in cents

        return PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'usd',
            'metadata' => [
                'user_id' => $userId,
                'course_id' => $course->id,
            ],
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never',
            ],
        ]);
    }

    /**
     * Handle Stripe Webhook.
     *
     * @param string $payload
     * @param string $sigHeader
     * @return array
     */
    public function handleWebhook(string $payload, string $sigHeader): array
    {
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            return ['error' => 'Invalid payload', 'status' => 400];
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return ['error' => 'Invalid signature', 'status' => 400];
        }

        if ($event->type === 'payment_intent.succeeded') {
            $this->processSuccessfulPayment($event->data->object);
        }

        return ['status' => 'success', 'code' => 200];
    }

    /**
     * Process successful payment intent.
     *
     * @param object $paymentIntent
     * @return void
     */
    protected function processSuccessfulPayment($paymentIntent): void
    {
        $userId = (int) $paymentIntent->metadata->user_id;
        $courseId = (int) $paymentIntent->metadata->course_id;

        if (!$userId || !$courseId) {
            Log::error("Stripe Webhook: Missing user_id or course_id in metadata for PI: " . $paymentIntent->id);
            return;
        }

        // Prevent duplicate enrollment
        if (!$this->enrollmentRepository->exists($userId, $courseId)) {
            $this->enrollmentRepository->create([
                'user_id' => $userId,
                'course_id' => $courseId,
                'enrolled_at' => now(),
            ]);

            $this->paymentRepository->create([
                'user_id' => $userId,
                'course_id' => $courseId,
                'stripe_payment_id' => $paymentIntent->id,
                'amount' => $paymentIntent->amount / 100,
                'status' => 'completed',
            ]);

            $this->assignUserToGroup($userId, $courseId);

            Log::info("User $userId enrolled in course $courseId after successful payment.");
        }
    }

    /**
     * Assign user to a group for the course.
     *
     * @param int $userId
     * @param int $courseId
     * @return void
     */
    protected function assignUserToGroup(int $userId, int $courseId): void
    {
        $group = $this->groupRepository->findLatestByCourse($courseId);

        if (!$group || $group->users_count >= 25) {
            $groupCount = $this->groupRepository->countByCourse($courseId) + 1;
            $group = $this->groupRepository->create([
                'course_id' => $courseId,
                'name' => 'Group ' . $groupCount,
            ]);
        }

        $this->groupRepository->attachUser($group, $userId);
        
        Log::info("User $userId assigned to group {$group->id} for course $courseId.");
    }
}
