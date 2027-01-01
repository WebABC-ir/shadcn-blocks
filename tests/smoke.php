<?php
/**
 * Static smoke & guardrail suite for Shadcn WP Blocks.
 *
 * Run via: php tests/smoke.php
 *
 * @package ShadcnBlocks
 */

declare(strict_types=1);

$root     = dirname( __DIR__ );
$failures = array();
$checks   = 0;

// 1. Version parity across shadcn-blocks.php header, SHADCN_BLOCKS_VERSION, and package.json.
$checks++;
$plugin_php   = (string) file_get_contents( $root . '/shadcn-blocks.php' );
$package_json = json_decode( (string) file_get_contents( $root . '/package.json' ), true );

preg_match( '/^\s*\*\s*Version:\s*([^\s]+)/m', $plugin_php, $m_header );
preg_match( "/define\(\s*'SHADCN_BLOCKS_VERSION'\s*,\s*'([^']+)'\s*\)/", $plugin_php, $m_const );

$v_header = $m_header[1] ?? '';
$v_const  = $m_const[1] ?? '';
$v_pkg    = is_array( $package_json ) ? (string) ( $package_json['version'] ?? '' ) : '';

if ( '' === $v_header || $v_header !== $v_const || $v_header !== $v_pkg ) {
	$failures[] = sprintf(
		'Version mismatch: header=%s, SHADCN_BLOCKS_VERSION=%s, package.json=%s',
		$v_header,
		$v_const,
		$v_pkg
	);
}

// 2. Release packaging guard (.distignore excludes CI, tests, and node_modules).
$checks++;
$distignore_path = $root . '/.distignore';
if ( ! file_exists( $distignore_path ) ) {
	$failures[] = 'Missing .distignore file.';
} else {
	$distignore = (string) file_get_contents( $distignore_path );
	foreach ( array( '.github/', 'tests/', 'node_modules/' ) as $entry ) {
		if ( false === strpos( $distignore, $entry ) ) {
			$failures[] = sprintf( '.distignore missing required entry: %s', $entry );
		}
	}
}

// 3. Static security, hygiene & PHP 8.2+ deprecation scan across PHP files.
$skip_dirs = array( '.git', 'node_modules', 'vendor', 'build', 'tests' );
$iter      = new RecursiveIteratorIterator(
	new RecursiveCallbackFilterIterator(
		new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ),
		static function ( SplFileInfo $file ) use ( $skip_dirs ): bool {
			return ! ( $file->isDir() && in_array( $file->getFilename(), $skip_dirs, true ) );
		}
	)
);

$php_files = 0;
foreach ( $iter as $file ) {
	if ( ! $file->isFile() || 'php' !== $file->getExtension() ) {
		continue;
	}
	$php_files++;
	$rel     = ltrim( str_replace( $root, '', $file->getPathname() ), '/' );
	$content = (string) file_get_contents( $file->getPathname() );

	// 3a. No hardcoded secrets.
	if ( preg_match( '/(sk-[a-zA-Z0-9]{20,}|AIza[0-9A-Za-z\-_]{30,}|ghp_[a-zA-Z0-9]{30,}|-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----)/', $content ) ) {
		$failures[] = "Potential hardcoded secret in {$rel}";
	}

	// 3b. No debug output leaks.
	if ( preg_match( '/\b(var_dump|print_r)\s*\(/', $content ) ) {
		$failures[] = "Debug output call (var_dump/print_r) in {$rel}";
	}

	// 3c. No disabled TLS verification.
	if ( preg_match( "/['\"]sslverify['\"]\s*=>\s*false/i", $content ) ) {
		$failures[] = "Disabled sslverify in {$rel}";
	}

	// 3d. No unguarded unserialize().
	if ( preg_match( '/\bunserialize\s*\(/', $content ) && false === strpos( $content, 'allowed_classes' ) ) {
		$failures[] = "Unguarded unserialize() in {$rel}";
	}

	// 3e. Prefer wp_safe_remote_* over wp_remote_*.
	if ( preg_match( '/\bwp_remote_(get|post|head|request)\s*\(/', $content ) ) {
		$failures[] = "Unsafe wp_remote_* call (use wp_safe_remote_*) in {$rel}";
	}

	// 3f. No PHP 8.2+ deprecated functions/encodings.
	if ( preg_match( '/(HTML-ENTITIES|\butf8_encode\s*\(|\butf8_decode\s*\(|\bstrftime\s*\()/', $content ) ) {
		$failures[] = "PHP 8.2+ deprecated symbol in {$rel}";
	}

	// 3g. No PHP 8.2+ trait constants (fatal parse error on PHP 8.1).
	if ( preg_match( '/\btrait\s+[A-Za-z_][A-Za-z0-9_]*\b/', $content ) && preg_match( '/^\s*(?:(?:public|protected|private)\s+)?const\s+[A-Z0-9_]+\s*=/m', $content ) ) {
		$failures[] = "PHP 8.2+ trait constant (breaks PHP 8.1) in {$rel}";
	}
}
$checks += 7;

if ( ! empty( $failures ) ) {
	fwrite( STDERR, "Shadcn WP Blocks smoke FAILED:\n" );
	foreach ( $failures as $failure ) {
		fwrite( STDERR, "  - {$failure}\n" );
	}
	exit( 1 );
}

echo sprintf(
	"Shadcn WP Blocks smoke OK (v%s, %d checks, %d PHP files verified).\n",
	$v_header,
	$checks,
	$php_files
);
