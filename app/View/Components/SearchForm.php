<?php

namespace App\View\Components;

use Closure; 
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SearchForm extends Component
{ 

     public $makers;
     public $models;
     public $carTypes;
     public $cities;
     public $states;
     public $fuelTypes;
     public $action;
     public function __construct( )
     {
        //  $this->makers = $makers;
        //  $this->models = $models;
        //  $this->carTypes = $carTypes;
        //  $this->cities = $cities;
        //  $this->states = $states;
        //  $this->fuelTypes = $fuelTypes;
        //  $this->action = $action;
        //  $this->method = $method;
     }
    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.search-form');
    }
 
}
