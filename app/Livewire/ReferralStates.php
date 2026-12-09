<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ReferralStates extends Component
{
    use WithPagination;

    public function render()
    {
        $referrals = User::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('referrer_id', auth()->id())
            ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
            ->orderByRaw('DATE_FORMAT(created_at, "%Y-%m") DESC')
            ->paginate(15);

        return view('livewire.referral-states', compact('referrals'));
    }
}
