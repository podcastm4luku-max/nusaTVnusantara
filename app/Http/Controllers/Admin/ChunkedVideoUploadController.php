<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ChunkedVideoUploadController extends Controller
{
    private const MAX_FILE_BYTES = 1073741824; // 1 GB (1024 * 1024 * 1024)

    private const ALLOWED_EXTENSIONS = ['mp4', 'webm', 'mov', 'mkv', 'ogv', 'm4v', 'mp3', 'wav', 'm4a', 'aac', 'ogg'];

    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'chunk' => ['required', 'file'],
            'upload_id' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9_-]+$/'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:2048'],
            'file_name' => ['required', 'string', 'max:255'],
            'file_size' => ['required', 'integer', 'min:1', 'max:' . self::MAX_FILE_BYTES],
            'directory' => ['nullable', 'string', 'in:news-videos,videos,playout-media'],
        ]);

        $originalName = (string) $request->input('file_name');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return response()->json([
                'ok' => false,
                'message' => 'Format file tidak didukung. Gunakan video (MP4, WebM, MOV, MKV, OGV) atau audio (MP3, WAV, M4A, AAC, OGG).',
            ], 422);
        }

        $uploadId = (string) $request->input('upload_id');
        $chunkIndex = $request->integer('chunk_index');
        $totalChunks = $request->integer('total_chunks');
        $targetDir = (string) ($request->input('directory') ?: 'news-videos');

        $tmpDir = storage_path('app/chunk-tmp');
        File::ensureDirectoryExists($tmpDir);

        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . $uploadId . '.part';

        // Reset partial file if starting at chunk 0
        $writeMode = $chunkIndex === 0 ? 'wb' : 'ab';
        $in = fopen($request->file('chunk')->getRealPath(), 'rb');
        $out = fopen($tmpFile, $writeMode);

        if (! $in || ! $out) {
            if ($in) {
                fclose($in);
            }
            if ($out) {
                fclose($out);
            }
            return response()->json([
                'ok' => false,
                'message' => 'Gagal menulis potongan video ke penyimpanan sementara.',
            ], 500);
        }

        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);

        if (filesize($tmpFile) > self::MAX_FILE_BYTES) {
            @unlink($tmpFile);
            return response()->json([
                'ok' => false,
                'message' => 'Ukuran video melebihi batas maksimal 1 GB.',
            ], 422);
        }

        if ($chunkIndex + 1 < $totalChunks) {
            return response()->json([
                'ok' => true,
                'done' => false,
                'chunk_index' => $chunkIndex,
            ]);
        }

        // Final chunk received: move cleanly into public storage
        $publicDir = storage_path('app/public/' . $targetDir);
        File::ensureDirectoryExists($publicDir);

        $baseSlug = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $baseSlug = $baseSlug !== '' ? Str::limit($baseSlug, 80, '') : 'video-berita';
        $finalFileName = time() . '_' . Str::random(6) . '_' . $baseSlug . '.' . $extension;
        $finalAbsolutePath = $publicDir . DIRECTORY_SEPARATOR . $finalFileName;

        File::move($tmpFile, $finalAbsolutePath);

        // If public/storage is a real directory instead of a symlink (common on Windows / cPanel),
        // mirror the uploaded video so /storage/... serves it immediately without 404.
        $publicStorageRoot = public_path('storage');
        $appStoragePublic = storage_path('app/public');
        if (is_dir($publicStorageRoot) && realpath($publicStorageRoot) !== realpath($appStoragePublic)) {
            $mirrorDir = $publicStorageRoot . DIRECTORY_SEPARATOR . $targetDir;
            File::ensureDirectoryExists($mirrorDir);
            File::copy($finalAbsolutePath, $mirrorDir . DIRECTORY_SEPARATOR . $finalFileName);
        }

        $relativePath = $targetDir . '/' . $finalFileName;

        return response()->json([
            'ok' => true,
            'done' => true,
            'path' => $relativePath,
            'url' => '/storage/' . $relativePath,
            'filename' => $originalName,
            'size' => filesize($finalAbsolutePath),
        ]);
    }
}
