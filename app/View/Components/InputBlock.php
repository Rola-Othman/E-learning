<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class InputBlock extends Component
{
    /**
     * الليبل هنا اختياري ممكن امرره وممكن لا
     * Create a new component instance.
     */
    public function __construct(public $name, 
    public $label = '', 
    public $placeholder = '', 
    public $value = '')
    {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input-block');
    }
}
