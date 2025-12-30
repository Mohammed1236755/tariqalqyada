<?php

namespace App\Livewire\Dashboard\Booking;

use PDF;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use App\Traits\DateFilter;
use App\Traits\LivewireCrudTrait;
use App\Livewire\Attributes\TranslatedTitle;
use App\Livewire\Dashboard\Subscription\BankTransfer;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class Index extends Component
{
    use WithPagination, LivewireCrudTrait, BankTransfer, DateFilter;

    public $classModel = \App\Models\Booking::class;

    // for modal activation or decline booking.
    public $booking;

    /** Filters */
    public $payment_method_filter, $arrived_status_filter;
    public $arrived_status;
    public $arrived_new_status_name;

    protected function getQueryWithFilters()
    {
        return $this->classModel::with(['client.country', 'service', 'coupon'])
            ->whereNotIn('status', [$this->classModel::UNPAIED, $this->classModel::CANCELED])
            ->when($this->keyWord, function ($query) {
                return $query->where(function ($query) {
                    $query->orWhere('id', intval(ltrim($this->keyWord, '#')));
                })
                    ->orWhereHas('client', function ($query) {
                        return $query->where(function ($query) {
                            return $query->where('name', 'LIKE', $this->getKeyWord())
                                ->orWhere('client_random_id', 'LIKE', $this->getKeyWord());
                        });
                    });
            })
            ->when($this->payment_method_filter, function ($query) {
                if ($this->payment_method_filter == \App\Models\Booking::APPLE_PAY) {
                    return $query->where(function ($query) {
                        return $query->orWhere('payment_method', \App\Models\Booking::APPLE_PAY)
                            ->orWhere('payed_by', 'applepay');
                    });
                } else {
                    return $query->where('payment_method', $this->payment_method_filter)
                        ->where(function ($query) {
                            return $query->orWhere('payed_by', '<>', 'applepay')
                                ->orWhereNull('payed_by');
                        });
                }
            })

            ->when($this->start_date, function ($query) {
                $query->whereDate('created_at', '>=', Carbon::parse($this->start_date));
            })
            ->when($this->end_date, function ($query) {
                $query->whereDate('created_at', '<=', Carbon::parse($this->end_date));
            });
    }

    public function changeArrivedStatus()
    {
        if (!$this->isModelsSelected()) {
            return;
        }

        \App\Models\Booking::whereIn('id', $this->models)
            ->update([
                'arrived_status' => $this->arrived_status,
            ]);

        // Dispatch the job to notify clients asynchronously
        \App\Jobs\NotifyBookingStatusChange::dispatch($this->models);

        $this->models = [];

        $this->selectAll = false;

        $this->dispatch('close-modals', message: __('The operation was completed successfully'));
    }


    public function printInvoices()
    {
        if (!$this->isModelsSelected()) {
            return;
        }

        $oMerger = PDFMerger::init();

        $pdfFiles = [];

        $generalSettings = generalSettings();

        foreach (\App\Models\Booking::with(['client.country', 'questions', 'service', 'coupon'])->whereIn('id', $this->models)->get() as $booking) {

            $pdfFilePath = storage_path('app/merger') . Str::random(30) . '.pdf';

            PDF::loadView('pdf.booking.invoice', compact('booking', 'generalSettings'))->save($pdfFilePath);

            $oMerger->addPDF($pdfFilePath, 'all');

            array_push($pdfFiles, $pdfFilePath);
        }

        $oMerger->merge();

        $oMerger->save($path = storage_path('app/merger' . Str::random(30) . '.pdf'));

        $this->models = [];

        $this->selectAll = false;

        foreach ($pdfFiles as $file) {
            unlink($file);
        }

        return response()->download($path)->deleteFileAfterSend();
    }

    public function setArrivedStatusFilter($status = null)
    {
        $this->arrived_status_filter = $status;
    }

    public function setArrivedStatus($arrived_status)
    {
        if (!$this->isModelsSelected()) {
            return;
        }

        $this->arrived_status = $arrived_status;

        $this->arrived_new_status_name = [
            \App\Models\Booking::PENDING          => __('Pending'),
            \App\Models\Booking::ARRIVED          => __('Arrived'),
            \App\Models\Booking::BOOKING_CANCELED => __('Canceled'),
        ][$arrived_status];
    }

    public function restSearchWithRestPage()
    {
        $this->pull([
            'keyWord',
            'payment_method_filter',
            'start_date',
            'end_date',
        ]);

        $this->dispatch('rest-search-form');

        $this->dispatch('rest-daterangepicker');
    }

    #[TranslatedTitle('Bookings')]
    public function render()
    {
        return view('livewire.dashboard.booking.index', [
            'items' => $this->getQueryWithFilters()
                ->when($this->arrived_status_filter, function ($query) {
                    $query->where('arrived_status', $this->arrived_status_filter);
                })
                ->latest('id')->paginate($this->per_page_select)
        ]);
    }
}
