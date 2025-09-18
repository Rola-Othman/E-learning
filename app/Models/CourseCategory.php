<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseCategory extends Model
{
    /**
     * To show numbers of subs by parent id
     * عرض عدد الفئات الفرعية التابعة للبارنت
     * @param integer $parentid ارسال رقم المعرف للبحث عنه والتحقق اذا هو بارنت لفئة فرعية.
     */
    public function countOfSubsByParentId($parentid)
    {
        $countOfSubs = CourseCategory::where('parent_id', $parentid)->count();
        return  $countOfSubs;
    }

    /**
     * get child items by parent id
     * انشاء علاقة لاسترجاع الفئات الفرعية التابعة للرئيسية
     * لانه في علاقة بين البارنت والجدول نفسه ف انا اقدر ارجع البيانات التابعة له من خلال الحقل الي عرفته ك فورين كي
     * hasMany >> one to many , every parent has many of sub categories 
     * parent id is a self relation because it refer to the same table
     */
    function subCategories(): HasMany
    {
        return $this->hasMany(CourseCategory::class, 'parent_id');
    }

    /**
     * هات التصنيف الأب لهذا التصنيف
     * مثال:
     *لو عندك تصنيف "Laravel"، ممكن يكون parent_id له هو تصنيف "برمجة"،
     *  هنا "Laravel" لديه parentCategory وهي "برمجة"
     */
    function parentCategory(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'parent_id');
    }
    /**
     * Get the count of approved and active courses in this category.
     * الحصول على عدد الدورات المعتمدة في هذه الفئة.
     */
    function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'category_id');
    }

    // CourseCategory::whereNull('parent_id')->paginate(15);




}
