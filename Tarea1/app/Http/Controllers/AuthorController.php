<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
 
class AuthorController extends Controller
{
    private $authors = [
        1 => [
            'id' => 1,
            'name' => 'Abraham Silberschatz',
            'nationality' => 'Israeli / American',
            'birth_year' => 1952,
            'fields' => 'Database Systems, Operating Systems',
            'books' => [
                ['id' => 1, 'title' => 'Operating System Concepts'],
                ['id' => 2, 'title' => 'Database System Concepts'],
            ],
        ],
        2 => [
            'id' => 2,
            'name' => 'Andrew S. Tanenbaum',
            'nationality' => 'Dutch / American',
            'birth_year' => 1944,
            'fields' => 'Distributed Computing, Operating Systems',
            'books' => [
                ['id' => 3, 'title' => 'Computer Networks'],
                ['id' => 4, 'title' => 'Modern Operating Systems'],
            ],
        ],
    ];
 
    public function index()
    {
        return view('authors.index', ['authors' => $this->authors]);
    }
 
    public function show($id)
    {
        $id = (int) $id;
        if (!isset($this->authors[$id])) {
            abort(404);
        }
        return view('authors.show', ['author' => $this->authors[$id]]);
    }
}
