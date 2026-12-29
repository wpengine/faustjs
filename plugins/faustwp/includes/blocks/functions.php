<?php
/**
 * Block support functions for FaustWP.
 *
 * @package FaustWP
 */

namespace WPE\FaustWP\Blocks;

use WP_Error;

require_once ABSPATH . 'wp-admin/includes/file.php';

/**
 * Handles the uploaded blockset file and unzips it.
 *
 * @param array $file The uploaded file details.
 * @return WP_Error|bool
 */
function handle_uploaded_blockset( $file ) {
	WP_Filesystem();
	global $wp_filesystem;

	$error = validate_uploaded_file( $wp_filesystem, $file );
	if ( is_wp_error( $error ) ) {
		return $error;
	}

	$dirs  = define_directories();
	$error = ensure_directories_exist( $dirs );
	if ( is_wp_error( $error ) ) {
		return $error;
	}

	return process_and_replace_blocks( $wp_filesystem, $file, $dirs );
}

/**
 * Processes the uploaded blockset file: unzips it into the temporary directory,
 * checks the extracted files, and replaces the matching block directories.
 *
 * @param WP_Filesystem_Base $wp_filesystem Filesystem object.
 * @param array              $file The uploaded file details.
 * @param array              $dirs Directories array.
 * @return WP_Error|bool True on success, WP_Error on failure.
 */
function process_and_replace_blocks( $wp_filesystem, $file, $dirs ) {
	$zip_file = trailingslashit( $dirs['temp'] ) . sanitize_file_name( basename( $file['name'] ) );
	// Unguessable, so extracted files can't be requested before they are checked.
	$extract_dir = trailingslashit( $dirs['temp'] ) . 'extracted-' . wp_generate_password( 20, false );

	$result = move_uploaded_file( $wp_filesystem, $file, $zip_file );

	if ( ! is_wp_error( $result ) ) {
		$result = unzip_uploaded_file( $zip_file, $extract_dir );
	}

	if ( ! is_wp_error( $result ) ) {
		$result = validate_extracted_blocks( $extract_dir );
	}

	if ( ! is_wp_error( $result ) ) {
		$result = replace_blocks( $wp_filesystem, $extract_dir, $dirs['target'] );
	}

	cleanup_temp_directory( $wp_filesystem, $dirs['temp'] );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	match_blocks_permissions( $dirs['target'] );

	return true;
}

/**
 * Whether a blockset file is a static asset.
 *
 * Blocks registered from block.json can make WordPress require PHP files next
 * to them, and some servers run files such as evil.php.png, so no part of the
 * name may be a server-side script extension either.
 *
 * @param string $filename The file name.
 * @return bool
 */
