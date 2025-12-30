<?php

namespace App\Observers;

use App\Models\Contact;
use App\Notifications\NewContactUs;

class ContactObserver
{
    public function created(Contact $contact): void
    {
        notifiyAllUsers(new NewContactUs($contact));
    }
}
