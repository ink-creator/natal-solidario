# Natal Solidário

Aplicação Laravel para solicitar e aprovar o acesso das turmas ao projeto.

## Configuração

Configure no `.env` as credenciais do MySQL e as credenciais administrativas:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=natal_solidario
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
ADMIN_EMAIL=admin@instituicao.edu.br
ADMIN_PASSWORD_HASH='$2y$...'
```

Gere o hash da senha administrativa com o Laravel e copie o resultado para
`ADMIN_PASSWORD_HASH` (não coloque a senha em texto puro no `.env`):

```powershell
php artisan tinker
```

No Tinker:

```php
echo Illuminate\Support\Facades\Hash::make('defina-uma-senha-forte');
```

Em seguida, execute as migrations:

```powershell
php artisan migrate
```

Se as configurações estiverem em cache, atualize-as após alterar o `.env`:

```powershell
php artisan config:clear
```

## Executar e testar

Na primeira execução, instale as dependências de interface e inicie o Vite:

```powershell
npm install
npm run dev
```

Em outro terminal, inicie o Laravel com `php artisan serve` e abra a URL indicada. Para gerar os arquivos de interface sem manter o Vite aberto, use `npm run build`.

1. Na página inicial, escolha **Solicitar acesso**, informe turma, e-mail institucional e senha.
2. Se ainda não houver opções de turma, entre na **Área administrativa**, abra **Adicionar turmas** e cadastre os nomes que deseja disponibilizar (por exemplo, 1º, 2º e 3º Informática). Para adicionar várias de uma vez, informe um nome por linha.
3. Na solicitação, escolha uma das turmas cadastradas. Tente entrar antes da aprovação: o sistema não permitirá o acesso à área da turma.
4. Na administração, aprove a solicitação.
5. Entre novamente como turma com o e-mail institucional e a senha cadastrados; a área da turma será exibida.

Na tela **Adicionar turmas**, a administração também pode editar ou excluir opções. Renomear uma turma atualiza as solicitações e contas vinculadas. Excluir uma turma remove junto todas as solicitações e contas associadas, inclusive acessos aprovados.

## Metas de arrecadação

Na administração, abra **Metas** para cadastrar, editar ou excluir metas. Cada meta tem nome, quantidade-alvo e unidade; mínimo e máximo são opcionais. Ao criar um tópico, também é possível adicionar vários subtópicos na mesma tela. Para uma cesta, informe em cada subtópico a quantidade necessária daquele item por cesta. As turmas aprovadas veem a composição e registram separadamente quanto têm de cada item. O sistema calcula a equivalência por item (por exemplo, 10 kg para uma necessidade de 3 kg equivalem a 3 cestas e 1/3); o total de cestas possíveis é limitado pelo item com menor proporção. Nenhuma meta de exemplo é criada automaticamente. Excluir uma meta também apaga as quantidades registradas pelas turmas.

Para executar os testes automatizados:

```powershell
php artisan test
```
