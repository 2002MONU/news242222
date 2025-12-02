@extends('admin.layouts.main')
@section('title') View Extra News @endsection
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
                <h3>{{ $item->title }}</h3>
                <p><strong>Navbar:</strong> {{ $item->navbar?->name }}</p>
                <p><strong>Sub Category:</strong> {{ $item->navbarSub?->name ?? 'None' }}</p>
                <p><strong>Heading:</strong> {{ $item->heading }}</p>
               @if($item->image || $item->image_url)
                  <p><img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://via.placeholder.com/360x200?text=Image') }}" style="max-width:360px"></p>
                @endif
                <div>{!! $item->description !!}</div>

                <p><a href="{{ route('extra-news.index') }}" class="btn btn-secondary">Back</a></p>
            </div>
         </div>
      </div>
   </div>
 </div>

@endsection
