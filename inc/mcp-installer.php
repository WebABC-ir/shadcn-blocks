<?php
/**
 * Shared MCP Installer UI, Application Password Generator, and Agent Setup Prompts.
 *
 * Supports: Claude (Web/Desktop/Code), ChatGPT (Web/Desktop), Codex, Gemini,
 * Antigravity, and OpenCode — with one-click WP Application Password generation
 * that live-updates every CLI command, manual JSON/TOML config, and agent prompt.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register REST endpoint to generate a WordPress Application Password for the current admin.
 */
add_action(
	'rest_api_init',
	static function (): void {
		if ( ! function_exists( 'shadcn_blocks_is_module_enabled' ) || ! shadcn_blocks_is_module_enabled( 'mcp-abilities' ) ) {
			return;
		}
		register_rest_route(
			'shadcn-blocks/v1',
			'/mcp/app-password',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => 'shadcn_blocks_mcp_generate_app_password',
			)
		);
	}
);

/**
 * Create a new WordPress Application Password for the current user and return it once.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response
 */
function shadcn_blocks_mcp_generate_app_password( WP_REST_Request $request ): WP_REST_Response {
	if ( ! class_exists( 'WP_Application_Passwords' ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Application Passwords API is unavailable.', 'shadcn-blocks' ) ), 500 );
	}
	$user = wp_get_current_user();
	if ( ! $user || ! $user->ID ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Not authenticated.', 'shadcn-blocks' ) ), 401 );
	}
	$label  = sanitize_text_field( (string) ( $request->get_param( 'name' ) ?: 'Shadcn MCP (' . gmdate( 'Y-m-d H:i' ) . ')' ) );
	$result = WP_Application_Passwords::create_new_application_password( $user->ID, array( 'name' => $label ) );
	if ( is_wp_error( $result ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => $result->get_error_message() ), 400 );
	}
	$plain = (string) ( $result[0] ?? '' );
	$compact = preg_replace( '/\s+/', '', $plain );
	return new WP_REST_Response(
		array(
			'success'  => true,
			'username' => $user->user_login,
			'password' => $plain,
			'compact'  => $compact,
			'name'     => $label,
			'token'    => base64_encode( $user->user_login . ':' . $compact ),
		),
		200
	);
}

/**
 * Render the interactive MCP Installer + Application Password Generator panel.
 *
 * @param array{endpoint: string, server_name: string, merged: bool, tool_count: int, pass_rest_url: string, nonce: string, profile_url: string} $args Config.
 */
