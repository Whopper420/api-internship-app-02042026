<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Application;
use App\Models\Evaluation;

class CommentController extends Controller
{
    public function storeApplicationComment(Request $request, $applicationId)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'comment' => 'required|string',
        ]);

        $application = Application::findOrFail($applicationId);

        $comment = $application->comments()->create([
            'user_id' => $request->user_id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'message' => 'Comment added to application',
            'comment' => $comment
        ], 201);
    }

    public function getApplicationComments($applicationId)
    {
        $application = Application::with('comments.user')->findOrFail($applicationId);

        return response()->json([
            'application' => $application,
            'comments' => $application->comments
        ]);
    }

    public function storeEvaluationComment(Request $request, $evaluationId)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'comment' => 'required|string',
        ]);

        $evaluation = Evaluation::findOrFail($evaluationId);

        $comment = $evaluation->comments()->create([
            'user_id' => $request->user_id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'message' => 'Comment added to evaluation',
            'comment' => $comment
        ], 201);
    }

    public function getEvaluationComments($evaluationId)
    {
        $evaluation = Evaluation::with('comments.user')->findOrFail($evaluationId);

        return response()->json([
            'evaluation' => $evaluation,
            'comments' => $evaluation->comments
        ]);
    }
}
