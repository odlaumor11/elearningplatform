        
        <a href="{{ asset($files->path)}}" download><h1>Download {{$files->name}}</h1></a>
        
        <div class="nav-buttons-right">
            
            <div class="d-flex justify-content-end ml-2">
                <a class="btn btn-grey" href="{{route('edit.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $moduleitem->id])}}" style="color: #1b1e24;  background-color: #fff;display: flex; align-items: center; border-color: #22232d;">
                    Rename
                </a>
            </div>  
            <div class="d-flex justify-content-end ml-2">
                <a class="btn btn-info" href="" style="color: #1b1e24;  background-color: #f10e0eff;display: flex; align-items: center; border-color: #22232d;">
                    Delele
                </a>
            </div>  
        </div>
        @php
            $extension = strtolower(pathinfo($files->path, PATHINFO_EXTENSION));
        @endphp

        <div class="file-preview">
            @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                {{-- Image Preview --}}
                <img src="{{asset($files->path)}}" alt="Image Preview" style="max-width: 100%; height: auto;" />

            @elseif($extension === 'pdf')
                {{-- PDF Preview --}}
                <embed src="{{asset($files->path)}}" type="application/pdf" width="100%" height="600px" />

            @elseif(in_array($extension, ['docs','doc', 'docx']))
                {{-- Word Document Preview using Google Docs Viewer --}}
      
                  @php
        $url = asset($files->path);
    @endphp

    <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($url) }}" width="100%" height="700px" frameborder="0">
        This is an embedded Microsoft Office document.
    </iframe>


            @endif
        </div>



