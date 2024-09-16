<?php

namespace App\Policies;

use App\Models\ObjectItem;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ObjectItemPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ObjectItem $objectItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ObjectItem $objectItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ObjectItem $objectItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ObjectItem $objectItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ObjectItem $objectItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }


    protected function userHasRestaurantBot(User $user)
    {
        return $user->bots()->whereHas('category', function($q){
            $q->where('name','Restaurant');
        })->exists();
    }
}
