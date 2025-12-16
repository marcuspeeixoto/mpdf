<?php

namespace App\View\Components\Tabs;

use Illuminate\View\Component;

class AjaxTabs extends Component
{
    /**
     * Array de abas: ['id' => ['label' => 'Texto', 'route' => 'rota.nome']]
     */
    public $tabs;

    /**
     * Aba ativa por padrão
     */
    public $activeTab;

    /**
     * Create a new component instance.
     */
    public function __construct($tabs, $activeTab = null)
    {
        $this->tabs = $tabs;
        $this->activeTab = $activeTab ?? array_key_first($tabs);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.tabs.ajax-tabs');
    }
}
