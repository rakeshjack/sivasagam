<?php

namespace App\Policies;

use App\Models\Categorie;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Categorie $category)
    {
        return $user->role === 'admin' || $category->user_id === $user->id;
    }

    public function update(User $user, Categorie $category)
    {
        return $user->role === 'admin' || $category->user_id === $user->id;
    }

    public function delete(User $user, Categorie $category)
    {
        return $user->role === 'admin' || $category->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Categorie $categorie): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Categorie $categorie): bool
    {
        //
    }
}
