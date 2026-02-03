<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCallRequest;
use App\Http\Resources\CallResource;
use App\Models\Call;
use App\Models\Lead;

class CallController extends Controller
{
    public function store(StoreCallRequest $request, Lead $lead)
    {
        $validated = $request->validated();

        if (!$lead->manager_id) {
            $lead->update(['manager_id' => $validated['manager_id']]);
        }

        $call = $lead->calls()->create($validated);

        return new CallResource($call);
    }
}
