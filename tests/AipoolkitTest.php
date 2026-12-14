<?php
/**
 * Tests for AIPoolKit
 */

use PHPUnit\Framework\TestCase;
use Aipoolkit\Aipoolkit;

class AipoolkitTest extends TestCase {
    private Aipoolkit $instance;

    protected function setUp(): void {
        $this->instance = new Aipoolkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Aipoolkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
