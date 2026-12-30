<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, Document $document): bool
    {
        return $user->isActive();
    }

    public function download(User $user, Document $document): bool
    {
        return $user->isActive();
    }

    public function create(User $user): bool
    {
        return $user->isActive();
    }

    public function update(User $user, Document $document): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Staff can update/replace only pending documents they uploaded
        return $user->isStaff() && $document->uploaded_by === $user->id && $document->verification_status === 'pending';
    }

    public function verify(User $user, Document $document): bool
    {
        // Only admin can approve/reject documents
        return $user->isAdmin();
    }

    public function delete(User $user, Document $document): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Staff can delete only pending documents uploaded by themselves
        return $user->isStaff() && $document->uploaded_by === $user->id && $document->verification_status === 'pending';
    }
}
