<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class URLContentService{

    private function urlContent(string $url): ?string{
        try{
        $response = Http::timeout(15)->get($url);

        if ($response->failed()) {
            return null;
        }

        return $response->body();
        }catch (\Throwable $e) {
            return null;
        }
    }



    private function extractTextFromHtml(string $html):string{
    $html = preg_replace(
            '/<script\b[^>]*>.*?<\/script>|<style\b[^>]*>.*?<\/style>/is',
            '',
            $html
        );

        $text = strip_tags($html);

        $text = html_entity_decode(
            $text,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);
    }

    public function getTheUrlContent(?string $url): ?string{
     if (!$url) {
            return null;
        }

        $html = $this->urlContent($url);

        if (!$html) {
            return null;
        }

        $text = $this->extractTextFromHtml($html);

        return $text !== '' ? mb_substr($text, 0, 30000) : null;
    }

}