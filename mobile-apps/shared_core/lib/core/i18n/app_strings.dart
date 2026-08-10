import 'package:flutter/foundation.dart';
import 'package:flutter/widgets.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

/// Sprint 9.1 — minimal vernacular UI bootstrap.
///
/// A full Flutter `intl_translation` / ARB pipeline is overkill for the
/// initial bootstrap and would force a build-step on every PR. This service
/// uses a single in-memory map keyed by language code + string key, with
/// fallback to English when a key is missing.
///
/// To add a new string:
///   1. Add the English value to `_strings['en']`.
///   2. Add translations for as many locales as you have.
///   3. Read it with `AppStrings.t(context, 'my.key')`.
///
/// To add a new language:
///   1. Add the locale code to [supportedLocales].
///   2. Add a top-level entry to `_strings` with at least the keys this app
///      actually displays — missing keys fall back to English at runtime.
///   3. Add the Material/Cupertino delegate entries via
///      [LocaleProvider.localizationsDelegates] in MaterialApp.
///
/// Languages seeded: English (en), Hindi (hi), Tamil (ta). The set covers
/// ~75% of Indian mobile users between these three. Adding Marathi/Telugu/
/// Kannada/Bengali later is just a matter of extending the map.
class AppStrings {
  AppStrings._();

  static const List<Locale> supportedLocales = [
    Locale('en'),
    Locale('hi'),
    Locale('ta'),
  ];

  static const String defaultLocaleCode = 'en';

  /// Pull a translated string. If the active locale doesn't have the key,
  /// fall back to English; if English doesn't either, return the key itself
  /// (visible-but-not-crashing — easier than silently rendering '').
  static String t(BuildContext context, String key) {
    final code = LocaleProvider.of(context)?.locale.languageCode ?? defaultLocaleCode;
    final bucket = _strings[code] ?? const <String, String>{};
    final fallback = _strings[defaultLocaleCode] ?? const <String, String>{};
    return bucket[key] ?? fallback[key] ?? key;
  }

