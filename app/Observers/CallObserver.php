<?php

namespace App\Observers;

use App\Models\Call;

class CallObserver
{
    /**
     * Handle the Call "created" event.
     */
    public function created(Call $call): void
    {
        $lead = $call->lead;

        if ($lead->calls()->count() === 1) {
            $lead->update(['status' => 'in_progress']);
        }

        if ($call->result === 'success') {
            $lead->update(['status' => 'won']);
            return;
        }

        $lastThreeCalls = $lead->calls()
            ->latest('created_at')
            ->limit(3)
            ->pluck('result')
            ->toArray();

        if (count($lastThreeCalls) === 3 &&
            count(array_unique($lastThreeCalls)) === 1 &&
            $lastThreeCalls[0] === 'no_answer') {
            $lead->update(['status' => 'lost']);
        }
    }

    /**
     * Handle the Call "updated" event.
     */
    public function updated(Call $call): void
    {
        //
    }

    /**
     * Handle the Call "deleted" event.
     */
    public function deleted(Call $call): void
    {
        //
    }

    /**
     * Handle the Call "restored" event.
     */
    public function restored(Call $call): void
    {
        //
    }

    /**
     * Handle the Call "force deleted" event.
     */
    public function forceDeleted(Call $call): void
    {
        //
    }
}
