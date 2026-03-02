<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CategoryCard extends Component
{
    public $image;
    public $title;
    public $link;

    public function __construct($image, $title, $link = '#')
    {
        $this->image = $image;
        $this->title = $title;
        $this->link = $link;
    }
    public function render(): View|Closure|string
    {
        return view('components.category-card');
    }
}
