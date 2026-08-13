@extends('owner.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-md-5">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white">
                <h5 class="text-white mb-0"><i class="las la-plus-circle me-2"></i> @lang('Add Multilevel Menu Item')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.website.menus.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Parent Menu (Optional)')</label>
                        <select name="parent_id" class="form-control">
                            <option value="">@lang('-- Top Level Menu --')</option>
                            @foreach($menus as $m)
                                <option value="{{ $m->id }}">{{ $m->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Menu Location')</label>
                        <select name="menu_location" class="form-control">
                            <option value="header_offcanvas">@lang('Header Off-Canvas Drawer')</option>
                            <option value="footer_col1">@lang('Footer Column 1 (Quick Explore)')</option>
                            <option value="footer_col2">@lang('Footer Column 2 (Policies)')</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Title')</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Royal Suites" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Target URL / Section Anchor')</label>
                        <input type="text" name="target_value" class="form-control" placeholder="e.g. #suites or /rooms" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('FontAwesome Icon Class')</label>
                        <input type="text" name="icon_class" class="form-control" placeholder="e.g. fa-solid fa-hotel">
                        <small class="text-muted">@lang('Use FontAwesome classes e.g. fa-solid fa-utensils, fa-spa, fa-wine-glass')</small>
                    </div>

                    <button type="submit" class="btn btn--primary w-100">@lang('Add to Navigation Tree')</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white">
                <h5 class="text-white mb-0"><i class="las la-sitemap me-2"></i> @lang('Multilevel Navigation Tree')</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse($menus as $menu)
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-light mb-2 border rounded">
                            <div>
                                <i class="{{ $menu->icon_class ?? 'fa-solid fa-link' }} text--primary me-2"></i>
                                <strong>{{ $menu->title }}</strong>
                                <small class="text-muted ms-2">({{ $menu->target_value }})</small>
                            </div>
                            <span class="badge badge--primary">{{ strtoupper($menu->menu_location) }}</span>
                        </li>

                        @if($menu->children && $menu->children->count() > 0)
                            <ul class="list-group ms-4 mb-2">
                                @foreach($menu->children as $child)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="{{ $child->icon_class ?? 'fa-solid fa-angle-right' }} me-2"></i>
                                            {{ $child->title }}
                                            <small class="text-muted ms-2">({{ $child->target_value }})</small>
                                        </div>
                                        <span class="badge badge--dark">Submenu</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @empty
                        <li class="list-group-item text-center text-muted">@lang('No menu items configured.')</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
