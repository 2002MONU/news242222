@extends('admin.layouts.main')
@section('title') View WorldWide24 @endsection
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
               <a href="{{ route('world-wide24s.index') }}" class="btn btn-secondary">Back</a>
            </div>
            <div class="card-body">
               <h4>{{ $item->name }}</h4>
               @if($item->image)
               <div class="mb-3">
                    <img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/200x120?text=Image') }}" alt="" width="200">
               </div>
               @endif
               <p><strong>Date:</strong> {{ $item->date }}</p>
               <div>{!! $item->desciption !!}</div>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection
