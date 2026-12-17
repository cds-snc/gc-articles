<?php

use CDS\Wpml\Api\Endpoints;
use CDS\Wpml\Post;

beforeEach(function() {
	global $wp_rest_server;
	$this->server = $wp_rest_server = new \WP_REST_Server();
	$this->baseRoute = 'cds/wpml';

	do_action( 'rest_api_init' );
});

test('constructor', function() {
	$that = $this;
	$endpoints = new Endpoints();

	$assertPropertyClosure = function() use ($that) {
		expect($this->post)->toBeInstanceOf(Post::class);
		expect($this->namespace)->toBe("cds/wpml");
	};

	$doAssertPropertyClosure = $assertPropertyClosure->bindTo($endpoints, get_class($endpoints));

	$doAssertPropertyClosure();
});

test('getInstance', function() {
	$messages = Endpoints::getInstance();
	$this->assertInstanceOf(Endpoints::class, $messages);
});

test('getAvailablePages English', function() {
	global $sitepress;

	wp_set_current_user($this->factory()->user->create(['role' => 'administrator']));

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive("get_language_for_element")->andReturn('en');
	$sitepress->shouldReceive("get_object_id")->andReturn(1);

	$this->factory()->post->create_many(5, [
		'post_type' => 'page'
	]);

	$request  = new WP_REST_Request('GET', '/cds/wpml/pages/en');
	$response = $this->server->dispatch($request);

	$body = $response->get_data();

	expect($body)
		->toBeArray()
		->toHaveCount(5)
		->each
		->toHaveKeys(['ID', 'post_title', 'post_type', 'language_code', 'translated_post_id', 'is_translated'])
		->toHaveKey('language_code', 'en');
})->group('wpml');

test('getAvailablePages French', function() {
	global $sitepress;

	wp_set_current_user($this->factory()->user->create(['role' => 'administrator']));

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive("get_language_for_element")->andReturn('fr');
	$sitepress->shouldReceive("get_object_id")->andReturn(1);

	$this->factory()->post->create_many(5, [
		'post_type' => 'page'
	]);

	$request  = new WP_REST_Request('GET', '/cds/wpml/pages/fr');
	$response = $this->server->dispatch($request);

	$body = $response->get_data();

	expect($body)
		->toBeArray()
		->toHaveCount(5)
		->each
		->toHaveKeys(['ID', 'post_title', 'post_type', 'language_code', 'translated_post_id', 'is_translated'])
		->toHaveKey('language_code', 'fr');
})->group('wpml');

test('saveTranslation validate translationId numeric', function() {
	$post_id = $this->factory()->post->create();
	$translation_id = $this->factory()->post->create();

	$request  = new WP_REST_Request( 'POST', "/cds/wpml/posts/{$post_id}/translation" );
	$request->set_query_params([
		'translationId' => 'dd'
	]);

	$response = $this->server->dispatch( $request );

	expect($response->get_status())->toBe(400);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	expect($response->get_data())
		->toBeArray()
		->toHaveKey('code', 'rest_invalid_param');

	expect($response->get_data()['data']['params'])
		->toBeArray()
		->toHaveKey('translationId', 'Translation post ID must be numeric');
});

test('saveTranslation validate translationId invalid', function() {
	$post_id = $this->factory()->post->create();
	$translation_id = $this->factory()->post->create();

	$request  = new WP_REST_Request( 'POST', "/cds/wpml/posts/{$post_id}/translation" );
	$request->set_query_params([
		'translationId' => '0'
	]);

	$response = $this->server->dispatch( $request );

	expect($response->get_status())->toBe(400);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	expect($response->get_data())
		->toBeArray()
		->toHaveKey('code', 'rest_invalid_param');

	expect($response->get_data()['data']['params'])
		->toBeArray()
		->toHaveKey('translationId', 'Translation post ID invalid');
});

test('saveTranslation validate translationId sameId', function() {
	$post_id = $this->factory()->post->create();
	$translation_id = $this->factory()->post->create();

	global $sitepress;

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive("get_language_for_element")->andReturn('fr');


	$request  = new WP_REST_Request( 'POST', "/cds/wpml/posts/{$post_id}/translation" );
	$request->set_query_params([
		'translationId' => $post_id
	]);

	$response = $this->server->dispatch( $request );

	expect($response->get_status())->toBe(400);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	expect($response->get_data())
		->toBeArray()
		->toHaveKey('code', 'rest_invalid_param');

	expect($response->get_data()['data']['params'])
		->toBeArray()
		->toHaveKey('translationId', 'Translation post ID cannot be the same as original Post ID');
});

