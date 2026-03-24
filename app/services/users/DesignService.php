<?php

namespace App\services\users;

use App\Events\DesignCreated;
use App\Models\User;
use App\Models\Design;
use App\Models\Notification;
use App\Models\NotificationType;
use App\Notifications\GeneralNotification;
use Database\Seeders\NotificationTypeSeeder;
use Illuminate\Support\Facades\DB;

class DesignService
{
    public function __construct()
    {
        //
    }

    public function create($user, array $data)
    {
        return DB::transaction(function () use ($user, $data) {
            $design = Design::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
            ]);

            if (!empty($data['measurements'])) {
                $design->measurementsDesign()->sync($data['measurements']);
            }

            if (!empty($data['options'])) {
                foreach ($data['options'] as $option) {
                    $design->design_options()->attach($option['id']);
                }
            }
            if (!empty($data['image'])) {
    foreach ($data['image'] as $imageFile) {
        $path = $imageFile->store('designs', 'public');
        $design->images()->create([
            'path' => $path,
            'type' => 'thumbnail'
        ]);
    }
}


            $design->load([
                'design_options',
                'measurementsDesign'
            ]);


            event(new DesignCreated($design));
            return $design;
        });

    }

     public function update(Design $design, array $data)
    {
        return DB::transaction(function () use ($design, $data) {
            $design->update([
                'name' => $data['name'] ?? $design->name,
                'description' => $data['description'] ?? $design->description,
                'price' => $data['price'] ?? $design->price,
            ]);

            if (isset($data['measurements'])) {
                $design->measurementsDesign()->sync($data['measurements']);
            }


             // ✅ إضافة تعديل خيارات التصميم
        if (isset($data['options'])) {
            $optionIds = collect($data['options'])->pluck('id')->toArray();
            $design->design_options()->sync($optionIds);
        }


            if (isset($data['image'])) {


                foreach ($data['image'] as $imageFile) {

                    $path = $imageFile->store('designs', 'public');
                    $design->images()->create([
                        'path' => $path,
                        'type' => 'thumbnail'
                    ]);
                }
            }

            $design->load([
                'design_options',
                'measurementsDesign',
                'images'
            ]);

            return $design;
        });
    }

    public function deleteDesign(Design $design): bool
    {
        return DB::transaction(function () use ($design) {
            return $design->delete();
        });
    }

    public function getUserDesign(User $user)
    {
        return Design::where('user_id', $user->id)->with([
            'design_options',
            'measurementsDesign',
            'images'
        ])->get();
    }

    public function browseOthersDesigns(User $user, array $filters = [])
    {
        $query = Design::with(['design_options', 'measurementsDesign'])
            ->where('user_id', '<>', $user->id);

        // بحث بالاسم أو الوصف
        if (!empty($filters['search'])) {
            $keyword = $filters['search'];
            $query->where(function($q) use ($keyword) {
                $q->where('name->en', 'like', "%$keyword%")
                  ->orWhere('name->ar', 'like', "%$keyword%")
                  ->orWhere('description->en', 'like', "%$keyword%")
                  ->orWhere('description->ar', 'like', "%$keyword%");
            });
        }

        // فلترة حسب السعر
        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }
        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        // فلترة حسب المقاسات
        if (!empty($filters['size']) && is_array($filters['size'])) {
            $query->whereHas('measurementsDesign', function($q) use ($filters) {
                $q->whereIn('measurement_id', $filters['size']);
            });
        }

        // فلترة حسب خيارات التصميم
        if (!empty($filters['option']) && is_array($filters['option'])) {
            $query->whereHas('design_options', function($q) use ($filters) {
                $q->whereIn('design_options_id', $filters['option']);
            });
        }

        // فلترة حسب صاحب التصميم
        if (!empty($filters['creator'])) {
            $query->where('user_id', $filters['creator']);
        }



        return $query->get();
    }

    public function getPublicDesigns(array $filters = [])
{
    // جلب التصاميم مع كافة العلاقات المعرفة في المودل (الصور، الخيارات، المقاسات)
    $query = Design::with(['design_options', 'measurementsDesign', 'images']);

    // 1. البحث (يدعم الحقول المصبوبة كـ array/json)
    if (!empty($filters['search'])) {
        $keyword = $filters['search'];
        $query->where(function ($q) use ($keyword) {
            $q->where('name->ar', 'like', "%$keyword%")
              ->orWhere('name->en', 'like', "%$keyword%")
              ->orWhere('description->ar', 'like', "%$keyword%")
              ->orWhere('description->en', 'like', "%$keyword%");
        });
    }

    // 2. فلترة السعر
    if (isset($filters['min_price'])) {
        $query->where('price', '>=', $filters['min_price']);
    }
    if (isset($filters['max_price'])) {
        $query->where('price', '<=', $filters['max_price']);
    }

    // 3. فلترة المقاسات (باستخدام العلاقة measurementsDesign)
    if (!empty($filters['size']) && is_array($filters['size'])) {
        $query->whereHas('measurementsDesign', function ($q) use ($filters) {
            $q->whereIn('measurement_id', $filters['size']);
        });
    }

    // 4. فلترة الخيارات (باستخدام العلاقة design_options والجدول الوسيط)
    if (!empty($filters['option']) && is_array($filters['option'])) {
        $query->whereHas('design_options', function ($q) use ($filters) {
            $q->whereIn('design_options_id', $filters['option']);
        });
    }

    // إعادة النتائج مرتبة من الأحدث مع الترقيم لضمان الأداء
    return $query->latest()->paginate(15);
}
}
