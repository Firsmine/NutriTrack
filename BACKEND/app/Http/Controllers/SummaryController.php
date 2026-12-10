<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Provider;
use App\Models\Rating;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function summary(){
        $total_provider = Provider::count();
        $total_rating = Rating::count();
        $total_issue = Issue::count();
        $score = Rating::SUM('score');
        $average_score= $score/$total_rating;

        $summary = [
            'total_provider' => $total_provider,
            'total_rating'=>$total_rating,
            'total_issue'=>$total_issue,
            'average_score'=>$average_score
        ];
        return response()->json([
            'status'=>'success',
            'message'=>"Summary retrieved successful",
            'data'=>$summary
        ]);
    }
}
