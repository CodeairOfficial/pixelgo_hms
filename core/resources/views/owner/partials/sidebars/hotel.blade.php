<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a class="sidebar__main-logo" href="{{ route('owner.dashboard') }}"><img alt="@lang('image')" src="{{ siteLogo() }}"></a>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                @can('owner.dashboard')
                    <li class="sidebar-menu-item {{ menuActive('owner.dashboard') }}">
                        <a class="nav-link" href="{{ route('owner.dashboard') }}">
                            <i class="menu-icon las la-home"></i>
                            <span class="menu-title">@lang('Dashboard')</span>
                        </a>
                    </li>
                @endcan

                @php $activeMode = activeBusinessMode(); @endphp

                @if(true)
                @can('owner.dashboard')
                    <li class="sidebar-menu-item {{ menuActive('owner.documentation') }}">
                        <a class="nav-link" href="{{ route('owner.documentation') }}">
                            <i class="menu-icon las la-book-open"></i>
                            <span class="menu-title">@lang('How to Use')</span>
                        </a>
                    </li>
                @endcan

                {{-- Hotel Website CMS (Isolated Mode) --}}
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a class="{{ menuActive('owner.website.*', 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-hotel text-warning"></i>
                        <span class="menu-title">@lang('Hotel Website CMS')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('owner.website.*', 2) }}">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.dashboard') }}">
                                <a class="nav-link" href="{{ route('owner.website.dashboard') }}">
                                    <i class="menu-icon las la-chart-pie text-warning"></i>
                                    <span class="menu-title">@lang('CMS Dashboard')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.sections') }}">
                                <a class="nav-link" href="{{ route('owner.website.sections') }}">
                                    <i class="menu-icon las la-home"></i>
                                    <span class="menu-title">@lang('Home Page')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.pages.*') }}">
                                <a class="nav-link" href="{{ route('owner.website.pages.index') }}">
                                    <i class="menu-icon las la-file-alt"></i>
                                    <span class="menu-title">@lang('Inner Pages')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.offers') }}">
                                <a class="nav-link" href="{{ route('owner.website.offers') }}">
                                    <i class="menu-icon las la-tags"></i>
                                    <span class="menu-title">@lang('Offers & Privileges')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.experiences') }}">
                                <a class="nav-link" href="{{ route('owner.website.experiences') }}">
                                    <i class="menu-icon las la-compass"></i>
                                    <span class="menu-title">@lang('Royal Experiences')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.stories') }}">
                                <a class="nav-link" href="{{ route('owner.website.stories') }}">
                                    <i class="menu-icon las la-book-open"></i>
                                    <span class="menu-title">@lang('Heritage Stories')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.settings') }}">
                                <a class="nav-link" href="{{ route('owner.website.settings') }}">
                                    <i class="menu-icon las la-cog"></i>
                                    <span class="menu-title">@lang('Branding')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.menus') }}">
                                <a class="nav-link" href="{{ route('owner.website.menus') }}">
                                    <i class="menu-icon las la-sitemap"></i>
                                    <span class="menu-title">@lang('Navigation Tree')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.subscribers') }}">
                                <a class="nav-link" href="{{ route('owner.website.subscribers') }}">
                                    <i class="menu-icon las la-envelope-open-text"></i>
                                    <span class="menu-title">@lang('Newsletter & Mailers')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.features.*') }}">
                                <a class="nav-link" href="{{ route('owner.website.features.index') }}">
                                    <i class="menu-icon las la-list-ul"></i>
                                    <span class="menu-title">@lang('Features')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.testimonials.*') }}">
                                <a class="nav-link" href="{{ route('owner.website.testimonials.index') }}">
                                    <i class="menu-icon las la-comments"></i>
                                    <span class="menu-title">@lang('Reviews')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.sliders.*') }}">
                                <a class="nav-link" href="{{ route('owner.website.sliders.index') }}">
                                    <i class="menu-icon las la-images"></i>
                                    <span class="menu-title">@lang('Sliders & Banners')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.faqs.*') }}">
                                <a class="nav-link" href="{{ route('owner.website.faqs.index') }}">
                                    <i class="menu-icon las la-question-circle"></i>
                                    <span class="menu-title">@lang('FAQs Manager')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.website.brands.*') }}">
                                <a class="nav-link" href="{{ route('owner.website.brands.index') }}">
                                    <i class="menu-icon las la-handshake"></i>
                                    <span class="menu-title">@lang('Partner Brands')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Guest Management --}}
                @can('owner.dashboard')
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a class="{{ menuActive('owner.guests*', 3) }}" href="javascript:void(0)">
                            <i class="menu-icon las la-users"></i>
                            <span class="menu-title">@lang('Guest Management')</span>
                        </a>
                        <div class="sidebar-submenu {{ menuActive('owner.guests*', 2) }}">
                            <ul>
                                <li class="sidebar-menu-item {{ menuActive('owner.guests.index') }}">
                                    <a class="nav-link" href="{{ route('owner.guests.index') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Registered Guests')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.guests.in_house') }}">
                                    <a class="nav-link" href="{{ route('owner.guests.in_house') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('In-House Guests')</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                @if(true)
                @can(['owner.hotel.setting.index', 'owner.hotel.room.type.all', 'owner.hotel.room.all', 'owner.hotel.extra_services.all'])
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a class="{{ menuActive('owner.hotel*', 3) }}" href="javascript:void(0)">
                            <i class="menu-icon las la-city"></i>
                            <span class="menu-title">@lang('Manage Hotel')</span>
                        </a>
                        <div class="sidebar-submenu {{ menuActive('owner.hotel*', 2) }}">
                            <ul>
                                @can('owner.hotel.setting.index')
                                    <li class="sidebar-menu-item {{ menuActive('owner.hotel.setting.index') }}">
                                        <a class="nav-link" href="{{ route('owner.hotel.setting.index') }}">
                                            <i class="menu-icon las la-dot-circle"></i>
                                            <span class="menu-title">@lang('Settings')</span>
                                        </a>
                                    </li>
                                @endcan

                                @can('owner.hotel.room.type.all')
                                    <li class="sidebar-menu-item {{ menuActive('owner.hotel.room.type.*') }}">
                                        <a class="nav-link" href="{{ route('owner.hotel.room.type.all') }}">
                                            <i class="menu-icon las la-dot-circle"></i>
                                            <span class="menu-title">@lang('Room Types')</span>
                                        </a>
                                    </li>
                                @endcan

                                <li class="sidebar-menu-item {{ menuActive('owner.hotels.index') }}">
                                    <a class="nav-link" href="{{ route('owner.hotels.index') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Hotels')</span>
                                    </a>
                                </li>

                                @can('owner.hotel.room.all')
                                    <li class="sidebar-menu-item {{ menuActive('owner.hotel.room.all') }}">
                                        <a class="nav-link" href="{{ route('owner.hotel.room.all') }}">
                                            <i class="menu-icon las la-dot-circle"></i>
                                            <span class="menu-title">@lang('Room')</span>
                                        </a>
                                    </li>
                                @endcan

                                @can('owner.hotel.extra_services.all')
                                    <li class="sidebar-menu-item {{ menuActive('owner.hotel.extra_services.*') }}">
                                        <a class="nav-link" href="{{ route('owner.hotel.extra_services.all') }}">
                                            <i class="menu-icon las la-dot-circle"></i>
                                            <span class="menu-title">@lang('Premium Services')</span>
                                        </a>
                                    </li>
                                @endcan

                                <li class="sidebar-menu-item {{ menuActive('owner.hotel.domain.index') }}">
                                    <a href="{{ route('owner.hotel.domain.index') }}" class="nav-link">
                                        <i class="menu-icon las la-globe"></i>
                                        <span class="menu-title">@lang('Custom Domains')</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan
                @endif

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a class="{{ menuActive(['owner.hrm.*', 'owner.staff*', 'owner.roles.*'], 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-user-tie"></i>
                        <span class="menu-title">@lang('Team')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['owner.hrm.*', 'owner.staff*', 'owner.roles.*'], 2) }}">
                        <ul>
                            @can('owner.staff.index')
                                <li class="sidebar-menu-item {{ menuActive('owner.staff*') }}">
                                    <a class="nav-link" href="{{ route('owner.staff.index') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Staff')</span>
                                    </a>
                                </li>
                            @endcan

                            @can('owner.roles.index')
                                <li class="sidebar-menu-item {{ menuActive('owner.roles*') }}">
                                    <a class="nav-link" href="{{ route('owner.roles.index') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Roles')</span>
                                    </a>
                                </li>
                            @endcan

                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.departments.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.departments.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Departments')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.positions.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.positions.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Positions')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.attendance.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.attendance.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Attendance')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.payroll.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.payroll.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Payroll')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.leave.types.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.leave.types.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Leave Types')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.leave.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.leave.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Leave Requests')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.holiday.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.holiday.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Holidays')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.hrm.roster.index') }}">
                                <a class="nav-link" href="{{ route('owner.hrm.roster.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Shifts')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                @if(true)
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a class="{{ menuActive('owner.parking.*', 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-car"></i>
                        <span class="menu-title">@lang('Car Parking')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('owner.parking.*', 2) }}">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('owner.parking.zones.index') }}">
                                <a class="nav-link" href="{{ route('owner.parking.zones.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Zones')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.parking.slots.index') }}">
                                <a class="nav-link" href="{{ route('owner.parking.slots.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Slots')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.parking.vehicles.index') }}">
                                <a class="nav-link" href="{{ route('owner.parking.vehicles.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Parked Vehicles')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.parking.history') }}">
                                <a class="nav-link" href="{{ route('owner.parking.history') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('History')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                @if(true)
                @php
                    $manageBookingMenus = ['owner.booking.active', 'owner.booking.checked.out.list', 'owner.booking.canceled.list', 'owner.booking.refundable', 'owner.booking.checkout.delayed', 'owner.booking.all'];
                @endphp

                @can(array_merge($manageBookingMenus, ['owner.book.room', 'owner.extra.service.*']))
                    <li class="sidebar__menu-header">@lang('Booking')</li>

                    @can('owner.book.room')
                        <li class="sidebar-menu-item {{ menuActive('owner.book.room') }}">
                            <a class="nav-link" href="{{ route('owner.book.room') }}">
                                <i class="menu-icon la la-hand-o-right"></i>
                                <span class="menu-title">@lang('Book Room')</span>
                            </a>
                        </li>
                    @endcan

                    @can('owner.extra.service.add')
                        <li class="sidebar-menu-item {{ menuActive('owner.extra.service.*') }}">
                            <a class="nav-link" href="{{ route('owner.extra.service.add') }}">
                                <i class="menu-icon las la-plus-circle"></i>
                                <span class="menu-title">@lang('Add Service')</span>
                            </a>
                        </li>
                    @endcan

                    @can('owner.pricing.dashboard')
                            <li class="sidebar-menu-item {{ menuActive('owner.pricing.*') }}">
                                <a class="nav-link" href="{{ route('owner.pricing.dashboard') }}">
                                    <span class="menu-title">@lang('Additional Features')</span>
                                </a>
                            </li>
                        @endcan

                    @can($manageBookingMenus)
                        <li class="sidebar-menu-item sidebar-dropdown">
                            <a class="{{ menuActive($manageBookingMenus, 3) }}" href="javascript:void(0)">
                                <i class="menu-icon las la-list"></i>
                                <span class="menu-title">@lang('Manage Bookings')</span>
                                @if ($delayedCheckoutCount || $refundableBookingCount)
                                    <span class="menu-badge pill bg--danger ms-auto">
                                        <i class="fa fa-exclamation"></i>
                                    </span>
                                @endif
                            </a>

                            <div class="sidebar-submenu {{ menuActive($manageBookingMenus, 2) }}">
                                <ul>
                                    @can('owner.booking.active')
                                        <li class="sidebar-menu-item {{ menuActive('owner.booking.active') }}">
                                            <a class="nav-link" href="{{ route('owner.booking.active') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">@lang('Active Bookings')</span>
                                            </a>
                                        </li>
                                    @endcan

                                    @can('owner.booking.checked.out.list')
                                        <li class="sidebar-menu-item {{ menuActive('owner.booking.checked.out.list') }}">
                                            <a class="nav-link" href="{{ route('owner.booking.checked.out.list') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">@lang('Checked Out Bookings')</span>
                                            </a>
                                        </li>
                                    @endcan

                                    @can('owner.booking.canceled.list')
                                        <li class="sidebar-menu-item {{ menuActive('owner.booking.canceled.list') }}">
                                            <a class="nav-link" href="{{ route('owner.booking.canceled.list') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">@lang('Canceled Bookings')</span>
                                            </a>
                                        </li>
                                    @endcan

                                    @can('owner.booking.refundable')
                                        <li class="sidebar-menu-item {{ menuActive('owner.booking.refundable') }}">
                                            <a class="nav-link" href="{{ route('owner.booking.refundable') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">@lang('Refundable Bookings')</span>
                                                @if ($refundableBookingCount)
                                                    <span class="menu-badge pill bg--danger ms-auto">
                                                        {{ $refundableBookingCount }}
                                                    </span>
                                                @endif
                                            </a>
                                        </li>
                                    @endcan

                                    @can('owner.booking.checkout.delayed')
                                        <li class="sidebar-menu-item {{ menuActive('owner.booking.checkout.delayed') }}">
                                            <a class="nav-link" href="{{ route('owner.booking.checkout.delayed') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">@lang('Delayed Checkout')</span>
                                                @if ($delayedCheckoutCount)
                                                    <span class="menu-badge pill bg--danger ms-auto">
                                                        {{ $delayedCheckoutCount }}
                                                    </span>
                                                @endif
                                            </a>
                                        </li>
                                    @endcan

                                    @can('owner.booking.all')
                                        <li class="sidebar-menu-item {{ menuActive('owner.booking.all') }}">
                                            <a class="nav-link" href="{{ route('owner.booking.all') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">@lang('All Bookings')</span>
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                    @endcan
                    @endcan
                    @endif

                    @if(hasBusinessMode('restaurant')) {-- Simplification round 1: show only when the owner has this business --}
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a class="{{ menuActive('owner.restaurant*', 3) }}" href="javascript:void(0)">
                            <i class="menu-icon las la-utensils"></i>
                            <span class="menu-title">@lang('Manage Restaurant')</span>
                        </a>
                        <div class="sidebar-submenu {{ menuActive('owner.restaurant*', 2) }}">
                            <ul>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.area.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.area.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Areas')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.table.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.table.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Tables')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.category.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.category.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Categories')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.group.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.group.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Groups')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.item.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.item.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Items')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.supplier.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.supplier.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Suppliers')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.variant.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.variant.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Variants')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.inventory.item.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.inventory.item.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Inventory Items')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.inventory.item.alerts') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.inventory.item.alerts') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Inventory Alerts')</span>
                                        @if(isset($lowStockItemCount) && $lowStockItemCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $lowStockItemCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.inventory.movement.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.inventory.movement.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Inventory Movements')</span>
                                        @if(isset($inventoryMovementsTodayCount) && $inventoryMovementsTodayCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $inventoryMovementsTodayCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.purchase.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.purchase.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Purchase Receipts')</span>
                                        @if(isset($purchasesTodayCount) && $purchasesTodayCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $purchasesTodayCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.waste.log.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.waste.log.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Waste Log')</span>
                                        @if(isset($wasteLogsTodayCount) && $wasteLogsTodayCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $wasteLogsTodayCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.damage.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.damage.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Damage Log')</span>
                                        @if(isset($damageLogsTodayCount) && $damageLogsTodayCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $damageLogsTodayCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.return.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.return.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Return Log')</span>
                                        @if(isset($returnsTodayCount) && $returnsTodayCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $returnsTodayCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.order.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.order.all') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Orders')</span>
                                        @if(isset($unpaidBillsCount) && $unpaidBillsCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $unpaidBillsCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.kitchen.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.kitchen.index') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Kitchen')</span>
                                        @if(isset($inKitchenRestaurantOrdersCount) && $inKitchenRestaurantOrdersCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $inKitchenRestaurantOrdersCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.order.live') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.order.live') }}">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Live Orders')</span>
                                        @if(isset($liveRestaurantOrdersCount) && $liveRestaurantOrdersCount)
                                            <span class="menu-badge pill bg--danger ms-auto">{{ $liveRestaurantOrdersCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{ menuActive('owner.restaurant.pos.*') }}">
                                    <a class="nav-link" href="{{ route('owner.restaurant.pos.index') }}">
                                        <i class="menu-icon las la-cash-register"></i>
                                        <span class="menu-title">@lang('Billing Screen')</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @endif

                    @if(hasBusinessMode('banquet')) {-- Simplification round 1: show only when the owner has this business --}
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a href="javascript:void(0)" class="{{menuActive('owner.features.events*',3)}}">
                            <i class="menu-icon las la-glass-cheers"></i>
                            <span class="menu-title">Event & Banquets</span>
                        </a>
                        <div class="sidebar-submenu {{menuActive('owner.features.events*',2)}}">
                            <ul>
                                <li class="sidebar-menu-item {{menuActive('owner.features.events.bookings.index')}}">
                                    <a href="{{route('owner.features.events.bookings.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Event Bookings</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.features.events.venues.index')}}">
                                    <a href="{{route('owner.features.events.venues.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Manage Venues</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.features.events.packages.index')}}">
                                    <a href="{{route('owner.features.events.packages.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Manage Packages</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @endif

                    @if(hasBusinessMode('resort')) {-- Simplification round 1: show only when the owner has this business --}
                    {{-- Manage Resort --}}
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a href="javascript:void(0)" class="{{menuActive(['owner.resort.settings*', 'owner.resort.package*', 'owner.resort.activity*'],3)}}">
                            <i class="menu-icon las la-umbrella-beach"></i>
                            <span class="menu-title">@lang('Manage Resort')</span>
                        </a>
                        <div class="sidebar-submenu {{menuActive(['owner.resort.settings*', 'owner.resort.package*', 'owner.resort.activity*'],2)}}">
                            <ul>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.settings*')}}">
                                    <a href="{{route('owner.resort.settings.index')}}" class="nav-link">
                                        <i class="menu-icon las la-cog"></i>
                                        <span class="menu-title">@lang('Resort Settings')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.package*')}}">
                                    <a href="{{route('owner.resort.package.index')}}" class="nav-link">
                                        <i class="menu-icon las la-box"></i>
                                        <span class="menu-title">@lang('Packages')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.activity*')}}">
                                    <a href="{{route('owner.resort.activity.index')}}" class="nav-link">
                                        <i class="menu-icon las la-hiking"></i>
                                        <span class="menu-title">@lang('Activities')</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    {{-- Resort Booking Header --}}
                    <li class="sidebar__menu-header">@lang('Resort Booking')</li>

                    {{-- New Booking --}}
                    <li class="sidebar-menu-item {{menuActive('owner.resort.booking.create')}}">
                        <a class="nav-link" href="{{route('owner.resort.booking.create')}}">
                            <i class="menu-icon las la-plus-circle"></i>
                            <span class="menu-title">@lang('New Booking')</span>
                        </a>
                    </li>

                    {{-- Manage Bookings --}}
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a href="javascript:void(0)" class="{{menuActive(['owner.resort.manage.active', 'owner.resort.manage.completed', 'owner.resort.manage.cancelled', 'owner.resort.booking.index', 'owner.resort.booking.detail'],3)}}">
                            <i class="menu-icon las la-list"></i>
                            <span class="menu-title">@lang('Manage Bookings')</span>
                        </a>
                        <div class="sidebar-submenu {{menuActive(['owner.resort.manage.active', 'owner.resort.manage.completed', 'owner.resort.manage.cancelled', 'owner.resort.booking.index', 'owner.resort.booking.detail'],2)}}">
                            <ul>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.manage.active')}}">
                                    <a href="{{route('owner.resort.manage.active')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Active Bookings')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.manage.completed')}}">
                                    <a href="{{route('owner.resort.manage.completed')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Completed')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.manage.cancelled')}}">
                                    <a href="{{route('owner.resort.manage.cancelled')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Cancelled')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.booking.index')}}">
                                    <a href="{{route('owner.resort.booking.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('All Bookings')</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    {{-- Resort Acknowledgement --}}
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a href="javascript:void(0)" class="{{menuActive(['owner.resort.manage.pending', 'owner.resort.manage.today', 'owner.resort.manage.upcoming'],3)}}">
                            <i class="menu-icon las la-check-circle"></i>
                            <span class="menu-title">@lang('Acknowledgement')</span>
                            @if(isset($pendingResortBookingCount) && $pendingResortBookingCount)
                                <span class="menu-badge pill bg--danger ms-auto">{{$pendingResortBookingCount}}</span>
                            @endif
                        </a>
                        <div class="sidebar-submenu {{menuActive(['owner.resort.manage.pending', 'owner.resort.manage.today', 'owner.resort.manage.upcoming'],2)}}">
                            <ul>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.manage.pending')}}">
                                    <a href="{{route('owner.resort.manage.pending')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Pending Bookings')</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.manage.today')}}">
                                    <a href="{{route('owner.resort.manage.today')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang("Today's Guests")</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.resort.manage.upcoming')}}">
                                    <a href="{{route('owner.resort.manage.upcoming')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">@lang('Upcoming')</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @endif

                    @if(hasBusinessMode('bar')) {-- Simplification round 1: show only when the owner has this business --}
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a href="javascript:void(0)" class="{{menuActive('owner.bar*',3)}}">
                            <i class="menu-icon las la-glass-martini"></i>
                            <span class="menu-title">Bar Operations</span>
                        </a>
                        <div class="sidebar-submenu {{menuActive('owner.bar*',2)}}">
                            <ul>
                                <li class="sidebar-menu-item {{menuActive('owner.bar.pos.index')}}">
                                    <a href="{{route('owner.bar.pos.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Bar Billing</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.bar.orders.index')}}">
                                    <a href="{{route('owner.bar.orders.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Bar Orders</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.bar.tables.index')}}">
                                    <a href="{{route('owner.bar.tables.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Tables</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.bar.categories.index')}}">
                                    <a href="{{route('owner.bar.categories.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Categories</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.bar.items.index')}}">
                                    <a href="{{route('owner.bar.items.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Inventory Items</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.bar.items.stock.logs')}}">
                                    <a href="{{route('owner.bar.items.stock.logs')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Stock Logs</span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item {{menuActive('owner.bar.variants.index')}}">
                                    <a href="{{route('owner.bar.variants.index')}}" class="nav-link">
                                        <i class="menu-icon las la-dot-circle"></i>
                                        <span class="menu-title">Item Variants</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @endif

                    @if(true)
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a class="{{ menuActive(['owner.housekeeping.*','owner.cleaning.*','owner.maintenance.*'], 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-cogs"></i>
                        <span class="menu-title">Operations</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['owner.housekeeping.*','owner.cleaning.*','owner.maintenance.*'], 2) }}">
                        <ul>
                            <li class="sidebar-menu-item sidebar-dropdown">
                                <a class="{{ menuActive('owner.housekeeping.*', 3) }}" href="javascript:void(0)">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Housekeeping</span>
                                </a>
                                <div class="sidebar-submenu {{ menuActive('owner.housekeeping.*', 2) }}">
                                    <ul>
                                        <li class="sidebar-menu-item {{ menuActive('owner.housekeeping.index') }}">
                                            <a class="nav-link" href="{{ route('owner.housekeeping.index') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">Tasks</span>
                                            </a>
                                        </li>
                                        <li class="sidebar-menu-item {{ menuActive('owner.housekeeping.product.*') }}">
                                            <a class="nav-link" href="{{ route('owner.housekeeping.product.index') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">Products</span>
                                            </a>
                                        </li>
                                        <li class="sidebar-menu-item {{ menuActive('owner.housekeeping.checklist.*') }}">
                                            <a class="nav-link" href="{{ route('owner.housekeeping.checklist.index') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">Checklist</span>
                                            </a>
                                        </li>
                                        <li class="sidebar-menu-item {{ menuActive('owner.housekeeping.laundry.*') }}">
                                            <a class="nav-link" href="{{ route('owner.housekeeping.laundry.index') }}">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">Laundry</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.cleaning.*') }}">
                                <a class="nav-link" href="{{ route('owner.cleaning.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Cleaning Workflows</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.maintenance.*') }}">
                                <a class="nav-link" href="{{ route('owner.maintenance.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Maintenance</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a class="{{ menuActive(['owner.financial.*','owner.analytics.*'], 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-chart-bar"></i>
                        <span class="menu-title">Analytics</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['owner.financial.*','owner.analytics.*'], 2) }}">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('owner.financial.*') }}">
                                <a class="nav-link" href="{{ route('owner.financial.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Financial Reports</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.analytics.*') }}">
                                <a class="nav-link" href="{{ route('owner.analytics.guests') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Guest Analytics</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                @if(true)
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a class="{{ menuActive(['owner.maps.*','owner.weather.*','owner.social.reviews','owner.whatsapp.*','owner.transport.*'], 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-plug"></i>
                        <span class="menu-title">Integrations</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['owner.maps.*','owner.weather.*','owner.social.reviews','owner.whatsapp.*','owner.transport.*'], 2) }}">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('owner.maps.*') }}">
                                <a class="nav-link" href="{{ route('owner.maps.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Google Maps</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.weather.*') }}">
                                <a class="nav-link" href="{{ route('owner.weather.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Weather</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.whatsapp.*') }}">
                                <a class="nav-link" href="{{ route('owner.whatsapp.index') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">WhatsApp</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('owner.social.reviews') }}">
                                <a class="nav-link" href="{{ route('owner.social.reviews') }}">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Reviews</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                

                @if(true)
                @can(['owner.request.booking.all', 'owner.booking.todays.booked', 'owner.booking.todays.checkin', 'owner.pending.booking.checkin', 'owner.booking.todays.checkout', 'owner.delayed.booking.checkout', 'owner.upcoming.booking.checkin', 'owner.upcoming.booking.checkout'])
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a class="{{ menuActive(['owner.request.booking.all', 'owner.booking.todays.booked', 'owner.booking.todays.checkin', 'owner.pending.booking.checkin', 'owner.booking.todays.checkout', 'owner.delayed.booking.checkout', 'owner.upcoming.booking.checkin', 'owner.upcoming.booking.checkout'], 3) }}" href="javascript:void(0)">
                            <i class="menu-icon las la-check-circle"></i>
                            <span class="menu-title">@lang('Acknowledgement')</span>
                            @if ($bookingRequestCount + $pendingCheckInsCount + $delayedCheckoutCount > 0)
                                <span class="menu-badge pill bg--danger ms-auto">{{ $bookingRequestCount + $pendingCheckInsCount + $delayedCheckoutCount }}</span>
                            @endif
                        </a>
                        <div class="sidebar-submenu {{ menuActive(['owner.request.booking.all', 'owner.booking.todays.booked', 'owner.booking.todays.checkin', 'owner.pending.booking.checkin', 'owner.booking.todays.checkout', 'owner.delayed.booking.checkout', 'owner.upcoming.booking.checkin', 'owner.upcoming.booking.checkout'], 2) }}">
                            <ul>
                    @can('owner.request.booking.all')
                        <li class="sidebar-menu-item {{ menuActive('owner.request.booking.all') }}">
                            <a class="nav-link" href="{{ route('owner.request.booking.all') }}">
                                <i class="menu-icon la la-hand-point-right"></i>
                                <span class="menu-title">@lang('Booking Requests')</span>
                                @if ($bookingRequestCount)
                                    <span class="menu-badge pill bg--danger ms-auto">
                                        {{ $bookingRequestCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endcan

                    @can('owner.booking.todays.booked')
                        <li class="sidebar-menu-item {{ menuActive('owner.booking.todays.booked') }}">
                            <a class="nav-link" href="{{ route('owner.booking.todays.booked') }}">
                                <i class="menu-icon las la-calendar-day"></i>
                                <span class="menu-title">@lang('Todays Booked')</span>
                            </a>
                        </li>
                    @endcan

                    @can('owner.booking.todays.checkin')
                        <li class="sidebar-menu-item {{ menuActive('owner.booking.todays.checkin') }}">
                            <a class="nav-link" href="{{ route('owner.booking.todays.checkin') }}">
                                <i class="menu-icon las la-door-open"></i>
                                <span class="menu-title">@lang('Todays Checkin')</span>
                            </a>
                        </li>
                    @endcan

                    @can('owner.pending.booking.checkin')
                        <li class="sidebar-menu-item {{ menuActive('owner.pending.booking.checkin') }}">
                            <a class="nav-link" href="{{ route('owner.pending.booking.checkin') }}">
                                <i class="menu-icon la la-spinner"></i>
                                <span class="menu-title">@lang('Pending Check-Ins')</span>
                                @if ($pendingCheckInsCount)
                                    <span class="menu-badge pill bg--danger ms-auto">
                                        {{ $pendingCheckInsCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endcan

                    @can('owner.booking.todays.checkout')
                        <li class="sidebar-menu-item {{ menuActive('owner.booking.todays.checkout') }}">
                            <a class="nav-link" href="{{ route('owner.booking.todays.checkout') }}">
                                <i class="menu-icon las la-door-closed"></i>
                                <span class="menu-title">@lang('Todays Checkout')</span>
                            </a>
                        </li>
                    @endcan

                    @can('owner.delayed.booking.checkout')
                        <li class="sidebar-menu-item {{ menuActive('owner.delayed.booking.checkout') }}">
                            <a class="nav-link" href="{{ route('owner.delayed.booking.checkout') }}">
                                <i class="menu-icon las la-calendar-day"></i>
                                <span class="menu-title">@lang('Delayed Checkouts')</span>
                                @if ($delayedCheckoutCount)
                                    <span class="menu-badge pill bg--danger ms-auto">
                                        {{ $delayedCheckoutCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endcan

                    @can('owner.upcoming.booking.checkin')
                        <li class="sidebar-menu-item {{ menuActive('owner.upcoming.booking.checkin') }}">
                            <a class="nav-link" href="{{ route('owner.upcoming.booking.checkin') }}">
                                <i class="menu-icon la la-sign-in"></i>
                                <span class="menu-title">@lang('Upcoming Check-Ins')</span>
                            </a>
                        </li>
                    @endcan

                    @can('owner.upcoming.booking.checkout')
                        <li class="sidebar-menu-item {{ menuActive('owner.upcoming.booking.checkout') }}">
                            <a class="nav-link" href="{{ route('owner.upcoming.booking.checkout') }}">
                                <i class="menu-icon la la-sign-out transform-rotate-180"></i>
                                <span class="menu-title">@lang('Upcoming Checkouts')</span>
                            </a>
                        </li>
                    @endcan
                            </ul>
                        </div>
                    </li>
                @endcan
                @endif


                @can(['owner.report*', 'owner.restaurant.report*', 'owner.bar.report*', 'owner.banquet.report*', 'owner.gst.report*'])
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a class="{{ menuActive(['owner.report*', 'owner.restaurant.report*', 'owner.bar.report*', 'owner.banquet.report*', 'owner.gst.report*'], 3) }}" href="javascript:void(0)">
                            <i class="menu-icon las la-chart-bar"></i>
                            <span class="menu-title">@lang('Reports')</span>
                        </a>
                        <div class="sidebar-submenu {{ menuActive(['owner.report*', 'owner.restaurant.report*', 'owner.bar.report*', 'owner.banquet.report*', 'owner.gst.report*'], 2) }}">
                            <ul>
                                @if(true)
                                <li class="sidebar-menu-item sidebar-dropdown">
                                    <a class="{{ menuActive('owner.report*', 3) }}" href="javascript:void(0)">
                                        <i class="menu-icon las la-hotel"></i>
                                        <span class="menu-title">@lang('Hotel Bookings')</span>
                                    </a>
                                    <div class="sidebar-submenu {{ menuActive('owner.report*', 2) }}">
                                        <ul>
                                            @can('owner.report.bookings')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.bookings') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.bookings') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Bookings')</span>
                                                    </a>
                                                </li>
                                            @endcan
                        
                                            @can('owner.report.action.history')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.action.history') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.action.history') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Booking Actions')</span>
                                                    </a>
                                                </li>
                                            @endcan
                        
                                            @can('owner.report.transaction')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.transaction') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.transaction') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Transaction')</span>
                                                    </a>
                                                </li>
                                            @endcan
                        
                                            @can('owner.report.payments.received')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.payments.received') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.payments.received') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Received Payments')</span>
                                                    </a>
                                                </li>
                                            @endcan
                        
                                            @can('owner.report.payments.returned')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.payments.returned') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.payments.returned') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Returned Payments')</span>
                                                    </a>
                                                </li>
                                            @endcan
                        
                                            @can('owner.report.late.checkouts')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.late.checkouts') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.late.checkouts') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Late Checkouts')</span>
                                                    </a>
                                                </li>
                                            @endcan
                        
                                            @can('owner.report.waived.amounts')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.waived.amounts') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.waived.amounts') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Waived Amounts')</span>
                                                    </a>
                                                </li>
                                            @endcan
                        
                                            @can('owner.report.loyalty.tracking')
                                                <li class="sidebar-menu-item {{ menuActive('owner.report.loyalty.tracking') }}">
                                                    <a class="nav-link" href="{{ route('owner.report.loyalty.tracking') }}">
                                                        <i class="menu-icon las la-dot-circle"></i>
                                                        <span class="menu-title">@lang('Loyalty Tracking')</span>
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </li>
                                @endif

                                @if(hasBusinessMode('restaurant')) {-- Simplification round 1: show only when the owner has this business --}
                                @can('owner.restaurant.report.*')
                                <li class="sidebar-menu-item sidebar-dropdown">
                                    <a class="{{ menuActive('owner.restaurant.report.*', 3) }}" href="javascript:void(0)">
                                        <i class="menu-icon las la-utensils"></i>
                                        <span class="menu-title">@lang('Restaurant')</span>
                                    </a>
                                    <div class="sidebar-submenu {{ menuActive('owner.restaurant.report.*', 2) }}">
                                        <ul>
                                            <li class="sidebar-menu-item {{ menuActive('owner.restaurant.report.daily') }}">
                                                <a class="nav-link" href="{{ route('owner.restaurant.report.daily') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Daily Sales')</span>
                                                    @if(isset($todayRestaurantOrdersCount) && $todayRestaurantOrdersCount)
                                                        <span class="menu-badge pill bg--danger ms-auto">{{ $todayRestaurantOrdersCount }}</span>
                                                    @endif
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.restaurant.report.types') }}">
                                                <a class="nav-link" href="{{ route('owner.restaurant.report.types') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Order Type Summary')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.restaurant.report.top') }}">
                                                <a class="nav-link" href="{{ route('owner.restaurant.report.top') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Top Items')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.restaurant.report.inventory') }}">
                                                <a class="nav-link" href="{{ route('owner.restaurant.report.inventory') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Inventory Consumption')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.restaurant.report.stock') }}">
                                                <a class="nav-link" href="{{ route('owner.restaurant.report.stock') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Stock on Hand')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.restaurant.report.movement') }}">
                                                <a class="nav-link" href="{{ route('owner.restaurant.report.movement') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Inventory Movement')</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @endif

                                @if(hasBusinessMode('bar')) {-- Simplification round 1: show only when the owner has this business --}
                                @can('owner.bar.report.*')
                                <li class="sidebar-menu-item sidebar-dropdown">
                                    <a class="{{ menuActive('owner.bar.report.*', 3) }}" href="javascript:void(0)">
                                        <i class="menu-icon las la-glass-martini"></i>
                                        <span class="menu-title">@lang('Bar')</span>
                                    </a>
                                    <div class="sidebar-submenu {{ menuActive('owner.bar.report.*', 2) }}">
                                        <ul>
                                            <li class="sidebar-menu-item {{ menuActive('owner.bar.report.daily') }}">
                                                <a class="nav-link" href="{{ route('owner.bar.report.daily') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Daily Sales')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.bar.report.top') }}">
                                                <a class="nav-link" href="{{ route('owner.bar.report.top') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Top Items')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.bar.report.inventory') }}">
                                                <a class="nav-link" href="{{ route('owner.bar.report.inventory') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Inventory Consumption')</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @endif

                                @if(hasBusinessMode('banquet')) {-- Simplification round 1: show only when the owner has this business --}
                                @can('owner.banquet.report.*')
                                <li class="sidebar-menu-item sidebar-dropdown">
                                    <a class="{{ menuActive('owner.banquet.report.*', 3) }}" href="javascript:void(0)">
                                        <i class="menu-icon las la-glass-cheers"></i>
                                        <span class="menu-title">@lang('Banquet Halls & Lawns')</span>
                                    </a>
                                    <div class="sidebar-submenu {{ menuActive('owner.banquet.report.*', 2) }}">
                                        <ul>
                                            <li class="sidebar-menu-item {{ menuActive('owner.banquet.report.bookings') }}">
                                                <a class="nav-link" href="{{ route('owner.banquet.report.bookings') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Booking Reports')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.banquet.report.revenue') }}">
                                                <a class="nav-link" href="{{ route('owner.banquet.report.revenue') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Revenue Reports')</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @endif

                                @if(hasBusinessMode('resort')) {-- Simplification round 1: show only when the owner has this business --}
                                @can('owner.resort.report.*')
                                <li class="sidebar-menu-item sidebar-dropdown">
                                    <a class="{{ menuActive('owner.resort.report.*', 3) }}" href="javascript:void(0)">
                                        <i class="menu-icon las la-swimming-pool"></i>
                                        <span class="menu-title">@lang('Resort Operations')</span>
                                    </a>
                                    <div class="sidebar-submenu {{ menuActive('owner.resort.report.*', 2) }}">
                                        <ul>
                                            <li class="sidebar-menu-item {{ menuActive('owner.resort.report.bookings') }}">
                                                <a class="nav-link" href="{{ route('owner.resort.report.bookings') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Booking Reports')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.resort.report.revenue') }}">
                                                <a class="nav-link" href="{{ route('owner.resort.report.revenue') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Revenue Reports')</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @endif

                                @can('owner.gst.report.*')
                                <li class="sidebar-menu-item sidebar-dropdown">
                                    <a class="{{ menuActive('owner.gst.report.*', 3) }}" href="javascript:void(0)">
                                        <i class="menu-icon las la-file-invoice-dollar"></i>
                                        <span class="menu-title">@lang('GST Reports')</span>
                                    </a>
                                    <div class="sidebar-submenu {{ menuActive('owner.gst.report.*', 2) }}">
                                        <ul>
                                            <li class="sidebar-menu-item {{ menuActive('owner.gst.report.gstr1') }}">
                                                <a class="nav-link" href="{{ route('owner.gst.report.gstr1') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Tax Return (Sales)')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.gst.report.gstr3b') }}">
                                                <a class="nav-link" href="{{ route('owner.gst.report.gstr3b') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Tax Summary')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.gst.report.gstr9') }}">
                                                <a class="nav-link" href="{{ route('owner.gst.report.gstr9') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Tax Return (Annual)')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.gst.report.cmp08') }}">
                                                <a class="nav-link" href="{{ route('owner.gst.report.cmp08') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Tax Return (Small Business)')</span>
                                                </a>
                                            </li>
                                            <li class="sidebar-menu-item {{ menuActive('owner.gst.report.gstr4') }}">
                                                <a class="nav-link" href="{{ route('owner.gst.report.gstr4') }}">
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">@lang('Tax Return (Small Business)')</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                @endcan

                            </ul>
                        </div>
                    </li>
                @endcan

                <li class="sidebar-menu-item {{ menuActive('owner.business.settings.index') }}">
                    <a class="nav-link" href="{{ route('owner.business.settings.index') }}">
                        <i class="menu-icon las la-building"></i>
                        <span class="menu-title">@lang('Business Profiles')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{ menuActive(['owner.payment-gateways.*']) }}">
                    <a class="nav-link" href="{{ route('owner.payment-gateways.index') }}">
                        <i class="menu-icon las la-credit-card"></i>
                        <span class="menu-title">@lang('Payment Gateways')</span>
                    </a>
                </li>

                @can(['owner.ticket.index', 'owner.ticket.open', 'owner.ticket.view', 'owner.deposit.index', 'owner.withdraw', 'owner.withdraw.history'])
                    <li class="sidebar-menu-item sidebar-dropdown">
                        <a class="{{ menuActive(['owner.ticket.index', 'owner.ticket.open', 'owner.ticket.view', 'owner.deposit.index', 'owner.withdraw', 'owner.withdraw.history', 'owner.payment-gateways.*'], 3) }}" href="javascript:void(0)">
                            <i class="menu-icon las la-ellipsis-h"></i>
                            <span class="menu-title">@lang('Other')</span>
                        </a>
                        <div class="sidebar-submenu {{ menuActive(['owner.ticket.index', 'owner.ticket.open', 'owner.ticket.view', 'owner.deposit.index', 'owner.withdraw', 'owner.withdraw.history', 'owner.payment-gateways.*'], 2) }}">
                            <ul>
                    @can('owner.ticket.index')
                        <li class="sidebar-menu-item {{ menuActive(['owner.ticket.index', 'owner.ticket.open', 'owner.ticket.view']) }}">
                            <a class="nav-link" href="{{ route('owner.ticket.index') }}">
                                <i class="menu-icon la la-ticket-alt"></i>
                                <span class="menu-title">@lang('Support tickets')</span>
                            </a>
                        </li>
                    @endcan

                    @can('owner.deposit.index')
                        <li class="sidebar-menu-item {{ menuActive(['owner.deposit.index', 'owner.payment.history']) }}">
                            <a class="nav-link" href="{{ route('owner.subscriptions.index') }}">
                                <i class="menu-icon las la-money-bill"></i>
                                <span class="menu-title">@lang('Subscription')</span>
                            </a>
                        </li>
                    @endcan

                    <li class="sidebar-menu-item {{ menuActive(['owner.transactions.*']) }}">
                        <a class="nav-link" href="{{ route('owner.transactions.index') }}">
                            <i class="menu-icon las la-exchange-alt"></i>
                            <span class="menu-title">@lang('Transactions')</span>
                        </a>
                    </li>

                    @can(['owner.withdraw', 'owner.withdraw.history'])
                        <li class="sidebar-menu-item {{ menuActive('owner.withdraw*') }}">
                            <a class="nav-link" href="{{ route('owner.withdraw') }}">
                                <i class="menu-icon las la-wallet"></i>
                                <span class="menu-title">@lang('Withdraw')</span>
                            </a>
                        </li>
                    @endcan

                    <li class="sidebar-menu-item {{ menuActive('owner.kyc*') }}">
                        <a class="nav-link" href="{{ route('owner.kyc.index') }}">
                            <i class="menu-icon las la-user-shield"></i>
                            <span class="menu-title">@lang('ID Check')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{ menuActive('owner.changelog.*') }}">
                        <a class="nav-link" href="{{ route('owner.changelog.index') }}">
                            <i class="menu-icon las la-clipboard-list"></i>
                            <span class="menu-title">@lang('What is New')</span>
                        </a>
                    </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                
            </ul>
        </div>
        <div class="sidebar__footer text-uppercase text-center" style="position: absolute; bottom: 0; left: 0; width: 100%; height: 48px; background: #0c1022; border-top: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; gap: 8px; z-index: 1000; box-shadow: 0 -4px 12px rgba(0,0,0,0.35);">
            <span style="font-weight: 700; font-size: 11px; letter-spacing: 0.8px; color: #7367f0;">{{ __(systemDetails()['name']) }}</span>
            <span style="background: rgba(40, 199, 111, 0.15); color: #28c76f; font-weight: 700; font-size: 10px; padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(40, 199, 111, 0.3);">V{{ systemDetails()['version'] }}</span>
        </div>
    </div>
</div>
<!-- sidebar end -->

@push('style')
    <style>
        .transform-rotate-180 {
            transform: rotate(180deg)
        }
        .sidebar {
            height: 100vh !important;
            overflow: hidden !important;
        }
        .sidebar__inner {
            height: 100vh !important;
            position: relative !important;
        }
        #sidebar__menuWrapper {
            overflow-y: auto !important;
            height: calc(100vh - 125px) !important;
            max-height: calc(100vh - 125px) !important;
            padding-bottom: 55px !important;
        }
        #sidebar__menuWrapper::-webkit-scrollbar {
            width: 5px;
        }
        #sidebar__menuWrapper::-webkit-scrollbar-track {
            background: #1a202e; 
        }
        #sidebar__menuWrapper::-webkit-scrollbar-thumb {
            background: #4634ff; 
            border-radius: 5px;
        }
    </style>
@endpush

@push('script')
    <script>
        if ($('li').hasClass('active')) {
            $('#sidebar__menuWrapper').animate({
                scrollTop: eval($(".active").offset().top - 320)
            }, 500);
        }
    </script>
@endpush
