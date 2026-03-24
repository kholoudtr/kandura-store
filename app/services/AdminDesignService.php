<?php
namespace App\services;

use App\Models\Design;

class AdminDesignService {
    public function viewAll(array $filters)
    {
        $query = Design::query()->with(['user' , 'design_options' , 'measurementsDesign','images']);
        // search by user name and design name
        if (!empty($filters['designOptionIds'])) {
           $designOptionIds = $filters['designOptionIds'];

           $query->whereHas("design_options", function ($query) use ($designOptionIds) {
            $query->whereIn("design_options.id", $designOptionIds);
           });
        }

        if (!empty($filters['search'])) {
    $search = $filters['search'];

    $query->where(function($q) use ($search) {
        $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.en')) LIKE ?", ["%$search%"])
          ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.ar')) LIKE ?", ["%$search%"])
          ->orWhereHas('user', function($q2) use ($search) {
              $q2->where('name', 'like', "%$search%");
          });
    });
}

        // filter by price range
        if(!empty($filters['min_price'])){
            $query->where('price','>=',$filters['min_price']);
        }
        if(!empty($filters['max_price'])){
            $query->where('price','<=' ,$filters['max_price']);
        }
        //filter by size
        if(!empty($filters['size'])){
            $query->whereHas('measurementsDesign',function ($s)use($filters) {
                $s->whereIn('measurement_id',$filters['size']);
            });
        }
        // filter by design options
        // if(!empty($filters['option'])){
        //     $query->whereHas('design_options',function ($p)use($filters) {
        //         $p->whereIn('type', $filters['option']);
        //     });
        // }
        return $query->latest()->paginate(10);

    }

}
