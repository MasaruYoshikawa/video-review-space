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

    public function __construct(private readonly UploadPolicyService $policy) {}

    /**
     * Issue a presigned PUT URL (or S3/R2 multipart upload URLs) for direct browser upload.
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
        if (! in_array($diskName, ['s3', 'r2'], true)) {
            return response()->json([
                'mode' => 'local',
                'disk' => $diskName,
            ]);
        }

        $key = "demos/{$song->id}/" . Str::uuid() . ($extension ? ".{$extension}" : '');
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
     * Finalize a direct-to-cloud upload, create the Cut/Demo record, and dispatch preview generation.
     */
    public function complete(Request $request, Song $song): JsonResponse
    {
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $validated = $request->validate([
            'demo_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'storage_key' => ['required', 'string', 'max:500'],
            'storage_disk' => ['required', 'string', 'in:s3,r2'],
            'mime_type' => ['nullable', 'string', 'max:120'],
            'file_size_bytes' => ['required', 'integer', 'min:1'],
            'upload_id' => ['nullable', 'string', 'max:255'],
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

        if (! empty($validated['upload_id']) && ! empty($validated['parts']) && method_exists($disk, 'getClient')) {
            $disk->getClient()->completeMultipartUpload([
                'Bucket' => (string) config("filesystems.disks.{$diskName}.bucket"),
                'Key' => $validated['storage_key'],
                'UploadId' => $validated['upload_id'],
                'MultipartUpload' => ['Parts' => $validated['parts']],
            ]);
        }

        abort_unless($disk->exists($validated['storage_key']), 422, 'Uploaded object not found in storage.');

        $isVideo = $this->policy->isVideoExtension($extension);

        $demo = Demo::create([
            'demo_name' => $validated['demo_name'],
            'description' => $validated['description'] ?? null,
            'song_id' => $song->id,
            'user_id' => Auth::id(),
            'file_name' => $validated['storage_key'],
            'storage_disk' => $diskName,
            'mime_type' => $validated['mime_type'] ?? null,
            'file_size_bytes' => (int) $validated['file_size_bytes'],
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
}
