<?php

namespace App\Livewire\Dashboard\Service;

use App\Livewire\Attributes\TranslatedTitle;
use App\Settings\GeneralSettings;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\LivewireFilepond\WithFilePond;

class Create extends Component
{
    use  LivewireCrudTrait, WithTranslate, WithFilePond;

    public $classModel = \App\Models\Service::class;

    #[Validate]
    public $image;

    #[Validate]
    public $svg_icon;

    #[Validate]
    public $name;

    #[Validate]
    public $short_description;

    #[Validate]
    public $price;

    #[Validate]
    public $description_ar;

    #[Validate]
    public $description_en;

    #[Validate]
    public $schedule_type;

    #[Validate]
    public $time_type;

    #[Validate]
    public $period_time;

    #[Validate]
    public $total_number_of_times_of_booking;

    #[Validate]
    public $number_of_can_booking;

    #[Validate]
    public $gallery = [];

    public $payment_methods = [
        'tabby',
        'tamara',
        'moyasar'
    ];

    public $icons = [];

    public $questions = [];

    public $selectedCategories = [];


    public $visible = true;

    public $is_date_input = false;

    public bool $is_english_active;

    public function mount()
    {
        $this->is_english_active = (bool) app(GeneralSettings::class)->is_english_active;

        // $this->icons[] = Icon::find($iconId);

    }


    public function rules()
    {
        return [
            'name.ar'                => ['required', 'max:255'],
            'name.en'                => [requiredIfEnglishEnabled(), 'max:255'],
            'short_description.ar'   => ['required', 'max:255'],
            'short_description.en'   => [requiredIfEnglishEnabled(), 'max:255'],
            'image'                  => ['required', 'image', 'max:10240'],
            'svg_icon'               => ['required'],
            'price'                  => ['required'],
            'gallery'                => ['nullable', 'array'],
            'gallery.*'              => ['required', 'image', 'max:10240'],
            'total_number_of_times_of_booking'  => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'description_ar'         => ['nullable'],

            'schedule_type'          => [Rule::when(condition: $this->is_date_input, rules: ['required'], defaultRules: ['nullable'])],
            'number_of_can_booking'  => [Rule::when(condition: $this->is_date_input, rules: ['required'], defaultRules: ['nullable']), 'numeric', 'min:0'],
            'time_type'          => [Rule::when(condition: $this->is_date_input && $this->schedule_type != \App\Models\Service::OPEN, rules: ['required'], defaultRules: ['nullable'])],
            'period_time'          => [Rule::when(condition: $this->is_date_input && $this->time_type == \App\Models\Service::HOUR, rules: ['required'], defaultRules: ['nullable'])],
            'description_en'         => ['nullable']
        ];
    }

    public function messages()
    {
        return [
            'image.required'    => __('Image Required'),
        ];
    }



    public function addToSelectedCategories($id)
    {
        $this->selectedCategories = array_merge($this->selectedCategories, [$id]);
    }

    public function removeFromSelectedCategories($id)
    {
        $this->selectedCategories = array_diff($this->selectedCategories, [$id]);
    }



    public function store()
    {
        $this->validate($this->rules());

        /** @var \App\Models\Service */
        $service = $this->classModel::create([
            'name'                      => $this->name,
            'short_description'         => $this->short_description,

            'visible'      => $this->visible,
            'price'        => $this->price,

            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],

            'payment_methods' => $this->payment_methods,
            'schedule_type'   => $this->schedule_type,
            'time_type'       => $this->schedule_type != \App\Models\Service::OPEN ? $this->time_type : \App\Models\Service::DAYS,

            'total_number_of_times_of_booking' => $this->total_number_of_times_of_booking ?? 1,
            'number_of_can_booking'             => $this->number_of_can_booking ?? 1,

            'period_time'      => $this->period_time,
            'has_time_options' => $this->is_date_input,
            'svg_icon'         => $this->svg_icon,
        ]);


        if ($this->is_date_input) {
            $service->questions()->create([
                'name' => ['ar' => 'التاريخ', 'en' => 'Date'],
                'type' => 'date_range',
            ]);
            if ($this->schedule_type != \App\Models\Service::OPEN && $this->time_type == \App\Models\Service::HOUR) {
                $service->questions()->create([
                    'name' => ['ar' => 'اختر الفتره', 'en' => 'Select Period'],
                    'type' => 'time_select',
                ]);
            }
        }

        foreach ($this->questions as $item) {

            if ($this->is_english_active and !$item['name']['en']) {
                continue;
            }

            if (!$item['name']['ar']) {
                continue;
            }

            $service->questions()->create([
                'name' => $item['name'],
                'type' => $item['type'],
            ]);
        }


        if ($this->image) {
            $service->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }

        foreach ($this->gallery as $image) {
            $service->addMediaFromString($image->get())
                ->usingFileName($image->getFilename())
                ->toMediaCollection('gallery');
        }

        $service
            ->categories()
            ->sync($this->selectedCategories);

        $this->pull([
            'name',
            'short_description',
            'visible',
            'price',
            'description_ar',
            'description_en',
            'total_number_of_times_of_booking',
            'number_of_can_booking',
            'selectedCategories'
        ]);

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }


    public function addQuestion()
    {
        $this->questions[] = [
            'name' =>
            ['ar' => '', 'en' => ''],
            'type' => 'text',
        ];
    }

    public function deleteQuestion($index)
    {
        unset($this->questions[$index]);
    }

    #[TranslatedTitle('Create Service')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.service.create', [
            'categories'   => \App\Models\ServiceCategory::when($this->keyWord, function ($query) {
                return $query->where(function ($query) {
                    return $query->where('name->ar', 'LIKE', $this->getKeyWord())
                        ->orWhere('name->en', 'LIKE', $this->getKeyWord());
                });
            })
                ->orderBy('order')
                ->get()
        ]);
    }
}
