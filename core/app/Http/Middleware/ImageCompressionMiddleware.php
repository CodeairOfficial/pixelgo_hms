<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\ImageOptimizer;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;

class ImageCompressionMiddleware
{
    /**
     * Image optimizer instance
     */
    protected $optimizer;

    /**
     * Routes that should have image compression
     */
    protected $compressibleRoutes = [
        'book.room.store',
        'book.room.update',
        'guest.info.store',
        'guest.info.update',
        'hotel.settings.update',
        'room.type.store',
        'room.type.update'
    ];

    /**
     * Image fields that should be compressed
     */
    protected $compressibleFields = [
        'id_proof_front',
        'id_proof_back',
        'cover_photo',
        'image',
        'images',
        'photo',
        'avatar',
        'profile_image'
    ];

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->optimizer = new ImageOptimizer();
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if this route should have image compression
        if ($this->shouldCompressImages($request)) {
            $this->compressRequestImages($request);
        }

        return $next($request);
    }

    /**
     * Check if the current route should have image compression
     *
     * @param Request $request
     * @return bool
     */
    protected function shouldCompressImages(Request $request): bool
    {
        $routeName = $request->route() ? $request->route()->getName() : '';
        
        // Check if route is in compressible routes
        if (in_array($routeName, $this->compressibleRoutes)) {
            return true;
        }

        // Check if request has any compressible image fields
        foreach ($this->compressibleFields as $field) {
            if ($request->hasFile($field)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compress images in the request
     *
     * @param Request $request
     */
    protected function compressRequestImages(Request $request): void
    {
        foreach ($this->compressibleFields as $field) {
            if ($request->hasFile($field)) {
                $files = $request->file($field);
                
                // Handle single file
                if ($files instanceof UploadedFile) {
                    $this->compressAndReplaceFile($request, $field, $files);
                }
                // Handle multiple files
                elseif (is_array($files)) {
                    foreach ($files as $index => $file) {
                        if ($file instanceof UploadedFile) {
                            $this->compressAndReplaceFile($request, $field . '.' . $index, $file);
                        }
                    }
                }
            }
        }
    }

    /**
     * Compress and replace a file in the request
     *
     * @param Request $request
     * @param string $fieldName
     * @param UploadedFile $file
     */
    protected function compressAndReplaceFile(Request $request, string $fieldName, UploadedFile $file): void
    {
        try {
            // Check if file is an image and needs optimization
            if (!$this->isImage($file) || !$this->optimizer->needsOptimization($file)) {
                return;
            }

            // Get compression options based on field type
            $options = $this->getCompressionOptions($fieldName);

            // Optimize the image
            $result = $this->optimizer->optimize($file, $options);

            if ($result['success']) {
                // Create a new temporary file with optimized data
                $tempPath = tempnam(sys_get_temp_dir(), 'optimized_');
                file_put_contents($tempPath, $result['data']);

                // Create new UploadedFile instance
                $optimizedFile = new UploadedFile(
                    $tempPath,
                    $file->getClientOriginalName(),
                    $file->getClientMimeType(),
                    null,
                    true // Mark as test file to avoid validation errors
                );

                // Replace the file in the request
                $this->replaceFileInRequest($request, $fieldName, $optimizedFile);

                // Log compression results
                Log::info('Image compressed via middleware', [
                    'field' => $fieldName,
                    'original_size' => $result['original_size'],
                    'optimized_size' => $result['optimized_size'],
                    'compression_ratio' => $result['compression_ratio'],
                    'quality' => $result['quality']
                ]);

                // Add compression info to request for later use
                $request->merge([
                    '_image_compression_' . str_replace('.', '_', $fieldName) => [
                        'original_size' => $result['original_size'],
                        'optimized_size' => $result['optimized_size'],
                        'compression_ratio' => $result['compression_ratio'],
                        'quality' => $result['quality']
                    ]
                ]);

            } else {
                Log::warning('Image compression failed in middleware', [
                    'field' => $fieldName,
                    'error' => $result['error']
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Image compression middleware error: ' . $e->getMessage(), [
                'field' => $fieldName,
                'file' => $file->getClientOriginalName()
            ]);
        }
    }

    /**
     * Replace file in request
     *
     * @param Request $request
     * @param string $fieldName
     * @param UploadedFile $file
     */
    protected function replaceFileInRequest(Request $request, string $fieldName, UploadedFile $file): void
    {
        // Get the files array
        $files = $request->files->all();
        
        // Set the new file using dot notation
        $keys = explode('.', $fieldName);
        $current = &$files;
        
        foreach ($keys as $key) {
            if (!isset($current[$key])) {
                $current[$key] = [];
            }
            if ($key === end($keys)) {
                $current[$key] = $file;
            } else {
                $current = &$current[$key];
            }
        }
        
        // Replace the files in the request
        $request->files->replace($files);
    }

    /**
     * Check if file is an image
     *
     * @param UploadedFile $file
     * @return bool
     */
    protected function isImage(UploadedFile $file): bool
    {
        $mimeType = $file->getMimeType();
        return strpos($mimeType, 'image/') === 0;
    }

    /**
     * Get compression options based on field type
     *
     * @param string $fieldName
     * @return array
     */
    protected function getCompressionOptions(string $fieldName): array
    {
        $baseOptions = [
            'quality' => 85,
            'max_size' => 2097152, // 2MB
        ];

        // Specific options for different field types
        if (strpos($fieldName, 'id_proof') !== false) {
            return array_merge($baseOptions, [
                'quality' => 85, // Higher quality for ID proofs
                'max_size' => 2097152, // 2MB
                'preserve_metadata' => true
            ]);
        }

        if (strpos($fieldName, 'cover_photo') !== false) {
            return array_merge($baseOptions, [
                'quality' => 80,
                'max_size' => 1048576, // 1MB for cover photos
                'resize' => ['width' => 1920, 'height' => 1080]
            ]);
        }

        if (in_array($fieldName, ['avatar', 'profile_image'])) {
            return array_merge($baseOptions, [
                'quality' => 80,
                'max_size' => 512000, // 500KB for avatars
                'resize' => ['width' => 400, 'height' => 400]
            ]);
        }

        return $baseOptions;
    }

    /**
     * Get compression statistics from request
     *
     * @param Request $request
     * @param string $fieldName
     * @return array|null
     */
    public static function getCompressionStats(Request $request, string $fieldName): ?array
    {
        $key = '_image_compression_' . str_replace('.', '_', $fieldName);
        return $request->get($key);
    }
}