@extends('admin.layouts.main')
@section('title') Grand Sports Management @endsection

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
               <a href="{{ route('grand-sports.create') }}" class="btn btn-primary">Add New Grand Sport</a>
            </div>
            <div class="card-body">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

               <div class="table-responsive">
                 <table class="table m-0 align-middle">
                  <thead>
                     <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>Heading</th>
                        <th>By</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Created</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse($items as $item)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ Str::limit($item->title, 50) }}</td>
                        <td>{{ $item->heading ?? '-' }}</td>
                        <td>{{ $item->by ?? '-' }}</td>
                        <td>@if ($item->status) <span class="badge bg-success">Active</span> @else <span class="badge bg-danger">Inactive</span> @endif</td>
                        <td>{{ $item->priority ?? '-' }}</td>
                        <td>{{ $item->updated_at->format('d M Y h:i A') }}</td>
                        <td>
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('grand-sports.show', $item->id) }}" class="btn btn-outline-info btn-sm">
                                    <i class="ri-eye-line"></i>
                                </a>
                                <a href="{{ route('grand-sports.edit', $item->id) }}" class="btn btn-outline-success btn-sm">
                                    <i class="ri-edit-box-line"></i>
                                </a>
                                <form id="delete-grand-sport-{{ $item->id }}" action="{{ route('grand-sports.destroy', $item->id) }}" method="POST" style="display: none;">
                                  @csrf
                                  @method('DELETE')
                                </form>

                                <a href="{{ route('grand-sports.destroy', $item->id) }}" class="btn btn-outline-danger btn-sm" onclick="event.preventDefault(); if(confirm('Are you sure? You want to Delete this row.')) { document.getElementById('delete-grand-sport-{{ $item->id }}').submit(); }">
                                    <i class="ri-delete-bin-line"></i>
                                </a>
                            </div>
                        </td>
                     </tr>
                     @empty
                     <tr>
                        <td colspan="8" class="text-center">No grand sports found.</td>
                     </tr>
                     @endforelse
                  </tbody>
               </table>
               </div>

               {{ $items->links() }}
            </div>
         </div>
      </div>
   </div>
</div>@endsection