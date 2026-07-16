# Cadastro Symfony

Sistema de CRM implementado utilizando o framework `symfony/skeleton`:

```bash
$ composer create-project symfony/skeleton cadastro-symfony
```

## Listar os comandos

```bash
$ bin/console
```

## Utiizar o servidor interno do PHP

Não possui algumas funcionalidades.

O argumento `-t` especifica o *target*, para nde o servidor aponta no projeto.

```bash
$ php -S localhost:8000 -t public/
```

## Instalar servidor para auxiliar o projeto

Descontinuado!

```bash
$ composer require webserver
```

Instalar o Symfony e utlizar seu servidor:

```bash
$ symfony local:server:start
```

## Atualizar o `WSL Ubuntu`

```bash
$ sudo apt update && sudo apt upgrade -y
$ sudo apt install php php-cli php-common php-xml php-zip php-curl php-mbstring php-intl php-git git unzip -y
```

## Instalar o `Composer`

```bash
$ curl -sS https://getcomposer.org/installer | php
$ sudo mv composer.phar /usr/local/bin/composer
```

## Instalar o `Symfony`

O site oficial traz tem estes passos para `Debian/Ubuntu — APT based Linux`:

```bash
$ curl -1sLf 'https://dl.cloudsmith.io/public/symfony/stable/setup.deb.sh' | sudo -E bash
$ sudo -E bash && sudo dnf install symfony-cli
```

## Iniciar o servidor do `Symfony`

Iniciar o servidor do `Symfony`:

```bash
$ symfony loca:server:start
```

Verificar o status do servidor do `Symfony`:

```bash
$ symfony loca:server:status
```

## Configurando rotas no arquivo `Yalm`

Iniciar o servidor do `Symfony` antes de prosseguir.

Verificar qual é o diretório `App\` definido em `composer.json`.

### Criar rotas em `routes.yaml`

Definir uma rota dentro do arquivo `routes.yaml`.

```yaml
index:
    path: /
    controller: App\Controller\DefaultController::index
```

Criar manualmente o controlador `DefaultController.php` no diretório `src/Controller`.

```php
<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class DefaultController
{
    public function index(Request $request): Response
    {
        $resp = new Response();
        $resp->setContent(
            json_encode(
                [
                    "recebido" => $request->query->get('nome')
                ]
            )
        );            
        $resp->setStatusCode(
            200,
            "Operação realizada com sucesso!"
        );
        
        return $resp;
    }
}
```

Os dados podem vir como:

- **Formulário/corpo de requisição tradicional (POST):** Utilizar à prpriedade `$request->request`.

```php
$request->request->get('nome');
```

- **Parâmetros da URL (GET / Query String - ex: `?nome=João`):** Utilizar a propriedade `$request->query`.

```php
$request->query->get('nome');
```

- **JSON enviado no corp da requisição (Payload):** Em uma API moderna e recebendo um JSON (ex: `{"nome": "João"}`), a melhor prática a partir do Symfony 6.3+ é usar o método `getPayload()`:

```php
$request->getPayload()->get('nome');
```

- **Uma variável definida na própria rota (Route Attributes - ex: `/usuario/{nome}`):** Utilizar a propriedade `$request->attributes`:

```php
$request->attributes->get('nome');
```

## Configurando rotas como atributos

No prompt de comandos faça a requisição das anotações:
(suporte ao antigo formato de comentários (@Route) através do ecossistema do Doctrine, a partir da versão `Symfony 6` o sistema de anotação de rota mudou, ver o exemplo)

```bash
$ composer require annotations
```

Definindo uma rota como atributo na forma antiga (esta comentado) e na forma nova:

```php
<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController
{
    // NÃO FUNCIONA A PARTIR DO SYMFONY 6
    // Cria o bloco de comentário de anotação
    /**
     * @Route("/", methods={"POST","GET"})
     */

    // Cria uma anotação na versão atual
    #[Route('/', methods: ['POST', 'GET'])]
    public function index(Request $request): Response
    {
        $resp = new Response();
        $resp->setContent(
            json_encode(
                [
                    "recebido" => $request->query->get('nome'),
                    "ip" => $request->getClientIp()
                ]
            )
        );       
        $resp->setStatusCode(
            200,
            "Operação realizada com sucesso!"
        );
        
        return $resp;
    }
}
```




