@extends('admin.layouts.main')
@section('title') Edit Health Tool @endsection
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
               <form action="{{route('health-tools.update', ['health_tool' => $item->id])}}" method="POST" enctype="multipart/form-data" id="healthToolForm">
                  @csrf
                  @method('PUT')
                  <div class="row gx-3">
                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Title <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" name="title" placeholder="Enter title" value="{{old('title', $item->title)}}">
                           @error('title')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Category <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" name="category" placeholder="Enter category" value="{{old('category', $item->category)}}">
                           @error('category')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Image</label>
                           <input type="file" class="form-control" name="image">
                           @if($item->image)
                              <div class="mt-2"><img src="{{ asset('storage/' . $item->image) }}" style="max-width:120px"></div>
                           @endif
                           @error('image')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Order</label>
                           <input type="number" class="form-control" name="order" placeholder="Enter order" value="{{old('order', $item->order)}}" min="0">
                           @error('order')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="col-xxl-6 col-lg-6 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Status</label>
                           <select name="status" class="form-control">
                              <option value="">Status</option>
                              <option value="1" @if(old('status', $item->status) == 1) selected @endif>Active</option>
                              <option value="0" @if(old('status', $item->status) == 0) selected @endif>Inactive</option>
                           </select>
                           @error('status')<div class="error text-danger">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <!-- Links Section -->
                     <div class="col-xxl-12 col-lg-12 col-sm-12">
                        <div class="mb-3">
                           <label class="form-label">Links</label>
                           <div id="links-container">
                              @if($item->links && count($item->links) > 0)
                                 @foreach($item->links as $index => $link)
                                 <div class="link-row mb-3 d-flex gap-2">
                                    <input type="text" class="form-control" name="links[{{ $index }}][name]" placeholder="Link name" value="{{ $link['name'] ?? '' }}">
                                    <input type="url" class="form-control" name="links[{{ $index }}][url]" placeholder="Link URL" value="{{ $link['url'] ?? '' }}">
                                    <button type="button" class="btn btn-outline-danger remove-link {{ count($item->links) <= 1 ? 'd-none' : '' }}">Remove</button>
                                 </div>
                                 @endforeach
                              @else
                                 <div class="link-row mb-3 d-flex gap-2">
                                    <input type="text" class="form-control" name="links[0][name]" placeholder="Link name" value="">
                                    <input type="url" class="form-control" name="links[0][url]" placeholder="Link URL" value="">
                                    <button type="button" class="btn btn-outline-danger remove-link d-none">Remove</button>
                                 </div>
                              @endif
                           </div>
                           <button type="button" id="add-link" class="btn btn-outline-primary">Add Link</button>
                        </div>
                     </div>

                     <div class="col-sm-12">
                        <div class="d-flex gap-2 justify-content-end">
                           <button class="btn btn-primary" type="submit">Update</button>
                        </div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const linksContainer = document.getElementById('links-container');
    const addLinkBtn = document.getElementById('add-link');
    let linkCounter = linksContainer.querySelectorAll('.link-row').length;

    // Add new link row
    addLinkBtn.addEventListener('click', function() {
        const linkRow = document.createElement('div');
        linkRow.className = 'link-row mb-3 d-flex gap-2';
        linkRow.innerHTML = `
            <input type="text" class="form-control" name="links[${linkCounter}][name]" placeholder="Link name" value="">
            <input type="url" class="form-control" name="links[${linkCounter}][url]" placeholder="Link URL" value="">
            <button type="button" class="btn btn-outline-danger remove-link">Remove</button>
        `;
        linksContainer.appendChild(linkRow);
        linkCounter++;

        // Show remove buttons when more than 1 link
        updateRemoveButtons();
    });

    // Remove link row
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-link')) {
            e.target.closest('.link-row').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const removeBtns = document.querySelectorAll('.remove-link');
        if (removeBtns.length > 1) {
            removeBtns.forEach(btn => btn.classList.remove('d-none'));
        } else {
            removeBtns.forEach(btn => btn.classList.add('d-none'));
        }
    }

    // Initialize remove buttons visibility
    updateRemoveButtons();
});
</script>
@endpush