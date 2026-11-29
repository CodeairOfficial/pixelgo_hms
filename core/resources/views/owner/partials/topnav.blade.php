<!-- navbar-wrapper start -->
@php
    $owner = authOwner();
    $rawModes = $owner ? $owner->business_modes : [];
    $modes = is_array($rawModes) ? $rawModes : (json_decode($rawModes, true) ?: []);
    if (!is_array($modes) || empty($modes)) {
        $modes = ['hotel', 'restaurant', 'bar', 'banquet', 'resort'];
    }
    $activeMode = activeBusinessMode();
    $modeIcons = [
        'hotel' => 'la-hotel',
        'restaurant' => 'la-utensils',
        'bar' => 'la-glass-martini',
        'banquet' => 'la-glass-cheers',
        'resort' => 'la-umbrella-beach'
    ];
@endphp
<nav class="navbar-wrapper {{ isset($is_launcher) && $is_launcher ? 'app-launcher-header' : 'system-header' }}">
    <div class="navbar__left d-flex align-items-center gap-2">
        @if(!isset($is_launcher) || !$is_launcher)
            <button class="res-sidebar-open-btn me-2" type="button"><i class="las la-bars"></i></button>
            @if($owner?->logo)
                <a href="{{ route('owner.dashboard') }}" class="d-flex align-items-center text-decoration-none ms-1">
                    <img src="{{ getImage(getFilePath('ownerProfile') . '/' . $owner->logo) }}" alt="Logo" class="vendor-header-logo">
                </a>
                <style>
                    .vendor-header-logo {
                        max-height: 28px;
                        max-width: 90px;
                        object-fit: contain;
                    }
                    @media (min-width: 576px) {
                        .vendor-header-logo {
                            max-height: 35px;
                            max-width: 130px;
                        }
                    }
                </style>
            @endif
        @else
            <a href="{{ route('owner.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none me-2">
                <img src="{{ siteLogo() }}" alt="Logo" style="max-height: 38px;">
            </a>
        @endif
    </div>
    <div class="navbar__right">
        <ul class="navbar__action-list">

            @php
    $activeMode = activeBusinessMode();
    $modeLabels = [
        'hotel' => ['singular' => 'Hotel', 'plural' => 'Hotels'],
        'restaurant' => ['singular' => 'Restaurant', 'plural' => 'Restaurants'],
        'bar' => ['singular' => 'Bar', 'plural' => 'Bars'],
        'banquet' => ['singular' => 'Banquet', 'plural' => 'Banquets'],
        'resort' => ['singular' => 'Resort', 'plural' => 'Resorts'],
    ];
    $currentLabel = $modeLabels[$activeMode] ?? ['singular' => 'Hotel', 'plural' => 'Hotels'];
@endphp
@php
    $ownerId = getOwnerParentId();
    $activeMode = activeBusinessMode();

    $outlets = \App\Models\BusinessOutlet::where('owner_id', $ownerId)->where('module', $activeMode)->where('is_active', true)->orderByDesc('is_default')->orderBy('id')->get();
    
    if ($activeMode === 'hotel') {
        $legacyHotels = \App\Models\Hotel::where('owner_id', $ownerId)->get();
        foreach ($legacyHotels as $lh) {
            if (!$outlets->contains('id', $lh->id)) {
                $outlets->push($lh);
            }
        }
        if ($outlets->isEmpty()) {
            $destinyHotel = \App\Models\Hotel::firstOrCreate(
                ['owner_id' => $ownerId],
                ['name' => 'Destiny Hotels', 'star_rating' => 5]
            );
            $outlets->push($destinyHotel);
        }
    }
