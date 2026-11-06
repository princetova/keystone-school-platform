<?php

namespace App\Services;

use DOMDocument;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * @phpstan-type ParsedOption array{option_key:string,content:string}
 * @phpstan-type ParsedQuestion array{question_type:'objective'|'theory',number_label:string,parent_number_label:string|null,prompt:string,marks:float,correct_option_key:string|null,options:list<ParsedOption>,import_warning:string|null}
 * @phpstan-type ImportedAsset array{original_name:string,stored_path:string,media_type:string,file_size:int,review_status:string,warning:string}
 */
final class DocxExaminationParser
{
    private const MAX_ENTRIES = 500;

    private const MAX_UNCOMPRESSED_BYTES = 26214400;

    private const MAX_ENTRY_BYTES = 10485760;

    /** @return array{questions:list<ParsedQuestion>,warnings:list<string>,errors:list<string>,assets:list<ImportedAsset>} */
    public function parse(string $absolutePath, string $jobId): array
    {
        $zip = new ZipArchive;
        if ($zip->open($absolutePath) !== true) {
            throw new RuntimeException('The uploaded file is not a readable DOCX archive.');
        }

        try {
            $this->inspectArchive($zip);
            $documentXml = $zip->getFromName('word/document.xml');
            if (! is_string($documentXml)) {
                throw new RuntimeException('The DOCX file does not contain a Word document body.');
            }
            if ($zip->locateName('word/vbaProject.bin', ZipArchive::FL_NOCASE) !== false) {
                throw new RuntimeException('Macro-enabled Word content is not accepted.');
            }

            $warnings = $this->relationshipWarnings($zip);
            $assets = $this->extractAssets($zip, $jobId, $warnings);
            [$lines, $contentWarnings] = $this->documentLines($documentXml);
            $warnings = array_values(array_unique([...$warnings, ...$contentWarnings]));
            [$questions, $parseWarnings, $errors] = $this->parseTemplate($lines);

            return [
                'questions' => $questions,
                'warnings' => array_values(array_unique([...$warnings, ...$parseWarnings])),
                'errors' => $errors,
                'assets' => $assets,
            ];
        } finally {
            $zip->close();
        }
    }

    private function inspectArchive(ZipArchive $zip): void
    {
        if ($zip->numFiles < 3 || $zip->numFiles > self::MAX_ENTRIES) {
            throw new RuntimeException('The DOCX archive has an unsafe or unsupported number of entries.');
        }

        $total = 0;
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $stat = $zip->statIndex($index);
            if (! is_array($stat)) {
                throw new RuntimeException('The DOCX archive could not be inspected safely.');
            }
            $name = str_replace('\\', '/', (string) $stat['name']);
            if ($name === '' || str_starts_with($name, '/') || preg_match('#(^|/)\.\.(/|$)#', $name) === 1) {
                throw new RuntimeException('The DOCX archive contains an unsafe path.');
            }
            $size = (int) $stat['size'];
            if ($size > self::MAX_ENTRY_BYTES) {
                throw new RuntimeException('A DOCX archive entry exceeds the processing limit.');
            }
            $total += $size;
            if ($total > self::MAX_UNCOMPRESSED_BYTES) {
                throw new RuntimeException('The DOCX archive expands beyond the safe processing limit.');
            }
        }

