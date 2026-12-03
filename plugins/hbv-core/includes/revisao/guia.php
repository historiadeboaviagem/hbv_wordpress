<?php
/**
 * Guia do revisor, exibido na tela "Revisão editorial" (bloco recolhível).
 *
 * Conteúdo fixo, escrito para quem revisa. Fica visível mesmo quando não há casos pendentes.
 * Situação descrita: 02/12/2026.
 *
 * @package hbv-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Imprime o guia do revisor como bloco recolhível.
 */
function hbv_revisao_guia() {
	?>
	<details class="hbv-revisao-guia">
		<summary><strong>Guia do revisor</strong>: o que é esta tela, o que já foi feito automaticamente e o que ainda depende de você</summary>
		<div class="hbv-revisao-guia-corpo">

			<h3>1. Resumo (situação de 02/12/2026)</h3>
			<ul>
				<li>O acervo foi importado do site antigo. Muitos links dos textos apontavam para endereços que mudaram.</li>
				<li><strong>Já resolvido automaticamente:</strong> os links antigos foram ligados ao destino certo por uma tabela de redirecionamentos (seção 3). São 1.981 caminhos.</li>
				<li><strong>Verificado:</strong> os caminhos citados nos textos abrem, sem 404, na conferência de 02/12/2026.</li>
				<li><strong>Já publicado:</strong> três discografias que estavam em rascunho (seção 4).</li>
				<li><strong>Depende de você:</strong> decisões de grafia e de destino listadas na seção 5.</li>
			</ul>
			<p>Nada precisa ser feito para o site funcionar hoje. As pendências são decisões editoriais.</p>

			<h3>2. O que esta tela cobre e o que não cobre</h3>
			<p>A lista acima trata de <strong>casos de conteúdo</strong>: papel de uma biografia, data que não bate, link sem destino, obra sem capa, possível duplicado, e conteúdo novo que aguarda aprovação. Cada caso tem uma evidência e uma sugestão, e você decide.</p>
			<p><strong>Os redirecionamentos da seção 3 não aparecem na lista.</strong> Eles já foram aplicados por uma tabela técnica. Por isso este guia existe.</p>

			<h3>3. Redirecionamentos já aplicados (automáticos)</h3>
			<p>Cada entrada leva um endereço antigo ao destino atual. Se o endereço antigo aparecer num texto, a visita cai no destino em vez de numa página 404.</p>
			<table class="hbv-revisao-guia-tabela">
				<thead><tr><th>Grupo</th><th>Quantidade</th><th>Critério</th><th>O que conferir</th></tr></thead>
				<tbody>
					<tr><td>Imagem (página de anexo) → arquivo da imagem</td><td>1.874</td><td>Ligado ao anexo novo pelo ID original.</td><td>Nada.</td></tr>
					<tr><td>Anexo com ID original</td><td>37</td><td>Mesmo ID no XML do site atual.</td><td>Nada.</td></tr>
					<tr><td>Post pelo slug exato</td><td>8</td><td>O nome do post é igual ao último trecho do endereço. Não se conferiu o pai.</td><td><strong>Conferir</strong> (lista abaixo).</td></tr>
					<tr><td>Imagem com página pai</td><td>25</td><td>O destino é a página do pai, onde a imagem aparece.</td><td>Confirmar que a imagem pertence àquela página.</td></tr>
					<tr><td>Página de autor (bibliografia ou discografia dividida)</td><td>11</td><td>O link vai para a página do autor, que lista as obras.</td><td>Conferir a grafia do nome.</td></tr>
					<tr><td>Entidades que existem no site atual com outro nome</td><td>23</td><td>Capelas, pessoas, escolas, instituto, logradouros, ginásio, luzia.</td><td>Ver seção 5.</td></tr>
					<tr><td>Discografias publicadas (seção 4)</td><td>3</td><td>Dois endereços antigos levam às discografias publicadas; o do Yago leva à imagem da capa.</td><td>Nada.</td></tr>
				</tbody>
			</table>

			<p><strong>Os 8 posts</strong>: o destino foi escolhido pelo nome e conferido por uma pessoa em 02/12/2026. Todos estão corretos.</p>
			<ul>
				<li><code>/bairro-recreio/conjunto-cohab/</code> → lugar <code>conjunto-cohab</code></li>
				<li><code>/domingos-da-costa/rua-sabino-pereira-lima/</code> → logradouro <code>rua-sabino-pereira-lima</code></li>
				<li><code>/escola-de-ensino-fundamental-antonio-facundo-carneiro/…</code> → instituição <code>escola-de-ensino-fundamental-antonio-facundo-carneiro</code></li>
				<li><code>/francisco-jonas-de-oliveira-vieira/camara/</code> → lugar <code>camara</code></li>
				<li><code>/jatoba/salva-terra/</code> → lugar <code>salva-terra</code></li>
				<li><code>/yago-nunes/de-um-jeito-diferente/</code>, <code>/yago-nunes/forrozim-de-vaquejada/</code> e <code>/yago-nunes/macetin/</code> → obras de mesmo nome</li>
			</ul>

			<h3>4. Discografias publicadas em 02/12/2026</h3>
			<p>Estes três conteúdos estavam como <strong>rascunho</strong> na homologação e foram publicados. O texto foi conferido com a versão da produção: está completo (as diferenças são de formatação e, provavelmente, um endereço trocado pela migração, não conferido linha a linha).</p>
			<table class="hbv-revisao-guia-tabela">
				<thead><tr><th>Conteúdo</th><th>Endereço antigo</th><th>Vai para</th></tr></thead>
				<tbody>
					<tr><td>Anselmo Pereira Ribeiro - Anselmo SÓS (Discografia)</td><td><code>/anselmo-pereira-anselmo-sos-discografia/</code></td><td><code>/anselmo-pereira-ribeiro-anselmo-sos-discografia/</code></td></tr>
					<tr><td>Israel Alves de Salles (Discografia)</td><td><code>/israel-alves-de-sales-discografia/</code></td><td><code>/israel-alves-de-salles-discografia/</code></td></tr>
					<tr><td>Yago Nunes da Silva (Discografia)</td><td><code>/yago-nunes/yago-nunes-3/</code></td><td>Imagem da capa (decisão: o endereço antigo leva à imagem, não ao texto da discografia)</td></tr>
				</tbody>
			</table>
			<p><strong>Atenção:</strong> como são do tipo <em>post</em>, os três aparecem nas listagens e no feed do blog. Os tipos de conteúdo do acervo não aparecem ali. Se isso não for desejado, a decisão é editorial e pode ser revista.</p>
			<p>A discografia do Yago continua publicada em <code>/yago-nunes-da-silva-discografia/</code>, mas nenhum endereço antigo leva a ela.</p>

			<h3>5. Decisões para o revisor</h3>
			<p>Estes itens ficam para o revisor resolver: confirmar ou corrigir o destino indicado e registrar a decisão.</p>
			<table class="hbv-revisao-guia-tabela">
				<thead><tr><th>Tema</th><th>Situação</th><th>Decisão</th></tr></thead>
				<tbody>
					<tr><td>Escola David Vieira da Silva</td><td>A escola mudou de nome: era Escola Municipal de Ensino Fundamental; hoje é Escola Estadual de Educação Profissional. A página ainda leva o nome antigo.</td><td>Título trocado para o nome atual (opção A, em 02/12/2026). O endereço da página foi mantido. Confirmar a página com o nome novo.</td></tr>
										<tr><td>Duas capelas</td><td>Ligadas pelo nome do texto do link: Nossa Senhora do Carmo (Barreira Branca) e Nossa Senhora Auxiliadora (Santa Terezinha).</td><td>Confirmar que são as mesmas capelas.</td></tr>
					<tr><td>Rua Aprígio Gonçalves de Lima</td><td>O link é uma imagem sob a rua; foi para a página da rua. Na página, a grafia é "Gonçalo".</td><td>Confirmar.</td></tr>
					<tr><td>Théophfilo da Costa Oliveira</td><td>Grafia estranha no site atual; ligado pelo nome do link.</td><td>Confirmar que é a mesma pessoa.</td></tr>
<tr><td>Imagem quebrada na Travessa Joaquim Vieira Lima</td><td>A imagem <code>SAM_1569.jpg</code>, usada no texto, não existe mais no site (404).</td><td>Escolher outra imagem para o texto.</td></tr>
						<tr><td>Endereços <code>/olho-dagua/</code> e <code>/triunfo/</code></td><td>Não estão mapeados. Hoje abrem porque o WordPress adivinha o destino pelo começo do nome: <code>/triunfo/</code> cai em Triunfo (<code>triunfo-2</code>), e <code>/olho-dagua/</code> cai em Olho d'Água da Timbaúba, que pode não ser o lugar certo. Usados em Distrito de Boa Viagem, Tamanduá, Carobas e Poço do Serrote.</td><td>Confirmar o destino de cada um e, se for o caso, mapear.</td></tr>
						<tr><td>Obra duplicada: Boa Viagem, conhecer, amar e defender</td><td>Há dois cadastros com o mesmo título (IDs 90226 e 90228), cada um com um dos autores: Gerarda Alves Franco e Maria Dias Cavalcante Vieira. O autor do ID 90226 está sem vírgula ("GERARDA ALVES FRANCO"), o que faz a citação sair com o nome inteiro em maiúsculas. Os 162 fatos citam o ID 90226.</td><td>Unificar em um cadastro com os dois autores, no formato SOBRENOME, Nome. Depois, trocar a citação dos fatos para o cadastro que ficar. Conferir a grafia do título de Memórias de Minha Terra (ID 90172, cadastrada como "Memórias da minha terra").</td></tr>
						<tr><td>Nome em citações bibliográficas dos autores</td><td>Os autores de obras bibliográficas (livros, artigos, dissertações etc.) precisam do campo "Nome em citações bibliográficas" no cadastro de Autoria, no formato SOBRENOME, Nome. Sem ele, a citação sai com o nome inteiro em maiúsculas. A ordem dos autores é a ordem em que foram informados na caixa Autoria.</td><td>Preencher o campo para cada autor de obra bibliográfica e conferir a ordem na caixa Autoria.</td></tr>
						<tr><td>Áudio dos hinos com defeito</td><td>O código do áudio ficou com <code>%22</code> colado no endereço do MP3 e com <code>&amp;quot;</code> no lugar das aspas, por causa da troca de endereços da migração. Corrigido em 02/12/2026 em 6 posts: Escola David Vieira da Silva (23406), Instituto de Educação Paulo Moody Davidson (5511), Escola José Adauto Sales (8115), Escola Padre Antônio Correia (9076), Loja Maçônica Cavaleiros do Amor nº 79 (20963) e Capítulo DeMolay Príncipe do Amor nº 899 (24331). Os arquivos MP3 respondem.</td><td>Nada. Ouvir cada player uma vez, se quiser conferir.</td></tr>
									<tr><td>Biografias criadas a partir de logradouros (14)</td><td>Foram criadas como rascunho só com o nome, a partir do campo de homenageado de 14 logradouros. Estão ligadas aos logradouros.</td><td>Completar cada biografia com o texto e publicar. Confirmar que cada uma é a pessoa certa.</td></tr>
					<tr><td>Cinco invocações religiosas</td><td>Nossa Senhora da Guia, Nossa Senhora de Nazaré, Nossa Senhora do Carmo, Nossa Senhora do Perpétuo Socorro e São Pedro. Não são pessoas, por isso não têm biografia e mantêm o texto no campo de homenageado.</td><td>Decidir se permanecem assim ou se recebem outro tratamento.</td></tr>
					<tr><td>Leis de denominação em texto livre (801 logradouros)</td><td>O campo Lei de denominação ainda é texto livre. As normas já estão cadastradas quando forem importadas.</td><td>Para cada logradouro, importar a norma pela busca de normas e citá-la pelo botão Citar norma. Confirmar o número da lei em cada caso.</td></tr>
					<tr><td>Citações de normas no texto</td><td>Uma norma citada no texto deve ser ligada ao cadastro, para aparecer em Citada em e nas referências.</td><td>Substituir a menção em texto por uma citação, usando o botão Citar norma no editor. Ex.: Lei 414/1984 no logradouro Adalgisa Fragoso Vieira.</td></tr>
					<tr><td>Referências da página</td><td>A lista de referências aparece só quando marcada.</td><td>Depois de revisar as normas citadas e os textos, marcar Mostrar a lista de referências no cadastro.</td></tr>
					<tr><td>Normas automáticas que você editar</td><td>Ao alterar número, ano, data, tipo, esfera, ementa ou links de uma norma importada, ela passa a Manual e deixa de ser atualizada pela fonte.</td><td>Ciente: confirmar se a alteração é intencional antes de salvar.</td></tr>
				</tbody>
			</table>

			<h3>6. Glossário</h3>
			<ul>
				<li><strong>Homologação:</strong> cópia de teste, onde a migração foi feita. Não é o site público.</li>
				<li><strong>Produção:</strong> o site público. Não foi alterado.</li>
				<li><strong>Rascunho:</strong> conteúdo salvo que não aparece para visitantes; responde 404 ao público.</li>
				<li><strong>Endereço antigo:</strong> endereço do site anterior que aparece nos textos.</li>
				<li><strong>Página de autor:</strong> termo de autoria, que lista as obras da pessoa.</li>
			</ul>

		</div>
	</details>
	<?php
}
