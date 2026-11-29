<?php

namespace Tests\Unit\Models;

use App\Models\Gateway;
use App\Models\GatewayCurrency;
use App\Models\OwnerPaymentGateway;
use Tests\TestCase;

class GatewayEncryptionTest extends TestCase
{
    public function test_gateway_parameters_encrypt_at_rest_and_decrypt_on_read(): void
    {
        $gateway = new Gateway();
        $gateway->gateway_parameters = (object) ['api_key' => (object) ['value' => 'test-key-123']];

        // At rest (raw attribute) it is an encrypted payload, never the plaintext.
        $raw = $gateway->getAttributes()['gateway_parameters'];
        $this->assertStringStartsWith('eyJ', $raw);
        $this->assertStringNotContainsString('test-key-123', $raw);

        // On read it comes back as the same object shape the old `object` cast gave.
        $this->assertEquals('test-key-123', $gateway->gateway_parameters->api_key->value);
    }

    public function test_gateway_currency_parameter_encrypts_string_and_json_decode_still_works(): void
    {
        $currency = new GatewayCurrency();
        $currency->gateway_parameter = '{"api_key":"test-key-123"}';

        $raw = $currency->getAttributes()['gateway_parameter'];
        $this->assertStringStartsWith('eyJ', $raw);
        $this->assertStringNotContainsString('test-key-123', $raw);

        // Every Gateway/* ProcessController does json_decode(...) on this attribute.
        $this->assertSame('test-key-123', json_decode($currency->gateway_parameter)->api_key);
    }

    public function test_owner_payment_gateway_credentials_stay_encrypted_array(): void
    {
        $gateway = new OwnerPaymentGateway();
        $gateway->credentials = ['key_id' => 'test-key-123'];

        $raw = $gateway->getAttributes()['credentials'];
        $this->assertStringStartsWith('eyJ', $raw);
        $this->assertStringNotContainsString('test-key-123', $raw);
        $this->assertSame(['key_id' => 'test-key-123'], $gateway->credentials);
    }
}
