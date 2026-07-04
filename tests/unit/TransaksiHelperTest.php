<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class TransaksiHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('TransaksiHelper');
    }

    public function testCase1(): void
    {
        $total = 6299000;
        $this->assertSame(31495.0, (double)hitung_biaya_admin($total));
        $this->assertSame(0.0, (double)hitung_diskon_kupon($total, ''));
        $this->assertSame(0.0, (double)hitung_cashback($total));
    }

    public function testCase2(): void
    {
        $total = 13798000;
        $this->assertSame(68990.0, (double)hitung_biaya_admin($total));
        $this->assertSame(2069700.0, (double)hitung_diskon_kupon($total, 'HEMAT'));
        $this->assertSame(275960.0, (double)hitung_cashback($total)); // Note: 13.798.000 > 10jt, so 2% cashback.
    }

    public function testCase3(): void
    {
        $total = 32697000;
        $this->assertSame(245227.5, (double)hitung_biaya_admin($total));
        $this->assertSame(6539400.0, (double)hitung_diskon_kupon($total, 'SUPER'));
        $this->assertSame(653940.0, (double)hitung_cashback($total));
    }

    public function testCase4(): void
    {
        $total = 32697000;
        $this->assertSame(245227.5, (double)hitung_biaya_admin($total));
        $this->assertSame(0.0, (double)hitung_diskon_kupon($total, 'KODESALAH'));
        $this->assertSame(653940.0, (double)hitung_cashback($total));
    }

    public function testCase5(): void
    {
        $total = 54495000;
        $this->assertSame(408712.5, (double)hitung_biaya_admin($total));
        $this->assertSame(10899000.0, (double)hitung_diskon_kupon($total, 'SUPER'));
        $this->assertSame(1089900.0, (double)hitung_cashback($total));
    }
}
