<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\Attachment\CommandService;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function upload(Request $request, Article $article, CommandService $commandService)
    {
        
        if ($request->user()->role !== 'writer') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'file' => 'required|file|max:2048', // الحد الأقصى 2 ميجا مثلاً
        ]);

        $attachment = $commandService->handleUpload($article, $request->file('file'));
        // 4. إرجاع الرد بـ 201 حسب المتطلبات
        return response()->json([
            'message' => 'Attachment uploaded successfully',
            'data' => $attachment
        ], 201);
    }
}