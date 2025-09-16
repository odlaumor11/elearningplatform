<style>
  
    .item {
  display: flex;
  align-items: center;
  padding: 8px;
  margin-bottom: 5px;
  background: #f0f0f0;
  border: 1px solid #ccc;
  cursor: grab;
}

.item-icon {
  width: 24px;
  height: 24px;
  margin-right: 10px;
}

    body {
      font-family: Arial, sans-serif;
      background-color: #f9fbfc;
    }

    .module {
      background-color: #f5f6f7;
      border: 1px solid #dcdcdc;
      border-radius: 4px;
      margin-bottom: 20px;
    }

    .module-header {
      position: relative; /* <-- key for positioning buttons inside */
    }

    .module-content {
      display: none;
      flex-direction: column;
      padding: 10px 15px;
    }

    .module-content .item {
      display: flex;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px solid #ddd;
    }

    .module-content .item:last-child {
      border-bottom: none;
    }


    .item-text {
      flex: 1;
      color: #045491;
      cursor: pointer;
    }

    .add-button {
      padding: 10px 16px;
      background-color: #1e71bb;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      float: right;
    }
    .module-btn {
    background: transparent; 
    color:rgb(0, 1, 3);
    border: none; /* ← removes border */
    padding: 5px 10px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 4px;
    cursor: pointer;
    outline: none; /* optional: removes outline when focused */
}

.green-check {
  color: #28a745; /* Bootstrap green */
}
    .custom-dropdown {
  display: none;
  position: absolute;
  top: 100%; /* directly below the button */
  right: 0;
  background: #fff;
  z-index: 1000;
  border: 1px solid #ccc;
  border-radius: 6px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  white-space: nowrap; /* prevents line breaks inside dropdown */
}


.custom-dropdown.show {
  display: block;
}

.module-header {
    display: flex;
  justify-content: flex-start; /* Align all items to the left */
  align-items: center;
  gap: 10px; /* Optional: adds spacing between icon and title */
  padding: 10px 15px;
  background-color: #e7e9ec;
  cursor: pointer;
  font-weight: bold;
}

.module-buttons {
   position: absolute;
  top: 10px;
  right: 10px;
  display: flex;
  gap: 8px;
  align-items: center;
}

.module-btn {
  background: none;
  border: none;
  cursor: pointer;
  padding: 5px;
}

.module-content {
  display: none;
  padding: 10px;
  background-color: #fafafa;
}

.module-content.show {
  display: block;
}

.item {
  display: flex;
  align-items: center;
  margin-bottom: 10px;
}

.drag-icon {
  padding-top: 8px;
  padding-left: 8px; /* Adjust the value as needed */
  margin-right: 10px;
  cursor: grab;
}
.dropdown-toggle-icon {
  display: inline-flex;
  align-items: center;
  width: 20px; /* Optional fixed width for alignment */
}

  </style>
<div class="row">
    <div class="col-lg-12 mb-5">
        <!-- <button class="add-button">+ Module</button> -->
       <div class="d-flex justify-content-end">
        <a class="btn btn-primary" data-toggle="modal" href="#exampleModalCenter2" style="display: flex; align-items: center;">
          <i class="fas fa-plus" style="margin-right: 5px;"></i> Create Module
        </a>
      </div>  
    </div>
</div>
<div class="row">
    <div class="col-lg-12 mb-5">       

