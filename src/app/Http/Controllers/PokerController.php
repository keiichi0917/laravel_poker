<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StorePokerRequest;
use App\Http\Requests\UpdatePokerRequest;
use App\Models\Poker;
use App\Models\Image;

class PokerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'image' => 'required|image|max:2048',
        'ref1' => 'required|integer|min:1|max:5', // アクション
        'ref2' => 'required|integer|min:1|max:6', // 自分のポジション
        'ref3' => 'required|integer|min:1|max:6', // 相手のポジション
    ]);

    $path = $request->file('image')->store('uploads', 'public');

    Image::create([
        'ref1' => $request->ref1, // アクション
        'ref2' => $request->ref2, // 自分のポジション
        'ref3' => $request->ref3, // 相手のポジション
        'path' => $path,
    ]);

    return response()->json([
        'message' => '画像アップロード成功',
        'path' => $path,
    ]);
}
    /**
     * Display the specified resource.
     */
public function show(Request $request)
{
    // ref1 は配列（ref1[]=1&ref1[]=3&ref1[]=5）でも単体でも受ける
    $ref1 = $request->input('ref1'); // array|int|null
    $ref2 = $request->integer('ref2'); // null なら無視
    $ref3 = $request->integer('ref3'); // null なら無視

    $q = \App\Models\Image::query();

    if (is_array($ref1)) {
        $q->whereIn('ref1', array_map('intval', $ref1));
    } elseif (!is_null($ref1)) {
        $q->where('ref1', (int)$ref1);
    }

    if (!is_null($ref2)) $q->where('ref2', $ref2);
    if (!is_null($ref3)) $q->where('ref3', $ref3);

    return response()->json(
        $q->orderBy('ref1')->get(['id','ref1','ref2','ref3','path'])
    );
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Poker $poker)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePokerRequest $request, Poker $poker)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
  public function destroy($id)
{
    $image = Image::findOrFail($id);

    // ストレージから画像を削除
    if (Storage::disk('public')->exists($image->path)) {
        Storage::disk('public')->delete($image->path);
    }

    // DBからレコード削除
    $image->delete();

    return response()->json(['message' => '削除成功']);
}

public function byPositions(Request $request)
{
    $validated = $request->validate([
        'myPos'  => 'required|integer|min:1|max:6',
        'oppPos' => 'required|integer|min:1|max:6',
    ]);

    $myPos  = (int) $validated['myPos'];
    $oppPos = (int) $validated['oppPos'];

    // 常に OPEN を含める
    $ref1s = [1];

    if ($myPos < $oppPos) {
        $ref1s[] = 3; // Facing3BET
        $ref1s[] = 5; // Facing5BET
    } elseif ($myPos > $oppPos) {
        $ref1s[] = 2; // Facing2BET
        $ref1s[] = 4; // Facing4BET
    }

    $images = Image::query()
        ->whereIn('ref1', $ref1s)
        ->where('ref2', $myPos)   // 自分
        ->where('ref3', $oppPos)  // 相手
        ->orderBy('ref1')
        ->get();

    return response()->json($images);
}

    public function all()
    {
        return Image::all();
    }
}
