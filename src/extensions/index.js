import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls, BlockControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, TextControl, TextareaControl, RangeControl, ToolbarGroup, ToolbarButton } from '@wordpress/components';

const STYLE_CLIPBOARD_KEY = 'shadcn_blocks_copied_style';
const BCX_EXT_KEYS = [
  'bcxStylePreset', 'bcxSurface', 'bcxDirection', 'bcxHideDesktop', 'bcxHideTablet', 'bcxHideMobile',
  'bcxAnimation', 'bcxAnimDelay', 'bcxHoverEffect', 'bcxPosition', 'bcxTop',
  'bcxInlineStart', 'bcxOverflow', 'bcxZIndex', 'bcxMaxWidth', 'bcxCustomCss'
];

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
        bcxSurface: { type: 'string', default: 'none' },
        bcxDirection: { type: 'string', default: 'inherit' },
        bcxHideDesktop: { type: 'boolean', default: false },
        bcxHideTablet: { type: 'boolean', default: false },
        bcxHideMobile: { type: 'boolean', default: false },
        bcxAnimation: { type: 'string', default: 'none' },
        bcxAnimDelay: { type: 'number', default: 0 },
        bcxHoverEffect: { type: 'string', default: 'none' },
        bcxConditionType: { type: 'string', default: 'none' },
        bcxConditionRole: { type: 'string', default: 'subscriber' },
        bcxConditionStart: { type: 'string', default: '' },
        bcxConditionEnd: { type: 'string', default: '' },
        bcxConditionQueryParam: { type: 'string', default: '' },
        bcxConditionPostType: { type: 'string', default: '' },
        bcxConditionCookie: { type: 'string', default: '' },
        bcxConditionSource: { type: 'string', default: 'post_meta' },
        bcxConditionKey: { type: 'string', default: '' },
        bcxConditionOperator: { type: 'string', default: 'not_empty' },
        bcxConditionValue: { type: 'string', default: '' },
        bcxPosition: { type: 'string', default: 'default' },
        bcxTop: { type: 'string', default: '' },
        bcxInlineStart: { type: 'string', default: '' },
        bcxOverflow: { type: 'string', default: 'default' },
        bcxZIndex: { type: 'string', default: '' },
        bcxMaxWidth: { type: 'string', default: '' },
        bcxCustomCss: { type: 'string', default: '' }
      }
    };
  }
);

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
        const copyable = {};
        if (isPluginBlock) {
          Object.assign(copyable, attributes);
          delete copyable.text;
          delete copyable.title;
          delete copyable.description;
          delete copyable.items;
          delete copyable.fields;
          delete copyable.anchor;
        } else {
          BCX_EXT_KEYS.forEach((k) => {
            if (attributes[k] !== undefined) copyable[k] = attributes[k];
          });
        }
        localStorage.setItem(STYLE_CLIPBOARD_KEY, JSON.stringify({ blockName: name, attrs: copyable }));
      } catch (e) {}
    };

    const pasteStyles = () => {
      try {
        const raw = localStorage.getItem(STYLE_CLIPBOARD_KEY);
        if (!raw) return;
        const parsed = JSON.parse(raw);
        if (!parsed || !parsed.attrs) return;
        if (parsed.blockName === name) {
          setAttributes(parsed.attrs);
        } else {
          const shared = {};
          BCX_EXT_KEYS.forEach((k) => {
            if (parsed.attrs[k] !== undefined) shared[k] = parsed.attrs[k];
          });
          if (Object.keys(shared).length) setAttributes(shared);
        }
      } catch (e) {}
    };

    return (
      <>
        <BlockEdit {...props} />
        {isSelected && mods['copy-paste-styles'] !== false && (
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
              <PanelBody title={__('Shadcn Style, Motion & Position', 'shadcn-blocks')} initialOpen={false}>
                <SelectControl
                  label={__('Block Structural Style', 'shadcn-blocks')}
                  value={attributes.bcxStylePreset || 'inherit'}
                  options={styleOptions}
                  onChange={(val) => setAttributes({ bcxStylePreset: val })}
                />
                <SelectControl
                  label={__('Shadcn Surface Variant', 'shadcn-blocks')}
                  value={attributes.bcxSurface || 'none'}
                  options={[
                    { label: __('None', 'shadcn-blocks'), value: 'none' },
                    { label: __('Card Surface', 'shadcn-blocks'), value: 'card' },
                    { label: __('Muted Surface', 'shadcn-blocks'), value: 'muted' },
                    { label: __('Bordered Frame', 'shadcn-blocks'), value: 'bordered' },
                    { label: __('Subtle Glass', 'shadcn-blocks'), value: 'glass' }
                  ]}
                  onChange={(val) => setAttributes({ bcxSurface: val })}
                />
                <SelectControl
                  label={__('Text Direction (LTR / RTL)', 'shadcn-blocks')}
                  value={attributes.bcxDirection || 'inherit'}
                  options={[
                    { label: __('Inherit Page Direction', 'shadcn-blocks'), value: 'inherit' },
                    { label: __('Left to Right (LTR)', 'shadcn-blocks'), value: 'ltr' },
                    { label: __('Right to Left (RTL)', 'shadcn-blocks'), value: 'rtl' }
                  ]}
                  onChange={(val) => setAttributes({ bcxDirection: val })}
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
                      <RangeControl label={__('Animation Delay (ms)', 'shadcn-blocks')} value={attributes.bcxAnimDelay || 0} min={0} max={1200} step={50} onChange={(val) => setAttributes({ bcxAnimDelay: val })} />
                    )}
                    <SelectControl
                      label={__('Hover Micro-Interaction', 'shadcn-blocks')}
                      value={attributes.bcxHoverEffect || 'none'}
                      options={[
                        { label: __('None', 'shadcn-blocks'), value: 'none' },
                        { label: __('Lift', 'shadcn-blocks'), value: 'lift' },
                        { label: __('Subtle Scale', 'shadcn-blocks'), value: 'scale' },
                        { label: __('Border Glow', 'shadcn-blocks'), value: 'glow' },
                        { label: __('3D Mouse Tilt', 'shadcn-blocks'), value: 'tilt-3d' }
                      ]}
                      onChange={(val) => setAttributes({ bcxHoverEffect: val })}
                    />
                  </>
                )}
                <SelectControl
                  label={__('Position', 'shadcn-blocks')}
                  value={attributes.bcxPosition || 'default'}
                  options={[
                    { label: 'Default', value: 'default' },
                    { label: 'Relative', value: 'relative' },
                    { label: 'Sticky', value: 'sticky' },
                    { label: 'Absolute', value: 'absolute' }
                  ]}
                  onChange={(val) => setAttributes({ bcxPosition: val })}
                />
                {attributes.bcxPosition && attributes.bcxPosition !== 'default' && (
                  <>
                    <TextControl label={__('Top Offset (e.g. 1rem)', 'shadcn-blocks')} value={attributes.bcxTop || ''} onChange={(val) => setAttributes({ bcxTop: val })} />
                    <TextControl label={__('Inline Start Offset', 'shadcn-blocks')} value={attributes.bcxInlineStart || ''} onChange={(val) => setAttributes({ bcxInlineStart: val })} />
                  </>
                )}
                <SelectControl
                  label={__('Overflow', 'shadcn-blocks')}
                  value={attributes.bcxOverflow || 'default'}
                  options={[
                    { label: 'Default', value: 'default' },
                    { label: 'Hidden', value: 'hidden' },
                    { label: 'Auto', value: 'auto' },
                    { label: 'Visible', value: 'visible' }
                  ]}
                  onChange={(val) => setAttributes({ bcxOverflow: val })}
                />
                <TextControl label={__('Z-Index (JIT CSS)', 'shadcn-blocks')} value={attributes.bcxZIndex || ''} onChange={(val) => setAttributes({ bcxZIndex: val })} />
                <TextControl label={__('Max Width (e.g. 640px)', 'shadcn-blocks')} value={attributes.bcxMaxWidth || ''} onChange={(val) => setAttributes({ bcxMaxWidth: val })} />
                <TextareaControl
                  label={__('Scoped Block CSS (use "selector")', 'shadcn-blocks')}
                  help={__('Example: selector { border: 1px solid var(--primary); }', 'shadcn-blocks')}
                  value={attributes.bcxCustomCss || ''}
                  onChange={(val) => setAttributes({ bcxCustomCss: val })}
                />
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
                        { label: __('URL Query Param Present', 'shadcn-blocks'), value: 'query_param' },
                        { label: __('Singular Post Type', 'shadcn-blocks'), value: 'post_type' },
                        { label: __('Cookie Exists', 'shadcn-blocks'), value: 'cookie_exists' },
                        { label: __('Dynamic Field', 'shadcn-blocks'), value: 'dynamic_field' }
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
                    {attributes.bcxConditionType === 'post_type' && (
                      <TextControl label={__('Post Type Slug', 'shadcn-blocks')} value={attributes.bcxConditionPostType || ''} onChange={(val) => setAttributes({ bcxConditionPostType: val })} />
                    )}
                    {attributes.bcxConditionType === 'cookie_exists' && (
                      <TextControl label={__('Cookie Name', 'shadcn-blocks')} value={attributes.bcxConditionCookie || ''} onChange={(val) => setAttributes({ bcxConditionCookie: val })} />
                    )}
                    {attributes.bcxConditionType === 'dynamic_field' && (
                      <>
                        <SelectControl label={__('Field Source', 'shadcn-blocks')} value={attributes.bcxConditionSource || 'post_meta'} options={[{ label: 'Post Meta', value: 'post_meta' }, { label: 'ACF', value: 'acf' }, { label: 'Meta Box', value: 'metabox' }]} onChange={(val) => setAttributes({ bcxConditionSource: val })} />
                        <TextControl label={__('Field Key', 'shadcn-blocks')} value={attributes.bcxConditionKey || ''} onChange={(val) => setAttributes({ bcxConditionKey: val })} />
                        <SelectControl label={__('Operator', 'shadcn-blocks')} value={attributes.bcxConditionOperator || 'not_empty'} options={[{ label: 'Not empty', value: 'not_empty' }, { label: 'Empty', value: 'is_empty' }, { label: 'Equals', value: 'equals' }, { label: 'Not equals', value: 'not_equals' }, { label: 'Contains', value: 'contains' }]} onChange={(val) => setAttributes({ bcxConditionOperator: val })} />
                        <TextControl label={__('Compare Value', 'shadcn-blocks')} value={attributes.bcxConditionValue || ''} onChange={(val) => setAttributes({ bcxConditionValue: val })} />
                      </>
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

const withEditorPreviewWrapper = createHigherOrderComponent((BlockListBlock) => {
  return (props) => {
    const { attributes } = props;
    const preset = attributes && attributes.bcxStylePreset;
    const wrapperProps = { ...(props.wrapperProps || {}) };
    if (preset && preset !== 'inherit') {
      wrapperProps['data-shadcn-style'] = preset;
    }
    const dir = attributes && attributes.bcxDirection;
    if (dir === 'ltr' || dir === 'rtl') {
      wrapperProps.dir = dir;
    }
    const extraClasses = [
      attributes && attributes.bcxSurface && attributes.bcxSurface !== 'none' ? `bcx-surface-${attributes.bcxSurface}` : '',
      dir === 'ltr' || dir === 'rtl' ? `bcx-dir-${dir}` : '',
      attributes && attributes.bcxHideDesktop ? 'bcx-hide-desktop' : '',
      attributes && attributes.bcxHideTablet ? 'bcx-hide-tablet' : '',
      attributes && attributes.bcxHideMobile ? 'bcx-hide-mobile' : ''
    ].filter(Boolean);
    if (extraClasses.length) {
      wrapperProps.className = [wrapperProps.className || '', ...extraClasses].filter(Boolean).join(' ');
    }
    return <BlockListBlock {...props} wrapperProps={wrapperProps} />;
  };
}, 'withEditorPreviewWrapper');

addFilter('editor.BlockListBlock', 'shadcn-blocks/with-editor-preview', withEditorPreviewWrapper);
