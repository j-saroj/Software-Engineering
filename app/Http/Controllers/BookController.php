<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Image;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Requests\BookRequest;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('author')->get();
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = Author::all();
        return view('books.create', compact('authors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookRequest $request)
    {
        // Log the book creation attempt
        Log::info('Attempting to create a new book', ['data' => $request->validated()]);

        try {
            $book = Book::create($request->validated());
             if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imageName = $request->user()->id.'_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $path = $file->storeAs('images/books', $imageName);
                $book->images()->create(['image' => $path]);
            }
        }

            Log::info('Book created successfully', ['book_id' => $book->id]);

            return redirect()->route('books.index')
                ->with('success', 'Book created successfully.');
        } catch (\Exception $e) {
            Log::error('Book creation failed', [
                'error' => $e->getMessage(),
                'data' => $request->validated()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create book. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::with('author')->findOrFail($id);

        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        $authors = Author::all();
        return view('books.edit', compact('book', 'authors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    // Log entry into the method
    Log::info('Book update called for ID: ' . $id);

    $book = Book::findOrFail($id);
    Log::debug('Book retrieved:', $book->toArray());

    // Check if request has files directly without using hasFile
    if ($request->has('images') && is_array($request->file('images'))) {
        foreach ($request->file('images') as $file) {
            $imageName = $request->user()->id.'_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('images/books', $imageName);
            $book->image()->create(['image' => $path]);
        }
    }

    // Log request input
    Log::debug('Request data:', $request->all());
    Log::debug('Book retrieved:', $book->toArray());

    // Log request input
    Log::debug('Request data:', $request->all());

    $request->validate([
        'title' => 'required|string|max:255',
        'isbn' => 'required|string|unique:books,isbn,' . $book->id,
        'author_id' => 'required|exists:authors,id',
        'description' => 'nullable|string',
        'published_at' => 'nullable|date'
    ]);


    $book->update($request->all());

    Log::info('Book updated successfully', [
        'book_id' => $book->id,
        'updated_data' => $request->all()
    ]);

    return redirect()->route('books.index')->with('success', 'Book updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }


    public function search(Request $request)
    {
        $query = $request->input('query');
        $books = Book::with('author')
            ->where('title', 'like', '%' . $query . '%')
            ->orWhereHas('author', function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            })
            ->get();

        return view('books.index', compact('books'));
    }


    public function detachImage(Book $book, Image $image){
        dd($book, $image);
    }
}
