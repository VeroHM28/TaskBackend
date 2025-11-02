<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Task extends Model
{
    use HasFactory;

    /**
     * Los valores que se pueden agregar de manera masiva
     */

    protected $fillable = [
        'title',
        'description',
        'status',
        'user_id',
    ];

    /**
     * Los valores posibles para el estatus de una tarea
     */

    public const STATUS_POR_INICIAR = 'por_iniciar';
    public const STATUS_EN_PROGRESO = 'en_progreso';
    public const STATUS_COMPLETADA = 'completada';


    /**
     * Relación: una tarea pertenece a un usuario
     */

    public function user(){
        return $this->belogsTo(User::class);
    }

    public function isCompleted(): boo{
        return $this-> status === self:: STATUS_COMPLETADA;
    }

    /**
     * Alcance para filtrar tareas por usuario
     */

    public function scopeOfUser($query, $userId){
        return $query-> where('user_id', $userId);
    }
    
    
}
