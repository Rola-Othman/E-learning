  {{-- <link rel="stylesheet" href=" {{ asset('frontend/assets/css/jquery-ui.min.css') }}"> --}}
  <div class="modal-content">
      <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">
              Sort Chapter
          </h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <form action="" method="POST">
              @csrf
              <ul class="item_list chapter_sortable_items ">
                  @foreach ($chapters as $chapter)
                      <li data-course-id="{{ $chapter->course_id }}" data-chapter-id="{{ $chapter->id }}">
                          <span>{{ $chapter->title }}</span>
                          <div class="add_course_content_action_btn">
                              <a class="arrow dragger" href="javascript:;"><i class="ti ti-arrows-move"></i></a>
                          </div>
                      </li>
                  @endforeach
              </ul>
          </form>
      </div>
  </div>

  <!--Jquery UI-->
  {{-- <script src="{{ asset('frontend/assets/js/jquery-ui.min.js') }}"></script> --}}
  {{-- <script src="{{ asset('frontend/assets/js/ui-drag-course-chapter.js') }}"></script> --}}
  @vite(['resources/js/admin/ui-drag-course-chapter-admin.js'])
