@extends('admin.layouts.main')
@section('title') Add Extra News @endsection
@section('maindashboard')

<div class="app-hero-header d-flex align-items-center">
   <ol class="breadcrumb">
      <li class="breadcrumb-item">
         <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
         <a href="{{route('admin.dashboard')}}">Home</a>
      </li>
      <li class="breadcrumb-item text-primary" aria-current="page">
         <a href="javascript:history.back()"> Back</a>
      </li>
      <li class="breadcrumb-item text-primary" aria-current="page">
         @yield('title')
      </li>
   </ol>
</div>

<div class="app-body">
   <div class="row gx-3">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header">
               <h5 class="card-title"> @yield('title') </h5>
            </div>
            <div class="card-body">
               <form action="{{route('extra-news.store')}}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="row gx-3">
                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Navbar <span class="text-danger">*</span></label>
                           <select name="navbar_id" id="navbar_id" class="form-control">
                              <option value="">Select Navbar</option>
                              @foreach($navbars as $nav)
                                 <option value="{{ $nav->id }}" {{ old('navbar_id') == $nav->id ? 'selected' : '' }}>{{ $nav->name }}</option>
                              @endforeach
                           </select>
                           @error('navbar_id')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Navbar Sub Category (optional)</label>
                           <select name="navbar_sub_id" id="navbar_sub_id" class="form-control">
                              <option value="0">None</option>
                              @foreach($categories as $cat)
                                 <option value="{{ $cat->id }}" {{ old('navbar_sub_id') == $cat->id ? 'selected' : '' }} data-navbar="{{ $cat->navbar_id }}">{{ $cat->name }}</option>
                              @endforeach
                           </select>
                           @error('navbar_sub_id')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Title <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" name="title" placeholder="Enter title" value="{{old('title')}}">
                           @error('title')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Heading</label>
                           <input type="text" class="form-control" name="heading" placeholder="Enter heading" value="{{old('heading')}}">
                           @error('heading')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-12 col-lg-12 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Description</label>
                           <textarea id="description" class="form-control" name="description">{{old('description')}}</textarea>
                           @error('description')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Image</label>
                           <input type="file" class="form-control" name="image">
                           @error('image')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Priority</label>
                           <input type="text" class="form-control" name="priority" placeholder="Enter priority" value="{{old('priority')}}">
                           @error('priority')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Status</label>
                           <select name="status" class="form-control">
                              <option value="">Status</option>
                              <option value="1">Active</option>
                              <option value="0">Inactive</option>
                           </select>
                           @error('status')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-sm-12">
                        <div class="d-flex gap-2 justify-content-end">
                           <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.querySelector('#description');
        if (el) {
            ClassicEditor.create(el).catch( error => { console.error(error); } );
        }

        // filter subcategories by selected navbar
        const navbarSelect = document.querySelector('#navbar_id');
        const subSelect = document.querySelector('#navbar_sub_id');
        function filterSubs(){
            const selected = navbarSelect.value;
            Array.from(subSelect.options).forEach(opt => {
                const nav = opt.dataset.navbar || '0';
                if(opt.value === '0') { opt.hidden = false; opt.disabled = false; return; }
                opt.hidden = (nav !== selected);
            });
            // if currently selected sub is hidden, set to 0
            if(subSelect.selectedOptions.length && subSelect.selectedOptions[0].hidden){ subSelect.value = '0'; }
        }
        navbarSelect?.addEventListener('change', filterSubs);
        filterSubs();
    });
</script>
@endpush
