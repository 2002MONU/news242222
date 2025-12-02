@extends('admin.layouts.main')
@section('title') School Report Details @endsection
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
               <a href="{{ route('school-reports.index') }}" class="btn btn-secondary">Back</a>
            </div>
            <div class="card-body">
               <h3>{{ $item->title }}</h3>
               <p><strong>By:</strong> {{ $item->by }}</p>
               <p><strong>Priority:</strong> {{ $item->priority }}</p>
               <p><strong>Status:</strong> @if ($item->status) <span class="badge bg-success">Active</span> @else <span class="badge bg-danger">Inactive</span> @endif</p>

               @if($item->image || $item->image_url)
               <div class="mb-3"><img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/200x120?text=Image') }}" style="max-width:200px"></div>
               @endif

               <div>
                   {!! $item->description !!}
               </div>

            </div>
         </div>
      </div>
   </div>
</div>

@endsection
