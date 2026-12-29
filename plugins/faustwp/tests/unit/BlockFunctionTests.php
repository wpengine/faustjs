<?php

namespace WPE\FaustWP\Tests\Unit;

use Mockery;
use WPE\FaustWP\Blocks;
use WP_Error;
use Brain\Monkey;
use function Brain\Monkey\Functions\stubs;

class BlockFunctionTests extends FaustUnitTest {

    public function setUp(): void {
        parent::setUp();
    }

    public function tearDown(): void {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test handle_uploaded_blockset with a valid file.
     */
    public function test_handle_uploaded_blockset_with_valid_file() {
        $file = [
            'name'     => 'test.zip',
            'type'     => 'application/zip',
            'tmp_name' => '/tmp/test.zip'
        ];
        $dirs = [
            'target' => '/path/to/target',
            'temp'   => '/path/to/temp'
        ];

        stubs([
            'WPE\FaustWP\Blocks\validate_uploaded_file'     => true,
            'WPE\FaustWP\Blocks\define_directories'         => $dirs,
            'WPE\FaustWP\Blocks\ensure_directories_exist'   => true,
            'WPE\FaustWP\Blocks\process_and_replace_blocks' => true,
        ]);

        $this->assertTrue( Blocks\handle_uploaded_blockset( $file ) );
    }

    /**
     * Test handle_uploaded_blockset with an invalid file type.
     */
    public function test_handle_uploaded_blockset_with_invalid_file_type() {
        $file = [
            'name'     => 'test.txt',
            'type'     => 'text/plain',
            'tmp_name' => '/tmp/test.txt'
        ];
    
        stubs([
            'WPE\FaustWP\Blocks\validate_uploaded_file' => function() {
                return new WP_Error( 'wrong_type', 'Not a zip file' );
            }
        ]);
    
        $result = Blocks\handle_uploaded_blockset( $file );
        $this->assertInstanceOf( WP_Error::class, $result );
        $this->assertEquals( 'wrong_type', $result->get_error_code() );
    }

    /**
     * Test validate_uploaded_file with a valid zip file.
     */
    public function test_validate_uploaded_file_with_valid_zip() {
        $file = [
            'type'     => 'application/zip',
            'tmp_name' => '/tmp/test.zip'
        ];

        $filesystem = Mockery::mock( WP_Filesystem_Base::class );
        $filesystem->shouldReceive( 'is_readable' )->with( $file['tmp_name'] )->andReturn( true );

        $this->assertTrue( Blocks\validate_uploaded_file( $filesystem, $file ) );
    }

    /**
     * Test validate_uploaded_file with an invalid file type.
     */
    public function test_validate_uploaded_file_with_invalid_type() {
        $file = [
            'type'     => 'text/plain',
            'tmp_name' => '/tmp/test.txt'
        ];

        $filesystem = Mockery::mock( WP_Filesystem_Base::class );

        $result = Blocks\validate_uploaded_file( $filesystem, $file );
        $this->assertInstanceOf( WP_Error::class, $result );
        $this->assertEquals( 'wrong_type', $result->get_error_code() );
    }

    /**
     * Test validate_uploaded_file with a non-readable file.
     */
    public function test_validate_uploaded_file_with_non_readable_file() {
        $file = [
            'type'     => 'application/zip',
            'tmp_name' => '/tmp/test.zip'
        ];

        $filesystem = Mockery::mock( WP_Filesystem_Base::class );
        $filesystem->shouldReceive( 'is_readable' )->with( $file['tmp_name'] )->andReturn( false );

        $result = Blocks\validate_uploaded_file( $filesystem, $file );
        $this->assertInstanceOf( WP_Error::class, $result );
        $this->assertEquals( 'file_read_error', $result->get_error_code() );
    }

    /**
     * Test define_directories to ensure it returns correct paths.
     */
    public function test_define_directories() {
        $dirs = Blocks\define_directories();

        $this->assertIsArray( $dirs );
        $this->assertArrayHasKey( 'target', $dirs );
        $this->assertArrayHasKey( 'temp', $dirs );
    }

    /**
     * Test ensure_directories_exist for existing directories.
     */
    public function test_ensure_directories_exist() {
        $dirs = Blocks\define_directories();

        $filesystem = Mockery::mock( 'WP_Filesystem_Base' );
        $filesystem->shouldReceive( 'is_dir' )->andReturn( true );
        $filesystem->shouldReceive( 'mkdir' )->andReturn( true );

        $this->assertTrue( Blocks\ensure_directories_exist( $dirs ) );
    }

    /**
     * #2311: a failed unzip must not leave the uploaded zip behind. The zip is
     * in the temporary directory, so cleaning that up removes it.
     */
    public function test_process_and_replace_blocks_cleans_up_on_unzip_failure() {
        $file = [
            'name'     => 'mock.zip',
            'type'     => 'application/zip',
            'tmp_name' => '/tmp/mock.zip',
        ];
        $dirs = [
            'target' => '/uploads/blocks',
            'temp'   => '/uploads/tmp_blocks',
        ];
        $error          = new WP_Error( 'unzip_error', 'mock unzip failure' );
        $cleanup_called = false;

        stubs([
            'WPE\FaustWP\Blocks\move_uploaded_file'     => true,
            'WPE\FaustWP\Blocks\unzip_uploaded_file'    => $error,
            'WPE\FaustWP\Blocks\replace_blocks'         => function () {
                throw new \LogicException( 'replace_blocks must not run when unzipping fails' );
            },
            'WPE\FaustWP\Blocks\cleanup_temp_directory' => function () use ( &$cleanup_called ) {
                $cleanup_called = true;
            },
        ]);

        $filesystem = Mockery::mock( 'WP_Filesystem_Base' );

        $result = Blocks\process_and_replace_blocks( $filesystem, $file, $dirs );

        $this->assertSame( $error, $result );
        $this->assertTrue( $cleanup_called, 'cleanup_temp_directory must run when unzipping fails.' );
    }

    public function test_process_and_replace_blocks_success_path() {
        $file = [
            'name'     => 'mock.zip',
            'type'     => 'application/zip',
            'tmp_name' => '/tmp/mock.zip',
        ];
        $dirs = [
            'target' => '/uploads/blocks',
            'temp'   => '/uploads/tmp_blocks',
        ];

        $cleanup_called = false;
        stubs([
            'WPE\FaustWP\Blocks\move_uploaded_file'        => true,
            'WPE\FaustWP\Blocks\unzip_uploaded_file'       => true,
            'WPE\FaustWP\Blocks\validate_extracted_blocks' => true,
            'WPE\FaustWP\Blocks\replace_blocks'            => true,
            'WPE\FaustWP\Blocks\match_blocks_permissions'  => null,
            'WPE\FaustWP\Blocks\cleanup_temp_directory'    => function () use ( &$cleanup_called ) {
                $cleanup_called = true;
            },
        ]);

        $filesystem = Mockery::mock( 'WP_Filesystem_Base' );

        $this->assertTrue( Blocks\process_and_replace_blocks( $filesystem, $file, $dirs ) );
        $this->assertTrue( $cleanup_called, 'cleanup_temp_directory must run on the success path.' );
    }

    /**
     * @dataProvider block_file_provider
     */
    public function test_is_allowed_block_file( $filename, $allowed ) {
        $this->assertSame( $allowed, Blocks\is_allowed_block_file( $filename ) );
    }

    public function block_file_provider() {
        return [
            [ 'my-block/block.json', true ],
            [ 'my-block/index.js', true ],
            [ 'my-block/index.asset.json', true ],
            [ 'my-block/style-index.css', true ],
            [ 'my-block/index.js.map', true ],
            [ 'my-block/index.js.LICENSE.txt', true ],
            [ 'my-block/fonts/Inter.WOFF2', true ],
            [ 'my-block/render.php', false ],
            [ 'my-block/index.asset.php', false ],
            [ 'my-block/evil.PHP', false ],
            [ 'my-block/evil.phtml', false ],
            [ 'my-block/evil.php5', false ],
            [ 'my-block/evil.phar', false ],
            [ 'my-block/evil.php.png', false ],
            [ 'my-block/evil.phtml.js', false ],
            [ 'my-block/.htaccess', false ],
            [ 'my-block/.user.ini', false ],
            [ 'my-block/README', false ],
            [ 'my-block/archive.zip', false ],
        ];
    }

    public function test_validate_extracted_blocks() {
        $dir = sys_get_temp_dir() . '/faustwp-extracted-' . uniqid();
        mkdir( "$dir/my-block/build", 0755, true );
        file_put_contents( "$dir/my-block/block.json", '{}' );
        file_put_contents( "$dir/my-block/build/index.js", '' );

        try {
            $this->assertTrue( Blocks\validate_extracted_blocks( $dir ) );

            file_put_contents( "$dir/my-block/build/index.asset.php", '<?php' );
            $result = Blocks\validate_extracted_blocks( $dir );
            $this->assertInstanceOf( WP_Error::class, $result );
            $this->assertSame( 'disallowed_file', $result->get_error_code() );
            $this->assertStringContainsString( 'my-block/build/index.asset.php', $result->get_error_message() );

            unlink( "$dir/my-block/build/index.asset.php" );
            symlink( '/etc', "$dir/my-block/link.json" );
            $this->assertInstanceOf( WP_Error::class, Blocks\validate_extracted_blocks( $dir ) );
        } finally {
            exec( 'rm -rf ' . escapeshellarg( $dir ) );
        }
    }

    /**
     * Uploads a real zip through process_and_replace_blocks().
     *
     * @param array $entries Zip entry name => contents.
     */
    private function upload_zip( array $entries, array $dirs ) {
        WP_Filesystem();
        global $wp_filesystem;

        $zip_path = sys_get_temp_dir() . '/faustwp-upload-' . uniqid() . '.zip';
        $zip      = new \ZipArchive();
        $zip->open( $zip_path, \ZipArchive::CREATE );
        foreach ( $entries as $name => $contents ) {
            $zip->addFromString( $name, $contents );
        }
        $zip->close();

        Blocks\ensure_directories_exist( $dirs );

        return Blocks\process_and_replace_blocks(
            $wp_filesystem,
            [ 'name' => 'blocks.zip', 'type' => 'application/zip', 'tmp_name' => $zip_path ],
            $dirs
        );
    }

    public function test_process_and_replace_blocks_rejects_php_and_extracts_nothing() {
        $base = sys_get_temp_dir() . '/faustwp-' . uniqid();
        $dirs = [ 'target' => "$base/blocks", 'temp' => "$base/tmp_blocks" ];

        try {
            $result = $this->upload_zip(
                [
                    'evil/block.json'     => '{"name":"evil/poc","viewScript":"file:./evil.js"}',
                    'evil/evil.js'        => '',
                    'evil/evil.asset.php' => '<?php',
                ],
                $dirs
            );

            $this->assertInstanceOf( WP_Error::class, $result );
            $this->assertFileDoesNotExist( "$base/blocks/evil" );
            $this->assertFileDoesNotExist( "$base/tmp_blocks" );
        } finally {
            exec( 'rm -rf ' . escapeshellarg( $base ) );
        }
    }

    public function test_process_and_replace_blocks_replaces_uploaded_block_directories() {
        $base = sys_get_temp_dir() . '/faustwp-' . uniqid();
        $dirs = [ 'target' => "$base/blocks", 'temp' => "$base/tmp_blocks" ];
        mkdir( "$base/blocks/my-block", 0755, true );
        mkdir( "$base/blocks/other-block", 0755, true );
        file_put_contents( "$base/blocks/my-block/old.js", '' );
        file_put_contents( "$base/blocks/other-block/block.json", '{}' );

        try {
            $result = $this->upload_zip(
                [
                    'my-block/block.json' => '{"name":"my/block"}',
                    'my-block/index.js'   => '',
                ],
                $dirs
            );

            $this->assertTrue( $result );
            $this->assertFileExists( "$base/blocks/my-block/block.json" );
            $this->assertFileExists( "$base/blocks/my-block/index.js" );
            $this->assertFileDoesNotExist( "$base/blocks/my-block/old.js" );
            $this->assertFileExists( "$base/blocks/other-block/block.json", 'Blocks missing from the upload must be kept.' );
            $this->assertFileDoesNotExist( "$base/tmp_blocks" );
        } finally {
            exec( 'rm -rf ' . escapeshellarg( $base ) );
        }
    }

    public function test_restrict_uploaded_block_metadata() {
        $dir = sys_get_temp_dir() . '/faustwp-block-' . uniqid();
        mkdir( $dir );
        file_put_contents( "$dir/view.asset.php", '<?php' );

        try {
            $metadata = Blocks\restrict_uploaded_block_metadata(
                [
                    'file'             => "$dir/block.json",
                    'name'             => 'my/block',
                    'render'           => 'file:./render.php',
                    'variations'       => 'file:./variations.php',
                    'editorScript'     => 'file:./index.js',
                    'viewScript'       => 'file:./view.js',
                    'viewScriptModule' => [ 'file:./view.js', 'file:./module.js' ],
                    'script'           => 'wp-blocks',
                    'style'            => 'file:./style.css',
                ]
            );

            $this->assertArrayNotHasKey( 'render', $metadata );
            $this->assertArrayNotHasKey( 'variations', $metadata );
            $this->assertArrayNotHasKey( 'viewScript', $metadata );
            $this->assertSame( 'file:./index.js', $metadata['editorScript'] );
            $this->assertSame( [ 'file:./module.js' ], $metadata['viewScriptModule'] );
            $this->assertSame( 'wp-blocks', $metadata['script'] );
            $this->assertSame( 'file:./style.css', $metadata['style'] );

            $variations = [ [ 'name' => 'one' ] ];
            $this->assertSame( $variations, Blocks\restrict_uploaded_block_metadata( [ 'variations' => $variations ] )['variations'] );
        } finally {
            exec( 'rm -rf ' . escapeshellarg( $dir ) );
        }
    }

    /**
     * #1942: extracted files get the blocks directory's permissions, so the web
     * server can serve block scripts even when FS_CHMOD_FILE is restrictive.
     */
    public function test_match_blocks_permissions_uses_blocks_dir_permissions() {
        $blocks_dir = sys_get_temp_dir() . '/faustwp-blocks-' . uniqid();
        mkdir( "$blocks_dir/my-block/build", 0700, true );
        file_put_contents( "$blocks_dir/my-block/block.json", '{}' );
        file_put_contents( "$blocks_dir/my-block/build/index.js", '' );
        file_put_contents( "$blocks_dir/blocks.zip", '' );
        chmod( $blocks_dir, 0755 );
        chmod( "$blocks_dir/my-block", 0700 );
        chmod( "$blocks_dir/my-block/block.json", 0600 );
        chmod( "$blocks_dir/my-block/build/index.js", 0600 );
        chmod( "$blocks_dir/blocks.zip", 0600 );

        try {
            Blocks\match_blocks_permissions( $blocks_dir );
            clearstatcache();

            $perms = function ( $path ) {
                return fileperms( $path ) & 0777;
            };
            $this->assertSame( 0755, $perms( "$blocks_dir/my-block" ) );
            $this->assertSame( 0755, $perms( "$blocks_dir/my-block/build" ) );
            $this->assertSame( 0644, $perms( "$blocks_dir/my-block/block.json" ) );
            $this->assertSame( 0644, $perms( "$blocks_dir/my-block/build/index.js" ) );
            $this->assertSame( 0600, $perms( "$blocks_dir/blocks.zip" ), 'Files outside block directories must be left alone.' );
        } finally {
            exec( 'rm -rf ' . escapeshellarg( $blocks_dir ) );
        }
    }

}
