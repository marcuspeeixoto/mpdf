<?php declare(strict_types=1);

namespace App\Support\V3;

use ECidade\V3\Extension\Data;
use ECidade\V3\Extension\Manager;
use Exception;
use UsuarioSistema;

class Enable
{
    public const ExtensionV3 = 'Desktop';

    private UsuarioSistema $userLogin;
    private Manager $extensionManager;

    public function __construct($userId)
    {
        //  Configura o processo para usar mais memoria,
        // pois o processo de alterações de arquivo consome muito recurso
        ini_set('memory_limit', '-1');


        $this->userLogin = new UsuarioSistema($userId);
        $this->extensionManager =  new Manager();
    }

    /**
     * @return void
     * @throws Exception
     */
    public function execute() :void
    {

        $extensionData = Data::restore(self::ExtensionV3);

        // Não existindo, não faz nada
        if (! $extensionData) {
            return;
        }


        $this->fixFilesNeeds();
        if (! $this->extensionManager->isEnabled($this->userLogin->getLogin())) {
            $this->extensionManager->install(self::ExtensionV3, $this->userLogin->getLogin());
        }
    }

    private function fixFilesNeeds()
    {
        if (! file_exists('extension/data/extension/Desktop.data')) {
           copy(
                'extension/data/extension/Desktop.data.dist',
                'extension/data/extension/Desktop.data'
            );
        }

        if (! file_exists('extension/modification/data/modification/dbportal-v3-desktop.data')) {
            copy(
                'extension/modification/data/modification/dbportal-v3-desktop.data.dist',
                'extension/modification/data/modification/dbportal-v3-desktop.data'
            );
        }
    }
}
