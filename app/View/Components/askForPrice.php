<?php

namespace App\View\Components;

use Illuminate\View\Component;

class askForPrice extends Component
{
   
    public $propertyTitle;

    public function __construct($propertyTitle)
    {
        $this->propertyTitle = $propertyTitle;
    }

   
    public function render()
{
    return view('components.ask-for-price', [
        'propertyTitle' => $this->propertyTitle,
    ]);
}
}
