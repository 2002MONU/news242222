@extends('admin.layouts.main')
@section('title') World News @endsection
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
     @if(session('success'))
     <div class="alert bg-success text-white alert-dismissible fade show" role="alert">
         {{session('success')}}
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
     </div>
     @endif

     <div class="row gx-3">
       <div class="col-sm-12">
         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between">
                 <h5 class="card-title"> @yield('title')</h5>
                 <a href="{{route('world-news.create')}}" class="btn btn-primary ms-auto">Add World News</a>
               </div>
           <div class="card-body">

             <div class="table-responsive">
               <table class="table m-0 align-middle">
                 <thead>
                   <tr>
                     <th>Id</th>
                     <th>Heading</th>
                     <th>Title</th>
                     <th>Status</th>
                     <th>Priority</th>
                     <th>Image</th>
                     <th>Created</th>
                     <th>Actions</th>
                   </tr>
                 </thead>
                   <tbody>
                      @foreach ($worlds as $world)
                        <tr>
                             <td>{{ $loop->iteration }}</td>
                             <td>{{ $world->heading }}</td>
                             <td>{{ $world->title }}</td>
                             <td>@if ($world->status) <span class="badge bg-success">Active</span> @else <span class="badge bg-danger">Inactive</span> @endif</td>
                             <td>{{ $world->priority }}</td>
                             <td>
                               @if($world->image || $world->image_url)
                                 <img src="{{ $world->image_url ?? ($world->image ? asset('storage/' . $world->image) : 'https://via.placeholder.com/80?text=Image') }}" alt="Image" style="max-width: 80px;">
                               @endif
                             </td>
                             <td>{{ $world->updated_at->format('d M Y h:i A') }}</td>
                             <td>
                                 <div class="d-inline-flex gap-1">
                                     <a href="{{ route('world-news.edit', ['world_news' => $world->id]) }}" class="btn btn-outline-success btn-sm">
                                         <i class="ri-edit-box-line"></i>
                                     </a>
                                     <form id="delete-world-{{ $world->id }}" action="{{ route('world-news.destroy', ['world_news' => $world->id]) }}" method="POST" style="display: none;">
                                       @csrf
                                       @method('DELETE')
                                   </form>

                                   <a href="{{ route('world-news.destroy', ['world_news' => $world->id]) }}" class="btn btn-outline-danger btn-sm" onclick="event.preventDefault(); if(confirm('Are you sure? You want to Delete this row.')) { document.getElementById('delete-world-{{ $world->id }}').submit(); }">
                                       <i class="ri-delete-bin-line"></i>
                                   </a>
                                 </div>
                             </td>
                         </tr>
                         @endforeach
                   </tbody>
               </table>
             </div>

           </div>
         </div>
       </div>
     </div>

   </div>
@endsection
