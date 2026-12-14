<?php

namespace App\Http\Controllers;

use App\Models\Summary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * List the authenticated user's past summaries.
     */
    public function index(Request $request): View
    {
        $summaries = Summary::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('history.index', compact('summaries'));
    }

    /**
     * Show a single summary (owner only).
     */
    public function show(Request $request, Summary $summary): View
    {
        Gate::authorize('view', $summary);

        return view('history.show', compact('summary'));
    }

    /**
     * Delete a summary (owner only).
     */
    public function destroy(Request $request, Summary $summary): RedirectResponse
    {
        Gate::authorize('delete', $summary);

        $summary->delete();

        return redirect()
            ->route('history.index')
            ->with('status', 'Summary deleted.');
    }
}
