import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, RangeControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { mode, targetDate, evergreenHours, expiryAction, expiryMessage, redirectUrl } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-countdown-wrap' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Countdown Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Timer Mode', 'shadcn-blocks')}
            value={mode}
            options={[{ label: 'Evergreen (Per Visitor)', value: 'evergreen' }, { label: 'Fixed Date (ISO 8601)', value: 'fixed' }]}
            onChange={(val) => setAttributes({ mode: val })}
          />
          {mode === 'fixed' ? (
            <TextControl label={__('Target Date (ISO)', 'shadcn-blocks')} value={targetDate} onChange={(val) => setAttributes({ targetDate: val })} />
          ) : (
            <RangeControl label={__('Evergreen Duration (Hours)', 'shadcn-blocks')} value={evergreenHours} min={1} max={720} onChange={(val) => setAttributes({ evergreenHours: val })} />
          )}
          <SelectControl
            label={__('On Expiry', 'shadcn-blocks')}
            value={expiryAction}
            options={[
              { label: 'Show Expiry Message', value: 'message' },
              { label: 'Hide Timer', value: 'hide' },
              { label: 'Redirect URL', value: 'redirect' }
            ]}
            onChange={(val) => setAttributes({ expiryAction: val })}
          />
          {expiryAction === 'message' && <TextControl label={__('Expiry Message', 'shadcn-blocks')} value={expiryMessage} onChange={(val) => setAttributes({ expiryMessage: val })} />}
          {expiryAction === 'redirect' && <TextControl label={__('Redirect URL', 'shadcn-blocks')} value={redirectUrl} onChange={(val) => setAttributes({ redirectUrl: val })} />}
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-countdown">
          {[['02', 'Days'], ['14', 'Hours'], ['36', 'Mins'], ['48', 'Secs']].map(([num, lbl]) => (
            <div key={lbl} className="bcx-countdown__cell">
              <span className="bcx-countdown__num">{num}</span>
              <span className="bcx-countdown__label">{lbl}</span>
            </div>
          ))}
        </div>
      </div>
    </>
  );
}
