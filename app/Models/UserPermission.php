<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserPermission extends Pivot
{
    // Define o nome da tabela pivô
    protected $table = 'user_permissions';

    // *** SOLUÇÃO DO ERRO ***
    // Informa ao Eloquent para NÃO procurar a coluna 'updated_at'
    public const UPDATED_AT = null; 

    // Opcional: Para clareza, você pode listar as colunas de timestamp
    // protected $dates = ['created_at'];

    // Se a tabela pivô também não tivesse 'created_at', você usaria:
    // public $timestamps = false;
}