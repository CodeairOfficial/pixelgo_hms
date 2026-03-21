<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Exception;

class ImageOptimizer
{
    /**
     * Image manager instance
     */
    protected $manager;

    /**
     * Default compression quality (80-85% for lossless quality)
     */
    protected $defaultQuality = 85;

    /**
     * Maximum file size in bytes (2MB)
     */
    protected $maxFileSize = 2097152; // 2MB in bytes

    /**
     * Supported image formats
     */
    protected $supportedFormats = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Optimize image with automatic compression
     *
     * @param UploadedFile $file
     * @param array $options
     * @return array
     */
    public function optimize(UploadedFile $file, array $options = []): array
    {
        try {
            // Validate file
            $this->validateFile($file);

            // Get optimization options
            $quality = $options['quality'] ?? $this->defaultQuality;
            $maxSize = $options['max_size'] ?? $this->maxFileSize;
            $format = $options['format'] ?? null;
            $resize = $options['resize'] ?? null;

            // Read the image
            $image = $this->manager->read($file->getPathname());
            
            // Get original file info
            $originalSize = $file->getSize();
            $originalFormat = strtolower($file->getClientOriginalExtension());

            // Determine target format
            $targetFormat = $format ?? $this->getBestFormat($originalFormat, $originalSize);

            // Resize if specified
            if ($resize) {
                $image = $this->resizeImage($image, $resize);
            }

            // Apply progressive compression if needed
            $optimizedData = $this->compressImage($image, $targetFormat, $quality, $maxSize);

            // Calculate compression ratio
            $compressionRatio = round((1 - ($optimizedData['size'] / $originalSize)) * 100, 2);

            return [
                'success' => true,
                'data' => $optimizedData['data'],
                'format' => $targetFormat,
                'original_size' => $originalSize,
                'optimized_size' => $optimizedData['size'],
                'compression_ratio' => $compressionRatio,
                'quality' => $optimizedData['quality'],
                'filename' => $this->generateOptimizedFilename($file->getClientOriginalName(), $targetFormat)
            ];

        } catch (Exception $e) {
            Log::error('Image optimization failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'original_size' => $file->getSize()
            ];
        }
    }

    /**
     * Compress image with progressive quality reduction
     *
     * @param mixed $image
     * @param string $format
     * @param int $initialQuality
     * @param int $maxSize
     * @return array
     */
    protected function compressImage($image, string $format, int $initialQuality, int $maxSize): array
    {
        $quality = $initialQuality;
        $minQuality = 60; // Minimum quality to maintain visual integrity
        
        do {
            // Encode image with current quality
            $encoded = $this->encodeImage($image, $format, $quality);
            $size = strlen($encoded);
            
            // If size is acceptable, return
            if ($size <= $maxSize || $quality <= $minQuality) {
                return [
                    'data' => $encoded,
                    'size' => $size,
                    'quality' => $quality
                ];
            }
            
            // Reduce quality for next iteration
            $quality -= 5;
            
        } while ($quality >= $minQuality);

        // If still too large, apply additional optimization
        return $this->applyAdvancedCompression($image, $format, $minQuality, $maxSize);
    }

    /**
     * Apply advanced compression techniques
     *
     * @param mixed $image
     * @param string $format
     * @param int $quality
     * @param int $maxSize
     * @return array
     */
    protected function applyAdvancedCompression($image, string $format, int $quality, int $maxSize): array
    {
        // Try reducing dimensions while maintaining aspect ratio
        $width = $image->width();
        $height = $image->height();
        
        $reductionFactor = 0.9; // Reduce by 10% each iteration
        
        while ($width > 100 && $height > 100) {
            $newWidth = (int)($width * $reductionFactor);
            $newHeight = (int)($height * $reductionFactor);
            
            $resizedImage = $image->resize($newWidth, $newHeight);
            $encoded = $this->encodeImage($resizedImage, $format, $quality);
            $size = strlen($encoded);
            
            if ($size <= $maxSize) {
                return [
                    'data' => $encoded,
                    'size' => $size,
                    'quality' => $quality
                ];
            }
            
            $width = $newWidth;
            $height = $newHeight;
        }

        // Final fallback - return with current settings
        $encoded = $this->encodeImage($image, $format, $quality);
        return [
            'data' => $encoded,
            'size' => strlen($encoded),
            'quality' => $quality
        ];
    }

