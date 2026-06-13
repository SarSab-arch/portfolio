<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
  protected $fillable = ['title', 'technologies', 'description', 'summary', 'image_url', 'github_link', 'is_active', 'order'];
    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('order');
    }
    
    // دالة مساعدة لجلب أول صورة
    public function getFirstImageAttribute()
    {
        $firstImage = $this->images()->first();
        if($firstImage) {
            return $firstImage->image_path;
        }
        return $this->image_url; // الرجوع للصورة القديمة
    }
}