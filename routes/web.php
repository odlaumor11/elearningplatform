<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SigninController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ResponseController;

Route::get('/', function () {
               $cntaccount = DB::table('user_accounts')->where('accounttype','Admin')->count();
                if($cntaccount == 0){
               $data = array();
               $data['photo'] = "none";
               $data['lastname'] = "Admin";
               $data['firstname'] = "Admin";
               $data['accounttype'] = "Admin";
               $data['email'] = "admin@gmail.com";
               $data['password'] = Hash::make("admin");
               $data['accountid'] = "1";        
               $data['status'] = "Active";                 
               $data['created_at'] = Carbon::now();
               DB::table('user_accounts')->insert($data);
                }
    return view('signin');
})->name('out');
Route::get('/signin', [SignInController::class, 'SignIn'])->name('signin');
Route::get('/signup', [SignInController::class, 'SignUp'])->name('signup');
Route::get('/dashboard/{id}', [SignInController::class, 'Dashboard'])->name('dashboard');

Route::post('/account/registered', [AccountController::class, 'InsertAccount'])->name('insert.account');
Route::post('/account/updated/{id}', [AccountController::class, 'UpdateAccount'])->name('update.account');
Route::post('/account/updated/password/{id}', [AccountController::class, 'UpdateAccountPassword'])->name('update.accountpassword');

Route::get('/account/admin', [AccountController::class, 'Admin'])->name('admin');
Route::get('/account/alladmin/{id}', [AccountController::class, 'AccountAdmin'])->name('account.admin');
Route::get('/account/allteacher/{id}', [AccountController::class, 'AccountTeacher'])->name('account.teacher');
Route::get('/account/allstudent/{id}', [AccountController::class, 'AccountStudent'])->name('account.student');
Route::get('/account/resetpassword/{id}', [AccountController::class, 'AccountReset'])->name('account.resetpassword');
Route::get('/account/deactivate/{id}', [AccountController::class, 'AccountDeactivate'])->name('account.deactivate');
Route::get('/account/active/{id}', [AccountController::class, 'AccountActive'])->name('account.active');
Route::get('/account/unblock/{id}', [AccountController::class, 'AccountUnblock'])->name('account.unblock');
Route::get('/account/allsubjects/{id}', [AccountController::class, 'AllSubject'])->name('allsubject');
Route::get('/account/admin/profile/{id}', [AccountController::class, 'AdminProfile'])->name('admin.profile');
Route::get('/account/teacher/profile/{id}', [AccountController::class, 'TeacherProfile'])->name('teacher.profile');
Route::get('/account/student/profile/{id}', [AccountController::class, 'StudentProfile'])->name('student.profile');


Route::get('/student/{uid}/{sid}/subjects/discussion-response/{did}', [ModuleController::class, 'DiscussionResponse'])->name('studentview.responses');
Route::post('/student/{uid}/{sid}/subjects/assignment-submit', [ModuleController::class, 'AssignmentSubmit'])->name('assignment.submit');
Route::get('/student/{uid}/{sid}/subjects/item-viewer/{iid}', [ModuleController::class, 'ViewModuleItem'])->name('studentview.moduleitem');
Route::get('/student/{uid}/{sid}/subjects/item-view/{iid}/{type}', [ModuleController::class, 'ViewItem'])->name('studentview.item');
Route::get('/student/{uid}/{sid}/subjects', [SubjectController::class, 'StudentSubject'])->name('studentsubject');
Route::get('/student/{id}/allsubjects', [SubjectController::class, 'StudentAllSubject'])->name('studentallsubject');
Route::post('/student/{uid}/enrollstudent', [SubjectController::class, 'EnrollStudent'])->name('enroll.student');
Route::get('/student/{uid}/{sid}/subjects/quiz/{iid}', [QuestionController::class, 'TakeQuiz'])->name('take.quiz');


Route::get('/teacher/{uid}/{sid}/subjects', [SubjectController::class, 'TeacherSubject'])->name('teachersubject');
Route::get('/teacher/{id}/allsubjects', [SubjectController::class, 'TeacherAllSubject'])->name('teacherallsubject');
Route::post('/teacher/{id}/insertsubjects', [SubjectController::class, 'InsertSubject'])->name('insert.subject');
Route::post('/teacher/{id}/updatesetting', [SubjectController::class, 'UpdateSubjectSetting'])->name('update.settings');

Route::post('/teacher/{uid}/{sid}/insertmodule', [ModuleController::class, 'InsertModule'])->name('insert.module');
Route::get('/teacher/{uid}/{mid}/publishmodule', [ModuleController::class, 'PublishModule'])->name('publish.module');
Route::get('/teacher/{uid}/{mid}/unpublishmodule', [ModuleController::class, 'UnpublishModule'])->name('unpublish.module');
Route::get('/teacher/{uid}/{mid}/upmodule', [ModuleController::class, 'UpModule'])->name('up.module');
Route::get('/teacher/{uid}/{mid}/downmodule', [ModuleController::class, 'DownModule'])->name('down.module');
Route::get('/teacher/{uid}/updatemodule', [ModuleController::class, 'UpdateModule'])->name('update.module');
Route::get('/teacher/{uid}/deletemodule', [ModuleController::class, 'DeleteModule'])->name('delete.module');
Route::post('/teacher/{uid}/{sid}/insert-module-item', [ModuleController::class, 'InsertModuleItem'])->name('insert.moduleitem');
Route::get('/teacher/{uid}/{sid}/subjects/item-viewer/{iid}', [ModuleController::class, 'ViewModuleItem'])->name('view.moduleitem');
Route::get('/teacher/{uid}/{sid}/subjects/item-view/{iid}/{type}', [ModuleController::class, 'ViewItem'])->name('view.item');
Route::get('/teacher/{uid}/{sid}/subjects/item-publish/{iid}', [ModuleController::class, 'PublishItem'])->name('publish.item');
Route::get('/teacher/{uid}/{sid}/subjects/item-edit/{iid}', [ModuleController::class, 'EditItem'])->name('edit.item');
Route::post('/teacher/{uid}/{sid}/subjects/item-update/{iid}', [ModuleController::class, 'UpdateItem'])->name('update.item');
Route::get('/teacher/{uid}/{sid}/subjects/quiz-question-item/{iid}', [ModuleController::class, 'QuizQuestionItem'])->name('quiz.questionitem');
Route::get('/teacher/{uid}/{sid}/subjects/discussion-response/{did}', [ModuleController::class, 'DiscussionResponse'])->name('view.responses');

Route::post('/teacher/{uid}/{sid}/subjects/quiz-question-insert/{qid}', [QuestionController::class, 'InsertQuestion'])->name('insert.question');
Route::post('/teacher/{uid}/{sid}/subjects/discussion-response/{did}', [ResponseController::class, 'SubmitResponse'])->name('submit.response');
Route::get('/teacher/{uid}/{sid}/fast-grader/{iid}', [QuestionController::class, 'FastGrader'])->name('fast.grader');








