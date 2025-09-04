<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    #[Test]
    public function hello_world_route_should_return_status_success(): void
    {
        #Teniendo
        //teniendo unas credenciales de autenticación

        #Haciendo
        //una petición con las credenciales
        $response = $this->get('api/hello-world');

        #Esperando
        //yo espero que se muestre el mensaje "hello world!"
        $response->assertJson(['msg' => 'hello, world!']);
    }
}
