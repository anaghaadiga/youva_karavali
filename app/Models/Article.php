<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'file_path',
        'uploaded_date'
    ];

    protected $casts = [
        'uploaded_date' => 'datetime',
    ];

    /**
     * Get the user that owns the article.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the full file path for storage.
     */
    public function getFullFilePathAttribute()
    {
        return storage_path('app/public/' . $this->file_path);
    }

    /**
     * Get the file extension.
     */
    public function getFileExtensionAttribute()
    {
        return pathinfo($this->file_path, PATHINFO_EXTENSION);
    }

    /**
     * Check if the file is an image.
     */
    public function isImage()
    {
        $imageExtensions = ['jpg', 'jpeg', 'png'];
        return in_array(strtolower($this->file_extension), $imageExtensions);
    }

    /**
     * Check if the file is a PDF.
     */
    public function isPdf()
    {
        return strtolower($this->file_extension) === 'pdf';
    }

    /**
     * Get the formatted file size.
     */
    public function getFileSizeAttribute()
    {
        if (file_exists($this->full_file_path)) {
            $bytes = filesize($this->full_file_path);
            $units = ['B', 'KB', 'MB', 'GB'];
            
            for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
                $bytes /= 1024;
            }
            
            return round($bytes, 2) . ' ' . $units[$i];
        }
        
        return 'Unknown';
    }
}
