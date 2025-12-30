<?php

namespace App\Livewire\Dashboard\Service;

use Livewire\Component;
use App\Traits\WithTranslate;
use App\Traits\LivewireCrudTrait;
use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Icon;
use App\Models\Service;
use App\Settings\GeneralSettings;
use Livewire\Attributes\Validate;
use Spatie\LivewireFilepond\WithFilePond;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    use LivewireCrudTrait, WithTranslate, WithFilePond {
        remove as protected WithFilePondRemove;
    }

    public $classModel = \App\Models\Service::class;

    public Service $service;

    #[Validate]
    public $image;

    #[Validate]
    public $svg_icon;

    #[Validate]
    public $gallery = [];

    #[Validate]
    public $price;

    #[Validate]
    public $name;

    #[Validate]
    public $short_description;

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

    public $payment_methods = [];

    public $questions = [];

    public $is_date_input = false;

    public $visible = true;

    public bool $is_english_active;

    public $selectedCategories = [];

    public $deletedMedia = [];

    public $icons = [];


    public function mount()
    {


        $this->name             = $this->service->getTranslations('name');

        $this->short_description             = $this->service->getTranslations('short_description');

        $this->description_ar   = $this->service->getTranslation('description', 'ar');

        $this->description_en   = $this->service->getTranslation('description', 'en');

        $this->visible          = (bool) $this->service->visible;

        $this->svg_icon            =  $this->service->svg_icon;

        $this->icons[] = Icon::find($this->svg_icon);


        $this->price            =  $this->service->price;

        $this->payment_methods  = $this->service->payment_methods;

        $this->total_number_of_times_of_booking  = $this->service->total_number_of_times_of_booking;

        $this->number_of_can_booking  = $this->service->number_of_can_booking;

        $this->schedule_type  = $this->service->schedule_type;

        $this->time_type  = $this->service->time_type;

        $this->period_time  = $this->service->period_time;

        $this->questions       = $this->service->getQuestionsWithoutDateInputs()->toArray();

        $this->gallery              = $this->service->gallery()->toArray();

        $this->selectedCategories   = $this->service->categories()->get()->pluck('id')->toArray();

        $this->is_date_input       = $this->service->hasDateInputQuestions() ||  $this->service->has_time_options;

        $this->is_english_active = (bool) app(GeneralSettings::class)->is_english_active;
    }


    public function remove($property, $filename)
    {
        $mediaId = explode('/', $filename)[4];

        if ($media = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($mediaId)) {
            $this->deletedMedia[] = $media;
        }
    }

    public function rules()
    {
        return [
            'name.ar'                => ['required', 'max:255'],
            'name.en'                => [requiredIfEnglishEnabled(), 'max:255'],
            'short_description.ar'                => ['required', 'max:255'],
            'short_description.en'                => [requiredIfEnglishEnabled(), 'max:255'],
            'image'                  => ['nullable', 'image', 'max:10240'],
            'gallery'            => ['nullable', 'array'],
            'gallery.*'          => ['required', function ($attribute, $value, $fail) {
                if (!is_string($value) && !$value instanceof \Illuminate\Http\UploadedFile) {
                    $fail('must be an image.')->translate();
                }
            }, 'max:10240'],
            'price'                  => ['nullable'],
            'svg_icon'                  => ['required'],
            'description_ar'         => ['nullable'],
            'total_number_of_times_of_booking'  => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'schedule_type'          => [Rule::when(condition: $this->is_date_input, rules: ['required'], defaultRules: ['nullable'])],
            'number_of_can_booking'  => [Rule::when(condition: $this->is_date_input, rules: ['required'], defaultRules: ['nullable']), 'numeric', 'min:0'],
            'time_type'          => [Rule::when(condition: $this->is_date_input && $this->schedule_type != \App\Models\Service::OPEN, rules: ['required'], defaultRules: ['nullable'])],
            'period_time'          => [Rule::when(condition: $this->is_date_input && $this->time_type == \App\Models\Service::HOUR, rules: ['required'], defaultRules: ['nullable'])],

            'description_en'         => ['nullable']
        ];
    }





    public function update()
    {
        $this->validate($this->rules());
        
        $oldTimeType = $this->service->time_type;

        $this->service->update([
            'name'              => $this->name,
            'short_description' => $this->short_description,
            'visible'           => $this->visible,
            'price'             => $this->price,
            'svg_icon'             => $this->svg_icon,
            'description'       => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'has_time_options' => $this->is_date_input,
            'payment_methods'   => $this->payment_methods,
            'schedule_type' => $this->schedule_type,
            'time_type' => $this->schedule_type != \App\Models\Service::OPEN ? $this->time_type : \App\Models\Service::DAYS,
            'period_time' => $this->period_time,
            'total_number_of_times_of_booking' => $this->total_number_of_times_of_booking ?? 1,
            'number_of_can_booking' => $this->number_of_can_booking ?? 1,

        ]);

        if ($oldTimeType != $this->service->time_type) {
            $this->service->times()->delete();
        }

        $this->service->questions()->delete();

        // if ($this->service->hasDateInputQuestions() && !$this->is_date_input) {
        //     $this->service->getQuestionsDateInputs()->delete();
        // }else if(!$this->service->hasDateInputQuestions() && $this->is_date_input){
        //     $this->service->questions()->create([
        //         'name'=> ['ar' => 'التاريخ', 'en' => 'Date'],
        //         'type' => 'date_range',
        //     ]);
        //     $this->service->questions()->create([
        //         'name'=> ['ar' => 'اختر الفتره', 'en' => 'Select Period'],
        //         'type' => 'time_select',
        //     ]);
        // }





        if ($this->is_date_input) {
            
            $this->service->questions()->create([
                'name' => ['ar' => 'التاريخ', 'en' => 'Date'],
                'type' => 'date_range',
            ]);

            if ($this->schedule_type != \App\Models\Service::OPEN && $this->time_type == \App\Models\Service::HOUR) {
                $this->service->questions()->create([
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


            $this->service->questions()->create([
                'name' => $item['name'],
                'type' => $item['type'],
            ]);
        }


        if ($this->image) {
            $this->service->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }

        foreach ($this->gallery as $image) {

            if (!is_string($image)) {
                $this->service->addMediaFromString($image->get())
                    ->usingFileName($image->getFilename())
                    ->toMediaCollection('gallery');
            }
        }

        foreach ($this->deletedMedia as $media) {
            $media->delete();
        }

        $this->service
            ->categories()
            ->sync($this->selectedCategories);


        $this->pull([
            'short_description',
            'name',
            'visible',
            'price',
            'payment_methods',
            'total_number_of_times_of_booking',
            'number_of_can_booking',
            'description_ar',
            'description_en',
            'selectedCategories'
        ]);

        $this->dispatch('success', message: __('Updated Successfully'), uri: $this->indexRoute);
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


    public function addToSelectedCategories($id)
    {
        $this->selectedCategories = array_merge($this->selectedCategories, [$id]);
    }

    public function removeFromSelectedCategories($id)
    {
        $this->selectedCategories = array_diff($this->selectedCategories, [$id]);
    }

    #[TranslatedTitle('Edit Service')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.service.edit', [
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