    /**
     * Encode image based on format
     *
     * @param mixed $image
     * @param string $format
     * @param int $quality
     * @return string
     */
    protected function encodeImage($image, string $format, int $quality): string
    {
        switch ($format) {
            case 'jpg':
            case 'jpeg':
                return $image->toJpeg($quality);
            case 'png':
                // PNG quality is 0-9, convert from 0-100
                $pngQuality = (int)(9 - (($quality / 100) * 9));
                return $image->toPng($pngQuality);
            case 'webp':
                return $image->toWebp($quality);
            case 'gif':
                return $image->toGif();
            default:
                return $image->toJpeg($quality);
        }
    }

    /**
     * Resize image while maintaining aspect ratio
     *
     * @param mixed $image
     * @param array $resize
     * @return mixed
     */
    protected function resizeImage($image, array $resize)
    {
        if (isset($resize['width']) && isset($resize['height'])) {
            return $image->resize($resize['width'], $resize['height']);
        } elseif (isset($resize['width'])) {
            return $image->resize($resize['width'], null, function ($constraint) {
                $constraint->aspectRatio();
            });
        } elseif (isset($resize['height'])) {
            return $image->resize(null, $resize['height'], function ($constraint) {
                $constraint->aspectRatio();
            });
        }
        
        return $image;
    }

    /**
     * Determine the best format for optimization
     *
     * @param string $originalFormat
     * @param int $fileSize
     * @return string
     */
    protected function getBestFormat(string $originalFormat, int $fileSize): string
    {
        // For large files, prefer JPEG for better compression
        if ($fileSize > 1048576) { // 1MB
            return 'jpg';
        }

        // Keep original format if it's efficient
        if (in_array($originalFormat, ['jpg', 'jpeg', 'webp'])) {
            return $originalFormat;
        }

        // Convert PNG to JPEG for better compression (except for transparency)
        if ($originalFormat === 'png') {
            return 'jpg'; // Note: This will remove transparency
        }

        return 'jpg'; // Default fallback
    }

    /**
     * Generate optimized filename
     *
     * @param string $originalName
     * @param string $format
     * @return string
     */
    protected function generateOptimizedFilename(string $originalName, string $format): string
    {
        $name = pathinfo($originalName, PATHINFO_FILENAME);
        $timestamp = time();
        $random = uniqid();
        
        return "{$name}_{$timestamp}_{$random}.{$format}";
    }

    /**
     * Validate uploaded file
     *
     * @param UploadedFile $file
     * @throws Exception
     */
    protected function validateFile(UploadedFile $file): void
    {
        if (!$file->isValid()) {
            throw new Exception('Invalid file upload');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $this->supportedFormats)) {
            throw new Exception('Unsupported file format: ' . $extension);
        }

        if ($file->getSize() > 50 * 1024 * 1024) { // 50MB max input
            throw new Exception('File too large for processing');
        }
    }

    /**
     * Get image dimensions
     *
     * @param UploadedFile $file
     * @return array
     */
    public function getImageDimensions(UploadedFile $file): array
    {
        try {
            $image = $this->manager->read($file->getPathname());
            return [
                'width' => $image->width(),
                'height' => $image->height()
            ];
        } catch (Exception $e) {
            return ['width' => 0, 'height' => 0];
        }
    }

    /**
     * Check if file needs optimization
     *
     * @param UploadedFile $file
     * @param int $maxSize
     * @return bool
     */
    public function needsOptimization(UploadedFile $file, int $maxSize = null): bool
    {
        $maxSize = $maxSize ?? $this->maxFileSize;
        return $file->getSize() > $maxSize;
    }

    /**
     * Set default quality
     *
     * @param int $quality
     * @return self
     */
    public function setDefaultQuality(int $quality): self
    {
        $this->defaultQuality = max(60, min(100, $quality));
        return $this;
    }

    /**
     * Set maximum file size
     *
     * @param int $size
     * @return self
     */
    public function setMaxFileSize(int $size): self
    {
        $this->maxFileSize = $size;
        return $this;
    }
}