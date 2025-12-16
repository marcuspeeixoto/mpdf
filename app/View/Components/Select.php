<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Select extends Component
{
    public $label;
    public $name;
    public $id;
    public $options;
    public $selected;
    public $size;

    public function __construct(
        $label = '',
        $name = 'name-select',
        $id = 'id-select',
        $options = [],
        $selected = null,
        $size = ''
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->id = $id;
        $this->options = $options;
        $this->selected = $selected;
        $this->size = $size;
    }

    public function render()
    {
        return view('components.select');
    }
}
