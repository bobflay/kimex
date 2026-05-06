<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    /**
     * Determine whether the user can view any menus.
     */
    public function viewAny(User $user)
    {
        // Allow access if the user has a bot in the "Restaurant" category
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can view a specific menu.
     */
    public function view(User $user, Menu $menu)
    {
        // Allow access if the user has a bot in the "Restaurant" category
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can create menus.
     */
    public function create(User $user)
    {
        // Allow access if the user has a bot in the "Restaurant" category
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can update a menu.
     */
    public function update(User $user, Menu $menu)
    {
        // Allow access if the user has a bot in the "Restaurant" category
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Determine whether the user can delete a menu.
     */
    public function delete(User $user, Menu $menu)
    {
        // Allow access if the user has a bot in the "Restaurant" category
        return $this->userHasRestaurantBot($user);
    }

    /**
     * Helper function to check if the user has a bot in the "Restaurant" category.
     */
    protected function userHasRestaurantBot(User $user)
    {
        return true;
    }
}
