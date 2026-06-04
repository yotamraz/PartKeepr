<?php

namespace PartKeepr\CoreBundle\Tests;

class SystemInformationTest extends WebTestCase
{
    public function testSystemInformation()
    {
        $client = static::makeClient(true);

        $client->request(
            'GET',
            '/api/system_information'
        );

        $response = json_decode($client->getResponse()->getContent());

        $this->assertIsArray($response);

        $this->assertIsObject($response[0]);
        $this->assertTrue(property_exists($response[0], 'category'));
        $this->assertTrue(property_exists($response[0], 'name'));
        $this->assertTrue(property_exists($response[0], 'value'));
    }

    public function testSystemStatus()
    {
        $client = static::makeClient(true);

        $client->request(
            'GET',
            '/api/system_status'
        );

        $response = json_decode($client->getResponse()->getContent());

        $this->assertIsObject($response);
        $this->assertTrue(property_exists($response, 'inactiveCronjobCount'));
        $this->assertTrue(property_exists($response, 'inactiveCronjobs'));
        $this->assertIsArray($response->inactiveCronjobs);
        $this->assertTrue(property_exists($response, 'schemaStatus'));
    }
}
