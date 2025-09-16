            
          @foreach($files as $items) 
            <div class="item" style="display: flex; align-items: center; gap: 10px;">
              <span class="drag-icon" style="display: inline-block; width: 16px; vertical-align: middle; margin-right: 10px;">
                
              </span>
              <i class="fas fa-paperclip"></i>
              <a href="{{route('studentview.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id,'type'=>'File'])}}" class="item-text">{{$items->name}} </a>
              
            </div>
          @endforeach