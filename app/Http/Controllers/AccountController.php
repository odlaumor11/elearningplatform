<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    //
    
    public function Admin(){
        return view('admin.admin');
    }
    
    public function AccountDeactivate($id){  
                $account = DB::table('user_accounts')->where('id',$id)->first();
               $data = array();
               $data['status'] = "Inactive"; 
               DB::table('user_accounts')->where('id',$id)->update($data);

        return redirect()->back()->with('success',"Successfully Inactive Account ");
    }
    public function AccountActive($id){  
                $account = DB::table('user_accounts')->where('id',$id)->first();
               $data = array();
               $data['status'] = "Active"; 
               DB::table('user_accounts')->where('id',$id)->update($data);

        return redirect()->back()->with('success',"Successfully Active Account");
    }
    public function AccountUnblock($id){  
                $account = DB::table('user_accounts')->where('id',$id)->first();
               $data = array();
               $data['status'] = "Active"; 
               DB::table('user_accounts')->where('id',$id)->update($data);

               
                $attempts = DB::table('login_attempts')->where('email',$account->email)->first();

                $data = array();
               $data['attempt'] = 0; 
               DB::table('login_attempts')->where('id',$attempts->id)->update($data);
        return redirect()->back()->with('success',"Successfully Unblock Account");
    }

    
    public function AccountReset($id){  
                $account = DB::table('user_accounts')->where('id',$id)->first();
               $data = array();
               $data['password'] = Hash::make(strtolower(str_replace(' ', '',$account->lastname.''.$account->accountid))); 
               DB::table('user_accounts')->where('id',$id)->update($data);
                $password = strtolower(str_replace(' ', '',$account->lastname.''.$account->accountid)); 
        return redirect()->back()->with('success','Password: '.$password.' successfully reset password ');
    }

    public function UpdateAccountPassword(Request $request,$id){  
               $data = array();
               $data['password'] = Hash::make($request->confirmpassword); 
               DB::table('user_accounts')->where('id',$id)->update($data);

        return redirect()->back()->with('success',"Successfully updated password");
    }
    public function UpdateAccount(Request $request,$id){  
        $pathfile = "none";
        if($request->has('file-inputs')){
            $file = $request->file('file-inputs');
            $extension = $file->getClientOriginalExtension();
            $filename = 'user-account.'.$extension;
            $path = 'accounts/'.$id.'/';
            $file->move($path,$filename);
            $pathfile = $path.''.$filename;
        }
        
        
               $data = array();
               if($pathfile != "none"){
               $data['photo'] = $pathfile;
               }
               $data['lastname'] = $request->lastname;
               $data['firstname'] = $request->firstname;
               $data['email'] = $request->email;
               $data['accountid'] = $request->id;       
               DB::table('user_accounts')->where('id',$id)->update($data);
        
        return redirect()->back()->with('success',"Successfully updated profile");
    }
    public function InsertAccount(Request $request){   
               $cntaccount = DB::table('user_accounts')->where('email',$request->email)->count();
                if($cntaccount > 0){
                    return redirect()->back()->with('error',"Email already in used");
                }
               $data = array();
               $data['photo'] = "none";
               $data['lastname'] = $request->lastname;
               $data['firstname'] = $request->firstname;
               $data['accounttype'] = $request->account;
               $data['email'] = $request->email;
               $data['password'] = Hash::make($request->password);
               $data['accountid'] = $request->id;        
               $data['status'] = "Active";                 
               $data['created_at'] = Carbon::now();
               DB::table('user_accounts')->insert($data);

               $account = DB::table('user_accounts')->where('email',$request->email)->first();

                if($account && Hash::check($request->password, $account->password)){

                    $path = public_path('accounts/' . $account->id); // e.g., public/accounts/folder_name
                    File::makeDirectory($path, 0755, true);
                    
                    if($request->account == "Teacher"){
                        return redirect()->route('dashboard',['id'=>$account->id]);

                    }
                    elseif($request->account == "Student"){
                        return redirect()->route('dashboard',$account->id);

                    }
                }
          }
          
    public function AccountAdmin($id){
        return $this->SelectedAccount("admin",$id);
    }
    public function AccountTeacher($id){
        return $this->SelectedAccount("teacher",$id);
    }
    public function AccountStudent($id){
        return $this->SelectedAccount("student",$id);
    }
    
    public function SelectedAccount($accounttype,$id){
        $account = DB::table('user_accounts')->where('id',$id)->first();
        $accounts = DB::table('user_accounts')->where('accounttype',$accounttype)->get();

        return view('admin.account',compact('accounts','account','accounttype'));
    }
    
    public function AllSubject($id){
        $account = DB::table('user_accounts')->where('id',$id)->first();
        $subjectspub = DB::table('subjects')->get();
        return view('admin.allsubject',compact('account','subjectspub'));
    }

    
    public function AdminProfile($id){
        $account = DB::table('user_accounts')->where('id',$id)->first();

        return view('admin.profile',compact('account'));
        
    }
    public function TeacherProfile($id){
        $account = DB::table('user_accounts')->where('id',$id)->first();

        return view('teacher.profile',compact('account'));
        
    }
    public function StudentProfile($id){
        $account = DB::table('user_accounts')->where('id',$id)->first();

        return view('student.profile',compact('account'));
        
    }
}
