<?php

namespace App\View\Components;

use Illuminate\View\Component;

class FormModalAjax extends Component
{
    public $modalId;
    public $modalTitle;
    public $modalAction;
    public $modalMethod;
    public $formAjaxSubmitLabel;
    public $formAjaxId;
    public $modalReload;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        string $modalId = 'formModal',
        string $modalTitle = 'Formulário',
        string $modalAction = '#',
        string $modalMethod = 'POST',
        string $formAjaxSubmitLabel = 'Salvar',
        string $formAjaxId = 'formModalAjax',
        string $modalReload = 'false'
    )
    {

        $this->modalId  = $modalId;
        $this->modalTitle = $modalTitle;
        $this->modalAction = $modalAction;
        $this->modalMethod = $modalMethod;
        $this->formAjaxSubmitLabel = $formAjaxSubmitLabel;
        $this->formAjaxId = $formAjaxId;
        $this->modalReload = $modalReload;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form-modal-ajax');
    }
}
