<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_open_admin_panel(): void
    {
        $user = User::factory()->create();
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($user)->get('/admin')->assertForbidden();

        $this->artisan('user:make-admin', ['email' => $user->email])->assertExitCode(0);
        $this->actingAs($user->fresh())->get('/admin')
            ->assertOk()->assertSee($user->email)->assertDontSee($user->password);
    }

    public function test_post_flow_owner_checks_escaping_and_search(): void
    {
        [$owner, $other] = User::factory(2)->create();

        $this->actingAs($owner)->get('/posts/create')->assertOk();
        $this->actingAs($owner)->post('/posts', ['title' => 'Hello', 'content' => '<script>x()</script>']);
        $post = $owner->posts()->firstOrFail();

        $this->actingAs($other)->post("/posts/{$post->id}/comments", ['comment' => 'Nice'])->assertRedirect();
        $this->get("/posts/{$post->id}")->assertOk()->assertSee('Nice')->assertDontSee('<script>x()', false);
        $this->actingAs($other)->get("/posts/{$post->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/posts/{$post->id}", ['title' => 'a', 'content' => 'b'])->assertForbidden();
        $this->actingAs($other)->delete("/posts/{$post->id}")->assertForbidden();
        $this->get('/search?q=Hello')->assertOk()->assertSee('Hello');
        $this->actingAs($owner)->get('/dashboard')->assertOk()->assertSee('Hello');
        $this->actingAs($owner)->get('/profile')->assertOk();
        $this->actingAs($owner)->delete("/posts/{$post->id}")->assertRedirect();
        $this->assertDatabaseCount('comments', 0);
    }
}
