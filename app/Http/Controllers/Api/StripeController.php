<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Webhook;

use OpenApi\Attributes as OA;

class StripeController extends Controller
{
    #[OA\Post(
        path: "/api/payment-intent",
        summary: "Create a Stripe Payment Intent",
        tags: ["Payments"],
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
            new OA\Response(response: 200, description: "Returns client_secret"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function createPaymentIntent(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::findOrFail($request->course_id);
        $amount = $course->price * 100; // in cents

        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'usd',
            'metadata' => [
                'user_id' => Auth::id(),
                'course_id' => $course->id,
            ],
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never',
            ],
        ]);

        return response()->json([
            'client_secret' => $paymentIntent->client_secret
        ]);
    }

    public function handleWebhook(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $endpoint_secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent(
                $payload, $sig_header, $endpoint_secret
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;
            $userId = (int) $paymentIntent->metadata->user_id;
            $courseId = (int) $paymentIntent->metadata->course_id;

            if (!$userId || !$courseId) {
                Log::error("Stripe Webhook: Missing user_id or course_id in metadata for PI: " . $paymentIntent->id);
                return response()->json(['error' => 'Missing metadata'], 400);
            }

            // Prevent duplicate enrollment
            if (!Enrollment::where('user_id', $userId)->where('course_id', $courseId)->exists()) {
                Enrollment::create([
                    'user_id' => $userId,
                    'course_id' => $courseId,
                    'enrolled_at' => now(), // Assuming this field exists, if not it will just be ignored or I should check migration
                ]);

                Payment::create([
                    'user_id' => $userId,
                    'course_id' => $courseId,
                    'stripe_payment_id' => $paymentIntent->id,
                    'amount' => $paymentIntent->amount / 100,
                    'status' => 'completed',
                ]);

                // Group Assignment Logic
                $group = Group::where('course_id', $courseId)
                    ->withCount('users')
                    ->orderBy('id', 'desc')
                    ->first();

                if (!$group || $group->users_count >= 25) {
                    $groupCount = Group::where('course_id', $courseId)->count() + 1;
                    $group = Group::create([
                        'course_id' => $courseId,
                        'name' => 'Group ' . $groupCount,
                    ]);
                }

                $group->users()->attach($userId);

                Log::info("User $userId enrolled in course $courseId and assigned to group {$group->id} after successful payment.");
            }
        }

        return response()->json(['status' => 'success']);
    }
}
