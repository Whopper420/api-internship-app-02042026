<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Internship;
use App\Models\Application;
use App\Models\ActivityLog;

class AppController extends Controller
{


public function testingappmigrating(Request $request)
{
    $failedReason = null;
    $logUserId = null;

    try {
        $application = DB::transaction(function () use ($request, &$failedReason, &$logUserId) {
            // a) user exists
            $user = User::find($request->users_id);

            if (!$user) {
                $failedReason = 'User not found (ID: ' . $request->users_id . ')';
                $logUserId = null;
                throw new \Exception("User not found");
            }

            $logUserId = $user->id;

            // b) internship valid
            $internship = Internship::find($request->internships_id);

            if (!$internship) {
                $failedReason = 'Internship not found';
                throw new \Exception("Internship not found");
            }

            // c) user allowed (not applied already)
            $exists = Application::where('users_id', $request->users_id)
                ->where('internships_id', $request->internships_id)
                ->exists();

            if ($exists) {
                $failedReason = 'Already applied';
                throw new \Exception("Already applied");
            }

            // create application
            return Application::create([
                'users_id' => $request->users_id,
                'group_id' => $request->group_id,
                'internships_id' => $request->internships_id,
                'approved_at' => null,
                'motivation_letter' => $request->motivation_letter
            ]);
        });

        return response()->json([
            'message' => 'Application created',
            'application' => $application
        ], 201);
    } catch (\Exception $e) {
        if ($failedReason) {
            ActivityLog::create([
                'user_id' => $logUserId,
                'action' => 'application_failed',
                'description' => $failedReason,
                'model_type' => 'Application',
            ]);
        }

        return response()->json([
            'error' => $e->getMessage()
        ], 400);
    }
}
}