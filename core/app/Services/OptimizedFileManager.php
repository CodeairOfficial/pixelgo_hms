<?php

namespace App\Services;

use App\Lib\FileManager;
use App\Services\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Exception;

class OptimizedFileManager extends FileManager
{
    /**
     * Image optimizer instance
     */
    protected $optimizer;

    /**
     * Enable/disable automatic optimization
     */
    protected $autoOptimize = true;

    /**
     * Optimization options
     */
    protected $optimizationOptions = [];

    /**
     * Hotel ID for hotel-specific storage
     */
    protected $hotelId = null;

    /**
     * Constructor
     */
    public function __construct($file = null)
    {
        parent::__construct($file);
        $this->optimizer = new ImageOptimizer();
    }

    /**
     * Set hotel ID for hotel-specific storage
     *
     * @param int|null $hotelId
     * @return self
     */
    public function setHotelId($hotelId): self
    {
        $this->hotelId = $hotelId;
        return $this;
    }

    /**
     * Get hotel ID
     *
     * @return int|null
     */
    public function getHotelId()
    {
        return $this->hotelId;
    }

    /**
     * Build hotel-specific path
     *
     * @param string $basePath
     * @return string
     */
    protected function buildHotelSpecificPath(string $basePath): string
    {
        if ($this->hotelId && strpos($basePath, 'guest_identity') !== false) {
            // Replace guest_identity with hotel_id/guest_identity
            return str_replace('guest_identity', $this->hotelId . '/guest_identity', $basePath);
        }
        
        return $basePath;
    }

    /**
     * Enhanced upload method with automatic optimization and hotel-specific paths
     *
     * @return string
     * @throws Exception
     */
    public function upload()
    {
        // Apply hotel-specific path if hotel ID is set
        if ($this->hotelId && $this->path) {
            $this->path = $this->buildHotelSpecificPath($this->path);
        }

        // Create the directory if it doesn't exist
        $path = $this->makeDirectory();
        if (!$path) {
            throw new Exception('File could not be created.');
        }

        // Remove the old file if it exists
        if ($this->old) {
            $this->removeFile();
        }

        // Get the filename
        if (!$this->filename) {
            $this->filename = $this->getFileName();
        }

        // Upload file with optimization
        if ($this->isImage && $this->autoOptimize) {
            $this->uploadOptimizedImage();
        } elseif ($this->isImage) {
            $this->uploadImage();
        } else {
            $this->uploadFile();
        }

        return $this->filename;
    }

    /**
     * Upload optimized image
     *
     * @throws Exception
     */
    protected function uploadOptimizedImage()
    {
        try {
            // Prepare optimization options
            $options = array_merge([
                'quality' => 85,
                'max_size' => 2097152, // 2MB
            ], $this->optimizationOptions);

            // Add resize option if size is specified
            if ($this->size) {
                $size = explode('x', strtolower($this->size));
                $options['resize'] = [
                    'width' => (int)$size[0],
                    'height' => isset($size[1]) ? (int)$size[1] : null
                ];
            }

            // Check if optimization is needed
            if ($this->optimizer->needsOptimization($this->file, $options['max_size'])) {
                // Optimize the image
                $result = $this->optimizer->optimize($this->file, $options);

                if ($result['success']) {
                    // Save optimized image
                    $filePath = $this->path . '/' . $this->filename;
                    file_put_contents($filePath, $result['data']);

                    // Log optimization results
                    Log::info('Image optimized successfully', [
                        'original_size' => $result['original_size'],
                        'optimized_size' => $result['optimized_size'],
                        'compression_ratio' => $result['compression_ratio'],
                        'quality' => $result['quality'],
                        'filename' => $this->filename
                    ]);

                    // Update filename with optimized version if format changed
                    if (pathinfo($this->filename, PATHINFO_EXTENSION) !== $result['format']) {
                        $newFilename = pathinfo($this->filename, PATHINFO_FILENAME) . '.' . $result['format'];
                        $newPath = $this->path . '/' . $newFilename;
                        rename($filePath, $newPath);
                        $this->filename = $newFilename;
                    }
                } else {
                    // Fallback to original upload if optimization fails
                    Log::warning('Image optimization failed, using original upload', [
                        'error' => $result['error'],
                        'filename' => $this->filename
                    ]);
                    $this->uploadImage();
                }
            } else {
                // File is already within size limits, upload normally
                $this->uploadImage();
            }

            // Create thumbnail if required
            if ($this->thumb) {
                $this->createOptimizedThumbnail();
            }

        } catch (Exception $e) {
            Log::error('Optimized image upload failed: ' . $e->getMessage());
            // Fallback to original upload method
            $this->uploadImage();
        }
    }

