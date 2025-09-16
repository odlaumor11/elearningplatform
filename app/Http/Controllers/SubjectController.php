<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
    //
    
    public function StudentSubject($uid,$subid){
            $account = DB::table('user_accounts')->where('id',$uid)->first();
            $subject = DB::table('subjects')->where('id',$subid)->first();
            $teacher = DB::table('user_accounts')->where('id',$subject->tid)->first();
            $student = DB::table('student_subjects')->where('subid',$subid)->get();
            $accounts = DB::table('user_accounts')->get();
            $modules = DB::table('modules')->where('subid',$subid)->orderby('index','asc')->get();
            $moduleitems = DB::table('module_items')->orderby('index','asc')->get();
            $assignments = DB::table('assignments')->where('subjectid',$subid)->get();
            $quizzes = DB::table('quizzes')->where('subjectid',$subid)->get();
            $files = DB::table('files')->where('subjectid',$subid)->get();
            $discussions = DB::table('discussions')->where('subjectid',$subid)->get();

        return view('student.subject',compact('assignments','quizzes','files','discussions','account','accounts','subject','teacher','student','moduleitems','modules'));

    }
    public function StudentAllSubject($id){
        $account = DB::table('user_accounts')->where('id',$id)->first();
        $studsubjects = DB::table('student_subjects')->where('studid',$account->id)->get();
        $subjects = DB::table('subjects')->get();
        return view('student.allsubject',compact('account','studsubjects','subjects'));

    }
    public function TeacherSubject($tid,$sid){
        $account = DB::table('user_accounts')->where('id',$tid)->first();
        $subject = DB::table('subjects')->where('id',$sid)->first();
        $setting = DB::table('subject_settings')->where('sid',$subject->id)->first();    
        $teacher = DB::table('user_accounts')->where('id',$tid)->first();
        $student = DB::table('student_subjects')->where('subid',$sid)->get();
        $accounts = DB::table('user_accounts')->get();
        $modules = DB::table('modules')->where('subid',$sid)->orderby('index','asc')->get();
        $moduleitems = DB::table('module_items')->orderby('index','asc')->get();
        $assignments = DB::table('assignments')->where('subjectid',$sid)->get();
        $quizzes = DB::table('quizzes')->where('subjectid',$sid)->get();
        $files = DB::table('files')->where('subjectid',$sid)->get();
        $discussions = DB::table('discussions')->where('subjectid',$sid)->get();

        return view('teacher.subject',compact('assignments','quizzes','files','discussions','account','accounts','subject','teacher','student','setting','moduleitems','modules'));

    }
    
    public function TeacherAllSubject($id){
        $account = DB::table('user_accounts')->where('id',$id)->first();
        $subjectspub = DB::table('subjects')->where('tid',$id)->get();
        return view('teacher.allsubject',compact('account','subjectspub'));

    }
    public function InsertSubject(Request $request,$id){
        $data = array();
        $data['title'] = $request->title;
        $data['description'] = $request->description;
        $data['grade'] = $request->grade;
        $data['section'] = $request->section;   
        $data['tid'] = $id;          
        $data['status'] = "Active";          
        $data['created_at'] = Carbon::now();
        DB::table('subjects')->insert($data);

        $subject = DB::table('subjects')->latest('id')->first();
        
        $codes = [];
        while(count($codes)<6){
            $code = Str::upper(Str::random(6));

            if(!in_array($code,$codes)){
                $codes[]=$code;
            }
        }
        $data1 = array();
        $data1['image'] = "none";
        $data1['start'] = "";
        $data1['end'] = "";
        $data1['code'] = $code;      
        $data1['published'] = "No";     
        $data1['sid'] = $subject->id;       
        $data1['created_at'] = Carbon::now();
        DB::table('subject_settings')->insert($data1);

        return redirect()->route('teachersubject',['tid'=>$id,'sid'=>$subject->id]);
    }
    
    public function EnrollStudent(Request $request,$id){
        
        $subject = DB::table('subject_settings')->where('code',$request->code)->first();

        $studsub = DB::table('student_subjects')->where('studid',$id)->where('subid',$subject->sid)->count();
        if($studsub > 0){
            return redirect()->back()->with('info',"You are currently enrolled to subject");
        }
        $account = DB::table('user_accounts')->where('id',$id)->first();

        $data = array();
        $data['status'] = "Active";
        $data['subid'] = $subject->sid;
        $data['studid'] = $id;
        $data['fullname'] = ucfirst($account->lastname).', '.ucfirst($account->firstname);
        $data['created_at'] = Carbon::now();
        DB::table('student_subjects')->insert($data);

        
        return redirect()->back()->with('success',"Successfully enrolled to subject");

    }
    public function UpdateSubjectSetting(Request $request,$id){
        $pathfile = "none";
        if($request->has('file-inputs')){
            $file = $request->file('file-inputs');
            $extension = $file->getClientOriginalExtension();
            $filename = 'subjphoto.'.$extension;
            $path = 'subjects/'.$id.'/';
            $file->move($path,$filename);
            $pathfile = $path.''.$filename;
        }
        $subject = DB::table('subject_settings')->where('id',$id)->first();

        $data = array();
        if($pathfile != "none"){
        $data['image'] = $pathfile;
        }
        $data['start'] = $request->start;
        $data['end'] = $request->end;
        $data['published'] = $request->publish;
        DB::table('subject_settings')->where('id',$subject->id)->update($data);
        
        $data = array();
        $data['title'] = $request->title;
        $data['description'] = $request->description;
        $data['grade'] = $request->grade;
        $data['section'] = $request->section;
        DB::table('subjects')->where('id',$subject->sid)->update($data);

        return redirect()->back()->with('success',"Successfully Updated Subject Settings");
    }
}
