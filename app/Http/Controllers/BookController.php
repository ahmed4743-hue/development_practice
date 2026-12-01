<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookStoreRequest;
use App\Http\Requests\BookUpdateRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return BookResource::collection($books);
    }

    public function store(BookStoreRequest $request)
    {
        $book = Book::create($request->validated());
        return BookResource::make($book);
    }

    public function show(Book $book)
    {
        return new BookResource($book->load("category"));
    }

    public function update(BookUpdateRequest $request, Book $book)
    {
        $book->update($request->validated());
        return BookResource::make($book);
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json([
            "message" => "deleted",
        ]);
    }
}
