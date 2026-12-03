<?php

namespace App\Models;

use App\Support\PublicImageStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;

    // Nome explícito da tabela no banco de dados
    protected $table = 'tbl_cliente';

    // Chave primária personalizada
    protected $primaryKey = 'id_cliente';

    // Define os nomes personalizados das colunas de data/timestamp
    const CREATED_AT = 'data_criacao_cliente';
    const UPDATED_AT = 'data_atualizacao_cliente';

    // Campos que podem ser preenchidos em massa (Mass Assignment)
    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'telefone_cliente',
        'senha_cliente',
        'foto_cliente',
        'status_cliente',
    ];

    // Oculta a senha ao converter o modelo para Array ou JSON
    protected $hidden = [
        'senha_cliente',
    ];

    // INFORMA AO SISTEMA DA AUTENTICAÇÃO QUE O CAMPO DE SENHA É 'SENHA_CLIENTE' E NÃO O PADRÃO 'PASSWORD'
    public function getAuthPasswordName(): string{
        return 'senha_cliente';
    }

    public function getAuthPassword(){
        return $this->senha_cliente;
    }


    protected function casts(): array
    {
        return [
            'senha_cliente' => 'hashed',
        ];
    }

    public function photoUrl(): string
    {
        return PublicImageStorage::url($this->foto_cliente);
    }

    public function depoimentos()
{
    return $this->hasMany(
        Depoimento::class,
        'id_cliente',
        'id_cliente'
    );
}

    public function orcamentos()
{
    return $this->hasMany(
        Orcamento::class,
        'id_cliente',
        'id_cliente'
    );
}

public function agendamentos(){
    return $this->hasMany(Agendamento::class,'id_cliente','id_cliente');
}

public function favoritos(): HasMany
{
    return $this->hasMany(Favoritos::class, 'id_cliente', 'id_cliente');
}
}
