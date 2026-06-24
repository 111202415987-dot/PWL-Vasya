<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class DiskonHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('DiskonHelper');
    }

    public function testScenarioA(): void
    {
        $total = 6299000;
        $this->assertSame(0.0, (double)hitung_diskon($total));
        $this->assertSame(0, get_diskon_persen($total));
    }

    public function testScenarioB(): void
    {
        $total = 13798000;
        $this->assertSame(689900.0, (double)hitung_diskon($total));
        $this->assertSame(5, get_diskon_persen($total));
    }

    public function testScenarioC(): void
    {
        $total = 32697000;
        $this->assertSame(3269700.0, (double)hitung_diskon($total));
        $this->assertSame(10, get_diskon_persen($total));
    }

    public function testScenarioD(): void
    {
        $total = 54495000;
        $this->assertSame(8174250.0, (double)hitung_diskon($total));
        $this->assertSame(15, get_diskon_persen($total));
    }
}
