<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Issue;
use App\Models\Provider;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticalController extends Controller
{
    public function baseProviderQuery(){
        $ratingStats = DB::table('ratings')
            ->select('activity_id',
                DB::raw('COUNT(*) as ratings_count'),
                DB::raw('SUM(score) as score_raw')
            )->groupBy('activity_id');
        $issueStats = DB::table('issues')
            ->select('activity_id',
                DB::raw('COUNT(*) as issues_count')
            )->groupBy('activity_id');
        return DB::table('providers')->whereNull('providers.deleted_at')
            ->leftJoin('activities', 'activities.provider_id', '=', 'providers.id')
            ->leftJoinSub($ratingStats, 'r_stats', function ($join) {
                $join->on('r_stats.activity_id', '=', 'activities.id');
            })
            ->leftJoinSub($issueStats, 'i_stats', function ($join) {
                $join->on('i_stats.activity_id', '=', 'activities.id');
            })
            ->select(
                'providers.id as provider_id',
                'providers.name as provider_name',
                DB::raw('COALESCE(ROUND(SUM(r_stats.score_sum) / NULLIF(SUM(r_stats.ratings_count), 0), 2), 0) as score'),
                DB::raw('COALESCE(SUM(r_stats.ratings_count), 0) as total_ratings'),
                DB::raw('COALESCE(SUM(i_stats.issues_count), 0) as total_issues')
            )
            ->groupBy('providers.id', 'providers.name');
    }
    public function score(){
        $provider = Provider::get(['id','name']);
        return response()->json([
            'status'=>'Success',
            'message'=>"Provider’s scores retrieved successful",
            'data'=>[
                'provider' =>$provider->map(function($item){
                    $provider_issue = Provider::with('activity.issue')->count();
                    $provider_rating = Provider::with('activity.rating')->count();
                    $query = Rating::with('activity');
                    $score = $query->SUM('score');
                    return[
                    'provider_id'=>$item->id,
                    'provider_name'=>$item->name,
                    'score' =>$score,
                    'total_ratings' =>$provider_rating,
                    'total_issues' =>$provider_issue
                ];
                }),
                ]
        ], 200);
    }
    public function ranking(){
        $provider = Provider::get(['id','name']);
        return response()->json([
            'status'=>'Success',
            'message'=>"Provider’s ranking retrieved successful",
            'data'=>[
                'provider' =>$provider->map(function($item){
                    $provider_issue = Provider::with('activity.issue')->count();
                    $provider_rating = Provider::with('activity.rating')->count();
                    $query = Rating::with('activity');
                    $score = $query->SUM('score');
                    return[
                    'provider_id'=>$item->id,
                    'provider_name'=>$item->name,
                    'score' =>$score,
                    'total_rating' =>$provider_rating,
                    'total_issue' =>$provider_issue
                ];
                }),
                ]
        ], 200);
    }
    public function problematic(){
        $provider = Provider::get(['id','name']);
        return response()->json([
            'status'=>'Success',
            'message'=>"Problematic provider retrieved successful",
            'data'=>[
                'provider' =>$provider->map(function($item){
                    $provider_issue = Provider::with('activity.issue')->count();
                    $provider_rating = Provider::with('activity.rating')->count();
                    $query = Rating::with('activity');
                    $score = $query->SUM('score');
                    return[
                    'provider_id'=>$item->id,
                    'provider_name'=>$item->name,
                    'score' =>$score,
                    'total_rating' =>$provider_rating,
                    'total_issue' =>$provider_issue
                ];
                }),
                ]
        ], 200);
    }

    public function scoreFail(){
        $query = Rating::with('activity');
        $score = $query->selectRaw('SUM(score) as score')->groupBy('activity_id')->get();
        $score->map(function($item){
            return[
            'provider_id'=>$item->id,
            'provider_name'=>$item->name];
        });
        return response()->json([
            'status'=>'Success',
            'message'=>"Provider’s scores retrieved successful",
            'data'=>$score
        ], 200);



        // $provider_id = Provider::get('id');
        // $provider_name = Provider::get('name');
        $providers = Provider::with('activity');
        $data= $providers->get();
        // $activity = Activity::with(['rating','issue'])->get();
        // $score = $activity
        //     ->selectRaw('category_id, SUM(amount) as amount')
        //     ->groupBy('category_id')
        //     ->get();
        $data->map(function($providers){
            foreach($providers as $provider){
                return $data = [
                    'provider_id'=>$provider->id,
                    'provider_name'=>$provider->name,
                ];
            }
        });

        return response()->json([
            'status'=>'Success',
            'message'=>"Provider’s scores retrieved successful",
            'data'=>$score
        ], 200);
    }

    public function problematicFail(){
        $query =Activity::with('ranking.score')->whereHas('provider');
        $score = $query->orderBy('score', 'desc');
        return response()->json([
            'status'=>'Success',
            'message'=>"Problematic providers retrieved successful",
            'data'=>$score
        ], 200);
    }
}
