<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Jobs\SendTicketEmailJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class MmqrCallbackController extends Controller
{
    /**
     * CB Bank MMQR Callback Handler
     * URL: https://swezon.com.mm/api/payment/mmqr/callback
     */
    public function handleCallback(Request $request)
    {
        Log::info('MMQR Callback Received', $request->all());

        $referenceNo = $request->input('referenceNo');
        $transStatusCode = $request->input('transStatusCode');
        $qrReferenceNo = $request->input('qrReferenceNo');

        if (!$referenceNo) {
            return response()->json([
                'qrReferenceNo' => $qrReferenceNo,
                'returnCode' => '0014',
                'message' => 'Missing reference number.',
            ], 400);
        }

        try {
            return DB::transaction(function () use ($request, $referenceNo, $transStatusCode, $qrReferenceNo) {
                // Lock the order row to prevent race conditions during concurrent callbacks.
                $order = Order::with('attendees.ticketCategory.event')
                    ->where('order_number', $referenceNo)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return response()->json([
                        'qrReferenceNo' => $qrReferenceNo,
                        'returnCode' => '0006',
                        'message' => 'Invalid reference number.',
                    ], 404);
                }

                if ($transStatusCode === 'SUCCESS') {
                    // A repeated callback must not process an already-paid order again.
                    $currentStatus = strtolower((string) $order->payment_status);

                    if (in_array($currentStatus, ['paid', 'approved', 'completed'], true)) {
                        return response()->json([
                            'qrReferenceNo' => $qrReferenceNo,
                            'returnCode' => '0000',
                            'message' => 'The transaction is succeeded',
                        ]);
                    }

                    // Check ticket capacity before marking payment as paid.
                    foreach ($order->attendees as $attendee) {
                        $category = $attendee->ticketCategory;

                        if ($category && $category->capacity !== null) {
                            if (($category->tickets_sold + 1) > $category->capacity) {
                                // Flag the order for manual refund/support review.
                                $order->update([
                                    'payment_status' => 'refund_required',
                                    'transaction_id' => $request->input('transactionId'),
                                ]);

                                Log::warning("MMQR Overbook Detected for Order {$referenceNo}. Flagged for refund.");

                                return response()->json([
                                    'qrReferenceNo' => $qrReferenceNo,
                                    'returnCode' => '0007',
                                    'message' => 'Ticket capacity exceeded. Order flagged for refund.',
                                ]);
                            }
                        }
                    }

                    // The Order model observer generates ticket codes/bibs and updates tickets_sold.
                    $order->update([
                        'payment_status' => 'paid',
                        'payment_method' => 'MMQR',
                        'transaction_id' => $request->input('transactionId'),
                    ]);

                    // Preserve ticket email dispatch; do not increment tickets_sold here.
                    foreach ($order->attendees as $attendee) {
                        SendTicketEmailJob::dispatch($attendee);
                    }

                    return response()->json([
                        'qrReferenceNo' => $qrReferenceNo,
                        'returnCode' => '0000',
                        'message' => 'The transaction is succeeded',
                    ]);
                }

                // Do not downgrade an order that has already been paid.
                $currentStatus = strtolower((string) $order->payment_status);

                if (in_array($currentStatus, ['paid', 'approved', 'completed'], true)) {
                    return response()->json([
                        'qrReferenceNo' => $qrReferenceNo,
                        'returnCode' => '0000',
                        'message' => 'The transaction is succeeded',
                    ]);
                }

                // Payment status is not SUCCESS.
                $order->update(['payment_status' => 'failed']);

                return response()->json([
                    'qrReferenceNo' => $qrReferenceNo,
                    'returnCode' => '0007',
                    'message' => 'Transaction failed',
                ]);
            });
        } catch (Exception $e) {
            Log::error('MMQR Callback Transaction Exception', ['error' => $e->getMessage()]);

            return response()->json([
                'qrReferenceNo' => $qrReferenceNo,
                'returnCode' => '9999',
                'message' => 'Internal server error processing callback.',
            ], 500);
        }
    }
}