function shadcn_blocks_render_mcp_installer( array $args ): void {
	$endpoint      = (string) ( $args['endpoint'] ?? rest_url( 'shadcn-blocks/v1/mcp' ) );
	$server_name   = (string) ( $args['server_name'] ?? 'shadcn-wp' );
	$merged        = ! empty( $args['merged'] );
	$tool_count    = (int) ( $args['tool_count'] ?? 0 );
	$pass_rest_url = (string) ( $args['pass_rest_url'] ?? rest_url( 'shadcn-blocks/v1/mcp/app-password' ) );
	$nonce         = (string) ( $args['nonce'] ?? wp_create_nonce( 'wp_rest' ) );
	$profile_url   = (string) ( $args['profile_url'] ?? admin_url( 'profile.php#application-passwords-section' ) );
	$user          = wp_get_current_user();
	$username      = $user && $user->user_login ? $user->user_login : 'admin';
	$uid           = 'bcx-mcp-inst-' . wp_rand( 1000, 9999 );
	?>
	<div class="bcx-mcp-installer" id="<?php echo esc_attr( $uid ); ?>" style="margin-top:1.25rem;display:grid;gap:1rem;">
		<div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;padding:1rem;border:1px solid var(--border);border-radius:var(--bcx-radius,0.5rem);background:var(--muted);">
			<div style="display:grid;gap:0.25rem;">
				<div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
					<strong><?php esc_html_e( 'Unified MCP Server Credentials', 'shadcn-blocks' ); ?></strong>
					<?php if ( $merged ) : ?>
						<span class="bcx-badge bcx-badge--primary"><?php echo esc_html( sprintf( __( 'Merged: Theme + Blocks (%d tools)', 'shadcn-blocks' ), $tool_count ) ); ?></span>
					<?php else : ?>
						<span class="bcx-badge"><?php echo esc_html( sprintf( __( 'Standalone (%d tools)', 'shadcn-blocks' ), $tool_count ) ); ?></span>
					<?php endif; ?>
				</div>
				<span style="font-size:0.8125rem;color:var(--muted-foreground);">
					<?php esc_html_e( 'Generate a one-time WordPress Application Password to auto-fill every installer command, config file, and agent prompt below.', 'shadcn-blocks' ); ?>
				</span>
			</div>
			<div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
				<input type="text" class="bcx-input" data-mcp-pass-name placeholder="Shadcn MCP" value="Shadcn MCP" style="width:160px;" />
				<button type="button" class="bcx-btn" data-mcp-gen-pass><?php esc_html_e( 'Generate App Password', 'shadcn-blocks' ); ?></button>
				<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $profile_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Manage Passwords', 'shadcn-blocks' ); ?></a>
			</div>
		</div>

		<div data-mcp-pass-banner style="display:none;padding:0.85rem 1rem;border:1px solid var(--border);border-radius:var(--bcx-radius,0.5rem);background:var(--background);">
			<div style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:center;justify-content:space-between;">
				<div style="font-size:0.8125rem;">
					<strong><?php esc_html_e( 'Generated Application Password (shown once):', 'shadcn-blocks' ); ?></strong>
					<code data-mcp-pass-value style="margin-inline-start:0.5rem;font-size:0.875rem;"></code>
					<span style="color:var(--muted-foreground);margin-inline-start:0.5rem;"><?php echo esc_html( sprintf( __( 'User: %s', 'shadcn-blocks' ), $username ) ); ?></span>
				</div>
				<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-mcp-copy="password"><?php esc_html_e( 'Copy Password', 'shadcn-blocks' ); ?></button>
			</div>
		</div>

		<div data-mcp-client-tabs role="tablist" style="display:flex;flex-wrap:wrap;gap:0.4rem;">
			<button type="button" class="bcx-btn bcx-btn--sm" data-mcp-tab="claude" aria-pressed="true">Claude</button>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-mcp-tab="chatgpt" aria-pressed="false">ChatGPT</button>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-mcp-tab="codex" aria-pressed="false">Codex</button>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-mcp-tab="gemini" aria-pressed="false">Gemini</button>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-mcp-tab="antigravity" aria-pressed="false">Antigravity</button>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-mcp-tab="opencode" aria-pressed="false">OpenCode</button>
		</div>

		<div data-mcp-panels style="display:grid;gap:0.85rem;"></div>
	</div>

	<script>
	(function() {
		var wrap = document.getElementById(<?php echo wp_json_encode( $uid ); ?>);
		if (!wrap) return;
		var endpoint = <?php echo wp_json_encode( $endpoint ); ?>;
		var serverName = <?php echo wp_json_encode( $server_name ); ?>;
		var passRestUrl = <?php echo wp_json_encode( $pass_rest_url ); ?>;
		var nonce = <?php echo wp_json_encode( $nonce ); ?>;
		var username = <?php echo wp_json_encode( $username ); ?>;

		var state = {
			password: '<APP_PASSWORD>',
			token: '<BASE64_USER_APP_PASSWORD>',
			activeClient: 'claude',
			hasRealPass: false
		};

		function authHeader() {
			return 'Basic ' + state.token;
		}

		function copyText(text, btn) {
			if (!navigator.clipboard) {
				var ta = document.createElement('textarea');
				ta.value = text;
				document.body.appendChild(ta);
				ta.select();
				document.execCommand('copy');
				document.body.removeChild(ta);
			} else {
				navigator.clipboard.writeText(text);
			}
			if (btn) {
				var orig = btn.textContent;
				btn.textContent = 'Copied!';
				setTimeout(function() { btn.textContent = orig; }, 1400);
			}
		}

		function getClientConfigs() {
			var hdr = authHeader();
			var desktopBridgeJson = JSON.stringify({
				mcpServers: (function() {
					var o = {};
					o[serverName] = {
						command: 'npx',
						args: ['-y', 'mcp-remote', endpoint, '--header', 'Authorization:' + hdr]
					};
					return o;
				})()
			}, null, 2);

			var httpJson = JSON.stringify({
				mcpServers: (function() {
					var o = {};
					o[serverName] = {
						type: 'http',
						url: endpoint,
						headers: { Authorization: hdr }
					};
					return o;
				})()
			}, null, 2);

			var geminiJson = JSON.stringify({
				mcpServers: (function() {
					var o = {};
					o[serverName] = {
						httpUrl: endpoint,
						headers: { Authorization: hdr }
					};
					return o;
				})()
			}, null, 2);

			var opencodeJson = JSON.stringify({
				'$schema': 'https://opencode.ai/config.json',
				mcp: (function() {
					var o = {};
					o[serverName] = {
						type: 'remote',
						url: endpoint,
						enabled: true,
						headers: { Authorization: hdr }
					};
					return o;
				})()
			}, null, 2);

			var codexToml = '[mcp_servers.' + serverName + ']\nurl = "' + endpoint + '"\n[mcp_servers.' + serverName + '.http_headers]\nAuthorization = "' + hdr + '"';

			return {
				claude: [
					{ title: 'Claude Code CLI Installer (One Command)', code: 'claude mcp add --transport http ' + serverName + ' "' + endpoint + '" --header "Authorization: ' + hdr + '"' },
					{ title: 'Claude Desktop Manual Config (claude_desktop_config.json)', code: desktopBridgeJson },
					{ title: 'Claude Web Custom Connector', code: 'Settings → Connectors → Add custom connector\nName: ' + serverName + '\nServer URL: ' + endpoint + '\nHeader: Authorization: ' + hdr },
					{ title: 'Prompt for Claude (Paste into Chat / Code)', code: 'Connect the WordPress Shadcn MCP server named "' + serverName + '" at ' + endpoint + ' using HTTP transport and header "Authorization: ' + hdr + '". Once installed, call tools/list and summarize the available tools.' }
				],
				chatgpt: [
					{ title: 'ChatGPT Web / Desktop (Developer Mode Custom MCP)', code: 'Settings → Connectors → Advanced → Enable Developer Mode → Create\nName: ' + serverName + '\nMCP Server URL: ' + endpoint + '\nAuth Header: Authorization: ' + hdr + '\nNote: Public HTTPS URL is required for ChatGPT Web.' },
					{ title: 'Manual Bridge Config (Local Desktop / mcp-remote)', code: desktopBridgeJson },
					{ title: 'Prompt for ChatGPT', code: 'Help me connect my WordPress Shadcn MCP server ("' + serverName + '") at ' + endpoint + ' with Authorization header "' + hdr + '". Verify the connection by calling tools/list via JSON-RPC 2.0.' }
				],
				codex: [
					{ title: 'Codex CLI Installer (One Command)', code: 'codex mcp add ' + serverName + ' --url "' + endpoint + '" --bearer-token-env-var SHADCN_MCP_TOKEN\n# Or add the Basic Auth header directly in ~/.codex/config.toml below.' },
					{ title: 'Codex Manual Config (~/.codex/config.toml)', code: codexToml },
					{ title: 'Prompt for Codex', code: 'Add an MCP server named "' + serverName + '" to ~/.codex/config.toml with url "' + endpoint + '" and http_headers Authorization = "' + hdr + '". Then verify it with `codex mcp list` and test tools/list.' }
				],
				gemini: [
					{ title: 'Gemini CLI Installer (One Command)', code: 'gemini mcp add --transport http ' + serverName + ' "' + endpoint + '" --header "Authorization: ' + hdr + '"' },
					{ title: 'Gemini Manual Config (~/.gemini/settings.json)', code: geminiJson },
					{ title: 'Prompt for Gemini', code: 'Add the WordPress Shadcn MCP server "' + serverName + '" to ~/.gemini/settings.json using httpUrl "' + endpoint + '" and header "Authorization: ' + hdr + '", then call tools/list to verify.' }
				],
				antigravity: [
					{ title: 'Antigravity Manual Config (mcp_config.json)', code: httpJson },
					{ title: 'Antigravity Stdio Bridge Fallback (npx mcp-remote)', code: desktopBridgeJson },
					{ title: 'Prompt for Antigravity', code: 'Register the MCP server "' + serverName + '" in mcp_config.json with type "http", url "' + endpoint + '", and header "Authorization: ' + hdr + '". Call tools/list and confirm all tools load.' }
				],
				opencode: [
					{ title: 'OpenCode Manual Config (opencode.json)', code: opencodeJson },
					{ title: 'OpenCode CLI Verification', code: 'opencode mcp list' },
					{ title: 'Prompt for OpenCode', code: 'Add the remote MCP server "' + serverName + '" to opencode.json with type "remote", url "' + endpoint + '", and header "Authorization: ' + hdr + '". Confirm it shows up in `opencode mcp list` and test tools/list.' }
				]
			};
		}

		function renderClient(clientKey) {
			state.activeClient = clientKey;
			wrap.querySelectorAll('[data-mcp-tab]').forEach(function(btn) {
				var on = btn.getAttribute('data-mcp-tab') === clientKey;
				btn.setAttribute('aria-pressed', on ? 'true' : 'false');
				btn.classList.toggle('bcx-btn--outline', !on);
			});

			var configs = getClientConfigs()[clientKey] || [];
			var container = wrap.querySelector('[data-mcp-panels]');
			container.innerHTML = '';

			configs.forEach(function(item) {
				var card = document.createElement('div');
				card.style.cssText = 'border:1px solid var(--border);border-radius:var(--bcx-radius,0.5rem);overflow:hidden;background:var(--background);';

				var head = document.createElement('div');
				head.style.cssText = 'display:flex;justify-content:space-between;align-items:center;padding:0.5rem 0.75rem;background:var(--muted);border-bottom:1px solid var(--border);gap:0.5rem;';

				var title = document.createElement('strong');
				title.style.fontSize = '0.8125rem';
				title.textContent = item.title;

				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'bcx-btn bcx-btn--outline bcx-btn--sm';
				btn.textContent = 'Copy';
				btn.addEventListener('click', function() { copyText(item.code, btn); });

				head.appendChild(title);
				head.appendChild(btn);

				var pre = document.createElement('pre');
				pre.style.cssText = 'margin:0;padding:0.85rem 1rem;overflow:auto;font-size:0.78125rem;line-height:1.5;white-space:pre-wrap;word-break:break-all;';
				pre.textContent = item.code;

				card.appendChild(head);
				card.appendChild(pre);
				container.appendChild(card);
			});
		}

		wrap.querySelectorAll('[data-mcp-tab]').forEach(function(btn) {
			btn.addEventListener('click', function() { renderClient(btn.getAttribute('data-mcp-tab')); });
		});

		var genBtn = wrap.querySelector('[data-mcp-gen-pass]');
		if (genBtn) {
			genBtn.addEventListener('click', function() {
				var nameInput = wrap.querySelector('[data-mcp-pass-name]');
				var label = nameInput ? nameInput.value.trim() : 'Shadcn MCP';
				genBtn.disabled = true;
				var orig = genBtn.textContent;
				genBtn.textContent = 'Generating...';
				fetch(passRestUrl, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
					body: JSON.stringify({ name: label })
				}).then(function(r) { return r.json(); }).then(function(res) {
					if (!res || !res.success) {
						alert((res && res.message) ? res.message : 'Could not generate application password.');
						return;
					}
					state.password = res.compact || res.password;
					state.token = res.token || btoa(res.username + ':' + state.password);
					state.hasRealPass = true;
					var banner = wrap.querySelector('[data-mcp-pass-banner]');
					var valEl = wrap.querySelector('[data-mcp-pass-value]');
					if (valEl) valEl.textContent = res.password;
					if (banner) banner.style.display = 'block';
					var copyPass = wrap.querySelector('[data-mcp-copy="password"]');
					if (copyPass) {
						copyPass.onclick = function() { copyText(res.password, copyPass); };
					}
					renderClient(state.activeClient);
				}).catch(function(err) {
					alert('Request failed: ' + err.message);
				}).finally(function() {
					genBtn.disabled = false;
					genBtn.textContent = orig;
				});
			});
		}

		renderClient('claude');
	})();
	</script>
	<?php
}
