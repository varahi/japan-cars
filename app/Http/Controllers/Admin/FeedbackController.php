<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    private const PAGINATION = 20;

    /**
     * Display a listing of the resource.
     */
    public function callbackIndex()
    {
        $typeId = config('appeal_types.feedback_call_id');
        $feedbacks = Feedback::where('appeal_type', $typeId)
            ->orderBy('id', 'desc')
            ->paginate(self::PAGINATION);

        return view('admin.feedbacks.callbacks', compact('feedbacks'));
    }

    public function calculateIndex()
    {
        $typeId = config('appeal_types.calculate_id');
        $feedbacks = Feedback::where('appeal_type', $typeId)
            ->orderBy('id', 'desc')
            ->paginate(self::PAGINATION);

        return view('admin.feedbacks.calculates_simple', compact('feedbacks'));
    }

    public function requestIndex()
    {
        $typeId = config('appeal_types.request_id');
        $feedbacks = Feedback::where('appeal_type', $typeId)
            ->orderBy('id', 'desc')
            ->paginate(self::PAGINATION);

        return view('admin.feedbacks.requests', compact('feedbacks'));
    }

    public function requestTransportationIndex()
    {
        $typeId = config('appeal_types.request_transportation_id');
        $feedbacks = Feedback::where('appeal_type', $typeId)
            ->orderBy('id', 'desc')
            ->paginate(self::PAGINATION);

        return view('admin.feedbacks.transportation_requests', compact('feedbacks'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return redirect()->route('admin.feedbacks.callbacks')->with('success', __('messages.deleted_successfully'));
    }
}
