            
          @foreach($moduleitems as $items) 
          @if($items->moduleid == $mod->id) 
            <div class="item" style="display: flex; align-items: center; gap: 10px;">
              <span class="drag-icon" style="display: inline-block; width: 16px; vertical-align: middle; margin-right: 10px;">
                
              </span>
              @if($items->itemtype == "Assignment")
                <i class="fas fa-file-signature"></i>
                <a href="{{route('studentview.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @elseif($items->itemtype == "Quiz")
                <i class="fas fa-rocket"></i>
                <a href="{{route('studentview.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @elseif($items->itemtype == "File")
                <i class="fas fa-paperclip"></i>
                <a href="{{route('studentview.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @elseif($items->itemtype == "Discussion")
                <i class="fas fa-comments"></i>
                <a href="{{route('studentview.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @endif
              
            </div>
          @endif
          @endforeach