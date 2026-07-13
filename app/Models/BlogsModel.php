<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class BlogsModel extends Model
{
    use HasFactory;

    protected $table = "blogs";

    const ID = "id";
    const IMAGE = "image";
    const TITLE = "title";

    const SHORT_DESCRIPTION="short_description";
    const DESCRIPTION="description";
    const META_KEYWORD="meta_keyword";
    const META_TITLE="meta_title";
    const META_DESCRIPTION="meta_description";
    const DATE = "date";

    const SLIDE_STATUS = "slide_status";
    const SLIDE_SORTING = "slide_sorting";
    const STATUS = "status";
    const CREATED_BY = "created_by";
    const UPDATED_BY = "updated_by";
    const CREATED_AT = "created_at";
    const UPDATED_AT = "updated_at";

    const SLIDE_STATUS_LIVE = "live";
    const SLIDE_STATUS_DISABLED = "disabled";
    const SLUG = 'slug';
    #"live","disabled"

    protected static function boot()
{
    parent::boot();

    static::saving(function ($model) {
        if (empty($model->slug) && !empty($model->title)) {
            $model->slug = Str::slug($model->title);
        }
    });
}
// public function comments()
// {
//     return $this->hasMany(CommentModel::class)->whereNull('parent_id')->with('replies');
// }


}
