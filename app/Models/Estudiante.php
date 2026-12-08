<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Estudiante extends Model {
    protected $fillable = ['nombre','documento','fecha_nacimiento','acudiente','telefono','curso_id'];
    public function curso() { return $this->belongsTo(Curso::class); }
    public function notas() { return $this->hasMany(Nota::class); }
}
