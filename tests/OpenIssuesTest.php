<?php

namespace JiraCloud\Test;

use DH\Adf\Node\Block\Document;
use JiraCloud\ADF\AtlassianDocumentFormat;
use JiraCloud\Board\BoardService;
use JiraCloud\Configuration\ArrayConfiguration;
use JiraCloud\Configuration\DotEnvConfiguration;
use JiraCloud\Issue\Comment;
use JiraCloud\Issue\Issue;
use JiraCloud\Issue\IssueField;
use JiraCloud\Issue\IssueService;
use JiraCloud\JiraClient;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use ReflectionClass;
use ReflectionMethod;

class OpenIssuesTest extends TestCase
{
    protected function tearDown(): void
    {
        putenv('JIRAAPI_V3_HOST');
        unset($_ENV['JIRAAPI_V3_HOST'], $_SERVER['JIRAAPI_V3_HOST']);
    }

    public function testEnvReadsServerAndGetenvWhenEnvSuperglobalIsEmpty(): void
    {
        $configuration = (new ReflectionClass(DotEnvConfiguration::class))->newInstanceWithoutConstructor();
        $env = new ReflectionMethod(DotEnvConfiguration::class, 'env');

        $_SERVER['JIRAAPI_V3_HOST'] = 'https://from-server.example';
        unset($_ENV['JIRAAPI_V3_HOST']);
        putenv('JIRAAPI_V3_HOST');

        $this->assertSame('https://from-server.example', $env->invoke($configuration, 'JIRAAPI_V3_HOST'));

        unset($_SERVER['JIRAAPI_V3_HOST'], $_ENV['JIRAAPI_V3_HOST']);
        putenv('JIRAAPI_V3_HOST=https://from-getenv.example');

        $this->assertSame('https://from-getenv.example', $env->invoke($configuration, 'JIRAAPI_V3_HOST'));
    }

    public function testCookieFileIsScopedToUserAndHost(): void
    {
        $alice = $this->client('alice@example.com', 'https://alpha.atlassian.net');
        $bob = $this->client('bob@example.com', 'https://alpha.atlassian.net');

        $aliceFile = $alice->cookieFileForCredentials('/tmp/jira-cookie.txt');
        $bobFile = $bob->cookieFileForCredentials('/tmp/jira-cookie.txt');

        $this->assertNotSame($aliceFile, $bobFile);
        $this->assertStringStartsWith('/tmp/jira-cookie-', $aliceFile);
        $this->assertStringEndsWith('.txt', $aliceFile);
    }

    public function testExistingSharedCookieDoesNotSkipBasicAuthForAnotherUser(): void
    {
        $dir = sys_get_temp_dir().'/jira-cookie-'.bin2hex(random_bytes(4));
        mkdir($dir);
        $shared = $dir.'/jira-cookie.txt';
        file_put_contents($shared, 'JSESSIONID=wrong-user');

        $client = $this->client('correct@example.com', 'https://alpha.atlassian.net', true, $shared);
        $headers = [];
        $curl = curl_init();
        $client->authorization($curl, $headers, $shared);
        unset($curl);

        $authorized = false;
        foreach ($headers as $header) {
            if (str_starts_with($header, 'Authorization: Basic ')) {
                $authorized = true;
            }
        }

        $this->assertTrue($authorized);
    }

    public function testMappedAdfSerializesAndExportsHtml(): void
    {
        $mapper = $this->mapper();
        $json = json_decode('{"type":"doc","version":1,"content":[{"type":"paragraph","content":[{"type":"text","text":"hello cloud"}]}]}');
        $adf = $mapper->map($json, (new ReflectionClass(AtlassianDocumentFormat::class))->newInstanceWithoutConstructor());

        $payload = $adf->jsonSerialize();

        $this->assertSame('doc', $payload['type']);
        $this->assertSame(1, $payload['version']);
        $this->assertSame('hello cloud', $payload['content'][0]['content'][0]['text']);
        $this->assertStringContainsString('hello cloud', $adf->exportHtml());
        $this->assertStringContainsString('<p>', $adf->exportHtml());
    }

