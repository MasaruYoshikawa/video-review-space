<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateDemoAudioPreview;
use App\Jobs\GenerateVideoPreview;
use App\Models\Demo;
use App\Models\Song;
use App\Services\UploadPolicyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoUploadController extends Controller
{
    private const MULTIPART_THRESHOLD_BYTES = 104857600; // 100 MB
    private const MULTIPART_PART_SIZE_BYTES = 16777216;  // 16 MB
    private const LOCAL_CHUNK_SIZE_BYTES = 5242880;      // 5 MB (safely under 20MB php.ini & 28.6MB IIS defaults)

    public function __construct(private readonly UploadPolicyService $policy) {}

    /**
     * Issue a presigned PUT URL / S3 multipart upload URLs, or initialize local chunked upload.
     */
    public function presign(Request $request, Song $song): JsonResponse
    {
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $validated = $request->validate([
            'filename' => ['required', 'string', 'max:255'],
            'size_bytes' => ['required', 'integer', 'min:1'],
            'content_type' => ['nullable', 'string', 'max:120'],
        ]);

        $extension = strtolower(pathinfo($validated['filename'], PATHINFO_EXTENSION));
        $error = $this->policy->validateUpload(Auth::user(), (int) $validated['size_bytes'], $extension);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        $diskName = (string) config('filesystems.uploads_disk', 'local');
        $key = "demos/{$song->id}/" . Str::uuid() . ($extension ? ".{$extension}" : '');

        if (! in_array($diskName, ['s3', 'r2'], true)) {
            $uploadId = (string) Str::uuid();

            return response()->json([
                'mode' => 'local-chunked',
                'disk' => $diskName,
                'storage_key' => $key,
                'upload_id' => $uploadId,
                'chunk_size' => self::LOCAL_CHUNK_SIZE_BYTES,
                'chunk_url' => route('demos.chunk', $song->id),
            ]);
        }

        $contentType = $validated['content_type'] ?: 'application/octet-stream';
        $sizeBytes = (int) $validated['size_bytes'];
        $disk = Storage::disk($diskName);

        if ($sizeBytes > self::MULTIPART_THRESHOLD_BYTES && method_exists($disk, 'getClient')) {
            $client = $disk->getClient();
            $bucket = (string) config("filesystems.disks.{$diskName}.bucket");

            $createResult = $client->createMultipartUpload([
                'Bucket' => $bucket,
                'Key' => $key,
                'ContentType' => $contentType,
            ]);
            $uploadId = $createResult['UploadId'];
            $partCount = (int) ceil($sizeBytes / self::MULTIPART_PART_SIZE_BYTES);
            $parts = [];

            for ($partNumber = 1; $partNumber <= $partCount; $partNumber++) {
                $cmd = $client->getCommand('UploadPart', [
                    'Bucket' => $bucket,
                    'Key' => $key,
                    'UploadId' => $uploadId,
                    'PartNumber' => $partNumber,
                ]);
                $presigned = $client->createPresignedRequest($cmd, '+30 minutes');
                $parts[] = [
                    'part_number' => $partNumber,
                    'url' => (string) $presigned->getUri(),
                ];
            }

            return response()->json([
                'mode' => 'multipart',
                'disk' => $diskName,
                'storage_key' => $key,
                'upload_id' => $uploadId,
                'part_size' => self::MULTIPART_PART_SIZE_BYTES,
                'parts' => $parts,
            ]);
        }

        ['url' => $uploadUrl, 'headers' => $headers] = $disk->temporaryUploadUrl(
            $key,
            now()->addMinutes(30),
            ['ContentType' => $contentType]
        );

        return response()->json([
            'mode' => 'put',
            'disk' => $diskName,
            'storage_key' => $key,
            'url' => $uploadUrl,
            'headers' => $headers,
        ]);
    }

    /**
     * Store a single chunk for local disk uploads so large videos bypass php.ini / IIS single-request limits.
     */
    public function chunk(Request $request, Song $song): JsonResponse
    {
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $validated = $request->validate([
            'upload_id' => ['required', 'uuid'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'chunk' => ['required', 'file', 'max:10240'],
        ]);

        $chunkPath = "chunks/{$song->id}/{$validated['upload_id']}/{$validated['chunk_index']}.part";
        $stream = fopen($request->file('chunk')->getRealPath(), 'rb');
        Storage::disk('local')->put($chunkPath, $stream);
        if (is_resource($stream)) {
            fclose($stream);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Finalize a local-chunked or direct-to-cloud upload, create the Cut record, and dispatch preview generation.
     */
    public function complete(Request $request, Song $song): JsonResponse
    {
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $validated = $request->validate([
            'demo_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'storage_key' => ['required', 'string', 'max:500'],
            'storage_disk' => ['required', 'string', 'in:local,s3,r2'],
            'mime_type' => ['nullable', 'string', 'max:120'],
            'file_size_bytes' => ['required', 'integer', 'min:1'],
            'upload_id' => ['nullable', 'string', 'max:255'],
            'total_chunks' => ['nullable', 'integer', 'min:1'],
            'parts' => ['nullable', 'array'],
            'parts.*.PartNumber' => ['required_with:parts', 'integer', 'min:1'],
            'parts.*.ETag' => ['required_with:parts', 'string'],
        ]);

        $expectedPrefix = "demos/{$song->id}/";
        abort_unless(str_starts_with($validated['storage_key'], $expectedPrefix), 422);

        $extension = strtolower(pathinfo($validated['storage_key'], PATHINFO_EXTENSION));
        $error = $this->policy->validateUpload(Auth::user(), (int) $validated['file_size_bytes'], $extension);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        $diskName = $validated['storage_disk'];
        $disk = Storage::disk($diskName);

        if ($diskName === 'local' && ! empty($validated['upload_id']) && ! empty($validated['total_chunks'])) {
            $this->assembleLocalChunks(
                $song->id,
                $validated['upload_id'],
                (int) $validated['total_chunks'],
                $validated['storage_key']
            );
        } elseif (! empty($validated['upload_id']) && ! empty($validated['parts']) && method_exists($disk, 'getClient')) {
            $disk->getClient()->completeMultipartUpload([
                'Bucket' => (string) config("filesystems.disks.{$diskName}.bucket"),
                'Key' => $validated['storage_key'],
                'UploadId' => $validated['upload_id'],
                'MultipartUpload' => ['Parts' => $validated['parts']],
            ]);
        }

        abort_unless($disk->exists($validated['storage_key']), 422, 'Uploaded object not found in storage.');

        $actualSizeBytes = (int) $disk->size($validated['storage_key']);
        $actualSizeError = $this->policy->validateUpload(Auth::user(), $actualSizeBytes, $extension);
        if ($actualSizeError !== null) {
            $disk->delete($validated['storage_key']);

            return response()->json(['message' => $actualSizeError], 422);
        }

        $isVideo = $this->policy->isVideoExtension($extension);

        $demo = Demo::create([
            'demo_name' => $validated['demo_name'],
            'description' => $validated['description'] ?? null,
            'song_id' => $song->id,
            'user_id' => Auth::id(),
            'file_name' => $validated['storage_key'],
            'storage_disk' => $diskName,
            'mime_type' => $validated['mime_type'] ?? null,
            'file_size_bytes' => $actualSizeBytes,
            'transcode_status' => $isVideo ? 'pending' : 'ready',
        ]);

        if ($isVideo) {
            GenerateVideoPreview::dispatch($demo->id);
        } else {
            GenerateDemoAudioPreview::dispatch($demo->id);
        }

        return response()->json([
            'demo_id' => $demo->id,
            'redirect_url' => route('songs.edit', $song->id),
        ], 201);
    }

    private function assembleLocalChunks(int $songId, string $uploadId, int $totalChunks, string $targetKey): void
    {
        $localDisk = Storage::disk('local');
        $targetFullPath = $localDisk->path($targetKey);
        $targetDir = dirname($targetFullPath);

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $out = fopen($targetFullPath, 'wb');
        if (! $out) {
            abort(500, 'Unable to open target video file for writing.');
        }

        $chunkDir = "chunks/{$songId}/{$uploadId}";

        try {
            for ($i = 0; $i < $totalChunks; $i++) {
                $chunkKey = "{$chunkDir}/{$i}.part";
                abort_unless($localDisk->exists($chunkKey), 422, "Missing upload chunk {$i}.");

                $in = $localDisk->readStream($chunkKey);
                if (! is_resource($in)) {
                    abort(500, "Failed to read chunk {$i}.");
                }
                stream_copy_to_stream($in, $out);
                fclose($in);
            }
        } finally {
            fclose($out);
            $localDisk->deleteDirectory($chunkDir);
        }
    }
}
