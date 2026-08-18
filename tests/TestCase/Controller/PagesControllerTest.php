<?php
namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestCase;

/**
 * The CakePHP diagnostic page is retained as framework history but is not
 * publicly routable in the completed application.
 */
class PagesControllerTest extends IntegrationTestCase
{
    /**
     * @return void
     */
    public function testDiagnosticPageRequiresAuthorization()
    {
        $this->get('/pages/display/home');

        $this->assertResponseCode(302);
        $this->assertRedirect('/users/login');
    }
}
