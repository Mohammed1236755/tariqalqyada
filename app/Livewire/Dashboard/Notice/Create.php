<?php

namespace App\Livewire\Dashboard\Notice;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Create extends Component
{
    use WithPagination, LivewireCrudTrait, WithFileUploads;

    public $classModel = \App\Models\Notice::class;

    #[Validate]
    public $title;

    #[Validate]
    public $content;

    public $image;

    public $scheduled = false;

    public $scheduled_at;

    public $date, $time;

    public function rules()
    {
        return [
            'title'     => ['required', 'max:255'],
            'content'   => ['required'],
            'image'     => ['nullable', 'image', 'max:10240'],
            'scheduled' => ['required', 'boolean'],
            'date'      => [
                Rule::requiredIf(function () {
                    return (bool) $this->scheduled;
                })
            ],
            'time'      => [
                Rule::requiredIf(function () {
                    return (bool) $this->scheduled;
                })
            ]
        ];
    }

    public function mount()
    {
        $this->date  = now()->inApplicationTimezone()->format('Y-m-d');

        $this->time  = now()->inApplicationTimezone()->format('g:i A');
    }

    public function store()
    {
        $this->validate($this->rules());

        if (($this->date || $this->time) and $this->scheduled) {

            $this->validate([
                'date' => 'required|date|required_with:time',
                'time' => 'required',
            ]);

            $scheduled_at = Carbon::createFromFormat('Y-m-d g:i A', $this->date . ' ' . $this->time, app(\App\Models\IPAgent::class)->getTimezone() ?? 'UTC');

            $this->scheduled_at = $scheduled_at->setTimezone('UTC');
        }

        /** @var \App\Models\Notice */
        $notice = $this->classModel::create([
            'title'         => $this->title,
            'content'       => $this->content,
            'scheduled'     => $this->scheduled,
            'scheduled_at'  => $this->scheduled_at
        ]);

        if ($this->image) {
            $notice->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }

        // send notification.
        if (!$this->scheduled) {
            $notice->send();
        }

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    public function setDate($value) {
        $this->date = $value;
    }

    public function setTime($value) {
        $this->time = $value;
    }

    #[TranslatedTitle('Create Notice')]
    public function render()
    {
        return view('livewire.dashboard.notice.create');
    }
}
