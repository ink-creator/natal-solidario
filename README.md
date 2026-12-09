<div align="center">
  <h1>Natal Solidário</h1>
  <p><strong>Mais organização para transformar solidariedade em ação.</strong></p>
  <p>Uma plataforma para apoiar campanhas de arrecadação e aproximar comunidades escolares de quem precisa.</p>
</div>

---

## Sobre o projeto

O Natal Solidário foi criado para ajudar escolas e instituições de ensino a organizar campanhas solidárias de fim de ano. A plataforma reúne em um só lugar as metas de arrecadação e a participação das turmas, facilitando a mobilização da comunidade escolar em torno de um objetivo comum.

Com as informações organizadas, a equipe responsável pode acompanhar a campanha com mais clareza, enquanto as turmas têm um espaço dedicado para contribuir.

## O que a plataforma oferece

- Organização de campanhas e metas de arrecadação.
- Acompanhamento das contribuições das turmas.
- Espaços dedicados à administração e à participação escolar.
- Uma visão centralizada para apoiar o planejamento da campanha.

## Para quem é

O projeto é voltado a escolas, instituições de ensino e grupos que desejam coordenar uma campanha de arrecadação com a participação de diferentes turmas.

---

## Baixar e executar

### Requisitos

- PHP 8.2 ou superior e Composer.
- Node.js e npm.
- MySQL.

### Instalação

Clone o repositório e instale as dependências do PHP:

```powershell
git clone https://github.com/ink-creator/natal-solidario.git
Set-Location natal-solidario
composer install
Copy-Item .env.example .env
```

Crie um banco de dados MySQL e edite o arquivo `.env` com os dados de conexão e o e-mail administrativo. Gere também o hash da senha administrativa:

```powershell
php artisan key:generate
php artisan tinker
```

No Tinker, gere o hash:

```php
Illuminate\Support\Facades\Hash::make('defina-uma-senha-forte')
```

Copie o resultado para `ADMIN_PASSWORD_HASH` no `.env` e configure `ADMIN_EMAIL` com o e-mail administrativo desejado. Depois, prepare o banco e instale as dependências da interface:

```powershell
php artisan migrate
npm install
```

### Iniciar

Inicie a aplicação:

```powershell
composer run dev
```

Abra [http://localhost:8000](http://localhost:8000) no navegador. Para encerrar, use `Ctrl+C` no terminal.
