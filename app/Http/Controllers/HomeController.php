<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Summary;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const EXAMPLE_TEXT = "Photosynthesis is the process by which green plants, algae, and some bacteria convert light energy into chemical energy. During photosynthesis, plants absorb carbon dioxide from the air and water from the soil. Using light energy captured by chlorophyll, they convert these inputs into glucose and oxygen. The glucose serves as food for the plant, while oxygen is released into the atmosphere as a byproduct. This process takes place in the chloroplasts, specifically within the thylakoid membranes. Chlorophyll is the green pigment that captures light energy. Photosynthesis is essential for life on Earth because it produces the oxygen we breathe and forms the base of the food chain for nearly all ecosystems. Without photosynthesis, most life forms could not survive. Scientists study photosynthesis to improve crop yields and to develop new forms of solar energy.";

    /**
     * Landing page + summarizer (accessible to guests and authenticated users).
     */
    public function index(Request $request): View
    {
        $result = $request->session()->get('summarize_result');
        $sourceText = $request->session()->get('summarize_source_text');

        $request->session()->forget(['summarize_result', 'summarize_source_text']);

        return view('home', compact('result', 'sourceText'))
            ->with('exampleText', self::EXAMPLE_TEXT);
    }

    /**
     * Authenticated dashboard: summarizer plus the user's recent history.
     */
    public function dashboard(Request $request): View
    {
        $recent = Summary::where('user_id', $request->user()->id)
            ->latest()
            ->limit(5)
            ->get();

        $result = $request->session()->get('summarize_result');
        $sourceText = $request->session()->get('summarize_source_text');
        $request->session()->forget(['summarize_result', 'summarize_source_text']);

        return view('dashboard', compact('recent', 'result', 'sourceText'))
            ->with('exampleText', self::EXAMPLE_TEXT);
    }
}
