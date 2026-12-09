<?php

namespace JiraCloud\Board;

use JiraCloud\Configuration\ConfigurationInterface;
use JiraCloud\Epic\Epic;
use JiraCloud\Issue\AgileIssue;
use JiraCloud\Sprint\Sprint;
use Psr\Log\LoggerInterface;

class BoardService extends \JiraCloud\JiraClient
{
    private $uri = '/board';

    private $agileVersion = '1.0';

    public function __construct(?ConfigurationInterface $configuration = null, ?LoggerInterface $logger = null, $path = './')
    {
        parent::__construct($configuration, $logger, $path);
        $this->setAPIUri('/rest/agile/'.$this->agileVersion);
    }

    /**
     * get all boards list.
     *
     * @param array $paramArray
     *
     * @throws \JiraCloud\JiraException
     *
     * @return \ArrayObject|Board[]|null array of Board class
     */
    public function getBoardList($paramArray = []): ?\ArrayObject
    {
        $json = $this->exec($this->uri.$this->toHttpQueryParameter($paramArray), null);

        try {
            return $this->json_mapper->mapArray(
                json_decode($json, false, 512, $this->getJsonOptions())->values,
                new \ArrayObject(),
                Board::class
            );
        } catch (\JsonException $exception) {
            $this->log->error("Response cannot be decoded from json\nException: {$exception->getMessage()}");

            return null;
        }
    }

    public function getBoard($id, $paramArray = []): ?Board
    {
        $json = $this->exec($this->uri.'/'.$id.$this->toHttpQueryParameter($paramArray), null);

        try {
            return $this->json_mapper->map(
                json_decode($json, false, 512, $this->getJsonOptions()),
                new Board()
            );
        } catch (\JsonException $exception) {
            $this->log->error("Response cannot be decoded from json\nException: {$exception->getMessage()}");

            return null;
        }
    }

    /**
     * @return \ArrayObject|AgileIssue[]|null
     */
    public function getBoardIssues($id, $paramArray = []): ?\ArrayObject
    {
        $json = $this->exec($this->uri.'/'.$id.'/issue'.$this->toHttpQueryParameter($paramArray), null);

        try {
            return $this->json_mapper->mapArray(
                json_decode($json, false, 512, $this->getJsonOptions())->issues,
                new \ArrayObject(),
                AgileIssue::class
            );
        } catch (\JsonException $exception) {
            $this->log->error("Response cannot be decoded from json\nException: {$exception->getMessage()}");

            return null;
        }
    }

    /**
     * @return \ArrayObject|AgileIssue[]|null
     */
    public function getBoardBacklogIssues($id, array $paramArray = []): ?\ArrayObject
    {
        $json = $this->exec($this->uri.'/'.$id.'/backlog'.$this->toHttpQueryParameter($paramArray), null);

        try {
            return $this->json_mapper->mapArray(
                json_decode($json, false, 512, $this->getJsonOptions())->issues,
                new \ArrayObject(),
                AgileIssue::class
            );
        } catch (\JsonException $exception) {
            $this->log->error("Response cannot be decoded from json\nException: {$exception->getMessage()}");

            return null;
        }
    }

    /**
     * @return \ArrayObject|Sprint[]|null
     */
    public function getBoardSprints($boardId, $paramArray = []): ?\ArrayObject
    {
        $json = $this->exec($this->uri.'/'.$boardId.'/sprint'.$this->toHttpQueryParameter($paramArray), null);

        try {
            return $this->json_mapper->mapArray(
                json_decode($json, false, 512, $this->getJsonOptions())->values,
                new \ArrayObject(),
                Sprint::class
            );
        } catch (\JsonException $exception) {
            $this->log->error("Response cannot be decoded from json\nException: {$exception->getMessage()}");

            return null;
        }
    }

    /**
     * @return \ArrayObject|Epic[]|null
     */
    public function getBoardEpics($boardId, $paramArray = []): ?\ArrayObject
    {
        $json = $this->exec($this->uri.'/'.$boardId.'/epic'.$this->toHttpQueryParameter($paramArray), null);

        try {
            return $this->json_mapper->mapArray(
                json_decode($json, false, 512, $this->getJsonOptions())->values,
                new \ArrayObject(),
                Epic::class
            );
        } catch (\JsonException $exception) {
            $this->log->error("Response cannot be decoded from json\nException: {$exception->getMessage()}");

            return null;
        }
    }

    public function getBoardColumnConfiguration($boardId, $paramArray = []): ?BoardColumnConfig
    {
        $json = $this->exec($this->uri.'/'.$boardId.'/configuration'.$this->toHttpQueryParameter($paramArray), null);

        try {
            return $this->json_mapper->map(
                json_decode($json, false, 512, $this->getJsonOptions())->columnConfig,
                BoardColumnConfig::class
            );
        } catch (\JsonException $exception) {
            $this->log->error("Response cannot be decoded from json\nException: {$exception->getMessage()}");

            return null;
        }
    }

    /**
     * @param array<string, mixed> $payload name, type, filterId, and optional location
     *
     * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/57
     */
    public function createBoard(array $payload): ?Board
    {
        $json = $this->exec($this->uri, json_encode($payload), 'POST');

        return $this->json_mapper->map(json_decode($json), new Board());
    }

    /**
     * @param array<string, mixed> $payload
     *
     * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/57
     */
    public function updateBoard(int|string $boardId, array $payload): ?Board
    {
        $json = $this->exec($this->uri.'/'.$boardId, json_encode($payload), 'PUT');

        return $this->json_mapper->map(json_decode($json), new Board());
    }

    /**
     * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/57
     */
    public function deleteBoard(int|string $boardId): bool
    {
        $this->exec($this->uri.'/'.$boardId, null, 'DELETE');

        return true;
    }
}
