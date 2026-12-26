<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB 5: MCP, ABILITIES & WP-CLI -->
		<section class="bcx-admin__panel<?php echo 'mcp' === $active_tab ? ' is-active' : ''; ?>" data-panel="mcp">
			<div class="bcx-admin__card">
				<?php
				$mcp_merged   = function_exists( 'shadcn_blocks_mcp_is_merged' ) && shadcn_blocks_mcp_is_merged();
				$mcp_tools    = function_exists( 'shadcn_blocks_mcp_tools' ) ? shadcn_blocks_mcp_tools() : array();
				$mcp_endpoint = $mcp_merged ? esc_url_raw( rest_url( 'shadcn/v1/mcp' ) ) : ( $rest_base . '/mcp' );
				?>
				<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'WordPress Abilities API, MCP Server & WP-CLI', 'shadcn-blocks' ); ?></h2>
				<p>
					<strong><?php echo $mcp_merged ? esc_html__( 'Unified MCP JSON-RPC 2.0 Endpoint (Theme + Blocks Merged):', 'shadcn-blocks' ) : esc_html__( 'MCP JSON-RPC 2.0 Endpoint:', 'shadcn-blocks' ); ?></strong>
					<code>POST <?php echo esc_html( $mcp_endpoint ); ?></code>
					<?php if ( $mcp_merged ) : ?>
						<span style="display:block;margin-top:0.25rem;font-size:0.8125rem;color:var(--muted-foreground);"><?php echo esc_html( sprintf( __( 'Both Shadcn WP Theme and Shadcn WP Blocks are active — their MCP servers are automatically merged into one unified server exposing all %1$d tools. Alias endpoint: %2$s', 'shadcn-blocks' ), count( $mcp_tools ), $rest_base . '/mcp' ) ); ?></span>
					<?php endif; ?>
				</p>
				<p><strong><?php esc_html_e( 'WP Abilities API:', 'shadcn-blocks' ); ?></strong>
					<span class="bcx-badge"><?php echo $abilities_active ? esc_html__( 'Active (WP 6.9+)', 'shadcn-blocks' ) : esc_html__( 'Unavailable', 'shadcn-blocks' ); ?></span>
				</p>
				<pre style="padding:1rem;background:var(--muted);border:1px solid var(--border);border-radius:var(--bcx-radius);overflow:auto;font-size:0.8125rem;">wp shadcn-blocks list
wp shadcn-blocks enable &lt;slug&gt;
wp shadcn-blocks disable &lt;slug&gt;
wp shadcn-blocks style &lt;vega|nova|maia|lyra|mira|luma&gt;
wp shadcn-blocks cache flush
wp shadcn-blocks export --file=shadcn-blocks.json
wp shadcn-blocks import shadcn-blocks.json</pre>
				<?php
				if ( function_exists( 'shadcn_blocks_render_mcp_installer' ) ) {
					shadcn_blocks_render_mcp_installer(
						array(
							'endpoint'      => $mcp_endpoint,
							'skills_url'    => $mcp_merged ? esc_url_raw( rest_url( 'shadcn/v1/skills.md' ) ) : ( $rest_base . '/skills.md' ),
							'skill_name'    => $mcp_merged ? 'shadcn-wp' : 'shadcn-wp-blocks',
							'server_name'   => $mcp_merged ? 'shadcn-wp' : 'shadcn-blocks',
							'merged'        => $mcp_merged,
							'tool_count'    => count( $mcp_tools ),
							'tools'         => $mcp_tools,
							'pass_rest_url' => $rest_base . '/mcp/app-password',
							'nonce'         => $nonce,
							'profile_url'   => admin_url( 'profile.php#application-passwords-section' ),
						)
					);
				}
				?>
			</div>
		</section>
