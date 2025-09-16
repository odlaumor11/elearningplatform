<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  
		<link rel="stylesheet" href="{{ asset('assets/css/theme.css')}}">
  <title>Fast Grader</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .topbar {
      background-color: #2c3e50;
      color: white;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .assignment-title {
      font-size: 18px;
    }

    .grading-summary {
      display: flex;
      align-items: center;
      gap: 20px;
      font-size: 14px;
    }
    .main-content {
  display: flex;
  width: 100%;
}

.submission-status {
  width: 100%;
  padding: 20px;
}

.sidebar {
  width: 100%;
  height: 100%;
  padding: 20px;
  background-color: #f5f5f5; /* optional */
}

    /* .main-content {
      display: flex;
    }

    .submission-status {
      flex: 3;
      padding: 40px;
      font-size: 24px;
      text-align: center;
    }

    .sidebar {
      flex: 1;
      border-left: 1px solid #ddd;
      padding: 20px;
      background-color: #f9f9f9;
    } */

    .section-title {
      font-weight: bold;
      margin-top: 20px;
      margin-bottom: 10px;
    }

    .grade-box {
      width: 60px;
      height: 40px;
      font-size: 18px;
      text-align: center;
    }

    .comment-icon {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #007bff;
      color: white;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      font-size: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
      * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
    }

    .user-switcher {
      position: relative;
      width: 100%;
      max-width: 300px;
    }

    .dropdown-button {
      width: 100%;
      background-color: #2c3e50;
      color: white;
      padding: 12px 16px;
      border: none;
      cursor: pointer;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .dropdown-button .icon {
      background-color: #ccc;
      border-radius: 50%;
      width: 24px;
      height: 24px;
      margin-right: 8px;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      
      color: black;
      top: 100%;
      left: 0;
      width: 100%;
      background-color: #fff;
      border: 1px solid #ddd;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      z-index: 10;
      border-top: none;
      border-radius: 0 0 4px 4px;
    }

    .dropdown-content div {
      padding: 10px 16px;
      display: flex;
      align-items: center;
      cursor: pointer;
    }

    .dropdown-content div:hover {
      background-color: #a7a3a3ff;
    }

    .dropdown-content .disabled {
      color: #ffffffff;
      cursor: pointer;
    }

    .dropdown-content .selected::before {
      content: "✔";
      color: green;
      margin-right: 8px;
    }

    .dropdown-content .status-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background-color: orange;
      margin-right: 10px;
    }
    .dropdown-content .status-dots {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      margin-right: 10px;
    }

    .caret {
      margin-left: 10px;
    }
  </style>
</head>
<body>

  <!-- Top Bar -->
  <div class="topbar">
    <div class="assignment-title">
      @if($moduleitem->itemtype == "Assignment")
        Assignment: {{$assignments->name}}<br>
      @elseif($moduleitem->itemtype == "Discussion")
        Topic Discussion: {{$discussions->name}}<br>
      @endif
    </div>
    <div class="grading-summary">
      <div>1/2 Graded</div>
      <div></div>
      <div></div>
      
      <div class="user-switcher">
        <button class="dropdown-button" onclick="toggleDropdown()">
          <div style="display: flex; align-items: center;">
            <div class="icon"></div>
            {{$currentstud->fullname}}
          </div>
          <span class="caret">&#9660;</span>
        </button>

        <div class="dropdown-content" id="userDropdown">
          
          @foreach($student as $st)
            @foreach($gradestud as $stud)
            
              @if($stud->studentid != $st->studid)
              <div><span class="status-dots"></span>{{$st->fullname}}</div>
              @elseif($stud->grade == 0 && $stud->studentid == $st->studid)
              <div><span class="status-dot"></span>{{$stud->fullname}}</div>
              @elseif($stud->grade > 0 && $stud->studentid == $st->studid)
              <div class="selected">{{$stud->fullname}}</div>
              @endif
            @endforeach
          @endforeach
        </div>
      </div>
  
    </div>
  </div>

  <!-- Main Body -->
  <div class="main-content">
    
<div class="row">                        

  <div class="col-lg-9 mb-5">
    <div class="submission-status">
      <!-- This student does not have a submission for this assignment -->
       @if($moduleitem->itemtype == "Assignment")
        @php
            $extension = strtolower(pathinfo($currentfiles->path, PATHINFO_EXTENSION));
        @endphp

        <div class="file-preview">
            @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                {{-- Image Preview --}}
                <img src="{{asset($currentfiles->path)}}" alt="Image Preview" style="max-width: 100%; height: auto;" />

            @elseif($extension === 'pdf')
                {{-- PDF Preview --}}
                <embed src="{{asset($currentfiles->path)}}" type="application/pdf" width="100%" height="600px" />

            @elseif(in_array($extension, ['docs','doc', 'docx']))
                {{-- Word Document Preview using Google Docs Viewer --}}
      
                  @php
                      $url = asset($currentfiles->path);
                  @endphp

                  <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($url) }}" width="100%" height="700px" frameborder="0">
                      This is an embedded Microsoft Office document.
                  </iframe>
            @endif
          </div>  
        @elseif($moduleitem->itemtype == "Discussion")
        @endif
    </div>  
  </div>
  <div class="col-lg-3 mb-5">
    <div class="sidebar">      
       @if($moduleitem->itemtype == "Assignment")
          <p><strong>Submitted Files:</strong></p>
          @foreach($submissions as $sub)
          <p><strong>Submitted:</strong> {{\Carbon\Carbon::parse($sub->created_at)->format('M j, Y g:i A')}} <br>
            <a href="#" class="file-link">{{$sub->filename}}</a>
          </p>
          @endforeach
          <div class="section-title">Assessment</div>
          <div>Grade</div>
          <input type="text" class="grade-box" id="gradeInput" data-studid="{{}}" data-itemid="{{}}" data-subjectid="{{}}" />

          <script>
            function handleGradeLeave(input) {
              const value = input.value;
            }
          </script>
    
      @elseif($moduleitem->itemtype == "Discussion")       
          <div class="section-title">Assessment</div>
          <div>Grade</div>
          <input type="text" class="grade-box" onblur="handleGradeLeave(this)" />

      @endif
    </div>
  </div>
</div>


</body>
<script>
  document.getElementById('gradeInput').addEventListener('blur', function () {
    const grade = this.value;
    const userId = this.getAttribute('data-userid');
    const itemId = this.getAttribute('data-itemid');

    // Send to Laravel via fetch
    fetch('/submit-grade', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'  // Blade inserts CSRF token here
      },
      body: JSON.stringify({
        grade: grade,
        user_id: userId,
        item_id: itemId
      })
    })
    .then(response => response.json())
    .then(data => {
      console.log('Grade submitted:', data);
    })
    .catch(error => {
      console.error('Error submitting grade:', error);
    });
  });
</script>

</html>
