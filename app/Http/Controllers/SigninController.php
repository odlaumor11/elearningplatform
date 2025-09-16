<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SigninController extends Controller
{
    //
    public function SignIn(Request $request){
        
        $account = DB::table('user_accounts')->where('email',$request->email)->first();
        if($account && Hash::check($request->password, $account->password)){

            $inactiveaccount = DB::table('user_accounts')->where('email',$request->email)->first();
            if($inactiveaccount->status == "Inactive"){
                return redirect()->back()->with('error',"Account is Deactivated");
            }
            $blockaccount = DB::table('user_accounts')->where('email',$request->email)->first();
            if($blockaccount->status == "Blocked"){
                return redirect()->back()->with('error',"Account is Blocked");
            }
            
            $attempt = DB::table('login_attempts')->where('email',$request->email)->first();
            if($account == NULL){
                
                if($attempt == NULL){
                    $data = array();
                $data['email'] = $request->email; 
                $data['attempt'] = 1; 
                DB::table('login_attempts')->insert($data);
                }
                else{
                    $data = array();
                $data['email'] = $request->email; 
                $data['attempt'] = $attempt->attempt + 1; 
                DB::table('login_attempts')->where('id',$attempt->id)->update($data);
                }
                $attempts = DB::table('login_attempts')->where('email',$request->email)->first();
                if($attempts != NULL){
                    if($attempts->attempt >= 3){
                        $countemail = DB::table('user_accounts')->where('email',$request->email)->first();
                        $data = array();
                        $data['status'] = "Blocked"; 
                        DB::table('user_accounts')->where('id',$countemail->id)->update($data);
                    }
                }
                return redirect()->back()->with('error',"Username and password not match");
            }
            else{
                if($attempt == NULL){
                    $data = array();
                $data['email'] = $request->email; 
                $data['attempt'] = 0; 
                DB::table('login_attempts')->insert($data);
                }            
                    $attempts = DB::table('login_attempts')->where('email',$request->email)->first();

                    $data = array();
                $data['attempt'] = 0; 
                DB::table('login_attempts')->where('id',$attempts->id)->update($data);

            }
            
            if($account->accounttype == "Admin"){ 
                $studentcount = DB::table('user_accounts')->where('accounttype',"Student")->count();
                $teachercount = DB::table('user_accounts')->where('accounttype',"Teacher")->count();
                $admincount = DB::table('user_accounts')->where('accounttype',"Admin")->count();
                $subjectscount = DB::table('subjects')->count();
                $allaccount = DB::table('user_accounts')->get();
                return view('admin.dashboard',compact('account','subjectscount','allaccount','studentcount','teachercount','admincount'));
            }
            elseif($account->accounttype == "Teacher"){
                $subjectspub = DB::table('subjects')->where('tid',$account->id)->get();
                $settings = DB::table('subject_settings')->get();
                return view('teacher.dashboard',compact('account','subjectspub','settings'));

            }
            elseif($account->accounttype == "Student"){
                $studsubjects = DB::table('student_subjects')->where('studid',$account->id)->get();
                $subjects = DB::table('subjects')->get();
                $settings = DB::table('subject_settings')->get();
                return view('student.dashboard',compact('account','studsubjects','subjects','settings'));
            }
        }
        else{
            return Redirect()->back()->with('error', 'Invalid Credentials');
        }
    }
    
    public function Dashboard($id){
        $account = DB::table('user_accounts')->where('id',$id)->first();
        if($account == NULL){
            return redirect()->back()->with('error',"Username and password not match");
        }
        if($account->accounttype == "Admin"){
            $acc = DB::table('user_accounts')->get();
            $studentcount = DB::table('user_accounts')->where('accounttype',"Student")->count();
            $teachercount = DB::table('user_accounts')->where('accounttype',"Teacher")->count();
            $admincount = DB::table('user_accounts')->where('accounttype',"Admin")->count();
            $subjectscount = DB::table('subjects')->count();
            $allaccount = DB::table('user_accounts')->get();
            return view('admin.dashboard',compact('account','acc','studentcount','teachercount','admincount','subjectscount','allaccount'));
        }
        elseif($account->accounttype == "Teacher"){
            $subjectspub = DB::table('subjects')->where('tid',$account->id)->get();
            $settings = DB::table('subject_settings')->get();
            return view('teacher.dashboard',compact('account','subjectspub','settings'));

        }
        elseif($account->accounttype == "Student"){
            $studsubjects = DB::table('student_subjects')->where('studid',$account->id)->get();
            $subjects = DB::table('subjects')->get();
            $settings = DB::table('subject_settings')->get();
            return view('student.dashboard',compact('account','studsubjects','subjects','settings'));
        }
    }
    public function SignUp(Request $request){
            return view('signup');
    }
    
}
