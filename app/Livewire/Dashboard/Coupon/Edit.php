<?php

namespace App\Livewire\Dashboard\Coupon;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use Carbon\Carbon;
use Exception;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    use LivewireCrudTrait;

    public $classModel = \App\Models\Coupon::class;

    public \App\Models\Coupon $coupon;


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
    public $except_discount_products;

    #[Validate]
    public $minimum_purchases;

    #[Validate]
    public $total_number_of_times_of_use;

    #[Validate]
    public $total_number_of_times_of_use_for_one_customer;

    public $visible;

    public function mount()
    {
        $this->code                                             = $this->coupon->code;
        $this->type                                             = $this->coupon->type;
        $this->value                                            = $this->coupon->value;
        $this->expire_date                                      = Carbon::parse($this->coupon->expire_date)->format('Y-m-d');
        $this->except_discount_products                         = (bool) $this->coupon->except_discount_products;
        $this->minimum_purchases                                = $this->coupon->minimum_purchases;
        $this->total_number_of_times_of_use                     = $this->coupon->total_number_of_times_of_use;
        $this->total_number_of_times_of_use_for_one_customer    = $this->coupon->total_number_of_times_of_use_for_one_customer;
        $this->visible                                          = (bool)$this->coupon->visible;
    }


    public function rules()
    {
        return [
            'code'  => ['required', 'max:255', Rule::unique('coupons')->ignore($this->coupon->id)->using(function ($q) { $q->where('model_name',  $this->model_name); })],
            'model_name'  => ['required','string', 'max:255'],
            'type'  => ['required', 'numeric', 'min:0'],
            'value' => ['required', 'numeric', 'min:0', Rule::when(condition: $this->type == \App\Models\Coupon::RATE, rules: ['max:100'])],

            'expire_date'               => ['required', 'date'],
            'except_discount_products'  => ['nullable', 'boolean'],

            'minimum_purchases'                             => ['nullable', 'numeric', 'min:0'],
            'total_number_of_times_of_use'                  => ['required', 'numeric', 'min:0'],
            'total_number_of_times_of_use_for_one_customer' => ['required', 'numeric', 'min:0'],
            'visible'                                       => ['required', 'boolean']
        ];
    }

    public function update()
    {
        $this->coupon->update(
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

        $this->dispatch('success', message: __('Updated Successfully'), uri: $this->indexRoute);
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

        $this->pageTitle = __('Edit' . ' ' . Str::singular(Str::headline($this->pluralClassName))) . ' - ' . __(Str::headline(Str::plural(Str::lower($this->model_name))));
    }


    #[TranslatedTitle('Edit Coupon')]
    public function render()
    {
        return view('livewire.dashboard.coupon.edit');
    }
}
