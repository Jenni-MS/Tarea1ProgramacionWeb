<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
 
class PublisherController extends Controller
{
    private $publishers = [
        1 => [
            'id' => 1,
            'name' => 'John Wiley & Sons',
            'country' => 'United States',
            'founded' => 1807,
            'genre' => 'Academic',
            'books' => [
                ['id' => 1, 'title' => 'Operating System Concepts'],
                ['id' => 2, 'title' => 'Database System Concepts'],
            ],
        ],
        2 => [
            'id' => 2,
            'name' => 'Pearson Education',
            'country' => 'United Kingdom',
            'founded' => 1844,
            'genre' => 'Education',
            'books' => [
                ['id' => 3, 'title' => 'Computer Networks'],
                ['id' => 4, 'title' => 'Modern Operating Systems'],
            ],
        ],
    ];
 
    public function index()
    {
        return view('publishers.index', ['publishers' => $this->publishers]);
    }
 
    public function show($id)
    {
        $id = (int) $id;
        if (!isset($this->publishers[$id])) {
            abort(404);
        }
        return view('publishers.show', ['publisher' => $this->publishers[$id]]);
    }
}