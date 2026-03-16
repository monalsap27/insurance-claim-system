<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\Claim;
use App\Models\ClaimFile;
use App\Models\User;
use Illuminate\Support\Facades\DB;



class ClaimController extends Controller
{

    public function index()
    {
        $claims = Claim::with(['user','files'])->latest()->get();

        return response()->json($claims);
    }

    public function show($id)
    {
         $claim = Claim::with('files','user')->findOrFail($id);

    return response()->json($claim);
    }

    public function activities($id)
    {
        $logs = ActivityLog::where('claim_id',$id)
            ->with('user')
            ->latest()
            ->get();

        return response()->json($logs);
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'amount' => 'required|numeric'
        ]);

        $claim = Claim::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'amount' => $request->amount,
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Claim submitted',
            'data' => $claim
        ]);

    }

    public function uploadFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,png|max:2048'
        ]);

        $claim = Claim::findOrFail($id);

        $file = $request->file('file');

        $filename = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('uploads'), $filename);

        $path = 'uploads/'.$filename;

        ClaimFile::create([
            'claim_id' => $claim->id,
            'file_path' => $path
        ]);

        return response()->json([
            'message' => 'File uploaded successfully',
            'path' => $path
        ]);
    }

    public function verify(Request $request, $id)
    {
        $claim = Claim::findOrFail($id);

        if ($claim->status !== 'pending') {
            return response()->json([
                'message' => 'Claim already processed'
            ]);
        }

        $claim->status = 'verified';
        $claim->save();

        return response()->json([
            'message' => 'Claim verified'
        ]);
    }

    public function rejectVerification(Request $request,$id)
    {
        return DB::transaction(function () use ($id,$request){

            $claim = Claim::lockForUpdate()->findOrFail($id);

            if($claim->status !== 'pending'){
                return response()->json([
                    'message'=>'Claim already processed'
                ],400);
            }

            $claim->status = 'rejected';
            $claim->save();

            ActivityLog::create([
                'user_id'=>$request->user()->id,
                'action'=>'reject_verification',
                'description'=>'Verifier rejected claim #'.$claim->id
            ]);

            return response()->json([
                'message'=>'Claim rejected by verifier'
            ]);

        });
    }

    public function approve($id)
    {

        // dd(auth()->user());

        $claim = Claim::findOrFail($id);

        if ($claim->status !== 'verified') {
            return response()->json([
                'message' => 'Claim must be verified first'
            ], 400);
        }

        $claim->status = 'approved';
        $claim->save();

        return response()->json([
            'message' => 'Claim approved'
        ]);
    }

    public function reject(Request $request, $id)
    {
        $claim = Claim::findOrFail($id);

        if ($claim->status !== 'verified') {
            return response()->json([
                'message' => 'Claim must be verified first'
            ], 400);
        }

        $claim->status = 'rejected';
        $claim->save();

        return response()->json([
            'message' => 'Claim rejected'
        ]);
    }

}