    public function testBuiltDocumentSerializesAndExportsHtml(): void
    {
        $document = (new Document())
            ->heading(2)
                ->text('Title')
            ->end()
            ->paragraph()
                ->text('some ')
                ->strong('bold')
                ->text(' <b>text</b>')
            ->end();
        $content = [
            [
                'type' => 'heading',
                'attrs' => ['level' => 2],
                'content' => [['type' => 'text', 'text' => 'Title']],
            ],
            [
                'type' => 'paragraph',
                'content' => [
                    ['type' => 'text', 'text' => 'some '],
                    ['type' => 'text', 'text' => 'bold', 'marks' => [['type' => 'strong']]],
                    ['type' => 'text', 'text' => ' <b>text</b>'],
                ],
            ],
        ];

        $adf = new AtlassianDocumentFormat($document);
        $comment = (new Comment())->setBodyByAtlassianDocumentFormat($document);

        $this->assertEquals($content, json_decode(json_encode($adf), true)['content']);
        $this->assertEquals($content, json_decode(json_encode($comment), true)['body']['content']);

        $html = $adf->exportHtml();
        $this->assertStringContainsString('<h2>Title</h2>', $html);
        $this->assertStringContainsString('<strong>bold</strong>', $html);
        $this->assertStringContainsString('&lt;b&gt;text&lt;/b&gt;', $html);
    }

    public function testStringDescriptionBecomesAdfParagraph(): void
    {
        $mapper = $this->mapper();
        $json = json_decode('{"key":"TEST-1","fields":{"summary":"From agile","description":"wiki leftover"}}');
        $issue = $mapper->map($json, new Issue());

        $payload = json_decode(json_encode($issue->fields->description), true);

        $this->assertSame('doc', $payload['type']);
        $this->assertSame('wiki leftover', $payload['content'][0]['content'][0]['text']);
    }

    public function testCommentDeclaresProperties(): void
    {
        $property = new ReflectionClass(Comment::class);
        $this->assertTrue($property->hasProperty('properties'));
        $this->assertTrue($property->getProperty('properties')->isPublic());

        $comment = new Comment();
        $comment->properties = [['key' => 'sd.public.comment', 'value' => ['internal' => false]]];

        $this->assertArrayHasKey('properties', $comment->jsonSerialize());
    }

    public function testEnvironmentAndUserPickerPayloads(): void
    {
        $field = new IssueField(true);
        $field->setEnvironment('Browser: Chrome');
        $field->addUserCustomField('customfield_10300', 'account-1');
        $field->addUserCustomField('customfield_10301', ['account-1', 'account-2']);

        $payload = $field->jsonSerialize();

        $this->assertSame('doc', $payload['environment']['type']);
        $this->assertSame('Browser: Chrome', $payload['environment']['content'][0]['content'][0]['text']);
        $this->assertSame(['accountId' => 'account-1'], $payload['customfield_10300']);
        $this->assertSame(
            [['accountId' => 'account-1'], ['accountId' => 'account-2']],
            $payload['customfield_10301']
        );
    }

    public function testUntranslatedNameResolvesWorkflowTransitionId(): void
    {
        $service = new class($this->configuration(), new NullLogger()) extends IssueService {
            public string $seenName = '';

            protected function projectStatusTransitions(string $projectKey): array
            {
                return [[
                    'id' => '10001',
                    'name' => 'Done',
                    'untranslatedName' => 'Fertig',
                ]];
            }

            public function findTransitonId(string|int $issueIdOrKey, string $transitionToName): string
            {
                $this->seenName = $transitionToName;

                return '31';
            }
        };

        $this->assertSame('31', $service->findTransitonIdByUntranslatedName('TEST-1', 'Fertig'));
        $this->assertSame('Done', $service->seenName);
    }

    public function testChangeLogReadsPaginatedValues(): void
    {
        $service = new class($this->configuration(), new NullLogger()) extends IssueService {
            public array $calls = [];

            public function exec(string $context, array|string|null $post_data = null, ?string $custom_request = null, ?string $cookieFile = null): string|bool
            {
                $this->calls[] = [$context, $custom_request];

                return json_encode([
                    'startAt' => 100,
                    'maxResults' => 100,
                    'total' => 140,
                    'isLast' => false,
                    'values' => [[
                        'id' => '10001',
                        'created' => '2024-01-02T03:04:05.000+0000',
                        'author' => ['displayName' => 'Ada', 'accountId' => 'abc'],
                        'items' => [[
                            'field' => 'status',
                            'fromString' => 'Open',
                            'toString' => 'Done',
                        ]],
                    ]],
                ]);
            }
        };

        $page = $service->getChangeLogs('TEST-1', 100, 100);

        $this->assertStringContainsString('/issue/TEST-1/changelog', $service->calls[0][0]);
        $this->assertStringContainsString('startAt=100', $service->calls[0][0]);
        $this->assertSame(140, $page->total);
        $this->assertFalse($page->isLast);
        $this->assertCount(1, $page->histories);
        $this->assertSame('Done', $page->histories[0]->items[0]->toString);
    }

