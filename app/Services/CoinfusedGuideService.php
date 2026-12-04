<?php

namespace App\Services;

use App\Support\CoinfusedGuideKnowledgeBase;

/**
 * Matches questions to fixed Coinfused help content without accessing user data.
 */
class CoinfusedGuideService
{
    public function __construct(private readonly CoinfusedGuideKnowledgeBase $knowledgeBase) {}

    /**
     * @return array{
     *     matched: bool,
     *     topic: ?string,
     *     answer: string,
     *     steps: list<string>,
     *     links: list<array{label: string, url: string}>,
     *     suggestions: list<string>
     * }
     */
    public function answer(string $question, ?string $pageContext = null): array
    {
        $normalizedQuestion = $this->normalize($question);

        if ($normalizedQuestion === '') {
            return $this->fallback('Please type a question about using Coinfused.');
        }

        $normalizedContext = $this->normalize($pageContext ?? '');
        $bestTopicKey = null;
        $bestScore = 0;

        foreach ($this->knowledgeBase->topics() as $topicKey => $topic) {
            $score = 0;

            foreach ($topic['keywords'] as $keyword) {
                $normalizedKeyword = $this->normalize($keyword);

                if (! $this->matchesPhrase($normalizedQuestion, $normalizedKeyword)) {
                    continue;
                }

                // Prefer the most specific matching phrase over broad overlaps.
                $score = max($score, 100 + strlen($normalizedKeyword));

                if ($normalizedQuestion === $normalizedKeyword) {
                    $score += 100;
                }
            }

            if ($score > 0 && $normalizedContext !== '') {
                foreach ($topic['contexts'] as $context) {
                    if ($normalizedContext === $this->normalize($context)) {
                        $score += 30;
                        break;
                    }
                }
            }

            if ($score > $bestScore) {
                $bestTopicKey = $topicKey;
                $bestScore = $score;
            }
        }

        if ($bestTopicKey === null) {
            return $this->fallback('I don\'t have a reliable answer for that yet. I can help with the existing Coinfused pages and features listed below.');
        }

        $topic = $this->knowledgeBase->topics()[$bestTopicKey];
        $destinations = $this->knowledgeBase->destinations();
        $links = [];

        foreach ($topic['destinations'] as $destinationKey) {
            if (isset($destinations[$destinationKey])) {
                $links[] = $destinations[$destinationKey];
            }
        }

        return [
            'matched' => true,
            'topic' => $bestTopicKey,
            'answer' => $topic['answer'],
            'steps' => $topic['steps'],
            'links' => $links,
            'suggestions' => $topic['suggestions'],
        ];
    }

    private function normalize(string $value): string
    {
        $value = mb_strtolower($value, 'UTF-8');
        $value = preg_replace('/[^\pL\pN]+/u', ' ', $value) ?? '';

        return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    }

    private function matchesPhrase(string $question, string $phrase): bool
    {
        if ($phrase === '') {
            return false;
        }

        // A one-word keyword is accepted only as the whole question. This keeps
        // generic terms from matching as accidental fragments of longer text.
        if (! str_contains($phrase, ' ')) {
            return $question === $phrase;
        }

        return str_contains(' '.$question.' ', ' '.$phrase.' ');
    }

    /** @return array{matched: false, topic: null, answer: string, steps: list<string>, links: list<never>, suggestions: list<string>} */
    private function fallback(string $answer): array
    {
        return [
            'matched' => false,
            'topic' => null,
            'answer' => $answer,
            'steps' => [],
            'links' => [],
            'suggestions' => $this->knowledgeBase->fallbackSuggestions(),
        ];
    }
}
