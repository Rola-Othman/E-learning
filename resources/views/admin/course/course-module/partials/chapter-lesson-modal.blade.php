   <div class="modal-content">
       <div class="modal-header">
           <h1 class="modal-title fs-5" id="exampleModalLabel">{{ @$editMode == true ? 'Update Lesson' : 'Create Lesson' }}
           </h1>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>
       <div class="modal-body">
           <form
               action="{{ @$editMode == true
                   ? route('admin.course-content.update-lesson', $lesson?->id)
                   : route('admin.course-content.store-lesson') }}"
               method="POST">
               @csrf
               <input type="hidden" name="course_id" value="{{ $courseId }}"> {{-- تخزين رقم الكورس | Store Course id --}}
               <input type="hidden" name="chapter_id" value="{{ $chapterId }}"> {{-- تخزين رقم الشابتر | Store chapter id --}}

               <div class="row">
                   <div class="col-md-12">
                       <div class="form-group mb-3 add_course_basic_info_imput">
                           <label for="title">Title</label> {{-- عنوان الحقل | Field title --}}
                           <input value="{{ @$lesson?->title }}" type="text" name="title" id=title"
                               class="form-control" required>
                           {{-- حقل لعنوان الدرس | field for lesson title --}}
                       </div>
                   </div>
                   <div class="col-md-6">
                       <div class="form-group mb-3">
                           <label for="title">Source</label> {{-- عنوان الحقل | Field title --}}
                           <select name="source" class="add_course_basic_info_imput source_storage" required>
                               <option value="">Select Source</option>
                               @foreach (config('course.video_sources') as $source => $name)
                                   <option @selected(@$lesson?->storage == $source) value="{{ $source }}">{{ $name }}
                                   </option>
                               @endforeach
                           </select> {{-- حقل للمصدر | field for Source --}}
                       </div>

                       <div>{{-- class="col-xl-6" --}}
                           <div
                               class="add_course_basic_info_imput upload_source {{ @$lesson?->storage == 'upload' ? '' : 'd-none' }}">
                               <label for="#">Path</label>
                               <div class="input-group">
                                   <span class="input-group-btn">
                                       <a id="lfm" data-input="thumbnail" data-preview="holder"
                                           class="btn btn-primary">
                                           <i class="fa fa-picture-o"></i> Choose
                                       </a>
                                   </span>
                                   <input id="thumbnail" class="form-control source_input" type="text"
                                       value="{{ @$lesson?->file_path }}" name="file">
                               </div>
                           </div>

                           <div
                               class="add_course_basic_info_imput external_source {{ @$lesson?->storage != 'upload' ? '' : 'd-none' }}">
                               <label for="#">Path</label>
                               <input type="text" class="source_input" name='url'
                                   value="{{ @$lesson?->file_path }}"> {{-- حقل المسار| Path field --}}
                           </div>
                       </div>
                   </div>
                   <div class="col-md-6">
                       <div class="form-group mb-3">
                           <label for="file_type">File Type</label> {{-- عنوان الحقل | Field title --}}
                           <select name="file_type" id="file_type" class="add_course_basic_info_imput" required>
                               <option value="">Select File Type</option>
                               @foreach (config('course.file_types') as $file => $name)
                                   <option @selected(@$lesson?->file_type == $file) value="{{ $file }}"
                                       value="{{ $file }}">{{ $name }}</option>
                               @endforeach
                           </select> {{-- حقل نوع الملف | field for File Type --}}
                       </div>
                       <div class="form-group mb-3 add_course_basic_info_imput">
                           <label for="duration">Duration</label> {{-- عنوان الحقل | Field title --}}
                           <input type="text" name="duration" id="duration" value="{{ @$lesson?->duration }}"
                               class="form-control" required>
                           {{-- حقل لعنوان المدة | field for lesson duration --}}
                       </div>
                   </div>


                   <div class="col-md-12">
                       <div class="add_course_more_info_checkbox">
                           <div class="form-check" style="width: 40%;">
                               <input class="form-check-input" name='is_preview' type="checkbox" value="1"
                                   id="preview" @checked(@$lesson?->is_preview === 1)> {{-- حقل هل هو للعرض | preview field --}}
                               <label class="form-check-label" for="preview">Is Preview?</label>
                           </div>
                           <div class="form-check" style="width: 40%;">
                               <input class="form-check-input" name='downloadable' type="checkbox" value="1"
                                   id="downloadable" @checked(@$lesson?->downloadable === 1)> {{-- حقل هل هو للعرض | preview field --}}
                               <label class="form-check-label" for="downloadable">Is Downloadable?</label>
                           </div>
                       </div>
                   </div>
                   <div class="col-md-12">
                       <div class="form-group mb-3">
                           <label for="title">Description</label> {{-- عنوان الحقل | Field title --}}
                           <textarea name="description" id=Description" class="add_course_basic_info_imput" cols="30" rows="10" required>{!! @$lesson?->description !!}
                        </textarea>
                           {{-- حقل لعنوان الوصف | field for lesson desc --}}
                       </div>
                   </div>

                   {{-- </div> --}}

                   <div class="form-group text-end">
                       <button type="submit"
                           class="btn btn-primary">{{ @$editMode == true ? 'Update' : 'Create' }}</button>
                       {{-- حفظ الشابتر | Save chapter --}}
                   </div>
               </div>
           </form>
       </div>
   </div>
   <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
   <script>
       $('#lfm').filemanager('file', {
           prefix: '/admin/laravel-filemanager'
       });
   </script>
