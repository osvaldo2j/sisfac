<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FiscalParameterSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('taxas_iva')->upsert([
            ['codigo' => 'NOR', 'percentual' => 14.00, 'descricao' => 'IVA Normal', 'padrao' => true],
            ['codigo' => 'RED', 'percentual' => 7.00, 'descricao' => 'IVA Reduzido', 'padrao' => false],
            ['codigo' => 'ISEN', 'percentual' => 0.00, 'descricao' => 'Isento', 'padrao' => false],
        ], ['codigo'], ['percentual', 'descricao', 'padrao']);

        DB::table('motivos_isencao')->upsert([
            ['codigo' => 'M01', 'descricao' => 'Exportacao de mercadorias', 'legislacao' => 'RJF Art. 14'],
            ['codigo' => 'M02', 'descricao' => 'Prestacao de servicos a organismos internacionais', 'legislacao' => 'RJF Art. 16'],
            ['codigo' => 'M99', 'descricao' => 'Outras isencoes autorizadas pela AGT', 'legislacao' => null],
        ], ['codigo'], ['descricao', 'legislacao']);
    }
}
