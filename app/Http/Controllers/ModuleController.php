<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ModuleController extends Controller
{
    //
    public function AssignmentSubmit(Request $request,$uid,$sid ){
        $data = array();
        $data['subjectid'] = $sid;
        $data['assignmentid'] = $request->assid;
        $filename = "";
        if($request->has('file-inputs')){
            $file = $request->file('file-inputs');
            $filename = $file->getClientOriginalName();
            $path = 'subjects/'.$sid.'/assignments/'.$uid.'/';
            $file->move($path,$filename);
            $pathfile = $path.''.$filename;
        }
        $data['filename'] = $filename;
        $data['path'] = 'subjects/'.$sid.'/assignments/'.$uid.'/'.$filename;
        $data['studid'] = $uid;
        $data['created_at'] =  Carbon::now();;
        DB::table('assignment_submissions')->insert($data);

        $assignments = DB::table('assignments')->where('id',$request->assid)->first();
        $subjects = DB::table('subjects')->where('id',$sid)->first();
        $account = DB::table('user_accounts')->where('id',$uid)->first();

        $gradestud = DB::table('grades')->where('type',"Assignment")->where('itemid',$request->assid)->where('subjectid',$sid)->where('studentid',$uid)->get();
        if ($gradestud->isEmpty()) {
            $data1 = array();
            $data1['itemid'] = $request->assid;
            $data1['subjectid'] = $sid;
            $data1['facultyid'] = $subjects->tid;
            $data1['studentid'] = $uid;
            $data1['fullname'] = ucfirst($account->lastname).', '.ucfirst($account->firstname);
            $data1['name'] = $assignments->name;
            $data1['type'] = "Assignment";
            $data1['grade'] = "0";
            DB::table('grades')->insert($data1);            
        }

        return redirect()->back()->with('success',"Successfully Submitted Assignment");
    }
    public function DiscussionResponse($uid,$sid,$did){
        $account = DB::table('user_accounts')->where('id',$uid)->first();
        $subject = DB::table('subjects')->where('id',$sid)->first();
        $moduleitem = DB::table('module_items')->where('id',$did)->first();
        $discussions = DB::table('discussions')->where('id',$moduleitem->itemid)->first();
        $responses = DB::table('discussion_responses')->where('discussionid',$moduleitem->itemid)->get(); 
        $discussioncount = $responses->count();

        
        if($account->accounttype == "Teacher"){
            return view('teacher.discussionresponse',compact('account','subject','moduleitem','discussions','discussioncount','responses'));
        }
        
        elseif($account->accounttype == "Student"){
     
            return view('student.discussionresponse',compact('account','subject','moduleitem','discussions','discussioncount','responses'));
        }

    }
    public function QuizQuestionItem($uid,$sid,$iid){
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
        return view('teacher.quizquestions',compact('questionscount','account','subject','moduleitem','quizzes','questions'));

    }
    public function UpdateItem(Request $request,$uid,$sid,$iid){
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

        if($moduleitem->itemtype == "Assignment"){
            $data = array();
            $data['name'] = $request->name;
            $data['content'] = $request->content;
            $data['attempts'] = $request->attempts;
            $data['available'] = $request->available;
            $data['until'] = $request->until;
            DB::table('assignments')->where('id',$moduleitem->itemid)->update($data);

            
            $data1 = array();
            $data1['name'] = $request->name;
            DB::table('module_items')->where('itemid',$moduleitem->itemid)->where('itemtype','Assignment')->update($data1);
        }
        elseif($moduleitem->itemtype == "Quiz"){
        
            $data = array();
            $data['name'] = $request->name;
            $data['content'] = $request->content;
            $data['attempts'] = $request->attempts;
            $data['seequizresponse'] = $request->seeresult === "on" ? 1 : 0;
            $data['showonequestionatatime'] = $request->onequestion === "on" ? 1 : 0;
            $data['available'] = $request->available;
            $data['until'] = $request->until;
            $data['timelimit'] = $request->timelimit;
            DB::table('quizzes')->where('id',$moduleitem->itemid)->update($data);

            
            $data1 = array();
            $data1['name'] = $request->name;
            DB::table('module_items')->where('itemid',$moduleitem->itemid)->where('itemtype','Quiz')->update($data1);

        }
         elseif($moduleitem->itemtype == "Discussion"){
            $data = array();
            $data['name'] = $request->name;
            $data['content'] = $request->content;
            $data['available'] = $request->available;
            $data['until'] = $request->until;
            DB::table('discussions')->where('id',$moduleitem->itemid)->update($data);

            
            $data1 = array();
            $data1['name'] = $request->name;
            DB::table('module_items')->where('itemid',$moduleitem->itemid)->where('itemtype','Discussion')->update($data1);
        }

        
        return redirect()->route('teachersubject',['uid' => $uid, 'sid' => $sid])->with('success',"Successfully Updated ".$moduleitem->itemtype."");

    }
    public function EditItem($uid,$sid,$iid){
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



        
        return view('teacher.edititem',compact('account','subject','moduleitem','discussions','files','quizzes','assignments'));

    }
    public function ViewItem($uid,$sid,$iid,$type){
        $account = DB::table('user_accounts')->where('id',$uid)->first();
        $subject = DB::table('subjects')->where('id',$sid)->first();
        $moduleitem = DB::table('module_items')->where('itemid',$iid)->where('itemtype',$type)->first();
        // $setting = DB::table('subject_settings')->where('sid',$subject->id)->first();    
        // $teacher = DB::table('user_accounts')->where('id',$uid)->first();
        // $student = DB::table('student_subjects')->where('subid',$sid)->get();
        // $accounts = DB::table('user_accounts')->get();
        // $modules = DB::table('modules')->where('subid',$sid)->orderby('index','asc')->get();
        $assignments = DB::table('assignments')->where('id',$moduleitem->itemid)->first();
        $quizzes = DB::table('quizzes')->where('id',$moduleitem->itemid)->first();
        $files = DB::table('files')->where('id',$moduleitem->itemid)->first();
        $discussions = DB::table('discussions')->where('id',$moduleitem->itemid)->first();



        if($account->accounttype == "Teacher"){
            return view('teacher.itemview',compact('account','subject','moduleitem','assignments','quizzes','files','discussions'));
        }
        
        elseif($account->accounttype == "Student"){
            $assid = 0;
            if($moduleitem->itemtype=="Assignment"){
                $assid = $assignments->id;
            }
            $assignment_submissions = DB::table('assignment_submissions')->where('studid',$uid)->where('assignmentid',$assid)->where('subjectid',$sid)->get();
            $assignment_submissions_count = $assignment_submissions->count();

            return view('student.itemview',compact('assignment_submissions_count','assignment_submissions','account','subject','moduleitem','assignments','quizzes','files','discussions'));
        }
        


    }
    public function PublishItem($uid,$sid,$iid){
        
        $moduleitem = DB::table('module_items')->where('id',$iid)->first();

        if($moduleitem->publish == "No"){
            $data = array();
            $data['publish'] = "Yes";
            DB::table('module_items')->where('id',$iid)->update($data);
            return redirect()->back()->with('success',"Successfully Published Item");
        }
        else{
            $data = array();
            $data['publish'] = "No";
            DB::table('module_items')->where('id',$iid)->update($data);
            return redirect()->back()->with('success',"Successfully Un-published Item");
        }
    }
    public function ViewModuleItem($uid,$sid,$iid){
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
    $allitems = DB::select('
        SELECT 
            ROW_NUMBER() OVER (ORDER BY m.index ASC, i.index ASC) AS rownum,
            m.index AS min, 
            i.index AS iin, 
            i.id AS id 
        FROM module_items i 
        JOIN modules m ON i.moduleid = m.id 
        ORDER BY m.index ASC, i.index ASC
    ');  
        $previd = 0;
        $nextid = 0;
        $lastno = 0;
        $startno = 1;
        $currentno = 0;
        foreach($allitems as $all){    
            $lastno = $lastno + 1;
            if($all->id == $iid){
                $currentno = $all->rownum;
            }
        }
        foreach($allitems as $all){   
            if($all->rownum == $currentno - 1){
                $previd = $all->id;
            } 
            if($all->rownum == $currentno + 1){
                $nextid = $all->id;
            }
        }

        $prevnext = [
            'previd'    => $previd,
            'nextid'  => $nextid,
            'startno'  => $startno,
            'lastno' => $lastno,
            'currentno' => $currentno,
        ];
        if($account->accounttype == "Teacher"){
            return view('teacher.itemviewer',compact('account','subject','moduleitem','allitems','prevnext','discussions','files','quizzes','assignments'));
        }
        
        elseif($account->accounttype == "Student"){

            $assignment_submissions = DB::table('assignment_submissions')->where('studid',$uid)->where('assignmentid',$assignments->id)->where('subjectid',$sid)->get();
            $assignment_submissions_count = $assignment_submissions->count();
            return view('student.itemviewer',compact('assignment_submissions_count','assignment_submissions','account','subject','moduleitem','allitems','prevnext','discussions','files','quizzes','assignments'));
        }
    }
    public function InsertItem($type,$name,$subid){
        $itemID = 0;

        if($type == "Assignment"){                
            $data = array();
            $data['subjectid'] = $subid;
            $data['name'] = $name;
            $data['attempts'] = 0;
            DB::table('assignments')->insert($data);

            $assignments = DB::table('assignments')->orderby('id','desc')->first();
            $itemID = $assignments->id;
        }
        elseif($type == "Quiz"){             
            $data = array();
            $data['subjectid'] = $subid;
            $data['name'] = $name;
            $data['suffleanswers'] = false;
            $data['seequizresponse'] = false;
            $data['showonequestionatatime'] = false;
            DB::table('quizzes')->insert($data);

            $quizzes = DB::table('quizzes')->orderby('id','desc')->first();
            $itemID = $quizzes->id;   
        }
        elseif($type == "File"){            
            $data = array();
            $data['subjectid'] = $subid;
            $data['name'] = $name;
            $data['path'] = 'subjects/'.$subid.'/files/'.$name;
            DB::table('files')->insert($data);

            $files = DB::table('files')->orderby('id','desc')->first();
            $itemID = $files->id;          
        }
        elseif($type == "Discussion"){   
            $data = array();
            $data['subjectid'] = $subid;
            $data['name'] = $name;
            DB::table('discussions')->insert($data);

            $discussions = DB::table('discussions')->orderby('id','desc')->first();
            $itemID = $discussions->id;        
        }

        return $itemID;
    }
    public function InsertModuleItem(Request $request,$uid,$subid){
        $count = DB::table('module_items')->where('moduleid',$request->moduleid)->count();
        
        $data = array();
        $data['moduleid'] = $request->moduleid;
        $data['itemtype'] = $request->type;
        if($request->type == "Assignment"){            
            if($request->itemassignment == "create"){
                $data['name'] = $request->assignmentname;
                $data['itemid'] = $this->InsertItem($request->type,$request->assignmentname,$subid);
            }
            else{                
                $assignments = DB::table('assignments')->where('id',$request->itemassignment)->first();
                $data['name'] = $assignments->name;
                $data['itemid'] = $request->itemassignment;
            }
        }
        elseif($request->type == "Quiz"){
            if($request->itemquiz == "create"){
                $data['name'] = $request->quizname;      
                $data['itemid'] = $this->InsertItem($request->type,$request->quizname,$subid);
            }
            else{
                $quizzes = DB::table('quizzes')->where('id',$request->itemquiz)->first();
                $data['name'] = $quizzes->name;
                $data['itemid'] = $request->itemquiz;
            }      
        }
        elseif($request->type == "File"){
            if($request->itemfile == "create"){
                $filename = 0;
                if($request->has('file-inputs')){
                    $file = $request->file('file-inputs');
                    $filename = $file->getClientOriginalName();
                    $path = 'subjects/'.$subid.'/files/';
                    $file->move($path,$filename);
                    $pathfile = $path.''.$filename;
                }
                $data['name'] = $filename;       
                $data['itemid'] = $this->InsertItem($request->type,$filename,$subid);
            }
            else{
                $files = DB::table('files')->where('id',$request->itemfile)->first();
                $data['name'] = $files->name;
                $data['itemid'] = $request->itemfile;
            }     
        }
        elseif($request->type == "Discussion"){
            if($request->itemdiscussion == "create"){
                $data['name'] = $request->discussionname;    
                $data['itemid'] = $this->InsertItem($request->type,$request->discussionname,$subid);
            }
            else{
                $discussions = DB::table('discussions')->where('id',$request->itemdiscussion)->first();
                $data['name'] = $discussions->name;
                $data['itemid'] = $request->itemdiscussion;
            }        
        }
            
        $data['index'] = $count + 1;        
        $data['date'] = "0000-00-00 00:00:00";
        $data['lock'] = "No";        
        $data['publish'] = "No";        
        DB::table('module_items')->insert($data);

        return redirect()->back()->with('success',"Successfully Created Item Module");

    }
    
    public function InsertModule(Request $request,$uid,$subid){
        $count = DB::table('modules')->where('subid',$subid)->count();

        $data = array();
        $data['subid'] = $subid;
        $data['name'] = $request->name;
        $data['index'] = $count + 1;        
        $data['date'] = "0000-00-00 00:00:00";
        $data['lock'] = "No";        
        $data['publish'] = "No";        
        DB::table('modules')->insert($data);

        return redirect()->back()->with('success',"Successfully Created Module");

    }
    
    public function UpdateModule(Request $request,$uid){
        $data['name'] =  $request->editname;        
        DB::table('modules')->where('id',$request->editid)->update($data);

        return redirect()->back()->with('success',"Successfully Saved Module Changes");
    }
    
    public function DeleteModule(Request $request,$uid){
        DB::table('modules')->where('id',$request->editids)->delete();
        DB::table('module_items')->where('moduleid',$request->editids)->delete();

        return redirect()->back()->with('success',"Module deleted");
    }
    public function PublishModule($uid,$mid){
        $data['publish'] = "Yes";        
        DB::table('modules')->where('id',$mid)->update($data);

        return redirect()->back()->with('success',"Successfully Saved Module Changes");
    }
    
    public function UnpublishModule($uid,$mid){
        $data['publish'] = "No";        
        DB::table('modules')->where('id',$mid)->update($data);

        return redirect()->back()->with('success',"Successfully Saved Module Changes");
    }
    public function UpModule($uid,$mid){
        
        $index = DB::table('modules')->where('id',$mid)->first();
        $indexup = DB::table('modules')->where('index',$index->index-1)->first();
        
        $data['index'] = $indexup->index;        
        DB::table('modules')->where('id',$index->id)->update($data);

        $data['index'] = $index->index;        
        DB::table('modules')->where('id',$indexup->id)->update($data);

        return redirect()->back()->with('success',"Successfully Saved Module Changes");
    }
    public function DownModule($uid,$mid){
        $index = DB::table('modules')->where('id',$mid)->first();
        $indexdown = DB::table('modules')->where('index',$index->index+1)->first();
        
        $data['index'] = $indexdown->index;        
        DB::table('modules')->where('id',$index->id)->update($data);

        $data['index'] = $index->index;        
        DB::table('modules')->where('id',$indexdown->id)->update($data);

        return redirect()->back()->with('success',"Successfully Saved Module Changes");
    }
}
