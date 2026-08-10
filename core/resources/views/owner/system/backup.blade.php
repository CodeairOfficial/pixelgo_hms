@extends('owner.layouts.app')
@section('panel')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="card-title">Backups</h6>
    <div class="d-flex gap-2">
      <button class="btn btn--primary" type="button" data-bs-toggle="modal" data-bs-target="#backupModal">Create Backup</button>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table--light style--two">
        <thead><tr><th>ID</th><th>Path</th><th>Size</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse($backups as $b)
            <tr>
              <td>{{ $b->id }}</td>
              <td>{{ $b->path }}</td>
              <td>{{ $b->size }}</td>
              <td>{{ showDateTime($b->created_at) }}</td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline--primary" href="{{ route('admin.backup.download', $b->id) }}">Download</a>
                <form method="POST" action="{{ route('admin.backup.delete', $b->id) }}" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn--danger" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="100%" class="text-center">No backups</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- Backup Modal -->
<div class="modal fade" id="backupModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Backup</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.backup.create') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Select what do you want to backup:</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="types[]" value="codes" id="backupCodes" checked>
              <label class="form-check-label" for="backupCodes">Codes</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="types[]" value="media" id="backupMedia" checked>
              <label class="form-check-label" for="backupMedia">Media</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="types[]" value="database" id="backupDatabase">
              <label class="form-check-label" for="backupDatabase">Database</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="backupAll">
              <label class="form-check-label" for="backupAll">All</label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn--secondary" data-bs-dismiss="modal">Close</button>
          <button class="btn btn--primary" type="submit">Create</button>
        </div>
      </form>
    </div>
  </div>
</div>
@push('script')
<script>
  (function(){
    var all = document.getElementById('backupAll');
    if(all){
      all.addEventListener('change', function(){
        var c = document.getElementById('backupCodes');
        var m = document.getElementById('backupMedia');
        var d = document.getElementById('backupDatabase');
        [c,m,d].forEach(function(el){ el.checked = all.checked; });
      });
    }
  })();
</script>
@endpush
@endsection
