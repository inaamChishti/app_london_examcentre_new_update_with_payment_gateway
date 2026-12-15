<?php

namespace App\Http\Controllers;

use App\Models\AccessPermission;
use App\Models\ExamBooking;
use App\Models\StripeWebhookLog;
use Illuminate\Http\Request;

class PaymentDiagnosticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function examBookings(Request $request)
    {
        $this->authorizePage('exam_bookings');

        $query = ExamBooking::with('studentRequest')->latest();

        if ($request->filled('status')) {
            $query->where('payment_status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('booking_reference', 'like', '%' . $search . '%')
                    ->orWhere('stripe_checkout_session_id', 'like', '%' . $search . '%')
                    ->orWhere('stripe_payment_intent_id', 'like', '%' . $search . '%')
                    ->orWhere('student_request_id', 'like', '%' . $search . '%');
            });
        }

        $bookings = $query->paginate(25)->withQueryString();
        $totalBookings = ExamBooking::count();
        $paidBookings = ExamBooking::where('payment_status', 'paid_awaiting_review')->count();
        $pendingBookings = ExamBooking::where('payment_status', 'pending')->count();

        return view('payments.exam-bookings', compact(
            'bookings',
            'totalBookings',
            'paidBookings',
            'pendingBookings'
        ));
    }

    public function webhookLogs(Request $request)
    {
        $this->authorizePage('webhook_logs');

        $query = StripeWebhookLog::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('event_id', 'like', '%' . $search . '%')
                    ->orWhere('event_type', 'like', '%' . $search . '%')
                    ->orWhere('booking_reference', 'like', '%' . $search . '%')
                    ->orWhere('message', 'like', '%' . $search . '%');
            });
        }

        $logs = $query->paginate(25)->withQueryString();
        $totalLogs = StripeWebhookLog::count();
        $successfulLogs = StripeWebhookLog::where('status', 'success')->count();
        $rejectedLogs = StripeWebhookLog::whereIn('status', [
            'rejected_signature',
            'invalid_payload',
            'amount_mismatch',
        ])->count();

        return view('payments.webhook-logs', compact(
            'logs',
            'totalLogs',
            'successfulLogs',
            'rejectedLogs'
        ));
    }

    private function authorizePage(string $permissionKey): void
    {
        $permissionJson = AccessPermission::where('user_id', auth()->id())->value('page_name');
        $permissions = is_string($permissionJson) ? json_decode($permissionJson, true) : [];

        abort_unless(
            is_array($permissions) && ($permissions[$permissionKey] ?? null) === 'on',
            403
        );
    }
}
