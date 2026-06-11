<?php

namespace App\Services\Attachment;

use App\Models\Article;
use Illuminate\Http\UploadedFile;
use App\Models\Attachment; 

class CommandService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handleUpload(Article $article, UploadedFile $file)
    {
        // 1. تخزين الملف فعلياً على الـ disk (مثلاً مجلد attachments داخل الـ public disk)
        $path = $file->store('attachments', 'public');

        // 2. حفظ السجل في قاعدة البيانات وربطه بالمقال
        return $article->attachments()->create([
        'file_name' => $file->getClientOriginalName(), // 👈 الاسم الأصلي: document.jpg
        'file_path' => $path,  
        'attachable_id' => $article->id,
        'attachable_type' => Article::class,                        // 👈 المسار: attachments/hash_name.jpg
        ]);
    }
}