        if ($zip->locateName('[Content_Types].xml') === false) {
            throw new RuntimeException('The file is not a valid Office Open XML document.');
        }
    }

    /** @return list<string> */
    private function relationshipWarnings(ZipArchive $zip): array
    {
        $warnings = [];
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $stat = $zip->statIndex($index);
            $name = is_array($stat) ? (string) $stat['name'] : '';
            if (! str_ends_with(strtolower($name), '.rels')) {
                continue;
            }

            $xml = $zip->getFromIndex($index);
            if (! is_string($xml)) {
                continue;
            }
            $dom = $this->loadXml($xml, 'relationship');
            foreach ($dom->getElementsByTagName('Relationship') as $relationship) {
                if (strcasecmp($relationship->getAttribute('TargetMode'), 'External') === 0) {
                    $warnings[] = 'External document content was blocked and was not fetched. Review the affected content manually.';
                }
            }
        }

        return $warnings;
    }

    /**
     * @param  list<string>  $warnings
     * @return list<ImportedAsset>
     */
    private function extractAssets(ZipArchive $zip, string $jobId, array &$warnings): array
    {
        $assets = [];
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $stat = $zip->statIndex($index);
            $name = is_array($stat) ? str_replace('\\', '/', (string) $stat['name']) : '';
            if (! str_starts_with($name, 'word/media/') || str_ends_with($name, '/')) {
                continue;
            }

            $binary = $zip->getFromIndex($index);
            if (! is_string($binary)) {
                continue;
            }
            $original = basename($name);
            $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
            $types = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif'];
            $supported = isset($types[$extension]);
            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $original) ?? 'embedded-asset.bin';
            $stored = "examination-imports/{$jobId}/assets/".str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT).'-'.$safeName;
            if (! Storage::disk('local')->put($stored, $binary)) {
                throw new RuntimeException('An embedded document asset could not be stored privately.');
            }
            $warning = $supported
                ? 'Embedded image preserved privately; confirm its placement and meaning manually.'
                : 'Embedded media type is unsupported and requires manual replacement.';
            $assets[] = [
                'original_name' => $original,
                'stored_path' => $stored,
                'media_type' => $types[$extension] ?? 'application/octet-stream',
                'file_size' => strlen($binary),
                'review_status' => 'needs_review',
                'warning' => $warning,
            ];
            $warnings[] = $warning;
        }

        return $assets;
    }

    /** @return array{list<string>,list<string>} */
    private function documentLines(string $xml): array
    {
        $dom = $this->loadXml($xml, 'document');
        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('m', 'http://schemas.openxmlformats.org/officeDocument/2006/math');

        $paragraphs = $xpath->query('/w:document/w:body//w:p');
        if ($paragraphs === false) {
            throw new RuntimeException('The DOCX document body could not be queried safely.');
        }

        $lines = [];
        foreach ($paragraphs as $paragraph) {
            if (! $paragraph instanceof DOMNode) {
                continue;
            }
            $textNodes = $xpath->query('.//w:t', $paragraph);
            if ($textNodes === false) {
                continue;
            }
            $parts = [];
            foreach ($textNodes as $text) {
                if ($text instanceof DOMNode) {
                    $parts[] = $text->textContent;
                }
            }
            $line = trim(implode('', $parts));
            if ($line !== '') {
                $lines[] = preg_replace('/\s+/u', ' ', $line) ?? $line;
            }
        }

        $warnings = [];
        $equations = $xpath->query('//m:oMath | //m:oMathPara');
        if ($equations !== false && $equations->length > 0) {
            $warnings[] = 'Word equations were detected. Mathematical notation must be reviewed and corrected manually.';
        }
        $drawings = $xpath->query('//w:drawing | //w:pict');
        if ($drawings !== false && $drawings->length > 0) {
            $warnings[] = 'Embedded drawings or images were detected. Their placement must be confirmed manually.';
        }

        return [$lines, $warnings];
    }

    /**
     * @param  list<string>  $lines
     * @return array{list<ParsedQuestion>,list<string>,list<string>}
     */
    private function parseTemplate(array $lines): array
    {
        if ($lines === [] || strtoupper($lines[0]) !== 'KEYSTONE EXAMINATION TEMPLATE V1') {
            return [[], [], ['The document does not begin with “KEYSTONE EXAMINATION TEMPLATE v1”. Use the approved template.']];
        }

        $questions = [];
        $warnings = [];
        $errors = [];
        $numbers = [];
        $section = null;
        $current = null;

        foreach (array_slice($lines, 1) as $line) {
            $upper = strtoupper($line);
            if ($upper === '[OBJECTIVE]') {
                $this->appendQuestion($current, $questions, $warnings, $errors, $numbers);
                $current = null;
                $section = 'objective';

                continue;
            }
            if ($upper === '[THEORY]') {
                $this->appendQuestion($current, $questions, $warnings, $errors, $numbers);
                $current = null;
                $section = 'theory';

                continue;
            }
            if ($section === null) {
                continue;
            }
            if (str_starts_with($line, '[')) {
                $warnings[] = "Unsupported section marker was ignored: {$line}";

                continue;
            }
            if ($section === 'theory' && preg_match('/^(\d+)(?:\(([a-z])\)|([a-z]))[\.\)]?\s+(.+)$/i', $line, $match) === 1) {
                $this->appendQuestion($current, $questions, $warnings, $errors, $numbers);
                $suffix = strtolower($match[2] !== '' ? $match[2] : $match[3]);
                $current = $this->newQuestion('theory', $match[1].$suffix, $match[4], $match[1]);

                continue;
            }
            if (preg_match('/^(\d+)[\.\)]\s+(.+)$/', $line, $match) === 1) {
                $this->appendQuestion($current, $questions, $warnings, $errors, $numbers);
                $current = $this->newQuestion($section, $match[1], $match[2]);

                continue;
            }
            if ($current === null) {
                $warnings[] = "Unrecognized line was not imported: {$line}";

                continue;
            }
            if ($section === 'objective' && preg_match('/^([A-H])[\.\)]\s+(.+)$/i', $line, $match) === 1) {
                $current['options'][] = ['option_key' => strtoupper($match[1]), 'content' => $match[2]];

                continue;
            }
            if (preg_match('/^ANSWER\s*:\s*([A-H])$/i', $line, $match) === 1) {
                $current['correct_option_key'] = strtoupper($match[1]);

                continue;
            }
            if (preg_match('/^MARKS?\s*:\s*(\d+(?:\.\d{1,2})?)$/i', $line, $match) === 1) {
                $current['marks'] = (float) $match[1];

                continue;
            }
            $current['prompt'] .= "\n".$line;
        }

        $this->appendQuestion($current, $questions, $warnings, $errors, $numbers);
        if (count($questions) === 0) {
            $errors[] = 'No supported objective or theory questions were found.';
        }

        return [$questions, $warnings, $errors];
    }

    /** @return ParsedQuestion */
    private function newQuestion(string $type, string $number, string $prompt, ?string $parentNumber = null): array
    {
        if (! in_array($type, ['objective', 'theory'], true)) {
            throw new RuntimeException('The Word template contains an unsupported question section.');
        }

        return [
            'question_type' => $type,
            'number_label' => $number,
            'parent_number_label' => $parentNumber,
            'prompt' => $prompt,
            'marks' => 0.0,
            'correct_option_key' => null,
            'options' => [],
            'import_warning' => null,
        ];
    }

    /**
     * @param  ParsedQuestion|null  $current
     * @param  list<ParsedQuestion>  $questions
     * @param  list<string>  $warnings
     * @param  list<string>  $errors
     * @param  array<string, true>  $numbers
     */
    private function appendQuestion(?array $current, array &$questions, array &$warnings, array &$errors, array &$numbers): void
    {
        if ($current === null) {
            return;
        }

        $key = $current['question_type'].':'.$current['number_label'];
        if (isset($numbers[$key])) {
            $errors[] = "Duplicate {$current['question_type']} question number {$current['number_label']}.";
        }
        $numbers[$key] = true;

        if ($current['question_type'] === 'objective') {
            $optionKeys = array_column($current['options'], 'option_key');
            if ($current['correct_option_key'] === null) {
                $current['import_warning'] = 'Missing correct answer key.';
                $warnings[] = "Objective {$current['number_label']} has no answer key.";
            } elseif (! in_array($current['correct_option_key'], $optionKeys, true)) {
                $current['import_warning'] = 'Correct answer key does not match an imported option.';
                $warnings[] = "Objective {$current['number_label']} has an invalid answer key.";
            }
            if (count($current['options']) < 2) {
                $warnings[] = "Objective {$current['number_label']} has fewer than two options.";
            }
        }

        $questions[] = $current;
    }

    private function loadXml(string $xml, string $label): DOMDocument
    {
        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument;
        $loaded = $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (! $loaded) {
            throw new RuntimeException("The DOCX {$label} XML is malformed.");
        }

        return $dom;
    }
}
