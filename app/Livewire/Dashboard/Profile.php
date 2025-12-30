<?php

namespace App\Livewire\Dashboard;

use App\Livewire\Attributes\TranslatedTitle;
use App\Livewire\Forms\Dashboard\User\ProfileForm;
use App\Models\User;
use DateTimeZone;
use Illuminate\Validation\Rule;
use IntlDateFormatter;
use IntlTimeZone;
use Livewire\Attributes\Validate;
use Livewire\Component;
// use IntlTimeZone

class Profile extends Component
{
    public ?User $user;

    #[Validate]
    public $name;

    #[Validate]
    public $email;

    #[Validate]
    public $timezone;

    public $gender;

    public $timezones = [];

    protected function getTranslatedTimezoneName(string $timezone, string $locale): string
    {
        $intlTimeZone = IntlTimeZone::createTimeZone($timezone);

        // Check if the timezone is valid
        if ($intlTimeZone->getID() === 'Etc/Unknown') {
            return $timezone; // Fallback to the raw identifier if invalid
        }

        $formatter = new IntlDateFormatter($locale, IntlDateFormatter::FULL, IntlDateFormatter::FULL, $timezone);
        return $formatter->getTimeZone()->getDisplayName(false, IntlTimeZone::DISPLAY_GENERIC_LOCATION, $locale);
    }

    public function mount()
    {

        $this->setUser(user: user());

        $locale = app()->getLocale(); // Get current locale dynamically

        $this->timezones = collect(timezone_identifiers_list())
            ->reject(fn($timezone) => str_contains($timezone, 'Jerusalem'))
            ->mapToGroups(
                fn($timezone) => [
                    str($timezone)
                        ->before('/')
                        ->toString() => [$timezone => $this->getTranslatedTimezoneName($timezone, $locale)],
                        // ->toString() => [$timezone => $this->getTranslatedTimezoneName($timezone, 'ar')],
                ]
            );
    }

    public function rules()
    {
        return [
            'name' => [
                'required',
                'max:255'
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore(optional($this->user)->id)->withoutTrashed()
            ],
            'timezone' => [
                'required',
                'timezone'
            ],
            'gender'    => ['nullable']
        ];
    }

    protected function setUser(User $user)
    {
        $this->user = $user;

        $this->name = $user->name;

        $this->email = $user->email;

        $this->timezone = $user->timezone;

        $this->gender = $user->gender;
    }

    public function save()
    {
        $this->user->update(
            $this->validate($this->rules())
        );

        $this->dispatch('reload-avatar');

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    #[TranslatedTitle('Profile')]
    public function render()
    {
        return view('livewire.dashboard.profile');
    }
}
