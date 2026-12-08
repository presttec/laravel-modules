# Laravel Modules

[![License](https://poser.pugx.org/presttec/laravel-modules/license)](https://packagist.org/packages/presttec/laravel-modules)
[![Monthly Downloads](https://poser.pugx.org/presttec/laravel-modules/d/monthly)](https://packagist.org/packages/presttec/laravel-modules)

Estrutura base da PrestTEC para organizar e integrar modulos em aplicativos Laravel.

## Requisitos

- PHP 5.6 a 8.5
- Laravel 5.2 a 13.x instalado pelo aplicativo hospedeiro

## Instalacao

```bash
composer require presttec/laravel-modules
```

Laravel 5.5 ou superior pode descobrir automaticamente o provider:

```text
Modules\ModulesServiceProvider
```

No Laravel 5.2 a 5.4, registre-o em `config/app.php`:

```php
'providers' => [
    Modules\ModulesServiceProvider::class,
],
```

Em projetos Laravel 11 ou superior que optem por registro manual, adicione-o a `bootstrap/providers.php`.

## Configuracao

Publique o arquivo de configuracao:

```bash
php artisan vendor:publish --tag=laravel-modules-config
```

O arquivo publicado em `config/modules.php` define:

- diretorio dos modulos;
- namespace base;
- nome do arquivo de manifesto;
- carregamento exclusivo de modulos habilitados.

## Estrutura de um modulo

```text
modules/
  Blog/
    Providers/
      ServiceProvider.php
    module.json
```

Exemplo de manifesto:

```json
{
    "name": "Blog",
    "enabled": true
}
```

## Comandos Artisan

Para consultar a sintaxe, as opcoes, o comportamento e exemplos de cada comando
`module:*`, veja a
[documentacao dos comandos na Wiki](https://github.com/presttec/laravel-modules/wiki/Comandos-Artisan).

## Desenvolvimento local

Adicione o pacote como repositorio de caminho no `composer.json` da aplicacao:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../libs/presttec/laravel-modules",
            "options": {
                "symlink": true
            }
        }
    ]
}
```

Depois instale e atualize os pacotes:

```bash
composer require presttec/laravel-modules:@dev
composer dump-autoload
php artisan package:discover
```

## Seguranca

Se encontrar uma vulnerabilidade ou problema de seguranca, abra uma issue privada
com o repositorio da PrestTEC ou informe o mantenedor responsavel antes de divulgar.

## Creditos

- [PrestTEC](https://github.com/presttec)

## Licenca

Licenciado sob a [MIT License](LICENSE.md).
