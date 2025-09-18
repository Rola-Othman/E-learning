   <div class="modal-content">
       <div class="modal-header">
           <h1 class="modal-title fs-5" id="exampleModalLabel">
               {{ @$editMode == true ? 'Update Chapter' : 'Create Chapter' }}
           </h1>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>
       <div class="modal-body">
           <form
               action="{{ @$editMode == true
                   ? route('instructor.course-content.update-chapter', @$chapter->id)
                   : route('instructor.course-content.store-chapter', $id) }}"
               method="POST">
               @csrf
               <div class="form-group mb-3">
                   <label for="title">Title</label> {{-- عنوان الحقل | Field title --}}
                   <input type="text" name="title" id=title" class="form-control" value="{{ @$chapter?->title }}"
                       required> {{-- حقل لعنوان الشابتر | field for chapter title --}}
               </div>
               <div class="form-group text-end">
                   <button type="submit" class="btn btn-primary">{{ @$editMode == true ? 'Update' : 'Create' }}</button>
                   {{-- حفظ الشابتر | Save chapter --}}
               </div>
           </form>
       </div>
   </div>
