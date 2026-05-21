<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;


class BookController extends Controller
{
    // add book
    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'price' => 'required|numeric',
            'published_date' => 'required|date',
        ]);

        $imgPath = null;
        
        if($request->hasFile('cover_image')){
            $imgPath = $request->file('cover_image')->store('cover_images', 'public');  
        }

        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'cover_image' => $imgPath,
            'price' => $request->price,
            'published_date' => $request->published_date,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Book added successfully',
            'book' => $book,
        ], 201);
    }

    // list books + search + pagination
    public function index(Request $request){
        $search = $request->search;
        $books = Book::when($search, function($query) use ($search){
            $query->where('title', 'LIKE', '%'. $search .'%')
                  ->orWhere('author', 'LIKE', '%'. $search .'%');
        })->latest()->paginate(5);

        return response()->json([
            'status' => true,
            'message' => 'Books fetched successfully',
            'books' => $books,
        ]);
    }

    //single book 
    public function show($id){
        $book = Book::find($id);

        if(!$book){
            return response()->json([
                'status' => false,
                'message' => 'Book not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Book fetched successfully',
            'book' => $book,
        ]);
    }

    // update book
    public function update(Request $request, $id){
        $book = Book::find($id);
        if(!$book){
            return response()->json([
                'status' => false,
                'message' => 'Book not found',
            ], 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'price' => 'required|numeric',
            'published_date' => 'required|date',
        ]);

        $imgPath = $book->cover_image;

        if($request->hasFile('cover_image')){
            if($book->cover_image && Storage::disk('public')->exists($book->cover_image)){
                Storage::disk('public')->delete($book->cover_image);
            }
            $imgPath = $request->file('cover_image')->store('cover_images', 'public');  
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'cover_image' => $imgPath,
            'price' => $request->price,
            'published_date' => $request->published_date,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Book updated successfully',
            'book' => $book,
        ]);
    }

    //soft delete book
    public function destroy($id){
        $book = Book::find($id);

        if(!$book){
            return response()->json([
                'status' => false,
                'message' => 'Book not found',
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Book deleted successfully',
        ]);
    }
}