<?php

namespace App\Services;

use App\Models\Frontend;
use Illuminate\Support\Str;

class SeoService
{
    protected $defaultOgImage;
    protected $globalSeo;
    
    public function __construct()
    {
        $this->defaultOgImage = asset('assets/images/seo/og-banner.png');
        $this->globalSeo = Frontend::where('data_keys', 'seo.data')->first();
    }

    /**
     * Generate SEO data for a page
     */
    public function generateSeoData($pageTitle, $content = null, $customSeoContents = null, $customSeoImage = null)
    {
        $siteName = gs()->siteName();
        
        // Generate title
        $title = $this->generateTitle($pageTitle, $siteName, $customSeoContents);
        
        // Generate description
        $description = $this->generateDescription($content, $customSeoContents);
        
        // Generate keywords
        $keywords = $this->generateKeywords($content, $customSeoContents);
        
        // Generate social title
        $socialTitle = $this->generateSocialTitle($pageTitle, $customSeoContents, $siteName);
        
        // Generate social description
        $socialDescription = $this->generateSocialDescription($content, $customSeoContents);
        
        // Generate image
        $image = $this->generateImage($customSeoImage, $customSeoContents);
        
        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'social_title' => $socialTitle,
            'social_description' => $socialDescription,
            'image' => $image,
            'url' => url()->current(),
            'site_name' => $siteName
        ];
    }

    /**
     * Generate page title
     */
    protected function generateTitle($pageTitle, $siteName, $customSeoContents = null)
    {
        if ($customSeoContents && !empty($customSeoContents->social_title)) {
            return $customSeoContents->social_title;
        }

        if (empty($pageTitle)) {
            return $siteName;
        }
        
        return $siteName . ' - ' . $pageTitle;
    }

    /**
     * Generate meta description
     */
    protected function generateDescription($content = null, $customSeoContents = null)
    {
        // Use custom SEO description if available
        if ($customSeoContents && !empty($customSeoContents->description)) {
            return $customSeoContents->description;
        }
        
        // Use global SEO description if available
        if ($this->globalSeo && !empty($this->globalSeo->data_values->description)) {
            return $this->globalSeo->data_values->description;
        }
        
        // Generate from content if available
        if ($content) {
            $cleanContent = strip_tags($content);
            $cleanContent = preg_replace('/\s+/', ' ', $cleanContent);
            return Str::limit(trim($cleanContent), 155);
        }
        
        // Default description
        return 'Welcome to ' . gs()->siteName() . ' - Your trusted hotel booking platform offering the best accommodations and services.';
    }

    /**
     * Generate meta keywords
     */
    protected function generateKeywords($content = null, $customSeoContents = null)
    {
        // Use custom SEO keywords if available
        if ($customSeoContents && !empty($customSeoContents->keywords)) {
            return is_array($customSeoContents->keywords) ? $customSeoContents->keywords : [$customSeoContents->keywords];
        }
        
        // Use global SEO keywords if available
        if ($this->globalSeo && !empty($this->globalSeo->data_values->keywords)) {
            return $this->globalSeo->data_values->keywords;
        }
        
        // Generate keywords from content
        $keywords = ['hotel', 'booking', 'accommodation', 'travel', gs()->siteName()];
        
        if ($content) {
            $words = str_word_count(strtolower(strip_tags($content)), 1);
            $commonWords = ['the', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by', 'is', 'are', 'was', 'were', 'be', 'been', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would', 'could', 'should', 'may', 'might', 'can', 'this', 'that', 'these', 'those', 'a', 'an'];
            
            $filteredWords = array_filter($words, function($word) use ($commonWords) {
                return strlen($word) > 3 && !in_array($word, $commonWords);
            });
            
            $wordCounts = array_count_values($filteredWords);
            arsort($wordCounts);
            
            $topWords = array_slice(array_keys($wordCounts), 0, 5);
            $keywords = array_merge($keywords, $topWords);
        }
        
        return array_unique($keywords);
    }

    /**
     * Generate social title
     */
    protected function generateSocialTitle($pageTitle, $customSeoContents = null, $siteName = null)
    {
        // Use custom social title if available
        if ($customSeoContents && !empty($customSeoContents->social_title)) {
            return $customSeoContents->social_title;
        }
        
        // Use global social title if available
        if ($this->globalSeo && !empty($this->globalSeo->data_values->social_title)) {
            return $this->globalSeo->data_values->social_title;
        }
        
        // Generate from page title
        return $this->generateTitle($pageTitle, $siteName ?: gs()->siteName());
    }

    /**
     * Generate social description
     */
    protected function generateSocialDescription($content = null, $customSeoContents = null)
    {
        // Use custom social description if available
        if ($customSeoContents && !empty($customSeoContents->social_description)) {
            return $customSeoContents->social_description;
        }
        
        // Use global social description if available
        if ($this->globalSeo && !empty($this->globalSeo->data_values->social_description)) {
            return $this->globalSeo->data_values->social_description;
        }
        
        // Fall back to regular description
        return $this->generateDescription($content, $customSeoContents);
    }

    /**
     * Generate image URL
     */
    protected function generateImage($customSeoImage = null, $customSeoContents = null)
    {
        // Use custom SEO image if provided
        if ($customSeoImage) {
            return $customSeoImage;
        }
        
        // Use custom SEO content image if available
        if ($customSeoContents && !empty($customSeoContents->image)) {
            return getImage(getFilePath('seo') . '/' . $customSeoContents->image);
        }
        
        // Use global SEO image if available
        if ($this->globalSeo && !empty($this->globalSeo->data_values->image)) {
            return getImage(getFilePath('seo') . '/' . $this->globalSeo->data_values->image);
        }
        
        // Default to og-banner.png
        return $this->defaultOgImage;
    }

    /**
     * Extract content from view data for SEO generation
     */
    public function extractContentFromData($data)
    {
        $content = '';
        
        if (is_array($data) || is_object($data)) {
            foreach ($data as $key => $value) {
                if (is_string($value) && in_array($key, ['content', 'description', 'details', 'body', 'text'])) {
                    $content .= ' ' . $value;
                } elseif (is_object($value) && isset($value->data_values)) {
                    $content .= $this->extractContentFromDataValues($value->data_values);
                }
            }
        }
        
        return trim($content);
    }

    /**
     * Extract content from data_values object
     */
    protected function extractContentFromDataValues($dataValues)
    {
        $content = '';
        
        if (is_object($dataValues) || is_array($dataValues)) {
            foreach ($dataValues as $key => $value) {
                if (is_string($value) && in_array($key, ['title', 'description', 'details', 'content', 'subtitle'])) {
                    $content .= ' ' . $value;
                }
            }
        }
        
        return $content;
    }

    /**
     * Get structured data for JSON-LD
     */
    public function getStructuredData($pageTitle, $description, $image)
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $pageTitle,
            'description' => $description,
            'image' => $image,
            'url' => url()->current(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => gs()->siteName(),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => siteLogo()
                ]
            ]
        ];
    }
}