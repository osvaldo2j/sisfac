<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\SaftService;
use Tests\TestCase;

class SaftServiceTest extends TestCase
{
    private SaftService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new SaftService();
    }

    public function test_validar_retorna_true_para_xml_com_raiz_saftao(): void
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><SAFTAO></SAFTAO>';

        $this->assertTrue($this->service->validar($xml));
    }

    public function test_validar_retorna_false_para_xml_invalido(): void
    {
        $xml = '<invalid></invalid>';

        $this->assertFalse($this->service->validar($xml));
    }
}
