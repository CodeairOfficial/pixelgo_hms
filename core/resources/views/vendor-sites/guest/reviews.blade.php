@extends('vendor-sites.layout.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('vendor-sites.guest.sidebar')
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">My Reviews</h5>
                </div>
                <div class="card-body">
                    @forelse($reviews as $review)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="mb-0">{{ $review->title ?? 'No Title' }}</h6>
                            <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                        </div>
                        <div class="mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                            @endfor
                        </div>
                        <p class="mb-0 text-muted">{{ $review->review_text }}</p>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-muted mb-0">You haven't written any reviews yet.</p>
                    </div>
                    @endforelse

                    @if($reviews->hasPages())
                    <div class="mt-3">
                        {{ $reviews->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
