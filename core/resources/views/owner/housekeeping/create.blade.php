@extends('owner.layouts.app')
@section('panel')
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header"><h6 class="card-title">Add Task</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('owner.housekeeping.store') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input class="form-control" name="title" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Type</label>
            <select class="form-select" name="type" required>
              <option value="room_cleaning">Room Cleaning</option>
              <option value="floor_cleaning">Floor Cleaning</option>
              <option value="floor_all_rooms">Floor with All Rooms Cleaning</option>
            </select>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Priority</label>
              <select class="form-select" name="priority" required>
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Scheduled At</label>
              <input class="form-control" type="datetime-local" name="scheduled_for">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Assign Staff</label>
            <select class="form-select" name="assigned_staff_id">
              <option value="">Select</option>
              @foreach($staff as $s)
                <option value="{{ $s->id }}">{{ $s->fullname }} ({{ $s->email }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Room</label>
            <select class="form-select" name="room_id">
              <option value="">Select</option>
              @foreach($rooms as $r)
                <option value="{{ $r->id }}">{{ $r->room_number }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Floor</label>
            <input class="form-control" name="floor" placeholder="e.g. 3rd">
          </div>

          <!-- Checklist Section -->
          <div class="mb-3">
            <label class="form-label">@lang('Checklist')</label>
            <select class="form-select select2-auto-tokenize" name="checklist_items[]" multiple="multiple">
                @foreach($checklistItems as $item)
                    <option value="{{ $item->id }}">{{ $item->task_name }}</option>
                @endforeach
            </select>
          </div>
          
          <!-- Products Section -->
          <div class="mb-3">
             <label class="form-label">@lang('Products to Use')</label>
             <div class="product-wrapper">
                 <div class="row gy-2 product-item mb-2">
                     <div class="col-md-7">
                         <select class="form-select" name="products[]">
                             <option value="">@lang('Select Product')</option>
                             @foreach($products as $p)
                                 <option value="{{ $p->id }}">{{ $p->product_name }} (Stock: {{ $p->quantity }} {{ $p->unit }})</option>
                             @endforeach
                         </select>
                     </div>
                     <div class="col-md-3">
                         <input type="number" class="form-control" name="product_quantities[]" placeholder="Qty">
                     </div>
                     <div class="col-md-2">
                         <button type="button" class="btn btn--danger w-100 removeProductBtn"><i class="la la-times"></i></button>
                     </div>
                 </div>
             </div>
             <button type="button" class="btn btn-sm btn--success mt-2 addProductBtn"><i class="la la-plus"></i> @lang('Add Product')</button>
          </div>

          <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="instructions"></textarea>
          </div>
          <button class="btn btn--primary w-100" type="submit">Create</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
    (function($){
        "use strict";
        $('.select2-auto-tokenize').select2({
            tags: true,
            tokenSeparators: [',']
        });

        $('.addProductBtn').on('click', function(){
            var html = `
                 <div class="row gy-2 product-item mb-2">
                     <div class="col-md-7">
                         <select class="form-select" name="products[]">
                             <option value="">@lang('Select Product')</option>
                             @foreach($products as $p)
                                 <option value="{{ $p->id }}">{{ $p->product_name }} (Stock: {{ $p->quantity }} {{ $p->unit }})</option>
                             @endforeach
                         </select>
                     </div>
                     <div class="col-md-3">
                         <input type="number" class="form-control" name="product_quantities[]" placeholder="Qty">
                     </div>
                     <div class="col-md-2">
                         <button type="button" class="btn btn--danger w-100 removeProductBtn"><i class="la la-times"></i></button>
                     </div>
                 </div>
            `;
            $('.product-wrapper').append(html);
        });

        $(document).on('click', '.removeProductBtn', function(){
            $(this).closest('.product-item').remove();
        });
    })(jQuery);
</script>
@endpush
