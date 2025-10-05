<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Certificado;
use App\Models\Estabelecimento;
use App\Models\Serie;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EstabelecimentoSeeder extends Seeder
{
    public function run(): void
    {
        $certificado = Certificado::query()->updateOrCreate(
            ['numero_serie' => 'AGT-DEMO-001'],
            [
                'nome' => 'Certificado Fiscal Demo',
                'emissor' => 'AGT Sandbox',
                'valido_de' => Carbon::now()->startOfYear(),
                'valido_ate' => Carbon::now()->addYears(2),
                'algoritmo' => 'RSA-2048',
                'armazenamento' => 'HSM',
                'metadados' => ['ambiente' => 'HOMOLOG'],
            ]
        );

        $estabelecimento = Estabelecimento::query()->updateOrCreate(
            ['nif' => '500000000'],
            [
                'nome' => 'Loja Central',
                'morada' => 'Luanda',
                'timezone' => 'Africa/Luanda',
                'estado_operacional' => 'ATIVO',
            ]
        );

        $series = [
            ['codigo' => 'A', 'tipo_documento' => 'FACTURA'],
            ['codigo' => 'AR', 'tipo_documento' => 'FACTURA_RECIBO'],
            ['codigo' => 'P', 'tipo_documento' => 'PROFORMA'],
            ['codigo' => 'NC', 'tipo_documento' => 'NOTA_CREDITO'],
            ['codigo' => 'ND', 'tipo_documento' => 'NOTA_DEBITO'],
            ['codigo' => 'R', 'tipo_documento' => 'RECIBO'],
        ];

        foreach ($series as $serie) {
            Serie::query()->updateOrCreate(
                [
                    'codigo' => $serie['codigo'],
                    'ano' => now()->year,
                    'estabelecimento_id' => $estabelecimento->id,
                    'tipo_documento' => $serie['tipo_documento'],
                ],
                [
                    'prox_numero' => 1,
                    'fechado_dia' => false,
                    'hash_ultimo' => null,
                    'certificado_id' => $certificado->id,
                ]
            );
        }
    }
}
