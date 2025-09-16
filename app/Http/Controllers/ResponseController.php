<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ResponseController extends Controller
{
    public function SubmitResponse(Request $request,$tid,$sid,$did)
    {        
        $account = DB::table('user_accounts')->where('id',$tid)->first();
        $subject = DB::table('subjects')->where('id',$sid)->first();
        $moduleitem = DB::table('module_items')->where('itemid',$did)->first();        
        $discussions = DB::table('discussions')->where('id',$did)->first();

            $data = array();
            $data['userid'] = $account->id;
            $data['name'] = ucfirst($account->firstname) .' '. ucfirst($account->lastname) ;
            $data['type'] = $account->accounttype;
            $data['response'] = $request->response;
            $data['discussionid'] = $moduleitem->itemid;
            $data['photo'] = $account->photo;
            $data['created_at'] = Carbon::now();
            DB::table('discussion_responses')->insert($data);

            
        $gradestud = DB::table('grades')->where('type',"Discussion")->where('itemid',$moduleitem->itemid)->where('subjectid',$sid)->where('studentid',$tid)->get();
        if ($gradestud->isEmpty() && $account->accounttype == "Student") {
            $data1 = array();
            $data1['itemid'] = $did;
            $data1['subjectid'] = $sid;
            $data1['facultyid'] = $subject->tid;
            $data1['studentid'] = $tid;
            $data1['name'] = $discussions->name;
            $data1['type'] = "Discussion";
            $data1['grade'] = "0";
            $data1['fullname'] = ucfirst($account->lastname).', '.ucfirst($account->firstname);
            DB::table('grades')->insert($data1);            
        }
            return redirect()->back()->with('success',"Successfully Submitted Response");

    }
}
