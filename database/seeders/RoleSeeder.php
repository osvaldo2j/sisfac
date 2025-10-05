<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'ADMIN' => ['*'],
            'FISCAL' => [
                'documentos.emitir',
                'documentos.anular',
                'documentos.retificar',
                'saft.exportar',
            ],
            'CAIXA' => [
                'documentos.criar',
                'pagamentos.registar',
                'pos.sincronizar',
            ],
            'COMERCIAL' => [
                'documentos.criar',
                'clientes.criar',
                'proformas.criar',
                'clientes.ver',
            ],
            'AUDITOR' => [
                'documentos.extrato',
                'logs.consultar',
                'saft.exportar',
            ],
        ];

        foreach ($roles as $nome => $permissions) {
            Role::query()->updateOrCreate(
                ['nome' => $nome],
                ['descricao' => ucfirst(strtolower($nome)), 'permissions' => $permissions]
            );
        }
    }
}
