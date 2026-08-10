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
                    <h5 class="mb-0">My Wishlist</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($wishlist as $item)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $item->roomType->image }}" class="card-img-top" alt="{{ $item->roomType->name }}" style="height: 200px; object-fit: cover;">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title">{{ $item->roomType->name }}</h5>
                                    <p class="card-text text-muted text-truncate">{{ $item->roomType->description }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-primary">{{ showAmount($item->roomType->daily_price) }} / Night</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-4">
                            <p class="text-muted mb-0">Your wishlist is empty.</p>
                        </div>
                        @endforelse
                    </div>

                    @if($wishlist->hasPages())
                    <div class="mt-3">
                        {{ $wishlist->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
