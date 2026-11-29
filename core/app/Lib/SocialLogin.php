<?php

namespace App\Lib;

use App\Constants\Status;
use App\Models\AdminNotification;
use App\Models\User;
use App\Models\UserLogin;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Socialite;

class SocialLogin
{
    private $provider;
    private $fromApi;

    public function __construct($provider,$fromApi = false)
    {
        $this->provider = $provider;
        $this->fromApi = $fromApi;
        $this->configuration();
    }

    public function redirectDriver()
    {
        return Socialite::driver($this->provider)->redirect();
    }

    private function configuration()
    {
        $provider      = $this->provider;
        $credentials   = gs('socialite_credentials');
        if (!$credentials || !isset($credentials->$provider)) {
            if ($this->fromApi && $provider === 'google') {
                return; // Mobile API uses direct Google token verification if credentials missing
            }
            abort(404);
        }
        $configuration = $credentials->$provider;
        $provider    = $this->fromApi && $provider == 'linkedin' ? 'linkedin-openid' : $provider;

        Config::set('services.' . $provider, [
            'client_id'     => $configuration->client_id ?? '',
            'client_secret' => $configuration->client_secret ?? '',
            'redirect'      => route('user.social.login.callback', $provider),
        ]);
    }

    public function login()
    {
        $provider = $this->provider;
        $userType = request()->input('user_type', 'user');
        $userObj = null;

        // Mobile API direct Google Token verification fallback
        if ($this->fromApi && $provider === 'google') {
            $token = request()->token;
            try {
                // Verify Google ID Token via Google's tokeninfo API
                $resp = \Illuminate\Support\Facades\Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', [
                    'id_token' => $token,
                ]);

                if ($resp->successful() && !empty($resp->json()['sub'])) {
                    $gData = $resp->json();
                    $userObj = (object) [
                        'id' => $gData['sub'],
                        'sub' => $gData['sub'],
                        'email' => $gData['email'] ?? null,
                        'name' => $gData['name'] ?? null,
                        'first_name' => $gData['given_name'] ?? null,
                        'last_name' => $gData['family_name'] ?? null,
                    ];
                }
            } catch (\Throwable $e) {
                \Log::warning('Google Tokeninfo API call failed: ' . $e->getMessage());
            }
        }

        if (!$userObj) {
            $providerDriver = $this->fromApi && $provider == 'linkedin' ? 'linkedin-openid' : $provider;
            $driver = Socialite::driver($providerDriver);
            if ($this->fromApi) {
                try {
                    $userObj = (object) $driver->userFromToken(request()->token)->user;
                } catch (\Throwable $th) {
                    throw new Exception('Google authentication token could not be verified.');
                }
            } else {
                $userObj = $driver->user();
            }
        }

        $user = $userObj;

        if ($provider == 'linkedin-openid' || isset($user->sub)) {
            $user->id = $user->sub ?? $user->id;
        }

        // Support Vendor / Owner login via Google
        if ($this->fromApi && $userType === 'owner') {
            $owner = \App\Models\Owner::where('email', $user->email)->first();
            if (!$owner) {
                throw new Exception('No vendor account found with Google email: ' . $user->email . '. Please register on the web portal first.');
            }
            if ($owner->status != Status::USER_ACTIVE) {
                throw new Exception('Vendor account is not active.');
            }
            // Google OAuth proves email ownership: auto-verify vendor account
            $owner->ev = Status::VERIFIED;
            $owner->sv = Status::VERIFIED;
            $owner->save();

            $tokenResult = $owner->createToken('owner_token', ['owner'])->plainTextToken;
            return [
                'user'         => $owner,
                'user_type'    => 'owner',
                'access_token' => $tokenResult,
                'token_type'   => 'Bearer',
            ];
        }

        $userData = User::where('provider_id', $user->id)->orWhere('email', $user->email)->first();

        if (!$userData) {
            if (!gs('registration')) {
                throw new Exception('New account registration is currently disabled');
            }

            $userData = $this->createUser($user, $this->provider);
        } else {
            // Update provider_id if user previously existed with email
            if (empty($userData->provider_id) || $userData->provider !== $this->provider) {
                $userData->provider_id = $user->id;
                $userData->provider = $this->provider;
            }
            // Google OAuth proves email ownership: auto-verify user account
            $userData->ev = Status::VERIFIED;
            $userData->sv = Status::VERIFIED;
            $userData->profile_complete = Status::YES;
            if (empty($userData->username)) {
                $base = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $userData->firstname ?: 'guest'));
                $userData->username = ($base ?: 'guest') . '_' . $userData->id;
            }
            $userData->save();
        }

        if ($this->fromApi) {
            $tokenResult = $userData->createToken('auth_token', ['user'])->plainTextToken;
            $this->loginLog($userData);
            return [
                'user'         => $userData,
                'user_type'    => 'user',
                'access_token' => $tokenResult,
                'token_type'   => 'Bearer',
            ];
        }
        Auth::login($userData);
        $this->loginLog($userData);
        $redirection = Intended::getRedirection();
        return $redirection ? $redirection : to_route('user.home');
    }

    private function createUser($user, $provider)
    {
        $general  = gs();
        $password = getTrx(8);

        $firstName = null;
        $lastName = null;

        if (@$user->first_name) {
            $firstName = $user->first_name;
        }
        if (@$user->last_name) {
            $lastName = $user->last_name;
        }

        if ((!$firstName || !$lastName) && @$user->name) {
            $firstName = preg_replace('/\W\w+\s*(\W*)$/', '$1', $user->name);
            $pieces    = explode(' ', $user->name);
            $lastName  = array_pop($pieces);
        }

        $newUser = new User();
        $newUser->provider_id = $user->id;

        $newUser->email = $user->email;

        $newUser->password = Hash::make($password);
        $newUser->firstname = $firstName;
        $newUser->lastname = $lastName;

        $newUser->status = Status::VERIFIED;
        $newUser->ev = Status::VERIFIED;
        $newUser->sv = Status::VERIFIED;
        $newUser->profile_complete = Status::YES;
        $base = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $firstName ?: 'guest'));
        $newUser->username = ($base ?: 'guest') . '_' . rand(1000, 9999);
        $newUser->provider = $provider;
        $newUser->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = $newUser->id;
        $adminNotification->title = 'New member registered';
        $adminNotification->click_url = urlPath('admin.users.detail', $newUser->id);
        $adminNotification->save();

        $user = User::find($newUser->id);

        return $user;
    }

    private function loginLog($user)
    {
        //Login Log Create
        $ip = getRealIP();
        $exist = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();

        //Check exist or not
        if ($exist) {
            $userLogin->longitude =  $exist->longitude;
            $userLogin->latitude =  $exist->latitude;
            $userLogin->city =  $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country =  $exist->country;
        } else {
            $info = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude =  @implode(',', $info['long']);
            $userLogin->latitude =  @implode(',', $info['lat']);
            $userLogin->city =  @implode(',', $info['city']);
            $userLogin->country_code = @implode(',', $info['code']);
            $userLogin->country =  @implode(',', $info['country']);
        }

        $userAgent = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip =  $ip;

        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os = @$userAgent['os_platform'];
        $userLogin->save();
    }
}
