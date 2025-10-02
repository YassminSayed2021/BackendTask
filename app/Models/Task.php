<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Task extends Model
{
        use HasFactory;

 protected $fillable = ['title', 'description', 'category_id', 'priority', 'completed', 'image_url'];

     public function category()
    {
        return $this->belongsTo(Category::class);
    }

        protected static function booted()
{
    static::created(function ($task) {
        if (!$task->image_url) {
            $task->image_url = "https://picsum.photos/seed/task{$task->id}/400/300";
            $task->save(); 
        }
    });
}


}
