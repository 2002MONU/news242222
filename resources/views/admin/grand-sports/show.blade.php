@extends('admin.layouts.main')
@section('title') Grand Sport Details @endsection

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
               <div>
                  <a href="{{ route('grand-sports.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                  <a href="{{ route('grand-sports.index') }}" class="btn btn-secondary">Back</a>
               </div>
            </div>
            <div class="card-body">
               <div class="row">
                  <div class="col-md-8">
                     <div class="row">
                        <div class="col-12">
                           <h4>{{ $item->title }}</h4>
                           @if($item->heading)
                              <h6 class="text-muted">{{ $item->heading }}</h6>
                           @endif
                           @if($item->by)
                              <p class="text-muted">By {{ $item->by }}</p>
                           @endif
                        </div>
                     </div>
                     
                     <div class="row mt-3">
                        <div class="col-12">
                           <h6>Details</h6>
                           <table class="table table-borderless">
                              <tr>
                                 <td><strong>Status:</strong></td>
                                 <td>
                                    @if($item->status)
                                       <span class="badge bg-success">Active</span>
                                    @else
                                       <span class="badge bg-danger">Inactive</span>
                                    @endif
                                 </td>
                              </tr>
                              <tr>
                                 <td><strong>Priority:</strong></td>
                                 <td>{{ $item->priority ?? '-' }}</td>
                              </tr>
                              <tr>
                                 <td><strong>Created:</strong></td>
                                 <td>{{ $item->created_at->format('d M Y h:i A') }}</td>
                              </tr>
                              <tr>
                                 <td><strong>Updated:</strong></td>
                                 <td>{{ $item->updated_at->format('d M Y h:i A') }}</td>
                              </tr>
                           </table>
                        </div>
                     </div>

                     @if($item->description)
                        <div class="row mt-3">
                           <div class="col-12">
                              <h6>Description</h6>
                              <div class="border p-3 bg-light">
                                 {!! nl2br(e($item->description)) !!}
                              </div>
                           </div>
                        </div>
                     @endif
                  </div>
                  
                  <div class="col-md-4">
                     @if($item->image)
                        <div class="card">
                           <div class="card-header">
                              <h6 class="card-title mb-0">Image</h6>
                           </div>
                           <div class="card-body text-center">
                              <img src="{{ $item->image_url }}" alt="{{ $item->title }}" 
                                   class="img-fluid rounded" style="max-width: 100%;">
                           </div>
                        </div>
                     @else
                        <div class="card">
                           <div class="card-body text-center text-muted">
                              <i class="ri-image-line fs-1"></i>
                              <p class="mt-2">No image available</p>
                           </div>
                        </div>
                     @endif
                  </div>
               </div>
            </div>
            <div class="card-footer">
               <a href="{{ route('grand-sports.edit', $item->id) }}" class="btn btn-warning">
                  <i class="ri-edit-line"></i> Edit Grand Sport
               </a>
               <form id="delete-grand-sport-{{ $item->id }}" action="{{ route('grand-sports.destroy', $item->id) }}" method="POST" style="display: none;">
                  @csrf
                  @method('DELETE')
               </form>
               <a href="{{ route('grand-sports.destroy', $item->id) }}" class="btn btn-danger" onclick="event.preventDefault(); if(confirm('Are you sure? You want to Delete this row.')) { document.getElementById('delete-grand-sport-{{ $item->id }}').submit(); }">
                  <i class="ri-delete-bin-line"></i> Delete
               </a>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection