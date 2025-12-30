<?php

namespace App\Livewire\Dashboard\Coupon;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use Exception;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Str;

class Create extends Component
{
    use LivewireCrudTrait;

    public $classModel = \App\Models\Coupon::class;

    #[Validate]
    public $model_name;

    #[Validate]
    public $code;

    #[Validate]
    public $type;

    #[Validate]
    public $value;

    #[Validate]
    public $expire_date;

    #[Validate]
    public $except_discount_products = false;

    #[Validate]
    public $minimum_purchases;

    #[Validate]
    public $total_number_of_times_of_use;

    #[Validate]
    public $total_number_of_times_of_use_for_one_customer;

    public $visible = true;

    public function mount()
    {
        $this->expire_date = now()->format('Y-m-d');
    }

    public function rules()
    {
        return [
            'code'  => ['required', 'max:255', Rule::unique('coupons')->using(function ($q) { $q->where('model_name', $this->model_name); })],
            'type'  => ['required', 'numeric', 'min:0'],
            'model_name'  => ['required', 'string'],
            'value' => ['required', 'numeric', 'min:0', Rule::when(condition: $this->type == \App\Models\Coupon::RATE, rules: ['max:100'])],

            'expire_date'               => ['required', 'date'],
            'except_discount_products'  => ['nullable', 'boolean'],
            'minimum_purchases'                             => ['nullable', 'numeric', 'min:0'],
            'total_number_of_times_of_use'                  => ['nullable', 'numeric', 'min:0'],
            'total_number_of_times_of_use_for_one_customer' => ['nullable', 'numeric', 'min:0'],
            'visible'                                       => ['required', 'boolean']
        ];
    }

    public function store()
    {
        $this->classModel::create(
            $this->validate(
                $this->rules()
            )
        );

        $this->pull([
            'code',
            'type',
            'value',
            'expire_date',
            'except_discount_products',
            'minimum_purchases',
            'total_number_of_times_of_use',
            'total_number_of_times_of_use_for_one_customer',
        ]);

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    public function setExpireDate($date)
    {
        $this->expire_date = $date;
    }

    public function mountLivewireCrudTrait()
    {
        if (!$this->classModel) {
            throw new Exception('classModel proparty is required.');
        }

        $this->setPluralClassName();

        $this->pageTitle();

        $this->setModel($this->classModel);

        if ($this->model_name == 'order') {
            $modelName = 'coupon';
        }else{
            $modelName = 'service_coupon';
        }
        $permissionName = $this->determinePermissionName($modelName);

        if (!$this->hasPermission($permissionName)) {
            $this->dispatchFailRole($permissionName, $modelName);
        }

        try {
            $this->indexRoute = route($this->pluralClassName . '.index',[$this->model_name]);
            $this->createRoute = route($this->pluralClassName . '.create',[$this->model_name]);
        } catch (\Throwable $th) {
            $this->createRoute = '';
        }
    }

    public function pageTitle()
    {
        $this->subTitle = __(Str::headline($this->pluralClassName)) . ' - ' . __(Str::headline(Str::plural(Str::lower($this->model_name))));

        $this->pageTitle = __('Create' . ' ' . Str::singular(Str::headline($this->pluralClassName))) . ' - ' . __(Str::headline(Str::plural(Str::lower($this->model_name))));
    }

    #[TranslatedTitle('Create Coupon')]
    public function render()
    {
        return view('livewire.dashboard.coupon.create');
    }
}
