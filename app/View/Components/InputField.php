<?php

namespace App\View\Components;

use Illuminate\View\Component;

class InputField extends Component
{
    public $id;          // ID base para os elementos
    public $nameField;   // Nome do campo de nome
    public $label;       // Label exibido
    public $placeholder; // Placeholder do campo de nome
    public $endpoint;    // Endpoint da busca
    public $disabled;
    public $size;
    public $type;
    public $valueInput;

    public function __construct(
        $id,
        $nameField,
        $label,
        $endpoint,
        $placeholder = '',
        $disabled = false,
        $size = '',
        $type = 'Text',
        $valueInput = ''
    ) {
        $this->id = $id;
        $this->nameField = $nameField;
        $this->label = $label;
        $this->endpoint = $endpoint;
        $this->placeholder = $placeholder;
        $this->disabled = $disabled;
        $this->size = $size;
        $this->type = $type;
        $this->valueInput = $valueInput;
    }

    public function render()
    {
        return view('components.input-field');
    }
}