    public function testIssuePropertyRequests(): void
    {
        $service = new class($this->configuration(), new NullLogger()) extends IssueService {
            public array $calls = [];

            public function exec(string $context, array|string|null $post_data = null, ?string $custom_request = null, ?string $cookieFile = null): string|bool
            {
                $this->calls[] = [$context, $post_data, $custom_request];
                if ($custom_request === 'PUT' || $custom_request === 'DELETE') {
                    return '';
                }
                if (str_ends_with($context, '/properties')) {
                    return '{"keys":[{"key":"my.prop","self":"https://example/properties/my.prop"}]}';
                }

                return '{"key":"my.prop","value":{"color":"blue"}}';
            }
        };

        $keys = $service->getIssueProperties('TEST-1');
        $value = $service->getIssueProperty('TEST-1', 'my.prop');
        $service->setIssueProperty('TEST-1', 'my.prop', ['color' => 'blue']);
        $service->deleteIssueProperty('TEST-1', 'my.prop');

        $this->assertSame('my.prop', $keys[0]['key']);
        $this->assertSame(['color' => 'blue'], $value);
        $this->assertSame('PUT', $service->calls[2][2]);
        $this->assertSame('{"color":"blue"}', $service->calls[2][1]);
        $this->assertSame('DELETE', $service->calls[3][2]);
        $this->assertStringContainsString('/issue/TEST-1/properties/my.prop', $service->calls[2][0]);
    }

    public function testCreateUpdateAndDeleteBoard(): void
    {
        $service = new class($this->configuration(), new NullLogger()) extends BoardService {
            public array $calls = [];

            public function exec(string $context, array|string|null $post_data = null, ?string $custom_request = null, ?string $cookieFile = null): string|bool
            {
                $this->calls[] = [$context, $post_data, $custom_request];

                return '{"id":7,"self":"https://example/rest/agile/1.0/board/7","name":"Sprint board","type":"scrum"}';
            }
        };

        $created = $service->createBoard([
            'name' => 'Sprint board',
            'type' => 'scrum',
            'filterId' => 10000,
        ]);
        $service->updateBoard(7, ['name' => 'Renamed']);
        $service->deleteBoard(7);

        $this->assertSame(7, $created->id);
        $this->assertSame('POST', $service->calls[0][2]);
        $this->assertStringContainsString('"filterId":10000', $service->calls[0][1]);
        $this->assertSame('PUT', $service->calls[1][2]);
        $this->assertStringContainsString('/board/7', $service->calls[1][0]);
        $this->assertSame('DELETE', $service->calls[2][2]);
    }

    public function testReadmeMatchesCurrentCloudApi(): void
    {
        $readme = file_get_contents(dirname(__DIR__).'/README.md');

        $this->assertStringContainsString('nextPageToken', $readme);
        $this->assertStringContainsString('isLast', $readme);
        $this->assertStringNotContainsString('$ret->total', $readme);
        $this->assertStringNotContainsString('IssueFieldV3', $readme);
        $this->assertStringNotContainsString('DescriptionV3', $readme);
        $this->assertStringNotContainsString('api/2/search', $readme);
        $this->assertStringContainsString('addUserCustomField', $readme);
        $this->assertStringContainsString('exportHtml', $readme);
    }

    private function mapper(): \JsonMapper
    {
        $mapper = new \JsonMapper();
        $mapper->bStrictNullTypes = false;
        $mapper->bStrictObjectTypeChecking = false;

        return $mapper;
    }

    private function configuration(bool $cookieAuth = false, ?string $cookieFile = null): ArrayConfiguration
    {
        return new ArrayConfiguration([
            'jiraHost' => 'https://alpha.atlassian.net',
            'jiraUser' => 'alice@example.com',
            'personalAccessToken' => 'token',
            'jiraLogEnabled' => true,
            'cookieAuthEnabled' => $cookieAuth,
            'cookieFile' => $cookieFile ?? 'jira-cookie.txt',
        ]);
    }

    private function client(string $user, string $host, bool $cookieAuth = true, ?string $cookieFile = null): JiraClient
    {
        return new class(new ArrayConfiguration([
            'jiraHost' => $host,
            'jiraUser' => $user,
            'personalAccessToken' => 'token',
            'jiraLogEnabled' => true,
            'cookieAuthEnabled' => $cookieAuth,
            'cookieFile' => $cookieFile ?? 'jira-cookie.txt',
        ]), new NullLogger()) extends JiraClient {
            public function cookieFileForCredentials(?string $cookieFile = null): string
            {
                return parent::cookieFileForCredentials($cookieFile);
            }

            public function authorization(\CurlHandle $ch, array &$curl_http_headers, ?string $cookieFile = null): void
            {
                parent::authorization($ch, $curl_http_headers, $cookieFile);
            }
        };
    }
}
