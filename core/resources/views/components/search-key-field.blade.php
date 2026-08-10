@props(['placeholder' => 'Search...', 'btn' => 'btn--primary'])
<div class="input-group w-auto flex-fill">
    <input type="search" name="search" class="form-control bg--white h-45" placeholder="{{ __($placeholder) }}" value="{{ request()->search }}">
    <button class="btn {{ $btn }} h-45" type="submit"><i class="la la-search"></i></button>
</div>
