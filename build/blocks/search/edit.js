import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { mode, placeholder, buttonLabel } = attributes;
  const blockProps = useBlockProps();

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Command Search Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Display Mode', 'shadcn-blocks')}
            value={mode}
            options={[
              { label: __('Cmd/Ctrl+K Command Dialog', 'shadcn-blocks'), value: 'command' },
              { label: __('Inline Live Search Bar', 'shadcn-blocks'), value: 'inline' }
            ]}
            onChange={(val) => setAttributes({ mode: val })}
          />
          <TextControl label={__('Input Placeholder', 'shadcn-blocks')} value={placeholder} onChange={(val) => setAttributes({ placeholder: val })} />
          {mode === 'command' && <TextControl label={__('Trigger Label', 'shadcn-blocks')} value={buttonLabel} onChange={(val) => setAttributes({ buttonLabel: val })} />}
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {mode === 'command' ? (
          <span className="bcx-btn bcx-btn--outline" style={{ justifyContent: 'space-between', minWidth: 220 }}>
            <span>{buttonLabel}</span>
            <kbd className="bcx-badge bcx-badge--muted">&#8984;K</kbd>
          </span>
        ) : (
          <input type="search" className="bcx-input" placeholder={placeholder} readOnly />
        )}
      </div>
    </>
  );
}