  /// All translated strings, indexed by language code → key → value.
  /// Keep keys snake_case + namespaced (`booking.cancel`, `auth.login`)
  /// so they group nicely as the table grows.
  static const Map<String, Map<String, String>> _strings = {
    'en': {
      'auth.login': 'Login',
      'auth.logout': 'Log out',
      'auth.register': 'Register',
      'auth.sign_up_prompt': 'Don\'t have an account? Sign up here',
      'auth.forgot_password': 'Forgot password?',
      'auth.password': 'Password',
      'auth.confirm_pwd': 'Confirm password',
      'auth.email_or_username': 'Username / Email',
      'auth.email': 'Email',
      'auth.first_name': 'First name',
      'auth.last_name': 'Last name',
      'auth.send_code': 'Send code',
      'auth.verify': 'Verify',
      'auth.verify_code': 'Verification code',
      'auth.new_password': 'New password',
      'auth.confirm_password': 'Confirm new password',
      'auth.reset_password': 'Reset password',
      'auth.code_sent_prefix': 'We sent a code to',
      'auth.resend': 'Resend / change email',
      'auth.enter_user_first': 'Enter your username or email.',
      'auth.enter_code_first': 'Enter the verification code.',
      'auth.password_too_short': 'Password must be at least 6 characters.',
      'auth.passwords_no_match': 'Passwords do not match.',

      'common.cancel': 'Cancel',
      'common.save': 'Save',
      'common.close': 'Close',
      'common.retry': 'Retry',
      'common.refresh': 'Refresh',
      'common.search': 'Search',
      'common.continue': 'Continue',
      'common.delete': 'Delete',
      'common.edit': 'Edit',
      'common.update': 'Update',
      'common.error': 'Error',
      'common.success': 'Success',
      'common.back_home': 'Back to home',

      'home.what_to_book': 'What would you like to book today?',
      'home.hotel': 'Hotel',
      'home.hotel_sub': 'Book luxury rooms and suites',
      'home.resort': 'Resort',
      'home.resort_sub': 'Day outings & overnight stay packages',
      'home.banquet': 'Banquet Hall & Lawns',
      'home.banquet_sub': 'Perfect for events & weddings',

      'booking.book_now': 'Book now',
      'booking.cancel_booking': 'Cancel booking',
      'booking.cancel_confirm_title': 'Cancel this booking?',
      'booking.cancel_confirm_body':
          'This cannot be undone. Refund (if any) follows the hotel\'s policy.',
      'booking.cancel_reason': 'Reason (optional)',
      'booking.keep_booking': 'Keep booking',
      'booking.cancelled_snack': 'Booking cancelled.',
      'booking.my_bookings': 'My bookings',
      'booking.upcoming': 'Upcoming',
      'booking.completed': 'Completed',
      'booking.cancelled': 'Cancelled',
      'booking.check_in': 'Check in',
      'booking.check_out': 'Check out',
      'booking.total': 'Total',
      'booking.guests': 'Guests',
      'booking.no_bookings': 'No bookings',

      'pay.razorpay': 'Razorpay (UPI/Card online)',
      'pay.cash': 'Cash',
      'pay.method': 'Payment method',
      'pay.amount_due': 'Amount Due',
      'pay.complete_payment': 'Complete Payment',
      'pay.select_method': 'Please select a payment method',
      'pay.vendor_gateways': 'Vendor Gateways',
      'pay.other_gateways': 'Other Gateways',
      'pay.submit': 'Submit Payment',
      'pay.proof_title': 'Upload Payment Proof',
      'pay.proof_pick': 'Tap to select screenshot',
      'pay.success_title': 'Payment Successful',
      'pay.success_body': 'Your booking has been confirmed.',
      'pay.submitted_title': 'Payment Submitted',
      'pay.submitted_body':
          'Your payment has been successfully recorded. For manual payments, it is pending vendor approval.',

      'notif.title': 'Notifications',
      'notif.empty': 'No notifications yet.',
      'notif.failed_to_load': 'Failed to load',

      'profile.title': 'Profile',
      'profile.edit_profile': 'Edit profile',
      'profile.first_name': 'First name',
      'profile.last_name': 'Last name',
      'profile.address': 'Address',
      'profile.city': 'City',
      'profile.state': 'State',
      'profile.pin_code': 'PIN code',
      'profile.required_names': 'First and last name are required.',
      'profile.updated_snack': 'Profile updated.',
      'profile.language': 'Language',
    },
    'hi': {
      'auth.login': 'लॉगिन',
      'auth.logout': 'लॉग आउट',
      'auth.register': 'पंजीकरण',
      'auth.sign_up_prompt': 'खाता नहीं है? यहाँ साइन अप करें',
      'auth.forgot_password': 'पासवर्ड भूल गए?',
      'auth.password': 'पासवर्ड',
      'auth.confirm_pwd': 'पासवर्ड पुष्टि करें',
      'auth.email_or_username': 'उपयोगकर्ता नाम / ईमेल',
      'auth.email': 'ईमेल',
      'auth.first_name': 'पहला नाम',
      'auth.last_name': 'अंतिम नाम',
      'auth.send_code': 'कोड भेजें',
      'auth.verify': 'सत्यापन',
      'auth.verify_code': 'सत्यापन कोड',
      'auth.new_password': 'नया पासवर्ड',
      'auth.confirm_password': 'नया पासवर्ड पुष्टि करें',
      'auth.reset_password': 'पासवर्ड रीसेट करें',
      'auth.code_sent_prefix': 'हमने कोड भेजा है',
      'auth.resend': 'फिर से भेजें / ईमेल बदलें',
      'auth.enter_user_first': 'अपना उपयोगकर्ता नाम या ईमेल दर्ज करें।',
      'auth.enter_code_first': 'सत्यापन कोड दर्ज करें।',
      'auth.password_too_short': 'पासवर्ड कम से कम 6 अक्षरों का होना चाहिए।',
      'auth.passwords_no_match': 'पासवर्ड मेल नहीं खाते।',

      'common.cancel': 'रद्द करें',
      'common.save': 'सहेजें',
      'common.close': 'बंद करें',
      'common.retry': 'पुनः प्रयास',
      'common.refresh': 'ताज़ा करें',
      'common.search': 'खोजें',
      'common.continue': 'जारी रखें',
      'common.delete': 'हटाएँ',
      'common.edit': 'संपादित करें',
      'common.update': 'अपडेट',
      'common.error': 'त्रुटि',
      'common.success': 'सफल',
      'common.back_home': 'मुख्य पृष्ठ पर वापस',

      'home.what_to_book': 'आज आप क्या बुक करना चाहेंगे?',
      'home.hotel': 'होटल',
      'home.hotel_sub': 'लक्ज़री कमरे और सूट बुक करें',
      'home.resort': 'रिज़ॉर्ट',
      'home.resort_sub': 'डे आउटिंग और रात भर के पैकेज',
      'home.banquet': 'बैंक्वेट हॉल और लॉन',
      'home.banquet_sub': 'समारोह और शादियों के लिए',

      'booking.book_now': 'अभी बुक करें',
      'booking.cancel_booking': 'बुकिंग रद्द करें',
      'booking.cancel_confirm_title': 'इस बुकिंग को रद्द करें?',
      'booking.cancel_confirm_body':
          'यह वापस नहीं किया जा सकता। रिफंड (यदि कोई हो) होटल की नीति के अनुसार होगा।',
      'booking.cancel_reason': 'कारण (वैकल्पिक)',
      'booking.keep_booking': 'बुकिंग रखें',
      'booking.cancelled_snack': 'बुकिंग रद्द कर दी गई।',
      'booking.my_bookings': 'मेरी बुकिंग',
      'booking.upcoming': 'आगामी',
      'booking.completed': 'पूर्ण',
      'booking.cancelled': 'रद्द',
      'booking.check_in': 'चेक-इन',
      'booking.check_out': 'चेक-आउट',
      'booking.total': 'कुल',
      'booking.guests': 'मेहमान',
      'booking.no_bookings': 'कोई बुकिंग नहीं',

      'pay.razorpay': 'Razorpay (UPI/कार्ड ऑनलाइन)',
      'pay.cash': 'नकद',
      'pay.method': 'भुगतान का तरीका',
      'pay.amount_due': 'देय राशि',
      'pay.complete_payment': 'भुगतान पूर्ण करें',
      'pay.select_method': 'कृपया भुगतान का तरीका चुनें',
      'pay.vendor_gateways': 'विक्रेता गेटवे',
      'pay.other_gateways': 'अन्य गेटवे',
      'pay.submit': 'भुगतान जमा करें',
      'pay.proof_title': 'भुगतान प्रमाण अपलोड करें',
      'pay.proof_pick': 'स्क्रीनशॉट चुनने के लिए टैप करें',
      'pay.success_title': 'भुगतान सफल',
      'pay.success_body': 'आपकी बुकिंग की पुष्टि हो गई है।',
      'pay.submitted_title': 'भुगतान जमा हो गया',
      'pay.submitted_body':
          'आपका भुगतान दर्ज कर लिया गया है। मैन्युअल भुगतान विक्रेता अनुमोदन के लिए लंबित है।',

      'notif.title': 'सूचनाएँ',
      'notif.empty': 'अभी तक कोई सूचनाएँ नहीं।',
      'notif.failed_to_load': 'लोड नहीं हो सका',

      'profile.title': 'प्रोफ़ाइल',
      'profile.edit_profile': 'प्रोफ़ाइल संपादित करें',
      'profile.first_name': 'पहला नाम',
      'profile.last_name': 'अंतिम नाम',
      'profile.address': 'पता',
      'profile.city': 'शहर',
      'profile.state': 'राज्य',
      'profile.pin_code': 'पिन कोड',
      'profile.required_names': 'पहला और अंतिम नाम आवश्यक हैं।',
      'profile.updated_snack': 'प्रोफ़ाइल अपडेट हो गई।',
      'profile.language': 'भाषा',
    },
    'ta': {
      'auth.login': 'உள்நுழைய',
      'auth.logout': 'வெளியேறு',
      'auth.register': 'பதிவு செய்க',
      'auth.sign_up_prompt': 'கணக்கு இல்லையா? இங்கே பதிவு செய்க',
      'auth.forgot_password': 'கடவுச்சொல் மறந்துவிட்டதா?',
      'auth.password': 'கடவுச்சொல்',
      'auth.confirm_pwd': 'கடவுச்சொல்லை உறுதிசெய்',
      'auth.email_or_username': 'பயனர் / மின்னஞ்சல்',
      'auth.email': 'மின்னஞ்சல்',
      'auth.first_name': 'முதல் பெயர்',
      'auth.last_name': 'கடைசி பெயர்',
      'auth.send_code': 'குறியீடு அனுப்பு',
      'auth.verify': 'சரிபார்',
      'auth.verify_code': 'சரிபார்ப்பு குறியீடு',
      'auth.new_password': 'புதிய கடவுச்சொல்',
      'auth.confirm_password': 'புதிய கடவுச்சொல்லை உறுதிசெய்',
      'auth.reset_password': 'கடவுச்சொல்லை மீட்டமை',
      'auth.code_sent_prefix': 'நாங்கள் ஒரு குறியீட்டை அனுப்பினோம்',
      'auth.resend': 'மீண்டும் அனுப்பு / மின்னஞ்சல் மாற்று',
      'auth.enter_user_first': 'உங்கள் பயனர் பெயர் அல்லது மின்னஞ்சலை உள்ளிடவும்.',
      'auth.enter_code_first': 'சரிபார்ப்பு குறியீட்டை உள்ளிடவும்.',
      'auth.password_too_short': 'கடவுச்சொல் குறைந்தது 6 எழுத்துக்கள் இருக்க வேண்டும்.',
      'auth.passwords_no_match': 'கடவுச்சொற்கள் பொருந்தவில்லை.',

      'common.cancel': 'ரத்துசெய்',
      'common.save': 'சேமி',
      'common.close': 'மூடு',
      'common.retry': 'மீண்டும் முயற்சி',
      'common.refresh': 'புதுப்பி',
      'common.search': 'தேடு',
      'common.continue': 'தொடர்',
      'common.delete': 'நீக்கு',
      'common.edit': 'திருத்து',
      'common.update': 'புதுப்பி',
      'common.error': 'பிழை',
      'common.success': 'வெற்றி',
      'common.back_home': 'முகப்பு பக்கம் திரும்பு',

      'home.what_to_book': 'இன்று நீங்கள் எதை முன்பதிவு செய்ய விரும்புகிறீர்கள்?',
      'home.hotel': 'ஹோட்டல்',
      'home.hotel_sub': 'அறை மற்றும் சூட்டுகளை முன்பதிவு செய்க',
      'home.resort': 'ரிசார்ட்',
      'home.resort_sub': 'பகல் சுற்றுலா மற்றும் தங்கல் தொகுப்புகள்',
      'home.banquet': 'விருந்து மண்டபம் மற்றும் புல்வெளி',
      'home.banquet_sub': 'நிகழ்வுகள் மற்றும் திருமணங்களுக்கு ஏற்றது',

      'booking.book_now': 'இப்போது முன்பதிவு செய்',
      'booking.cancel_booking': 'முன்பதிவை ரத்துசெய்',
      'booking.cancel_confirm_title': 'இந்த முன்பதிவை ரத்து செய்ய வேண்டுமா?',
      'booking.cancel_confirm_body':
          'இதை மாற்ற முடியாது. பணத்தைத் திரும்பப் பெறுவது ஹோட்டல் கொள்கையின் படி இருக்கும்.',
      'booking.cancel_reason': 'காரணம் (விரும்பினால்)',
      'booking.keep_booking': 'முன்பதிவை வைத்திரு',
      'booking.cancelled_snack': 'முன்பதிவு ரத்து செய்யப்பட்டது.',
      'booking.my_bookings': 'என் முன்பதிவுகள்',
      'booking.upcoming': 'வரவிருக்கும்',
      'booking.completed': 'நிறைவு',
      'booking.cancelled': 'ரத்து',
      'booking.check_in': 'செக்-இன்',
      'booking.check_out': 'செக்-அவுட்',
      'booking.total': 'மொத்தம்',
      'booking.guests': 'விருந்தினர்கள்',
      'booking.no_bookings': 'முன்பதிவுகள் இல்லை',

      'pay.razorpay': 'Razorpay (UPI/அட்டை ஆன்லைன்)',
      'pay.cash': 'பணம்',
      'pay.method': 'கட்டண முறை',
      'pay.amount_due': 'செலுத்த வேண்டிய தொகை',
      'pay.complete_payment': 'கட்டணம் முடிக்க',
      'pay.select_method': 'கட்டண முறையைத் தேர்ந்தெடுக்கவும்',
      'pay.vendor_gateways': 'விற்பனையாளர் கேட்வேக்கள்',
      'pay.other_gateways': 'மற்ற கேட்வேக்கள்',
      'pay.submit': 'கட்டணம் சமர்ப்பி',
      'pay.proof_title': 'கட்டண சான்றை பதிவேற்றவும்',
      'pay.proof_pick': 'திரையை தேர்வு செய்ய தட்டவும்',
      'pay.success_title': 'கட்டணம் வெற்றி',
      'pay.success_body': 'உங்கள் முன்பதிவு உறுதிசெய்யப்பட்டது.',
      'pay.submitted_title': 'கட்டணம் சமர்ப்பிக்கப்பட்டது',
      'pay.submitted_body':
          'உங்கள் கட்டணம் பதிவு செய்யப்பட்டது. கையேடு கட்டணங்கள் விற்பனையாளர் அனுமதிக்காக காத்திருக்கின்றன.',

      'notif.title': 'அறிவிப்புகள்',
      'notif.empty': 'இன்னும் அறிவிப்புகள் இல்லை.',
      'notif.failed_to_load': 'ஏற்ற முடியவில்லை',

      'profile.title': 'சுயவிவரம்',
      'profile.edit_profile': 'சுயவிவரத்தைத் திருத்து',
      'profile.first_name': 'முதல் பெயர்',
      'profile.last_name': 'கடைசி பெயர்',
      'profile.address': 'முகவரி',
      'profile.city': 'நகரம்',
      'profile.state': 'மாநிலம்',
      'profile.pin_code': 'PIN குறியீடு',
      'profile.required_names': 'முதல் மற்றும் கடைசி பெயர்கள் தேவை.',
      'profile.updated_snack': 'சுயவிவரம் புதுப்பிக்கப்பட்டது.',
      'profile.language': 'மொழி',
    },
  };
}