@endphp
            @php($activeHotelId = session()->get('active_outlet_id') ?? session()->get('active_hotel_id'))
            @php($activeHotel = $outlets->firstWhere('id', $activeHotelId) ?? $outlets->first())
            {{-- Desktop Items --}}
            <li class="dropdown d-none d-lg-block">
                <button type="button" class="btn btn--primary h-45 px-3 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 12px;">
                    <i class="las la-building text-white"></i>
                    <span class="text-white fw-medium">{{ $activeHotel ? ($activeHotel->name ?? $activeHotel->display_name) : 'Select ' . $currentLabel['singular'] }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu--md p-2 shadow" style="min-width:260px;max-width:80vw;max-height:320px;overflow:auto;border-radius:12px;">
                    <div class="px-2 pb-2">
                        <input type="search" class="form-control form-control-sm rounded" placeholder="Search {{ strtolower($currentLabel['plural']) }}" id="hotelSearchInput">
                    </div>
                    <ul class="list-unstyled mb-0" id="hotelList">
                        @forelse($outlets as $outlet)
                            <li>
                                <a class="dropdown-item d-flex justify-content-between align-items-center hotel-item rounded py-2 px-3 mb-1" data-name="{{ strtolower($outlet->name ?? $outlet->display_name) }}" href="{{ route('owner.outlets.switch', $outlet->id) }}">
                                    <span>{{ $outlet->name ?? $outlet->display_name }}</span>
                                    @if(($activeHotel?->id) === $outlet->id)
                                        <span class="badge badge--success">Active</span>
                                    @endif
                                </a>
                            </li>
                        @empty
                            <li class="px-3 py-2 text-muted">No {{ strtolower($currentLabel['plural']) }}</li>
                        @endforelse
                    </ul>
                </div>
            </li>

            <li class="dropdown d-none d-lg-block">
                <button type="button" class="btn btn--info h-45 px-3 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 12px;">
                    <i class="las la-link text-white"></i>
                    <span class="text-white fw-medium">Links</span>
                </button>
                <ul class="dropdown-menu dropdown-menu--md p-2 shadow" style="border-radius: 12px;">
                    <li><a class="dropdown-item rounded py-2 px-3" href="#" onclick="openDayShiftModal();return false;"><i class="las la-clock me-2 text-info"></i>Day Open/Close</a></li>
                    <li><a class="dropdown-item rounded py-2 px-3" href="{{ route('owner.day_shift.history') }}"><i class="las la-history me-2 text-info"></i>Day History</a></li>
                    <li><a class="dropdown-item rounded py-2 px-3" href="{{ route('owner.day_shift.report') }}"><i class="las la-file-alt me-2 text-info"></i>Day Reports</a></li>
                </ul>
            </li>

            @if(in_array($activeMode, ['restaurant', 'bar']))
                <li class="d-none d-lg-block">
                    @if($activeMode === 'restaurant')
                        <a href="{{ route('owner.restaurant.pos.index') }}" class="btn btn--success h-45 px-3 shadow-sm d-flex align-items-center gap-2" style="border-radius: 12px; text-decoration: none;">
                            <i class="las la-cash-register text-white"></i> 
                            <span class="text-white fw-medium">Restaurant POS</span>
                        </a>
                    @else
                        <a href="{{ route('owner.bar.pos.index') }}" class="btn btn--success h-45 px-3 shadow-sm d-flex align-items-center gap-2" style="border-radius: 12px; text-decoration: none;">
                            <i class="las la-cash-register text-white"></i> 
                            <span class="text-white fw-medium">Bar POS</span>
                        </a>
                    @endif
                </li>
            @endif

            @if(!isset($is_launcher) || !$is_launcher)
                @if(count($modes) > 1)
                <li class="dropdown">
                    <button type="button" class="mode-switcher-btn d-flex align-items-center justify-content-center" data-bs-toggle="dropdown" aria-expanded="false" title="Switch Business Model">
                        <i class="las {{ $modeIcons[$activeMode] ?? 'la-briefcase' }}"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-2 border-0 shadow" style="border-radius: 12px; min-width: 200px;">
                        <div class="dropdown-menu__header px-2 py-1 mb-2">
                            <span class="caption text-muted fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">@lang('Switch Business Model')</span>
                        </div>
                        <ul class="list-unstyled mb-0">
                            @foreach($modes as $mode)
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center rounded py-2 px-3 mb-1 {{ $activeMode === $mode ? 'bg--primary text-white' : '' }}" href="javascript:void(0)" onclick="switchBusinessMode('{{ $mode }}')" style="transition: all 0.2s;">
                                        <span class="{{ $activeMode === $mode ? 'text-white fw-bold' : 'text-dark' }}"><i class="las {{ $modeIcons[$mode] ?? 'la-briefcase' }} me-2 {{ $activeMode === $mode ? 'text-white' : 'text-primary' }}"></i>{{ ucfirst($mode) }}</span>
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
            @endif

            {{-- Mobile More Menu --}}
            <li class="dropdown d-lg-none">
                <button type="button" class="btn btn-transparent p-0 border-0 text-dark d-flex align-items-center justify-content-center" data-bs-toggle="dropdown" aria-expanded="false" style="width: 45px; height: 45px;">
                    <i class="las la-ellipsis-v" style="font-size: 1.4rem; color: #2c3e50;"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0 border-0 box--shadow1" style="min-width: 250px;">
                    <div class="dropdown-menu__header">
                        <span class="caption">@lang('Quick Actions')</span>
                    </div>
                    <div class="dropdown-menu__body p-2">
                         <h6 class="dropdown-header px-2">@lang('Select') {{ $currentLabel['singular'] }}</h6>
                         <div style="max-height: 200px; overflow-y: auto;">
                            @forelse($outlets as $outlet)
                                <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('owner.outlets.switch', $outlet->id) }}">
                                    <span>{{ $outlet->name }}</span>
                                    @if(($activeHotel?->id) === $outlet->id)
                                        <i class="las la-check text--success"></i>
                                    @endif
                                </a>
                            @empty
                                <span class="dropdown-item text-muted">No {{ strtolower($currentLabel['plural']) }}</span>
                            @endforelse
                         </div>
                         <div class="dropdown-divider"></div>
                         <h6 class="dropdown-header px-2">@lang('Links')</h6>
                         <a class="dropdown-item" href="#" onclick="openDayShiftModal();return false;">Day Open/Close</a>
                         <a class="dropdown-item" href="{{ route('owner.day_shift.history') }}">Day History</a>
                         <a class="dropdown-item" href="{{ route('owner.day_shift.report') }}">Day Reports</a>
                          @if(in_array($activeMode, ['restaurant', 'bar']))
                              <div class="dropdown-divider"></div>
                              @if($activeMode === 'restaurant')
                                  <a class="dropdown-item fw-bold text--primary" href="{{ route('owner.restaurant.pos.index') }}">
                                     <i class="las la-utensils"></i> @lang('Restaurant POS')
                                  </a>
                              @else
                                  <a class="dropdown-item fw-bold text--info" href="{{ route('owner.bar.pos.index') }}">
                                     <i class="las la-glass-martini"></i> @lang('Bar POS')
                                  </a>
                              @endif
                          @endif
                    </div>
                </div>
            </li>

            @can(['owner.notification.read', 'owner.notifications'])
                <li class="dropdown">
                    <button type="button" class="notification-bell border-0" data-bs-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false">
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
                <button aria-expanded="false" aria-haspopup="true" class="border-0 bg-transparent p-0 d-flex align-items-center" data-bs-toggle="dropdown" data-display="static" type="button">
                    <span class="navbar-user">
                        <span class="navbar-user__thumb"><img alt="image" src="{{ getImage('assets/owner/images/profile/' . auth()->guard('owner')->user()->image) }}" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover;"></span>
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

                    <a class="dropdown-menu__item d-flex align-items-center px-3 py-2 text-warning font-weight-bold" href="{{ route('owner.pwa.dashboard') }}">
                        <i class="dropdown-menu__icon las la-mobile-alt"></i>
                        <span class="dropdown-menu__caption">@lang('Ground Staff App (PWA)')</span>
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
/* Custom Header Icons with Button Backgrounds */
.navbar__action-list li .notification-bell,
.navbar__action-list li .mode-switcher-btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px !important;
    background: rgba(115, 103, 240, 0.08) !important;
    border: 1px solid rgba(115, 103, 240, 0.15) !important;
    color: #7367f0 !important;
    transition: all 0.3s ease;
    padding: 0 !important;
    position: relative;
    box-shadow: none !important;
}

