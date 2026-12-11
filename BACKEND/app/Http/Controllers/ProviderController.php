<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProviderController extends Controller
{
    public function index(Request $request){
        $admin = $request->user()->where('role', 'administrator');
        if (!$admin){
            return response()->json([
                'status'=>'Error',
                'message'=>'Unauthenticated',
            ], 401);
        }
        $providers = Provider::get();
        return response()->json([
            'status'=>'Success',
            'message'=>'Providers retrieved successful',
            'data'=>$providers
        ], 200);
    }
    public function show(Request $request, $id){
        $admin = $request->user()->where('role', 'administrator');
        if (!$admin){
            return response()->json([
                'status'=>'Error',
                'message'=>'Unauthenticated',
            ], 401);
        }
        $provider = Provider::findOrFail($id);
        return response()->json([
            'status'=>'Success',
            'message'=>'Provider retrieved successful',
            'data'=>$provider
        ], 200);
    }
    public function store(Request $request){
        $admin = $request->user()->where('role', 'administrator');
        if (!$admin){
            return response()->json([
                'status'=>'Error',
                'message'=>'Unauthenticated',
            ], 401);
        }
        $data = $request->validate([
            'name'=>'required|string',
            'contact_person'=>'required|string',
            'phone'=>'required|numeric',
            'email'=>'required|email|unique:providers,email',
            'address'=>'required|string'
        ]);
        $provider = Provider::create($data);
        return response()->json([
            'status'=>'Success',
            'message'=>'Provider created successful',
            'data'=>$provider
        ], 201);
    }
    public function update(Request $request,  $id){
        $admin = $request->user()->where('role', 'administrator');
        if (!$admin){
            return response()->json([
                'status'=>'Error',
                'message'=>'Unauthenticated',
            ], 401);
        }
        $data = $request->validate([
            'name'=>'nullable|string',
            'contact_person'=>'nullable|string',
            'phone'=>'nullable|numeric',
            'email'=>['nullable', 'email', Rule::unique('providers', 'email')->ignore($id),],
            'address'=>'nullable|string',
            'status'=>'nullable|in:active,inactive'
        ]);
        $provider = Provider::findOrFail($id);
        $provider->update($data);
        return response()->json([
            'status'=>'Success',
            'message'=>'Provider updated successful',
            'data'=>$provider
        ], 200);
    }
    public function destroy(Request $request, $id){
        $admin = $request->user()->where('role', 'administrator');
        if (!$admin){
            return response()->json([
                'status'=>'Error',
                'message'=>'Unauthenticated',
            ], 401);
        }
        $provider = Provider::findOrFail($id);
        $provider->delete();
        return response()->json([
            'status'=>'Success',
            'message'=>'Provider deleted successful',
        ], 200);
    }
}
