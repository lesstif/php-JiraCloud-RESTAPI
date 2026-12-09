<?php

namespace JiraCloud\Test;

use PHPUnit\Framework\TestCase;
use JiraCloud\Dumper;
use JiraCloud\Issue\Reporter;

class SerializeTest extends TestCase
{
    /**
     * @see https://github.com/lesstif/php-jira-rest-client/issues/18
     */
    public function testDefaultAssignee()
    {
        $r = new Reporter();

        $r->name = '-1';
        $r->emailAddress = 'user@example.com';
        $r->avatarUrls = null;

        $d = $r->jsonSerialize();

        //  passing a name value of '' then serialized array has 'name' key and empty value.
       // $this->assertEquals(true, array_key_exists('name', $d), 'Can\'t found "name" key.');
        $this->assertEquals(false, array_key_exists('avatarUrls', $d));
    }

    public function testSerialize()
    {
        $r = new Reporter();

        $r->name = 'KwangSeob Jeong';
        $r->emailAddress = 'user@example.com';
        $r->avatarUrls = [
            '48x48' => 'http://my.avatar.com/avatarUrls',
            '24x24' => 'http://my.avatar.com/avatarUrls',
            '16x16' => 'http://my.avatar.com/avatarUrls',
            '32x32' => 'http://my.avatar.com/avatarUrls',
        ];
        $r->displayName = 'lesstif';

        $d = $r->toArray(['name', 'emailAddress'], $excludeMode = true);
        Dumper::dump($d);

        // serialized array have not 'name' and 'emailAddress' keys.
        $this->assertEquals(false, array_key_exists('name', $d), '"name" key is exists!.');
        $this->assertEquals(false, array_key_exists('emailAddress', $d));

        $d = $r->toArray(['name', 'emailAddress'], $excludeMode = false);

        // serialized array must have only 'name' and 'emailAddress' keys.
        $this->assertEquals(true, array_key_exists('name', $d), '"name" key is not exists!.');
        $this->assertEquals(true, array_key_exists('emailAddress', $d));
        $this->assertEquals(2, count($d));
        Dumper::dump($d);
    }
}