.navbar__action-list li .notification-bell:hover,
.navbar__action-list li .mode-switcher-btn:hover {
    background: #7367f0 !important;
    color: #fff !important;
    border-color: #7367f0 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(115, 103, 240, 0.3) !important;
}

.navbar__action-list li .notification-bell:hover i,
.navbar__action-list li .mode-switcher-btn:hover i {
    color: #ffffff !important;
}

.navbar__action-list li .notification-bell i,
.navbar__action-list li .mode-switcher-btn i {
    font-size: 1.3rem !important;
    color: inherit !important;
    margin: 0 !important;
}

/* Light mode styling on app-launcher header */
.navbar-wrapper.app-launcher-header .navbar__action-list li .notification-bell,
.navbar-wrapper.app-launcher-header .navbar__action-list li .mode-switcher-btn {
    background: rgba(115, 103, 240, 0.08) !important;
    border: 1px solid rgba(115, 103, 240, 0.18) !important;
    color: #7367f0 !important;
}

.navbar-wrapper.app-launcher-header .navbar__action-list li .notification-bell:hover,
.navbar-wrapper.app-launcher-header .navbar__action-list li .mode-switcher-btn:hover {
    background: #7367f0 !important;
    color: #ffffff !important;
    border-color: #7367f0 !important;
    box-shadow: 0 4px 12px rgba(115, 103, 240, 0.4) !important;
}

.navbar-wrapper.app-launcher-header .navbar__action-list li .notification-bell i,
.navbar-wrapper.app-launcher-header .navbar__action-list li .mode-switcher-btn i {
    color: #7367f0 !important;
}

.navbar-wrapper.app-launcher-header .navbar__action-list li .notification-bell:hover i,
.navbar-wrapper.app-launcher-header .navbar__action-list li .mode-switcher-btn:hover i {
    color: #ffffff !important;
}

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
        gap: 0 !important;
    }
    .navbar__action-list li {
        display: flex;
        align-items: center;
        height: 100%;
        margin-right: 10px !important;
    }
    .navbar__action-list li:last-child {
        margin-right: 0 !important;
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