test('saveTranslation validate original does not exist', function() {
	$post_id = 444;
	$translationId = 445;

	$request  = new WP_REST_Request( 'POST', "/cds/wpml/posts/{$post_id}/translation" );
	$request->set_query_params([
		'translationId' => $translationId
	]);

	$response = $this->server->dispatch( $request );

	expect($response->get_status())->toBe(400);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	expect($response->get_data())
		->toBeArray()
		->toHaveKey('code', 'rest_invalid_param');

	expect($response->get_data()['data']['params'])
		->toBeArray()
		->toHaveKey('translationId', 'The post you are looking for does not exist');
});

test('saveTranslation validate translationId does not exist', function() {
	$post_id = $this->factory()->post->create();
	$translationId = 445;

	$request  = new WP_REST_Request( 'POST', "/cds/wpml/posts/{$post_id}/translation" );
	$request->set_query_params([
		'translationId' => $translationId
	]);

	$response = $this->server->dispatch( $request );

	expect($response->get_status())->toBe(400);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	expect($response->get_data())
		->toBeArray()
		->toHaveKey('code', 'rest_invalid_param');

	expect($response->get_data()['data']['params'])
		->toBeArray()
		->toHaveKey('translationId', 'The post you want to set as the translation does not exist');
});

test('saveTranslation validate different types', function() {
	$post_id = $this->factory()->post->create();
	$translationId = $this->factory()->post->create([
		'post_type' => 'page'
	]);

	$request  = new WP_REST_Request( 'POST', "/cds/wpml/posts/{$post_id}/translation" );
	$request->set_query_params([
		'translationId' => $translationId
	]);

	$response = $this->server->dispatch( $request );

	expect($response->get_status())->toBe(400);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	expect($response->get_data())
		->toBeArray()
		->toHaveKey('code', 'rest_invalid_param');

	expect($response->get_data()['data']['params'])
		->toBeArray()
		->toHaveKey('translationId', 'Posts are not the same post_type');
});

test('saveTranslation validate same language', function() {
	$post_id = $this->factory()->post->create();
	$translationId = $this->factory()->post->create();

	$request  = new WP_REST_Request( 'POST', "/cds/wpml/posts/{$post_id}/translation" );
	$request->set_query_params([
		'translationId' => $translationId
	]);

	$response = $this->server->dispatch( $request );

	expect($response->get_status())->toBe(400);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	expect($response->get_data())
		->toBeArray()
		->toHaveKey('code', 'rest_invalid_param');

	expect($response->get_data()['data']['params'])
		->toBeArray()
		->toHaveKey('translationId', 'Can’t assign a post’s translation to another post in the same language');
});

test('getTranslation good ID with translated post', function() {
	global $sitepress;

	wp_set_current_user($this->factory()->user->create(['role' => 'administrator']));

	$translationId = $this->factory()->post->create();

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive("get_language_for_element")->andReturn('en');
	$sitepress->shouldReceive("get_object_id")->andReturn($translationId);

	$post = $this->factory()->post->create_and_get();
	$postID = $post->ID;

	$request  = new WP_REST_Request('GET', "/cds/wpml/posts/{$postID}/translation");
	$response = $this->server->dispatch($request);

	expect($response->get_status())->toBe(200);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	$body = $response->get_data();

	expect($body)
		->toBeArray()
		->toHaveKeys(['ID', 'post_title', 'post_type', 'language_code', 'translated_post_id', 'is_translated'])
		->toHaveKey('ID', $post->ID)
		->toHaveKey('translated_post_id', $translationId)
		->toHaveKey('is_translated', true);
})->group('wpml');

