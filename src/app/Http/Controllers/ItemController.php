<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\ExhibitionRequest;
use App\Models\Item;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Category;
use App\Models\Condition;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::query();
        if ($request->tab === 'mylist') {
            if (Auth::check()) {
                $items->whereHas('likes', function ($query) {
                    $query->where('user_id', Auth::id());
                });
            } else {
                $items->whereRaw('1 = 0');
            }
        } else {
            if (Auth::check()) {
                $items->where('user_id', '!=', Auth::id());
            }
        }
        if (!empty($request->keyword)) {
            $items->where('name', 'like', '%' . $request->keyword . '%');
        }
        $items = $items->get();
        return view('items.index', compact('items'));
    }

    public function show($item_id)
    {
        $item = Item::findOrFail($item_id);
        return view('items.show', compact('item'));
    }

    public function comment(CommentRequest $request, $item_id)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'item_id' => $item_id,
            'comment' => $request->comment,
        ]);
        return redirect('/item/' . $item_id);
    }

    public function like($item_id)
    {
        $like = Like::where('user_id', Auth::id())
            ->where('item_id' ,$item_id)
            ->first();
        if ($like) {
            $like->delete();
        } else {
            Like::create([
                'user_id' => Auth::id(),
                'item_id' => $item_id,
            ]);
        }

        return redirect('/item/' . $item_id);
    }

    public function create()
    {
        $categories = Category::all();
        $conditions = Condition::all();

        return view('items.sell', compact('categories', 'conditions'));
    }

    public function store(ExhibitionRequest $request)
    {
        $imagePath = $request->file('image')->store('items', 'public');

        $item = Item::create([
            'user_id' => Auth::id(),
            'condition_id' => $request->condition_id,
            'name' => $request->name,
            'image' => $imagePath,
            'brand' => $request->brand,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        $item->categories()->attach($request->categories);

        return redirect('/');
    }
}
