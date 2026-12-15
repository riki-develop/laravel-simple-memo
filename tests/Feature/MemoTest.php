<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_memo_lifecycle()
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $credentials = ['email' => 'memo@example.test', 'password' => 'local-test'];
        $this->post('/register', $credentials + [
            'name' => 'Tester',
            'password_confirmation' => $credentials['password'],
        ])->assertRedirect('/home');
        $this->post('/logout');
        $this->assertGuest();
        $this->post('/login', $credentials)->assertRedirect('/home');
        $this->assertAuthenticated();

        $this->post('/store', ['content' => '初回メモ', 'new_tag' => '旅行'])->assertRedirect('/home');
        $this->get('/home')->assertOk()->assertSee('初回メモ')->assertSee('旅行');
        $this->post('/store', ['content' => '宿泊候補', 'new_tag' => '', 'tags' => [1]])->assertRedirect('/home');
        $this->get('/home?tag=1')->assertSee('宿泊候補');
        $this->get('/edit/2')->assertOk();
        $this->post('/update', ['memo_id' => 2, 'content' => '予約済み', 'new_tag' => ''])->assertRedirect('/home');
        $this->get('/home')->assertSee('予約済み');
        $this->get('/home?tag=1')->assertDontSee('予約済み');
        $this->post('/destroy', ['memo_id' => 2])->assertRedirect('/home');
        $this->get('/home')->assertDontSee('予約済み')->assertSee('初回メモ');
    }
}
