@extends('admin.layouts.main')
@section('title') Edit Art Entertaiment @endsection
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
                    <form action="{{route('art-entertaiments.update', ['art_entertaiment' => $item->id])}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row gx-3">
                            <div class="col-xxl-6 col-lg-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title" placeholder="Enter title" value="{{old('title', $item->title)}}">
                                    @error('title')<div class="error text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-xxl-6 col-lg-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Heading</label>
                                    <input type="text" class="form-control" name="heading" placeholder="Enter heading" value="{{old('heading', $item->heading)}}">
                                    @error('heading')<div class="error text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-xxl-6 col-lg-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">By</label>
                                    <input type="text" class="form-control" name="by" placeholder="Enter author" value="{{old('by', $item->by)}}">
                                    @error('by')<div class="error text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-xxl-12 col-lg-12 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea id="description" class="form-control" name="description">{{old('description', $item->description)}}</textarea>
                                    @error('description')<div class="error text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-xxl-6 col-lg-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Image</label>
                                     @if($item->image || $item->image_url)
                                         <div><img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/120x80?text=Image') }}" style="height:80px"></div>
                                    @endif
                                    <input type="file" class="form-control" name="image">
                                    @error('image')<div class="error text-danger">{{ $message }}</div>@enderror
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
                                        <option value="1" {{ old('status', $item->status) == '1' ? ' selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $item->status) == '0' ? ' selected' : '' }}>Inactive</option>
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

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
<script>
     document.addEventListener('DOMContentLoaded', function() {
          const el = document.querySelector('#description');
          if (el) {
                ClassicEditor.create(el).catch( error => { console.error(error); } );
          }
     });
</script>
@endpush
