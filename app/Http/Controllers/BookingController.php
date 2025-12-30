<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Settings\GeneralSettings;
use PDF;


class BookingController extends Controller
{
    public function exportInvoice(Booking $booking, GeneralSettings $generalSettings)
    {
        $pdf = PDF::loadView('pdf.booking.invoice', compact('booking', 'generalSettings'));

        return $pdf->stream("invoice-booking-{$booking->id}.pdf");
    }
}