/// Holds the active locale and persists the user's choice. Wrap the root
/// MaterialApp with this provider; widgets read it via `LocaleProvider.of`.
class LocaleProvider extends ChangeNotifier {
  static const _storageKey = 'app_locale_code';

  Locale _locale = const Locale(AppStrings.defaultLocaleCode);

  Locale get locale => _locale;

  /// Set the locale and persist the choice for next launch.
  Future<void> setLocale(Locale locale) async {
    if (_locale.languageCode == locale.languageCode) return;
    _locale = locale;
    notifyListeners();
    try {
      const storage = FlutterSecureStorage();
      await storage.write(key: _storageKey, value: locale.languageCode);
    } catch (_) {
      // Storage is best-effort — the next-launch fallback handles it.
    }
  }

  /// Load the persisted locale, or fall back to system locale if it's one
  /// we support, otherwise the default English.
  Future<void> bootstrap() async {
    try {
      const storage = FlutterSecureStorage();
      final saved = await storage.read(key: _storageKey);
      if (saved != null && AppStrings.supportedLocales.any((l) => l.languageCode == saved)) {
        _locale = Locale(saved);
        notifyListeners();
        return;
      }
    } catch (_) {}

    final systemLocale = PlatformDispatcher.instance.locale.languageCode;
    if (AppStrings.supportedLocales.any((l) => l.languageCode == systemLocale)) {
      _locale = Locale(systemLocale);
      notifyListeners();
    }
  }

  /// Convenience accessor; returns null if the provider isn't in scope.
  static LocaleProvider? of(BuildContext context) {
    try {
      return InheritedLocaleProvider.of(context);
    } catch (_) {
      return null;
    }
  }
}

/// InheritedWidget bridge so widgets can pick up the active LocaleProvider
/// without needing a Provider package dependency in shared_core. Wrap the
/// MaterialApp with `InheritedLocaleProvider(provider: ...)` from your app.
class InheritedLocaleProvider extends InheritedNotifier<LocaleProvider> {
  const InheritedLocaleProvider({super.key, required LocaleProvider provider, required super.child})
      : super(notifier: provider);

  static LocaleProvider? of(BuildContext context) {
    final widget = context.dependOnInheritedWidgetOfExactType<InheritedLocaleProvider>();
    return widget?.notifier;
  }
}
