<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Support\StaffQueues;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS staff "Work": the queues for the signed-in role, counts only.
 */
class WorkController extends Controller
{
    public function show(Request $request): Response
    {
        return Inertia::render('staff/work', ['queues' => StaffQueues::for($request->user())]);
    }
}
