<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UploadTestController extends Controller
{
    /**
     * Show test upload form
     */
    public function show()
    {
        return view('admin.test-upload');
    }

    /**
     * Test upload - direct approach
     */
    public function test(Request $request)
    {
        $request->validate([
            'test_image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        try {
            $file = $request->file('test_image');

            // Get file info
            $info = [
                'name' => $file->getClientOriginalName(),
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension(),
                'is_valid' => $file->isValid(),
            ];

            Log::info('Test upload started', $info);

            // Generate filename
            $filename = time() . '_test_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $storagePath = storage_path('app/public/books');

            Log::info('Storage path: ' . $storagePath);
            Log::info('Target file: ' . $storagePath . '/' . $filename);

            // Ensure directory exists
            if (!is_dir($storagePath)) {
                mkdir($storagePath, 0755, true);
            }

            // Move file
            $file->move($storagePath, $filename);

            // Check if file exists
            $fullPath = $storagePath . '/' . $filename;
            if (file_exists($fullPath)) {
                $fileSize = filesize($fullPath);
                Log::info('✓ File uploaded successfully', [
                    'file' => $filename,
                    'size' => $fileSize,
                    'path' => $fullPath,
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => '✓ Gambar berhasil diupload!',
                    'file_info' => $info,
                    'saved_as' => $filename,
                    'saved_path' => $fullPath,
                    'access_url' => url('storage/books/' . $filename),
                    'file_size' => $fileSize . ' bytes',
                ], 200);
            } else {
                Log::error('✗ File not found after move', ['filename' => $filename]);
                return response()->json([
                    'status' => 'error',
                    'message' => '✗ File tidak tersimpan (file not found)',
                    'attempted_path' => $fullPath,
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Upload test error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => '✗ Error: ' . $e->getMessage(),
                'line' => $e->getLine(),
            ], 400);
        }
    }

    /**
     * Check logs
     */
    public function logs()
    {
        $logFile = storage_path('logs/laravel.log');
        
        if (!file_exists($logFile)) {
            return "Log file not found";
        }

        $logs = file_get_contents($logFile);
        $lines = array_slice(explode("\n", $logs), -100); // Last 100 lines

        return '<pre style="font-size: 11px; overflow: auto; height: 600px;">' . 
               htmlspecialchars(implode("\n", $lines)) . 
               '</pre>';
    }
}

