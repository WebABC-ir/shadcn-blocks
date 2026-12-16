import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, SelectControl, ToggleControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { formId, fields, submitLabel, successMessage, recipientEmail, webhookUrl, redirectUrl, saveEntry, autoRespond, autoRespondSubject, autoRespondMessage } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-card__inner' });
  const update = (idx, key, val) => setAttributes({ fields: fields.map((f, i) => (i === idx ? { ...f, [key]: val } : f)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Form Actions & Delivery', 'shadcn-blocks')}>
          <TextControl label={__('Form ID', 'shadcn-blocks')} value={formId} onChange={(val) => setAttributes({ formId: val })} />
          <TextControl label={__('Submit Button Label', 'shadcn-blocks')} value={submitLabel} onChange={(val) => setAttributes({ submitLabel: val })} />
          <TextControl label={__('Success Message', 'shadcn-blocks')} value={successMessage} onChange={(val) => setAttributes({ successMessage: val })} />
          <TextControl label={__('Recipient Email (blank = plugin default)', 'shadcn-blocks')} value={recipientEmail} onChange={(val) => setAttributes({ recipientEmail: val })} />
          <TextControl label={__('Webhook POST URL (optional)', 'shadcn-blocks')} value={webhookUrl} onChange={(val) => setAttributes({ webhookUrl: val })} />
          <TextControl label={__('Redirect URL (optional)', 'shadcn-blocks')} value={redirectUrl} onChange={(val) => setAttributes({ redirectUrl: val })} />
          <ToggleControl label={__('Store Submissions in WP Admin', 'shadcn-blocks')} checked={saveEntry} onChange={(val) => setAttributes({ saveEntry: val })} />
          <ToggleControl label={__('Send Auto-Responder Email', 'shadcn-blocks')} checked={autoRespond} onChange={(val) => setAttributes({ autoRespond: val })} />
          {autoRespond && (
            <>
              <TextControl label={__('Auto-Respond Subject', 'shadcn-blocks')} value={autoRespondSubject} onChange={(val) => setAttributes({ autoRespondSubject: val })} />
              <TextControl label={__('Auto-Respond Message', 'shadcn-blocks')} value={autoRespondMessage} onChange={(val) => setAttributes({ autoRespondMessage: val })} />
            </>
          )}
        </PanelBody>
        <PanelBody title={__('Form Fields', 'shadcn-blocks')}>
          {fields.map((f, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 10, marginBottom: 10 }}>
              <TextControl label={__('Field Name', 'shadcn-blocks')} value={f.name} onChange={(v) => update(idx, 'name', v)} />
              <TextControl label={__('Label', 'shadcn-blocks')} value={f.label} onChange={(v) => update(idx, 'label', v)} />
              <SelectControl
                label={__('Type', 'shadcn-blocks')}
                value={f.type}
                options={[
                  { label: 'Text', value: 'text' },
                  { label: 'Email', value: 'email' },
                  { label: 'Tel', value: 'tel' },
                  { label: 'URL', value: 'url' },
                  { label: 'Number', value: 'number' },
                  { label: 'Date', value: 'date' },
                  { label: 'Time', value: 'time' },
                  { label: 'Textarea', value: 'textarea' },
                  { label: 'Select', value: 'select' },
                  { label: 'Radio', value: 'radio' },
                  { label: 'Checkbox (GDPR/Accept)', value: 'checkbox' },
                  { label: 'Hidden', value: 'hidden' }
                ]}
                onChange={(v) => update(idx, 'type', v)}
              />
              <SelectControl label={__('Width', 'shadcn-blocks')} value={f.width || 'full'} options={[{ label: 'Full', value: 'full' }, { label: 'Half', value: 'half' }]} onChange={(v) => update(idx, 'width', v)} />
              <TextControl label={__('Placeholder', 'shadcn-blocks')} value={f.placeholder || ''} onChange={(v) => update(idx, 'placeholder', v)} />
              {(f.type === 'select' || f.type === 'radio') && <TextControl label={__('Options (comma-separated)', 'shadcn-blocks')} value={f.options || ''} onChange={(v) => update(idx, 'options', v)} />}
              <TextControl label={__('Show If Field Name (optional)', 'shadcn-blocks')} value={f.showIfField || ''} onChange={(v) => update(idx, 'showIfField', v)} />
              {f.showIfField && <TextControl label={__('Equals Value', 'shadcn-blocks')} value={f.showIfValue || ''} onChange={(v) => update(idx, 'showIfValue', v)} />}
              <ToggleControl label={__('Required', 'shadcn-blocks')} checked={!!f.required} onChange={(v) => update(idx, 'required', v)} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ fields: fields.filter((_, i) => i !== idx) })}>{__('Remove Field', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ fields: [...fields, { name: `field_${fields.length + 1}`, label: 'New Field', type: 'text', placeholder: '', required: false, width: 'full', options: '' }] })}>{__('Add Field', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-form-grid">
          {fields.filter((f) => f.type !== 'hidden').map((f, idx) => (
            <div key={idx} className={f.width === 'full' ? 'bcx-form-field--full' : ''}>
              <span className="bcx-label">{f.label}{f.required ? ' *' : ''}</span>
              {f.type === 'textarea' ? (
                <textarea className="bcx-textarea" rows="3" placeholder={f.placeholder} readOnly />
              ) : (
                <input type="text" className="bcx-input" placeholder={f.placeholder} readOnly />
              )}
            </div>
          ))}
        </div>
        <div style={{ marginTop: 16 }}>
          <span className="bcx-btn">{submitLabel}</span>
        </div>
      </div>
    </>
  );
}
