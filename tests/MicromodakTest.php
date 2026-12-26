<?php
/**
 * Tests for MicroModak
 */

use PHPUnit\Framework\TestCase;
use Micromodak\Micromodak;

class MicromodakTest extends TestCase {
    private Micromodak $instance;

    protected function setUp(): void {
        $this->instance = new Micromodak(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Micromodak::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
