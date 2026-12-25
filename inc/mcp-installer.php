<?php
/**
 * Shared MCP + SKILLS.md Installer UI, Application Password Generator, and Agent Setup Prompts.
 *
 * Supports: AI Agent Universal Setup Prompt (MCP + SKILLS.md), Claude (Web/Desktop/Code CLI),
 * ChatGPT (Web/Desktop), Codex (Web/CLI/Desktop), Gemini (Web/CLI/Antigravity),
 * and OpenCode (Web/Desktop/CLI) — with one-click WP Application Password
 * generation that live-updates every command, config file, SKILLS.md curl command,
 * and agent setup prompt.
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
	$plain   = (string) ( $result[0] ?? '' );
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
 * Render the interactive MCP + SKILLS.md Installer & Application Password Generator panel.
 *
 * @param array{endpoint: string, skills_url?: string, skill_name?: string, server_name: string, merged: bool, tool_count: int, tools?: array<int, array<string, mixed>>, pass_rest_url: string, nonce: string, profile_url: string} $args Config.
 */
function shadcn_blocks_render_mcp_installer( array $args ): void {
	$endpoint      = (string) ( $args['endpoint'] ?? rest_url( 'shadcn-blocks/v1/mcp' ) );
	$merged        = ! empty( $args['merged'] );
	$server_name   = (string) ( $args['server_name'] ?? ( $merged ? 'shadcn-wp' : 'shadcn-blocks' ) );
	$skills_url    = (string) ( $args['skills_url'] ?? ( $merged ? rest_url( 'shadcn/v1/skills.md' ) : rest_url( 'shadcn-blocks/v1/skills.md' ) ) );
	$skill_name    = (string) ( $args['skill_name'] ?? ( $merged ? 'shadcn-wp' : 'shadcn-wp-blocks' ) );
	$tools         = isset( $args['tools'] ) && is_array( $args['tools'] ) ? $args['tools'] : array();
	$tool_count    = ! empty( $tools ) ? count( $tools ) : (int) ( $args['tool_count'] ?? 0 );
	$pass_rest_url = (string) ( $args['pass_rest_url'] ?? rest_url( 'shadcn-blocks/v1/mcp/app-password' ) );
	$nonce         = (string) ( $args['nonce'] ?? wp_create_nonce( 'wp_rest' ) );
	$profile_url   = (string) ( $args['profile_url'] ?? admin_url( 'profile.php#application-passwords-section' ) );
	$download_url  = add_query_arg(
		array(
			'download' => '1',
			'_wpnonce' => $nonce,
		),
		$skills_url
	);
	$user          = wp_get_current_user();
	$username      = $user && $user->user_login ? $user->user_login : 'admin';
	$uid           = 'bcx-mcp-inst-' . wp_rand( 1000, 9999 );
	static $css_printed = false;

	if ( ! $css_printed ) {
		$css_printed = true;
		?>
		<style>
		.bcx-mcp-installer{margin-top:1.25rem;display:grid;gap:1rem;}
		.bcx-mcp-installer__bar{display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;padding:1rem;border:1px solid var(--border,#e4e4e7);border-radius:var(--bcx-radius,var(--radius,0.5rem));background:var(--muted,#f4f4f5);}
		.bcx-mcp-installer__badge{display:inline-flex;align-items:center;gap:0.3rem;padding:0.15rem 0.55rem;font-size:0.75rem;font-weight:600;border-radius:9999px;background:var(--secondary,#f4f4f5);color:var(--secondary-foreground,#18181b);border:1px solid var(--border,#e4e4e7);}
		.bcx-mcp-installer__badge--primary{background:var(--primary,#18181b);color:var(--primary-foreground,#fafafa);border-color:transparent;}
		.bcx-mcp-installer__btn{display:inline-flex;align-items:center;justify-content:center;gap:0.4rem;min-block-size:2.15rem;padding:0.35rem 0.85rem;border-radius:var(--bcx-btn-radius,var(--radius,0.5rem));font-size:0.8125rem;font-weight:500;line-height:1.25;border:1px solid transparent;background:var(--primary,#18181b);color:var(--primary-foreground,#fafafa);cursor:pointer;text-decoration:none;}
		.bcx-mcp-installer__btn:hover{opacity:0.9;color:var(--primary-foreground,#fafafa);}
		.bcx-mcp-installer__btn--outline{background:transparent;color:var(--foreground,#18181b);border-color:var(--border,#e4e4e7);}
		.bcx-mcp-installer__btn--outline:hover{background:var(--accent,#f4f4f5);color:var(--accent-foreground,#18181b);}
		.bcx-mcp-installer__btn--sm{min-block-size:1.85rem;padding:0.25rem 0.65rem;font-size:0.75rem;}
		.bcx-mcp-installer__input{border:1px solid var(--border,#e4e4e7);border-radius:var(--bcx-radius,var(--radius,0.5rem));background:var(--background,#fff);color:var(--foreground,#18181b);padding:0.4rem 0.65rem;font-size:0.8125rem;}
		.bcx-mcp-installer__card{border:1px solid var(--border,#e4e4e7);border-radius:var(--bcx-radius,var(--radius,0.5rem));overflow:hidden;background:var(--background,#fff);}
		.bcx-mcp-installer__card-head{display:flex;justify-content:space-between;align-items:center;padding:0.5rem 0.75rem;background:var(--muted,#f4f4f5);border-bottom:1px solid var(--border,#e4e4e7);gap:0.5rem;flex-wrap:wrap;}
		.bcx-mcp-installer__pre{margin:0;padding:0.85rem 1rem;overflow:auto;font-size:0.78125rem;line-height:1.5;white-space:pre-wrap;word-break:break-word;background:var(--background,#fff);border:0;border-radius:0;}
		</style>
		<?php
	}
	?>
	<div class="bcx-mcp-installer" id="<?php echo esc_attr( $uid ); ?>">
		<div class="bcx-mcp-installer__bar">
			<div style="display:grid;gap:0.25rem;">
				<div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
					<strong><?php esc_html_e( 'MCP Server + SKILLS.md Credentials & Setup', 'shadcn-blocks' ); ?></strong>
					<?php if ( $merged ) : ?>
						<span class="bcx-mcp-installer__badge bcx-mcp-installer__badge--primary"><?php echo esc_html( sprintf( __( 'Merged: Theme + Blocks (%d tools)', 'shadcn-blocks' ), $tool_count ) ); ?></span>
						<span class="bcx-mcp-installer__badge"><?php esc_html_e( 'Consolidated SKILLS.md', 'shadcn-blocks' ); ?></span>
					<?php else : ?>
						<span class="bcx-mcp-installer__badge"><?php echo esc_html( sprintf( __( 'Standalone (%d tools)', 'shadcn-blocks' ), $tool_count ) ); ?></span>
						<span class="bcx-mcp-installer__badge"><?php echo esc_html( sprintf( __( 'Separate SKILLS.md (%s)', 'shadcn-blocks' ), $skill_name ) ); ?></span>
					<?php endif; ?>
				</div>
				<span style="font-size:0.8125rem;color:var(--muted-foreground,#71717a);">
					<?php esc_html_e( 'Generate a one-time WordPress Application Password to auto-fill every Web UI instruction, CLI/Desktop config, SKILLS.md install command, and AI Agent setup prompt below.', 'shadcn-blocks' ); ?>
				</span>
			</div>
			<div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
				<input type="text" class="bcx-mcp-installer__input" data-mcp-pass-name placeholder="Shadcn MCP" value="Shadcn MCP" style="width:160px;" />
				<button type="button" class="bcx-mcp-installer__btn" data-mcp-gen-pass><?php esc_html_e( 'Generate App Password', 'shadcn-blocks' ); ?></button>
				<a class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" href="<?php echo esc_url( $profile_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Manage Passwords', 'shadcn-blocks' ); ?></a>
			</div>
		</div>

		<div class="bcx-mcp-installer__bar" style="background:var(--background,#fff);">
			<div style="display:grid;gap:0.2rem;">
				<div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;font-size:0.8125rem;">
					<strong><?php echo $merged ? esc_html__( 'Consolidated SKILLS.md Endpoint:', 'shadcn-blocks' ) : esc_html__( 'Standalone SKILLS.md Endpoint:', 'shadcn-blocks' ); ?></strong>
					<code>GET <?php echo esc_html( $skills_url ); ?></code>
					<span class="bcx-mcp-installer__badge">MCP Resource: shadcn://skills.md</span>
				</div>
				<span style="font-size:0.75rem;color:var(--muted-foreground,#71717a);">
					<?php
					echo $merged
						? esc_html__( 'Both Shadcn WP Theme and Shadcn WP Blocks are active — this endpoint serves a single consolidated SKILL.md covering all merged tools and cross-stack workflows.', 'shadcn-blocks' )
						: esc_html__( 'Only this product is active — this endpoint serves its standalone SKILL.md. Activating both Theme and Blocks automatically consolidates them.', 'shadcn-blocks' );
					?>
				</span>
			</div>
			<div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
				<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" data-mcp-copy-skills-url><?php esc_html_e( 'Copy SKILLS.md URL', 'shadcn-blocks' ); ?></button>
				<a class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" href="<?php echo esc_url( $download_url ); ?>"><?php esc_html_e( 'Download SKILL.md', 'shadcn-blocks' ); ?></a>
			</div>
		</div>

		<div data-mcp-pass-banner style="display:none;padding:0.85rem 1rem;border:1px solid var(--border,#e4e4e7);border-radius:var(--bcx-radius,var(--radius,0.5rem));background:var(--background,#fff);">
			<div style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:center;justify-content:space-between;">
				<div style="font-size:0.8125rem;">
					<strong><?php esc_html_e( 'Generated Application Password (shown once):', 'shadcn-blocks' ); ?></strong>
					<code data-mcp-pass-value style="margin-inline-start:0.5rem;font-size:0.875rem;"></code>
					<span style="color:var(--muted-foreground,#71717a);margin-inline-start:0.5rem;"><?php echo esc_html( sprintf( __( 'User: %s', 'shadcn-blocks' ), $username ) ); ?></span>
				</div>
				<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" data-mcp-copy="password"><?php esc_html_e( 'Copy Password', 'shadcn-blocks' ); ?></button>
			</div>
		</div>

		<?php if ( ! empty( $tools ) ) : ?>
			<details style="border:1px solid var(--border,#e4e4e7);border-radius:var(--bcx-radius,var(--radius,0.5rem));padding:0.65rem 0.9rem;background:var(--background,#fff);">
				<summary style="cursor:pointer;font-size:0.8125rem;font-weight:600;">
					<?php echo esc_html( sprintf( __( 'Inspect %d Exposed MCP Tools (+ Resources & Prompts)', 'shadcn-blocks' ), count( $tools ) ) ); ?>
				</summary>
				<ul style="margin:0.65rem 0 0;padding-inline-start:1.25rem;font-size:0.8125rem;display:grid;gap:0.35rem;">
					<?php foreach ( $tools as $tool ) : ?>
						<?php $is_ro = ! empty( $tool['annotations']['readOnlyHint'] ); ?>
						<li>
							<code><?php echo esc_html( (string) ( $tool['name'] ?? '' ) ); ?></code>
							<span class="bcx-mcp-installer__badge" style="font-size:0.68rem;padding:0.05rem 0.4rem;"><?php echo $is_ro ? 'read' : 'write'; ?></span>
							— <span style="color:var(--muted-foreground,#71717a);"><?php echo esc_html( (string) ( $tool['description'] ?? '' ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</details>
		<?php endif; ?>

		<div data-mcp-client-tabs role="tablist" style="display:flex;flex-wrap:wrap;gap:0.4rem;">
			<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--sm" data-mcp-tab="agent" aria-pressed="true"><?php esc_html_e( 'AI Agent Setup Prompt (MCP + SKILLS.md)', 'shadcn-blocks' ); ?></button>
			<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" data-mcp-tab="claude" aria-pressed="false">Claude (Web / Desktop / CLI)</button>
			<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" data-mcp-tab="chatgpt" aria-pressed="false">ChatGPT (Web / Desktop)</button>
			<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" data-mcp-tab="codex" aria-pressed="false">Codex (Web / CLI / Desktop)</button>
			<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" data-mcp-tab="gemini" aria-pressed="false">Gemini (Web / CLI)</button>
			<button type="button" class="bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm" data-mcp-tab="opencode" aria-pressed="false">OpenCode (Web / Desktop / CLI)</button>
		</div>

		<div data-mcp-panels style="display:grid;gap:0.85rem;"></div>
	</div>

	<script>
	(function() {
		var wrap = document.getElementById(<?php echo wp_json_encode( $uid ); ?>);
		if (!wrap) return;
		var endpoint = <?php echo wp_json_encode( $endpoint ); ?>;
		var skillsUrl = <?php echo wp_json_encode( $skills_url ); ?>;
		var skillName = <?php echo wp_json_encode( $skill_name ); ?>;
		var serverName = <?php echo wp_json_encode( $server_name ); ?>;
		var isMerged = <?php echo $merged ? 'true' : 'false'; ?>;
		var toolCount = <?php echo (int) $tool_count; ?>;
		var passRestUrl = <?php echo wp_json_encode( $pass_rest_url ); ?>;
		var nonce = <?php echo wp_json_encode( $nonce ); ?>;
		var username = <?php echo wp_json_encode( $username ); ?>;

		var state = {
			password: '<APP_PASSWORD>',
			token: '<BASE64_USER_APP_PASSWORD>',
			activeClient: 'agent',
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

		var copySkillsBtn = wrap.querySelector('[data-mcp-copy-skills-url]');
		if (copySkillsBtn) {
			copySkillsBtn.addEventListener('click', function() { copyText(skillsUrl, copySkillsBtn); });
		}

		function getClientConfigs() {
			var hdr = authHeader();
			var modeDesc = isMerged
				? 'Consolidated (Theme + Blocks merged — install ONE unified ' + skillName + '/SKILL.md; do not duplicate separate theme/blocks skills)'
				: 'Standalone (' + skillName + ' — install this standalone SKILL.md)';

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

			var universalPrompt = [
				'Set up BOTH the WordPress Shadcn MCP server AND its SKILLS.md skill file in your environment using the details below:',
				'',
				'- Mode: ' + modeDesc,
				'- MCP Server Name: ' + serverName,
				'- Transport: Streamable HTTP (JSON-RPC 2.0 POST)',
				'- MCP Endpoint URL: ' + endpoint,
				'- SKILLS.md URL: ' + skillsUrl + ' (also exposed via MCP resource `shadcn://skills.md`)',
				'- Skill Folder Name: ' + skillName,
				'- Auth Header: Authorization: ' + hdr,
				'- Expected Tools: ' + toolCount + ' tools (+ resources & prompts)',
				'',
				'Steps:',
				'1. Detect which client/CLI you are running in (Claude Code, Codex, Gemini CLI, OpenCode, Claude Desktop, Cursor, Antigravity, etc.) and locate its MCP configuration file (~/.claude.json, ~/.codex/config.toml, ~/.gemini/settings.json, opencode.json, or claude_desktop_config.json).',
				'2. Add the "' + serverName + '" MCP server entry with the URL and Authorization header above (or use `npx -y mcp-remote` if stdio transport is required).',
				'3. Fetch the ' + (isMerged ? 'consolidated' : 'standalone') + ' SKILLS.md from `' + skillsUrl + '` using header `Authorization: ' + hdr + '` (or via MCP `resources/read` with uri `shadcn://skills.md`), and save it as `SKILL.md` in the client\'s skills directory (e.g. `~/.claude/skills/' + skillName + '/SKILL.md`, `~/.codex/skills/' + skillName + '/SKILL.md`, `~/.gemini/skills/' + skillName + '/SKILL.md`, `.opencode/skills/' + skillName + '/SKILL.md`, or `.agents/skills/' + skillName + '/SKILL.md`).',
				'4. Verify the MCP connection by running `initialize`, `tools/list`, and `resources/list` (or the client\'s `mcp list` command).',
				'5. Report back: (a) the exact path where `' + skillName + '/SKILL.md` was installed, (b) the count of discovered MCP tools (expected: ' + toolCount + '), and (c) confirm both MCP and skill instructions are ready to use.'
			].join('\n');

			var curlInstallSkill = 'mkdir -p ~/.agents/skills/' + skillName + ' && \\\ncurl -fsSL "' + skillsUrl + '" \\\n  -H "Authorization: ' + hdr + '" \\\n  -o ~/.agents/skills/' + skillName + '/SKILL.md';

			var curlVerify = 'curl -s -X POST "' + endpoint + '" \\\n  -H "Content-Type: application/json" \\\n  -H "Authorization: ' + hdr + '" \\\n  -d \'{"jsonrpc":"2.0","id":1,"method":"tools/list","params":{}}\'';

			return {
				agent: [
					{
						title: 'Universal AI Agent Auto-Setup Prompt (Installs MCP + ' + (isMerged ? 'Consolidated' : 'Standalone') + ' SKILLS.md)',
						code: universalPrompt
					},
					{
						title: 'One-Line CLI Command to Download SKILLS.md Locally',
						code: curlInstallSkill
					},
					{
						title: 'Quick cURL Verification Command (tools/list)',
						code: curlVerify
					}
				],
				claude: [
					{
						title: 'Claude Code CLI — Install MCP + SKILLS.md',
						code: 'claude mcp add --transport http ' + serverName + ' "' + endpoint + '" --header "Authorization: ' + hdr + '"\nmkdir -p ~/.claude/skills/' + skillName + ' && curl -fsSL "' + skillsUrl + '" -H "Authorization: ' + hdr + '" -o ~/.claude/skills/' + skillName + '/SKILL.md'
					},
					{
						title: 'Claude Web (claude.ai — Custom Connector + Project Skill)',
						code: '1. Open claude.ai → Settings → Connectors → Add custom connector.\n2. Name: ' + serverName + '\n3. Remote MCP Server URL: ' + endpoint + '\n4. Custom Header: Authorization: ' + hdr + '\n5. Download SKILL.md (button above) and attach it to your Claude Project or Skills.\nNote: Requires a public HTTPS URL for claude.ai Web.'
					},
					{
						title: 'Claude Desktop Config (claude_desktop_config.json)',
						code: desktopBridgeJson
					},
					{
						title: 'Setup Prompt for Claude',
						code: 'Connect the WordPress Shadcn MCP server named "' + serverName + '" at ' + endpoint + ' with header "Authorization: ' + hdr + '", download the ' + (isMerged ? 'consolidated' : 'standalone') + ' SKILLS.md from ' + skillsUrl + ' into ~/.claude/skills/' + skillName + '/SKILL.md, then verify tools/list (' + toolCount + ' tools) and resources/list.'
					}
				],
				chatgpt: [
					{
						title: 'ChatGPT Web (chatgpt.com — Developer Mode Custom MCP)',
						code: '1. Open chatgpt.com → Settings → Apps & Connectors → Advanced → Enable Developer Mode.\n2. Click Create (New Connector).\n3. Name: ' + serverName + '\n4. MCP Server URL: ' + endpoint + '\n5. Authentication: Custom Header → Authorization: ' + hdr + '\n6. Download SKILL.md (button above) and add it to your Custom GPT / Project Instructions.\nNote: Public HTTPS URL is required for ChatGPT Web.'
					},
					{
						title: 'ChatGPT Desktop (macOS / Windows)',
						code: '1. Open ChatGPT Desktop → Settings → Connectors → Enable Developer Mode → Create.\n2. Use Server URL (' + endpoint + ') and Authorization header (' + hdr + ').\n3. If using a local stdio bridge (mcp-remote) for localhost:\n\n' + desktopBridgeJson
					},
					{
						title: 'Setup Prompt for ChatGPT',
						code: 'Connect my WordPress Shadcn MCP server ("' + serverName + '") at ' + endpoint + ' with header "Authorization: ' + hdr + '". Read the MCP resource `shadcn://skills.md` (or fetch ' + skillsUrl + ') for full tool guidelines, verify all ' + toolCount + ' tools via tools/list, and confirm ready.'
					}
				],
				codex: [
					{
						title: 'Codex CLI & Desktop App — Install MCP + SKILLS.md',
						code: 'codex mcp add ' + serverName + ' --url "' + endpoint + '"\nmkdir -p ~/.codex/skills/' + skillName + ' && curl -fsSL "' + skillsUrl + '" -H "Authorization: ' + hdr + '" -o ~/.codex/skills/' + skillName + '/SKILL.md\n# Then add the Authorization header in ~/.codex/config.toml (below).'
					},
					{
						title: 'Codex Manual Config (~/.codex/config.toml)',
						code: codexToml
					},
					{
						title: 'Codex Web (chatgpt.com/codex — Cloud Environment)',
						code: '1. Open Codex Web → Environments → Select your environment → MCP Servers.\n2. Add a remote HTTP MCP server:\n   Name: ' + serverName + '\n   URL: ' + endpoint + '\n   Header: Authorization: ' + hdr + '\n3. Add SKILL.md to `.agents/skills/' + skillName + '/SKILL.md` in your repo (or read `shadcn://skills.md`).'
					},
					{
						title: 'Setup Prompt for Codex',
						code: 'Add MCP server "' + serverName + '" to ~/.codex/config.toml with url = "' + endpoint + '" and Authorization = "' + hdr + '", install ' + skillsUrl + ' to ~/.codex/skills/' + skillName + '/SKILL.md, verify with `codex mcp list`, and confirm all ' + toolCount + ' tools.'
					}
				],
				gemini: [
					{
						title: 'Gemini CLI — Install MCP + SKILLS.md',
						code: 'gemini mcp add --transport http ' + serverName + ' "' + endpoint + '" --header "Authorization: ' + hdr + '"\nmkdir -p ~/.gemini/skills/' + skillName + ' && curl -fsSL "' + skillsUrl + '" -H "Authorization: ' + hdr + '" -o ~/.gemini/skills/' + skillName + '/SKILL.md'
					},
					{
						title: 'Gemini CLI Manual Config (~/.gemini/settings.json)',
						code: geminiJson
					},
					{
						title: 'Gemini Web / Antigravity',
						code: 'In Antigravity or MCP-enabled Gemini clients, add to mcp_config.json:\n\n' + httpJson + '\n\nAnd install SKILLS.md from ' + skillsUrl + ' into ~/.gemini/skills/' + skillName + '/SKILL.md.'
					},
					{
						title: 'Setup Prompt for Gemini',
						code: 'Add the WordPress Shadcn MCP server "' + serverName + '" to ~/.gemini/settings.json using httpUrl "' + endpoint + '" and header "Authorization: ' + hdr + '", download ' + skillsUrl + ' to ~/.gemini/skills/' + skillName + '/SKILL.md, then verify tools/list (' + toolCount + ' tools).'
					}
				],
				opencode: [
					{
						title: 'OpenCode — Config File (opencode.json)',
						code: opencodeJson
					},
					{
						title: 'OpenCode — Install SKILLS.md & Verify',
						code: 'mkdir -p .opencode/skills/' + skillName + ' && curl -fsSL "' + skillsUrl + '" -H "Authorization: ' + hdr + '" -o .opencode/skills/' + skillName + '/SKILL.md\nopencode mcp list'
					},
					{
						title: 'OpenCode Web / Desktop App',
						code: '1. Open OpenCode Desktop/Web → Settings → MCP Servers → Add Remote Server.\n2. Type: remote | Name: ' + serverName + '\n3. URL: ' + endpoint + '\n4. Header: Authorization: ' + hdr + '\n5. Save SKILL.md into `.opencode/skills/' + skillName + '/SKILL.md`.'
					},
					{
						title: 'Setup Prompt for OpenCode',
						code: 'Add remote MCP server "' + serverName + '" to opencode.json with url "' + endpoint + '" and header "Authorization: ' + hdr + '", save ' + skillsUrl + ' to .opencode/skills/' + skillName + '/SKILL.md, and confirm all ' + toolCount + ' tools via `opencode mcp list`.'
					}
				]
			};
		}

		function renderClient(clientKey) {
			state.activeClient = clientKey;
			wrap.querySelectorAll('[data-mcp-tab]').forEach(function(btn) {
				var on = btn.getAttribute('data-mcp-tab') === clientKey;
				btn.setAttribute('aria-pressed', on ? 'true' : 'false');
				btn.classList.toggle('bcx-mcp-installer__btn--outline', !on);
			});

			var configs = getClientConfigs()[clientKey] || [];
			var container = wrap.querySelector('[data-mcp-panels]');
			container.innerHTML = '';

			configs.forEach(function(item) {
				var card = document.createElement('div');
				card.className = 'bcx-mcp-installer__card';

				var head = document.createElement('div');
				head.className = 'bcx-mcp-installer__card-head';

				var title = document.createElement('strong');
				title.style.fontSize = '0.8125rem';
				title.textContent = item.title;

				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'bcx-mcp-installer__btn bcx-mcp-installer__btn--outline bcx-mcp-installer__btn--sm';
				btn.textContent = 'Copy';
				btn.addEventListener('click', function() { copyText(item.code, btn); });

				head.appendChild(title);
				head.appendChild(btn);

				var pre = document.createElement('pre');
				pre.className = 'bcx-mcp-installer__pre';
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

		renderClient('agent');
	})();
	</script>
	<?php
}
