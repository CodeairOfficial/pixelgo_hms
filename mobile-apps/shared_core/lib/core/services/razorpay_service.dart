import 'dart:async';

import 'package:razorpay_flutter/razorpay_flutter.dart';

import 'log_service.dart';

/// Outcome surface for [RazorpayService.openCheckout]. The caller decides
/// what to do with each — vendor app POSTs to its verify endpoint, customer
/// app navigates to a thank-you page, etc.
enum RazorpayResultStatus { success, failure, externalWallet }

class RazorpayResult {
  final RazorpayResultStatus status;
  final String? paymentId;
  final String? orderId;
  final String? signature;
  final String? walletName;
  final int? errorCode;
  final String? errorMessage;

  const RazorpayResult._({
    required this.status,
    this.paymentId,
    this.orderId,
    this.signature,
    this.walletName,
    this.errorCode,
    this.errorMessage,
  });

  factory RazorpayResult.success(PaymentSuccessResponse r) => RazorpayResult._(
        status: RazorpayResultStatus.success,
        paymentId: r.paymentId,
        orderId: r.orderId,
        signature: r.signature,
      );

  factory RazorpayResult.failure(PaymentFailureResponse r) => RazorpayResult._(
        status: RazorpayResultStatus.failure,
        errorCode: r.code,
        errorMessage: r.message,
      );

  factory RazorpayResult.externalWallet(ExternalWalletResponse r) =>
      RazorpayResult._(
        status: RazorpayResultStatus.externalWallet,
        walletName: r.walletName,
      );

  bool get isSuccess => status == RazorpayResultStatus.success;
}

/// Thin, app-agnostic wrapper around razorpay_flutter.
///
/// Razorpay's native plugin uses event listeners (success/failure/wallet) that
/// fire after the activity returns. We bridge those to a single Future so each
/// call site can `await` a checkout instead of juggling listener lifecycles.
///
/// Always call [dispose] in the State's `dispose()` when you've held an
/// instance long-term; or use [launchOnce] for fire-and-forget which manages
/// disposal for you.
class RazorpayService {
  RazorpayService();

  Razorpay? _razorpay;
  Completer<RazorpayResult>? _completer;

  void _attach() {
    if (_razorpay != null) return;
    final r = Razorpay();
    r.on(Razorpay.EVENT_PAYMENT_SUCCESS, _onSuccess);
    r.on(Razorpay.EVENT_PAYMENT_ERROR, _onError);
    r.on(Razorpay.EVENT_EXTERNAL_WALLET, _onExternalWallet);
    _razorpay = r;
  }

  void _onSuccess(PaymentSuccessResponse response) {
    LogService.instance.logInfo(
      'Razorpay payment success: ${response.paymentId} for order ${response.orderId}',
      tag: 'Razorpay',
    );
    _completer?.complete(RazorpayResult.success(response));
    _completer = null;
  }

  void _onError(PaymentFailureResponse response) {
    LogService.instance.logWarning(
      'Razorpay payment error: ${response.code} ${response.message}',
      tag: 'Razorpay',
    );
    _completer?.complete(RazorpayResult.failure(response));
    _completer = null;
  }

  void _onExternalWallet(ExternalWalletResponse response) {
    LogService.instance.logInfo(
      'Razorpay external wallet: ${response.walletName}',
      tag: 'Razorpay',
    );
    _completer?.complete(RazorpayResult.externalWallet(response));
    _completer = null;
  }

  /// Open the Razorpay checkout for an order created server-side. Returns
  /// a [RazorpayResult] once the user finishes or dismisses the sheet.
  ///
  /// [amountInPaise] must match the order amount Razorpay was created with.
  Future<RazorpayResult> openCheckout({
    required String key,
    required String orderId,
    required int amountInPaise,
    String currency = 'INR',
    required String name,
    String? description,
    String? contact,
    String? email,
    String? color,
    Map<String, dynamic>? notes,
    Map<String, dynamic>? extra,
  }) {
    _attach();
    if (_completer != null && !_completer!.isCompleted) {
      return Future.error(StateError(
        'Razorpay checkout already in progress; await the prior call first.',
      ));
    }
    final completer = Completer<RazorpayResult>();
    _completer = completer;

    final options = <String, dynamic>{
      'key': key,
      'order_id': orderId,
      'amount': amountInPaise,
      'currency': currency,
      'name': name,
      if (description != null) 'description': description,
      'prefill': {
        if (contact != null && contact.isNotEmpty) 'contact': contact,
        if (email != null && email.isNotEmpty) 'email': email,
      },
      'theme': {'color': color ?? '#2E86DE'},
      if (notes != null) 'notes': notes,
      if (extra != null) ...extra,
    };

    try {
      _razorpay!.open(options);
    } catch (e, st) {
      LogService.instance.logError('Razorpay open() failed', tag: 'Razorpay', error: e, stackTrace: st);
      completer.completeError(e, st);
      _completer = null;
    }

    return completer.future;
  }

  /// Convenience: spin up a temporary service, run one checkout, dispose.
  /// Use this from one-shot screens where you don't keep a long-lived ref.
  static Future<RazorpayResult> launchOnce({
    required String key,
    required String orderId,
    required int amountInPaise,
    String currency = 'INR',
    required String name,
    String? description,
    String? contact,
    String? email,
    String? color,
    Map<String, dynamic>? notes,
    Map<String, dynamic>? extra,
  }) async {
    final svc = RazorpayService();
    try {
      return await svc.openCheckout(
        key: key,
        orderId: orderId,
        amountInPaise: amountInPaise,
        currency: currency,
        name: name,
        description: description,
        contact: contact,
        email: email,
        color: color,
        notes: notes,
        extra: extra,
      );
    } finally {
      // The plugin requires a small delay between open() and clear() for
      // Android lifecycle. Schedule disposal on the next event loop tick.
      Future.microtask(svc.dispose);
    }
  }

  void dispose() {
    _razorpay?.clear();
    _razorpay = null;
    if (_completer != null && !_completer!.isCompleted) {
      _completer!.completeError(
          StateError('RazorpayService disposed before checkout completed.'));
    }
    _completer = null;
  }
}
