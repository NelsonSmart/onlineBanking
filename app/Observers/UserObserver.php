<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Account;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
         // Create a default account for the user
        $account = new Account([
            'name' => 'Primary Account',
            'number' => $this->generateAccountNumber(),
            'type' => 'savings',
            'balance' => 0,
            'status' => 'active'
        ]);

        $user->account()->save($account);
    }

     private function generateAccountNumber()
    {
        return 'MIB' . time() . rand(1000, 9999);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
