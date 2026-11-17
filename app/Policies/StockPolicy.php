<?php

namespace App\Policies;

use App\Models\Stock;
use App\Models\User;

class StockPolicy
{
    // Une pharmacie ne peut modifier que ses propres lignes de stock
    public function manage(User $user, Stock $stock): bool
    {
        if ($stock->pharmacy->user_id == $user->id) {
            return true;
        }

        return false;
    }
}
