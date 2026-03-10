# F7PB MVP no WordPress Playground

## 1) Subir tema no Playground
1. Acesse https://playground.wordpress.net/
2. Abra **Tools → Import Theme** e envie um ZIP com estes arquivos do tema.
3. Ative o tema **F7PB MVP**.

## 2) Instalar plugin necessário
1. Vá em **Plugins → Add New**.
2. Instale e ative **Advanced Custom Fields (ACF)**.

> O tema funciona sem quebrar se o ACF não estiver ativo, mas os campos avançados do MVP aparecem corretamente com ACF.

## 3) Configurar páginas
Crie as páginas:
- **Campeonato** usando template "Campeonato"
- **Clubes** usando template "Clubes"

Em **Settings → Reading**, defina:
- Homepage: uma página estática (ou use posts mais recentes com `front-page.php` presente).

## 4) Cadastrar dados de teste
1. Em **Times**, crie times e atribua Grupo A/B.
2. Em **Atletas**, vincule cada atleta a um time no campo `time_vinculado`.
3. Em **Partidas**, preencha mandante/visitante, placares, data/hora e local.
4. Em **Notícias**, publique ao menos 3 notícias com imagem destacada.

## 5) Validar frontend
- Home: carrossel de 3 notícias e próximos jogos.
- Campeonato: abas de classificação/calendário/artilharia sem recarregar.
- Clubes: grid de escudos.
- Página do time: elenco filtrado.

## 6) Permalinks
Se alguma rota não abrir, vá em **Settings → Permalinks** e clique em **Save Changes**.
