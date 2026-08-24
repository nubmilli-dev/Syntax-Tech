<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    public function download(Request $request)
    {
        $path = $request->query('path');
        
        abort_if(!$path, 404);
        
        // Ensure the path does not traverse directories
        abort_if(str_contains($path, '..'), 403);
        
        // Ensure the path belongs to an allowed directory (e.g. printing_attachments)
        abort_if(!str_starts_with($path, 'printing_attachments/'), 403);
        
        abort_if(!Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }
}
