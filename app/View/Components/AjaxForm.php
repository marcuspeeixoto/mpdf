<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AjaxForm extends Component
{
    public $formAjaxId;
    public $formAjaxTitle;
    public $formAjaxAction;
    public $formAjaxMethod;
    public $formAjaxSubmitLabel;

    public $slotForm;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct( string $formAjaxId = 'formModal',
                                 string $formAjaxTitle = 'Formulário',
                                 string $formAjaxAction = '#',
                                 string $formAjaxMethod = 'POST',
                                 string $formAjaxSubmitLabel = 'Salvar'
                                 )
    {
        $this->formAjaxId  = $formAjaxId;
        $this->formAjaxTitle = $formAjaxTitle;
        $this->formAjaxAction = $formAjaxAction;
        $this->formAjaxMethod = $formAjaxMethod;
        $this->formAjaxSubmitLabel = $formAjaxSubmitLabel;

    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.ajax-form');
    }
}
