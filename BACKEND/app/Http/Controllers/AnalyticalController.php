<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Issue;
use App\Models\Provider;
use App\Models\Rating;
use Illuminate\Http\Request;

class AnalyticalController extends Controller
{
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
