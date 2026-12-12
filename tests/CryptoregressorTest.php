<?php
/**
 * Tests for CryptoRegressor
 */

use PHPUnit\Framework\TestCase;
use Cryptoregressor\Cryptoregressor;

class CryptoregressorTest extends TestCase {
    private Cryptoregressor $instance;

    protected function setUp(): void {
        $this->instance = new Cryptoregressor(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptoregressor::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
