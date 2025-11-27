<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;

class ImageController extends Controller
{
    /**
     * Handle image uploads for a property.
     */
    public function storeImages(Request $request, $propertyId)
    {
        try {
            $request->validate([
                'images.*' => 'image|mimes:jpeg,png,jpg|max:5120',
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('property_images', 'public');
                    Image::create([
                        'property_id' => $propertyId,
                        'path' => $path,
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Image upload failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

}

