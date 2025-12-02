@extends('admin.layouts.main')
@section('title') Headline Details @endsection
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
        <div class="card-header">
          <h5 class="card-title"> @yield('title') </h5>
        </div>
        <div class="card-body">
          <p><strong>Heading:</strong> {{ $headline->heading }}</p>
          <p><strong>Title:</strong> {{ $headline->title }}</p>
          <p><strong>Slug:</strong> {{ $headline->slug }}</p>
          <p><strong>Title Description:</strong> {{ $headline->title_description }}</p>
          <p><strong>Description:</strong> {!! nl2br(e($headline->description)) !!}</p>
          <p><strong>Priority:</strong> {{ $headline->priority }}</p>
          <p><strong>Status:</strong> @if($headline->status) <span class="badge bg-success">Active</span> @else <span class="badge bg-danger">Inactive</span> @endif</p>
          @if($headline->image || $headline->image_url)
            <p><img src="{{ $headline->image_url ?? ($headline->image ? asset('storage/' . $headline->image) : 'https://via.placeholder.com/200x120?text=Image') }}" alt="Image" style="max-width:200px;"></p>
          @endif
          <p><strong>Created:</strong> {{ $headline->created_at->format('d M Y h:i A') }}</p>
          <a href="{{ route('headlines.index') }}" class="btn btn-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection