    <style>
    .form-group {
      width: 100%;
      margin-bottom: 1rem;
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
    }

    input[type="text"] {
      width: 100%;
      padding: 0.75rem;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
  </style>
    <h1><u>Update Quiz Details</u></h1>
        
    <form class="needs-validation" action="{{route('update.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $moduleitem->id])}}" method="POST">
    @csrf 
        <div class="form-group">
            <label for="assignment-name">Quiz Name</label>
            <input type="text" id="assignment-name" name="name" value="{{$quizzes->name}}">
        </div>
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Content Description</label>
            <div class="col-md-9" style="padding-left: 15px;">
                <textarea id="description" name="content" class="form-control" type="text" placeholder="Content Description" required>{{$quizzes->content}}</textarea>
            </div>
        </div>   
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">  
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Time Limit in minutes</label>
            <div class="col-md-9" style="padding-left: 15px;">
                <input type="number" id="time" name="timelimit" placeholder="Time in minutes" maxlength="5" value="{{$quizzes->timelimit}}" class="form-control">
            </div>
        </div>   
        
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">  
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">See Quiz Result</label>
            <div class="col-md-9 text-start" style="padding-left: 15px;">
                <div class="form-check">
                    @if($quizzes->seequizresponse  == 0)
                    <input class="form-check-input" type="checkbox" id="seeresult" name="seeresult">
                    @else
                    <input class="form-check-input" type="checkbox" id="seeresult" name="seeresult" checked>
                    @endif
                </div>
            </div>
        </div>    
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">  
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">One Question At A Time</label>
            <div class="col-md-9 text-start" style="padding-left: 15px;">
                <div class="form-check">
                @if($quizzes->seequizresponse  == 0)
                    <input type="checkbox" class="form-check-input" id="onequestion" name="onequestion">
                @else
                    <input type="checkbox" class="form-check-input" id="onequestion" name="onequestion" checked>
                @endif
                </div>
            </div>
        </div>                                   
                          
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Quiz Attempts</label>
            <div class="col-md-9" style="padding-left: 15px;">
                <select class="custom-select" name="attempts" id="attemptSelect" required>
                    @if($quizzes->attempts == 0)
                    <option value="0" selected>Unlimited</option>
                    @else
                    <option value="0">Unlimited</option>
                    @endif
                    @if($quizzes->attempts != 0)
                    <option value="1" selected>Limited</option>
                    @else
                    <option value="1">Limited</option>
                    @endif
                </select>
            
                @if($quizzes->attempts != 0)
                <div class="role-content Limited" style="display: block;">
                @else
                <div class="role-content Limited" style="display: none;">
                @endif
                    <label for="exampleInputEmail1">Limit</label>
                    <input type="number" class="form-control" id="limited" name="attempts" value="{{$quizzes->attempts}}">
                </div>
            </div>
        </div>                                  
                                                 
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Access</label>
            <div class="col-md-9" style="padding-left: 15px;">
                <h4 style="padding-top: 10px;">Available from</h4>
                <input id="section" name="available" class="form-control" type="datetime-local" value="{{$quizzes->available}}" required>
                <h4 style="padding-top: 10px;">Until</h4>
                <input id="section" name="until" class="form-control" type="datetime-local" value="{{$quizzes->until}}" required>

            </div>
        </div>          
                                               
        <div style="text-align: right; padding-top: 15px;">
                <button type="submit" class="btn btn-primary">Update Quiz</button>
        </div>
    </form>

    
    <script>
    document.getElementById('attemptSelect').addEventListener('change', function () {
        const selected = this.value;
        const roleContents = document.querySelectorAll('.role-content');

        if (selected) {      
            if (selected === '1') {
                document.querySelectorAll(`.role-content.Limited`).forEach(section => {                  
                    document.getElementById('limited').value = 1;
                });
                roleContents.forEach(div => {
                    div.style.display = 'block';
                });
            }
            if (selected === '0') {
                document.querySelectorAll(`.role-content.Limited`).forEach(section => {                     
                    document.getElementById('limited').value = 0;                
                });
                roleContents.forEach(div => {
                    div.style.display = 'none';
                });
            }
        
        
        }
        
    });
    </script>

