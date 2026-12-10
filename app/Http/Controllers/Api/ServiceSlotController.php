<?php

namespace App\Http\Controllers\Api;

use App\Actions\Booking\Availability;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Backend.md GET /api/services and GET /api/services/{id}/slots. Free times only: staff
 * identities and how many staff are free are never disclosed.
 */
class ServiceSlotController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::query()
            ->where('active', true)
            ->withExists('activeStaff as bookable')
            ->orderBy('sort_order')
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'description', 'requirements_text', 'fee_text', 'duration_minutes']);

        return response()->json(['data' => $services->map(fn (Service $s) => [
            'id' => $s->id,
            'code' => $s->code,
            'name' => $s->name,
            'description' => $s->description,
            'requirements' => $s->requirements_text,
            'fee' => $s->fee_text,
            'duration_minutes' => $s->duration_minutes,
            'bookable' => (bool) $s->getAttribute('bookable'),
        ])->values()]);
    }

    public function slots(Request $request, Service $service, Availability $availability): JsonResponse
    {
        abort_unless($service->active, 404);

        $data = $request->validate(['date' => ['required', 'date_format:Y-m-d']]);
        $tz = (string) config('prism.display_timezone');
        $date = CarbonImmutable::createFromFormat('Y-m-d', (string) $data['date'], $tz)?->startOfDay()
            ?? abort(422);

        return response()->json([
            'date' => $date->toDateString(),
            'bookable_date' => $availability->isBookableDate($date),
            'data' => array_map(fn (array $slot) => [
                'starts_at' => $slot['starts_at']->toIso8601String(),
                'ends_at' => $slot['ends_at']->toIso8601String(),
                'label' => $slot['starts_at']->setTimezone($tz)->format('g:i A'),
            ], $availability->slots($service, $date)),
        ]);
    }
}
