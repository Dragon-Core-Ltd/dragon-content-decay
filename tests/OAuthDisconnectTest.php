<?php
/**
 * Disconnect: Google is asked to revoke the saved grant only when a
 * connection is saved, and the local connection is always cleared.
 *
 * @package DragonContentDecay
 */

use DragonContentDecay\Crypto;
use DragonContentDecay\OAuth;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class OAuthDisconnectTest extends TestCase {

	protected function setUp(): void {
		dragoncontentdecay_test_reset();
		update_option( 'dragoncontentdecay_google_client_id', 'client-id' );
		OAuth::set_client_secret( 'client-secret' );
	}

	private function oauth(): OAuth {
		return new class() extends OAuth {
			/**
			 * Token sets handed to the revocation request.
			 *
			 * @var array[]
			 */
			public array $revoked = array();

			protected function request_token_revoke( array $tokens ): void {
				$this->revoked[] = $tokens;
			}
		};
	}

	private function store_tokens( array $tokens ): void {
		update_option( 'dragoncontentdecay_google_tokens', Crypto::encrypt( wp_json_encode( $tokens ) ) );
	}

	public function test_disconnect_without_a_saved_connection_does_not_call_google(): void {
		$oauth = $this->oauth();

		$oauth->disconnect();

		$this->assertSame( array(), $oauth->revoked );
	}

	public function test_disconnect_revokes_the_saved_tokens_once(): void {
		$this->store_tokens(
			array(
				'access_token'  => 'access-1',
				'refresh_token' => 'refresh-1',
				'expires_in'    => 3600,
				'created'       => time(),
			)
		);
		$oauth = $this->oauth();

		$oauth->disconnect();

		$this->assertCount( 1, $oauth->revoked );
		$this->assertSame( 'refresh-1', $oauth->revoked[0]['refresh_token'] );
	}

	public function test_disconnect_clears_the_local_connection_either_way(): void {
		$this->store_tokens( array( 'access_token' => 'access-1' ) );
		update_option( 'dragoncontentdecay_google_granted_scopes', OAuth::SCOPE_ANALYTICS );
		update_option( 'dragoncontentdecay_google_auth_revoked', 1 );

		$this->oauth()->disconnect();

		$this->assertSame( '', get_option( 'dragoncontentdecay_google_tokens', '' ) );
		$this->assertSame( '', get_option( 'dragoncontentdecay_google_granted_scopes', '' ) );
		$this->assertFalse( OAuth::is_access_revoked() );
	}

	public function test_a_failed_revocation_still_clears_the_local_connection(): void {
		$this->store_tokens( array( 'access_token' => 'access-1' ) );
		$oauth = new class() extends OAuth {
			protected function request_token_revoke( array $tokens ): void {
				unset( $tokens );
				throw new \RuntimeException( 'network down' );
			}
		};

		$oauth->disconnect();

		$this->assertSame( '', get_option( 'dragoncontentdecay_google_tokens', '' ) );
	}

	public function test_disconnect_without_google_credentials_does_not_call_google(): void {
		update_option( 'dragoncontentdecay_google_client_id', '' );
		$this->store_tokens( array( 'access_token' => 'access-1' ) );
		$oauth = $this->oauth();

		$oauth->disconnect();

		$this->assertSame( array(), $oauth->revoked );
		$this->assertSame( '', get_option( 'dragoncontentdecay_google_tokens', '' ) );
	}

	/**
	 * Through Google's real client, with its HTTP layer replaced by a recorder:
	 * no saved connection means no request at all.
	 */
	public function test_google_client_sends_nothing_without_a_saved_connection(): void {
		$oauth   = new OAuth();
		$history = array();
		$stack   = HandlerStack::create( new MockHandler( array( new Response( 200 ) ) ) );
		$stack->push( Middleware::history( $history ) );
		$oauth->get_client()->setHttpClient( new \GuzzleHttp\Client( array( 'handler' => $stack ) ) );

		$oauth->disconnect();

		$this->assertCount( 0, $history );
	}

	public function test_google_client_revokes_the_refresh_token_of_a_saved_connection(): void {
		$this->store_tokens(
			array(
				'access_token'  => 'access-1',
				'refresh_token' => 'refresh-1',
				'expires_in'    => 3600,
				'created'       => time(),
			)
		);
		$oauth   = new OAuth();
		$history = array();
		$stack   = HandlerStack::create( new MockHandler( array( new Response( 200 ) ) ) );
		$stack->push( Middleware::history( $history ) );
		$oauth->get_client()->setHttpClient( new \GuzzleHttp\Client( array( 'handler' => $stack ) ) );

		$oauth->disconnect();

		$this->assertCount( 1, $history );
		$this->assertSame( 'https://oauth2.googleapis.com/revoke', (string) $history[0]['request']->getUri() );
		$this->assertSame( 'token=refresh-1', (string) $history[0]['request']->getBody() );
	}
}
