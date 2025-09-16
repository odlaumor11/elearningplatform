            
          @foreach($discussions as $items) 
            <div class="item" style="display: flex; align-items: center; gap: 10px;">
              <span class="drag-icon" style="display: inline-block; width: 16px; vertical-align: middle; margin-right: 10px;">
                <svg width="16" height="32" viewBox="0 0 16 32" xmlns="http://www.w3.org/2000/svg" fill="#444">
     
                </svg>
              </span>
              <i class="fas fa-comments"></i>
              <a href="{{route('studentview.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id,'type'=>'Discussion'])}}" class="item-text">{{$items->name}} </a>
              
            </div>
          @endforeach