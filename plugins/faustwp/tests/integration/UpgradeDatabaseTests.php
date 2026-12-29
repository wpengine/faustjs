<?php
/**
 * Tests database upgrades.
 */

namespace WPE\FaustWP\Tests\Integration;

use \WP_UnitTestCase;
use function WPE\FaustWP\Updates\upgrade_database;

/**
 * Class UpdatesTestCases
 *
 * @package FaustWP
 */
class UpgradeDatabaseTests extends WP_UnitTestCase {

	protected $versions;

	public function setUp(): void {
		parent::setUp();

		$file_data      = get_file_data( FAUSTWP_FILE, array( 'Version' => 'Version' ) );
		$plugin_version = $file_data['Version'];

		$this->versions = array(
			'old'     => '0.5.0',
			'current' => $plugin_version,
			'new'     => $this->new_version( $plugin_version ),
		);
	}

	public function tearDown(): void {
		parent::tearDown();

		delete_option( 'faustwp_current_version' );
	}

	/**
	 * @covers ::\WPE\FaustWP\Updates\upgrade_database()
	 */
	public function test_upgrade_database_installed_new_version(): void {
		update_option( 'faustwp_current_version', $this->versions['old'] );

		self::assertTrue( upgrade_database() );
		self::assertEquals( get_option( 'faustwp_current_version' ), $this->versions['current'] );
	}

	/**
	 * @covers ::\WPE\FaustWP\Updates\upgrade_database()
	 */
	public function test_upgrade_database_no_saved_version(): void {
		self::assertTrue( upgrade_database() );
		self::assertEquals( get_option( 'faustwp_current_version' ), $this->versions['current'] );
	}

	/**
	 * @covers ::\WPE\FaustWP\Updates\upgrade_database()
	 */
	public function test_upgrade_database_current_version(): void {
		update_option( 'faustwp_current_version', $this->versions['current'] );

		self::assertFalse( upgrade_database() );
		self::assertEquals( get_option( 'faustwp_current_version' ), $this->versions['current'] );
	}



	/**
	 * @covers ::\WPE\FaustWP\Updates\upgrade_database()
	 */
	public function test_upgrade_database_installed_old_version(): void {
		update_option( 'faustwp_current_version', $this->versions['new'] );

		self::assertFalse( upgrade_database() );
		self::assertEquals( get_option( 'faustwp_current_version' ), $this->versions['new'] );
	}

	/**
	 * Increments the patch version supplied for easier testing
	 *
	 * @param string $old_version The version to increment.
	 *
	 * @return string
	 */
	protected function new_version( $old_version ) {
		$version_parts = explode( '.', $old_version );

		$version_parts[2] = strval( intval( $version_parts[2] ) + 1 );

		return implode( '.', $version_parts );
	}

	/**
	 * @covers ::\WPE\FaustWP\Updates\upgrade_1_9_3()
	 */
	public function test_upgrade_1_9_3_removes_disallowed_block_files(): void {
		$blocks_dir = trailingslashit( wp_upload_dir()['basedir'] ) . 'faustwp/blocks';
		wp_mkdir_p( "$blocks_dir/my-block" );
		file_put_contents( "$blocks_dir/my-block/block.json", '{}' );
		file_put_contents( "$blocks_dir/my-block/index.asset.php", '<?php' );
		file_put_contents( "$blocks_dir/my-block/shell.php.png", '' );
		file_put_contents( "$blocks_dir/blocks.zip", '' );

		try {
			self::assertTrue( \WPE\FaustWP\Updates\upgrade_1_9_3() );

			self::assertFileExists( "$blocks_dir/my-block/block.json" );
			self::assertFileDoesNotExist( "$blocks_dir/my-block/index.asset.php" );
			self::assertFileDoesNotExist( "$blocks_dir/my-block/shell.php.png" );
			self::assertFileDoesNotExist( "$blocks_dir/blocks.zip" );
		} finally {
			exec( 'rm -rf ' . escapeshellarg( dirname( $blocks_dir ) ) );
		}
	}
}
