<?php

namespace App\Services;

use App\Models\DesignOption;

class DesignOptionService
{
    /**
     * Create a new class instance.
     */
    public function create(array $data)
    {
        $option = DesignOption::create([
            'name' => [
                'ar' => $data['name_ar'] ?? '',
                'en' => $data['name_en'] ?? ''
            ],
            'type' => $data['type'] ?? 'color',
            'is_active' => $data['is_active'] ?? 1
        ]);

        if (!empty($data['images']) && is_array($data['images'])) {
            foreach ($data['images'] as $imageFile) {
                if ($imageFile) {
                    $path = $imageFile->store('design-options', 'public');
                    $option->images()->create([
                        'path' => $path,
                        'type' => 'thumbnail'
                    ]);
                }
            }
        }

        return $option;
    }



    public function list($type = null)
    {
        return DesignOption::when($type ,fn($q) => $q->where('type',$type))->orderBy('id','desc')->paginate(10);
    }

    // public function update(Design_option $option , array $data)
    // {
    //     $option->update([
    //         'name' => [
    //             'ar' => $data['name_ar'],
    //             'en' => $data['name_en']
    //         ],
    //         'type' => $data['type'],
    //         'image' => $data['image'] ?? $option->image,
    //         'is_active' => $data['is_active'] ?? $option->is_active,
    //     ]);
    //     return $option;
    // }

    // public function delete(Design_option $option)
    // {
    //     return $option->delete();
    // }

}
