@extends($activeTemplate . 'layouts.marketing')

@section('content')
    @php
        $content = getContent('owner_request.content', true);
        $elements = getContent('owner_request.element', false, null, true);
    @endphp

    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-grid">
                <div>
                    <div class="s-label">Onboarding</div>
                    <h1 class="hero-title">Register your <em>business</em> on PixelGo</h1>
                    <p class="s-desc">Hotels, restaurants, bars, banquets, resorts — choose your business model(s) and get a guided rollout.</p>
                    <div class="cta-row">
                        <a class="btn-outline" href="{{ route('owner.login') }}">Business Login</a>
                        <a class="btn-outline" href="{{ route('reseller.register') }}">Become Reseller</a>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1400&q=85&auto=format" alt="Hospitality business">
                </div>
            </div>
        </div>
    </section>

    <section class="section-wrap">
        <div class="media-split">
            <div>
                <div class="s-label">What You Get</div>
                <h2 class="s-title">Built for <em>multi‑outlet</em> operations</h2>
                <p class="s-desc">One system to manage bookings, POS, billing, staff workflows, and analytics across business models.</p>

                <div class="mini-grid">
                    @foreach ($elements as $item)
                        <div class="card">
                            <div class="card-title">{{ __($item->data_values->title) }}</div>
                            <div class="card-desc">{{ __($item->data_values->description) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card" style="padding:28px;">
                <div class="card-title">Register Your Business</div>
                <div class="card-desc">Submit your details to start onboarding.</div>

                <form action="{{ route('vendor.request.send') }}" method="POST" class="disableSubmission" style="margin-top:18px;">
                    @csrf

                    @php
                        $modes = [
                            'hotel' => ['title' => 'Hotels', 'emoji' => '🏨'],
                            'restaurant' => ['title' => 'Restaurant', 'emoji' => '🍽️'],
                            'bar' => ['title' => 'Bar', 'emoji' => '🍸'],
                            'banquet' => ['title' => 'Banquet', 'emoji' => '🎉'],
                            'resort' => ['title' => 'Resort', 'emoji' => '🏝️'],
                        ];
                    @endphp

                    <div style="margin-top:14px;">
                        <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Business Models <span style="color:#ff6b6b;">*</span></div>
                        <div class="mini-grid" style="margin-top:10px;">
                            @foreach ($modes as $key => $mode)
                                <label class="card" style="padding:14px; cursor:none; display:flex; gap:10px; align-items:center;">
                                    <input type="checkbox" name="business_modes[]" value="{{ $key }}" style="accent-color: var(--gold);" @checked($key === 'hotel')>
                                    <div style="font-size:1.1rem;">{{ $mode['emoji'] }}</div>
                                    <div style="color:rgba(237,232,223,0.92); font-size:0.92rem;">{{ __($mode['title']) }}</div>
                                </label>
                            @endforeach
                        </div>
                        @error('business_modes')
                            <div style="margin-top:10px; color:#ff6b6b; font-size:0.85rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top:14px;">
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Business Name <span style="color:#ff6b6b;">*</span></div>
                            <input name="hotel_name" type="text" required value="{{ old('hotel_name') }}"
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                        </div>
                        <div id="starRatingWrapper">
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Star Rating</div>
                            <select name="star_rating"
                                    style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                                <option value="" selected disabled>Select Rating</option>
                                @for ($i = 1; $i <= gs()->max_star_rating; $i++)
                                    <option value="{{ $i }}" @selected(old('star_rating') == $i)>{{ $i }} Star</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div style="margin-top:12px;">
                        <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Country <span style="color:#ff6b6b;">*</span></div>
                        <select name="country" id="countrySelect" required
                                style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                            <option value="" selected disabled>Select Country</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}"
                                        data-code="{{ $country->code }}"
                                        data-mobile_code="{{ $country->dial_code }}"
                                        @selected(old('country') == $country->id)>{{ __($country->name) }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="country_code" id="countryCode" value="{{ old('country_code') }}">
                        <input type="hidden" name="mobile_code" id="mobileCode" value="{{ old('mobile_code') }}">
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top:12px;">
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">City <span style="color:#ff6b6b;">*</span></div>
                            <input type="hidden" name="city" id="cityId" value="{{ old('city') }}">
                            <input name="city_name" id="cityInput" type="text" required value="{{ old('city_name') }}"
                                   class="city-autocomplete"
                                   placeholder="Type city"
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                            <div id="cityQuickList" style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;"></div>
                            @error('city_name')
                                <div style="margin-top:10px; color:#ff6b6b; font-size:0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Location <span style="color:#ff6b6b;">*</span></div>
                            <input type="hidden" name="location" id="locationId" value="{{ old('location') }}">
                            <input name="location_name" id="locationInput" type="text" required value="{{ old('location_name') }}"
                                   class="location-autocomplete"
                                   placeholder="Type location"
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                            <div id="locationQuickList" style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;"></div>
                            @error('location_name')
                                <div style="margin-top:10px; color:#ff6b6b; font-size:0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top:12px;">
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Owner First Name <span style="color:#ff6b6b;">*</span></div>
                            <input name="firstname" type="text" required value="{{ old('firstname') }}"
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                        </div>
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Owner Last Name <span style="color:#ff6b6b;">*</span></div>
                            <input name="lastname" type="text" required value="{{ old('lastname') }}"
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top:12px;">
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Mobile <span style="color:#ff6b6b;">*</span></div>
                            <div style="display:flex; gap:10px; align-items:center; margin-top:8px;">
                                <div id="mobileCodeText" style="padding:12px 12px; border:1px solid var(--border); border-radius:12px; background: rgba(201,168,76,0.06); color: var(--gold); min-width:72px; text-align:center;">+91</div>
                                <input name="mobile" id="mobileInput" type="text" inputmode="numeric" required value="{{ old('mobile') }}"
                                       style="width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                            </div>
                            <div id="mobileExist" style="margin-top:8px; color:#ff6b6b; font-size:0.85rem;"></div>
                        </div>
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Email <span style="color:#ff6b6b;">*</span></div>
                            <input name="email" id="emailInput" type="email" required value="{{ request()->email ?? old('email') }}"
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                            <div id="emailExist" style="margin-top:8px; color:#ff6b6b; font-size:0.85rem;"></div>
                        </div>
                    </div>

                    <div style="margin-top:12px;">
                        <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Referral Code (Optional)</div>
                        <input name="referral_code" type="text" value="{{ request()->ref ?? old('referral_code') }}"
                               style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                    </div>

                    <div style="margin-top:12px;">
                        <x-captcha />
                    </div>

                    <div class="cta-row" style="margin-top:14px;">
                        <button type="submit" class="btn-gold" style="border:none; cursor:none;">Submit Registration</button>
                        <a class="btn-outline" href="{{ route('home') }}">Back to Home</a>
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
                    btn.style.cssText = 'padding:8px 10px;border:1px solid var(--border);background:rgba(201,168,76,0.06);color:rgba(237,232,223,0.88);border-radius:999px;font-size:0.78rem;letter-spacing:0.03em;cursor:none;';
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
