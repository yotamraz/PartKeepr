<?php

namespace PartKeepr\AuthBundle\Tests;

use PartKeepr\CoreBundle\Tests\WebTestCase;

class UserPreferenceTest extends WebTestCase
{
    protected function setUp(): void
    {
        $this->loadFixtures(
            [
                'PartKeepr\AuthBundle\DataFixtures\LoadUserData',
            ]
        )->getReferenceRepository();
    }

    public function testPreferences()
    {
        $client = static::makeClient(true);

        $request = [
            'preferenceKey'   => 'foobar',
            'preferenceValue' => '1234',
        ];

        $client->request(
            'POST',
            '/api/user_preferences',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($request)
        );

        $response = json_decode($client->getResponse()->getContent());

        $this->assertIsObject($response, var_export($client->getResponse()->getContent(), true));

        $this->assertTrue(property_exists($response, 'preferenceKey'));
        $this->assertTrue(property_exists($response, 'preferenceValue'));
        $this->assertEquals('foobar', $response->preferenceKey);
        $this->assertEquals('1234', $response->preferenceValue);

        $client->request(
            'GET',
            '/api/user_preferences',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json']
        );

        $response = json_decode($client->getResponse()->getContent());

        $this->assertIsArray($response);

        $preference = $response[0];

        $this->assertTrue(property_exists($preference, 'preferenceKey'));
        $this->assertTrue(property_exists($preference, 'preferenceValue'));
        $this->assertEquals('foobar', $preference->preferenceKey);
        $this->assertEquals('1234', $preference->preferenceValue);
    }
}
