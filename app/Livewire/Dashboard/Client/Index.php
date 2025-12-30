<?php

namespace App\Livewire\Dashboard\Client;

use App\Imports\ClientsImport;
use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\DateFilter;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireExportTrait;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\File;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithPagination, LivewireCrudTrait, DateFilter, LivewireExportTrait, WithFileUploads;

    public $exportClass = 'App\\Exports\\ClientExport';

    public $exportFilters = ['status', 'gender', 'country_id', 'keyWord', 'start_date', 'end_date'];

    public $classModel = \App\Models\Client::class;

    public $gender;

    public $status;

    public $countries = [];

    public $country_id;

    public $importFile;

    public $updateData = false;

    public function mount()
    {
        $this->countries =
            \App\Models\Country::select('id', 'name')
            ->whereIntegerInRaw('id', globalizationSettings()->countries)
            ->withCount('clients')
            ->get();
    }

    public function updatedImportFile($value)
    {
        $validator = Validator::make([
            'importFile'             => $this->importFile
        ], [
            'importFile'          => [
                'required',
                File::types(['xlsx'])->max(5 * 1024)
            ]
        ]);

        if ($validator->fails()) {

            $this->pull([
                'importFile'
            ]);

            $this->dispatch('fail', message: $validator->errors()->all()[0]);
        }
    }

    public function import()
    {
        $this->validate([
            'importFile'    =>  File::types(['xlsx'])->max(5 * 1024)

        ]);

        if ($this->importFile) {
            Excel::import(new ClientsImport($this->updateData), $this->importFile);
        }

        $this->pull([
            'importFile'
        ]);

        $this->dispatch('close-modals', message: __('Imported Successfully'));
    }

    public function unsetImportFile()
    {
        unset($this->importFile);
    }

    public function updatedCountryId($value)
    {
        if ($value) {

            $cities = DB::table('cities')
                ->where('country_id', $value)
                ->select(['id', 'name->ar as name'])
                ->when($value == \App\Models\Country::KSA, function ($query) {
                    $query->orderBy('order');
                })
                ->get()
                ->toArray();

            return $this->dispatch('load-cities', cities: $cities);
        }

        $this->dispatch('clear-cities');
    }

    public function restSearchWithRestPage()
    {
        $this->pull([
            'keyWord',
            'country_id',
            'gender',
            'start_date',
            'end_date',
            'status'
        ]);

        $this->dispatch('rest-search-form');

        $this->dispatch('rest-daterangepicker');
    }


    protected function getQueryWithFilters()
    {
        return $this->classModel::with([
            'wallet'     => fn($query) => $query->select('*'),
            'media'      => fn($query) => $query->where('collection_name', 'main'),
            'country'    => fn($query) => $query->select('id', 'name', "payload->iso2 as iso2", 'payload->phone_code as phone_code')
        ])
            ->select(['client_random_id', 'id', 'name', 'country_id', 'phone_number', 'status', 'user_verified_at'])
            ->when($this->keyWord, function ($query) {
                $query->whereAny(['name', 'email'], 'LIKE', $this->getKeyWord())
                    ->orWhere('phone_number', 'LIKE',  '%' . ltrim($this->keyWord, '0') . '%');
            })
            ->when(in_array($this->status, [\App\Enums\Status::ACTIVE, \App\Enums\Status::INACTIVE]), function ($query) {
                $query->where('status', $this->status);
            })
            ->when($this->gender, function ($query) {
                $query->where('gender', $this->gender);
            })
            ->when($this->start_date, function ($query) {
                $query->whereDate('created_at', '>=', \Carbon\Carbon::parse($this->start_date));
            })
            ->when($this->end_date, function ($query) {
                $query->whereDate('created_at', '<=', \Carbon\Carbon::parse($this->end_date));
            })
            ->when($this->country_id, function ($query) {
                $query->where('country_id', $this->country_id);
            })
            ->latest('id');
    }

    #[TranslatedTitle('Clients')]
    public function render()
    {
        return view('livewire.dashboard.client.index', [
            'items' => $this->getQueryWithFilters()
                ->paginate($this->per_page_select)
        ]);
    }
}
