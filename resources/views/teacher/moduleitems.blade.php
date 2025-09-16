            
          @foreach($moduleitems as $items) 
          @if($items->moduleid == $mod->id) 
            <div class="item" style="display: flex; align-items: center; gap: 10px;">
              <span class="drag-icon" style="display: inline-block; width: 16px; vertical-align: middle; margin-right: 10px;">
                <svg width="16" height="32" viewBox="0 0 16 32" xmlns="http://www.w3.org/2000/svg" fill="#444">
                  <!-- Column 1 -->
                  <circle cx="4" cy="2" r="2"/>
                  <circle cx="4" cy="8" r="2"/>
                  <circle cx="4" cy="14" r="2"/>
                  <circle cx="4" cy="20" r="2"/>
                  <!-- Column 2 -->
                  <circle cx="12" cy="2" r="2"/>
                  <circle cx="12" cy="8" r="2"/>
                  <circle cx="12" cy="14" r="2"/>
                  <circle cx="12" cy="20" r="2"/>
                </svg>
              </span>
              @if($items->itemtype == "Assignment")
                <i class="fas fa-file-signature"></i>
                <a href="{{route('view.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @elseif($items->itemtype == "Quiz")
                <i class="fas fa-rocket"></i>
                <a href="{{route('view.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @elseif($items->itemtype == "File")
                <i class="fas fa-paperclip"></i>
                <a href="{{route('view.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @elseif($items->itemtype == "Discussion")
                <i class="fas fa-comments"></i>
                <a href="{{route('view.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $items->id])}}" class="item-text">{{$items->name}} </a>
              @endif
              
              <!-- Publish Dropdown -->
              <div class="dropdown">
                <a class="module-btn" href="#" onclick="toggleDropdown(event, 'itempublish-menu.{{$items->id}}.')">
                  <i class="fas fa-ban"></i>
                  <i class="fas fa-chevron-down"></i>
                </a>
                <div id="itempublish-menu.{{$items->id}}." class="custom-dropdown">
                  <div class="card p-3">
                    <div class="card-body p-0">
                      <ul class="list-unstyled mb-0">
                        <li class="mb-3"><i class="fas fa-check-circle green-check"></i>
                          <a class="link-dark" href="#">Publish </a></li>
                        <li class="mb-3"><i class="fas fa-ban"></i>
                          <a class="link-dark" href="#">Unpublish</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="dropdown">
                <a class="module-btn" href="#" onclick="toggleDropdown(event, 'item-menu.{{$items->id}}.')"  style="padding-right: 12px;">
                <i class="fas fa-ellipsis-v"></i>
                </a>
                <div id="item-menu.{{$items->id}}." class="custom-dropdown">
                  <div class="card p-3">
                    <div class="card-body p-0">
                      <ul class="list-unstyled mb-0">
                        <li class="mb-3"><i class="fas fa-edit"></i>
                          <a class="link-dark" href="#">Edit</a></li>
                        <li class="mb-3"><i class="fas fa-trash-alt"></i>
                          <a class="link-dark" href="#">Remove</a></li>
                        <li class="mb-3"><i class="fas fa-copy"></i>
                          <a class="link-dark" href="#">Copy to</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endif
          @endforeach