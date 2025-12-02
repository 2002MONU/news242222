@extends('admin.layouts.main')
@section('title') Edit Sport News @endsection
@section('maindashboard')

<div class="app-hero-header d-flex align-items-center">
   <ol class="breadcrumb">
      <li class="breadcrumb-item">
         <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
         <a href="{{route('admin.dashboard')}}">Home</a>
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
            <div class="card-header d-flex justify-content-between align-items-center">
               <h5 class="card-title"> @yield('title') </h5>
               <a href="{{ route('sport-news.index') }}" class="btn btn-secondary">Back</a>
            </div>
            <div class="card-body">
               <form action="{{ route('sport-news.update', ['sport_news' => $item->id]) }}" method="POST">
                 @csrf
                 @method('PUT')

                 <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
                 </div>

                 <div class="mb-3">
                    <label class="form-label">Slug (optional)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $item->slug) }}">
                 </div>

                 <div class="mb-3">
                    <label class="form-label">By</label>
                    <input type="text" name="by" class="form-control" value="{{ old('by', $item->by) }}">
                 </div>

                 <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description', $item->description) }}</textarea>
                 </div>

                 <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                      <option value="1" @if($item->status) selected @endif>Active</option>
                      <option value="0" @if(!$item->status) selected @endif>Inactive</option>
                    </select>
                 </div>

                 <div class="mb-3">
                    <label class="form-label">Priority</label>
                    <input type="text" name="priority" class="form-control" value="{{ old('priority', $item->priority) }}">
                 </div>

                 <button class="btn btn-primary">Update</button>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

@push('scripts')
<script src="https://cdn.ckeditor.com/4.20.2/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description');
</script>
@endpush

@endsection
