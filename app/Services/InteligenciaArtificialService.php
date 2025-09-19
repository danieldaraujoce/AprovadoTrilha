<?php

namespace App\Services;

use App\Models\Aluno;
use App\Models\Topico;
use App\Models\Trilha;
use App\Models\Concurso;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\RedacaoAluno;

class InteligenciaArtificialService
{
    protected $apiKey;
    protected $apiEndpoint;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->apiEndpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';
    }

    /**
     * Ponto de entrada para gerar conteúdo para Trilhas (ENEM, OBMEP, etc.).
     */
    public function gerarConteudoParaTrilha(Topico $topico, Aluno $aluno, Trilha $trilha): ?array
    {
        $prompt = $this->construirPromptParaTrilha($topico, $aluno, $trilha);
        return $this->enviarRequisicaoParaIA($prompt);
    }

    /**
     * Ponto de entrada para gerar conteúdo específico para Concursos.
     */
    public function gerarConteudoParaConcurso(Topico $topico, Aluno $aluno, Concurso $concurso): ?array
    {
        $prompt = $this->construirPromptParaConcurso($topico, $aluno, $concurso);
        return $this->enviarRequisicaoParaIA($prompt);
    }

    /**
     * Constrói o prompt para a IA dinamicamente com base na Trilha.
     */
    private function construirPromptParaTrilha(Topico $topico, Aluno $aluno, Trilha $trilha): string
    {
        if (!empty($topico->prompt_personalizado)) {
            return $topico->prompt_personalizado;
        }

        $nomeDaTrilha = $trilha->nome;
        $nomeDoTopico = $topico->nome;
        $nomeDaArea = $topico->areaDeConhecimento->nome ?? 'Conhecimentos Gerais';
        $nivel = ucfirst($aluno->trilha);
        $estilo = $aluno->estilo_aprendizagem !== 'indefinido'
            ? "O aluno tem um estilo de aprendizado preferencialmente '{$aluno->estilo_aprendizagem}'."
            : '';

        return <<<PROMPT
        Gere um conteúdo de estudo para a prova "$nomeDaTrilha" sobre o tópico: "$nomeDoTopico", da área de '$nomeDaArea'.
        O nível do aluno é: {$nivel}. Adapte a profundidade e a complexidade do conteúdo para este nível.
        {$estilo}

        A resposta DEVE SER UM OBJETO JSON VÁLIDO e sem formatação markdown, com a seguinte estrutura exata:
        {
          "resumo": "Um resumo didático e focado para a prova '$nomeDaTrilha' sobre o tópico, com no máximo 4 parágrafos. Use negrito com markdown (**) para os termos mais importantes.",
          "pontos_chave": [
            "Um ponto crucial sobre o tópico.",
            "Um segundo ponto crucial, formulado de forma concisa.",
            "Um terceiro ponto importante para memorização.",
            "Um quarto ponto essencial para a prova."
          ],
          "questoes": [
            { "pergunta": "Uma pergunta de múltipla escolha sobre o tópico, rigorosamente no estilo e complexidade da prova '$nomeDaTrilha' para o nível do aluno.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "C" },
            { "pergunta": "Uma segunda pergunta de múltipla escolha.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "A" },
            { "pergunta": "Uma terceira pergunta de múltipla escolha.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "D" },
            { "pergunta": "Uma quarta pergunta de múltipla escolha.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "B" },
            { "pergunta": "Uma quinta pergunta de múltipla escolha.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "E" },
             { "pergunta": "Uma sexta pergunta de múltipla escolha.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "C" }
          ]
        }
        PROMPT;
    }

    /**
     * Constrói o prompt para a IA dinamicamente com base no Concurso e na Banca.
     */
    private function construirPromptParaConcurso(Topico $topico, Aluno $aluno, Concurso $concurso): string
    {
        $nomeDaBanca = $concurso->banca->nome;
        $tituloDoCargo = $concurso->titulo;
        $nomeDoOrgao = $concurso->orgao->nome;
        $nomeDoTopico = $topico->nome;
        $nomeDaArea = $topico->areaDeConhecimento->nome ?? 'Conhecimentos Gerais';

        return <<<PROMPT
        Você é um especialista em concursos públicos.
        Gere um conteúdo de estudo para o concurso público do(a) "$nomeDoOrgao" para o cargo de "$tituloDoCargo", organizado pela banca "$nomeDaBanca".
        O tópico de estudo é: "$nomeDoTopico", da matéria de "$nomeDaArea".
        O conteúdo deve ser aprofundado e direcionado, refletindo o estilo de cobrança e a complexidade exigida pela banca "$nomeDaBanca".

        A resposta DEVE SER UM OBJETO JSON VÁLIDO e sem formatação markdown, com a seguinte estrutura exata:
        {
          "resumo": "Um resumo técnico e objetivo sobre o tópico, focado nos pontos mais cobrados pela banca '$nomeDaBanca', com no máximo 4 parágrafos. Use negrito (**) para termos técnicos e legislação, se aplicável.",
          "pontos_chave": [
            "Um ponto crucial do tópico, frequentemente alvo de pegadinhas da banca '$nomeDaBanca'.",
            "Um segundo ponto crucial, formulado de forma concisa e direta.",
            "Um terceiro ponto importante, citando artigos de lei ou conceitos fundamentais.",
            "Um quarto ponto essencial para memorização rápida."
          ],
          "questoes": [
            { "pergunta": "Uma pergunta de múltipla escolha (A, B, C, D, E) sobre o tópico, elaborada no estilo exato da banca '$nomeDaBanca'.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "C" },
            { "pergunta": "Uma segunda pergunta no formato Certo/Errado, se for o estilo da banca '$nomeDaBanca' (como Cespe/Cebraspe), ou outra de múltipla escolha se não for.", "opcoes": { "C": "Certo", "E": "Errado" }, "resposta_correta": "E" },
            { "pergunta": "Uma terceira pergunta de múltipla escolha, abordando um aspecto diferente do tópico.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "A" },
             { "pergunta": "Uma quarta pergunta de múltipla escolha, abordando um aspecto diferente do tópico.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "D" },
              { "pergunta": "Uma quinta pergunta de múltipla escolha, abordando um aspecto diferente do tópico.", "opcoes": { "A": "...", "B": "...", "C": "...", "D": "...", "E": "..." }, "resposta_correta": "B" }
          ]
        }
        PROMPT;
    }

    /**
     * Método central e privado para enviar a requisição à API do Gemini.
     */
    private function enviarRequisicaoParaIA(string $prompt): ?array
    {
        try {
            $response = Http::timeout(120)->post($this->apiEndpoint . '?key=' . $this->apiKey, [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.7,
                ]
            ]);

            if ($response->successful()) {
                $jsonString = $response->json()['candidates'][0]['content']['parts'][0]['text'];
                return json_decode($jsonString, true);
            }

            Log::error('Falha na API do Gemini: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('Exceção na chamada da API do Gemini: ' . $e->getMessage());
            return null;
        }
    }

    public function corrigirRedacao(RedacaoAluno $redacao): ?array
    {
        $prompt = $this->construirPromptParaRedacao($redacao);
        return $this->enviarRequisicaoParaIA($prompt);
    }

    private function construirPromptParaRedacao(RedacaoAluno $redacao): string
    {
        $tema = $redacao->tema->titulo;
        $textosApoio = $redacao->tema->textos_apoio;
        $conteudoRedacao = $redacao->conteudo;

        return <<<PROMPT
        Aja como um corretor experiente do ENEM. Sua tarefa é corrigir a redação a seguir com base nas 5 competências oficiais.

        Tema da Redação: "{$tema}"

        Textos de Apoio Fornecidos:
        ---
        {$textosApoio}
        ---

        Redação do Aluno:
        ---
        {$conteudoRedacao}
        ---

        Analise a redação e retorne um objeto JSON VÁLIDO, sem formatação markdown, com a seguinte estrutura:
        {
          "notas": {
            "c1": "Uma nota de 0 a 200 para a Competência 1 (Domínio da norma culta).",
            "c2": "Uma nota de 0 a 200 para a Competência 2 (Compreensão do tema e uso de repertório).",
            "c3": "Uma nota de 0 a 200 para a Competência 3 (Organização e argumentação).",
            "c4": "Uma nota de 0 a 200 para a Competência 4 (Coesão textual).",
            "c5": "Uma nota de 0 a 200 para a Competência 5 (Proposta de intervenção)."
          },
          "feedback_geral": "Um parágrafo de feedback geral sobre a redação, destacando o principal ponto forte e a principal área para melhoria.",
          "feedback_competencias": {
            "c1": "Feedback detalhado sobre a Competência 1, apontando desvios gramaticais ou de sintaxe encontrados.",
            "c2": "Feedback sobre a Competência 2, avaliando se o aluno compreendeu o tema, não tangenciou e se o repertório sociocultural foi produtivo.",
            "c3": "Feedback sobre a Competência 3, analisando a coerência, a progressão das ideias e a força dos argumentos.",
            "c4": "Feedback sobre a Competência 4, comentando o uso de conectivos entre parágrafos e frases.",
            "c5": "Feedback detalhado sobre a Competência 5, verificando se a proposta de intervenção contém e detalha os 5 elementos: Agente, Ação, Meio/Modo, Efeito e Detalhamento."
          }
        }
        PROMPT;
    }
}