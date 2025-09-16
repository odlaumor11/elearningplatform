            
          @foreach($assignments as $items) 
            <div class="item" style="display: flex; align-items: center; gap: 10px;">
              <span class="drag-icon" style="display: inline-block; width: 16px; vertical-align: middle; margin-right: 10px;">
                
              </span>
              <i class="fas fa-file-signature"></i>
              <a href="{{route('studentview.item',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id,'type'=>'Assignment'])}}" class="item-text">{{$items->name}} </a>
              
            </div>
          @endforeach