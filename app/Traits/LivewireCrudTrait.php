<?php

namespace App\Traits;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Uri;

trait LivewireCrudTrait
{
    public $title;

    public $icon;

    public $keyWord;

    public $model;

    public $permission_name = 'view';

    public $page_permission = null;

    public $is_permission = true;

    public $models = [];

    public $pluralClassName;

    public $pluralizedClassName;

    public $subTitle;

    public $selectAll = false;

    public $pageTitle;

    public $indexRoute;

    public $createRoute;

    public $per_page_selects = [15, 50, 100];

    public $per_page_select = 15;

    protected $paginationTheme = 'bootstrap';

    public function mountLivewireCrudTrait()
    {
        if (!$this->classModel) {
            throw new Exception('classModel proparty is required.');
        }

        $this->setPluralClassName();
        $this->setPageTitles();
        if ($this->is_permission) {
            $this->checkPermission();
        }

        $this->setModel($this->classModel);
        try {

            $parsedUrl = parse_url(url()->previous());

            $parsedUrl = $parsedUrl['scheme'] . '://' . $parsedUrl['host'] . $parsedUrl['path'];

            $this->indexRoute = route($this->pluralClassName . '.index');

            if ($parsedUrl  ==  route($this->pluralClassName . '.index')) {
                $this->indexRoute = url()->previous();
            }

            $this->createRoute = route($this->pluralClassName . '.create');
        } catch (\Throwable $th) {
            $this->createRoute = '';
        }
    }

    public function getKeyWord()
    {
        return '%' . $this->keyWord . '%';
    }

    public function showLoader()
    {
        $this->dispatch(
            'loading',
        );
    }

    public function hideLoader()
    {
        $this->dispatch('unloading');
    }

    public function updatingkeyWord()
    {
        try {
            $this->resetPage();
        } catch (\Throwable $th) {
            logger()->warning($th->getMessage());
        }
    }

    public function setModel($model)
    {
        $this->model = $model;
    }

    public function destroy()
    {
        $model = ($this->classModel::find($this->model['id']));

        if (method_exists($model, 'canDelete') and !$model->canDelete()) {

            $this->dispatch('fail', message: __(key: 'This resource cannot be deleted because it contains destructive elements'));

            return;
        }

        $model->delete();

        $this->dispatch('success', message: __(key: 'Deleted Successfully'));

        $this->reset('model');
    }

    public function pluckDestroy()
    {
        if (method_exists($this->classModel, 'canDelete')) {
            foreach ($this->classModel::$relatedRelations as $relation => $table) {

                if (is_array($table)) {
                    foreach ($table as $relation => $table) {
                        foreach ($this->models as $model_id) {
                            if ($this->classModel::find($model_id)->$relation()->count()) {

                                $this->reset('models');

                                return $this->dispatch('fail', message: __(key: 'This resources cannot be deleted because it contains destructive elements'));
                            }
                        }
                    }
                } else {
                    $childModel = 'App\\Models\\' . ucfirst(Str::camel(Str::singular($table)));

                    $foreignKey = (Str::lower(Str::snake(class_basename($this->classModel)))) . '_id';

                    try {
                        $result = $childModel::whereIn($foreignKey, $this->models)->count();

                        if ($result) {

                            $this->reset('models');

                            return $this->dispatch('fail', message: __(key: 'This resources cannot be deleted because it contains destructive elements'));
                        }
                    } catch (\Throwable $th) {
                        Log::error($th->getMessage());
                    }
                }
            }
        }

        try {
            ($this->classModel::whereIntegerInRaw('id', $this->models))->delete();
        } catch (\Throwable $th) {
            ($this->classModel::whereIn('id', $this->models))->delete();
        }

        // Delete Cache from spatie response cache.
        if (property_exists($this->classModel, 'CACHE_TAGS')) {
            \Spatie\ResponseCache\Facades\ResponseCache::clear($this->classModel::getTags());
        }

        $this->dispatch('success', message: __(key: 'Deleted Successfully'));

        $this->reset('models');

        $this->selectAll = false;

        $this->resetPage();
    }

    public function setPluralClassName()
    {
        $this->pluralClassName = Str::plural(class_basename(Str::lower($this->classModel)));
        $this->pluralizedClassName = ucfirst(Str::plural(class_basename(Str::lower($this->classModel))));
    }

    public function checkPermission()
    {
        $modelName = Str::snake(class_basename($this->classModel));

        $permissionName = $this->page_permission ?? $this->determinePermissionName($modelName);

        if (!$this->hasPermission($permissionName)) {
            $this->dispatchFailRole($permissionName, $modelName);
        }
    }

    private function determinePermissionName($modelName)
    {
        if (request()->is('*/create')) {
            return 'create_' . $modelName;
        }

        if (request()->is('*/edit')) {
            return 'edit_' . $modelName;
        }
        return $this->permission_name . '_' . $modelName ?? 'view_' . $modelName;
    }

    private function hasPermission($permissionName)
    {
        return checkPermission($permissionName);
    }

    private function dispatchFailRole($permissionName, $modelName = null)
    {
        $message = $modelName
            ? permissiondeniedMessage(__('roles_tr.permissions.' . implode('_', array_slice(explode('_', $permissionName), 0, -1))) . ' ' . __('roles_tr.' . $modelName))
            : permissiondeniedMessage();

        $urlWithError = Uri::of(url()->previous())->withQuery(['error-message', $message]);

        return $this->redirect($urlWithError);
    }


    public function setPageTitles()
    {
        if (method_exists(static::class, 'pageTitle')) {
            return $this->pageTitle = $this->pageTitle();
        }

        if (request()->is('*/create')) {
            $this->subTitle = __(Str::headline($this->pluralClassName));

            $this->pageTitle = __('Create' . ' ' . Str::singular(Str::headline($this->pluralClassName)));;
            return;
        }

        if (request()->is('*/edit')) {

            $this->subTitle = __(Str::headline($this->pluralClassName));

            $this->pageTitle = __('Edit' . ' ' . Str::singular(Str::headline($this->pluralClassName)));;
            return;
        }

        if (!$this->pageTitle) {
            $this->pageTitle = __(Str::headline($this->pluralClassName));
        }
    }

    public function isModelsSelected()
    {
        if (!count($this->models)) {
            $this->dispatch('fail', message: __(key: 'Sorry, you must specify the items to be operated on'));
            $this->dispatch('close-modals');
            return false;
        }
        return true;
    }
}
