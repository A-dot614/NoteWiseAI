<?php

namespace App\Policies;

use App\Models\Summary;
use App\Models\User;

class SummaryPolicy
{
    /**
     * Users may only view/download/delete their own summaries.
     */
    public function view(User $user, Summary $summary): bool
    {
        return $summary->user_id === $user->id;
    }

    public function delete(User $user, Summary $summary): bool
    {
        return $summary->user_id === $user->id;
    }

    public function download(User $user, Summary $summary): bool
    {
        return $summary->user_id === $user->id;
    }
}
