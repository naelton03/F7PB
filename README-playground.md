# F7PB MVP no WordPress Playground (IMPORTAÇÃO CORRETA)

Se o Playground falha ao importar tema, normalmente é porque o ZIP não está no formato esperado.

## Formato obrigatório do ZIP
O arquivo precisa ter **uma pasta raiz do tema**, por exemplo:

- `f7pb-mvp/style.css`
- `f7pb-mvp/functions.php`
- `f7pb-mvp/header.php`
- ...

> O Playground costuma falhar quando você envia ZIP com arquivos soltos na raiz.

## 1) Gerar ZIP pronto para Playground
No repositório, execute:

```bash
./build-theme-zip.sh
```

Isso gera:

- `dist/f7pb-mvp.zip`

## 2) Importar no Playground
1. Acesse: https://playground.wordpress.net/
2. Vá em **Tools → Import Theme**.
3. Selecione o arquivo `dist/f7pb-mvp.zip`.
4. Ative o tema **F7PB MVP**.

## 3) Instalar ACF (recomendado)
1. Vá em **Plugins → Add New**.
2. Instale e ative **Advanced Custom Fields (ACF)**.

> O tema possui fallback para não quebrar sem ACF, mas os campos avançados do MVP ficam completos com ACF.

## 4) Configurar páginas
Crie as páginas:
- **Campeonato** usando template "Campeonato"
- **Clubes** usando template "Clubes"

Em **Settings → Reading**, defina:
- Homepage: uma página estática (ou use posts mais recentes com `front-page.php`).

## 5) Cadastrar dados de teste
1. Em **Times**, crie times e atribua Grupo A/B.
2. Em **Atletas**, vincule cada atleta a um time (`time_vinculado`).
3. Em **Partidas**, preencha mandante/visitante, placares, data/hora e local.
4. Em **Notícias**, publique ao menos 3 notícias com imagem destacada.

## 6) Validar frontend
- Home: carrossel de 3 notícias + próximos jogos.
- Campeonato: abas de classificação/calendário/artilharia sem recarregar.
- Clubes: grid de escudos.
- Página do time: elenco filtrado.

## 7) Permalinks
Se alguma rota não abrir:
- **Settings → Permalinks → Save Changes**.

## CI / Pipeline para gerar o ZIP
Este repositório possui uma pipeline em `.github/workflows/build-theme-zip.yml` que:
1. Valida estrutura mínima do tema (`f7pb-mvp/style.css` e `f7pb-mvp/functions.php`).
2. Executa `./build-theme-zip.sh`.
3. Publica o arquivo `dist/f7pb-mvp.zip` como artifact (`f7pb-mvp-theme-zip`).

Você pode baixar o ZIP pronto direto nos artifacts da execução do GitHub Actions.
