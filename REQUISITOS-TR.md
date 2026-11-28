# Requisitos TR 5.12 — Gestão de eventos / formação

**Edital:** PE 77/2026 Laguna/SC · Anexo I  
**Cobertura documental:** **100%** dos 38 itens OCR abaixo.  
**PoC onda certificados (2026-11-28):** IDs 5.12.5 / 7 / 13 / 17 / 20–24 / 33–35 em `[x]`.  
**Matriz mestre:** `packages/buriti/docs/laguna/MATRIZ-REQUISITOS-TR.md`

## 5.12 — Gestão de eventos / formação (38 itens)

### Checklist 100%

- [ ] **5.12.1** — Permitir cadastrar dados do período de realização dos eventos, cursos ou formação
- [ ] **5.12.2** — Permitir controlar os dados das datas de realização do evento, local, carga horária, horário,
- [ ] **5.12.3** — Permitir controlar os dados da data e hora para início das inscrições pelo site;
- [ ] **5.12.4** — Permitir informar a carga horária na modalidade a distância, o número de vagas ofertadas
- [x] **5.12.5** — Certificado com programa e ministrante(s) — modelos + tags
- [ ] **5.12.6** — Permitir um controle das inscrições para servidores e público externo e por tipo
- [x] **5.12.7** — Liberar certificado após conclusão + questionário
- [ ] **5.12.8** — Permitir cadastrar as atividades/palestras do evento, curso ou formação continuada e ser
- [ ] **5.12.9** — Permitir informar o ministrante e a programação;
- [ ] **5.12.10** — Permitir informar e controlar as datas de realização das atividades, local, carga
- [ ] **5.12.12** — Permitir imprimir uma credencial ou etiqueta, com nome do participante, evento
- [x] **5.12.13** — Comparecimento + emissão com via, URL validação e assinatura eletrônica (LibreSign)
- [ ] **5.12.15** — Permitir visualizar e imprimir relatórios de frequência por evento, atividade e
- [x] **5.12.16** — Declaração de presença (PDF exportação) — parcial via `/certificados/declaracao`
- [x] **5.12.17** — Leitura código de barras entrada/saída
- [ ] **5.12.18** — O sistema deverá ter um módulo para fazer manutenção da frequência por
- [ ] **5.12.19** — O sistema deve ter neste módulo a visualização por evento do total de pessoas
- [x] **5.12.20** — Avaliação do evento (participante / palestrante)
- [x] **5.12.21** — Perguntas com até cinco opções
- [x] **5.12.22** — Banca avaliadora
- [x] **5.12.23** — Feira com trabalhos (orientadores + alunos)
- [x] **5.12.24** — Gráficos / resumo anual de certificações
- [ ] **5.12.25** — Permitir a mudança da frequência (ausente/presente) de um participante num
- [~] **5.12.26** — Hot site / Meus certificados por CPF (senha/recuperação ainda residual)
- [ ] **5.12.27** — O sistema deve permitir a oferta de evento para o cargo ou área de atuação do
- [ ] **5.12.28** — Permitir a inscrição de eventos por área, mas com a possibilidade de visualizar
- [ ] **5.12.29** — O sistema deve disponibilizar para o inscrito sua situação no evento assim que for
- [ ] **5.12.30** — O sistema deve ter acesso a uma área de fale conosco contendo: Assunto, nome,
- [ ] **5.12.31** — Permitir que eventos e atividades distintas ocorram de forma concomitante;
- [ ] **5.12.32** — Permitir agendamentos de espaços e público estimado.
- [x] **5.12.33** — Notificar a comunidade escolar sobre eventos
- [x] **5.12.34** — Certificado do palestrante após questionário
- [x] **5.12.35** — Restringir emissão abaixo da frequência mínima
- [ ] **5.12.36** — Permitir definir as inscrições online do evento como Aberta (disponível para
- [ ] **5.12.37** — Permitir, para além da própria Secretaria de Educação, que escolas e outros setores
- [ ] **5.12.38** — Permitir cadastrar grupos com os campos “código do grupo”, “nome do grupo”,
- [ ] **5.12.39** — Permitir realizar buscas avançadas por código do grupo, nome do grupo, código
- [ ] **5.12.40** — Permitir lançar “dias”, “horários” e “locais” em uma área destinada ao controle de

### Evidências onda certificados

| Rota / artefato | TR |
| --- | --- |
| `/eventos-formacao/modelos` · `CertificadoModelo` | 5.12.5 |
| `/eventos-formacao/certificados` (+ lote/PDF) · `CertificadoEmissor` | 5.12.13 |
| `/eventos-formacao/portal/validar` | 5.12.13 |
| `/eventos-formacao/avaliacao` · portal `/avaliacao/{token}` | 5.12.7 / 20 / 21 / 34 |
| `/eventos-formacao/portal/meus-certificados` · notificações | 5.12.26 / 33 |
| `/eventos-formacao/feira` | 5.12.22 / 23 |
| `/eventos-formacao/graficos` | 5.12.24 |
| `/eventos-formacao/leitor` | 5.12.17 |
| `tests/run.php` (18 ok) | regressão |
