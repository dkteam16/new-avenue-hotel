<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Models\BookingDetail;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class BookingController extends Controller
{
    /* =====================================================
       SHOW BOOKING FORM
    ====================================================== */
    public function create(Room $room)
    {
        return view('booking.create', compact('room'));
    }

    /* =====================================================
       STORE BOOKING + STRIPE PAYMENT
    ====================================================== */
    public function store(Request $request)
    {
        /* ----------------------------
           1. USER LOGIN / CREATE
        ----------------------------- */
        if (Auth::check()) {
            $user = Auth::user();
        } else {
            $user = User::firstOrCreate(
                ['phone' => $request->phone],
                [
                    'name'     => $request->first_name . ' ' . $request->last_name,
                    'email'    => $request->email,
                    'password' => Hash::make(Str::random(32)),
                ]
            );
            Auth::login($user);
        }

        $room = Room::findOrFail($request->room_id);

        /* ----------------------------
           2. DATE VALIDATION
        ----------------------------- */
        $checkIn  = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);

        if ($checkOut <= $checkIn) {
            return response()->json([
                'error' => 'Invalid date range selected.'
            ], 422);
        }

        /* ----------------------------
           3. AVAILABILITY CHECK
        ----------------------------- */
        $exists = Booking::where('room_id', $room->id)
            ->whereNotIn('status', ['cancelled'])
            ->where('check_in', '<', $request->check_out)
            ->where('check_out', '>', $request->check_in)
            ->exists();

        if ($exists) {
            return response()->json([
                'room_error' => 'Room not available for selected dates.'
            ], 409);
        }

        /* ----------------------------
           4. PRICE CALCULATION
        ----------------------------- */
        $total     = 0;
        $totalDays = $checkIn->diffInDays($checkOut);

        // Room pricing fields from DB
        $weekdayPrice = $room->weekday_price      ?? 0;
        $weekendPrice = $room->weekend_price       ?? 0;
        $dailyPrice   = $room->price_per_night     ?? 0; // ✅ Fixed: was has_weekly_pricing
        $weeklyPrice  = $room->weekly_price        ?? 0;
        $hasWeekend   = $room->has_weekend_pricing ?? false;
        $hasWeekly    = $room->has_weekly_pricing  ?? false;

        /*
        ------------------------------------------------
        CASE 1: WEEKDAY / WEEKEND ROOMS (Queen, King, Double, Kitchenette)
        ------------------------------------------------
        */
        if ($weekdayPrice > 0) {

            $period = CarbonPeriod::create(
                $checkIn,
                $checkOut->copy()->subDay()
            );

            foreach ($period as $date) {
                $isWeekend = $date->isSaturday() || $date->isSunday();

                if ($isWeekend && $hasWeekend && $weekendPrice > 0) {
                    $total += $weekendPrice;
                } else {
                    $total += $weekdayPrice;
                }
            }
        }

        /*
        ------------------------------------------------
        CASE 2: DAILY + WEEKLY ROOM (Condo Suite)
        ------------------------------------------------
        */
        elseif ($hasWeekly && $dailyPrice > 0) {

            if ($totalDays >= 7 && $weeklyPrice > 0) {
                $weeks         = floor($totalDays / 7);
                $remainingDays = $totalDays % 7;
                $total        += $weeks * $weeklyPrice;
                $total        += $remainingDays * $dailyPrice;
            } else {
                $total = $totalDays * $dailyPrice;
            }
        }

        /*
        ------------------------------------------------
        SAFETY CHECK
        ------------------------------------------------
        */
        if ($total <= 0) {
            return response()->json([
                'error' => 'Pricing not configured correctly for this room.'
            ], 422);
        }

        /* ----------------------------
           5. NON-REFUNDABLE DISCOUNT (15%)
        ----------------------------- */
        $rateType = $request->rate_type ?? 'refundable';

        if ($rateType === 'non_refundable') {
            $total = round($total * 0.85, 2); // 15% discount
        }

        /* ----------------------------
           6. SAVE BOOKING + STRIPE
        ----------------------------- */
        DB::beginTransaction();

        try {
            $booking = Booking::create([
                'user_id'        => $user->id,
                'room_id'        => $room->id,
                'check_in'       => $request->check_in,
                'check_out'      => $request->check_out,
                'total_price'    => $total,
                'rate_type'      => $rateType,         // ✅ save rate type
                'status'         => 'pending',
                'payment_status' => 'pending',
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'rooms'      => $request->rooms    ?? 1,
                'adults'     => $request->adults,
                'children'   => $request->children ?? 0,
            ]);

            // Stripe Payment Session
            Stripe::setApiKey(config('services.stripe.secret'));

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency'     => 'inr',
                        'product_data' => [
                            'name' => 'Room Booking #' . $booking->id,
                        ],
                        'unit_amount' => (int) ($total * 100), // ✅ cast to int for Stripe
                    ],
                    'quantity' => 1,
                ]],
                'mode'        => 'payment',
                'success_url' => route('payment.success', $booking->id),
                'cancel_url'  => route('payment.cancel', $booking->id),
            ]);

            $booking->update([
                'stripe_session_id' => $session->id
            ]);

            DB::commit();

            return response()->json([
                'redirect_url' => $session->url
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /* =====================================================
       PAYMENT SUCCESS
    ====================================================== */
    public function success(Request $request, Booking $booking)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::retrieve($booking->stripe_session_id);

        $booking->update([
            'payment_status'    => 'paid',
            'status'            => 'confirmed',
            'payment_intent_id' => $session->payment_intent,
        ]);

        return redirect()->route('my.bookings')
            ->with('success', 'Payment successful! Your booking is confirmed.');
    }

    /* =====================================================
       PAYMENT CANCEL
    ====================================================== */
    public function cancelPayment(Booking $booking)
    {
        return redirect()->route('my.bookings')
            ->with('error', 'Payment was cancelled. Your booking is still pending.');
    }

    /* =====================================================
       MY BOOKINGS
    ====================================================== */
    public function myBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['room', 'bookingDetail'])
            ->latest()
            ->get();

        return view('mybookings.index', compact('bookings'));
    }

    /* =====================================================
       PAY NOW (for pending bookings)
    ====================================================== */
    public function payWithStripe(Booking $booking)
    {
        if ($booking->payment_status === 'paid') {
            return redirect()->route('my.bookings')
                ->with('error', 'This booking is already paid.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency'     => 'inr',
                    'product_data' => [
                        'name' => 'Room Booking #' . $booking->id,
                    ],
                    'unit_amount' => (int) ($booking->total_price * 100),
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            'success_url' => route('payment.success', $booking->id),
            'cancel_url'  => route('payment.cancel', $booking->id),
        ]);

        $booking->update([
            'stripe_session_id' => $session->id
        ]);

        return redirect($session->url);
    }

    /* =====================================================
       CANCEL BOOKING + STRIPE REFUND
    ====================================================== */
    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->with('room')
            ->findOrFail($id);

        // Only paid bookings can be cancelled
        if ($booking->payment_status !== 'paid') {
            return back()->with('error', 'Only paid bookings can be cancelled.');
        }

        // Already cancelled
        if ($booking->status === 'cancelled') {
            return back()->with('error', 'This booking is already cancelled.');
        }

        // ✅ Non-refundable bookings cannot be cancelled
        if ($booking->rate_type === 'non_refundable') {
            return back()->with('error', 'Non-refundable bookings cannot be cancelled or refunded.');
        }

        $room = $booking->room;

        // Check-in time is 3 PM
        $checkIn = Carbon::parse($booking->check_in)->setTime(15, 0);
        $now     = now();

        $hoursBeforeCheckin = $now->diffInHours($checkIn, false);

        $refundAmount = $booking->total_price; // default: full refund
        $chargeAmount = 0;

        /*
        ------------------------------------------------
        STANDARD ROOM CANCELLATION POLICY
        Free cancellation up to 24 hours before check-in
        Late cancellation: 1 night charge
        ------------------------------------------------
        */
        if ($room->room_type === 'standard') {

            if ($hoursBeforeCheckin < 24) {
                $chargeAmount = $this->getOneNightPrice($booking);
                $refundAmount = max(0, $booking->total_price - $chargeAmount);
            }
        }

        /*
        ------------------------------------------------
        SUITE CANCELLATION POLICY
        72-hour cancellation required
        < 72 hrs: 1 night charge
        < 24 hrs: 2 nights charge
        ------------------------------------------------
        */
        elseif ($room->room_type === 'suite') {

            if ($hoursBeforeCheckin < 72) {
                $oneNight = $this->getOneNightPrice($booking);

                $chargeAmount = ($hoursBeforeCheckin < 24)
                    ? $oneNight * 2
                    : $oneNight;

                $refundAmount = max(0, $booking->total_price - $chargeAmount);
            }
        }

        /*
        ------------------------------------------------
        PROCESS STRIPE REFUND
        ------------------------------------------------
        */
        Stripe::setApiKey(config('services.stripe.secret'));

        if ($refundAmount > 0) {
            \Stripe\Refund::create([
                'payment_intent' => $booking->payment_intent_id,
                'amount'         => (int) ($refundAmount * 100), // ✅ cast to int
            ]);
        }

        /*
        ------------------------------------------------
        SET CORRECT PAYMENT STATUS
        ------------------------------------------------
        */
        if ($refundAmount <= 0) {
            $paymentStatus = 'no_refund';
        } elseif ($refundAmount >= $booking->total_price) {
            $paymentStatus = 'refunded';           // ✅ full refund
        } else {
            $paymentStatus = 'partially_refunded'; // ✅ partial refund
        }

        $booking->update([
            'status'         => 'cancelled',
            'payment_status' => $paymentStatus,
        ]);

        return back()->with('success', 'Booking cancelled successfully. Refund of ₹' . number_format($refundAmount, 2) . ' will be processed within 5–7 business days.');
    }

    /* =====================================================
       PRIVATE HELPER: GET ONE NIGHT PRICE
    ====================================================== */
    private function getOneNightPrice(Booking $booking): float
    {
        $room = $booking->room;
        $date = Carbon::parse($booking->check_in);

        $weekdayPrice = $room->weekday_price  ?? 0;
        $weekendPrice = $room->weekend_price  ?? 0;
        $dailyPrice   = $room->price_per_night ?? 0; // ✅ Fixed field name
        $hasWeekend   = $room->has_weekend_pricing ?? false;

        $isWeekend = $date->isSaturday() || $date->isSunday();

        if ($isWeekend && $hasWeekend && $weekendPrice > 0) {
            return (float) $weekendPrice;
        }

        if ($weekdayPrice > 0) {
            return (float) $weekdayPrice;
        }

        // Fallback for Condo Suite (daily price)
        return (float) $dailyPrice;
    }
}