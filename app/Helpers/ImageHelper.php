<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Get image URL with fallback
     */
    public static function getCourtImage($type, $index = 1)
    {
        $imagePaths = [
            'Basket' => "images/courts/basket-{$index}.jpg",
            'Volly' => "images/courts/volly-{$index}.jpg",
            'Badminton' => "images/courts/badminton-{$index}.jpg",
        ];
        
        $path = $imagePaths[$type] ?? 'images/courts/default.jpg';
        
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        
        // Fallback to colored placeholder
        $colors = [
            'Basket' => 'ef4444',
            'Volly' => '10b981',
            'Badminton' => '8b5cf6',
        ];
        
        $color = $colors[$type] ?? '2563eb';
        return "https://via.placeholder.com/800x600/{$color}/ffffff?text=" . urlencode($type . ' Court ' . $index);
    }
    
    /**
     * Get gallery image
     */
    public static function getGalleryImage($index)
    {
        $path = "images/gallery/gallery-{$index}.jpg";
        
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        
        $colors = ['3b82f6', '1d4ed8', '1e40af'];
        $color = $colors[$index - 1] ?? '2563eb';
        return "https://via.placeholder.com/600x400/{$color}/ffffff?text=Gallery+{$index}";
    }
    
    /**
     * Get hero image
     */
    public static function getHeroImage()
    {
        $path = "images/hero/hero-bg.jpg";
        
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        
        return "https://via.placeholder.com/1920x1080/2563eb/ffffff?text=SportHub+GOR";
    }
}