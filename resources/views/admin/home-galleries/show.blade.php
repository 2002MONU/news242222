@extends('admin.layouts.main')
@section('title') View Home Gallery @endsection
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
               <a href="{{ route('home-galleries.index') }}" class="btn btn-secondary">Back</a>
            </div>
            <div class="card-body">
               <h4>{{ $item->name }}</h4>
               <p><strong>Link:</strong> <a href="{{ $item->link }}" target="_blank">{{ $item->link }}</a></p>
               <p><strong>Priority:</strong> {{ $item->priority }}</p>
               <p><strong>Status:</strong> {{ $item->status ? 'Active' : 'Inactive' }}</p>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection
