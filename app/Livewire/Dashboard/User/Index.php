<?php

namespace App\Livewire\Dashboard\User;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireVisibleToggle;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireCrudTrait, WithPagination,LivewireVisibleToggle;

    protected $classModel = \App\Models\User::class;
    protected $visibleField = 'status';

    public function logoutById()
    {
        $user = ($this->classModel::find($this->model['id']));
        if ($user) {
            // Remove all sessions associated with the user
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();
        }

        $this->dispatch('close-modals', message: __('Logout Successfully'));
    }

    #[TranslatedTitle('Users')]
    public function render()
    {
        return view('livewire.dashboard.user.index', [
            'items' => $this->classModel::when($this->keyWord, function ($query) {
                return $query->where(function ($query) {
                    return $query->where('name', 'LIKE', $this->getKeyWord())
                        ->orWhere('email', 'LIKE', $this->getKeyWord());
                });
            })
                ->with('roles')
                ->latest()
                ->paginate($this->per_page_select)
        ]);
    }
}
