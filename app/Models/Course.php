<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Course extends Model
{
    /**
     * كل كورس له مدرب واحد | Every course has one instructor 
     */
    function instructor(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'instructor_id');
    }

    /**
     * كل كورس له فئة واحدة | Every course has one Caategory 
     */
    function category(): HasOne
    {
        return $this->hasOne(CourseCategory::class, 'id', 'category_id');
    }

    /**
     * كل كورس له مستوى واحد | Every course has one level 
     */
    function level(): HasOne
    {
        return $this->hasOne(CourseLevel::class, 'id', 'course_level_id');
    }

    /**
     * كل كورس له لغة واحدة | Every course has one language 
     */
    function language(): HasOne
    {
        return $this->hasOne(CoureseLanguage::class, 'id', 'course_language_id');
    }

    /**
     * حساب سعر الخصم | Calculate the discount price
     * @return float
     */
    function calacPriceDiscount(): float
    {
        $perecentDis = $this->discount / 100; // استخراج نسبة الخصم | Extract the discount percentage
        $disAmount = $this->price * $perecentDis; // استخراج قيمة الخصم | Extract the discount amount
        $finalPrice = $this->price - $disAmount; // حساب السعر النهائي بعد الخصم | Calculate the final price after discount
        return $finalPrice; // إرجاع السعر النهائي | Return the final price
    }

    /**
     * كل كورس له عدة شابترات| every course has many chapters
     * @return HasMany
     */
    function chapters(): HasMany
    {
        return $this->hasMany(CourseChapter::class, 'course_id', 'id');
    }

    /**
     * كل كورس له عدة دروس| every course has many lessons
     * @return HasMany
     */
    function lessons(): HasMany
    {
        return $this->hasMany(CourseChapterLesson::class, 'course_id', 'id');
    }

    function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'course_id', 'id');
    }

    function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_id', 'id');
    }
}
