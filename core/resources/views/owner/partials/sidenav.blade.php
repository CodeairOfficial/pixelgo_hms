
@php $activeMode = activeBusinessMode(); @endphp
@if(view()->exists('owner.partials.sidebars.' . $activeMode))
    @include('owner.partials.sidebars.' . $activeMode)
@else
    @include('owner.partials.sidebars.hotel')
@endif
