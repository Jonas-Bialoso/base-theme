# Base Theme

Tema **starter** para WordPress — a engenharia reutilizável que se repete em todo
projeto, pronta e testada. Por projeto você troca o **design** (`assets/css/main.css`
+ markup das seções vindos do Figma); toda a infraestrutura já vem pronta.

## O que vem pronto
- **Options page completo** (menu "Tema"): contato (telefone, e-mail, WhatsApp,
  endereço), **todas as redes sociais**, links + textos dos **botões principais**.
  Leitura: `bsx_opt('chave')`. Botões externos já abrem em nova guia.
- **CPTs**: Depoimentos (`bsx_testimonial`, com vídeo YouTube/Vimeo/mp4 + carrossel)
  e Logos (`bsx_logo`, faixa de clientes).
- **Blog** com filtros (categoria/ordenar/busca) e **paginação via AJAX**.
- **theme.js** (enfileirado, robusto): menu mobile, scroll-reveal, header sticky,
  carrossel de depoimentos + player de vídeo, filtros do blog. Tudo isolado de
  `<script>` inline (não quebra com otimizador/cache).
- **Cache-bust por nome de arquivo** (`main.<mtime>.css`) — sobrevive a otimizadores
  que removem `?ver=`. **HTML não-cacheável** no front (alterações não "somem").
- **Seeder** one-shot: cria páginas (Início/Sobre/Blog/Contato/Privacidade), posts
  + categorias de exemplo, depoimentos e logos, menu principal e define a home.
- Templates: `front-page`, `page`, `single`, `page-blog`, `page-legal`, `category`,
  `author`, `search`, `index`.
- **Git Updater** configurado (`style.css`) + Action que publica release ao dar tag.

## Começar um projeto novo
1. **Fork/clone** este repo com o nome do projeto.
2. Rode o setup pra renomear o prefixo placeholder `bsx`:
   ```
   node setup.js <prefixo> "Nome do Tema" "owner/repo-do-projeto"
   # ex.: node setup.js clinica "Clínica X" "Jonas-Bialoso/clinica-x-theme"
   ```
3. Instale o tema no WordPress e **ative** (o seeder popula tudo na ativação).
4. Configure **Tema → Configurações** (contato, redes, botões).
5. Cole o **design do Figma**: substitua `assets/css/main.css` e ajuste o markup
   das seções nos templates conforme as telas.
6. (Opcional) Cadastre Depoimentos e Logos no admin.

## Prefixo / tokens
Todo o código usa o prefixo placeholder **`bsx`** (e `BSX` em constantes). O
`setup.js` substitui por todo o tema. Sem rodar o setup, o tema funciona como
`bsx` mesmo.

## Atualização automática (Git Updater)
- Instale o plugin **Git Updater** no WordPress do cliente.
- O `style.css` já tem `GitHub Theme URI` apontando pro repo.
- Fluxo: suba a versão em `style.css`, `git tag vX.Y.Z && git push --tags` → a
  Action publica um Release → o painel do WP mostra o update → 1 clique.
