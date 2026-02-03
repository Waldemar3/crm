<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ManagerLeadResource;
use App\Models\Manager;

class ManagerController extends Controller
{
    public function leads(Manager $manager)
    {
        $leads = $manager->leads()
            ->withCount('calls')
            ->withSum('calls', 'duration')
            ->get();

        return ManagerLeadResource::collection($leads);
    }
}