test('getTranslation good ID with NO translated post', function() {
	global $sitepress;

	wp_set_current_user($this->factory()->user->create(['role' => 'administrator']));

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive("get_language_for_element")->andReturn('en');
	// return null instead of ID for translated post
	$sitepress->shouldReceive("get_object_id")->andReturn(null);

	$post = $this->factory()->post->create_and_get();
	$postID = $post->ID;

	$request  = new WP_REST_Request('GET', "/cds/wpml/posts/{$postID}/translation");
	$response = $this->server->dispatch($request);

	expect($response->get_status())->toBe(200);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	$body = $response->get_data();

	expect($body)
		->toBeArray()
		->toHaveKeys(['ID', 'post_title', 'post_type', 'language_code', 'translated_post_id', 'is_translated'])
		->toHaveKey('ID', $post->ID)
		->toHaveKey('translated_post_id', null)
		->toHaveKey('is_translated', false);
})->group('wpml');

test('getTranslation error on bad ID', function() {
	wp_set_current_user($this->factory()->user->create(['role' => 'administrator']));

	$post = $this->factory()->post->create_and_get();
	$badPostID = $post->ID + 1;

	$request  = new WP_REST_Request('GET', "/cds/wpml/posts/{$badPostID}/translation");
	$response = $this->server->dispatch($request);

	expect($response->get_status())->toBe(404);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	$body = $response->get_data();

	expect($body)
		->toBeArray()
		->toHaveKey('code', 'post_not_found');
});

function actAsWriter(): void {
	add_role('test_writer', 'Test Writer', [
		'read' => true,
		'edit_posts' => true,
		'edit_pages' => true,
	]);

	wp_set_current_user(wp_insert_user([
		'user_login' => 'test_writer_' . wp_generate_password(6, false),
		'user_pass'  => wp_generate_password(),
		'role'       => 'test_writer',
	]));
}

test('getAvailablePages hides content the user cannot read', function() {
	global $sitepress;

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive("get_language_for_element")->andReturn('en');
	$sitepress->shouldReceive("get_object_id")->andReturn(1);

	$adminID = $this->factory()->user->create(['role' => 'administrator']);
	$publicID = $this->factory()->post->create(['post_type' => 'page', 'post_status' => 'publish', 'post_author' => $adminID]);
	$this->factory()->post->create(['post_type' => 'page', 'post_status' => 'private', 'post_author' => $adminID]);
	$this->factory()->post->create(['post_type' => 'post', 'post_status' => 'draft', 'post_author' => $adminID]);

	actAsWriter();

	$pages = $this->server->dispatch(new WP_REST_Request('GET', '/cds/wpml/pages/en'))->get_data();
	expect(array_column($pages, 'ID'))->toBe([$publicID]);

	$posts = $this->server->dispatch(new WP_REST_Request('GET', '/cds/wpml/posts/en'))->get_data();
	expect($posts)->toBeEmpty();
});

test('getTranslation forbidden for post the user cannot read', function() {
	$adminID = $this->factory()->user->create(['role' => 'administrator']);
	$postID = $this->factory()->post->create(['post_status' => 'private', 'post_author' => $adminID]);

	actAsWriter();

	$response = $this->server->dispatch(new WP_REST_Request('GET', "/cds/wpml/posts/{$postID}/translation"));

	expect($response->get_status())->toBe(403);
	expect($response->get_data())->not->toHaveKey('post_title');
});

test('listing and getTranslation do not expose a hidden linked translation', function() {
	global $sitepress;

	$adminID = $this->factory()->user->create(['role' => 'administrator']);
	$hiddenID = $this->factory()->post->create(['post_status' => 'private', 'post_author' => $adminID]);
	$postID = $this->factory()->post->create(['post_type' => 'page', 'post_status' => 'publish', 'post_author' => $adminID]);

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive("get_language_for_element")->andReturn('en');
	$sitepress->shouldReceive("get_object_id")->andReturn($hiddenID);

	actAsWriter();

	$pages = $this->server->dispatch(new WP_REST_Request('GET', '/cds/wpml/pages/en'))->get_data();
	$single = $this->server->dispatch(new WP_REST_Request('GET', "/cds/wpml/posts/{$postID}/translation"))->get_data();

	expect($pages)->toHaveCount(1);

	foreach ([$pages[0], $single] as $body) {
		expect($body)
			->toHaveKey('translated_post_id', null)
			->toHaveKey('is_translated', true)
			->toHaveKey('has_hidden_translation', true);
	}
});

