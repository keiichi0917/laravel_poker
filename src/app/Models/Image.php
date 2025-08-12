<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'ref1',  // 自分のポジション
        'ref2',  // 相手のポジション
        'ref3',  // アクション
        'path',  // 保存された画像パス（例: uploads/xxx.jpg）
    ];
}
