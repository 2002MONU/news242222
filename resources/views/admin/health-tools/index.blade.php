@extends('admin.layouts.main')
@section('title') Health Tools @endsection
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
               <a href="{{ route('health-tools.create') }}" class="btn btn-primary">Add New</a>
            </div>
            <div class="card-body">
               <div class="table-responsive">
                 <table class="table m-0 align-middle">
                  <thead>
                     <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Image</th>
                        <th>Links</th>
                        <th>Created</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($items as $item)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->category }}</td>
                        <td>@if ($item->status) <span class="badge bg-success">Active</span> @else <span class="badge bg-danger">Inactive</span> @endif</td>
                        <td>{{ $item->order }}</td>
                        <td>
                           @if($item->image)
                           <img src="{{ asset('storage/' . $item->image) }}" style="max-width: 80px;" alt="">
                           @endif
                        </td>
                        <td>
                           @if($item->links && count($item->links) > 0)
                              <span class="badge bg-info">{{ count($item->links) }} links</span>
                           @else
                              <span class="badge bg-secondary">No links</span>
                           @endif
                        </td>
                        <td>{{ $item->updated_at->format('d M Y h:i A') }}</td>
                        <td>
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('health-tools.edit', ['health_tool' => $item->id]) }}" class="btn btn-outline-success btn-sm">
                                    <i class="ri-edit-box-line"></i>
                                </a>
                                <form id="delete-health-tool-{{ $item->id }}" action="{{ route('health-tools.destroy', ['health_tool' => $item->id]) }}" method="POST" style="display: none;">
                                  @csrf
                                  @method('DELETE')
                                </form>

                                <a href="{{ route('health-tools.destroy', ['health_tool' => $item->id]) }}" class="btn btn-outline-danger btn-sm" onclick="event.preventDefault(); if(confirm('Are you sure? You want to Delete this row.')) { document.getElementById('delete-health-tool-{{ $item->id }}').submit(); }">
                                    <i class="ri-delete-bin-line"></i>
                                </a>
                            </div>
                        </td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
               </div>

               {{ $items->links() }}
            </div>
         </div>
      </div>
   </div>
</div>

@endsection