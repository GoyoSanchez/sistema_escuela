<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\PreguntaSeguridad;
use Illuminate\Validation\ValidationException;

class RespuestaSeguridadUsuario extends Model
{
    use HasFactory;

    // Especificamos la tabla asociada al modelo
    protected $table = 'respuestas_seguridad_usuarios';

    protected $primaryKey = 'id';

    // Desactivamos los timestamps, ya que la tabla no los incluye
    public $timestamps = false;

    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'usuario_cedula',
        'pregunta_id',
        'respuesta_hash',
        'orden',
    ];
    
    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(PreguntaSeguridad::class, 'pregunta_id', 'id');
    }

    protected static function booted()
    {
        static::creating(function ($registro) {
            $registro->validarCrear();
        });

        static::updating(function ($registro) {
            $registro->validarActualizar();
        });
    }

    /**
     * Validaciones al momento de crear
     */
    public function validarCrear()
    {
        if (!User::where('cedula', $this->usuario_cedula)->exists()) {
            throw ValidationException::withMessages([
                'usuario_cedula' => "No existe ningún usuario con la cédula ingresada.",
            ]);
        }

        if (!PreguntaSeguridad::where('id', $this->pregunta_id)->exists()) {
            throw ValidationException::withMessages([
                'pregunta_id' => "La pregunta de seguridad no existe.",
            ]);
        }

        // Evita que un usuario tenga registrada la misma pregunta más de una vez
        if (self::where('usuario_cedula', $this->usuario_cedula)
                ->where('pregunta_id', $this->pregunta_id)
                ->exists()) {
            throw ValidationException::withMessages([
                'pregunta_id' => "Esta pregunta ya ha sido asignada a este usuario.",
            ]);
        }
    }

    /**
     * Validaciones al actualizar
     */
    public function validarActualizar()
    {
        if (!User::where('cedula', $this->usuario_cedula)->exists()) {
            throw ValidationException::withMessages([
                'usuario_cedula' => "No existe ningún usuario con la cédula ingresada.",
            ]);
        }

        if (!PreguntaSeguridad::where('id', $this->pregunta_id)->exists()) {
            throw ValidationException::withMessages([
                'pregunta_id' => "La pregunta de seguridad no existe.",
            ]);
        }

        // Opcional: evitar duplicados en actualizaciones (excluyendo este mismo registro)
        if (self::where('usuario_cedula', $this->usuario_cedula)
                ->where('pregunta_id', $this->pregunta_id)
                ->where('id', '!=', $this->id)
                ->exists()) {
            throw ValidationException::withMessages([
                'pregunta_id' => "Esta pregunta ya ha sido asignada a este usuario.",
            ]);
        }
    }
}
