<?php

namespace App\Livewire\Dashboard\Coupon;

use Exception;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireVisibleToggle;
use App\Livewire\Attributes\TranslatedTitle;

class Index extends Component
{
    use LivewireCrudTrait, WithPagination, LivewireVisibleToggle;

    public $classModel = \App\Models\Coupon::class;

    public $model_name;

    #[TranslatedTitle('Coupons')]
    public function render()
    {
        return view('livewire.dashboard.coupon.index', [
            'items' => $this->classModel::where('model_name', $this->model_name)
                ->when($this->keyWord, function ($query) {
                    $query->whereAny(['code'], 'LIKE', $this->getKeyWord());
                })
                ->latest('id')
                ->withCount('paidBookings')
                ->withSum('paidBookings', 'coupon_value')
                ->paginate($this->per_page_select)
        ]);
    }

    public function mountLivewireCrudTrait()
    {
        if (!$this->classModel) {
            throw new Exception('classModel proparty is required.');
        }

        $this->setPluralClassName();

        $this->pageTitle();

        $this->setModel($this->classModel);


        $modelName = 'service_coupon';
        
        $permissionName = $this->determinePermissionName($modelName);

        if (!$this->hasPermission($permissionName)) {
            $this->dispatchFailRole($permissionName, $modelName);
        }

        try {
            $this->indexRoute = route($this->pluralClassName . '.index', [$this->model_name]);
            $this->createRoute = route($this->pluralClassName . '.create', [$this->model_name]);
        } catch (\Throwable $th) {
            $this->createRoute = '';
        }
    }

    public function pageTitle()
    {
        $this->pageTitle = __(Str::headline($this->pluralClassName)) . ' - ' . __(Str::headline(Str::plural(Str::lower($this->model_name))));
    }
}
