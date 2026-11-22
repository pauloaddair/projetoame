# PLANO DE CAMPANHA INTEGRADA: PROJETO A.M.E. × FESPA DIGITAL PRINTING 2027

**Data de Elaboração:** 09/11/2026  
**Evento Alvo:** FESPA Digital Printing 2027 (Março/2027 — Expo Center Norte, SP)  
**Promotora:** APS Eventos Corporativos (Endosso Institucional Oficial em 09/11/2026)  
**Orquestração Técnica:** Squad AIANET (Conteúdo/Vídeo) × ageNET (Disparos Cadenciados/Triagem WhatsApp)  
**Landing Page Oficial:** `https://projetoame.org/fespa2027`

---

## 1. Contexto & Oportunidade
Em 09/11/2026, a APS Eventos Corporativos disparou um comunicado oficial a todos os expositores da FESPA Digital Printing 2027 recomendando a contratação dos serviços do Projeto A.M.E. (Atendentes Muito Especiais — jovens com Síndrome de Down) para recepção, atendimento e promoção de inclusão nos estandes.

Essa recomendação institucional serve como o gatilho perfeito de alta conversão para o ecossistema ageNET e AIANET realizarem uma prospecção ativa B2B junto aos expositores mapeados.

---

## 2. Oferta Estruturada & Tabela de Preços

| Pacote | Carga Horária / Formato | Equipe / Supervisão | Preço | Contrapartidas Extras |
| :--- | :--- | :--- | :--- | :--- |
| **Atendente de Estande** | Até 6 horas / dia | 1 monitor para cada 5 atendentes | **R$ 350,00** / diária | • Selo Digital "Estande Inclusivo"<br>• Bottons oficiais para a equipe<br>• Pagamento antecipado (repasse imediato ao término de cada dia) |
| **Apresentação AME DJs** | 1 hora contínua de apresentação | 4 atendentes DJs + 1 DJ-monitor | **R$ 1.200,00** / show | • Atração magnética para coquetéis ou lançamentos<br>• Alto engajamento e mídia espontânea<br>• Selo "Estande Inclusivo" |
| **Kit / Selo ESG** | Material promocional físico e digital | - | Incluso em ambos | • Logotipo vetorizado para catálogo e backdrops<br>• Bottons "Eu Apoio a Inclusão — Projeto AME" |

---

## 3. Squad AIANET: Roteiros & Peças Criativas (Helena & Diego)

### Roteiro 1: Abordagem Outbound WhatsApp (ageNET - Tiago & Clara)
* **Gatilho Inicial (Primeira mensagem):**
  > *"Olá, tudo bem? Vimos o comunicado especial da APS Eventos enviado aos expositores da **FESPA Digital Printing 2027** recomendando o **Projeto A.M.E.** para recepção dos estandes.*  
  >  
  > *Gostaríamos de apresentar como podemos levar a inclusão de jovens com Síndrome de Down com simpatia profissional para o estande da **{{Nome_Expositor}}**, além da atração dos **AME DJs** para seus coquetéis de relacionamento.*  
  >  
  > *Preparamos uma página especial com todos os detalhes e valores de diárias:  
  > 🔗 https://projetoame.org/fespa2027  
  >  
  > *Vocês já definiram a equipe de recepção do estande de vocês para março?"*

### Roteiro 2: Follow-up D+3 (Enfoque ESG & Selo Estande Inclusivo)
* **Mensagem de Reforço:**
  > *"Olá! Passando rapidamente para compartilhar que os expositores que contam com os Atendentes AME recebem o selo oficial e bottons **'Estande Inclusivo'** para toda a equipe, gerando um engajamento espontâneo enorme de público e nas redes sociais.*  
  >  
  > *A diária de até 6h custa apenas R$ 350,00 (já com monitor especializado incluso). Se quiser reservar os dias da feira com a Regina Justo antes do fechamento das escalas, me avise por aqui!"*

### Roteiro 3: Vídeo Teaser AME DJs (Remotion / Diego)
* **Conceito:** Vídeo dinâmico de 30 segundos (formato 9:16 para WhatsApp Status / Reels / LinkedIn) mostrando a energia dos 4 atendentes DJs nas carrapetas em edições anteriores, com trilha upbeat e texto em lettering:
  * *"Quer que o seu estande seja o mais visitado da FESPA 2027?"*
  * *"Inclusão, música boa e relacionamento de verdade."*
  * *"Contrate os AME DJs para o seu coquetel ou happy hour."*
  * *CTA: "Consulte disponibilidade: projetoame.org/fespa2027"*

---

## 4. Esteira ageNET: Triagem & Roteamento Inteligente (n8n + Evolution API)

* **Instâncias de Disparo:** Telefone 1 (`evoapi7106` / `5511952997106`) com cadência anti-ban de 1 disparo a cada 4 minutos (janela comercial 09h às 17h).
* **Workflow n8n:** Webhook universal anti-loop (`00_Evolution_Universal_Router`) conectado ao `07_projeto_ame_onboarding_triagem.json`.
* **Roteamento da Triagem:**
  * **Interesse Padrão (Diárias de Estande / Dúvidas Operacionais):** Roteado com resumo da conversa para a **Regina Justo** (`regina.justo@projetoame.org` / `(11) 98511-8423`).
  * **Interesse em AME DJs / Grandes Pacotes / Negociação Institucional:** Notificado para **Paulo Addair**.

---

## 5. Próximas Ações Imediatas
1. [x] Criação da Landing Page responsiva no repositório do Projeto AME (`pages/fespa2027.php`).
2. [ ] Execução do script de enriquecimento AIsa/Marcelo sobre a base de 156 expositores de grandes formatos mapeados no Virtual Bag para capturar telefones comerciais e tomadores de decisão.
3. [ ] Subir as alterações no repositório do Projeto AME e realizar deploy no Virtualmin (VPS1).
4. [ ] Iniciar a cadência de envio pelo ageNET sincronizada com o início do calendário 2027.
