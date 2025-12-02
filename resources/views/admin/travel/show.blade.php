@extends('admin.layouts.main')
@section('title') Travel Details @endsection
@section('maindashboard')

<div class="app-hero-header d-flex align-items-center">
   <ol class="breadcrumb">
      <li class="breadcrumb-item">
         <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
         <a href="{{route('admin.dashboard')}}">Home</a>
      </li>
      <li class="breadcrumb-item text-primary" aria-current="page">
         <a href="{{route('travel.index')}}"> Travels</a>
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
               <dl class="row">
                  <dt class="col-sm-3">Title</dt>
                  <dd class="col-sm-9">{{ $item->title }}</dd>

                  <dt class="col-sm-3">Heading</dt>
                  <dd class="col-sm-9">{{ $item->heading }}</dd>

                  <dt class="col-sm-3">Description</dt>
                  <dd class="col-sm-9">{!! $item->description !!}</dd>

                  <dt class="col-sm-3">Image</dt>
                  <dd class="col-sm-9">
                        @if($item->image || $item->image_url)
                        <img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/300x180?text=Image') }}" style="max-width:300px">
                     @else
                        No image
                     @endif
                  </dd>

                  <dt class="col-sm-3">Priority</dt>
                  <dd class="col-sm-9">{{ $item->priority }}</dd>

                  <dt class="col-sm-3">Status</dt>
                  <dd class="col-sm-9">{{ $item->status ? 'Active' : 'Inactive' }}</dd>
               </dl>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection
