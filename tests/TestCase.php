<?php

namespace Tests;

use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * ⛔ LA SUITE SÓLO CORRE CONTRA `seleccion_test` (chunk 0.3).
     *
     * `RefreshDatabase` borra y recrea todas las tablas. Si alguien corre la suite con
     * `DB_DATABASE=seleccion` (o se rompe `phpunit.xml`), se borraría la base de desarrollo. El
     * chequeo va acá, al crear la aplicación, porque es antes de que arranquen los traits.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $base = $app['config']->get('database.connections.'.$app['config']->get('database.default').'.database');

        if ($base !== AppServiceProvider::BASE_DE_PRUEBAS) {
            throw new RuntimeException(sprintf(
                'La suite sólo corre contra «%s» y está apuntando a «%s». No se corre nada: '
                .'RefreshDatabase borraría esa base. Revisá DB_DATABASE (phpunit.xml o el entorno).',
                AppServiceProvider::BASE_DE_PRUEBAS,
                $base,
            ));
        }

        return $app;
    }
}
