<?php

namespace App\Policies;

use App\Models\MenuItem;
use App\Models\User;

class MenuItemPolicy
{
    /**
     * Determine whether the user can view any menu items.
     */
    public function viewAny(User $user): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can view the menu item.
     */
    public function view(User $user, MenuItem $menuItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can create menu items.
     */
    public function create(User $user): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can update the menu item.
     */
    public function update(User $user, MenuItem $menuItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can delete the menu item.
     */
    public function delete(User $user, MenuItem $menuItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can restore the menu item.
     */
    public function restore(User $user, MenuItem $menuItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can permanently delete the menu item.
     */
    public function forceDelete(User $user, MenuItem $menuItem): bool
    {
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Helper function to check if the user has a bot in the "Restaurant" category.
     */
    protected function userHasRestaurantBot(User $user)
    {
        return $user->bots()->whereHas('category', function($q){
            $q->where('name','Restaurant');
        })->exists();
    }
}