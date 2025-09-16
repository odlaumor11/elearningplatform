        <h1><u>Quiz</u><br>{{strtoupper($quizzes->name)}}</h1>

        <div class="nav-buttons-right">
            <div class="d-flex justify-content-end mr-2">
                <!-- <a class="btn btn-grey fas fa-check-circle green-check" data-toggle="modal" href="" style="color: #1b1e24;  background-color: #fff;display: flex; align-items: center; border-color: #22232d;"> -->
                <a class="btn btn-grey" href="{{route('publish.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $moduleitem->id])}}" style="color: #1b1e24;  background-color: #fff;display: flex; align-items: center; border-color: #22232d;">
                    @if($moduleitem->publish == "No")
                    <i class="fas fa-ban" style="margin-right: 6px; color: #d80c0cff;  background-color: #fff;display: flex; align-items: center; border-color: #22232d;"></i>
                    @else
                    <i class="fas fa-check-circle green-check" style="margin-right: 6px; color: #0cd846ff;  background-color: #fff;display: flex; align-items: center; border-color: #22232d;"></i>
                    @endif
                    Publish
                </a>
            </div>  
            <div class="d-flex justify-content-end ml-2">
                <a class="btn btn-grey" href="{{route('edit.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $moduleitem->id])}}" style="color: #1b1e24;  background-color: #fff;display: flex; align-items: center; border-color: #22232d;">
                    Edit
                </a>
            </div>  
            <div class="d-flex justify-content-end ml-2">
                <a class="btn btn-grey" href="{{route('quiz.questionitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $moduleitem->id])}}" style="color: #1b1e24;  background-color: #fff;display: flex; align-items: center; border-color: #22232d;">
                    Questions
                </a>
            </div>  
            <div class="d-flex justify-content-end ml-2">
                <a class="btn btn-info" href="" style="color: #1b1e24;  background-color: #1aa8f4ff;display: flex; align-items: center; border-color: #22232d;">
                    Quiz Preview
                </a>
            </div>  
        </div>

        <div class="assignment-details">
            @if($quizzes->content != NULL)
            <p><em>{{$quizzes->content}}</em></p>
            @else
            <p><em>No additional details were added for this quizzes.</em></p>
            @endif
        </div>
        <div class="submission-info">
                <table>
                <tr>
                <td style="width: 30%; text-align: right;"><b>Time Limit</b></td>
                @if($quizzes->timelimit > 0)
                    <td style="width: 70%; text-align: left;">{{$quizzes->timelimit}} minutes</td>
                @else
                    <td style="width: 70%; text-align: left;">No Time Limit</td>
                @endif
                </tr>
                <tr>
                <td style="width: 30%; text-align: right;"><b>Quiz Attempts</b></td>
                @if($quizzes->attempts == 0)
                    <td style="width: 70%; text-align: left;">Unlimited</td>
                @else
                    <td style="width: 70%; text-align: left;">{{$quizzes->attempts}}</td>
                @endif
                </tr>
                <tr>
                <td style="width: 30%; text-align: right;"><b>Show Correct Answers</b></td>
                @if($quizzes->seequizresponse == 0)
                    <td style="width: 70%; text-align: left;">No</td>
                @else
                    <td style="width: 70%; text-align: left;">Yes</td>
                @endif
                </tr>
                <tr>
                <td style="width: 30%; text-align: right;"><b>One Question at a Time</b></td>
                @if($quizzes->showonequestionatatime == 0)
                    <td style="width: 70%; text-align: left;">No</td>
                @else
                    <td style="width: 70%; text-align: left;">Yes</td>
                @endif
                </tr>
            </table>
        </div>

        <div class="dates-table">
            <table>
                <thead>
                    <tr>
                        <th  style="text-align: center;">Available from</th>
                        <th  style="text-align: center;">Until</th>
                    </tr>
                </thead>
                <tbody style="border-top: 1px solid #080808ff;">
                    <tr>
                        @if($quizzes->available != NULL)
                        <td  style="text-align: center;">{{ \Carbon\Carbon::parse($quizzes->available)->format('M j, Y g:i A') }}</td>
                        @else
                        <td  style="text-align: center;">-</td>
                        @endif
                        @if($quizzes->until != NULL)
                        <td  style="text-align: center;">{{ \Carbon\Carbon::parse($quizzes->until)->format('M j, Y g:i A') }}</td>
                        @else
                        <td style="text-align: center;">-</td>
                        @endif
                    </tr>
                </tbody>
            </table>
        </div>

