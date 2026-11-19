@extends($activeTemplate . 'layouts.marketing')

@section('content')
    @php
        $content = getContent('owner_request.content', true);
        $elements = getContent('owner_request.element', false, null, true);
    @endphp

    <section class="pg-hero">
        <h1>Register your <span class="accent">business</span> on PixelGo</h1>
        <p class="lede">Hotels, restaurants, bars, banquets, resorts. Choose your business model(s) and get a guided rollout.</p>
        <div class="cta-row">
            <a class="btn btn-ghost" href="{{ route('owner.login') }}">Business login</a>
            <a class="btn btn-ghost" href="{{ route('reseller.register') }}">Become a reseller</a>
        </div>
    </section>

    <section class="sec">
        <div class="wrap">
            <div class="sec-head">
                <h2>Built for multi-outlet operations</h2>
                <p>One system to manage bookings, POS, billing, staff workflows, and analytics across business models.</p>
            </div>
            <div class="card-grid" style="margin-bottom:40px">
                @foreach ($elements as $item)
                    <div class="m-card">
                        <h3>{{ __($item->data_values->title) }}</h3>
                        <p>{{ __($item->data_values->description) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="m-card" id="registerForm" style="max-width:760px;margin:0 auto;box-shadow:0 10px 25px -5px rgba(0,0,0,0.06);border-radius:16px;padding:36px;">
                <h2>Register your business</h2>
                <p>Submit your details to start onboarding.</p>

                <form action="{{ route('vendor.request.send') }}" method="POST" class="disableSubmission" style="margin-top:24px;">
                    @csrf

                    @php
                        $modes = [
                            'hotel' => 'Hotels',
                            'restaurant' => 'Restaurant',
                            'bar' => 'Bar',
                            'banquet' => 'Banquet',
                            'resort' => 'Resort',
                        ];
                    @endphp

                    <div class="field">
                        <label>Business models <span class="req">*</span></label>
                        <div style="display:flex;flex-wrap:wrap;gap:8px">
                            @foreach ($modes as $key => $title)
                                <label class="check" style="border:1px solid var(--line);border-radius:6px;padding:10px 12px;cursor:pointer">
                                    <input type="checkbox" name="business_modes[]" value="{{ $key }}" @checked($key === 'hotel')> {{ __($title) }}
                                </label>
                            @endforeach
                        </div>
                        @error('business_modes')
                            <div class="field-err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="hotel_name">Business name <span class="req">*</span></label>
                        <input id="hotel_name" name="hotel_name" type="text" class="input" required value="{{ old('hotel_name') }}">
                    </div>

                    <div class="field" id="starRatingWrapper">
                        <label for="star_rating">Star rating</label>
                        <select id="star_rating" name="star_rating" class="select">
                            <option value="" selected disabled>Select rating</option>
                            @for ($i = 1; $i <= gs()->max_star_rating; $i++)
                                <option value="{{ $i }}" @selected(old('star_rating') == $i)>{{ $i }} Star</option>
                            @endfor
                        </select>
                    </div>

                    <div class="field">
                        <label for="countrySelect">Country <span class="req">*</span></label>
                        <select name="country" id="countrySelect" class="select" required>
                            <option value="" selected disabled>Select country</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" data-code="{{ $country->code }}" data-mobile_code="{{ $country->dial_code }}" @selected(old('country') == $country->id)>{{ __($country->name) }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="country_code" id="countryCode" value="{{ old('country_code') }}">
                        <input type="hidden" name="mobile_code" id="mobileCode" value="{{ old('mobile_code') }}">
                    </div>

                    <div class="field">
                        <label for="cityInput">City <span class="req">*</span></label>
                        <input type="hidden" name="city" id="cityId" value="{{ old('city') }}">
                        <input name="city_name" id="cityInput" type="text" class="input city-autocomplete" required value="{{ old('city_name') }}" placeholder="Type city">
                        <div id="cityQuickList" style="margin-top:8px;display:flex;flex-wrap:wrap;gap:8px"></div>
                        @error('city_name')
                            <div class="field-err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="locationInput">Location</label>
                        <input type="hidden" name="location" id="locationId" value="{{ old('location') }}">
                        <input name="location_name" id="locationInput" type="text" class="input location-autocomplete" value="{{ old('location_name') }}" placeholder="Type location">
                        <div id="locationQuickList" style="margin-top:8px;display:flex;flex-wrap:wrap;gap:8px"></div>
                        @error('location_name')
                            <div class="field-err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="firstname">Owner first name <span class="req">*</span></label>
                        <input id="firstname" name="firstname" type="text" class="input" required value="{{ old('firstname') }}">
                    </div>

                    <div class="field">
                        <label for="lastname">Owner last name <span class="req">*</span></label>
                        <input id="lastname" name="lastname" type="text" class="input" required value="{{ old('lastname') }}">
                    </div>

                    <div class="field">
                        <label for="mobileInput">Mobile <span class="req">*</span></label>
                        <div style="display:flex;gap:10px;align-items:center">
                            <div id="mobileCodeText" style="padding:12px;border:1px solid var(--line-dark);border-radius:6px;min-width:72px;text-align:center">+91</div>
                            <input name="mobile" id="mobileInput" type="text" inputmode="numeric" class="input" required value="{{ old('mobile') }}">
                        </div>
                        <div id="mobileExist" class="field-err"></div>
                    </div>

                    <div class="field">
                        <label for="emailInput">Email <span class="req">*</span></label>
                        <input name="email" id="emailInput" type="email" class="input" required value="{{ request()->email ?? old('email') }}">
                        <div id="emailExist" class="field-err"></div>
                    </div>

                    <div class="field">
                        <label for="referral_code">Referral code (optional)</label>
                        <input id="referral_code" name="referral_code" type="text" class="input" value="{{ request()->ref ?? old('referral_code') }}">
                    </div>

                    <div class="field">
                        <x-captcha />
                    </div>

                    <div class="cta-row" style="margin-top:14px">
                        <button type="submit" class="btn btn-block">Submit registration</button>
                        <a class="btn btn-ghost" href="{{ route('home') }}">Back to home</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const cities = @json($cities);
            const locations = @json($locations);
            const countrySelect = document.getElementById('countrySelect');
            const cityIdInput = document.getElementById('cityId');
            const cityInput = document.getElementById('cityInput');
            const cityQuickList = document.getElementById('cityQuickList');
            const locationIdInput = document.getElementById('locationId');
            const locationInput = document.getElementById('locationInput');
            const locationQuickList = document.getElementById('locationQuickList');
            const mobileCodeText = document.getElementById('mobileCodeText');
            const mobileCodeInput = document.getElementById('mobileCode');
            const countryCodeInput = document.getElementById('countryCode');
            const mobileInput = document.getElementById('mobileInput');
            const emailInput = document.getElementById('emailInput');
            const emailExist = document.getElementById('emailExist');
            const mobileExist = document.getElementById('mobileExist');

            const csrf = '{{ csrf_token() }}';
            const checkUrl = '{{ route('vendor.check.user') }}';

            function setQuickList(container, items, onPick) {
                if (!container) return;
                container.innerHTML = '';
                const limited = items.slice(0, 10);
                limited.forEach((item) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = item.name;
                    btn.style.cssText = 'padding:8px 10px;border:1px solid var(--line-dark);background:#fff;color:var(--ink);border-radius:6px;font-size:0.85rem;cursor:pointer;';
                    btn.addEventListener('click', () => onPick(item));
                    container.appendChild(btn);
                });
            }

            function onCountryChange() {
                const selected = countrySelect.options[countrySelect.selectedIndex];
                const code = selected?.dataset?.code || '';
                const dial = selected?.dataset?.mobile_code || '';
                countryCodeInput.value = code;
                mobileCodeInput.value = dial;
                mobileCodeText.textContent = dial ? '+' + dial : '';

                const countryId = countrySelect.value;
                const cityItems = cities.filter(c => String(c.country_id) === String(countryId)).map(c => ({ id: c.id, name: c.name }));
                setQuickList(cityQuickList, cityItems, (item) => {
                    cityInput.value = item.name;
                    cityIdInput.value = String(item.id);
                    locationInput.value = '';
                    locationIdInput.value = '';
                    onCityPick();
                });
                if (!cityIdInput.value) {
                    locationQuickList.innerHTML = '';
                }
            }

            function onCityPick() {
                const cityId = cityIdInput.value;
                if (!cityId) {
                    locationQuickList.innerHTML = '';
                    return;
                }
                const locItems = locations.filter(l => String(l.city_id) === String(cityId)).map(l => ({ id: l.id, name: l.name }));
                setQuickList(locationQuickList, locItems, (item) => {
                    locationInput.value = item.name;
                    locationIdInput.value = String(item.id);
                });
            }

            async function check(field, value) {
                const body = new URLSearchParams();
                body.set('_token', csrf);
                body.set(field, value);
                const res = await fetch(checkUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body });
                return await res.json();
            }

            async function onEmailBlur() {
                if (!emailInput.value) return;
                try {
                    const res = await check('email', emailInput.value);
                    emailExist.textContent = res.data ? 'email already exist' : '';
                } catch (_) {}
            }

            async function onMobileBlur() {
                const dial = mobileCodeText.textContent.replace('+', '').trim();
                const val = mobileInput.value.trim();
                if (!val) return;
                try {
                    const res = await check('mobile', dial + val);
                    mobileExist.textContent = res.data ? 'mobile already exist' : '';
                } catch (_) {}
            }

            function toggleStarRating() {
                const wrappers = document.querySelectorAll('input[name="business_modes[]"][value="hotel"]');
                const isHotel = wrappers.length ? wrappers[0].checked : false;
                const starWrap = document.getElementById('starRatingWrapper');
                if (!starWrap) return;
                starWrap.style.display = isHotel ? '' : 'none';
                if (!isHotel) {
                    const sel = starWrap.querySelector('select[name="star_rating"]');
                    if (sel) sel.value = '';
                }
            }

            countrySelect?.addEventListener('change', onCountryChange);
            emailInput?.addEventListener('blur', onEmailBlur);
            mobileInput?.addEventListener('blur', onMobileBlur);
            document.querySelectorAll('input[name="business_modes[]"]').forEach(cb => cb.addEventListener('change', toggleStarRating));
            cityInput?.addEventListener('input', () => { cityIdInput.value = ''; });
            locationInput?.addEventListener('input', () => { locationIdInput.value = ''; });

            const defaultMobileCode = @json($mobileCode);
            if (defaultMobileCode) {
                const opt = Array.from(countrySelect.options).find(o => String(o.dataset.mobile_code) === String(defaultMobileCode));
                if (opt) countrySelect.value = opt.value;
            }
            onCountryChange();

            const oldCityId = '{{ old('city') }}';
            const oldCityName = '{{ old('city_name') }}';
            if (oldCityId && !oldCityName) {
                const selectedCity = cities.find(c => String(c.id) === String(oldCityId));
                if (selectedCity) {
                    cityInput.value = selectedCity.name;
                    cityIdInput.value = String(selectedCity.id);
                    onCityPick();
                }
            } else if (oldCityId) {
                onCityPick();
            }

            const oldLocationId = '{{ old('location') }}';
            const oldLocationName = '{{ old('location_name') }}';
            if (oldLocationId && !oldLocationName) {
                const selectedLoc = locations.find(l => String(l.id) === String(oldLocationId));
                if (selectedLoc) {
                    locationInput.value = selectedLoc.name;
                    locationIdInput.value = String(selectedLoc.id);
                }
            } else if (oldLocationId) {
                locationIdInput.value = oldLocationId;
            }

            toggleStarRating();
        })();
    </script>
@endsection
