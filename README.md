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

O pacote registra os seguintes comandos `module:*`:

| Comando | Descricao |
| --- | --- |
| `php artisan module:list` | Lista os modulos encontrados, incluindo versao, status e descricao. |
| `php artisan module:show {name}` | Exibe os dados do manifesto do modulo. |
| `php artisan module:create {name} {--description=}` | Cria a estrutura inicial do modulo e seus arquivos de rotas. |
| `php artisan module:update {name} {--new-name=} {--description=}` | Atualiza a descricao e/ou renomeia o modulo. Informe pelo menos uma das opcoes. |
| `php artisan module:enable {name}` | Habilita o modulo. |
| `php artisan module:disable {name}` | Desabilita o modulo. |
| `php artisan module:delete {name} {--force}` | Exclui permanentemente o modulo e seus arquivos. Solicita confirmacao; `--force` ignora a confirmacao. |

Exemplos:

```bash
php artisan module:create Blog --description="Blog management"
php artisan module:update Blog --description="Content publishing"
php artisan module:enable Blog
php artisan module:list
```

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
