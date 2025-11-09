<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;

class PageController extends Controller
{
    public function home() {
        $courses = Course::latest()->take(3)->get();
        return view('home', compact('courses'));
    }

    public function categories() {
        $categories = Category::all();
        return view('category', compact('categories'));
    }

    public function detail($id) {
        $category = Category::findOrFail($id);
        $courses = Course::where('category_id', $id)->get();
        return view('detail', compact('category', 'courses'));
    }

    public function writers() {
        return view('writers');
    }

    public function about() {
        return view('about');
    }
}
