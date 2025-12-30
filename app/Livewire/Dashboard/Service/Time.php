<?php

namespace App\Livewire\Dashboard\Service;

use Livewire\Component;
use App\Traits\WithTranslate;
use Livewire\WithPagination;
use App\Traits\LivewireCrudTrait;
use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Service;
use App\Models\ServiceTime;
use App\Settings\GeneralSettings;
use Carbon\Carbon;
use Collator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

class Time extends Component
{
    use LivewireCrudTrait;
    public $classModel = \App\Models\Service::class;

    public Service $service;
    public array $times_selected = [];
    public array $days = [];
    public $model_days = [];
    public bool $is_english_active;
    public ?int $time_id = null;
    public ?int $day_id = null;

    #[Validate]
    public string $create_date;

    #[Validate]
    public string $to_date;

    public function mount(GeneralSettings $settings)
    {
        $this->create_date = now()->inApplicationTimezone()->format('Y-m-d');
        $this->to_date = now()->inApplicationTimezone()->format('Y-m-d');
        $this->is_english_active = (bool) $settings->is_english_active;
    }

    public function setCreateDate(string $date): void
    {
        $this->create_date = $date;
    }

    public function setToDate(string $date): void
    {
        $this->to_date = $date;
    }

    public function setTimeToRemove(int $id): void
    {
        $this->time_id = $id;
    }

    public function removeAllTimes(): void
    {
        if (!$this->service) {
            $this->dispatch('fail', message: __('Please select service.'));
            return;
        }

        $this->service->times()->delete();
        $this->dispatch('success', message: __('Deleted Successfully'), uri: route('services.time', $this->service));
    }
    public function update()
    {
    }

    public function generateTimeOptions(): void
    {
        if ($this->service->time_type != \App\Models\Service::DAYS) {
            $this->validate([
                'times_selected' => 'required|array|min:2|max:2',
            ]);
        }
        $startDate = Carbon::parse($this->create_date);
        $endDate = Carbon::parse($this->to_date);
        while ($startDate->lessThanOrEqualTo($endDate)) {
            $this->createOrUpdateServiceTime($startDate);
            $startDate->addDay();
        }
        $this->dispatch('close-modals', message: __('Stored Successfully'));
    }

    private function createOrUpdateServiceTime(Carbon $date): void
    {
        ServiceTime::updateOrCreate([
            'specific_date' => $date->format('Y-m-d'),
            'service_id' => $this->service->id,
        ], [
            'day_of_week' => ex_days($date->format('l')),
            'available_from' => $this->getAvailableFrom(),
            'available_to' => $this->getAvailableTo(),
        ]);
    }

    private function getAvailableFrom(): ?string
    {
        if ($this->service->time_type !== \App\Models\Service::DAYS && !empty($this->times_selected)) {
            return min($this->times_selected);
        }

        return null;
    }

    private function getAvailableTo(): ?string
    {
        if ($this->service->time_type !== \App\Models\Service::DAYS && !empty($this->times_selected)) {
            return max($this->times_selected);
        }

        return null;
    }

    public function updatedTimesSelected(): void
    {
        if (count($this->times_selected) > 2) {
            array_shift($this->times_selected);
        }
    }

    public function deleteTime(): void
    {
        $time = $this->service->times()->find($this->time_id);
        if ($time) {
            $time->delete();
            $this->dispatch('success', message: __('Time deleted successfully.'));
        }
    }

    public function setDayNumber(int $day_number): void
    {
        $this->day_id = $day_number;
    }

    #[TranslatedTitle('Edit Service')]
    public function render()
    {
        $this->loadDayWiseTimes();
        return view('livewire.dashboard.service.time');
    }

    private function loadDayWiseTimes(): void
    {

        // Load all times for the week in a single query
        $allTimes = $this->service->times()
            ->whereIn('day_of_week', range(1, 7))
            ->orderBy('day_of_week')
            ->orderBy('available_from')
            ->get()
            ->groupBy('day_of_week');

        // Set the model_days for the specific day
        $this->days = $allTimes->all();
        // Ensure each day from 1 to 7 has a collection, even if empty
        foreach (range(1, 7) as $day) {
            $this->days[$day] = $allTimes->get($day, collect());
        }



        $this->model_days = $this->service->times()->where('day_of_week', $this->day_id)->orderBy('specific_date')->orderBy('available_from')->get();


    }
}
