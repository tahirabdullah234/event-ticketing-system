<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use App\Interfaces\PaymentGatewayInterface;
use App\Services\FraudDetection\FraudDetectionService;
use Illuminate\Http\Request;
use App\Http\Requests\PurchaseTicketRequest;
use App\Http\Resources\TicketResource;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    protected $fraudDetectionService;
    protected $paymentGateway;

    public function __construct(FraudDetectionService $fraudDetectionService, PaymentGatewayInterface $paymentGateway)
    {
        $this->fraudDetectionService = $fraudDetectionService;
        $this->paymentGateway = $paymentGateway;
    }

    public function purchase(PurchaseTicketRequest $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        if ($event->event_date < now()) {
            return response()->json(['message' => 'Event has already ended'], 400);
        }

        if ($event->is_sold_out || $event->available_tickets < $request->quantity) {
            return response()->json(['message' => 'Not enough tickets available'], 400);
        }

        $fraudResult = $this->fraudDetectionService->check($request);
        if ($fraudResult->isFraudulent) {
            return response()->json(['message' => 'Fraud check failed: ' . $fraudResult->reason], 403);
        }

        try {
            DB::beginTransaction();

            if (! $this->paymentGateway->charge($event->ticket_price, 'tok_visa')) {
                throw new \Exception('Payment failed');
            }

            $ticket = Ticket::create([
                'event_id' => $event->id,
                'user_id' => $request->user()?->id,
                'purchase_reference' => Str::uuid(),
                'status' => 'active',
                'price_paid' => $event->ticket_price,
            ]);

            $event->decrement('available_tickets', 1);
            if ($event->available_tickets <= 0) {
                $event->update(['is_sold_out' => true]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Ticket purchased successfully',
                'ticket' => new TicketResource($ticket),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Purchase failed: ' . $e->getMessage()], 500);
        }
    }
}