@foreach($modules as $mod)
      <tr class="selectable-row" data-id="{{ $mod->id }}" >
      <td colspan="100%"> 
        <div class="module">
          <div class="module-header open" onclick="toggleModule(this)">
            <span class="dropdown-toggle-icon"><i class="fas fa-chevron-down"></i></span>
            <span class="module-title">{{$mod->name}}</span>

            <div class="module-buttons" onclick="event.stopPropagation()">

              <div class="dropdown">
                <a class="module-btn" href="#" onclick="toggleDropdown(event, 'publish-menu.{{$mod->id}}.')">
                  @if($mod->publish == "Yes")
                  <i class="fas fa-check-circle green-check"></i>
                  @else
                  <i class="fas fa-ban"></i>
                  @endif
                  <i class="fas fa-chevron-down"></i>
                </a>
                <div id="publish-menu.{{$mod->id}}." class="custom-dropdown">
                  <div class="card p-3">
                    <div class="card-body p-0">
                      <ul class="list-unstyled mb-0">
                        <li class="mb-3"><i class="fas fa-check-circle green-check"></i>
                          <a class="link-dark" href="index.html">Publish module and all items</a></li>
                        <li class="mb-3"><i class="fas fa-check-circle green-check"></i>
                          <a class="link-dark" href="{{ route('publish.module', ['uid' => $account->id, 'mid' => $mod->id]) }}">Publish module only</a></li>
                        <li class="mb-3"><i class="fas fa-ban"></i>
                          <a class="link-dark" href="#">Unpublish module and all items</a></li>
                        <li class="mb-3"><i class="fas fa-ban"></i>
                          <a class="link-dark" href="{{ route('unpublish.module', ['uid' => $account->id, 'mid' => $mod->id]) }}">Unpublish module only</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

              <a class="module-btn" href="#" data-bs-toggle="modal" data-bs-target="#addItemModal"  onclick="openAddItem({{ $mod->id }}); event.stopPropagation();">+</a>

              <div class="dropdown">
                <a class="module-btn" href="#" onclick="toggleDropdown(event, 'option-menu.{{$mod->id}}.')">
                  <i class="fas fa-ellipsis-v"></i>
                </a>
                <div id="option-menu.{{$mod->id}}." class="custom-dropdown">
                  <div class="card p-3">
                    <div class="card-body p-0">
                      <ul class="list-unstyled mb-0">
                                          
                        <li class="mb-3"><i class="fas fa-edit"></i>                                           
                          <a class="link-dark" href="#" onclick="openEditModal({{ $mod->id }}, '{{ addslashes($mod->name) }}')">
                            Edit
                          </a>
                        </li>
                        @if($mod->index > 1)
                        <li class="mb-3"><i class="fas fa-arrow-up"></i>
                          <a class="link-dark" href="{{ route('up.module', ['uid' => $account->id, 'mid' => $mod->id]) }}">Move up module</a></li>
                        @endif                        
                        @if($mod->index < count($modules))
                        <li class="mb-3"><i class="fas fa-arrow-down"></i>
                          <a class="link-dark" href="{{ route('down.module', ['uid' => $account->id, 'mid' => $mod->id]) }}">Move down module</a></li>
                        @endif
                          <li class="mb-3"><i class="fas fa-trash-alt"></i>
                          <a class="link-dark" href="#" onclick="openDeleteModal({{ $mod->id }}, '{{ addslashes($mod->name) }}')">Delete</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <div class="module-content show">            
            @include('teacher.moduleitems')
          </div>
        
        </div>    
      </td>
      </tr>
@endforeach


    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openDeleteModal(id, name) {
  // Fill the modal input fields
  document.getElementById('edit-ids').value = id;
  document.getElementById('edit-names').value = name;

  // Show the modal using Bootstrap's JS
  $('#exampleModalCenter4').modal('show');
}
function openEditModal(id, name) {
  // Fill the modal input fields
  document.getElementById('edit-id').value = id;
  document.getElementById('edit-name').value = name;

  // Show the modal using Bootstrap's JS
  $('#exampleModalCenter3').modal('show');
}

function openAddItem(id) {
  // Fill the modal input fields
  document.getElementById('moduleid').value = id;
}
  document.querySelectorAll('.module-content').forEach((el) => {
    Sortable.create(el, {
      group: 'shared', // allow dragging between modules
      animation: 150,
      ghostClass: 'sortable-ghost'
    });
  });

function toggleModule(header) {
  const content = header.nextElementSibling;
  const icon = header.querySelector('.dropdown-toggle-icon i');

  content.classList.toggle('show');
  header.classList.toggle('open');

  if (header.classList.contains('open')) {
    icon.classList.remove('fa-chevron-right');
    icon.classList.add('fa-chevron-down');
  } else {
    icon.classList.remove('fa-chevron-down');
    icon.classList.add('fa-chevron-right');
  }
}

function toggleDropdown(event, id) {
  event.preventDefault();
  event.stopPropagation();

  // Close all open dropdowns first
  document.querySelectorAll('.custom-dropdown').forEach(el => {
    if (el.id !== id) el.classList.remove('show');
  });

  // Toggle the clicked one
  const dropdown = document.getElementById(id);
  dropdown.classList.toggle('show');
}

// Optional: Close dropdowns when clicking outside
document.addEventListener('click', () => {
  document.querySelectorAll('.custom-dropdown').forEach(el => {
    el.classList.remove('show');
  });
});

</script>

