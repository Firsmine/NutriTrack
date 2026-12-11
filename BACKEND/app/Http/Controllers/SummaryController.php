<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Provider;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SummaryController extends Controller
{
    public function summary(){
        $totalProvider = DB::table('providers')->whereNull('deleted_at')->count();
        $totalRating = Rating::count();
        $totalIssue = Issue::count();
        // $score = Rating::SUM('score');
        // $average_score= $score/$total_rating;
        $averageScore = DB::table('ratings')->avg('score');

        return response()->json([
            'status' => 'success',
            'message' => 'Summary retrieved successful',
            'data' => [
                'total_provider' => (int) $totalProvider,
                'total_ratings' => (int) $totalRating,
                'total_issues' => (int) $totalIssue,
                'average_score' => round((float) ($averageScore ?? 0), 2),
            ],
        ], 200);
    }
}
