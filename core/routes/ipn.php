<?php

use Illuminate\Support\Facades\Route;

Route::post('stripe', '\\App\\Http\\Controllers\\Gateway\\Stripe\\ProcessController@ipn')->name('Stripe');
Route::post('stripe-js', '\\App\\Http\\Controllers\\Gateway\\StripeJs\\ProcessController@ipn')->name('StripeJs');
Route::post('stripe-v3', '\\App\\Http\\Controllers\\Gateway\\StripeV3\\ProcessController@ipn')->name('StripeV3');
Route::post('skrill', '\\App\\Http\\Controllers\\Gateway\\Skrill\\ProcessController@ipn')->name('Skrill');
Route::post('paytm', '\\App\\Http\\Controllers\\Gateway\\Paytm\\ProcessController@ipn')->name('Paytm');
Route::post('payeer', '\\App\\Http\\Controllers\\Gateway\\Payeer\\ProcessController@ipn')->name('Payeer');
Route::post('paystack', '\\App\\Http\\Controllers\\Gateway\\Paystack\\ProcessController@ipn')->name('Paystack');
Route::get('flutterwave/{trx}/{type}', '\\App\\Http\\Controllers\\Gateway\\Flutterwave\\ProcessController@ipn')->name('Flutterwave');
Route::post('razorpay', '\\App\\Http\\Controllers\\Gateway\\Razorpay\\ProcessController@ipn')->name('Razorpay');
Route::post('instamojo', '\\App\\Http\\Controllers\\Gateway\\Instamojo\\ProcessController@ipn')->name('Instamojo');
Route::get('blockchain', '\\App\\Http\\Controllers\\Gateway\\Blockchain\\ProcessController@ipn')->name('Blockchain');
Route::post('coinpayments', '\\App\\Http\\Controllers\\Gateway\\Coinpayments\\ProcessController@ipn')->name('Coinpayments');
Route::post('coinpayments-fiat', '\\App\\Http\\Controllers\\Gateway\\CoinpaymentsFiat\\ProcessController@ipn')->name('CoinpaymentsFiat');
Route::post('coingate', '\\App\\Http\\Controllers\\Gateway\\Coingate\\ProcessController@ipn')->name('Coingate');
Route::post('coinbase-commerce', '\\App\\Http\\Controllers\\Gateway\\CoinbaseCommerce\\ProcessController@ipn')->name('CoinbaseCommerce');
Route::get('mollie', '\\App\\Http\\Controllers\\Gateway\\Mollie\\ProcessController@ipn')->name('Mollie');
Route::post('cashmaal', '\\App\\Http\\Controllers\\Gateway\\Cashmaal\\ProcessController@ipn')->name('Cashmaal');
Route::post('mercado-pago', '\\App\\Http\\Controllers\\Gateway\\MercadoPago\\ProcessController@ipn')->name('MercadoPago');
Route::post('authorize', '\\App\\Http\\Controllers\\Gateway\\Authorize\\ProcessController@ipn')->name('Authorize');
Route::get('nmi', '\\App\\Http\\Controllers\\Gateway\\NMI\\ProcessController@ipn')->name('NMI');
Route::any('btc-pay', '\\App\\Http\\Controllers\\Gateway\\BTCPay\\ProcessController@ipn')->name('BTCPay');
Route::post('now-payments-hosted', '\\App\\Http\\Controllers\\Gateway\\NowPaymentsHosted\\ProcessController@ipn')->name('NowPaymentsHosted');
Route::post('now-payments-checkout', '\\App\\Http\\Controllers\\Gateway\\NowPaymentsCheckout\\ProcessController@ipn')->name('NowPaymentsCheckout');
Route::post('2checkout', '\\App\\Http\\Controllers\\Gateway\\TwoCheckout\\ProcessController@ipn')->name('TwoCheckout');
Route::any('checkout', '\\App\\Http\\Controllers\\Gateway\\Checkout\\ProcessController@ipn')->name('Checkout');
Route::post('sslcommerz', '\\App\\Http\\Controllers\\Gateway\\SslCommerz\\ProcessController@ipn')->name('SslCommerz');
Route::post('aamarpay', '\\App\\Http\\Controllers\\Gateway\\Aamarpay\\ProcessController@ipn')->name('Aamarpay');
Route::get('binance', '\\App\\Http\\Controllers\\Gateway\\Binance\\ProcessController@ipn')->name('Binance');

