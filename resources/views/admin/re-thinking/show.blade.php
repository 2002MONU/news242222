@extends('admin.layouts.main')
@section('title') View ReThinking @endsection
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
               <a href="{{ route('re-thinking.index') }}" class="btn btn-secondary">Back</a>
            </div>
            <div class="card-body">
               <h4>{{ $item->title }}</h4>
               <p><strong>By:</strong> {{ $item->by }}</p>
               @if($item->image || $item->image_url)
               <div class="mb-3"><img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/300x180?text=Image') }}" style="max-width:300px"></div>
               @endif
               <div>{!! $item->description !!}</div>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection
