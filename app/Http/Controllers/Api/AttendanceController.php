<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the attendances.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Attendance::query()->with('user');

        // Filter by User ID if provided
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by Date Range or Single Date
        if ($request->has(['start_date', 'end_date'])) {
            $query->whereBetween('timestamp', [
                $request->start_date.' 00:00:00',
                $request->end_date.' 23:59:59',
            ]);
        } else {
            // Default: Filter by specific date (default: today)
            $date = $request->get('date', now()->toDateString());
            $query->whereDate('timestamp', $date);
        }

        $attendances = $query->latest('timestamp')->get();

        return AttendanceResource::collection($attendances);
    }
}
