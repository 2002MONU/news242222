@extends('admin.layouts.main')
@section('title') Edit Home Gallery @endsection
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
               <form action="{{route('home-galleries.update', $item->id)}}" method="POST">
                  @csrf
                  @method('PUT')
                  <div class="row gx-3">
                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Name <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" name="name" placeholder="Enter name" value="{{old('name', $item->name)}}">
                           @error('name')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Link</label>
                           <input type="text" class="form-control" name="link" placeholder="Enter link (http://...)" value="{{old('link', $item->link)}}">
                           @error('link')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Priority</label>
                           <input type="text" class="form-control" name="priority" placeholder="Enter priority" value="{{old('priority', $item->priority)}}">
                           @error('priority')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Status</label>
                           <select name="status" class="form-control">
                              <option value="">Status</option>
                              <option value="1" {{ old('status', $item->status) == 1 ? 'selected' : '' }}>Active</option>
                              <option value="0" {{ old('status', $item->status) == 0 ? 'selected' : '' }}>Inactive</option>
                           </select>
                           @error('status')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-sm-12">
                        <div class="d-flex gap-2 justify-content-end">
                           <button class="btn btn-primary" type="submit">Update</button>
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
