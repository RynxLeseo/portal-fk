<?php

namespace App\Models;

use App\Models\Concerns\HasStoredImageUrl;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'body', 'image'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, HasStoredImageUrl;
}
