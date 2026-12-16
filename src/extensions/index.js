import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls, BlockControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, TextControl, RangeControl, ToolbarGroup, ToolbarButton } from '@wordpress/components';

const STYLE_CLIPBOARD_KEY = 'shadcn_blocks_copied_style';

/**
 * Extend all Gutenberg blocks with Shadcn Style, Responsive Visibility, Conditional Display, and Motion attributes.
 */
addFilter(
  'blocks.registerBlockType',
  'shadcn-blocks/extend-attributes',
  (settings) => {
    if (!settings || !settings.attributes) return settings;
    return {
      ...settings,
      attributes: {
        ...settings.attributes,
        bcxStylePreset: { type: 'string', default: 'inherit' },
        bcxHideDesktop: { type: 'boolean', default: false },
        bcxHideTablet: { type: 'boolean', default: false },
        bcxHideMobile: { type: 'boolean', default: false },
        bcxAnimation: { type: 'string', default: 'none' },
        bcxAnimDelay: { type: 'number', default: 0 },
        bcxConditionType: { type: 'string', default: 'none' },
        bcxConditionRole: { type: 'string', default: 'subscriber' },
        bcxConditionStart: { type: 'string', default: '' },
        bcxConditionEnd: { type: 'string', default: '' },
        bcxConditionQueryParam: { type: 'string', default: '' },
        bcxZIndex: { type: 'string', default: '' },
        bcxMaxWidth: { type: 'string', default: '' }
      }
    };
  }
);

/**
 * Add InspectorControls + Cross-Page Copy/Paste Styles Toolbar + Role Lock enforcement.
 */
