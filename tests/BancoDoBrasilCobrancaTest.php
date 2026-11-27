<?php
use PHPUnit\Framework\TestCase;
use Lopescte\BB\BBCobranca;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;

class BancoDoBrasilCobrancaTest extends TestCase
{
    public function testCriarCobranca()
    {
        $mockResponse = new Response(200, [], json_encode(['status' => 'SUCESSO']));

        $mockClient = $this->getMockBuilder(Client::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['post'])
            ->getMock();

        $mockClient->expects($this->once())
            ->method('post')
            ->willReturn($mockResponse);

        $stub = new BBCobranca('fake-token');
        $reflection = new \ReflectionClass($stub);
        $prop = $reflection->getProperty('client');
        $prop->setAccessible(true);
        $prop->setValue($stub, $mockClient);

        $response = $stub->criarCobranca(['valor' => 100]);
        $this->assertEquals('SUCESSO', $response['status']);
    }
}
