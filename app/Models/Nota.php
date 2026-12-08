<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Nota extends Model {
    protected $fillable = ['estudiante_id','materia_id','periodo','valor'];
    public function estudiante() { return $this->belongsTo(Estudiante::class); }
    public function materia() { return $this->belongsTo(Materia::class); }
}