const withShadcnExtensions = createHigherOrderComponent((BlockEdit) => {
  return (props) => {
    const cfg = window.shadcnBlocksConfig || {};
    if (cfg.roleLocked) {
      return <BlockEdit {...props} />;
    }

    const { attributes, setAttributes, name, isSelected } = props;
    const mods = cfg.modules || {};
    const styleOptions = [{ label: __('Inherit Global Style', 'shadcn-blocks'), value: 'inherit' }].concat(cfg.styles || []);
    const isPluginBlock = typeof name === 'string' && name.startsWith('shadcn-blocks/');

    const copyStyles = () => {
      try {
        const copyable = { ...attributes };
        delete copyable.text;
        delete copyable.title;
        delete copyable.description;
        delete copyable.items;
        delete copyable.fields;
        delete copyable.anchor;
        localStorage.setItem(STYLE_CLIPBOARD_KEY, JSON.stringify({ blockName: name, attrs: copyable }));
      } catch (e) {}
    };

    const pasteStyles = () => {
      try {
        const raw = localStorage.getItem(STYLE_CLIPBOARD_KEY);
        if (!raw) return;
        const parsed = JSON.parse(raw);
        if (parsed && parsed.attrs) {
          setAttributes(parsed.attrs);
        }
      } catch (e) {}
    };

    return (
      <>
        <BlockEdit {...props} />
        {isSelected && isPluginBlock && mods['copy-paste-styles'] !== false && (
          <BlockControls>
            <ToolbarGroup>
              <ToolbarButton icon="admin-page" label={__('Copy Shadcn Styles', 'shadcn-blocks')} onClick={copyStyles} />
              <ToolbarButton icon="clipboard" label={__('Paste Shadcn Styles', 'shadcn-blocks')} onClick={pasteStyles} />
            </ToolbarGroup>
          </BlockControls>
        )}
        {isSelected && (
          <InspectorControls>
            {mods['shadcn-styles'] !== false && (
              <PanelBody title={__('Shadcn Style & Motion', 'shadcn-blocks')} initialOpen={false}>
                <SelectControl
                  label={__('Block Structural Style', 'shadcn-blocks')}
                  value={attributes.bcxStylePreset || 'inherit'}
                  options={styleOptions}
                  onChange={(val) => setAttributes({ bcxStylePreset: val })}
                />
                {mods['scroll-animations'] !== false && (
                  <>
                    <SelectControl
                      label={__('Entrance Animation', 'shadcn-blocks')}
                      value={attributes.bcxAnimation || 'none'}
                      options={[
                        { label: __('None', 'shadcn-blocks'), value: 'none' },
                        { label: __('Fade In', 'shadcn-blocks'), value: 'fade' },
                        { label: __('Fade Up', 'shadcn-blocks'), value: 'fade-up' },
                        { label: __('Fade Down', 'shadcn-blocks'), value: 'fade-down' },
                        { label: __('Zoom In', 'shadcn-blocks'), value: 'zoom-in' }
                      ]}
                      onChange={(val) => setAttributes({ bcxAnimation: val })}
                    />
                    {attributes.bcxAnimation && attributes.bcxAnimation !== 'none' && (
                      <RangeControl
                        label={__('Animation Delay (ms)', 'shadcn-blocks')}
                        value={attributes.bcxAnimDelay || 0}
                        min={0}
                        max={1200}
                        step={50}
                        onChange={(val) => setAttributes({ bcxAnimDelay: val })}
                      />
                    )}
                  </>
                )}
                <TextControl label={__('Z-Index (JIT CSS)', 'shadcn-blocks')} value={attributes.bcxZIndex || ''} onChange={(val) => setAttributes({ bcxZIndex: val })} />
                <TextControl label={__('Max Width (e.g. 640px)', 'shadcn-blocks')} value={attributes.bcxMaxWidth || ''} onChange={(val) => setAttributes({ bcxMaxWidth: val })} />
              </PanelBody>
            )}
            {(mods['responsive-visibility'] !== false || mods['conditional-display'] !== false) && (
              <PanelBody title={__('Visibility & Conditions', 'shadcn-blocks')} initialOpen={false}>
                {mods['responsive-visibility'] !== false && (
                  <>
                    <ToggleControl label={__('Hide on Desktop (>=1024px)', 'shadcn-blocks')} checked={!!attributes.bcxHideDesktop} onChange={(val) => setAttributes({ bcxHideDesktop: val })} />
                    <ToggleControl label={__('Hide on Tablet (768-1023px)', 'shadcn-blocks')} checked={!!attributes.bcxHideTablet} onChange={(val) => setAttributes({ bcxHideTablet: val })} />
                    <ToggleControl label={__('Hide on Mobile (<768px)', 'shadcn-blocks')} checked={!!attributes.bcxHideMobile} onChange={(val) => setAttributes({ bcxHideMobile: val })} />
                  </>
                )}
                {mods['conditional-display'] !== false && (
                  <>
                    <SelectControl
                      label={__('Conditional Display Rule', 'shadcn-blocks')}
                      value={attributes.bcxConditionType || 'none'}
                      options={[
                        { label: __('Always Visible', 'shadcn-blocks'), value: 'none' },
                        { label: __('Logged-In Users Only', 'shadcn-blocks'), value: 'logged_in' },
                        { label: __('Logged-Out Guests Only', 'shadcn-blocks'), value: 'logged_out' },
                        { label: __('Specific User Role', 'shadcn-blocks'), value: 'user_role' },
                        { label: __('Date Window (Start / End)', 'shadcn-blocks'), value: 'date_range' },
                        { label: __('URL Query Param Present', 'shadcn-blocks'), value: 'query_param' }
                      ]}
                      onChange={(val) => setAttributes({ bcxConditionType: val })}
                    />
                    {attributes.bcxConditionType === 'user_role' && (
                      <TextControl label={__('Required Role Slug', 'shadcn-blocks')} value={attributes.bcxConditionRole || ''} onChange={(val) => setAttributes({ bcxConditionRole: val })} />
                    )}
                    {attributes.bcxConditionType === 'date_range' && (
                      <>
                        <TextControl label={__('Start Date (YYYY-MM-DD HH:MM)', 'shadcn-blocks')} value={attributes.bcxConditionStart || ''} onChange={(val) => setAttributes({ bcxConditionStart: val })} />
                        <TextControl label={__('End Date (YYYY-MM-DD HH:MM)', 'shadcn-blocks')} value={attributes.bcxConditionEnd || ''} onChange={(val) => setAttributes({ bcxConditionEnd: val })} />
                      </>
                    )}
                    {attributes.bcxConditionType === 'query_param' && (
                      <TextControl label={__('Query Param Key', 'shadcn-blocks')} value={attributes.bcxConditionQueryParam || ''} onChange={(val) => setAttributes({ bcxConditionQueryParam: val })} />
                    )}
                  </>
                )}
              </PanelBody>
            )}
          </InspectorControls>
        )}
      </>
    );
  };
}, 'withShadcnExtensions');

addFilter('editor.BlockEdit', 'shadcn-blocks/with-extensions', withShadcnExtensions);

/**
 * Reflect per-block style preset and responsive visibility preview inside the Block Editor canvas.
 */
const withEditorPreviewWrapper = createHigherOrderComponent((BlockListBlock) => {
  return (props) => {
    const { attributes } = props;
    const preset = attributes && attributes.bcxStylePreset;
    const wrapperProps = { ...(props.wrapperProps || {}) };
    if (preset && preset !== 'inherit') {
      wrapperProps['data-shadcn-style'] = preset;
    }
    const extraClasses = [
      attributes && attributes.bcxHideDesktop ? 'bcx-hidden-desktop' : '',
      attributes && attributes.bcxHideTablet ? 'bcx-hidden-tablet' : '',
      attributes && attributes.bcxHideMobile ? 'bcx-hidden-mobile' : ''
    ].filter(Boolean);
    if (extraClasses.length) {
      wrapperProps.className = [wrapperProps.className || '', ...extraClasses].filter(Boolean).join(' ');
    }
    return <BlockListBlock {...props} wrapperProps={wrapperProps} />;
  };
}, 'withEditorPreviewWrapper');

addFilter('editor.BlockListBlock', 'shadcn-blocks/with-editor-preview', withEditorPreviewWrapper);
