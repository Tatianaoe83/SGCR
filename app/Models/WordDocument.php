<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class WordDocument extends Model
{
    use HasFactory;

    protected $table = 'word_documents';

    protected $fillable = [
        'elemento_id',
        'contenido_texto',
        'contenido_estructurado',
        'estado'
    ];

    protected $casts = [
        // No hay campos que necesiten casting especial por ahora
    ];

    /**
     * Relación con Elemento
     */
    public function elemento()
    {
        return $this->belongsTo(\App\Models\Elemento::class, 'elemento_id', 'id_elemento');
    }

    public function chunks(){
        return $this->hasMany(DocumentChunk::class, 'word_document_id');
    }

    public function shouldBeSearchable()
    {
        return !empty($this->contenido_texto);
    }

    /**
     * Obtener contenido normalizado para búsqueda
     */
    public function getNormalizedContent()
    {
        if (!$this->contenido_texto) {
            return '';
        }

        // Normalizar contenido: minúsculas, sin caracteres especiales
        $content = strtolower($this->contenido_texto);
        $content = preg_replace('/[^\w\s\ñáéíóúü]/u', ' ', $content);
        $content = preg_replace('/\s+/', ' ', $content);

        return trim($content);
    }

    /**
     * Extraer keywords automáticamente del contenido
     */
    public function extractKeywords()
    {
        $content = $this->getNormalizedContent();

        if (empty($content)) {
            return [];
        }

        // Palabras vacías en español
        $stopWords = [
            'el',
            'la',
            'de',
            'que',
            'y',
            'a',
            'en',
            'un',
            'es',
            'se',
            'no',
            'te',
            'lo',
            'le',
            'da',
            'su',
            'por',
            'son',
            'con',
            'para',
            'como',
            'las',
            'del',
            'los',
            'una',
            'al',
            'pero',
            'sus',
            'le',
            'ya',
            'todo',
            'esta',
            'fue',
            'han',
            'ser',
            'su',
            'hacer',
            'otros',
            'puede',
            'tiene',
            'más',
            'muy',
            'hasta',
            'desde',
            'cuando',
            'entre'
        ];

        // Extraer palabras de 3+ caracteres
        $words = explode(' ', $content);
        $keywords = [];

        foreach ($words as $word) {
            $word = trim($word);
            if (strlen($word) >= 3 && !in_array($word, $stopWords)) {
                $keywords[] = $word;
            }
        }

        // Obtener las palabras más frecuentes (máximo 20)
        $wordCounts = array_count_values($keywords);
        arsort($wordCounts);

        return array_keys(array_slice($wordCounts, 0, 20));
    }

    /**
     * Dividir documentos largos en chunks inteligentes
     */
    public function getIntelligentChunks()
    {
        if (!$this->contenido_texto) {
            return [];
        }

        $content = $this->contenido_texto;
        $maxChunkSize = 500; // Caracteres por chunk
        $chunks = [];

        // Si el documento es corto, devolver como un solo chunk
        if (strlen($content) <= $maxChunkSize) {
            return [
                [
                    'content' => $content,
                    'position' => 0,
                    'size' => strlen($content)
                ]
            ];
        }

        // Dividir por párrafos primero
        $paragraphs = preg_split('/\n\s*\n/', $content);
        $currentChunk = '';
        $chunkPosition = 0;

        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);

            if (empty($paragraph)) {
                continue;
            }

            // Si agregar este párrafo excede el tamaño máximo, guardar chunk actual
            if (strlen($currentChunk . $paragraph) > $maxChunkSize && !empty($currentChunk)) {
                $chunks[] = [
                    'content' => trim($currentChunk),
                    'position' => $chunkPosition,
                    'size' => strlen($currentChunk)
                ];

                $chunkPosition += strlen($currentChunk);
                $currentChunk = '';
            }

            $currentChunk .= ($currentChunk ? "\n\n" : '') . $paragraph;
        }

        // Agregar el último chunk si no está vacío
        if (!empty($currentChunk)) {
            $chunks[] = [
                'content' => trim($currentChunk),
                'position' => $chunkPosition,
                'size' => strlen($currentChunk)
            ];
        }

        return $chunks;
    }

    /**
     * Obtener atributo title para el chatbot
     */
    public function getTitleAttribute()
    {
        return 'Documento ' . $this->id;
    }

    /**
     * Búsqueda manual como fallback
     */
    public static function manualSearch($query, $limit = 10)
    {
        $normalizedQuery = strtolower(trim($query));
        $folioPatterns = static::extractFolioPatterns($query);

        return static::where(function ($queryBuilder) use ($normalizedQuery, $folioPatterns) {
            // Búsqueda por consulta completa
            $queryBuilder->whereRaw('LOWER(contenido_texto) LIKE ?', ["%{$normalizedQuery}%"]);

            // Búsqueda específica por folios detectados
            foreach ($folioPatterns as $folio) {
                $queryBuilder->orWhereRaw('LOWER(contenido_texto) LIKE ?', ["%{$folio}%"]);
            }
        })
            ->whereHas('elemento', function ($elementQuery) {
                $elementQuery->where('tipo_elemento_id', 2);
            })
            ->take($limit)
            ->get()
            ->load('elemento')
            ->map(function ($doc) use ($query) {
                return [
                    'document' => $doc,
                    'score' => $doc->calculateRelevanceScore($query),
                    'matched_chunks' => $doc->findMatchedChunks($query)
                ];
            })
            ->sortByDesc('score')
            ->values();
    }

    /**
     * Calcular score de relevancia
     */
    public function calculateRelevanceScore($query)
    {
        $score = 0;
        $normalizedQuery = strtolower(trim($query));
        $queryWords = explode(' ', $normalizedQuery);
        $folioPatterns = static::extractFolioPatterns($query);

        // Score por coincidencias en el título
        $title = strtolower($this->title ?? '');
        foreach ($queryWords as $word) {
            if (strpos($title, $word) !== false) {
                $score += 10; // Peso alto para títulos
            }
        }

        // Score MUY ALTO por folios específicos encontrados en el contenido
        $originalContent = strtolower($this->contenido_texto ?? '');
        foreach ($folioPatterns as $folio) {
            $occurrences = substr_count($originalContent, $folio);
            $score += $occurrences * 50; // Peso MUY alto para folios específicos
        }

        // Score por coincidencias en el contenido normalizado
        $content = $this->getNormalizedContent();
        foreach ($queryWords as $word) {
            if (strlen($word) > 2) { // Solo palabras significativas
                $occurrences = substr_count($content, $word);
                $score += $occurrences * 2; // Peso medio para contenido
            }
        }

        // Score por coincidencias exactas en contenido original (sin normalizar)
        foreach ($queryWords as $word) {
            if (strlen($word) > 2) {
                $occurrences = substr_count($originalContent, $word);
                $score += $occurrences * 3; // Peso medio-alto para contenido original
            }
        }

        // Score por keywords
        $keywords = $this->extractKeywords();
        foreach ($queryWords as $word) {
            if (in_array($word, $keywords)) {
                $score += 5; // Peso medio para keywords
            }
        }

        // Bonus por documento más reciente
        $daysSinceCreated = now()->diffInDays($this->created_at);
        $score += max(0, 10 - $daysSinceCreated); // Hasta 10 puntos por ser reciente

        return $score;
    }

    /**
     * Encontrar chunks que coinciden con la consulta
     */
    public function findMatchedChunks($query)
    {
        $normalizedQuery = strtolower(trim($query));
        $queryWords = explode(' ', $normalizedQuery);
        $folioPatterns = static::extractFolioPatterns($query);
        $chunks = $this->getIntelligentChunks();
        $matchedChunks = [];

        foreach ($chunks as $chunk) {
            $chunkContent = strtolower($chunk['content']);
            $matches = 0;
            $folioMatches = 0;

            // Contar coincidencias de palabras normales
            foreach ($queryWords as $word) {
                if (strlen($word) > 2 && strpos($chunkContent, $word) !== false) {
                    $matches++;
                }
            }

            // Contar coincidencias de folios (peso mucho mayor)
            foreach ($folioPatterns as $folio) {
                if (strpos($chunkContent, $folio) !== false) {
                    $folioMatches++;
                }
            }

            // Si hay al menos una coincidencia, incluir el chunk
            if ($matches > 0 || $folioMatches > 0) {
                $totalRelevance = ($matches / max(count($queryWords), 1)) + ($folioMatches * 2); // Folios tienen peso doble

                $matchedChunks[] = [
                    'content' => $chunk['content'],
                    'position' => $chunk['position'],
                    'size' => $chunk['size'],
                    'matches' => $matches,
                    'folio_matches' => $folioMatches,
                    'relevance' => $totalRelevance
                ];
            }
        }

        // Ordenar por relevancia (folios primero)
        usort($matchedChunks, function ($a, $b) {
            // Priorizar chunks con folios
            if ($a['folio_matches'] > 0 && $b['folio_matches'] == 0) return -1;
            if ($b['folio_matches'] > 0 && $a['folio_matches'] == 0) return 1;

            // Si ambos tienen folios o ambos no tienen, ordenar por relevancia total
            return $b['relevance'] <=> $a['relevance'];
        });

        return array_slice($matchedChunks, 0, 3); // Máximo 3 chunks más relevantes
    }

    /**
     * Extraer patrones de folios de la consulta
     */
    public static function extractFolioPatterns($query)
    {
        $folios = [];
        $normalizedQuery = strtolower($query);

        // Patrones comunes para folios:
        // GC + números (GC2134, GC25170, etc.)
        // Letras + números en general
        $patterns = [
            '/\b([a-z]{1,4}\d{3,6})\b/i',  // Patrón: 1-4 letras + 3-6 números (GC2134, ABC123456)
            '/\b(folio\s+([a-z]{1,4}\d{3,6}))\b/i', // "folio GC2134"
            '/\b([a-z]+\d+[a-z]*\d*)\b/i', // Patrones mixtos alfanuméricos
        ];

        foreach ($patterns as $pattern) {
            if (preg_match_all($pattern, $normalizedQuery, $matches)) {
                // Tomar el grupo de captura más específico
                $captures = isset($matches[2]) && !empty(array_filter($matches[2])) ? $matches[2] : $matches[1];
                foreach ($captures as $match) {
                    if (!empty(trim($match)) && strlen($match) >= 3) {
                        $folios[] = strtolower(trim($match));
                    }
                }
            }
        }

        // También buscar códigos que puedan estar separados por espacios
        if (preg_match('/\b([a-z]{1,4})\s*(\d{3,6})\b/i', $normalizedQuery, $matches)) {
            $folios[] = strtolower($matches[1] . $matches[2]);
        }

        return array_unique($folios);
    }
}
