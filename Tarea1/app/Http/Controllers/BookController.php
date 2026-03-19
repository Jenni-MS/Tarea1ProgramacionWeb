<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
 
class BookController extends Controller
{
    private $books = [
        1 => [
            'id' => 1,
            'title' => 'Operating System Concepts',
            'edition' => '9th',
            'copyright' => 2012,
            'language' => 'ENGLISH',
            'pages' => 976,
            'author_id' => 1,
            'author' => 'Abraham Silberschatz',
            'publisher_id' => 1,
            'publisher' => 'John Wiley & Sons',
        ],
        2 => [
            'id' => 2,
            'title' => 'Database System Concepts',
            'edition' => '6th',
            'copyright' => 2010,
            'language' => 'ENGLISH',
            'pages' => 1376,
            'author_id' => 1,
            'author' => 'Abraham Silberschatz',
            'publisher_id' => 1,
            'publisher' => 'John Wiley & Sons',
        ],
        3 => [
            'id' => 3,
            'title' => 'Computer Networks',
            'edition' => '5th',
            'copyright' => 2010,
            'language' => 'ENGLISH',
            'pages' => 960,
            'author_id' => 2,
            'author' => 'Andrew S. Tanenbaum',
            'publisher_id' => 2,
            'publisher' => 'Pearson Education',
        ],
        4 => [
            'id' => 4,
            'title' => 'Modern Operating Systems',
            'edition' => '4th',
            'copyright' => 2014,
            'language' => 'ENGLISH',
            'pages' => 1136,
            'author_id' => 2,
            'author' => 'Andrew S. Tanenbaum',
            'publisher_id' => 2,
            'publisher' => 'Pearson Education',
        ],
    ];
 
    public function index()
    {
        return view('books.index', ['books' => $this->books]);
    }
 
    public function show($id)
    {
        $id = (int) $id;
        if (!isset($this->books[$id])) {
            abort(404);
        }
        return view('books.show', ['book' => $this->books[$id]]);
    }
}