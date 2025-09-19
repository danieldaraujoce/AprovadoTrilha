<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

    class RedacaoTema extends Model 
    { 
        use HasFactory; 
        
        protected $fillable = 
        [
            'titulo', 
            'descricao', 
            'textos_apoio', 
            'ativo'
        ]; 

}