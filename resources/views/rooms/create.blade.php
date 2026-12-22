 @extends('layouts.app')

 @section('title', 'Create Room')

 @push('styles')
 <link rel="stylesheet" href="{{ asset('css/room/create.css') }}">
 @endpush

 @section('content')
 <div class="container-fluid py-4 room-page">

     {{-- PAGE HEADER --}}
     <div class="d-flex justify-content-between align-items-center mb-4">
         <div>
             <h4 class="page-title mb-1">Create Room</h4>
             <p class="text-muted mb-0">បង្កើតបន្ទប់រៀនថ្មី</p>
         </div>

         <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">
             <i class="bi bi-arrow-left me-1"></i>
             ត្រឡប់ក្រោយ
         </a>
     </div>

     {{-- ALERT --}}
     <div id="roomAlert" class="alert d-none" role="alert"></div>

     {{-- CREATE FORM --}}
     <div class="card border-0 shadow-sm">
         <div class="card-header bg-white py-3">
             <h6 class="mb-0 fw-semibold">
                 <i class="bi bi-door-open me-2"></i>
                 ព័ត៌មានបន្ទប់រៀន
             </h6>
         </div>

         <div class="card-body">
             <form id="roomForm" data-mode="create" data-index-url="{{ route('rooms.index') }}">

                 {{-- CLASS INFORMATION --}}
                 <div class="row g-3 mb-4">

                     {{-- CLASS TYPE --}}
                     <div class="col-md-4">
                         <label for="class_type_id" class="form-label">
                             ប្រភេទថ្នាក់ <span class="text-danger">*</span>
                         </label>

                         <select name="class_type_id" id="class_type_id" class="form-select" data-default="{{ $selectedClassTypeId }}" required>
                             @forelse($classTypes as $classType)
                             <option value="{{ $classType->class_type_id }}" @selected($classType->class_type_id == $selectedClassTypeId)>
                                 {{ $classType->name }}
                             </option>
                             @empty
                             <option value="">មិនមានប្រភេទថ្នាក់</option>
                             @endforelse
                         </select>

                         <div class="text-danger small mt-1" data-error="class_type_id"></div>
                     </div>

                     {{-- CLASS LEVEL --}}
                     <div class="col-md-4">
                         <label for="classlevel_id" class="form-label">
                             កម្រិតថ្នាក់ <span class="text-danger">*</span>
                         </label>

                         <select name="classlevel_id" id="classlevel_id" class="form-select" data-default="{{ $selectedClassLevelId }}" required>
                             @forelse($classLevels as $classLevel)
                             <option value="{{ $classLevel->classlevel_id }}" @selected($classLevel->classlevel_id == $selectedClassLevelId)>
                                 {{ $classLevel->level_name_kh ?: $classLevel->level_name }}
                             </option>
                             @empty
                             <option value="">មិនមានកម្រិតថ្នាក់</option>
                             @endforelse
                         </select>

                         <div class="text-danger small mt-1" data-error="classlevel_id"></div>
                     </div>

                     {{-- SCHOOL CLASS --}}
                     <div class="col-md-4">
                         <label for="schoolclass_id" class="form-label">
                             School Class <span class="text-danger">*</span>
                         </label>

                         <select name="schoolclass_id" id="schoolclass_id" class="form-select" data-default="{{ $selectedSchoolClassId }}" required>

                             <option value="">ជ្រើសរើសថ្នាក់រៀន</option>

                             @foreach($schoolClasses as $schoolClass)
                             <option value="{{ $schoolClass->schoolclass_id }}" @selected((string) $schoolClass->schoolclass_id === (string) $selectedSchoolClassId)>
                                 {{ $schoolClass->class_name }}
                             </option>
                             @endforeach

                         </select>

                         <div class="text-danger small mt-1" data-error="schoolclass_id"></div>
                     </div>

                 </div>

                 <hr>

                 {{-- ROOM NAMES --}}
                 <div class="d-flex justify-content-between align-items-center mb-3">
                     <div>
                         <h6 class="fw-semibold mb-1">ឈ្មោះបន្ទប់</h6>
                         <small class="text-muted">
                             អ្នកអាចបន្ថែមបន្ទប់ច្រើនក្នុងថ្នាក់តែមួយ។
                         </small>
                     </div>

                     <button type="button" id="btnAddRoom" class="btn btn-sm btn-outline-primary">
                         <i class="bi bi-plus-circle me-1"></i>
                         បន្ថែមបន្ទប់
                     </button>
                 </div>

                 {{-- ROOM INPUT LIST --}}
                 <div id="roomNameList">
                     <div class="room-input-row d-flex gap-2 mb-2 align-items-center">
                         <input type="hidden" name="room_ids[]" value="">

                         <input type="text" name="room_names[]" class="form-control room-name-input" placeholder="បញ្ចូលឈ្មោះបន្ទប់" required>

                         <button type="button" class="btn btn-danger btn-remove-room" data-has-students="0" disabled title="មិនអាចលុបបន្ទប់ចុងក្រោយបានទេ">
                             <i class="bi bi-trash"></i>
                         </button>
                     </div>
                 </div>

                 <div class="text-danger small mt-1" data-error="room_names"></div>

                 <hr>

                 {{-- STATUS --}}
                 <div class="mb-4">
                     <label for="status" class="form-label">ស្ថានភាព</label>

                     <select name="status" id="status" class="form-select">
                         <option value="1" selected>Active</option>
                         <option value="0">Inactive</option>
                     </select>

                     <div class="text-danger small mt-1" data-error="status"></div>
                 </div>

                 {{-- BUTTONS --}}
                 <div class="d-flex justify-content-end gap-2 form-actions">
                     <a href="{{ route('rooms.index') }}" class="btn btn-light border">
                         <i class="bi bi-x-circle me-1"></i>
                         បោះបង់
                     </a>

                     <button type="submit" id="btnSaveRoom" class="btn btn-primary">
                         <i class="bi bi-save me-1"></i>
                         រក្សាទុក
                     </button>
                 </div>

             </form>
         </div>
     </div>

 </div>
 @endsection

 @push('scripts')
 <script src="{{ asset('js/api/room_api.js') }}"></script>
 <script src="{{ asset('js/cud/room_cud.js') }}"></script>
 @endpush