function is_allowed_block_file( $filename ) {
	$allowed_extensions = array( 'json', 'js', 'mjs', 'cjs', 'css', 'map', 'txt', 'svg', 'png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'ico', 'woff', 'woff2', 'ttf', 'otf', 'eot' );

	$parts = explode( '.', strtolower( wp_basename( $filename ) ) );
	if ( count( $parts ) < 2 || ! in_array( array_pop( $parts ), $allowed_extensions, true ) ) {
		return false;
	}

	array_shift( $parts );
	foreach ( $parts as $part ) {
		if ( preg_match( '/^(php\d*|phtml|pht|phar|phps|inc|cgi|pl|py|sh|asp|aspx|jsp|shtml|htaccess)$/', $part ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Checks that every extracted file is an allowed block asset.
 *
 * @param string $dir The directory the blockset was extracted to.
 * @return WP_Error|true
 */
function validate_extracted_blocks( $dir ) {
	try {
		$paths = new \RecursiveIteratorIterator(
			new \RecursiveDirectoryIterator( $dir, \FilesystemIterator::SKIP_DOTS ),
			\RecursiveIteratorIterator::SELF_FIRST
		);

		foreach ( $paths as $path => $info ) {
			if ( $info->isLink() || ( $info->isFile() && ! is_allowed_block_file( $path ) ) ) {
				return new WP_Error(
					'disallowed_file',
					/* translators: %s: file path inside the blockset */
					sprintf( esc_html__( 'The blockset contains a file type that is not allowed: %s', 'faustwp' ), esc_html( substr( $path, strlen( trailingslashit( $dir ) ) ) ) ),
					array( 'status' => 400 )
				);
			}
		}
	} catch ( \UnexpectedValueException $e ) {
		return new WP_Error( 'file_read_error', esc_html__( 'Could not read the extracted blockset', 'faustwp' ) );
	}

	return true;
}

/**
 * Deletes files that blockset uploads aren't allowed to contain, which uploads
 * from before the file type check may have left in the blocks directory.
 *
 * @return void
 */
function remove_disallowed_block_files() {
	// The directory register_custom_blocks() loads blocks from.
	$blocks_dir = trailingslashit( wp_upload_dir()['basedir'] ) . 'faustwp/blocks';
	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}

	try {
		$paths = new \RecursiveIteratorIterator(
			new \RecursiveDirectoryIterator( $blocks_dir, \FilesystemIterator::SKIP_DOTS ),
			\RecursiveIteratorIterator::CHILD_FIRST
		);

		foreach ( $paths as $path => $info ) {
			if ( $info->isLink() || ( $info->isFile() && ! is_allowed_block_file( $path ) ) ) {
				wp_delete_file( $path );
			}
		}
	} catch ( \UnexpectedValueException $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch
		// Leave an unreadable directory as it is.
	}
}

/**
 * Replaces the block directories that the blockset contains, so files from an
 * earlier upload don't stay behind.
 *
 * @param WP_Filesystem_Base $wp_filesystem Filesystem object.
 * @param string             $from The directory the blockset was extracted to.
 * @param string             $to   The blocks directory.
 * @return WP_Error|true
 */
function replace_blocks( $wp_filesystem, $from, $to ) {
	foreach ( (array) glob( trailingslashit( $from ) . '*', GLOB_ONLYDIR ) as $block_dir ) {
		$existing = trailingslashit( $to ) . wp_basename( $block_dir );
		if ( $wp_filesystem->exists( $existing ) ) {
			$wp_filesystem->delete( $existing, true );
		}
	}

	return copy_dir( $from, $to );
}

/**
 * Validates the uploaded file type and readability.
 *
 * @param WP_Filesystem_Base $wp_filesystem Filesystem object.
 * @param array              $file The uploaded file details.
 * @return WP_Error|bool
 */
function validate_uploaded_file( $wp_filesystem, $file ) {
	if ( 'application/zip' !== $file['type'] ) {
		return new WP_Error( 'wrong_type', esc_html__( 'Not a zip file', 'faustwp' ) );
	}

	if ( ! $wp_filesystem->is_readable( $file['tmp_name'] ) ) {
		return new WP_Error( 'file_read_error', esc_html__( 'Uploaded file is not readable', 'faustwp' ) );
	}

	return true;
}

/**
 * Defines and returns necessary directories for file processing.
 *
 * @return array
 */
function define_directories() {
	$upload_dir = wp_upload_dir();
	$base_dir   = trailingslashit( $upload_dir['basedir'] ) . trailingslashit( FAUSTWP_SLUG );

	return array(
		'target' => $base_dir . 'blocks',
		'temp'   => $base_dir . 'tmp_blocks',
	);
}

/**
 * Ensures that the necessary directories exist.
 *
 * @param array $dirs Directories array.
 * @return WP_Error|true
 */
function ensure_directories_exist( $dirs ) {
	foreach ( $dirs as $dir ) {
		if ( ! wp_mkdir_p( $dir ) ) {
			/* translators: %s: directory path */
			return new WP_Error( 'mkdir_error', sprintf( esc_html__( 'Could not create directory: %s', 'faustwp' ), $dir ) );
		}
	}

	return true;
}

/**
 * Moves the uploaded file to the target directory.
 *
 * @param WP_Filesystem_Base $wp_filesystem Filesystem object.
 * @param array              $file The uploaded file details.
 * @param string             $target_file The target file path.
 * @return WP_Error|bool True on success, WP_Error on failure.
 */
function move_uploaded_file( $wp_filesystem, $file, $target_file ) {
	if ( ! $wp_filesystem->move( $file['tmp_name'], $target_file, true ) ) {
		return new WP_Error( 'move_error', esc_html__( 'Could not move uploaded file', 'faustwp' ) );
	}
	return true;
}

/**
 * Unzips the uploaded file.
 *
 * @param string $target_file The target file path.
 * @param string $destination The destination directory for unzipping.
 * @return WP_Error|bool True on success, WP_Error on failure.
 */
function unzip_uploaded_file( $target_file, $destination ) {
	$unzip_result = unzip_file( $target_file, $destination );
	if ( is_wp_error( $unzip_result ) ) {
		return $unzip_result;
	}
	return true;
}

/**
 * Gives the extracted block files the same permissions as the blocks directory.
 *
 * The unzip_file() function writes with FS_CHMOD_FILE and FS_CHMOD_DIR. Some
 * hosts set those so the web server can't read the files, and the block editor
 * then can't load the block scripts. Core matches media uploads to their
 * directory the same way. This calls chmod() directly because
 * WP_Filesystem_Direct::chmod() treats a 0600 file as 0644 and skips it.
 *
 * @see https://github.com/wpengine/faustjs/issues/1942
 *
 * @param string $blocks_dir The blocks directory path.
 * @return void
 */
function match_blocks_permissions( $blocks_dir ) {
	$stat = @stat( $blocks_dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( ! $stat ) {
		return;
	}

	$dir_perms  = $stat['mode'] & 0777;
	$file_perms = $stat['mode'] & 0666;

	// Only touch block directories, not files such as zips from older uploads.
	foreach ( (array) glob( trailingslashit( $blocks_dir ) . '*', GLOB_ONLYDIR ) as $block_dir ) {
		if ( is_link( $block_dir ) ) {
			continue;
		}

		set_permissions( $block_dir, $dir_perms );

		try {
			$paths = new \RecursiveIteratorIterator(
				new \RecursiveDirectoryIterator( $block_dir, \FilesystemIterator::SKIP_DOTS ),
				\RecursiveIteratorIterator::SELF_FIRST
			);

			foreach ( $paths as $path => $info ) {
				if ( ! $info->isLink() ) {
					set_permissions( $path, $info->isDir() ? $dir_perms : $file_perms );
				}
			}
		} catch ( \UnexpectedValueException $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch
			// An unreadable directory keeps its permissions, as it did before.
		}
	}
}

/**
 * Sets a path's permissions if they differ from the given ones.
 *
 * @param string $path  File or directory path.
 * @param int    $perms Permissions to set.
 * @return void
 */
function set_permissions( $path, $perms ) {
	if ( ( fileperms( $path ) & 0777 ) !== $perms ) {
		// Silenced because chmod() warns on files PHP doesn't own, which would break the JSON response.
		@chmod( $path, $perms ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_chmod
	}
}

/**
 * Cleans up temporary files or directories.
 *
 * @param WP_Filesystem_Base $wp_filesystem Filesystem object.
 * @param string             $temp_dir The temporary directory path.
 * @return void
 */
function cleanup_temp_directory( $wp_filesystem, $temp_dir ) {
	if ( $wp_filesystem->is_dir( $temp_dir ) ) {
		$wp_filesystem->delete( $temp_dir, true );
	}
}

/**
 * Registers a block asset (script or style) if the file exists.
 *
 * This function checks for the existence of the asset file based on the provided metadata
 * and field name, and then registers the asset with WordPress if the file is found.
 *
 * @param array  $metadata     Block metadata, typically from block.json.
 * @param string $field_name   Asset type field name (e.g., editorScript, editorStyle).
 * @param string $block_name   Unique name of the block.
 * @param array  $dependencies Array of script or style dependencies.
 * @param string $version      Version string for the asset.
 * @return string|false        Registered handle on success, false on failure.
 */
function register_block_asset( $metadata, $field_name, $block_name, $dependencies, $version ) {
	// Ensure that the asset path is set in the metadata.
	if ( empty( $metadata[ $field_name ] ) ) {
		return false;
	}

	// Process the asset path and construct the full URL.
	$processed_asset_path = remove_block_asset_path_prefix( $metadata[ $field_name ] );
	$full_url             = trailingslashit( wp_upload_dir()['baseurl'] ) . 'faustwp/blocks/' . $block_name . '/' . ltrim( $processed_asset_path, '/' );

	// Construct the file system path to check for file existence.
	$file_system_path = trailingslashit( wp_upload_dir()['basedir'] ) . 'faustwp/blocks/' . $block_name . '/' . ltrim( $processed_asset_path, '/' );

	// Check if the asset file exists in the file system.
	if ( ! file_exists( $file_system_path ) ) {
		return false;
	}

	// Generate a handle and register the asset.
	$handle = generate_block_asset_handle( $metadata['name'], $field_name );
	if ( strpos( strtolower( $field_name ), 'script' ) !== false ) {
		wp_register_script( $handle, $full_url, $dependencies, $version, true );
	} elseif ( strpos( strtolower( $field_name ), 'style' ) !== false ) {
		wp_register_style( $handle, $full_url, $dependencies, $version );
	} else {
		return false;
	}

	return $handle;
}
