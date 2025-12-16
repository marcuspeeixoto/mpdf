<?php
namespace App\View\Components;

use Illuminate\View\Component;

class Autocomplete extends Component
{
    public $id;          // ID base para os elementos
    public $nameField;   // Nome do campo de nome
    public $idField;     // Nome do campo de ID
    public $label;       // Label exibido
    public $placeholder; // Placeholder do campo de nome
    public $endpoint;    // Endpoint da busca
    public $disabled;
    public $size;
    public $valueId;
    public $valueName;

    public function __construct(
        $id,
        $nameField,
        $idField,
        $label,
        $endpoint,
        $placeholder = '',
        $disabled = false,
        $size = '',
        $valueId = '',
        $valueName = ''

    ) {
        $this->id = $id;
        $this->nameField = $nameField;
        $this->idField = $idField;
        $this->label = $label;
        $this->endpoint = $endpoint;
        $this->placeholder = $placeholder;
        $this->disabled = $disabled;
        $this->size = $size;
        $this->valueId = $valueId;
        $this->valueName = $valueName;
    }

    public function render()
    {
        return view('components.autocomplete');
    }
}
