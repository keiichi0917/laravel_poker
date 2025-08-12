<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'ref1',  // アクション
        'ref2',  // 自分のポジション
        'ref3',  // 相手のポジション
        'path',  // 保存された画像パス（例: uploads/xxx.jpg）
    ];
}
