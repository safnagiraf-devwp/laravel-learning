<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EquipmentCard extends Component
{
    
public function __construct(
    public string $name,
    public string $model,
    public string $manufacturer,
    public int $year,
    public int $price,
    public string $availability
) {
    //
}


    public function render(): View|Closure|string
    {
        return view('components.equipment-card');
    }
}