    /**
     * Create optimized thumbnail
     */
    protected function createOptimizedThumbnail()
    {
        try {
            if ($this->old) {
                $this->removeFile($this->path . '/thumb_' . $this->old);
            }

            $thumb = explode('x', $this->thumb);
            $thumbnailOptions = [
                'quality' => 80,
                'max_size' => 512000, // 500KB for thumbnails
                'resize' => [
                    'width' => (int)$thumb[0],
                    'height' => isset($thumb[1]) ? (int)$thumb[1] : null
                ]
            ];

            $result = $this->optimizer->optimize($this->file, $thumbnailOptions);

            if ($result['success']) {
                $thumbPath = $this->path . '/thumb_' . $this->filename;
                file_put_contents($thumbPath, $result['data']);
            } else {
                // Fallback to original thumbnail creation
                parent::uploadImage();
            }

        } catch (Exception $e) {
            Log::error('Thumbnail optimization failed: ' . $e->getMessage());
            // Fallback to original thumbnail creation
            parent::uploadImage();
        }
    }

    /**
     * Set optimization options
     *
     * @param array $options
     * @return self
     */
    public function setOptimizationOptions(array $options): self
    {
        $this->optimizationOptions = $options;
        return $this;
    }

    /**
     * Enable/disable automatic optimization
     *
     * @param bool $enable
     * @return self
     */
    public function setAutoOptimize(bool $enable): self
    {
        $this->autoOptimize = $enable;
        return $this;
    }

    /**
     * Get optimization statistics for the last upload
     *
     * @return array|null
     */
    public function getOptimizationStats(): ?array
    {
        // This would be populated during the upload process
        // For now, return null as stats are logged
        return null;
    }

    /**
     * Batch optimize existing images in a directory
     *
     * @param string $directory
     * @param array $options
     * @return array
     */
    public function batchOptimizeDirectory(string $directory, array $options = []): array
    {
        $results = [];
        $files = glob($directory . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

        foreach ($files as $filePath) {
            try {
                // Create a temporary UploadedFile instance
                $file = new UploadedFile($filePath, basename($filePath), null, null, true);
                
                $result = $this->optimizer->optimize($file, $options);
                
                if ($result['success']) {
                    // Backup original
                    $backupPath = $filePath . '.backup';
                    copy($filePath, $backupPath);
                    
                    // Save optimized version
                    file_put_contents($filePath, $result['data']);
                    
                    $results[] = [
                        'file' => basename($filePath),
                        'success' => true,
                        'original_size' => $result['original_size'],
                        'optimized_size' => $result['optimized_size'],
                        'compression_ratio' => $result['compression_ratio']
                    ];
                } else {
                    $results[] = [
                        'file' => basename($filePath),
                        'success' => false,
                        'error' => $result['error']
                    ];
                }
            } catch (Exception $e) {
                $results[] = [
                    'file' => basename($filePath),
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    /**
     * Get image information before upload
     *
     * @return array
     */
    public function getImageInfo(): array
    {
        if (!$this->isImage || !$this->file) {
            return [];
        }

        $dimensions = $this->optimizer->getImageDimensions($this->file);
        
        return [
            'size' => $this->file->getSize(),
            'format' => $this->file->getClientOriginalExtension(),
            'width' => $dimensions['width'],
            'height' => $dimensions['height'],
            'needs_optimization' => $this->optimizer->needsOptimization($this->file)
        ];
    }
}