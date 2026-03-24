<?php

namespace App\Http\Requests;

use App\Models\DesignOption;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
    {
        /**
         * Determine if the user is authorized to make this request.
         */
        public function authorize(): bool
        {
            return true;
        }

        /**
         * Get the validation rules that apply to the request.
         *
         * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
         */
        public function rules(): array
        {
            return [
                'address_id' => 'required|exists:addresses,id',
                'payment_method' => 'required|in:cash,card,wallet',
                'coupon_code' => 'nullable|exists:coupons,code',
                'items' => 'required|array|min:1',
                'items.*.design_id' => 'required|exists:designs,id',
                'items.*.quantity' => 'required|integer|min:1',

                'items.*.options' => 'nullable|array',
                'items.*.options.*.id' => 'nullable|exists:design_options,id',
                'items.*.measurements' => 'required|max:1|array|exists:measurements,id',

            ];
        }
       public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $items = $this->input('items', []);

        foreach ($items as $index => $item) {

            if (!empty($item['options'])) {

                $optionIds = array_column($item['options'], 'id');

                // 1️⃣ منع اختيار أكثر من خيار من نفس النوع (يسمح قماش + ياقة)
                $types = \App\Models\DesignOption::whereIn('id', $optionIds)
                    ->pluck('type');

                if ($types->count() !== $types->unique()->count()) {
                    $validator->errors()->add(
                        "items.$index.options",
                        "لا يمكن اختيار أكثر من خيار تصميم من نفس النوع."
                    );
                }

                // 2️⃣ التأكد أن الخيارات المختارة تابعة لهذا التصميم
                $design = \App\Models\Design::find($item['design_id']);

                if ($design) {
                    $validOptionCount = $design->design_options()
                        ->whereIn('design_options.id', $optionIds)
                        ->count();

                    if ($validOptionCount !== count($optionIds)) {
                        $validator->errors()->add(
                            "items.$index.options",
                            "أحد خيارات التصميم المختارة لا ينتمي لهذا التصميم."
                        );
                    }
                }
            }
        }
    });
}


    }
