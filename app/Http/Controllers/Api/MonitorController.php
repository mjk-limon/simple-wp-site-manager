<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WpSite;
use Illuminate\Support\Facades\Log;

class MonitorController extends Controller
{
    public function receiveStatus(Request $request)
    {
        try {
            $request->validate([
                'domain' => 'required|string',
                'status' => 'required|numeric',
                'log_message' => 'nullable|string',
            ]);

            $site = WpSite::where('domain', $request->domain)->first();

            if (!$site) {
                return response()->json([], 404);
            }

            $site->update(['status' => $request->status]);
            Log::info("Status Update for {$site->domain}: {$request->status}. Message: {$request->log_message}");

            return response()->json([], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
