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
    <h1><u>Update Discussion</u></h1>
        
    <form class="needs-validation" action="{{route('update.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $moduleitem->id])}}" method="POST">
    @csrf 
        <div class="form-group">
            <label for="assignment-name">Topic Name</label>
            <input type="text" id="assignment-name" name="name" value="{{$discussions->name}}">
        </div>
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Content Description</label>
            <div class="col-md-9" style="padding-left: 15px;">
                <textarea id="description" name="content" class="form-control" type="text" placeholder="Content Description" required>{{$discussions->content}}</textarea>
            </div>
        </div>                                                                          
                                                 
        <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
            <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Access</label>
            <div class="col-md-9" style="padding-left: 15px;">
                <h4 style="padding-top: 10px;">Available from</h4>
                <input id="section" name="available" class="form-control" type="datetime-local" value="{{$discussions->available}}" required>
                <h4 style="padding-top: 10px;">Until</h4>
                <input id="section" name="until" class="form-control" type="datetime-local" value="{{$discussions->until}}" required>

            </div>
        </div>          
                                               
        <div style="text-align: right; padding-top: 15px;">
                <button type="submit" class="btn btn-primary">Update Discussion</button>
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