test('unsetTranslation error on bad ID', function() {
	wp_set_current_user($this->factory()->user->create(['role' => 'administrator']));

	$post = $this->factory()->post->create_and_get();
	$badPostID = $post->ID + 1;

	$request  = new WP_REST_Request('DELETE', "/cds/wpml/posts/{$badPostID}/translation");
	$response = $this->server->dispatch($request);

	expect($response->get_status())->toBe(404);
	expect($response)
		->toBeInstanceOf('WP_REST_Response');

	$body = $response->get_data();

	expect($body)
		->toBeArray()
		->toHaveKey('code', 'post_not_found');
});

/**
 * A contributor's French draft, another author's published English post, and that
 * author's draft and published French posts, with WPML lookups driven by $links.
 */
function setUpTranslationPermissions(WP_UnitTest_Factory $factory, array $links = []): array
{
	global $sitepress;

	$author = $factory->user->create(['role' => 'author']);
	$contributor = $factory->user->create(['role' => 'contributor']);

	$posts = [
		'ownDraft' => $factory->post->create(['post_author' => $contributor, 'post_status' => 'draft']),
		'published' => $factory->post->create(['post_author' => $author, 'post_status' => 'publish']),
		'othersDraft' => $factory->post->create(['post_author' => $author, 'post_status' => 'draft']),
		'othersFrench' => $factory->post->create(['post_author' => $author, 'post_status' => 'publish']),
	];
	$languages = [$posts['ownDraft'] => 'fr', $posts['othersFrench'] => 'fr'];
	$linkedIds = [];
	foreach ($links as $from => $to) {
		$linkedIds[$posts[$from]] = $posts[$to];
		$linkedIds[$posts[$to]] = $posts[$from];
	}

	$sitepress = Mockery::mock('\SitePress');
	$sitepress->shouldReceive('get_language_for_element')->andReturnUsing(fn($id) => $languages[$id] ?? 'en');
	$sitepress->shouldReceive('get_object_id')->andReturnUsing(fn($id) => $linkedIds[$id] ?? null);
	$sitepress->shouldReceive('get_element_trid')->andReturn('1');
	$sitepress->shouldReceive('set_element_language_details_action');

	wp_set_current_user($contributor);

	return $posts;
}

function translationRequest(string $method, int $postId, ?int $translationId = null): WP_REST_Request
{
	$request = new WP_REST_Request($method, "/cds/wpml/posts/{$postId}/translation");

	if ($translationId) {
		$request->set_query_params(['translationId' => $translationId]);
	}

	return $request;
}

test('translation changes require edit_post on the post being changed', function($method) {
	$posts = setUpTranslationPermissions($this->factory());

	$response = $this->server->dispatch(translationRequest($method, $posts['published'], $posts['ownDraft']));

	expect($response->get_status())->toBe(403);
})->with(['POST', 'DELETE'])->group('wpml');

test('saveTranslation allows linking to a readable target with no translation', function() {
	$posts = setUpTranslationPermissions($this->factory());

	$response = $this->server->dispatch(translationRequest('POST', $posts['ownDraft'], $posts['published']));

	expect($response->get_status())->toBe(200);
})->group('wpml');

test('saveTranslation allows re-saving the existing link', function() {
	$posts = setUpTranslationPermissions($this->factory(), ['ownDraft' => 'published']);

	$response = $this->server->dispatch(translationRequest('POST', $posts['ownDraft'], $posts['published']));

	expect($response->get_status())->toBe(200);
})->group('wpml');

test('saveTranslation rejects a target the user cannot read', function() {
	$posts = setUpTranslationPermissions($this->factory());

	$response = $this->server->dispatch(translationRequest('POST', $posts['ownDraft'], $posts['othersDraft']));

	expect($response->get_status())->toBe(403);
})->group('wpml');

test('saveTranslation rejects breaking the target\'s link to a post the user cannot edit', function() {
	$posts = setUpTranslationPermissions($this->factory(), ['published' => 'othersFrench']);

	$response = $this->server->dispatch(translationRequest('POST', $posts['ownDraft'], $posts['published']));

	expect($response->get_status())->toBe(403);
})->group('wpml');

test('unsetTranslation allows unlinking an editable post from a post the user cannot edit', function() {
	$posts = setUpTranslationPermissions($this->factory(), ['ownDraft' => 'published']);

	$response = $this->server->dispatch(translationRequest('DELETE', $posts['ownDraft']));

	expect($response->get_status())->toBe(200);
})->group('wpml');
