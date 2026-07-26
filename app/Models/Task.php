<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory; // ← (سنشرحه الحق ًا) يفعّل ربط النموذج بمصنع البيانات الوهمية

    protected $fillable = ['title', 'description', 'is_completed'];
}
