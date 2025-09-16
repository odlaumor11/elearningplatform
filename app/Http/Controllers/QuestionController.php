<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class QuestionController extends Controller
{
    public function FastGrader($uid,$sid,$iid){
        $account = DB::table('user_accounts')->where('id',$uid)->first();
        $subject = DB::table('subjects')->where('id',$sid)->first();
        $moduleitem = DB::table('module_items')->where('id',$iid)->first();
        // $setting = DB::table('subject_settings')->where('sid',$subject->id)->first();    
        // $teacher = DB::table('user_accounts')->where('id',$uid)->first();
        // $student = DB::table('student_subjects')->where('subid',$sid)->get();
        // $accounts = DB::table('user_accounts')->get();
        // $modules = DB::table('modules')->where('subid',$sid)->orderby('index','asc')->get();
        $assignments = DB::table('assignments')->where('id',$moduleitem->itemid)->first();
        $quizzes = DB::table('quizzes')->where('id',$moduleitem->itemid)->first();
        $files = DB::table('files')->where('id',$moduleitem->itemid)->first();
        $discussions = DB::table('discussions')->where('id',$moduleitem->itemid)->first();

        $student = DB::table('student_subjects')->where('subid',$sid)->orderby('fullname','ASC')->get();

        if($moduleitem->itemtype == "Assignment"){
            $gradestud = DB::table('grades')->where('type',"Assignment")->where('itemid',$moduleitem->itemid)->where('subjectid',$sid)->where('facultyid',$uid)->orderby('fullname','ASC')->get();
            $currentstud = DB::table('grades')->where('type',"Assignment")->where('itemid',$moduleitem->itemid)->where('subjectid',$sid)->where('facultyid',$uid)->orderby('fullname','ASC')->first();
            $submissions = DB::table('assignment_submissions')->where('studid',$currentstud->studentid)->where('assignmentid',$moduleitem->itemid)->where('subjectid',$sid)->orderby('created_at','asc')->get(); 
            $currentfiles =DB::table('assignment_submissions')->where('studid',$currentstud->studentid)->where('assignmentid',$moduleitem->itemid)->where('subjectid',$sid)->orderby('created_at','asc')->first(); 
            return view('teacher.fastgrade',compact('currentfiles','currentstud','submissions','gradestud','student','account','subject','moduleitem','discussions','files','quizzes','assignments'));
           
        }
        elseif($moduleitem->itemtype == "Discussion"){  
            $gradestud = DB::table('grades')->where('type',"Discussion")->where('itemid',$moduleitem->itemid)->where('subjectid',$sid)->where('facultyid',$uid)->orderby('fullname','ASC')->get(); 
            $currentstud = DB::table('grades')->where('type',"Discussion")->where('itemid',$moduleitem->itemid)->where('subjectid',$sid)->where('facultyid',$uid)->orderby('fullname','ASC')->first();           
            return view('teacher.fastgrade',compact('currentstud','gradestud','student','account','subject','moduleitem','discussions','files','quizzes','assignments'));

        }



        

    }
    public function TakeQuiz($uid,$sid,$iid){

        $account = DB::table('user_accounts')->where('id',$uid)->first();
        $subject = DB::table('subjects')->where('id',$sid)->first();
        $moduleitem = DB::table('module_items')->where('id',$iid)->first();
        $quizzes = DB::table('quizzes')->where('id',$moduleitem->itemid)->first();
        $questions = DB::select('
    SELECT 
        q.id AS id, 
        q.code AS code, 
        q.question AS question
    FROM quiz_questions qq 
    JOIN questions q ON qq.questionid = q.id
    WHERE qq.quizid = '.$moduleitem->itemid); 
    
        $ques = DB::table('quiz_questions')->where('quizid',$moduleitem->itemid)->get(); 
        $questionscount = $ques->count();
        return view('student.quizstart',compact('questionscount','account','subject','moduleitem','quizzes','questions'));

    }
    public function InsertQuestion(Request $request,$tid,$sid,$qid)
    {        
            $data = array();
            $data['code'] = $request->code;
            $data['type'] = $request->type;
            $data['question'] = $request->question;
            DB::table('questions')->insert($data);

            $questions = DB::table('questions')->orderby('id','desc')->first();

            $data = array();
            $data['quizid'] = $qid;
            $data['questionid'] = $questions->id;
            DB::table('quiz_questions')->insert($data);
            
            $data = array();
            $data['questionid'] = $questions->id;
            $data['choices'] = $request->choice1;
            $data['answer'] = $request->check1 === "on" ? 1 : 0;
            DB::table('choices')->insert($data);

            $data = array();
            $data['questionid'] = $questions->id;
            $data['choices'] = $request->choice2;
            $data['answer'] = $request->check2 === "on" ? 1 : 0;
            DB::table('choices')->insert($data);

            $data = array();
            $data['questionid'] = $questions->id;
            $data['choices'] = $request->choice3;
            $data['answer'] = $request->check3 === "on" ? 1 : 0;
            DB::table('choices')->insert($data);
            
            $data = array();
            $data['questionid'] = $questions->id;
            $data['choices'] = $request->choice4;
            $data['answer'] = $request->check4 === "on" ? 1 : 0;
            DB::table('choices')->insert($data);

            return redirect()->back()->with('success',"Successfully Created New Question");

    }
    
}
