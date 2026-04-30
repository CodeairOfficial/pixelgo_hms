<!-- navbar-wrapper start -->
<nav class="navbar-wrapper {{ isset($is_launcher) && $is_launcher ? 'app-launcher-header' : 'system-header' }}">
    <div class="navbar__left">
        <button class="res-sidebar-open-btn me-3" type="button"><i class="las la-bars"></i></button>
        <form class="navbar-search">
            <input autocomplete="off" class="navbar-search-field" id="searchInput" name="#0" placeholder="@lang('Search here...')" type="search">
            <i class="las la-search"></i>
            <ul class="search-list"></ul>
        </form>
    </div>
    <div class="navbar__right">
        <ul class="navbar__action-list">

            <li class="me-2 d-none d-lg-block">
                <a href="{{ route('owner.dashboard') }}" class="btn {{ isset($is_launcher) && $is_launcher ? 'btn-outline-dark' : 'btn-outline-light' }} h-45 d-flex align-items-center justify-content-center p-0" style="border-radius: 50%; width: 45px; transition: all 0.3s ease;">
                    <i class="las la-home m-0" style="font-size: 1.5rem; line-height: 1;"></i>
                </a>
            </li>

            @php
                $owner = authOwner();
                $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
                $activeMode = activeBusinessMode();
                $modeIcons = [
                    'hotel' => 'la-hotel',
                    'restaurant' => 'la-utensils',
                    'bar' => 'la-glass-martini',
                    'banquet' => 'la-glass-cheers',
                    'resort' => 'la-umbrella-beach'
                ];
            @endphp

            @if(count($modes) > 1)
            <style>
                .business-mode-btn:hover {
                    color: #000 !important;
                }
                .business-mode-btn:hover i.las {
                    color: #000 !important;
                }
            </style>
            <li class="dropdown me-2 d-none d-lg-block">
                <button type="button" class="btn {{ isset($is_launcher) && $is_launcher ? 'btn-outline-dark' : 'btn-outline-light' }} business-mode-btn dropdown-toggle fw-normal d-flex align-items-center gap-2 h-45" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="las {{ $modeIcons[$activeMode] ?? 'la-briefcase' }}"></i> 
                    <span>{{ ucfirst($activeMode) }} Operations</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu--md p-2 box--shadow1 border-0">
                    <div class="dropdown-menu__header px-2 py-1 mb-2">
                        <span class="caption text-muted" style="font-size: 0.8rem; text-transform: uppercase;">@lang('Select Business Model')</span>
                    </div>
                    <ul class="list-unstyled mb-0">
                        @foreach($modes as $mode)
                            <li>
                                <a class="dropdown-item d-flex justify-content-between align-items-center rounded py-2 px-3 {{ $activeMode === $mode ? 'bg--primary text-white' : '' }}" href="javascript:void(0)" onclick="switchBusinessMode('{{ $mode }}')">
                                    <span class="{{ $activeMode === $mode ? 'text-white' : 'text-dark' }}"><i class="las {{ $modeIcons[$mode] ?? 'la-briefcase' }} me-2"></i>{{ ucfirst($mode) }}</span>
                                    @if($activeMode === $mode)
                                        <i class="las la-check-circle text-white"></i>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </li>
            @endif

            @php($hotels = \App\Models\Hotel::currentOwner()->orderByDesc('is_default')->orderBy('id')->get())
            @php($activeHotelId = session()->get('active_hotel_id'))
            @php($activeHotel = $hotels->firstWhere('id', $activeHotelId) ?? $hotels->first())
            {{-- Desktop Items --}}
            <li class="dropdown me-2 d-none d-lg-block">
                <button type="button" class="btn btn--primary h-45" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ $activeHotel ? $activeHotel->name : 'Select Hotel' }}
                </button>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu--md p-2" style="min-width:260px;max-width:80vw;max-height:320px;overflow:auto">
                    <div class="px-2 pb-2">
                        <input type="search" class="form-control form-control-sm" placeholder="Search hotels" id="hotelSearchInput">
                    </div>
                    <ul class="list-unstyled mb-0" id="hotelList">
                        @forelse($hotels as $hotel)
                            <li>
                                <a class="dropdown-item d-flex justify-content-between align-items-center hotel-item" data-name="{{ strtolower($hotel->name) }}" href="{{ route('owner.hotels.switch', $hotel->id) }}">
                                    <span>{{ $hotel->name }}</span>
                                    @if(($activeHotel?->id) === $hotel->id)
                                        <span class="badge badge--success">Active</span>
                                    @endif
                                </a>
                            </li>
                        @empty
                            <li class="px-3 py-2 text-muted">No hotels</li>
                        @endforelse
                    </ul>
                </div>
            </li>

            <li class="dropdown me-2 d-none d-lg-block">
                <button type="button" class="btn btn--info h-45" data-bs-toggle="dropdown" aria-expanded="false">Links</button>
                <ul class="dropdown-menu dropdown-menu--md p-2">
                    <li><a class="dropdown-item" href="#" onclick="openDayShiftModal();return false;">Day Open/Close</a></li>
                    <li><a class="dropdown-item" href="{{ route('owner.day_shift.history') }}">Day History</a></li>
                    <li><a class="dropdown-item" href="{{ route('owner.day_shift.report') }}">Day Reports</a></li>
                </ul>
            </li>

            <li class="d-none d-lg-block dropdown">
                <button type="button" class="btn btn--primary h-45" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="las la-cash-register"></i> POS
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0 border-0 box--shadow1">
                    <a class="dropdown-item d-flex align-items-center px-3 py-2" href="{{ route('owner.restaurant.pos.index') }}">
                        <i class="dropdown-menu__icon las la-utensils"></i>
                        <span class="dropdown-menu__caption">@lang('Restaurant POS')</span>
                    </a>
                    <a class="dropdown-item d-flex align-items-center px-3 py-2" href="{{ route('owner.bar.pos.index') }}">
                        <i class="dropdown-menu__icon las la-glass-martini"></i>
                        <span class="dropdown-menu__caption">@lang('Bar POS')</span>
                    </a>
                </div>
            </li>

            {{-- Mobile More Menu --}}
            <li class="dropdown d-lg-none me-2">
                <i class="las la-ellipsis-v"></i>
                <div class="dropdown-menu dropdown-menu-end p-0 border-0 box--shadow1" style="min-width: 250px;">
                    <div class="dropdown-menu__header">
                        <span class="caption">@lang('Quick Actions')</span>
                    </div>
                    <div class="dropdown-menu__body p-2">
                         @if(count($modes) > 1)
                         <h6 class="dropdown-header px-2">@lang('Select Business Model')</h6>
                         <div style="max-height: 200px; overflow-y: auto;">
                            @foreach($modes as $mode)
                                <a class="dropdown-item d-flex justify-content-between align-items-center {{ $activeMode === $mode ? 'fw-bold text--primary' : '' }}" href="javascript:void(0)" onclick="switchBusinessMode('{{ $mode }}')">
                                    <span><i class="las {{ $modeIcons[$mode] ?? 'la-briefcase' }} me-1"></i> {{ ucfirst($mode) }}</span>
                                    @if($activeMode === $mode)
                                        <i class="las la-check-circle text--primary"></i>
                                    @endif
                                </a>
                            @endforeach
                         </div>
                         <div class="dropdown-divider"></div>
                         @endif

                         <h6 class="dropdown-header px-2">@lang('Select Hotel')</h6>
                         <div style="max-height: 200px; overflow-y: auto;">
                            @forelse($hotels as $hotel)
                                <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('owner.hotels.switch', $hotel->id) }}">
                                    <span>{{ $hotel->name }}</span>
                                    @if(($activeHotel?->id) === $hotel->id)
                                        <i class="las la-check text--success"></i>
                                    @endif
                                </a>
                            @empty
                                <span class="dropdown-item text-muted">No hotels</span>
                            @endforelse
                         </div>
                         <div class="dropdown-divider"></div>
                         <h6 class="dropdown-header px-2">@lang('Links')</h6>
                         <a class="dropdown-item" href="#" onclick="openDayShiftModal();return false;">Day Open/Close</a>
                         <a class="dropdown-item" href="{{ route('owner.day_shift.history') }}">Day History</a>
                         <a class="dropdown-item" href="{{ route('owner.day_shift.report') }}">Day Reports</a>
                         <div class="dropdown-divider"></div>
                         <a class="dropdown-item fw-bold text--primary" href="{{ route('owner.restaurant.pos.index') }}">
                            <i class="las la-utensils"></i> @lang('Restaurant POS')
                         </a>
                         <a class="dropdown-item fw-bold text--info" href="{{ route('owner.bar.pos.index') }}">
                            <i class="las la-glass-martini"></i> @lang('Bar POS')
                         </a>
                    </div>
                </div>
            </li>

            @can(['owner.notification.read', 'owner.notifications'])
                <li class="dropdown">
                    <button type="button" class="primary--layer notification-bell" data-bs-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false">
                        <span data-bs-toggle="tooltip" data-bs-placement="bottom" title="@lang('Unread Notifications')">
                            <i class="las la-bell @if ($ownerNotificationCount > 0) icon-left-right @endif"></i>
                        </span>
                        @if ($ownerNotificationCount > 0)
                            <span class="notification-count">{{ $ownerNotificationCount <= 9 ? $ownerNotificationCount : '9+' }}</span>
                        @endif
                    </button>

                    <div class="dropdown-menu dropdown-menu--md p-0 border-0 box--shadow1 dropdown-menu-right">
                        <div class="dropdown-menu__header">
                            <span class="caption">@lang('Notification')</span>
                            @if ($ownerNotificationCount > 0)
                                <p>@lang('You have') {{ $ownerNotificationCount }} @lang('unread notification')</p>
                            @else
                                <p>@lang('No unread notification found')</p>
                            @endif
                        </div>
                        <div class="dropdown-menu__body">
                            @foreach ($ownerNotifications as $notification)
                                <a class="dropdown-menu__item" href="@if (can('owner.notification.read')) {{ route('owner.notification.read', $notification->id) }} @else javascript:void(0) @endif">
                                    <div class="navbar-notifi">
                                        <div class="navbar-notifi__right">
                                            <h6 class="notifi__title">{{ __($notification->title) }}</h6>
                                            <span class="time"><i class="far fa-clock"></i>
                                                {{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        @can('owner.notifications')
                            <div class="dropdown-menu__footer">
                                <a class="view-all-message" href="{{ route('owner.notifications') }}">@lang('View all notification')</a>
                            </div>
                        @endcan
                    </div>
                </li>
            @endcan

            <li class="dropdown">
                <button aria-expanded="false" aria-haspopup="true" class="" data-bs-toggle="dropdown" data-display="static" type="button">
                    <span class="navbar-user">
                        <span class="navbar-user__thumb"><img alt="image" src="{{ getImage('assets/owner/images/profile/' . auth()->guard('owner')->user()->image) }}"></span>
                        <span class="navbar-user__info">
                            <span class="navbar-user__name">{{ auth()->guard('owner')->user()->username }}</span>
                        </span>
                        <span class="icon"><i class="las la-chevron-circle-down"></i></span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu--sm p-0 border-0 box--shadow1 dropdown-menu-right">
                    <a class="dropdown-menu__item d-flex align-items-center px-3 py-2" href="{{ route('owner.profile') }}">
                        <i class="dropdown-menu__icon las la-user-circle"></i>
                        <span class="dropdown-menu__caption">@lang('Profile')</span>
                    </a>

                    <a class="dropdown-menu__item d-flex align-items-center px-3 py-2" href="{{ route('owner.password') }}">
                        <i class="dropdown-menu__icon las la-key"></i>
                        <span class="dropdown-menu__caption">@lang('Password')</span>
                    </a>

                    <a class="dropdown-menu__item d-flex align-items-center px-3 py-2" href="{{ route('owner.twofactor') }}">
                        <i class="dropdown-menu__icon las la-user-lock"></i>
                        <span class="dropdown-menu__caption"> @lang('2FA Security')</span>
                    </a>

                    <a class="dropdown-menu__item d-flex align-items-center px-3 py-2" href="{{ route('owner.logout') }}">
                        <i class="dropdown-menu__icon las la-sign-out-alt"></i>
                        <span class="dropdown-menu__caption">@lang('Logout')</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- navbar-wrapper end -->
<div class="modal fade" id="dayShiftModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Day Shift</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="dayShiftStatus">Loading...</div>
        <form id="dayShiftForm">
          <div class="mb-3">
            <label class="form-label">Balance</label>
            <input type="number" step="0.01" name="balance" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Note</label>
            <textarea name="note" class="form-control"></textarea>
          </div>
          <button class="btn btn--primary w-100" type="submit">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
function switchBusinessMode(mode) {
    fetch('{{ route('owner.switch.mode') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ mode: mode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.href = data.redirect;
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while switching modes.');
    });
}

function openDayShiftModal(){
  fetch('{{ route('owner.day_shift.status') }}').then(r=>r.json()).then(j=>{
    const s = document.getElementById('dayShiftStatus');
    const f = document.getElementById('dayShiftForm');
    s.innerHTML = j.status === 'open' 
      ? '<div class="alert alert-success">Shift is OPEN. Started: '+j.started_at+'</div>' 
      : '<div class="alert alert-warning">Shift is CLOSED.</div>';
    
    // Reset form
    f.reset();
    
    // If open, we are closing. If closed, we are opening.
    const btn = f.querySelector('button');
    if(j.status === 'open'){
        btn.innerText = 'Close Shift';
        btn.classList.replace('btn--primary', 'btn--danger');
        f.onsubmit = (e) => submitDayShift(e, 'close');
    } else {
        btn.innerText = 'Open Shift';
        btn.classList.replace('btn--danger', 'btn--primary');
        f.onsubmit = (e) => submitDayShift(e, 'open');
    }
    
    new bootstrap.Modal('#dayShiftModal').show();
  });
}

function submitDayShift(e, type){
    e.preventDefault();
    const fd = new FormData(e.target);
    const url = type === 'open' ? '{{ route('owner.day_shift.open') }}' : '{{ route('owner.day_shift.close') }}';
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: fd
    }).then(r=>r.json()).then(d=>{
        if(d.success){
            location.reload();
        } else {
            alert(d.error || d.message || 'An error occurred');
        }
    }).catch(e => {
        console.error(e);
        alert('An error occurred. Please check console for details.');
    });
}
</script>

@push('style')
<style>
@media (max-width: 991px) {
    .navbar-wrapper {
        min-height: 60px;
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
    }
    .navbar__left {
        display: flex;
        align-items: center;
        flex: 1;
    }
    .navbar__right {
        display: flex;
        align-items: center;
    }
    .res-sidebar-open-btn {
        margin-right: 15px;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 35px;
        width: 35px;
    }
    .navbar-search {
        margin-bottom: 0 !important;
        display: flex;
        align-items: center;
        width: 75%;
    }
    .navbar-search-field {
        height: 35px;
    }
    .navbar__action-list {
        margin-bottom: 0 !important;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .navbar__action-list li {
        display: flex;
        align-items: center;
        height: 100%;
    }
    .navbar__action-list .dropdown-toggle::after {
        display: none; 
    }
    .navbar-user__thumb {
        width: 35px;
        height: 35px;
    }
    /* Ensure icons are centered */
    .navbar__action-list button, 
    .navbar__action-list a {
        display: flex;
        align-items: center;
        justify-content: center;
    }
}
</style>
@endpush