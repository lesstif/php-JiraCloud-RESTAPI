<?php

namespace JiraCloud\ADF;

use DH\Adf\Node\Block\Document;
use DH\Adf\Node\Node;

/**
 * Class AtlassianDocumentFormat.
 */
#[\AllowDynamicProperties]
class AtlassianDocumentFormat implements \JsonSerializable
{
    public ?string $type = null;

    public ?array $content = null;

    public ?int $version = null;

    private ?Document $document = null;

    public function __construct(Document|Node|string $document)
    {
        if (is_string($document)) {
            $this->document = (new Document())
                ->paragraph()
                ->text($document)
                ->end();

            return;
        }

        $this->document = $document;
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        if ($this->document !== null) {
            return $this->document->jsonSerialize();
        }

        $payload = [];
        if ($this->type !== null) {
            $payload['type'] = $this->type;
        }
        if ($this->version !== null) {
            $payload['version'] = $this->version;
        }
        if ($this->content !== null) {
            $payload['content'] = json_decode(json_encode($this->content), true);
        }

        return $payload;
    }

    /**
     * Render this document as HTML.
     *
     * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/53
     */
    public function exportHtml(): string
    {
        $data = json_decode(json_encode($this->jsonSerialize()), true);
        if (!is_array($data) || !isset($data['type'])) {
            return '';
        }

        return (new \DH\Adf\Exporter\Html\Block\DocumentExporter(Document::load($data)))->export();
    }

    public function setDocument(Document|Node $document)
    {
        $this->document = $document;
    }
}
