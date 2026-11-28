# Onda certificados 5.12 — STATUS

**Data:** 2026-11-28  
**Pacote:** `buriti/i-educar-eventos-formacao-package` **0.3.0**  
**Testes:** `php tests/run.php` → **18 ok, 0 falhas**

## Entregue

| Passo | Status | Evidência |
| --- | --- | --- |
| C1 Modelos + tags | OK | `CertificadoModelo` · `/modelos` |
| C2 PDF exportação | OK | `CertificadoEmissor` + `ExportacaoModulo` / PdfDriver |
| C3 LibreSign unitário + lote | OK | `AssinaturaOrquestrador` quando configurado · UI lote |
| C4 Validador público | OK | `/portal/validar/{codigo?}` |
| C5 Liberação + questionário | OK | `CertificadoLiberacao` · `/avaliacao` |
| C6 Frequência 5.12.35 | OK | gate + UI |
| C7 Meus certificados + notif | OK | `/portal/meus-certificados` · `CertificadoNotificacao` |
| C8 Feira/banca | OK | `/feira` · `FeiraTrabalho` |
| C9 Gráficos anuais | OK | `/graficos` · `CertificacoesResumo` |
| C10 Leitor barras | OK | `/leitor` · `PresencaCodigoBarras` |

## IDs matriz promovidos

`5.12.5` `5.12.7` `5.12.13` `5.12.17` `5.12.20` `5.12.21` `5.12.22` `5.12.23` `5.12.24` `5.12.33` `5.12.34` `5.12.35` (+ `5.12.16` / `5.12.26` parcial)

## Demo SME (binário)

1. Cadastrar evento **encerrado** com programa/ministrantes + flags de liberação  
2. Inscrição → leitor entrada/saída (ou presença manual ≥75%)  
3. Avaliação participante  
4. Emitir unitário ou lote (opcional LibreSign)  
5. Validar URL pública → Meus certificados (CPF)  
6. Feira: cadastrar trabalho · Gráficos: filtrar ano  
