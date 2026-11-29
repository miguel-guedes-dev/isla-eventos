1.routes/web.php
2.a pasta é resources/views e a view da página de boas-vindas chama-se welcome
3.o nome está em .env e não vai para o github porque tem dados sensivéis como dados de acesso e palavras passes
Ao apagar o ; de uma das rotas dá o erro 500
Ao abrir /eventos/3 codigo 200
Ao abrir /eventos/99 codigo 404
Ao abrir /eventos/abc codigo 404 e não chega a entrar na funçao porque depois de eventos a funcção está á espera de um numero
Sem o whereNumber('id'), e com /eventos/{id} escrita antes de /eventos/proximos, o Laravel apanhava “proximos” como se fosse o valor de {id}, por ser a primeira rota a encaixar. Como a função espera int $id, e “proximos” não é um número, dava erro (TypeError) em vez de mostrar a lista de próximos eventos.

PL03 - Desafio: porque é que /eventos/tipo/{tipo} não entra em conflito com /eventos/{id}?
Não entram em conflito porque o {id} só serve endereços com 2 segmentos (/eventos/3), enquanto /eventos/tipo/{tipo} tem 3 segmentos. Além disso, o {id} está restringido a números com whereNumber.

PL04 - E1: título com <script> usando {{ }}
Na listagem aparece o texto do script escrito no ecrã, como texto normal, e não aparece nenhum alerta. No código-fonte (Ctrl+U) está escrito &lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;. Isto acontece porque o {{ }} escapa os caracteres especiais (< passa a &lt;, > passa a &gt;, " passa a &quot;), por isso o browser mostra-os como texto e não os executa como código.

PL04 - E2: o mesmo título com {!! !!}
O alerta "XSS" aparece no ecrã e o script é executado. O texto do script não aparece na página, só o resto do título. Isto acontece porque o {!! !!} não escapa nada, por isso o browser recebe a etiqueta <script> como HTML verdadeiro e executa o código. Se o título viesse de um utilizador, qualquer pessoa podia pôr código malicioso na página (XSS). Por isso o {!! !!} nunca leva dados que vieram de utilizadores.

PL04 - Desafio: diferença entre @push/@stack e @section/@yield
O @section/@yield serve para preencher um buraco com nome no layout: o layout tem o @yield('conteudo') e cada página define o seu @section('conteudo'), que ocupa esse sítio. Cada página só preenche o seu buraco uma vez. Uso-o para o que cada página tem de diferente e que existe sempre, como o título e o conteúdo principal.
O @push/@stack serve para acrescentar coisas a uma pilha: o layout tem o @stack('estilos') e várias páginas ou componentes podem fazer @push('estilos'), e tudo o que for empilhado aparece lá, uma coisa a seguir à outra, sem se substituírem. Uso-o para extras opcionais que só algumas páginas precisam, como estilos (CSS) ou scripts (JavaScript) específicos de uma página.

PL05 - A3: o erro das sessões
Primeira linha do erro: SQLSTATE[42S02]: Base table or view not found: 1146 Table 'isla_eventos.sessions' doesn't exist (Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: isla_eventos, SQL: select * from `sessions` where `id` = LIZSwYsvppT2sTWu83J5evhPQr2UoQsKzuknl5Hr limit 1)
O Laravel procura a tabela sessions porque no .env o SESSION_DRIVER é database, ou seja, as sessões são guardadas numa tabela da base de dados, e como a base isla_eventos é nova e está vazia, essa tabela ainda não existe (só passa a existir depois de correr o php artisan migrate).

PL05 - A4: as tabelas do Laravel
Depois do php artisan migrate a página voltou a funcionar. A base de dados tem 9 tabelas (contadas com php artisan tinker --execute="echo count(DB::select('SHOW TABLES'));"), e no phpMyAdmin são as mesmas 9. O php artisan db:show deu erro (Table 'performance_schema.session_status' doesn't exist) porque o MySQL do XAMPP não tem essa tabela de sistema, que o db:show consulta para contar as ligações; a ligação à base de dados em si está bem.

PL05 - B2: a tabela eventos
No phpMyAdmin, a coluna titulo ficou varchar(150), a coluna data ficou date e a coluna vagas ficou smallint(5) UNSIGNED. O vagas é unsigned porque um número de vagas nunca pode ser negativo; assim a coluna só aceita valores de 0 para cima (0 a 65535), em vez de -32768 a 32767.

PL05 - B3: status e rollback
No migrate:status a migration create_eventos_table ficou no lote (batch) 2; as três migrations que já vinham com o Laravel (users, cache e jobs) estão no lote 1. O php artisan migrate:rollback desfaz o último lote, por isso a tabela eventos desapareceu do phpMyAdmin. O método da migration que foi chamado foi o down(), que faz Schema::dropIfExists('eventos'). Depois o php artisan migrate voltou a criar a tabela (método up()).

PL05 - C2: os ids do seeder
Depois do php artisan db:seed --class=EventoSeeder ficaram os cinco eventos na tabela, e a base de dados deu os ids pela ordem em que foram inseridos: Workshop de Laravel = 1, Palestra: Carreiras em Cibersegurança = 2, Hackathon ISLA 24h = 3, Git e GitHub para iniciantes = 4 e Conversa com antigos alunos DWDM = 5.

PL05 - C3: migrate:fresh --seed
O php artisan migrate:fresh --seed faz, por ordem: 1) apaga todas as tabelas da base de dados, 2) corre todas as migrations outra vez (método up()), recriando as tabelas vazias, e 3) corre o DatabaseSeeder (por causa do --seed), que chama o EventoSeeder e volta a inserir os cinco eventos. Nunca o correria num servidor com inscrições reais porque apaga todos os dados da base de dados, incluindo as inscrições, e só voltam os dados de exemplo do seeder, por isso perdiam-se dados reais para sempre.

