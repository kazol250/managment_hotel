<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Backend\RoomBookingHistory;


class HelpDeskController extends Controller

{
     public function sendHelpDeskEmail(Request $request)
        {
            $request->validate([
                'phone'   => 'required',
                'message' => 'required',
            ]);

            $phone = trim($request->phone);

            $bookings = RoomBookingHistory::with('floor')
                ->where('phone', $phone)
                ->get();
            if ($bookings->isEmpty()) {
                return back()->withErrors([
                    'phone' => 'No booking information found for this phone number.'
                ])->withInput();
            }
            $groupedBookings = $bookings->groupBy('floor_id')->map(function ($items) {
                $first = $items->first();
                return [
                    'floor_name' => optional($first->floor)->name ?? 'N/A',
                    'room_numbers' => $items->pluck('room_number')->filter()->unique()->values()->toArray(),
                ];
            })->values()->toArray();
            $firstBooking = $bookings->first();
            $data = [
                'guest_name'    => $firstBooking->full_name ?? 'N/A',
                'guest_email'   => $firstBooking->email ?? 'N/A',
                'phone'         => $firstBooking->phone ?? $phone,
                'details'       => $request->message,
                'created_time'  => Carbon::now()->format('d M Y, h:i A'),
                'booking_info'  => $groupedBookings,
            ];
            Mail::send('emails.helpdesk', $data, function ($mail) use ($data) {
                $mail->to('mr2798492@gmail.com')
                     ->subject('HelpDesk Request From Booking Guest - ' . $data['phone']);
            });
            return back()->with('success', 'Your request has been sent successfully!');
        }

}
