<?php

namespace App\View\Components;

use Illuminate\View\Component;
class ShareLink extends Component
{
    public $urlDetail;

    public function __construct($urlDetail)
    {
        $this->urlDetail = $urlDetail;
       
        
    }

    public function render()
    {
        return view('components.share-link', [
            'urlDetail' => $this->urlDetail,
          
           
            
        ]);
    }
}