PL05 - D3: o erro do stdClass
Erro na página inicial: Error - Cannot use object of type stdClass as array (resources\views\components\cartao-evento.blade.php:4). Acontece porque o Query Builder devolve cada linha da tabela como um objeto (stdClass) e não como um array, e a view ainda lia os dados com $evento['tipo'] (sintaxe de array); com objetos tem de ser $evento->tipo.

PL05 - D4: códigos HTTP
/ = 200
/eventos = 200
/eventos?tipo=workshop = 200
/eventos?tipo=xpto = 200 (a página abre normalmente e mostra o alerta "Não há eventos para mostrar", porque o filtro só devolve uma lista vazia, não é erro)
/eventos/2 = 200 (mostra o alerta "Este evento está esgotado", porque tem 120 inscritos em 120 vagas)
/eventos/99 = 404 (o find devolve null e o controller faz abort(404))
/eventos/tipo/xpto = 404 (a lista vem vazia e o controller faz abort(404))
Ao mudar o título de um evento no phpMyAdmin e recarregar, a página mostra o título novo sem mexer em código, porque os dados vêm da base de dados.

PL05 - D5: a injeção que não acontece
Em /eventos?tipo=' OR '1'='1 não aparece nenhum evento (aparece o alerta "Não há eventos para mostrar"), porque o texto é tratado só como um valor a comparar com a coluna tipo e nenhum evento tem esse tipo. O SQL gerado é: select * from `eventos` where `tipo` = ?. O ? é um marcador (placeholder): o valor vai separado da query, por isso a base de dados trata-o sempre como dados e nunca como código SQL, e o ' OR '1'='1 não consegue alterar a query. É assim que o Query Builder protege contra injeção de SQL.

PL05 - Desafio: porque é que o EventosAleatoriosSeeder não deve correr sempre
Porque insere 20 eventos inventados (títulos sem sentido, datas e inscritos aleatórios) sempre que é executado, por isso só serve para testes e desenvolvimento. Se corresse sempre, por exemplo no DatabaseSeeder ou num servidor a sério, enchia a base de dados com eventos falsos, que apareciam aos utilizadores misturados com os reais, e cada vez que corresse acrescentava mais 20, por isso é que só se corre à mão, com --class.

PL06 - A2: que tabela?
(new App\Models\Evento)->getTable() dá "eventos". Str::plural('local') dá "locals" e Str::plural('autor') dá "autors", porque o Laravel faz o plural em inglês (acrescenta um s). Se o modelo se chamasse Local, o Laravel ia procurar a tabela "locals" e a tabela verdadeira, "locais", não era encontrada (erro: Table 'locals' doesn't exist). Resolve-se com #[Table('locais')] por cima da classe, que diz ao modelo o nome certo da tabela.

PL06 - B3: porque é que o TipoSeeder corre antes do EventoSeeder
Porque cada evento tem uma chave estrangeira (tipo_id) que aponta para a tabela tipos, e o EventoSeeder vai buscar os ids dos tipos com Tipo::pluck('id', 'slug'). Se o EventoSeeder corresse primeiro, a tabela tipos ainda estava vazia, por isso $tipos['workshop'] não existia (erro) e não havia tipos a que ligar os eventos. Primeiro têm de existir os tipos (o lado "um"), e só depois os eventos (o lado "muitos").
