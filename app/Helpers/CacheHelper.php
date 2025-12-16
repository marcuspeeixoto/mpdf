<?php
declare(strict_types=1);
namespace App\Helpers;
use Cache;

class CacheHelper implements CacheHelperInterface
{
    /**
     * Resolve o armazenamento de cache mais seguro disponível.
     * Prioridade: 'apc' somente se as funções APCu/APC existirem; caso contrário, 'file' se configurado; caso contrário, 'array'.
     */
    private static function resolveStore(?string $drive = null): string
    {
        if (!empty($drive)) {
            return $drive;
        }

        $apcAvailable = function_exists('apcu_fetch') || function_exists('apc_fetch');
        if ($apcAvailable) {
            try {
                Cache::store('apc');
                return 'apc';
            } catch (\Throwable $e) {

            }
        }

        try {
            Cache::store('file');
            return 'file';
        } catch (\Throwable $e) {

        }

        return 'array';
    }

    public static function set(string $key, string $value, ?string $drive = null): bool
    {
        $store = self::resolveStore($drive);
        return Cache::store($store)->put($key, $value);
    }

    public static function get(string $key, ?string $drive = null)
    {
        $store = self::resolveStore($drive);
        return Cache::store($store)->get($key, false);
    }

    public static function remove(string $key, ?string $drive = null): bool
    {
        $store = self::resolveStore($drive);
        return Cache::store($store)->forget($key);
    }
}
